<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\BrandingFieldCatalogue;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use RuntimeException;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingBrandingNativeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires owned native MariaDB Branding qualification.');
        }
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_branding' => false]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
    }

    public static function drivers(): iterable
    {
        foreach (['mysql', 'mariadb'] as $driver) {
            foreach ([false, true] as $nonTransactional) {
                yield $driver.($nonTransactional ? '-MyISAM' : '-InnoDB') => [$driver, $nonTransactional];
            }
        }
    }

    #[DataProvider('drivers')]
    #[Group('branding-engine')]
    public function test_both_driver_names_engine_admission_legacy_preservation_and_reapply(string $driver, bool $nonTransactional): void
    {
        config(['database.connections.mysql.driver' => $driver]);
        DB::purge('mysql');
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $migration = require base_path('database/migrations/2026_10_23_150236_add_managed_document_authority_to_branding_settings.php');
        $migration->down();
        DB::table('site_settings')->insert(['key' => 'hero_title', 'value' => 'legacy preserved', 'type' => 'text', 'created_at' => '2020-01-02 03:04:05', 'updated_at' => '2020-02-03 04:05:06']);
        $before = (array) DB::table('site_settings')->first();
        if ($nonTransactional) {
            DB::statement('ALTER TABLE site_settings ENGINE=MyISAM');
        }
        try {
            try {
                $migration->up();
                if ($nonTransactional) {
                    $this->fail('MyISAM settings must reject before authority DDL.');
                }
                $this->assertSame($driver, DB::getDriverName());
                $this->assertTrue(Schema::hasColumn('site_settings', 'current_document_id'));
                foreach ($before as $key => $value) {
                    $this->assertSame($value, DB::table('site_settings')->value($key));
                }
                $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
                $mutation = new CourseMutation($profile);
                $mutation->saveBranding((string) Str::uuid(), 'engine', ['hero_title' => ['value' => 'legacy committed', 'expected' => BrandingFieldCatalogue::version((array) DB::table('site_settings')->first())]]);
                $this->assertDatabaseHas('site_settings', ['key' => 'hero_title', 'value' => 'legacy committed']);
                $migration->down();
                $migration->up();
                $this->assertDatabaseHas('site_settings', ['key' => 'hero_title', 'value' => 'legacy committed']);
            } catch (RuntimeException $error) {
                if (! $nonTransactional) {
                    throw $error;
                }
                $this->assertSame('Branding native ownership requires InnoDB for site_settings.', $error->getMessage());
                $this->assertFalse(Schema::hasColumn('site_settings', 'current_document_id'));
                $this->assertSame($before, (array) DB::table('site_settings')->first());
            }
        } finally {
            if ($nonTransactional) {
                DB::statement('ALTER TABLE site_settings ENGINE=InnoDB');
                $migration->up();
            }
        }
    }

    public static function dispositions(): iterable
    {
        yield 'rollback' => [false];
        yield 'commit' => [true];
    }

    #[DataProvider('dispositions')]
    public function test_caller_child_rollback_sibling_continuation_and_root_disposition(bool $commit): void
    {
        $profile = $this->profile();
        $mutation = new CourseMutation($profile);
        $pdo = $this->open($profile);
        $old = BrandingFieldCatalogue::version(null);
        DB::unprepared("CREATE TRIGGER branding_child_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW BEGIN IF NEW.payload LIKE '%refuse%' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='branding child refusal'; END IF; END");
        $context = CourseCallerContext::enroll($pdo, $profile);
        $context->begin();
        try {
            $context->saveBranding($mutation, (string) Str::uuid(), 'caller', ['hero_title' => ['value' => 'Sibling first', 'expected' => $old]]);
            try {
                $context->saveBranding($mutation, (string) Str::uuid(), 'caller', ['site_phone' => ['value' => 'refuse', 'expected' => $old]]);
                $this->fail('The failing child must escape.');
            } catch (PDOException $error) {
                $this->assertStringContainsString('branding child refusal', $error->getMessage());
            }
            $this->assertTrue($pdo->inTransaction());
            $context->saveBranding($mutation, (string) Str::uuid(), 'caller', ['site_address' => ['value' => 'Sibling last', 'expected' => $old]]);
            $this->assertSame(0, DB::table('site_settings')->count());
            $commit ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            $this->assertSame($commit ? 2 : 0, DB::table('cms_content_documents')->count());
            $this->assertSame($commit ? 2 : 0, DB::table('cms_mutations')->count());
            $this->assertDatabaseMissing('site_settings', ['key' => 'site_phone']);
            $this->assertFalse(NativeMutationBoundary::active());
        } finally {
            if ($pdo->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
        }
    }

    public static function competingEdits(): iterable
    {
        foreach (['hero_title', 'about_image'] as $key) {
            foreach ([false, true] as $commit) {
                yield $key.($commit ? '-commit' : '-rollback') => [$key, $commit];
            }
        }
    }

    #[DataProvider('competingEdits')]
    public function test_waiting_edit_or_image_removal_rereads_current_setting_after_holder(string $key, bool $commit): void
    {
        SiteSetting::create(['key' => $key, 'value' => $key === 'about_image' ? 'site/img/logo.png' : 'Original', 'type' => $key === 'about_image' ? 'image' : 'text']);
        $row = (array) DB::table('site_settings')->where('key', $key)->first();
        $expected = BrandingFieldCatalogue::version($row);
        $profile = $this->profile();
        $mutation = new CourseMutation($profile);
        $pdo = $this->open($profile);
        $context = CourseCallerContext::enroll($pdo, $profile);
        $context->begin();
        $process = null;
        try {
            $context->saveBranding($mutation, (string) Str::uuid(), 'holder', [$key => ['value' => $key === 'about_image' ? 'site/img/carousel-1.png' : 'Holder', 'expected' => $expected]]);
            $process = $this->peer([$key => ['value' => $key === 'about_image' ? '' : 'Peer', 'expected' => $expected]]);
            $this->awaitReady($process);
            $this->awaitBlocked($profile, $key, $commit);
            $this->assertTrue($process->isRunning(), 'The competing edit must wait on the exact setting row.');
            $this->assertSame('ready', trim($process->getOutput()));
            $commit ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            $process->wait();
            $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput());
            $outcome = json_decode(explode("\n", trim($process->getOutput()), 2)[1], true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame($commit ? 'branding_versions' : 'Committed', $outcome['state']);
            $this->assertSame($commit ? ($key === 'about_image' ? 'site/img/carousel-1.png' : 'Holder') : ($key === 'about_image' ? '' : 'Peer'), DB::table('site_settings')->where('key', $key)->value('value'));
            $this->assertSame(1, DB::table('cms_mutations')->count());
        } finally {
            if ($pdo->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
            if ($process?->isRunning()) {
                $process->stop();
            }
        }
    }

    public function test_logo_and_unrelated_text_edits_do_not_share_a_global_cms_gate(): void
    {
        $expected = BrandingFieldCatalogue::version(null);
        $profile = $this->profile();
        $mutation = new CourseMutation($profile);
        $pdo = $this->open($profile);
        $context = CourseCallerContext::enroll($pdo, $profile);
        $context->begin();
        $process = null;
        try {
            $context->saveBranding($mutation, (string) Str::uuid(), 'holder', ['site_logo' => ['value' => 'site/img/logo.png', 'expected' => $expected]]);
            $process = $this->peer(['hero_title' => ['value' => 'Independent text', 'expected' => $expected]]);
            $process->wait();
            $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput());
            $this->assertTrue($pdo->inTransaction());
            $this->assertDatabaseHas('site_settings', ['key' => 'hero_title', 'value' => 'Independent text']);
            $context->rollBack();
            $context->releaseAfterDisposition();
            $this->assertDatabaseMissing('site_settings', ['key' => 'site_logo']);
        } finally {
            if ($pdo->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
            if ($process?->isRunning()) {
                $process->stop();
            }
        }
    }

    #[DataProvider('dispositions')]
    public function test_absent_setting_claim_is_unique_and_rejects_stale_creation_after_wait(bool $commit): void
    {
        $expected = BrandingFieldCatalogue::version(null);
        $profile = $this->profile();
        $mutation = new CourseMutation($profile);
        $pdo = $this->open($profile);
        $context = CourseCallerContext::enroll($pdo, $profile);
        $context->begin();
        $process = null;
        try {
            $context->saveBranding($mutation, (string) Str::uuid(), 'holder', ['hero_title' => ['value' => 'Holder', 'expected' => $expected]]);
            $process = $this->peer(['hero_title' => ['value' => 'Peer', 'expected' => $expected]]);
            $this->awaitReady($process);
            $this->awaitBlocked($profile, 'hero_title', $commit);
            $this->assertTrue($process->isRunning());
            $commit ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            $process->wait();
            $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput());
            $outcome = json_decode(explode("\n", trim($process->getOutput()), 2)[1], true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame($commit ? 'branding_versions' : 'Committed', $outcome['state']);
            $this->assertSame(1, DB::table('site_settings')->where('key', 'hero_title')->count());
        } finally {
            if ($pdo->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
            if ($process?->isRunning()) {
                $process->stop();
            }
        }
    }

    #[DataProvider('dispositions')]
    public function test_waiting_snapshot_admits_current_managed_image_after_holder_disposition(bool $commit): void
    {
        $profile = $this->profile();
        $mutation = new CourseMutation($profile);
        $directory = sys_get_temp_dir().'/ge-branding-native-'.Str::uuid();
        $media = new ManagedCourseMedia($profile, $directory);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=');
        $old = $media->stage(UploadedFile::fake()->createWithContent('old.png', $png), (string) Str::uuid(), 'snapshot', 'branding:about_image');
        $new = $media->stage(UploadedFile::fake()->createWithContent('new.png', $png.'new'), (string) Str::uuid(), 'snapshot', 'branding:about_image');
        $mutation->saveBranding((string) Str::uuid(), 'snapshot', ['about_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version(null), 'asset' => $old]]);
        $row = (array) DB::table('site_settings')->where('key', 'about_image')->first();
        $oldHold = $media->snapshot((int) $row['id'], 'public', 'branding');
        $oldFile = $media->heldFile($oldHold['hold'], $old);
        $oldHash = hash_file('sha256', $oldFile);
        $pdo = $this->open($profile);
        $context = CourseCallerContext::enroll($pdo, $profile);
        $context->begin();
        $process = null;
        try {
            $context->saveBranding($mutation, (string) Str::uuid(), 'holder', ['about_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version($row), 'asset' => $new]]);
            $script = <<<'PHP'
require $argv[1].'/vendor/autoload.php';
$input=json_decode(stream_get_contents(STDIN),true,flags:JSON_THROW_ON_ERROR);
$profile=App\Support\SharedHostingConnectionProfile::fromConfiguration($input['configuration']);
$media=new App\Services\ManagedCourseMedia($profile,$input['directory']);
echo "ready\n";flush();
$snapshot=$media->snapshot($input['id'],'public','branding');
$file=$media->heldFile($snapshot['hold'],$snapshot['asset']);
echo json_encode(['snapshot'=>$snapshot,'hash'=>hash_file('sha256',$file)],JSON_THROW_ON_ERROR);
PHP;
            $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', '-r', $script, base_path()]);
            $process->setInput(json_encode(['configuration' => config('database.connections.mysql'), 'directory' => $directory, 'id' => (int) $row['id']], JSON_THROW_ON_ERROR));
            $process->setTimeout(15);
            $process->start();
            $this->awaitReady($process);
            $this->awaitBlocked($profile, 'photo_asset_id', $commit);
            $this->assertTrue($process->isRunning());
            $commit ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            $process->wait();
            $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput());
            $outcome = json_decode(explode("\n", trim($process->getOutput()), 2)[1], true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame($commit ? $new : $old, $outcome['snapshot']['asset']);
            $this->assertSame(hash('sha256', $commit ? $png.'new' : $png), $outcome['hash']);
            $held = $media->openHeldImage($outcome['snapshot']['hold'], $outcome['snapshot']['asset']);
            try {
                $this->assertSame($commit ? $png.'new' : $png, stream_get_contents($held['stream']));
            } finally {
                fclose($held['stream']);
            }
            $this->assertSame($oldHash, hash_file('sha256', $oldFile), 'An earlier valid hold keeps exact old bytes.');
        } finally {
            if ($pdo->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
            if ($process?->isRunning()) {
                $process->stop();
            }
            File::deleteDirectory($directory);
        }
    }

    private function awaitBlocked(SharedHostingConnectionProfile $profile, string $key, bool $commit): void
    {
        $monitor = $this->open($profile);
        $deadline = microtime(true) + 6;
        $observations = [];
        $predicate = $key === 'photo_asset_id' ? 'photo_asset_id' : 'SELECT * FROM site_settings WHERE `key`=?';
        while (microtime(true) < $deadline) {
            foreach ($monitor->query('SHOW FULL PROCESSLIST')->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $sql = $row['Info'] ?? '';
                if (str_contains($sql, $predicate) && str_contains(strtoupper($sql), 'FOR UPDATE')) {
                    $observations[] = $row;
                    if (count($observations) >= 2 && $observations[count($observations) - 2]['Id'] === $row['Id']) {
                        $directory = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
                        if ($directory) {
                            if (! is_dir($directory)) {
                                mkdir($directory, 0700, true);
                            }
                            file_put_contents($directory.'/branding-wait-'.substr(hash('sha256', $this->nameWithDataSet()), 0, 12).'-'.$key.'-'.($commit ? 'commit' : 'rollback').'-'.count($observations).'.json', json_encode(['slot' => $key === 'photo_asset_id' ? 'about_image' : $key, 'predicate' => $predicate, 'processlist' => $observations], JSON_THROW_ON_ERROR));
                        }
                        $this->assertNotEmpty($row['State'], 'The same native session must remain blocked before holder disposition.');
                        $this->assertStringContainsString($predicate, $row['Info']);

                        return;
                    }
                }
            }
            usleep(50000);
        }
        $this->fail('The competing native statement did not demonstrably reach the current-row wait.');
    }

    private function peer(array $changes): Process
    {
        $script = <<<'PHP'
require $argv[1].'/vendor/autoload.php';
$input=json_decode(stream_get_contents(STDIN),true,flags:JSON_THROW_ON_ERROR);
$profile=App\Support\SharedHostingConnectionProfile::fromConfiguration($input['configuration']);
$mutation=new App\Services\CourseMutation($profile);
echo "ready\n";flush();
try { $result=$mutation->saveBranding($input['receipt'],'peer',$input['changes']); echo json_encode(['state'=>$result['state']],JSON_THROW_ON_ERROR); }
catch (App\Support\CourseMutationRejected $exception) { echo json_encode(['state'=>$exception->field],JSON_THROW_ON_ERROR); }
PHP;
        $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', '-r', $script, base_path()]);
        $process->setInput(json_encode(['configuration' => config('database.connections.mysql'), 'changes' => $changes, 'receipt' => (string) Str::uuid()], JSON_THROW_ON_ERROR));
        $process->setTimeout(15);
        $process->start();

        return $process;
    }

    private function awaitReady(Process $process): void
    {
        $deadline = microtime(true) + 5;
        while (! str_contains($process->getOutput(), 'ready') && $process->isRunning() && microtime(true) < $deadline) {
            usleep(10000);
        }
        $this->assertStringContainsString('ready', $process->getOutput(), $process->getErrorOutput());
    }

    private function profile(): SharedHostingConnectionProfile
    {
        return SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
    }

    private function open(SharedHostingConnectionProfile $profile): PDO
    {
        $state = NativeMutationBoundary::enter();
        try {
            return $profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }
}
