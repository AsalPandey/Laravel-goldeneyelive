<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Notice;
use App\Models\User;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CmsDateTime;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Cache\Events\ForgettingKey;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use LogicException;
use PDOException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Tests\TestCase;

final class SharedHostingNoticeRestorationTest extends TestCase
{
    private string $database;

    private string $ignoreArgs;

    private string $mediaDirectory;

    private SharedHostingConnectionProfile $profile;

    private CourseMutation $mutation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ignoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-notice-');
        config(['goldeneye.phase_iv_notices' => false, 'goldeneye.phase_iv_categories' => false, 'goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_blog' => false, 'goldeneye.release_containment' => true]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->mutation = new CourseMutation($this->profile);
        $this->mediaDirectory = sys_get_temp_dir().'/ge-notice-media-'.Str::uuid();
        $this->app->instance(SharedHostingConnectionProfile::class, $this->profile);
        $this->app->instance(CourseMutation::class, $this->mutation);
        $this->app->instance(ManagedCourseMedia::class, new ManagedCourseMedia($this->profile, $this->mediaDirectory));
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        }
        if (isset($this->ignoreArgs)) {
            ini_set('zend.exception_ignore_args', $this->ignoreArgs);
        }
        if (isset($this->mediaDirectory) && str_starts_with($this->mediaDirectory, sys_get_temp_dir().'/ge-notice-media-')) {
            File::deleteDirectory($this->mediaDirectory);
        }
        parent::tearDown();
    }

    /** @return array<string, mixed> */
    private function payload(array $changes = []): array
    {
        return array_replace(['title' => 'Original announcement', 'subtitle' => 'Academy information', 'status' => 'active', 'display_type' => 'popup', 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'notice/v1'], $changes);
    }

    public function test_notice_opt_in_restores_creation_and_exact_receipt_replay(): void
    {
        config(['goldeneye.phase_iv_notices' => true]);
        $payload = $this->payload();
        $this->post(route('admin.notices.store'), $payload)->assertRedirect(route('admin.notices.index'))->assertSessionHasNoErrors();
        $this->post(route('admin.notices.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('notices', 1);
        $this->assertDatabaseHas('cms_mutations', ['scope' => 'notice/v1', 'id' => $payload['mutation_id'], 'action' => 'notice.save']);
        $payload['title'] = 'Receipt conflict';
        $this->post(route('admin.notices.store'), $payload)->assertSessionHasErrors('mutation_id');
        $this->assertDatabaseHas('notices', ['title' => 'Original announcement']);
    }

    public function test_disabled_quick_toggle_is_contained(): void
    {
        $notice = Notice::factory()->create(['status' => 'inactive']);
        $this->patch(route('admin.notices.toggle', $notice))->assertStatus(503);
        $this->assertSame('inactive', $notice->fresh()->status);
    }

    public function test_stale_edit_rejects_without_overwriting_newer_content(): void
    {
        $notice = Notice::factory()->create();
        config(['goldeneye.phase_iv_notices' => true]);
        $this->put(route('admin.notices.update', $notice), $this->payload(['notice_revision' => 0, 'title' => 'First edit']))->assertSessionHasNoErrors();
        $this->put(route('admin.notices.update', $notice), $this->payload(['notice_revision' => 0, 'title' => 'Stale edit']))->assertSessionHasErrors('notice_revision');
        $this->assertDatabaseHas('notices', ['id' => $notice->id, 'title' => 'First edit', 'content_revision' => 1]);
    }

    public function test_staff_creation_is_inactive_and_later_mutations_are_forbidden(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff);
        config(['goldeneye.phase_iv_notices' => true]);
        $this->post(route('admin.notices.store'), $this->payload())->assertSessionHasNoErrors();
        $notice = Notice::firstOrFail();
        $this->assertSame('inactive', $notice->status);
        $this->put(route('admin.notices.update', $notice), $this->payload())->assertForbidden();
        $this->patch(route('admin.notices.toggle', $notice), $this->payload())->assertForbidden();
        $this->delete(route('admin.notices.destroy', $notice), $this->payload())->assertForbidden();
        auth()->logout();
        $this->post(route('admin.notices.store'), $this->payload())->assertRedirect(route('login'));
    }

    public function test_activation_displaces_only_live_same_surface_and_content_edit_preserves_peers(): void
    {
        $live = Notice::factory()->create(['title' => 'Live popup', 'status' => 'active', 'display_type' => 'popup', 'starts_at' => null, 'expires_at' => null]);
        $bar = Notice::factory()->create(['title' => 'Live bar', 'status' => 'active', 'display_type' => 'bar', 'starts_at' => null, 'expires_at' => null]);
        config(['goldeneye.phase_iv_notices' => true]);
        $this->post(route('admin.notices.store'), $this->payload(['starts_at' => now()->addDays(2)->format('Y-m-d H:i:s')]))->assertSessionHasNoErrors();
        $this->assertSame('active', $live->fresh()->status);
        $this->put(route('admin.notices.update', $live), $this->payload(['title' => 'Ordinary content edit']))->assertSessionHasNoErrors();
        $this->assertSame('active', $bar->fresh()->status);
        $this->post(route('admin.notices.store'), $this->payload(['display_type' => 'standard']))->assertSessionHasNoErrors();
        $this->assertSame('inactive', $live->fresh()->status);
        $this->assertSame('active', $bar->fresh()->status);
        $this->assertDatabaseHas('notices', ['id' => $live->id, 'content_revision' => 2]);
    }

    public function test_current_public_content_bypasses_stale_cache_and_remains_escaped(): void
    {
        $notice = Notice::factory()->create(['status' => 'active', 'display_type' => 'bar', 'starts_at' => null, 'expires_at' => null]);
        $this->get('/')->assertOk();
        config(['goldeneye.phase_iv_notices' => true]);
        $this->mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, ['title' => '<script>alert(1)</script>']);
        $this->get('/')->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        $this->mutation->deleteNotice((string) Str::uuid(), 'test', $notice->id);
        $this->get('/')->assertOk()->assertDontSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_display_versions_change_only_for_established_public_intent(): void
    {
        $notice = Notice::factory()->create(['display_version' => 7, 'status' => 'inactive']);
        $this->mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, ['delay_seconds' => 23]);
        $this->assertSame(7, $notice->fresh()->display_version);
        $this->mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, ['title' => 'Changed content']);
        $this->assertSame(8, $notice->fresh()->display_version);
        $this->mutation->toggleNotice((string) Str::uuid(), 'test', $notice->id);
        $this->assertSame(9, $notice->fresh()->display_version);
        $this->mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, ['_reset_dismissal' => true]);
        $this->assertSame(10, $notice->fresh()->display_version);
    }

    public function test_late_failure_rolls_back_peer_publication_document_and_receipt(): void
    {
        $live = Notice::factory()->create(['status' => 'active', 'starts_at' => null, 'expires_at' => null]);
        DB::unprepared(DB::connection()->getDriverName() === 'sqlite' ? "CREATE TRIGGER notice_refusal BEFORE INSERT ON cms_content_documents BEGIN SELECT RAISE(ABORT, 'late notice failure'); END" : "CREATE TRIGGER notice_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='late notice failure'");
        try {
            $this->mutation->saveNotice((string) Str::uuid(), 'test', null, ['title' => 'Failed activation']);
            $this->fail('Late SQL must reject.');
        } catch (PDOException) {
            $this->assertSame('active', $live->fresh()->status);
            $this->assertDatabaseCount('notices', 1);
            $this->assertDatabaseCount('cms_mutations', 0);
            $this->assertDatabaseCount('cms_content_documents', 0);
        }
    }

    public function test_images_are_held_across_replacement_and_delete_replay(): void
    {
        config(['goldeneye.phase_iv_notices' => true]);
        $upload = UploadedFile::fake()->createWithContent('notice.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl6ZxkAAAAASUVORK5CYII='));
        $this->post(route('admin.notices.store'), $this->payload(['image' => $upload]))->assertSessionHasNoErrors();
        $notice = Notice::firstOrFail();
        $media = app(ManagedCourseMedia::class);
        $snapshot = $media->snapshot($notice->id, 'public', 'notice');
        $this->assertNotNull($snapshot['asset']);
        $url = route('courses.managed-media', ['hold' => $snapshot['hold'], 'asset' => $snapshot['asset']]);
        $this->get($url)->assertOk();
        $this->put(route('admin.notices.update', $notice), $this->payload(['remove_image' => true]))->assertSessionHasNoErrors();
        $this->get($url)->assertOk();
        $identity = ['mutation_id' => (string) Str::uuid(), 'mutation_scope' => 'notice/v1'];
        $this->delete(route('admin.notices.destroy', $notice), $identity)->assertSessionHasNoErrors();
        $this->delete(route('admin.notices.destroy', $notice), $identity)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('notices', 0);
        $this->get($url)->assertOk();
    }

    public function test_managed_announcement_bar_dismissal_identity_is_stable_across_requests(): void
    {
        $notice = Notice::factory()->create(['display_type' => 'bar']);
        config(['goldeneye.phase_iv_notices' => true]);
        $media = app(ManagedCourseMedia::class);
        $image = UploadedFile::fake()->createWithContent('bar.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII='));
        $asset = $media->stage($image, (string) Str::uuid(), 'test', 'notice');
        $this->mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, [], $asset);
        preg_match('/data-notice-version="([a-f0-9]{40})"/', $this->get('/')->assertOk()->getContent(), $first);
        preg_match('/data-notice-version="([a-f0-9]{40})"/', $this->get('/')->assertOk()->getContent(), $second);
        $this->assertArrayHasKey(1, $first);
        $this->assertSame($first[1], $second[1]);
    }

    public function test_mixed_brand_normalization_cannot_bypass_release_containment(): void
    {
        $this->expectException(ServiceUnavailableHttpException::class);
        $this->artisan('goldeneye:normalize-brand-copy')->run();
    }

    public function test_existing_edit_form_and_actions_expose_native_identities_without_managed_paths(): void
    {
        $notice = Notice::factory()->create();
        config(['goldeneye.phase_iv_notices' => true]);
        $this->get(route('admin.notices.create'))->assertOk()->assertSee('name="mutation_scope"', false);
        $this->get(route('admin.notices.edit', $notice))->assertOk()->assertSee('name="notice_revision"', false);
        $this->get(route('admin.notices.index'))->assertOk()->assertSee('Permanently delete this notice?')->assertSee('name="mutation_id"', false);
    }

    public function test_caller_child_rollback_and_late_failure_preserve_parent_and_continuation(): void
    {
        $notice = Notice::factory()->create(['title' => 'Original']);
        $state = NativeMutationBoundary::enter();
        try {
            $caller = $this->profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $context->saveNotice($this->mutation, (string) Str::uuid(), 'caller', $notice->id, ['title' => 'Rolled back']);
            $context->rollBack();
        } finally {
            $context->releaseAfterDisposition();
        }
        $this->assertSame('Original', $notice->fresh()->title);
        $this->assertDatabaseCount('cms_mutations', 0);
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $caller->exec("UPDATE notices SET badge='Parent sentinel' WHERE id=".$notice->id);
            try {
                $context->saveNotice($this->mutation, (string) Str::uuid(), 'caller', $notice->id, ['title' => str_repeat('x', 61)]);
                $this->fail('Invalid child must reject.');
            } catch (CourseMutationRejected) {
                $this->assertTrue($caller->inTransaction());
            }
            $context->saveNotice($this->mutation, (string) Str::uuid(), 'caller', $notice->id, ['title' => 'Continued']);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            } $context->releaseAfterDisposition();
        }
        $this->assertDatabaseHas('notices', ['id' => $notice->id, 'title' => 'Continued', 'badge' => 'Parent sentinel']);
    }

    public function test_cache_failure_is_pending_and_recovery_keeps_public_content_current(): void
    {
        $notice = Notice::factory()->create(['title' => 'Before cache failure', 'display_type' => 'bar']);
        $this->get('/')->assertOk();
        config(['goldeneye.phase_iv_notices' => true]);
        $this->mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, ['title' => 'After cache failure']);
        Event::listen(ForgettingKey::class, static function (): void {
            throw new \RuntimeException('cache unavailable');
        });
        $result = app(CourseCacheInvalidation::class)->flush('notice');
        $this->assertTrue($result['pending']);
        $this->get('/')->assertOk()->assertSee('After cache failure')->assertDontSee('Before cache failure');
        Event::forget(ForgettingKey::class);
        $this->artisan('courses:recover', ['--limit' => 1])->assertSuccessful();
        $this->assertSame([], $this->mutation->pendingCacheReceipts('notice'));
    }

    public function test_existing_schedule_filters_and_legacy_dates_are_preserved(): void
    {
        $notice = Notice::factory()->create(['starts_at' => '2025-01-01 00:00:23', 'expires_at' => '2030-01-01 00:00:47']);
        $before = $notice->fresh()->getRawOriginal();
        config(['goldeneye.phase_iv_notices' => true]);
        $this->put(route('admin.notices.update', $notice), $this->payload(['starts_at' => CmsDateTime::forStaffInput($notice->starts_at), 'expires_at' => CmsDateTime::forStaffInput($notice->expires_at)]))->assertSessionHasNoErrors();
        $this->assertSame($before['starts_at'], $notice->fresh()->getRawOriginal('starts_at'));
        $this->assertSame($before['expires_at'], $notice->fresh()->getRawOriginal('expires_at'));
        $this->assertSame($before['created_at'], $notice->fresh()->getRawOriginal('created_at'));
        $future = $this->mutation->saveNotice((string) Str::uuid(), 'test', null, ['title' => 'Future notice', 'starts_at' => gmdate('Y-m-d H:i:s', time() + 86400)]);
        $this->assertNull(app(ManagedCourseMedia::class)->snapshot($future['id'], 'public', 'notice'));
        $this->assertNotNull(app(ManagedCourseMedia::class)->snapshot($future['id'], 'user:'.auth()->id(), 'notice'));
        $this->assertTrue(Notice::currentlyEligible()->whereKey($notice->id)->exists());
    }

    public function test_invalid_inputs_do_not_stage_media_or_write_receipts(): void
    {
        config(['goldeneye.phase_iv_notices' => true]);
        foreach ([['title' => str_repeat('x', 61)], ['link' => 'javascript:alert(1)'], ['delay_seconds' => 61], ['display_type' => 'new-surface'], ['image_path' => '../.env']] as $change) {
            $this->post(route('admin.notices.store'), $this->payload($change))->assertSessionHasErrors();
        }
        $this->assertDatabaseCount('notices', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertDatabaseCount('cms_media_assets', 0);
    }

    public function test_bulk_writers_and_changed_model_owner_keys_reject(): void
    {
        $notice = Notice::factory()->create();
        $other = Notice::factory()->create();
        config(['goldeneye.phase_iv_notices' => true]);
        try {
            Notice::query()->update(['title' => 'Bulk bypass']);
            $this->fail('Bulk writer must reject.');
        } catch (LogicException) {
            $this->assertDatabaseCount('cms_mutations', 0);
        }
        $notice->forceFill(['id' => $other->id]);
        try {
            $notice->save();
            $this->fail('Owner redirection must reject.');
        } catch (LogicException) {
            $this->assertDatabaseCount('cms_mutations', 0);
        }
        $notice = Notice::findOrFail($other->id);
        $notice->delete();
        try {
            $notice->save();
            $this->fail('Deleted model must reject resurrection.');
        } catch (LogicException) {
            $this->assertDatabaseMissing('notices', ['id' => $other->id]);
        }
    }

    public function test_old_receipt_replay_preserves_original_date_precision_after_later_date_edit(): void
    {
        $notice = Notice::factory()->create(['starts_at' => '2025-01-01 00:00:23']);
        config(['goldeneye.phase_iv_notices' => true]);
        $payload = $this->payload(['starts_at' => CmsDateTime::forStaffInput($notice->starts_at)]);
        $this->put(route('admin.notices.update', $notice), $payload)->assertSessionHasNoErrors();
        $this->put(route('admin.notices.update', $notice), $this->payload(['starts_at' => '2025-02-01T05:45']))->assertSessionHasNoErrors();
        $this->put(route('admin.notices.update', $notice), $payload)->assertSessionHasNoErrors();
        $this->assertSame('2025-02-01 00:00:00', $notice->fresh()->getRawOriginal('starts_at'));
    }

    public function test_notice_and_course_share_assets_without_premature_collection(): void
    {
        $notice = Notice::factory()->create(['status' => 'inactive']);
        $course = Course::factory()->create();
        $media = app(ManagedCourseMedia::class);
        $image = UploadedFile::fake()->createWithContent('shared.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII='));
        $asset = $media->stage($image, (string) Str::uuid(), 'test', 'notice');
        $this->mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, [], $asset);
        $this->mutation->save((string) Str::uuid(), 'test', $course->id, [], null, $asset);
        $path = $this->mediaDirectory.'/'.DB::table('cms_media_assets')->where('id', $asset)->value('object_key');
        $hash = hash_file('sha256', $path);
        $this->mutation->deleteNotice((string) Str::uuid(), 'test', $notice->id);
        DB::table('cms_media_assets')->update(['collect_after' => '2000-01-01 00:00:00']);
        $this->assertSame(0, $media->collect()['deleted']);
        $this->assertSame($hash, hash_file('sha256', $path));
        $this->mutation->delete((string) Str::uuid(), 'test', $course->id);
        $this->assertSame(1, $media->collect()['deleted']);
        $this->assertFileDoesNotExist($path);
    }

    public function test_managed_notice_images_render_on_public_admin_and_preview_surfaces(): void
    {
        $notice = Notice::factory()->create(['display_type' => 'popup']);
        config(['goldeneye.phase_iv_notices' => true]);
        $media = app(ManagedCourseMedia::class);
        $image = UploadedFile::fake()->createWithContent('popup.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII='));
        $asset = $media->stage($image, (string) Str::uuid(), 'test', 'notice');
        $this->mutation->saveNotice((string) Str::uuid(), 'test', $notice->id, [], $asset);
        foreach (['/', route('admin.notices.index'), route('admin.notices.edit', $notice), route('admin.notices.preview', $notice)] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertMatchesRegularExpression('~<img[^>]*src="[^" ]*/cms-media/[^" ]+"~', $html);
        }
    }
}
