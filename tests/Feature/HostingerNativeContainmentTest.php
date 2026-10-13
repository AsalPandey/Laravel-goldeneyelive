<?php

namespace Tests\Feature;

use App\Mail\ContactMail;
use App\Support\TracksUploadTransactionContinuity;
use App\Support\UploadTransactionSafety;
use Illuminate\Bus\DatabaseBatchRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\WorkerOptions;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use PDOException;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class HostingerNativeContainmentTest extends TestCase
{
    use DatabaseTruncation;

    protected function beforeTruncatingDatabase(): void
    {
        static::$allTables = [];
        if (DB::connection()->getDriverName() === 'sqlite') {
            RefreshDatabaseState::$migrated = false;
        }
    }

    protected function setUp(): void
    {
        if (getenv('HOSTINGER_NATIVE_QUALIFICATION') !== '1') {
            $this->markTestSkipped('Requires the isolated MariaDB 11.8 / no-PFS qualification lane.');
        }
        parent::setUp();
        $this->assertSame('mysql', DB::connection()->getDriverName());
        $this->assertTrue(config('goldeneye.release_containment'));
        $this->assertStringStartsWith('11.8.', DB::selectOne('SELECT VERSION() AS version')->version);
        $this->assertStringStartsWith('containment_user@', DB::selectOne('SELECT CURRENT_USER() AS account')->account);
    }

    public function test_all_four_required_pfs_reads_are_really_denied_to_application_credential(): void
    {
        $denials = [];
        foreach (['threads', 'events_transactions_current', 'setup_instruments', 'setup_consumers'] as $table) {
            try {
                DB::connection()->getPdo()->query('SELECT * FROM performance_schema.'.$table.' LIMIT 1');
                $this->fail('Application credential unexpectedly has Performance Schema visibility.');
            } catch (PDOException $exception) {
                $this->assertSame('42000', $exception->errorInfo[0]);
                $this->assertSame(1142, $exception->errorInfo[1]);
                $denials[$table] = ['sqlstate' => $exception->errorInfo[0], 'code' => $exception->errorInfo[1]];
            }
        }
        DB::transaction(fn (): int => DB::table('site_settings')->insertGetId(['key' => 'no-pfs-ordinary', 'value' => 'committed']));
        $this->assertDatabaseHas('site_settings', ['key' => 'no-pfs-ordinary']);
        $this->assertNotInstanceOf(TracksUploadTransactionContinuity::class, DB::connection()->getPdo());
        file_put_contents(storage_path('app/containment-pfs-denials.json'), json_encode($denials, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
    }

    public function test_two_workers_cover_success_retry_release_permanent_failure_and_exactly_once_completion(): void
    {
        Schema::create('containment_queue_events', function (Blueprint $table): void {
            $table->id();
            $table->string('token');
            $table->string('event');
            $table->unsignedInteger('attempt');
            $table->unsignedInteger('pid');
            $table->unique(['token', 'event', 'attempt']);
        });
        $tokens = array_map(static fn (int $number): string => 'concurrent-'.$number, range(1, 8));
        foreach ([...$tokens, 'success', 'retry', 'failure'] as $token) {
            Bus::dispatch((new ContainmentProbeJob($token))->onConnection('database')->onQueue('containment-native'));
        }
        $bootstrap = storage_path('app/containment-worker-bootstrap.php');
        file_put_contents($bootstrap, '<?php require '.var_export(base_path('vendor/autoload.php'), true).'; require '.var_export(__FILE__, true).';');
        $workers = [];
        foreach ([1, 2] as $number) {
            $worker = new Process(['php', '-d', 'auto_prepend_file='.$bootstrap, 'artisan', 'queue:work', 'database', '--queue=containment-native', '--stop-when-empty', '--sleep=0', '--tries=2', '--timeout=60'], base_path());
            $worker->setTimeout(90);
            $worker->start();
            $workers[$number] = $worker;
        }
        foreach ($workers as $number => $worker) {
            $worker->wait();
            file_put_contents(storage_path('app/containment-worker-'.$number.'.log'), $worker->getOutput().$worker->getErrorOutput());
            $this->assertSame(0, $worker->getExitCode(), $worker->getErrorOutput());
        }
        $events = DB::table('containment_queue_events')->orderBy('id')->get();
        file_put_contents(storage_path('app/containment-queue-events.json'), $events->toJson(JSON_PRETTY_PRINT));
        $this->assertSame(2, $events->where('event', 'start')->pluck('pid')->unique()->count());
        foreach ([...$tokens, 'success', 'retry'] as $token) {
            $this->assertSame(1, $events->where('token', $token)->where('event', 'completed')->count(), $token);
        }
        $this->assertSame(2, $events->where('token', 'retry')->where('event', 'start')->count());
        $this->assertSame(2, $events->where('token', 'failure')->where('event', 'start')->count());
        $this->assertSame(0, $events->where('token', 'failure')->where('event', 'completed')->count());
        $this->assertDatabaseCount('failed_jobs', 1);
        $this->assertStringContainsString('failure', DB::table('failed_jobs')->sole()->payload);
        $this->assertDatabaseCount('jobs', 0);
    }

    public function test_contact_mail_uses_real_isolated_transport_and_batch_transactions_work(): void
    {
        config(['queue.default' => 'database', 'mail.default' => 'array']);
        Mail::to('isolated@example.test')->queue((new ContactMail(['dataType' => 'contactMail', 'subject' => 'Contained native mail', 'name' => 'Fixture Sender', 'email' => 'sender@example.test', 'phone' => '9841234567', 'message' => 'Exact isolated transport body']))->onQueue('containment-mail'));
        $this->assertDatabaseCount('jobs', 1);
        app('queue.worker')->runNextJob('database', 'containment-mail', new WorkerOptions(sleep: 0, maxTries: 2));
        $messages = Mail::mailer('array')->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);
        $this->assertStringContainsString('Exact isolated transport body', $messages->first()->getOriginalMessage()->getHtmlBody());
        $this->assertDatabaseCount('jobs', 0);
        $this->assertDatabaseCount('failed_jobs', 0);
        $repository = app(DatabaseBatchRepository::class);
        $repository->transaction(fn (): int => DB::table('site_settings')->insertGetId(['key' => 'batch-commit', 'value' => 'committed']));
        $this->assertDatabaseHas('site_settings', ['key' => 'batch-commit']);
        DB::beginTransaction();
        DB::table('site_settings')->insert(['key' => 'batch-rollback', 'value' => 'pending']);
        $repository->rollBack();
        $this->assertDatabaseMissing('site_settings', ['key' => 'batch-rollback']);
        $batch = Bus::batch([])->name('Contained native batch')->dispatch();
        $this->assertDatabaseHas('job_batches', ['id' => $batch->id]);
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }
}

class ContainmentProbeJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable;

    public function __construct(public readonly string $token) {}

    public function handle(): void
    {
        DB::table('containment_queue_events')->insert(['token' => $this->token, 'event' => 'start', 'attempt' => $this->attempts(), 'pid' => getmypid()]);
        usleep(150000);
        if ($this->token === 'retry' && $this->attempts() === 1) {
            $this->release(0);

            return;
        }
        if ($this->token === 'failure') {
            throw new \RuntimeException('Intentional isolated permanent failure');
        }
        DB::table('containment_queue_events')->insert(['token' => $this->token, 'event' => 'completed', 'attempt' => $this->attempts(), 'pid' => getmypid()]);
    }
}
