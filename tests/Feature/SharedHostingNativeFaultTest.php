<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Process\Process;
use Tests\TestCase;
use Throwable;

final class SharedHostingNativeFaultTest extends TestCase
{
    private string $directory;

    private string $control;

    private string $run;

    private string $originalIgnoreArgs;

    private SharedHostingConnectionProfile $directProfile;

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql' || ! getenv('GE_PHASE_IV_PROXY_CONTROL')) {
            $this->markTestSkipped('Requires the owned network-isolated MariaDB fault fixture.');
        }
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        $this->originalIgnoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_courses' => false]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        DB::statement('CREATE TABLE phase_iv_sentinels (id INT PRIMARY KEY, value VARCHAR(80) NOT NULL) ENGINE=InnoDB');
        $this->directory = sys_get_temp_dir().'/ge-native-fault-'.bin2hex(random_bytes(8));
        mkdir($this->directory, 0700);
        $this->control = getenv('GE_PHASE_IV_PROXY_CONTROL');
        $this->run = (string) Str::uuid();
        $this->directProfile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
    }

    protected function tearDown(): void
    {
        if (isset($this->control)) {
            file_put_contents($this->control, json_encode(['run' => $this->run, 'abort' => true], JSON_THROW_ON_ERROR));
        }
        if (isset($this->directory)) {
            $this->app['files']->deleteDirectory($this->directory);
        }
        if (isset($this->originalIgnoreArgs)) {
            ini_set('zend.exception_ignore_args', $this->originalIgnoreArgs);
        }
        unset($GLOBALS['phase_iv_native_first'], $GLOBALS['phase_iv_media_first']);
        parent::tearDown();
    }

    /** @return iterable<string, array{string, string, bool}> */
    public static function nativeFaults(): iterable
    {
        yield 'construction handshake' => ['malformed_handshake', 'Failed', false];
        yield 'begin acknowledgement' => ['begin_loss', 'Failed', false];
        yield 'first business DML' => ['early_sql_loss', 'Attention', false];
        yield 'late business DML' => ['late_sql_loss', 'Attention', false];
        yield 'rollback acknowledgement' => ['rollback_loss', 'Attention', false];
        yield 'commit acknowledgement lost' => ['commit_ack_loss', 'CommittedAcknowledgementFailure', true];
        yield 'commit never delivered' => ['commit_not_delivered', 'Attention', false];
        yield 'commit delivered after first absence' => ['commit_delayed', 'Attention', true];
        yield 'observer construction failure' => ['observer_connect_loss', 'Attention', true];
        yield 'observer read failure' => ['observer_select_loss', 'Attention', true];
    }

    #[DataProvider('nativeFaults')]
    public function test_real_native_fault_preserves_primary_caller_and_exact_bytes(string $mode, string $expected, bool $committed): void
    {
        $course = Course::factory()->create(['name' => 'Original Course', 'slug' => 'original-course']);
        $courseId = (int) $course->getKey();
        $media = new ManagedCourseMedia($this->directProfile, $this->directory.'/bytes');
        $oldAsset = $media->stage($this->image(), (string) Str::uuid(), 'fault:test');
        (new CourseMutation($this->directProfile))->save((string) Str::uuid(), 'fault:test', $course->id, [], null, $oldAsset);
        $newAsset = $media->stage($this->image('new image bytes'), (string) Str::uuid(), 'fault:test');
        $oldPath = $this->directory.'/bytes/'.DB::table('cms_media_assets')->where('id', $oldAsset)->value('object_key');
        $newPath = $this->directory.'/bytes/'.DB::table('cms_media_assets')->where('id', $newAsset)->value('object_key');
        $oldHash = hash_file('sha256', $oldPath);
        $newHash = hash_file('sha256', $newPath);
        if ($mode === 'rollback_loss') {
            DB::unprepared("CREATE TRIGGER phase_iv_native_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='first native SQL failure'");
        }
        $this->loadCapturedOwner();
        $configuration = config('database.connections.mysql');
        $configuration['port'] = (int) getenv('GE_PHASE_IV_PROXY_PORT');
        $mutation = new CapturedCourseMutation(SharedHostingConnectionProfile::fromConfiguration($configuration));
        $receipt = (string) Str::uuid();
        $caller = $this->direct();
        $context = CourseCallerContext::enroll($caller, $this->directProfile);
        $context->begin();
        $caller->exec("INSERT INTO phase_iv_sentinels (id,value) VALUES (1,'caller pending')");
        $callbacks = 0;
        $warnings = 0;
        $inside = true;
        $handler = static function () use (&$warnings, $caller): bool {
            $warnings++;
            if ($caller->inTransaction()) {
                $caller->commit();
            }

            return true;
        };
        set_error_handler($handler);
        $mask = error_reporting();
        $gc = gc_enabled();
        Event::listen(TransactionCommitting::class, static function () use (&$callbacks, &$inside): void {
            if ($inside) {
                $callbacks++;
            }
        });
        DB::listen(static function () use (&$callbacks, &$inside): void {
            if ($inside) {
                $callbacks++;
            }
        });
        $GLOBALS['phase_iv_native_first'] = null;
        file_put_contents($this->control, json_encode(['run' => $this->run, 'mode' => $mode], JSON_THROW_ON_ERROR));
        try {
            try {
                $mutation->save($receipt, 'fault:test', $courseId, ['name' => 'Changed Course', 'slug' => 'changed-course'], [], $newAsset);
                $this->fail('The test proxy must cause a real native failure.');
            } catch (PDOException $primary) {
                $this->assertSame($GLOBALS['phase_iv_native_first'], $primary, 'The first actual native exception object must reach the caller unchanged.');
                $this->assertSame($expected, $mutation->lastOutcome['state']);
                $nativeError = $primary;
                do {
                    foreach ($nativeError->getTrace() as $frame) {
                        $types = [];
                        foreach ($frame['args'] ?? [] as $argument) {
                            $types[] = get_debug_type($argument);
                        }
                        $diagnostic = json_encode(['class' => $frame['class'] ?? null, 'function' => $frame['function'] ?? null, 'argument_types' => $types, 'object_type' => isset($frame['object']) ? get_debug_type($frame['object']) : null], JSON_THROW_ON_ERROR);
                        if (in_array($frame['function'] ?? null, ['include', 'include_once', 'require', 'require_once'], true)) {
                            $this->assertSame(array_fill(0, count($types), 'string'), $types, $diagnostic);
                        } else {
                            $this->assertTrue(($frame['args'] ?? []) === [], $diagnostic);
                        }
                        $this->assertArrayNotHasKey('object', $frame, $diagnostic);
                    }
                    $nativeError = $nativeError->getPrevious();
                } while ($nativeError !== null);
                if ($mode === 'rollback_loss') {
                    $this->assertStringContainsString('first native SQL failure', $primary->getMessage());
                    $this->assertNotNull($mutation->lastOutcome['secondary']);
                }
            }
            $inside = false;
            $this->assertSame(0, $callbacks);
            $this->assertSame(0, $warnings);
            $this->assertSame($handler, get_error_handler());
            $this->assertSame($mask, error_reporting());
            $this->assertSame($gc, gc_enabled());
            $this->assertTrue($caller->inTransaction());
            $this->assertSame('caller pending', $caller->query('SELECT value FROM phase_iv_sentinels WHERE id=1')->fetchColumn());
            $observer = $this->direct();
            $this->assertSame(0, (int) $observer->query('SELECT COUNT(*) FROM phase_iv_sentinels')->fetchColumn());
            if ($mode === 'commit_delayed') {
                $statement = $observer->prepare('SELECT COUNT(*) FROM cms_mutations WHERE id=?');
                $statement->execute([$receipt]);
                $this->assertSame(0, (int) $statement->fetchColumn(), 'The first absent read must remain Attention while A can still commit.');
                $statement = null;
                file_put_contents($this->control, json_encode(['run' => $this->run, 'mode' => $mode, 'release' => true], JSON_THROW_ON_ERROR));
                $deadline = microtime(true) + 8;
                do {
                    $statement = $observer->prepare('SELECT COUNT(*) FROM cms_mutations WHERE id=? AND completed_at IS NOT NULL');
                    $statement->execute([$receipt]);
                    $seen = (int) $statement->fetchColumn();
                    $statement = null;
                    if ($seen === 1) {
                        break;
                    }
                    usleep(20000);
                } while (microtime(true) < $deadline);
                $this->assertSame(1, $seen, 'The held native commit must later become durable.');
                $this->assertSame('Attention', $mutation->lastOutcome['state']);
            }
            $statement = $observer->prepare('SELECT photo_asset_id FROM courses WHERE id=?');
            $statement->execute([$course->id]);
            $this->assertSame($committed ? $newAsset : $oldAsset, $statement->fetchColumn());
            $statement = null;
            $observer = null;
            $this->assertSame($oldHash, hash_file('sha256', $oldPath));
            $this->assertSame($newHash, hash_file('sha256', $newPath), 'Failure must never synchronously compensate uploaded bytes.');
            $events = $this->events();
            $connections = array_filter($events, static fn (array $event): bool => $event['event'] === 'connection');
            $this->assertCount(str_starts_with($mode, 'commit_') || str_starts_with($mode, 'observer_') ? 2 : 1, $connections, 'Only owner and required observer may connect; no reconnect or retry.');
            if (str_starts_with($mode, 'commit_') || str_starts_with($mode, 'observer_')) {
                $rollbacks = array_filter($events, static fn (array $event): bool => $event['event'] === 'command' && strtoupper(trim($event['sql'])) === 'ROLLBACK');
                $this->assertCount(0, $rollbacks, 'A failed commit must not trigger application rollback.');
            }
            $context->rollBack();
            $context->releaseAfterDisposition();
            $this->assertFalse(NativeMutationBoundary::active());
            $caller->beginTransaction();
            $caller->exec("INSERT INTO phase_iv_sentinels (id,value) VALUES (2,'warning control')");
            trigger_error('Positive warning-handler control outside the protected operation.', E_USER_WARNING);
            $this->assertSame(1, $warnings);
            $this->assertFalse($caller->inTransaction(), 'The installed trap must demonstrably be capable of caller disposition.');
        } finally {
            $inside = false;
            restore_error_handler();
            if ($caller->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
        }
    }

    public function test_application_account_really_has_no_performance_schema_access(): void
    {
        $connection = $this->direct();
        $this->assertSame(1, (int) $connection->query('SELECT @@performance_schema')->fetchColumn());
        $this->assertStringContainsString('11.8.9', $connection->getAttribute(PDO::ATTR_SERVER_VERSION));
        $this->assertStringStartsWith('mysqlnd 8.4.', $connection->getAttribute(PDO::ATTR_CLIENT_VERSION));
        $this->assertSame(1, (int) $connection->query('SELECT @@foreign_key_checks')->fetchColumn());
        $engines = $connection->query("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('courses','cms_mutations','cms_media_assets','cms_asset_admissions','cms_content_documents','cms_document_admissions','cms_media_references','cms_document_holds','course_faq','f_a_q_s','slug_redirects','join_now_queries','testimonials','blog_course','course_categories','teachers')")->fetchAll(PDO::FETCH_COLUMN);
        $this->assertCount(16, $engines);
        $this->assertSame(array_fill(0, 16, 'InnoDB'), $engines);
        foreach (['threads', 'events_transactions_current', 'setup_instruments', 'setup_consumers'] as $table) {
            try {
                $connection->query('SELECT 1 FROM performance_schema.'.$table.' LIMIT 1');
                $this->fail('The application account must not have Performance Schema access.');
            } catch (PDOException $exception) {
                $this->assertSame('42000', $exception->getCode());
                $this->assertSame(1142, $exception->errorInfo[1]);
            }
        }
    }

    public function test_media_rollback_failure_remains_secondary_to_the_exact_first_native_error(): void
    {
        $course = Course::factory()->create();
        $originalMedia = new ManagedCourseMedia($this->directProfile, $this->directory.'/bytes');
        $asset = $originalMedia->stage($this->image(), (string) Str::uuid(), 'media:fault');
        (new CourseMutation($this->directProfile))->save((string) Str::uuid(), 'media:fault', $course->id, [], null, $asset);
        $path = $this->directory.'/bytes/'.DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        $hash = hash_file('sha256', $path);
        DB::unprepared("CREATE TRIGGER phase_iv_media_refusal BEFORE INSERT ON cms_media_assets FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='first native media failure'");
        $this->loadCapturedMedia();
        $configuration = config('database.connections.mysql');
        $configuration['port'] = (int) getenv('GE_PHASE_IV_PROXY_PORT');
        $media = new CapturedManagedCourseMedia(SharedHostingConnectionProfile::fromConfiguration($configuration), $this->directory.'/bytes');
        $GLOBALS['phase_iv_media_first'] = null;
        file_put_contents($this->control, json_encode(['run' => $this->run, 'mode' => 'rollback_loss'], JSON_THROW_ON_ERROR));
        try {
            $media->stage($this->image('failed bytes'), (string) Str::uuid(), 'media:fault');
            $this->fail('The native reservation trigger must reject.');
        } catch (PDOException $primary) {
            $this->assertSame($GLOBALS['phase_iv_media_first'], $primary);
            $this->assertStringContainsString('first native media failure', $primary->getMessage());
            $this->assertStringContainsString(PDOException::class, $media->lastSecondaryFailure);
            $this->assertStringNotContainsString('first native media failure', $media->lastSecondaryFailure);
        }
        $this->assertSame($hash, hash_file('sha256', $path));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'photo_asset_id' => $asset]);
        $this->assertDatabaseCount('cms_media_assets', 1);
        $this->assertCount(1, array_filter($this->events(), static fn (array $event): bool => $event['event'] === 'connection'));
        $this->assertFalse(NativeMutationBoundary::active());
    }

    private function loadCapturedMedia(): void
    {
        $original = file_get_contents(app_path('Services/ManagedCourseMedia.php'));
        $source = str_replace('namespace App\\Services;', 'namespace Tests\\Feature;', $original, $namespaceCount);
        $source = str_replace('final class ManagedCourseMedia', 'final class CapturedManagedCourseMedia', $source, $classCount);
        $needle = '} catch (Throwable $primary) {';
        $capture = "\n            ".'$GLOBALS[\'phase_iv_media_first\'] ??= $primary;';
        $source = str_replace($needle, $needle.$capture, $source, $catchCount);
        $this->assertSame(1, $namespaceCount);
        $this->assertSame(1, $classCount);
        $this->assertSame(3, $catchCount);
        $reconstructed = str_replace(['namespace Tests\\Feature;', 'final class CapturedManagedCourseMedia', $capture], ['namespace App\\Services;', 'final class ManagedCourseMedia', ''], $source);
        $this->assertSame(hash('sha256', $original), hash('sha256', $reconstructed));
        $file = $this->directory.'/captured-media.php';
        file_put_contents($file, $source);
        require $file;
    }

    /** @return iterable<string, array{bool}> */
    public static function callerDispositions(): iterable
    {
        yield 'peer commits' => [true];
        yield 'peer rolls back' => [false];
    }

    #[DataProvider('callerDispositions')]
    public function test_registered_finalizers_are_live_but_never_enter_owned_native_success(bool $commit): void
    {
        $course = Course::factory()->create();
        $media = new ManagedCourseMedia($this->directProfile, $this->directory.'/bytes');
        $asset = $media->stage($this->image(), (string) Str::uuid(), 'finalizers');
        $path = $this->directory.'/bytes/'.DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        $hash = hash_file('sha256', $path);
        $mutation = new CourseMutation($this->directProfile);
        $caller = $this->direct();
        $handler = $this->app->make(ExceptionHandler::class);
        $courseId = (int) $course->getKey();
        $saveReceipt = (string) Str::uuid();
        $deleteReceipt = (string) Str::uuid();
        $attributes = ['name' => 'Native finalizer check'];
        $seen = array_fill_keys(['model', 'query', 'transaction', 'container', 'report', 'render', 'warning'], 0);
        $native = false;
        $control = null;
        $entryTrace = storage_path('app/phase-iv-finalizer-entry.jsonl');
        $trap = static function (string $name) use (&$caller, &$seen, &$native, &$control, $commit, $entryTrace): void {
            if (! $native && $control !== $name) {
                return;
            }
            $seen[$name]++;
            if ($native) {
                $frames = array_map(static fn (array $frame): array => array_intersect_key($frame, array_flip(['file', 'line', 'class', 'function'])), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 12));
                file_put_contents($entryTrace, json_encode(['kind' => $name, 'gc_enabled' => gc_enabled(), 'reporting' => error_reporting(), 'frames' => $frames], JSON_THROW_ON_ERROR)."\n", FILE_APPEND);
            }
            if ($caller instanceof PDO && $caller->inTransaction()) {
                $commit ? $caller->commit() : $caller->rollBack();
            }
        };
        Course::updating(static function () use ($trap): void {
            $trap('model');
        });
        Course::deleting(static function () use ($trap): void {
            $trap('model');
        });
        DB::listen(static function () use ($trap): void {
            $trap('query');
        });
        Event::listen(TransactionCommitting::class, static function () use ($trap): void {
            $trap('transaction');
        });
        $this->app->beforeResolving(static function () use ($trap): void {
            $trap('container');
        });
        $handler->reportable(static function (Throwable $exception) use ($trap): bool {
            $trap('report');

            return false;
        });
        $handler->renderable(static function (Throwable $exception, Request $request) use ($trap): Response {
            $trap('render');

            return new Response('positive render control', 500);
        });
        set_error_handler(static function () use ($trap): bool {
            $trap('warning');

            return true;
        });
        $context = CourseCallerContext::enroll($caller, $this->directProfile);
        $released = false;
        try {
            $context->begin();
            $caller->exec("INSERT INTO phase_iv_sentinels (id,value) VALUES (1,'parent pending')");
            $native = true;
            $mutation->save($saveReceipt, 'finalizers', $courseId, $attributes, null, $asset);
            $mutation->delete($deleteReceipt, 'finalizers', $courseId);
            $native = false;
            $this->assertSame(array_fill_keys(array_keys($seen), 0), $seen);
            $this->assertTrue($caller->inTransaction());
            $observer = $this->direct();
            $this->assertSame(0, (int) $observer->query('SELECT COUNT(*) FROM phase_iv_sentinels')->fetchColumn());
            $observer = null;
            $this->assertSame($hash, hash_file('sha256', $path));
            $commit ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            $released = true;
            $probe = Course::factory()->create();
            $controls = [
                'model' => static fn () => $probe->update(['name' => 'Outside model control']),
                'query' => static fn () => DB::select('SELECT 1'),
                'transaction' => static fn () => DB::transaction(static fn (): null => null),
                'container' => fn () => $this->app->make(\stdClass::class),
                'report' => static fn () => $handler->report(new \LogicException('Outside report control')),
                'render' => static fn () => $handler->render(Request::create('/outside-control'), new \LogicException('Outside render control')),
                'warning' => static fn () => trigger_error('Outside warning control', E_USER_WARNING),
            ];
            $identity = 2;
            foreach ($controls as $name => $invoke) {
                $control = $name;
                $caller->beginTransaction();
                $caller->exec("INSERT INTO phase_iv_sentinels (id,value) VALUES ({$identity},'positive control')");
                $invoke();
                $this->assertGreaterThan(0, $seen[$name], $name.' must be a live registered finalizer.');
                $this->assertFalse($caller->inTransaction(), $name.' must demonstrably dispose B outside the native interval.');
                $observer = $this->direct();
                $this->assertSame($commit ? 1 : 0, (int) $observer->query('SELECT COUNT(*) FROM phase_iv_sentinels WHERE id='.$identity)->fetchColumn());
                $observer = null;
                $identity++;
            }
            $this->assertSame($hash, hash_file('sha256', $path));
        } finally {
            $native = false;
            $control = null;
            restore_error_handler();
            if (! $released) {
                $context->disposeConnection($caller);
                $context->releaseAfterDisposition();
            } elseif ($caller->inTransaction()) {
                $caller->rollBack();
            }
            Course::flushEventListeners();
        }
    }

    #[DataProvider('callerDispositions')]
    public function test_independent_cleanup_cannot_unpin_a_committed_reference_hidden_by_pending_peer_work(bool $commit): void
    {
        $course = Course::factory()->create();
        $courseId = (int) $course->getKey();
        $receipt = (string) Str::uuid();
        $childConfiguration = json_encode(config('database.connections.mysql'), JSON_THROW_ON_ERROR);
        $media = new ManagedCourseMedia($this->directProfile, $this->directory.'/bytes');
        $old = $media->stage($this->image(), (string) Str::uuid(), 'peer');
        $new = $media->stage($this->image('replacement'), (string) Str::uuid(), 'peer');
        $mutation = new CourseMutation($this->directProfile);
        $mutation->save((string) Str::uuid(), 'peer', $course->id, [], null, $old);
        DB::table('cms_media_assets')->where('id', $old)->update(['collect_after' => '2000-01-01 00:00:00']);
        $oldPath = $this->directory.'/bytes/'.DB::table('cms_media_assets')->where('id', $old)->value('object_key');
        $newPath = $this->directory.'/bytes/'.DB::table('cms_media_assets')->where('id', $new)->value('object_key');
        $oldHash = hash_file('sha256', $oldPath);
        $newHash = hash_file('sha256', $newPath);
        $caller = $this->direct();
        $context = CourseCallerContext::enroll($caller, $this->directProfile);
        $context->begin();
        try {
            $context->save($mutation, $receipt, 'peer', $courseId, [], null, $new);
            $child = <<<'PHP'
require $argv[1].'/vendor/autoload.php';
$configuration = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
$profile = App\Support\SharedHostingConnectionProfile::fromConfiguration($configuration);
echo json_encode((new App\Services\ManagedCourseMedia($profile, $argv[2]))->collect(), JSON_THROW_ON_ERROR);
PHP;
            $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', '-r', $child, base_path(), $this->directory.'/bytes']);
            $process->setInput($childConfiguration);
            $process->setTimeout(20);
            $process->run();
            $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput());
            $this->assertSame(0, json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR)['deleted']);
            $this->assertTrue($caller->inTransaction());
            $this->assertSame($oldHash, hash_file('sha256', $oldPath));
            $this->assertSame($newHash, hash_file('sha256', $newPath));
            $this->assertSame($old, DB::table('courses')->where('id', $course->id)->value('photo_asset_id'));
            $commit ? $context->commit() : $context->rollBack();
            $context->releaseAfterDisposition();
            DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
            $this->assertSame(1, $media->collect()['deleted']);
            $this->assertSame($commit ? $newHash : $oldHash, hash_file('sha256', $commit ? $newPath : $oldPath));
            $this->assertFileDoesNotExist($commit ? $oldPath : $newPath);
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
                $context->releaseAfterDisposition();
            }
        }
    }

    private function loadCapturedOwner(): void
    {
        if (class_exists(CapturedCourseMutation::class, false)) {
            return;
        }
        $original = file_get_contents(app_path('Services/CourseMutation.php'));
        $source = str_replace('namespace App\\Services;', 'namespace Tests\\Feature;', $original, $namespaceCount);
        $source = str_replace('final class CourseMutation', 'final class CapturedCourseMutation', $source, $classCount);
        $this->assertSame(1, $namespaceCount);
        $this->assertSame(1, $classCount);
        foreach (['PDOException $claimError' => '$claimError', 'Throwable $primary' => '$primary'] as $catch => $exception) {
            $needle = '} catch ('.$catch.') {';
            $replacement = $needle."\n            ".'$GLOBALS[\'phase_iv_native_first\'] ??= '.$exception.';';
            $source = str_replace($needle, $replacement, $source, $count);
            $this->assertSame(1, $count);
        }
        $reconstructed = str_replace('namespace Tests\\Feature;', 'namespace App\\Services;', $source);
        $reconstructed = str_replace('final class CapturedCourseMutation', 'final class CourseMutation', $reconstructed);
        foreach (['$claimError', '$primary'] as $exception) {
            $reconstructed = str_replace("\n            ".'$GLOBALS[\'phase_iv_native_first\'] ??= '.$exception.';', '', $reconstructed);
        }
        $this->assertSame(hash('sha256', $original), hash('sha256', $reconstructed), 'Only inert exact-primary capture may differ from the production owner.');
        $file = $this->directory.'/captured-owner.php';
        file_put_contents($file, $source);
        require $file;
    }

    private function direct(): PDO
    {
        $state = NativeMutationBoundary::enter();
        try {
            return $this->directProfile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }

    /** @return list<array<string, mixed>> */
    private function events(): array
    {
        $events = [];
        foreach (file(getenv('GE_PHASE_IV_PROXY_EVENTS'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $event = json_decode($line, true, flags: JSON_THROW_ON_ERROR);
            if ($event['run'] === $this->run) {
                $events[] = $event;
            }
        }

        return $events;
    }

    private function image(string $suffix = ''): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('course.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=').$suffix);
    }
}
