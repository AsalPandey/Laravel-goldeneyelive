<?php

namespace Tests\Feature;

use App\Mail\ContactMail;
use App\Models\BlogPost;
use App\Models\Contact;
use App\Models\Course;
use App\Models\FAQ;
use App\Models\Notice;
use App\Models\ServicePillar;
use App\Models\User;
use App\Support\UploadTransactionSafety;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HostingerSupportedOperationsTest extends TestCase
{
    use DatabaseTruncation;

    protected function beforeTruncatingDatabase(): void
    {
        static::$allTables = [];
        if (DB::connection()->getDriverName() === 'sqlite') {
            RefreshDatabaseState::$migrated = false;
        }
    }

    public function createApplication(): Application
    {
        $previous = [getenv('GOLDENEYE_RELEASE_CONTAINMENT'), $_ENV['GOLDENEYE_RELEASE_CONTAINMENT'] ?? null, $_SERVER['GOLDENEYE_RELEASE_CONTAINMENT'] ?? null];
        putenv('GOLDENEYE_RELEASE_CONTAINMENT=true');
        $_ENV['GOLDENEYE_RELEASE_CONTAINMENT'] = $_SERVER['GOLDENEYE_RELEASE_CONTAINMENT'] = 'true';
        try {
            return parent::createApplication();
        } finally {
            $previous[0] === false ? putenv('GOLDENEYE_RELEASE_CONTAINMENT') : putenv('GOLDENEYE_RELEASE_CONTAINMENT='.$previous[0]);
            foreach (['_ENV' => 1, '_SERVER' => 2] as $global => $index) {
                if ($previous[$index] === null) {
                    unset($GLOBALS[$global]['GOLDENEYE_RELEASE_CONTAINMENT']);
                } else {
                    $GLOBALS[$global]['GOLDENEYE_RELEASE_CONTAINMENT'] = $previous[$index];
                }
            }
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
    }

    protected function tearDown(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            RefreshDatabaseState::$migrated = false;
        }
        parent::tearDown();
    }

    public function test_public_pages_and_existing_content_are_readable(): void
    {
        $course = Course::factory()->create(['status' => 'active', 'category_id' => null]);
        $post = BlogPost::factory()->create(['status' => 'published', 'published_at' => now()->subDay()]);
        $this->get('/courses')->assertStatus(301)->assertRedirect(route('courses-all'));
        foreach (['/', '/about', '/catalogue', '/courses-all', '/courses/'.$course->slug, '/blog', '/blog/'.$post->slug, '/for-students', '/for-parents', '/study-abroad-guidance', '/job-computer-skills', '/join-now', '/contact', '/sitemap.xml', '/robots.txt'] as $uri) {
            $this->get($uri)->assertOk();
        }
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public function test_faq_crud_and_pivot_sync_work(): void
    {
        $course = Course::factory()->create(['status' => 'active']);
        $payload = ['question' => 'Containment question?', 'answer' => '<p>Existing information</p>', 'status' => 'active', 'courses' => [$course->id]];
        $this->post('/admin/faq', $payload)->assertSessionHasNoErrors()->assertRedirect();
        $faq = FAQ::where('question', $payload['question'])->sole();
        $this->assertTrue($faq->courses()->whereKey($course->id)->exists());
        $this->put('/admin/faq/'.$faq->id, [...$payload, 'answer' => 'Updated answer', 'courses' => []])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Updated answer', $faq->fresh()->answer);
        $this->assertSame(0, $faq->courses()->count());
        $this->delete('/admin/faq/'.$faq->id)->assertRedirect();
        $this->assertModelMissing($faq);
    }

    public function test_service_pillar_crud_and_seo_settings_work(): void
    {
        $payload = ['title' => 'Containment pillar', 'summary' => 'Ordinary CMS write', 'status' => 'active'];
        $this->post('/admin/service-pillars', $payload)->assertSessionHasNoErrors()->assertRedirect();
        $pillar = ServicePillar::where('title', $payload['title'])->sole();
        $this->put('/admin/service-pillars/'.$pillar->id, [...$payload, 'summary' => 'Updated'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Updated', $pillar->fresh()->summary);
        $this->delete('/admin/service-pillars/'.$pillar->id)->assertRedirect();
        $this->assertModelMissing($pillar);
        $this->post('/admin/seo/update', ['meta_title' => 'Supported SEO'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('site_settings', ['key' => 'meta_title', 'value' => 'Supported SEO']);
    }

    public function test_supported_status_controls_preserve_media_references(): void
    {
        $course = Course::factory()->create(['status' => 'active']);
        $path = $course->photo;
        $this->patch('/admin/courses/'.$course->id.'/toggle-status')->assertRedirect();
        $this->patch('/admin/courses/'.$course->id.'/toggle-featured')->assertRedirect();
        $this->assertSame('inactive', $course->fresh()->status);
        $this->assertSame($path, $course->fresh()->photo);
        $notice = Notice::factory()->create(['status' => 'inactive']);
        $this->patch('/admin/notices/'.$notice->id.'/toggle')->assertStatus(503);
        $this->assertSame('inactive', $notice->fresh()->status);
    }

    public function test_clean_rollback_savepoints_callbacks_and_reconnect_work(): void
    {
        $owner = DB::connection();
        $owner->beginTransaction();
        $owner->table('site_settings')->insert(['key' => 'outer', 'value' => 'pending']);
        $owner->beginTransaction();
        $owner->table('site_settings')->insert(['key' => 'inner', 'value' => 'reverted']);
        $owner->rollBack();
        $this->assertFalse($owner->table('site_settings')->where('key', 'inner')->exists());
        $called = false;
        $owner->afterCommit(function () use (&$called): void {
            $called = true;
            cache()->put('ordinary-callback', 'committed');
        });
        $owner->commit();
        $this->assertTrue($called);
        $this->assertSame('committed', cache()->get('ordinary-callback'));
        $owner->beginTransaction();
        $owner->table('site_settings')->insert(['key' => 'clean-rollback', 'value' => 'reverted']);
        $owner->rollBack();
        $this->assertDatabaseMissing('site_settings', ['key' => 'clean-rollback']);
        if ($owner->getDriverName() === 'mysql') {
            DB::reconnect($owner->getName());
            $this->assertDatabaseHas('site_settings', ['key' => 'outer']);
        }
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public function test_inquiry_join_now_newsletter_and_submission_administration_work(): void
    {
        Mail::fake();
        $this->post('/contact', ['name' => 'Contained Inquiry', 'phone' => '9841234567', 'email' => 'inquiry@example.test', 'subject' => 'Course question', 'message' => 'Please call about course timing.'])->assertSessionHasNoErrors()->assertRedirect();
        $contact = Contact::where('email', 'inquiry@example.test')->sole();
        $this->post('/join-now', ['full_name' => 'Contained Join', 'phone' => '9841234567'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('join_now_queries', ['firstName' => 'Contained']);
        $this->post('/newsletter', ['email' => 'newsletter@example.test'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('news_letters', ['email' => 'newsletter@example.test']);
        $this->delete('/admin/submissions/contacts/'.$contact->id)->assertRedirect();
        $this->assertSoftDeleted($contact);
        Mail::assertQueued(ContactMail::class, 2);
    }

    public function test_permanent_staff_addresses_remain_protected_with_case_insensitive_storage(): void
    {
        foreach (config('goldeneye.permanent_admin_emails') as $email) {
            $staff = User::factory()->create(['email' => strtoupper($email)]);
            $staff->assignRole('Staff');
            $this->assertTrue($staff->isPermanentAdmin());
            $this->delete(route('admin.staff.destroy', $staff))->assertForbidden();
            $this->assertModelExists($staff);
            $this->assertTrue($staff->fresh()->hasRole('Staff'));
        }
    }

    public function test_staff_foreign_key_rejection_preserves_the_account_and_roles_without_a_fixture_transaction(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->assertSame(0, DB::connection()->transactionLevel());
        Schema::create('containment_staff_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
        });
        try {
            DB::table('containment_staff_links')->insert(['user_id' => $staff->id]);
            $this->delete(route('admin.staff.destroy', $staff))->assertSessionHasErrors('staff');
            $this->assertModelExists($staff);
            $this->assertTrue($staff->fresh()->hasRole('Staff'));
            $this->assertDatabaseCount('containment_staff_links', 1);
            $this->assertSame(0, DB::connection()->transactionLevel());
        } finally {
            Schema::dropIfExists('containment_staff_links');
        }
    }
}
