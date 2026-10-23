<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\BrandingFieldCatalogue;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingBrandingNativeFaultTest extends TestCase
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
        config(['goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_branding' => false]);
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
        unset($GLOBALS['phase_iv_branding_native_first'], $GLOBALS['phase_iv_media_first']);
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
        $post = SiteSetting::create(['key' => 'about_image', 'value' => '', 'type' => 'image']);
        $noticeId = (int) $post->getKey();
        $media = new ManagedCourseMedia($this->directProfile, $this->directory.'/bytes');
        $oldAsset = $media->stage($this->image(), (string) Str::uuid(), 'fault:test', 'branding:about_image');
        (new CourseMutation($this->directProfile))->saveBranding((string) Str::uuid(), 'fault:test', ['about_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version($post->getAttributes()), 'asset' => $oldAsset]]);
        $version = BrandingFieldCatalogue::version((array) DB::table('site_settings')->where('id', $post->id)->first());
        $newAsset = $media->stage($this->image('new image bytes'), (string) Str::uuid(), 'fault:test', 'branding:about_image');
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
        $mutation = new CapturedBrandingMutation(SharedHostingConnectionProfile::fromConfiguration($configuration));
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
        $GLOBALS['phase_iv_branding_native_first'] = null;
        file_put_contents($this->control, json_encode(['run' => $this->run, 'mode' => $mode], JSON_THROW_ON_ERROR));
        try {
            try {
                $mutation->saveBranding($receipt, 'fault:test', ['about_image' => ['value' => '', 'expected' => $version, 'asset' => $newAsset]]);
                $this->fail('The test proxy must cause a real native failure.');
            } catch (PDOException $primary) {
                $this->assertSame($GLOBALS['phase_iv_branding_native_first'], $primary, 'The first actual native exception object must reach the caller unchanged.');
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
            $statement = $observer->prepare('SELECT image_asset_id FROM site_settings WHERE id=?');
            $statement->execute([$post->id]);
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

    private function loadCapturedOwner(): void
    {
        if (class_exists(CapturedBrandingMutation::class, false)) {
            return;
        }
        $original = file_get_contents(app_path('Services/CourseMutation.php'));
        $source = str_replace('namespace App\\Services;', 'namespace Tests\\Feature;', $original, $namespaceCount);
        $source = str_replace('final class CourseMutation', 'final class CapturedBrandingMutation', $source, $classCount);
        $this->assertSame(1, $namespaceCount);
        $this->assertSame(1, $classCount);
        foreach (['PDOException $claimError' => '$claimError', 'Throwable $primary' => '$primary'] as $catch => $exception) {
            $needle = '} catch ('.$catch.') {';
            $replacement = $needle."\n            ".'$GLOBALS[\'phase_iv_branding_native_first\'] ??= '.$exception.';';
            $source = str_replace($needle, $replacement, $source, $count);
            $this->assertSame(1, $count);
        }
        $reconstructed = str_replace('namespace Tests\\Feature;', 'namespace App\\Services;', $source);
        $reconstructed = str_replace('final class CapturedBrandingMutation', 'final class CourseMutation', $reconstructed);
        foreach (['$claimError', '$primary'] as $exception) {
            $reconstructed = str_replace("\n            ".'$GLOBALS[\'phase_iv_branding_native_first\'] ??= '.$exception.';', '', $reconstructed);
        }
        $this->assertSame(hash('sha256', $original), hash('sha256', $reconstructed), 'Only inert exact-primary capture may differ from the production owner.');
        $evidence = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
        if ($evidence) {
            if (! is_dir($evidence)) {
                mkdir($evidence, 0700, true);
            }
            file_put_contents($evidence.'/captured-branding-owner.php', $source);
            file_put_contents($evidence.'/captured-branding-owner-hashes.json', json_encode(['production' => hash('sha256', $original), 'executed_capture' => hash('sha256', $source), 'reconstructed' => hash('sha256', $reconstructed), 'only_inert_capture_differs' => $original === $reconstructed], JSON_THROW_ON_ERROR));
        }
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
