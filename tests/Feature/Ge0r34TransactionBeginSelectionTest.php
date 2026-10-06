<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\NoticeController;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionSafety;
use Closure;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDO;
use PDOStatement;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use stdClass;
use Tests\TestCase;
use Throwable;

#[Group('ge0r34')]
class Ge0r34TransactionBeginSelectionTest extends TestCase
{
    use RefreshDatabase;

    private string $root;

    private NoticeController $noticeController;

    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function beforeRefreshingDatabase(): void
    {
        RefreshDatabaseState::$migrated = false;
    }

    protected function afterRefreshingDatabase(): void
    {
        $manager = new DatabaseTransactionsManager;
        $this->app->instance('db.transactions', $manager);
        DB::connection()->setTransactionManager($manager);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->withoutExceptionHandling();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->root = storage_path('framework/testing/ge0r34-').bin2hex(random_bytes(8));
        File::makeDirectory($this->root.'/site/img', 0755, true);
        $this->app->usePublicPath($this->root);
        $this->noticeController = new NoticeController;
        $this->app->instance(NoticeController::class, $this->noticeController);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->root);
        RefreshDatabaseState::$migrated = false;
        parent::tearDown();
    }

    private function image(): UploadedFile
    {
        $path = $this->root.'/source-'.bin2hex(random_bytes(8)).'.png';
        File::put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));

        return new UploadedFile($path, 'selection.png', 'image/png', null, true);
    }

    private function uploadedPath(): string
    {
        $files = File::allFiles(public_path('site/img'));
        $this->assertCount(1, $files);

        return str_replace('\\', '/', substr($files[0]->getPathname(), strlen(public_path()) + 1));
    }

    private function notice(): Notice
    {
        return Notice::factory()->create(['title' => 'Before', 'image' => null, 'display_version' => 1]);
    }

    private function updateNotice(Notice $notice, UploadedFile $image): void
    {
        $this->put(route('admin.notices.update', $notice), ['title' => 'Route should finish', 'status' => 'active', 'image' => $image])->assertRedirect(route('admin.notices.index'));
    }

    /** @return array<string,true> */
    private function owned(): array
    {
        return (new \ReflectionProperty(NoticeController::class, 'ownedUploads'))->getValue($this->noticeController);
    }

    private function assertIdle(): void
    {
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
    }

    private function caught(Closure $operation): ?Throwable
    {
        try {
            $operation();
        } catch (Throwable $exception) {
            return $exception;
        }

        return null;
    }

    private function activeRecord(): DatabaseTransactionRecord
    {
        return app('db.transactions')->getPendingTransactions()->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === DB::connection()->getName());
    }

    private function returningCallbacks(Notice $notice, string $mode): stdClass
    {
        $trace = (object) ['path' => null, 'records' => [], 'completed' => false, 'running' => false, 'runs' => 0];
        $this->registerCallback($notice, $trace, $mode, 2);
        if ($mode === 'two-callbacks') {
            $this->registerCallback($notice, $trace, 'laravel-commit', 3);
        }

        return $trace;
    }

    private function registerCallback(Notice $notice, stdClass $trace, string $mode, int $version): void
    {
        $armed = true;
        DB::connection()->beforeStartingTransaction(function (Connection $connection) use ($notice, $trace, $mode, $version, &$armed): void {
            if (! $armed || $trace->running) {
                return;
            }
            $armed = false;
            $trace->running = true;
            $trace->completed = false;
            $trace->runs++;
            $trace->path = $this->uploadedPath();
            $entryLevel = $connection->transactionLevel();
            $write = fn (int $nextVersion): bool => $notice->update(['title' => 'Callback committed normally', 'image' => $trace->path, 'display_version' => $nextVersion]);
            if ($mode === 'autocommit') {
                $write($version);
            } elseif ($mode === 'native-commit') {
                $connection->getPdo()->beginTransaction();
                $write($version);
                $connection->getPdo()->commit();
            } elseif ($mode === 'laravel-rollback') {
                $connection->beginTransaction();
                $trace->records[] = $this->activeRecord();
                $write($version);
                $connection->rollBack();
            } else {
                $count = $mode === 'two-transactions' ? 2 : 1;
                for ($index = 0; $index < $count; $index++) {
                    $connection->transaction(function () use ($trace, $mode, $write, $version, $index): void {
                        $trace->records[] = $this->activeRecord();
                        $this->assertTrue(DB::connection()->getPdo()->inTransaction());
                        if ($mode !== 'laravel-no-write') {
                            $write($version + $index);
                        }
                    });
                }
            }
            $this->assertSame($entryLevel, $connection->transactionLevel());
            $this->assertSame($entryLevel > 0, $connection->getPdo()->inTransaction());
            foreach ($trace->records as $record) {
                $this->assertFalse(app('db.transactions')->getPendingTransactions()->contains(fn (DatabaseTransactionRecord $pending): bool => $pending === $record));
            }
            $trace->completed = true;
            $trace->running = false;
        });
    }

    /** @return array<string,array{string,int,int,int}> */
    public static function returningModes(): array
    {
        return ['RV07-laravel-commit' => ['laravel-commit', 3, 1, 1], 'autocommit' => ['autocommit', 3, 0, 1], 'native-commit' => ['native-commit', 3, 0, 1],
            'laravel-no-write' => ['laravel-no-write', 2, 1, 1], 'laravel-rollback' => ['laravel-rollback', 2, 1, 1],
            'two-transactions' => ['two-transactions', 4, 2, 1], 'two-callbacks' => ['two-callbacks', 4, 2, 2]];
    }

    #[DataProvider('returningModes')]
    public function test_notice_route_selects_its_own_begin_after_returning_callbacks(string $mode, int $version, int $intermediateCount, int $callbackCount): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $dispatcher = $connection->getEventDispatcher();
        $trace = $this->returningCallbacks($notice, $mode);
        $beginnings = [];
        app('events')->listen(TransactionBeginning::class, function () use (&$beginnings): void {
            $beginnings[] = $this->activeRecord();
        });
        $persistedRecord = null;
        Notice::updating(function (Notice $updating) use (&$persistedRecord): void {
            if ($updating->title === 'Route should finish') {
                $persistedRecord = $this->activeRecord();
            }
        });
        $image = $this->image();
        $bytes = File::get($image->getPathname());
        $this->updateNotice($notice, $image);
        $this->assertSame('Route should finish', $notice->fresh()->title);
        $this->assertSame($version, $notice->fresh()->display_version);
        $this->assertSame($trace->path, $notice->fresh()->image);
        $this->assertSame($bytes, File::get(public_path($trace->path)));
        $this->assertSame($callbackCount, $trace->runs);
        $this->assertCount($intermediateCount, $trace->records);
        $this->assertCount($intermediateCount + 1, $beginnings);
        $this->assertSame($beginnings[array_key_last($beginnings)], $persistedRecord);
        $this->assertSame(1, $persistedRecord->level);
        $this->assertNull($persistedRecord->parent);
        foreach ($trace->records as $record) {
            $this->assertNotSame($record, $persistedRecord);
        }
        $this->assertSame($dispatcher, $connection->getEventDispatcher());
        $this->assertSame([], $this->owned());
        $this->assertIdle();
    }

    /** @return array<string,array{string}> */
    public static function failureStages(): array
    {
        return ['callback-throw' => ['callback'], 'outer-native-begin' => ['native'], 'outer-record' => ['record'], 'outer-listener' => ['listener'],
            'persistence' => ['persistence'], 'precommit' => ['precommit'], 'ambiguous' => ['ambiguous']];
    }

    #[DataProvider('failureStages')]
    public function test_callback_commit_remains_protected_when_the_outer_operation_fails(string $stage): void
    {
        $notice = $this->notice();
        $connection = DB::connection();
        $primary = new \LogicException('Exact outer '.$stage);
        $proxy = null;
        if ($stage === 'native') {
            $proxy = new SelectionBeginPdo($connection->getPdo());
            $connection->setPdo($proxy);
        }
        if ($stage === 'record') {
            $manager = new class($primary) extends DatabaseTransactionsManager
            {
                private int $beginnings = 0;

                public function __construct(private readonly Throwable $primary)
                {
                    parent::__construct();
                }

                public function begin(mixed $connection, mixed $level): void
                {
                    if (++$this->beginnings === 2) {
                        throw $this->primary;
                    } parent::begin($connection, $level);
                }
            };
            $this->app->instance('db.transactions', $manager);
            $connection->setTransactionManager($manager);
        }
        $dispatcher = $connection->getEventDispatcher();
        $trace = $this->returningCallbacks($notice, 'laravel-commit');
        $connection->beforeStartingTransaction(function () use ($trace, $stage, $proxy, $primary): void {
            if (! $trace->completed) {
                return;
            } if ($stage === 'callback') {
                throw $primary;
            } if ($proxy !== null) {
                $proxy->beginFailure = $primary;
            }
        });
        if ($stage === 'listener') {
            app('events')->listen(TransactionBeginning::class, function () use ($trace, $primary): void {
                if ($trace->completed) {
                    $this->assertNotSame($trace->records[0], $this->activeRecord());
                    throw $primary;
                }
            });
        } elseif ($stage === 'persistence') {
            Notice::updating(function (Notice $updating) use ($primary): void {
                if ($updating->title === 'Route should finish') {
                    throw $primary;
                }
            });
        } elseif (in_array($stage, ['precommit', 'ambiguous'], true)) {
            app('events')->listen(TransactionCommitting::class, function () use ($trace, $stage, $connection, $primary): void {
                if (! $trace->completed) {
                    return;
                } if ($stage === 'ambiguous') {
                    $connection->getPdo()->commit();
                } throw $primary;
            });
        }
        $image = $this->image();
        $bytes = File::get($image->getPathname());
        $this->assertSame($primary, $this->caught(fn () => $this->updateNotice($notice, $image)));
        $this->assertSame($stage === 'ambiguous' ? 'Route should finish' : 'Callback committed normally', $notice->fresh()->title);
        $this->assertSame($stage === 'ambiguous' ? 3 : 2, $notice->fresh()->display_version);
        $this->assertSame($trace->path, $notice->fresh()->image);
        $this->assertSame($bytes, File::get(public_path($trace->path)));
        $this->assertSame([], $this->owned());
        $this->assertSame($dispatcher, $connection->getEventDispatcher());
        $this->assertIdle();
    }

    /** @return array<string,array{bool,bool}> */
    public static function callerOutcomes(): array
    {
        return ['success-commit' => [false, true], 'success-rollback' => [false, false], 'failure-commit' => [true, true], 'failure-rollback' => [true, false]];
    }

    #[DataProvider('callerOutcomes')]
    public function test_callback_and_helper_nested_records_follow_the_caller_root(bool $fail, bool $commit): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $root = $this->activeRecord();
        $trace = $this->returningCallbacks($notice, 'laravel-commit');
        $primary = new \LogicException('Nested persistence failure');
        $persistedRecord = null;
        Notice::updating(function (Notice $updating) use ($fail, $primary, &$persistedRecord): void {
            if ($updating->title === 'Route should finish') {
                $persistedRecord = $this->activeRecord();
                if ($fail) {
                    throw $primary;
                }
            }
        });
        $image = $this->image();
        $bytes = File::get($image->getPathname());
        $this->assertSame($fail ? $primary : null, $this->caught(fn () => $this->updateNotice($notice, $image)));
        $this->assertSame(1, DB::transactionLevel());
        $this->assertSame($root, $trace->records[0]->parent);
        $this->assertSame($root, $persistedRecord->parent);
        $this->assertNotSame($trace->records[0], $persistedRecord);
        $this->assertSame(2, $persistedRecord->level);
        $this->assertTrue(app(UploadTransactionSafety::class)->mustRetain($root));
        $this->assertSame($fail ? [] : [$trace->path => true], $this->owned());
        if ($commit) {
            DB::commit();
        } else {
            DB::rollBack();
        }
        $this->assertSame($commit ? ($fail ? 'Callback committed normally' : 'Route should finish') : 'Before', $notice->fresh()->title);
        $this->assertSame($commit ? ($fail ? 2 : 3) : 1, $notice->fresh()->display_version);
        $this->assertSame($commit ? $trace->path : null, $notice->fresh()->image);
        $this->assertSame($bytes, File::get(public_path($trace->path)));
        $this->assertSame([], $this->owned());
        $this->assertIdle();
    }

    /** @return array<string,array{string}> */
    public static function replacements(): array
    {
        return ['native-replacement' => ['native'], 'laravel-replacement' => ['laravel']];
    }

    #[DataProvider('replacements')]
    public function test_listener_replacement_cannot_be_selected_as_a_successful_helper_begin(string $mode): void
    {
        $notice = $this->notice();
        $trace = $this->returningCallbacks($notice, 'laravel-commit');
        $armed = true;
        $replacementRecord = $replacementGeneration = null;
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $trace, $mode, &$armed, &$replacementRecord, &$replacementGeneration): void {
            if (! $trace->completed || ! $armed) {
                return;
            } $armed = false;
            $notice->update(['title' => 'Listener committed', 'image' => $trace->path, 'display_version' => 3]);
            if ($mode === 'native') {
                DB::connection()->getPdo()->commit();
                DB::connection()->getPdo()->beginTransaction();
            } else {
                DB::commit();
                DB::beginTransaction();
            }
            $replacementRecord = $this->activeRecord();
            $pdo = DB::connection()->getPdo();
            $pdo->exec('SAVEPOINT legacy_begin_owner');
            $replacementGeneration = $pdo->nativeTransactionGeneration();
        });
        $caught = $this->caught(fn () => $this->updateNotice($notice, $this->image()));
        $this->assertInstanceOf(\RuntimeException::class, $caught);
        $this->assertSame('Listener committed', $notice->fresh()->title);
        $this->assertSame(3, $notice->fresh()->display_version);
        $this->assertFileExists(public_path($trace->path));
        $this->assertSame([], $this->owned());
        $this->assertSame(1, DB::transactionLevel());
        $this->assertTrue(DB::connection()->getPdo()->inTransaction());
        $this->assertSame($replacementRecord, $this->activeRecord());
        $this->assertSame($replacementGeneration, DB::connection()->getPdo()->nativeTransactionGeneration());
        DB::connection()->getPdo()->exec('ROLLBACK TO legacy_begin_owner');
    }

    public function test_balanced_nested_begin_inside_listener_preserves_the_helper_record(): void
    {
        $notice = $this->notice();
        $trace = $this->returningCallbacks($notice, 'laravel-commit');
        $armed = true;
        $helperRecord = null;
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $trace, &$armed, &$helperRecord): void {
            if (! $trace->completed || ! $armed) {
                return;
            } $armed = false;
            $helperRecord = $this->activeRecord();
            DB::transaction(function () use ($notice, &$helperRecord): void {
                $this->assertSame($helperRecord, $this->activeRecord()->parent);
                $notice->update(['subtitle' => 'Balanced listener transaction']);
            });
        });
        $this->updateNotice($notice, $this->image());
        $this->assertSame(1, $helperRecord->level);
        $this->assertSame('Route should finish', $notice->fresh()->title);
        $this->assertSame(3, $notice->fresh()->display_version);
        $this->assertSame('Balanced listener transaction', $notice->fresh()->subtitle);
        $this->assertSame([], $this->owned());
        $this->assertIdle();
    }

    /** @return array<string,array{string}> */
    public static function callers(): array
    {
        return ['course' => ['course'], 'testimonial' => ['testimonial'], 'branding' => ['branding']];
    }

    #[DataProvider('callers')]
    public function test_other_authenticated_routes_complete_after_a_callback_transaction(string $caller): void
    {
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id]);
        $testimonial = Testimonial::factory()->create();
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '', 'type' => 'image']);
        $armed = true;
        $path = null;
        $callbackRecord = null;
        $dispatcher = DB::connection()->getEventDispatcher();
        DB::connection()->beforeStartingTransaction(function (Connection $connection) use ($caller, $course, $testimonial, &$armed, &$path, &$callbackRecord): void {
            if (! $armed) {
                return;
            } $armed = false;
            $path = $this->uploadedPath();
            $connection->transaction(function () use ($caller, $course, $testimonial, &$path, &$callbackRecord): void {
                $callbackRecord = $this->activeRecord();
                match ($caller) {
                    'course' => $course->update(['photo' => $path]),'testimonial' => $testimonial->update(['photo' => $path]),default => SiteSetting::where('key', 'about_image')->update(['value' => $path])
                };
            });
            $this->assertIdle();
        });
        $image = $this->image();
        $bytes = File::get($image->getPathname());
        if ($caller === 'course') {
            $payload = $course->getAttributes();
            $payload['name'] = 'Route course finished';
            $payload['photo'] = $image;
            $this->put(route('admin.courses.update', $course), $payload)->assertRedirect();
            $this->assertSame('Route course finished', $course->fresh()->name);
            $this->assertSame($path, $course->fresh()->photo);
        } elseif ($caller === 'testimonial') {
            $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Route testimonial finished', 'content' => 'Changed content', 'rating' => 5, 'status' => 'active', 'photo' => $image])->assertRedirect();
            $this->assertSame('Route testimonial finished', $testimonial->fresh()->student_name);
            $this->assertSame($path, $testimonial->fresh()->photo);
        } else {
            $this->post(route('admin.branding.update'), ['about_image' => $image, 'site_name' => 'Route branding finished'])->assertRedirect();
            $this->assertSame('Route branding finished', SiteSetting::where('key', 'site_name')->value('value'));
            $this->assertSame($path, SiteSetting::where('key', 'about_image')->value('value'));
        }
        $this->assertNotNull($callbackRecord);
        $this->assertSame($bytes, File::get(public_path($path)));
        $this->assertSame($dispatcher, DB::connection()->getEventDispatcher());
        $this->assertIdle();
    }
}
/** Delegates all native state; only an explicitly armed begin fails. */
class SelectionBeginPdo extends PDO
{
    public ?Throwable $beginFailure = null;

    public function __construct(private readonly PDO $native) {}

    public function beginTransaction(): bool
    {
        if ($this->beginFailure !== null) {
            throw $this->beginFailure;
        }

        return $this->native->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->native->commit();
    }

    public function rollBack(): bool
    {
        return $this->native->rollBack();
    }

    public function inTransaction(): bool
    {
        return $this->native->inTransaction();
    }

    public function exec(string $statement): int|false
    {
        if ($this->beginFailure !== null && str_starts_with($statement, 'BEGIN ')) {
            throw $this->beginFailure;
        }

        return $this->native->exec($statement);
    }

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        return $this->native->prepare($query, $options);
    }

    public function getAttribute(int $attribute): mixed
    {
        return $this->native->getAttribute($attribute);
    }
}
