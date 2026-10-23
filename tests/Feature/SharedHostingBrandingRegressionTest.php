<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\SharedHostingConnectionProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class SharedHostingBrandingRegressionTest extends TestCase
{
    private string $database;

    protected function setUp(): void
    {
        parent::setUp();
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-branding-regression-');
        config(['goldeneye.release_containment' => false, 'goldeneye.phase_iv_branding' => false]);
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default')));
        $this->app->instance(CourseMutation::class, new CourseMutation($profile));
        $this->app->instance(ManagedCourseMedia::class, new ManagedCourseMedia($profile, sys_get_temp_dir().'/ge-branding-regression-media'));
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin)->withoutVite();
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        }
        parent::tearDown();
    }

    public function test_stale_branding_form_cannot_overwrite_a_committed_edit(): void
    {
        SiteSetting::create(['key' => 'hero_title', 'value' => 'Original title', 'type' => 'text']);
        $version = hash('sha256', json_encode([true, 'Original title', 'text', null, 0], JSON_THROW_ON_ERROR));
        config(['goldeneye.phase_iv_branding' => true]);
        $identity = ['mutation_scope' => 'branding/v1', 'branding_versions' => json_encode(['hero_title' => $version], JSON_THROW_ON_ERROR)];
        $this->post(route('admin.branding.update'), $identity + ['mutation_id' => (string) Str::uuid(), 'hero_title' => 'Committed title'])->assertSessionHasNoErrors();
        $this->post(route('admin.branding.update'), $identity + ['mutation_id' => (string) Str::uuid(), 'hero_title' => 'Stale title'])->assertSessionHasErrors('branding_versions');
        $this->assertDatabaseHas('site_settings', ['key' => 'hero_title', 'value' => 'Committed title']);
    }

    public function test_saved_favicon_is_used_by_the_public_shared_header(): void
    {
        SiteSetting::create(['key' => 'site_favicon', 'value' => 'site/img/logo.png', 'type' => 'image']);
        config(['goldeneye.phase_iv_branding' => true]);
        $this->get('/')->assertOk()->assertSee('rel="icon" href="'.asset('site/img/logo.png').'"', false);
    }
}
