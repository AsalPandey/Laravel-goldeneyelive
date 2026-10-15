<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseMutationRejected;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class ManagedCourseMediaTest extends TestCase
{
    private string $database;

    private string $directory;

    private string $originalIgnoreArgs;

    private ManagedCourseMedia $media;

    private CourseMutation $mutation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalIgnoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'phase-iv-media-');
        $this->directory = $this->database.'-bytes';
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->media = new ManagedCourseMedia($profile, $this->directory);
        $this->mutation = new CourseMutation($profile);
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
            $this->app['files']->deleteDirectory($this->directory);
        }
        ini_set('zend.exception_ignore_args', $this->originalIgnoreArgs);
        parent::tearDown();
    }

    public function test_replacement_preserves_old_bytes_until_its_public_snapshot_hold_expires(): void
    {
        $course = Course::factory()->create();
        $first = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, [], null, $first);
        $snapshot = $this->media->snapshot($course->id);
        $firstPath = $this->path($first);
        $hash = hash_file('sha256', $firstPath);
        $second = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, [], null, $second);
        $this->expireAssets();
        $this->assertSame(0, $this->media->collect()['deleted']);
        $this->assertSame($hash, hash_file('sha256', $firstPath));
        $this->assertSame($firstPath, $this->media->heldFile($snapshot['hold'], $first));
        DB::table('cms_document_holds')->update(['expires_at' => '2000-01-01 00:00:00']);
        $this->assertSame(1, $this->media->collect()['deleted']);
        $this->assertFileDoesNotExist($firstPath);
        $this->assertFileExists($this->path($second));
        $this->assertDatabaseHas('cms_media_assets', ['id' => $first, 'state' => 'Deleted']);
    }

    public function test_shared_reference_survives_owner_deletion_and_eventually_collects_after_last_owner(): void
    {
        $courses = Course::factory()->count(2)->create();
        $asset = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        foreach ($courses as $course) {
            $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, [], null, $asset);
        }
        $this->expireAssets();
        $this->mutation->delete((string) Str::uuid(), 'admin:1', $courses[0]->id);
        $this->assertSame(0, $this->media->collect()['deleted']);
        $this->assertFileExists($this->path($asset));
        $this->mutation->delete((string) Str::uuid(), 'admin:1', $courses[1]->id);
        $path = $this->path($asset);
        $this->assertSame(1, $this->media->collect()['deleted']);
        $this->assertFileDoesNotExist($path);
    }

    public function test_genuine_prepared_orphan_collects_without_scanning_or_deleting_legacy_files(): void
    {
        $asset = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        $legacy = $this->directory.'/legacy.png';
        file_put_contents($legacy, 'legacy exact bytes');
        $this->expireAssets();
        $this->assertSame(1, $this->media->collect()['deleted']);
        $this->assertSame('legacy exact bytes', file_get_contents($legacy));
        $this->assertDatabaseHas('cms_media_assets', ['id' => $asset, 'state' => 'Deleted']);
        $this->assertSame(0, $this->media->collect()['deleted']);
    }

    public function test_same_upload_identity_never_overwrites_bytes_and_conflicting_retry_rejects(): void
    {
        $receipt = (string) Str::uuid();
        $firstUpload = $this->image();
        $asset = $this->media->stage($firstUpload, $receipt, 'admin:1');
        $hash = hash_file('sha256', $this->path($asset));
        $this->assertSame($asset, $this->media->stage($firstUpload, $receipt, 'admin:1'));
        try {
            $this->media->stage($this->image('different fixture bytes'), $receipt, 'admin:1');
            $this->fail('A conflicting identity must reject.');
        } catch (CourseMutationRejected $exception) {
            $this->assertSame('photo', $exception->field);
            $this->assertSame($hash, hash_file('sha256', $this->path($asset)));
            $this->assertDatabaseCount('cms_media_assets', 1);
        }
    }

    public function test_draft_preview_hold_cannot_authorize_public_serving(): void
    {
        $course = Course::factory()->inactive()->create();
        $asset = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, [], null, $asset);
        $this->assertNull($this->media->snapshot($course->id));
        $preview = $this->media->snapshot($course->id, 'user:1');
        $this->assertNull($this->media->heldFile($preview['hold'], $asset));
        $this->assertSame($this->path($asset), $this->media->heldFile($preview['hold'], $asset, 'user:1'));
        $this->expireAssets();
        $this->assertSame(0, $this->media->collect()['deleted']);
    }

    public function test_protected_assets_cannot_starve_a_genuine_orphan_with_a_small_cleanup_limit(): void
    {
        $course = Course::factory()->create();
        $protected = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, [], null, $protected);
        $orphan = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        DB::table('cms_media_assets')->where('id', $protected)->update(['collect_after' => '1999-01-01 00:00:00']);
        DB::table('cms_media_assets')->where('id', $orphan)->update(['collect_after' => '2000-01-01 00:00:00']);
        $orphanPath = $this->path($orphan);
        $this->assertSame(1, $this->media->collect(1)['deleted']);
        $this->assertFileExists($this->path($protected));
        $this->assertFileDoesNotExist($orphanPath);
    }

    private function image(string $suffix = ''): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('course.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=').$suffix);
    }

    public function test_permanent_backup_hold_pins_bytes_without_minting_a_public_url(): void
    {
        $course = Course::factory()->create();
        $asset = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        $result = $this->mutation->save((string) Str::uuid(), 'admin:1', $course->id, [], null, $asset);
        $hold = (string) Str::uuid();
        DB::table('cms_document_holds')->insert(['id' => $hold, 'document_id' => $result['document_id'], 'kind' => 'Backup', 'audience' => 'backup:qualification', 'expires_at' => null]);
        $this->mutation->delete((string) Str::uuid(), 'admin:1', $course->id);
        $path = $this->path($asset);
        $hash = hash_file('sha256', $path);
        $this->expireAssets();
        $this->assertSame(0, $this->media->collect()['deleted']);
        $this->assertNull($this->media->heldFile($hold, $asset));
        $this->assertSame($hash, hash_file('sha256', $path));
        DB::table('cms_document_holds')->where('id', $hold)->delete();
        $this->assertSame(1, $this->media->collect()['deleted']);
        $this->assertFileDoesNotExist($path);
    }

    public function test_invalid_filesystem_target_is_truthfully_failed_and_recoverable_without_reopening_admission(): void
    {
        $asset = $this->media->stage($this->image(), (string) Str::uuid(), 'admin:1');
        $path = $this->path($asset);
        unlink($path);
        mkdir($path);
        $this->expireAssets();
        $this->assertSame(1, $this->media->collect()['failed']);
        $this->assertDatabaseHas('cms_media_assets', ['id' => $asset, 'state' => 'Retiring']);
        $this->assertDatabaseMissing('cms_asset_admissions', ['asset_id' => $asset]);
        rmdir($path);
        $this->assertSame(1, $this->media->collect()['deleted']);
        $this->assertDatabaseHas('cms_media_assets', ['id' => $asset, 'state' => 'Deleted']);
    }

    private function path(string $asset): string
    {
        return $this->directory.'/'.DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
    }

    private function expireAssets(): void
    {
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
    }
}
