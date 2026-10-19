<?php

namespace Tests\Feature\Console\Commands;

use App\Models\Teacher;
use App\Models\User;
use App\Services\CourseMutation;
use App\Support\CourseMutationRejected;
use App\Support\NativeMutationBoundary;
use App\Support\PublicCacheDependencies;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ReconcileTeacherSocialLinksNativeTest extends TestCase
{
    private const FacebookUrl = 'https://www.facebook.com/goldeneyeacademy';

    private const LinkedinUrl = 'https://www.linkedin.com/company/golden-eye-academy/';

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires the owned MariaDB collation qualification fixture.');
        }
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        $this->assertSame('utf8mb4_unicode_ci', config('database.connections.mysql.collation'));
        config(['goldeneye.phase_iv_teachers' => false]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
    }

    protected function tearDown(): void
    {
        DB::purge();
        parent::tearDown();
    }

    /** @return iterable<string, array{array<string, string>, bool}> */
    public static function nonexactLinks(): iterable
    {
        yield 'Facebook case variant' => [['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy'], true];
        yield 'LinkedIn case variant' => [['linkedin_url' => 'https://www.linkedin.com/company/Golden-Eye-Academy/'], true];
        yield 'SQL trailing-space match' => [['facebook_url' => self::FacebookUrl.' '], true];
        yield 'unrelated personal profile' => [['facebook_url' => 'https://www.facebook.com/personal-profile', 'linkedin_url' => 'https://www.linkedin.com/in/personal-profile'], false];
    }

    #[DataProvider('nonexactLinks')]
    public function test_no_exact_values_preserve_authority_pending_receipts_and_cache(array $links, bool $sqlCandidate): void
    {
        $teacher = Teacher::factory()->create($links);
        $candidates = Teacher::query()->where('facebook_url', self::FacebookUrl)->orWhere('linkedin_url', self::LinkedinUrl)->count();
        $this->assertSame($sqlCandidate ? 1 : 0, $candidates);
        config(['goldeneye.phase_iv_teachers' => true]);
        app(CourseMutation::class)->saveTeacher((string) Str::uuid(), 'test:pending', $teacher->id, ['bio' => 'Previously committed profile']);
        Cache::put(PublicCacheDependencies::AboutTeachers, 'keep existing cache');
        $before = $this->authoritySnapshot();

        for ($attempt = 0; $attempt < 2; $attempt++) {
            $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
                ->expectsOutputToContain('0 exact institutional Teacher social value(s) cleared.')
                ->assertSuccessful();
            $this->assertSame($before, $this->authoritySnapshot());
            $this->assertSame('keep existing cache', Cache::get(PublicCacheDependencies::AboutTeachers));
            $this->assertFalse(NativeMutationBoundary::active());
        }
    }

    public function test_dry_run_and_apply_count_only_exact_fields_and_preserve_other_owners(): void
    {
        $both = Teacher::factory()->create(['facebook_url' => self::FacebookUrl, 'linkedin_url' => self::LinkedinUrl]);
        $facebook = Teacher::factory()->create(['facebook_url' => self::FacebookUrl, 'linkedin_url' => 'https://www.linkedin.com/in/personal-profile']);
        $linkedin = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy', 'linkedin_url' => self::LinkedinUrl]);
        $variant = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy', 'linkedin_url' => 'https://www.linkedin.com/company/Golden-Eye-Academy/']);
        $personal = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/personal-profile']);
        $untouched = [$variant->fresh()->getRawOriginal(), $personal->fresh()->getRawOriginal()];
        config(['goldeneye.phase_iv_teachers' => true]);
        $before = $this->authoritySnapshot();
        $headers = ['Teacher field', 'Exact institutional URL', 'Matches'];
        $rows = [['facebook_url', self::FacebookUrl, 2], ['linkedin_url', self::LinkedinUrl, 2]];

        $this->artisan('goldeneye:reconcile-teacher-social-links')
            ->expectsTable($headers, $rows)
            ->expectsOutputToContain('Dry run complete')
            ->assertSuccessful();
        $this->assertSame($before, $this->authoritySnapshot());

        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
            ->expectsTable($headers, $rows)
            ->expectsOutputToContain('4 exact institutional Teacher social value(s) cleared.')
            ->assertSuccessful();
        $this->assertNull($both->fresh()->facebook_url);
        $this->assertNull($both->fresh()->linkedin_url);
        $this->assertNull($facebook->fresh()->facebook_url);
        $this->assertSame('https://www.linkedin.com/in/personal-profile', $facebook->fresh()->linkedin_url);
        $this->assertNull($linkedin->fresh()->linkedin_url);
        $this->assertSame('https://www.facebook.com/GoldenEyeAcademy', $linkedin->fresh()->facebook_url);
        $this->assertSame($untouched, [$variant->fresh()->getRawOriginal(), $personal->fresh()->getRawOriginal()]);
        $this->assertDatabaseCount('cms_mutations', 3);
        $this->assertDatabaseCount('cms_content_documents', 3);
        foreach ([$both, $facebook, $linkedin] as $teacher) {
            $this->assertSame(1, (int) $teacher->fresh()->getRawOriginal('content_revision'));
        }
        $after = $this->authoritySnapshot();
        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
            ->expectsTable($headers, [['facebook_url', self::FacebookUrl, 0], ['linkedin_url', self::LinkedinUrl, 0]])
            ->expectsOutputToContain('0 exact institutional Teacher social value(s) cleared.')
            ->assertSuccessful();
        $this->assertSame($after, $this->authoritySnapshot());
    }

    public function test_open_cookie_session_form_remains_valid_after_zero_exact_reconciliation(): void
    {
        $teacher = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy', 'status' => 'active']);
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->withoutVite();
        config(['goldeneye.phase_iv_teachers' => true]);
        $response = $this->get(route('admin.teachers.edit', $teacher))->assertOk();
        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML($response->getContent());
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new \DOMXPath($document);
        $receipt = $xpath->evaluate('string(//input[@name="mutation_id"]/@value)');
        $revision = $xpath->evaluate('string(//input[@name="teacher_revision"]/@value)');
        $this->assertTrue(Str::isUuid($receipt));
        $this->assertSame('0', $revision);
        $this->withCookie(config('session.cookie'), session()->getId());
        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
            ->expectsOutputToContain('0 exact institutional Teacher social value(s) cleared.')
            ->assertSuccessful();
        $this->put(route('admin.teachers.update', $teacher), [
            'name' => $teacher->name, 'designation' => $teacher->designation, 'status' => 'active',
            'facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy', 'bio' => 'Saved from the open form',
            'mutation_id' => $receipt, 'mutation_scope' => 'teacher/v1', 'teacher_revision' => $revision,
        ])->assertRedirect(route('admin.teachers.index'))->assertSessionHasNoErrors();
        $this->assertSame('Saved from the open form', $teacher->fresh()->bio);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseHas('cms_mutations', ['id' => $receipt, 'scope' => 'teacher/v1']);
    }

    /** @return iterable<string, array{bool}> */
    public static function changedOwners(): iterable
    {
        yield 'new revision' => [false];
        yield 'deleted owner' => [true];
    }

    #[DataProvider('changedOwners')]
    public function test_changed_late_owner_rejects_the_whole_compiled_command(bool $delete): void
    {
        $first = Teacher::factory()->create(['facebook_url' => self::FacebookUrl]);
        $second = Teacher::factory()->create(['facebook_url' => self::FacebookUrl]);
        config(['goldeneye.phase_iv_teachers' => true]);
        $mutation = app(CourseMutation::class);
        $changed = false;
        DB::listen(function (QueryExecuted $event) use (&$changed, $second, $mutation, $delete): void {
            if (! $changed && str_contains($event->sql, 'select * from `teachers`') && str_contains($event->sql, 'order by `id`')) {
                $changed = true;
                if ($delete) {
                    $mutation->deleteTeacher((string) Str::uuid(), 'test:competitor', $second->id);
                } else {
                    $mutation->saveTeacher((string) Str::uuid(), 'test:competitor', $second->id, ['bio' => 'Committed competing edit']);
                }
            }
        });
        try {
            $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])->run();
            $this->fail('The compiled late owner must reject without committing an earlier row.');
        } catch (CourseMutationRejected $exception) {
            $this->assertSame($delete ? 'teacher' : 'teacher_revision', $exception->field);
        }
        $this->assertTrue($changed);
        $this->assertSame(self::FacebookUrl, $first->fresh()->facebook_url);
        $this->assertSame(0, (int) $first->fresh()->getRawOriginal('content_revision'));
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertSame('test:competitor', DB::table('cms_mutations')->value('actor'));
        $this->assertFalse(NativeMutationBoundary::active());
    }

    /**
     * @return array<string, list<array<string, mixed>>>
     */
    private function authoritySnapshot(): array
    {
        $snapshot = [];
        foreach (['teachers', 'cms_content_documents', 'cms_mutations'] as $table) {
            $snapshot[$table] = DB::table($table)->orderBy('id')->get()->map(static fn (object $row): array => (array) $row)->all();
        }

        return $snapshot;
    }
}
