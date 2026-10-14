<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\CourseController;
use App\Http\Requests\Admin\CourseRequest;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\JoinNowQuery;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\ReleaseContainment;
use App\Support\UploadTransactionSafety;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Tests\TestCase;

class CourseSelectiveContainmentTest extends TestCase
{
    use DatabaseTruncation;

    protected Course $course;

    protected array $faqIds;

    private string $fixtureRoot;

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

    protected function beforeTruncatingDatabase(): void
    {
        static::$allTables = [];
        if (DB::connection()->getDriverName() === 'sqlite') {
            RefreshDatabaseState::$migrated = false;
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->withoutVite();
        $category = CourseCategory::factory()->create();
        $this->course = Course::factory()->create(['name' => 'Fixture Course', 'slug' => 'fixture-course', 'category_id' => $category->id, 'category' => $category->name, 'category_slug' => $category->slug, 'photo' => 'site/img/1700000000_aBcDe.png']);
        $this->faqIds = FAQ::factory()->count(3)->create(['status' => 'active'])->modelKeys();
        $this->course->faqs()->attach($this->faqIds[0]);
        JoinNowQuery::factory()->create(['course_id' => $this->course->id, 'course' => $this->course->name, 'course_slug' => $this->course->slug]);
        Testimonial::factory()->create(['course_id' => $this->course->id, 'course_name' => $this->course->name]);
        $this->fixtureRoot = storage_path('framework/testing/course-content-'.bin2hex(random_bytes(8)));
        mkdir($this->fixtureRoot.'/site/img', 0755, true);
        file_put_contents($this->fixtureRoot.'/'.$this->course->photo, 'exact original course media bytes');
        $this->app->usePublicPath($this->fixtureRoot);
    }

    protected function tearDown(): void
    {
        if (DB::connection()->transactionLevel() > 0) {
            DB::connection()->rollBack(0);
        }
        DB::purge('course_observer');
        if (isset($this->fixtureRoot)) {
            $this->app['files']->deleteDirectory($this->fixtureRoot);
        }
        if (DB::connection()->getDriverName() === 'sqlite') {
            RefreshDatabaseState::$migrated = false;
        }
        parent::tearDown();
    }

    protected function payload(array $changes = []): array
    {
        return array_replace($this->course->only(['name', 'slug', 'category_id', 'price', 'duration', 'instructor', 'capacity', 'description', 'course_outline', 'status']), ['name' => 'Updated fixture', 'fit_note' => 'For beginners'], $changes);
    }

    private function snapshot(): array
    {
        $rows = [];
        foreach (['courses', 'course_faq', 'slug_redirects', 'join_now_queries', 'testimonials'] as $table) {
            $rows[$table] = DB::table($table)->get()->map(fn (object $row): array => (array) $row)->all();
        }
        $rows['hash'] = hash_file('sha256', public_path($this->course->photo));
        $rows['files'] = count($this->app['files']->allFiles(public_path()));

        return $rows;
    }

    public static function faqSelections(): array
    {
        return ['one' => [[1]], 'multiple' => [[0, 1, 2]], 'replace' => [[1, 2]], 'unchanged' => [[0]], 'empty' => [[]], 'omitted' => [null], 'string IDs' => [[0, 2], true]];
    }

    #[DataProvider('faqSelections')]
    public function test_content_and_faq_updates_preserve_exact_media(?array $selection, bool $strings = false): void
    {
        $before = $this->snapshot();
        $changes = ['photo_path' => $this->course->photo];
        $expected = [$this->faqIds[0]];
        if ($selection !== null) {
            $expected = array_map(fn (int $index): int => $this->faqIds[$index], $selection);
            $changes['faqs'] = $strings ? array_map(strval(...), $expected) : $expected;
        }
        $this->putJson(route('admin.courses.update', $this->course), $this->payload($changes))->assertRedirect(route('admin.courses.index'));
        $this->assertSame('Updated fixture', $this->course->fresh()->name);
        $this->assertSame('For beginners', $this->course->fresh()->fit_note);
        $this->assertEqualsCanonicalizing($expected, $this->course->faqs()->pluck('f_a_q_s.id')->all());
        $this->assertSame($this->course->photo, $this->course->fresh()->photo);
        $this->assertSame($before['hash'], $this->snapshot()['hash']);
        $this->assertSame(1, $this->snapshot()['files']);
        $this->assertSame(3, FAQ::count());
        $this->assertSame(0, DB::connection()->transactionLevel());
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public function test_unchecked_browser_faqs_clear_using_presence_marker(): void
    {
        $this->put(route('admin.courses.update', $this->course), $this->payload(['faqs_present' => '1']))->assertRedirect(route('admin.courses.index'));
        $this->assertSame(0, $this->course->faqs()->count());
    }

    public function test_all_audited_content_fields_and_reference_names_can_be_updated(): void
    {
        $category = CourseCategory::factory()->create();
        $teacher = Teacher::factory()->create();
        $changes = ['category_id' => $category->id, 'teacher_id' => $teacher->id, 'instructor' => null, 'price' => 'Rs. 4500', 'duration' => '8 weeks', 'capacity' => '24', 'description' => 'Updated copy', 'course_outline' => 'Updated outline', 'badge_text' => 'New', 'meta_title' => 'New title', 'meta_description' => 'New description', 'meta_keywords' => 'new,course', 'aeo_summary' => 'New answer', 'status' => 'inactive', 'is_featured' => true, 'display_order' => 7, 'faqs' => null];
        $this->putJson(route('admin.courses.update', $this->course), $this->payload($changes))->assertRedirect();
        $fresh = $this->course->fresh();
        foreach ($changes as $key => $value) {
            if (in_array($key, ['faqs', 'instructor'], true)) {
                continue;
            }
            $this->assertEquals($value, $fresh->{$key});
        }
        $this->assertSame($category->name, $fresh->category);
        $this->assertSame($category->slug, $fresh->category_slug);
        $this->assertSame($teacher->name, $fresh->instructor);
        $this->assertSame(0, $fresh->faqs()->count());
        $this->assertSame($this->course->photo, $fresh->photo);
    }

    public function test_real_pivot_foreign_key_failure_restores_course_faq_and_history(): void
    {
        $before = $this->snapshot();
        Course::updated(function (): void {
            FAQ::whereKey($this->faqIds[2])->delete();
        });
        $this->withoutExceptionHandling();
        try {
            $this->putJson(route('admin.courses.update', $this->course), $this->payload(['slug' => 'fk-rollback', 'faqs' => [$this->faqIds[2]]]));
            $this->fail('Expected the real pivot foreign key rejection');
        } catch (QueryException $exception) {
            $this->assertSame('23000', $exception->errorInfo[0]);
            $this->assertStringContainsString('course_faq', $exception->getSql());
        }
        $this->assertSame($before, $this->snapshot());
        $this->assertSame(3, FAQ::count());
    }

    public function test_conflicting_slug_rejects_without_content_or_pivot_mutation(): void
    {
        $other = Course::factory()->create(['slug' => 'claimed-slug']);
        $before = $this->snapshot();
        $this->putJson(route('admin.courses.update', $this->course), $this->payload(['slug' => $other->slug, 'faqs' => []]))->assertUnprocessable()->assertJsonValidationErrors('slug');
        $this->assertSame($before, $this->snapshot());
    }

    public static function foreignCallerChoices(): array
    {
        return ['caller commits' => [true, false], 'caller rolls back' => [false, false], 'media rejection caller commits' => [true, true], 'media rejection caller rolls back' => [false, true]];
    }

    #[DataProvider('foreignCallerChoices')]
    public function test_different_connection_caller_keeps_its_pending_work(bool $commit, bool $media): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('Independent native connection requires the MariaDB qualification lane.');
        }
        config(['database.connections.course_caller' => config('database.connections.mysql')]);
        $caller = DB::connection('course_caller');
        $pdo = $caller->getPdo();
        $caller->beginTransaction();
        $caller->table('site_settings')->insert(['key' => 'foreign-sentinel', 'value' => 'pending']);
        try {
            $response = $this->putJson(route('admin.courses.update', $this->course), $this->payload($media ? ['remove_photo' => true] : ['faqs' => [$this->faqIds[2]]]));
            $media ? $response->assertStatus(503) : $response->assertRedirect();
            $this->assertSame($pdo, $caller->getPdo());
            $this->assertSame(1, $caller->transactionLevel());
            $this->assertTrue($pdo->inTransaction());
            $this->assertSame(0, DB::table('site_settings')->where('key', 'foreign-sentinel')->count());
            $commit ? $caller->commit() : $caller->rollBack();
            $this->assertSame($commit ? 1 : 0, DB::table('site_settings')->where('key', 'foreign-sentinel')->count());
        } finally {
            if ($caller->transactionLevel() > 0) {
                $caller->rollBack(0);
            }
            DB::purge('course_caller');
        }
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public static function prohibitedMedia(): array
    {
        $kinds = ['upload', 'invalid upload', 'partial upload', 'replacement', 'remove', 'remove image', 'new path', 'empty path', 'direct photo', 'unknown asset', 'nested file'];

        return array_combine($kinds, array_map(fn (string $kind): array => [$kind], $kinds));
    }

    #[DataProvider('prohibitedMedia')]
    public function test_media_rejects_before_any_business_mutation_or_transaction(string $kind): void
    {
        $before = $this->snapshot();
        $beginnings = 0;
        Event::listen(TransactionBeginning::class, function () use (&$beginnings): void {
            $beginnings++;
        });
        $extra = match ($kind) {
            'upload' => ['photo' => UploadedFile::fake()->image('new.png')],
            'invalid upload' => ['photo' => UploadedFile::fake()->create('bad.txt', 2, 'text/plain')],
            'partial upload' => ['photo' => new UploadedFile(UploadedFile::fake()->create('partial.png')->getPathname(), 'partial.png', 'image/png', UPLOAD_ERR_PARTIAL, true)],
            'replacement' => ['replace_photo' => true],
            'remove' => ['remove_photo' => true],
            'remove image' => ['remove_image' => true],
            'new path' => ['photo_path' => 'site/img/new.png'],
            'empty path' => ['photo_path' => ''],
            'direct photo' => ['photo' => 'site/img/new.png'],
            'unknown asset' => ['asset_operation' => 'delete'],
            'nested file' => ['metadata' => ['file' => UploadedFile::fake()->image('nested.png')]],
        };
        $payload = $this->payload(['slug' => 'must-not-create-history', 'faqs' => [$this->faqIds[2]], ...$extra]);
        $this->putJson(route('admin.courses.update', $this->course), $payload)->assertStatus(503)->assertJsonPath('message', ReleaseContainment::MESSAGE);
        $this->assertSame($before, $this->snapshot());
        $this->assertSame(0, $beginnings);
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public function test_direct_controller_media_call_is_guarded_before_validation_or_mutation(): void
    {
        $before = $this->snapshot();
        try {
            app(CourseController::class)->update(CourseRequest::create('/direct', 'PUT', ['remove_photo' => true]), $this->course->id);
            $this->fail('Expected direct containment');
        } catch (ServiceUnavailableHttpException $exception) {
            $this->assertSame(503, $exception->getStatusCode());
        }
        $this->assertSame($before, $this->snapshot());
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public static function invalidFaqs(): array
    {
        return ['nonexistent' => [[999999]], 'duplicate' => [[0, 0]], 'object' => [[['id' => 0]]], 'invalid string' => [['invalid']]];
    }

    #[DataProvider('invalidFaqs')]
    public function test_invalid_faqs_are_rejected_without_partial_save(array $selection): void
    {
        $before = $this->snapshot();
        $ids = array_map(fn (mixed $value): mixed => $value === 0 ? $this->faqIds[0] : $value, $selection);
        $this->putJson(route('admin.courses.update', $this->course), $this->payload(['faqs' => $ids]))->assertUnprocessable()->assertJsonValidationErrors('faqs.0');
        $this->assertSame($before, $this->snapshot());
    }

    public function test_inactive_existing_faq_can_be_retained_but_not_newly_assigned(): void
    {
        FAQ::whereIn('id', [$this->faqIds[0], $this->faqIds[1]])->update(['status' => 'inactive']);
        $this->putJson(route('admin.courses.update', $this->course), $this->payload(['faqs' => [$this->faqIds[1]]]))->assertUnprocessable();
        $this->putJson(route('admin.courses.update', $this->course), $this->payload(['faqs' => [$this->faqIds[0]]]))->assertRedirect();
    }

    public function test_slug_history_and_related_names_commit_atomically_and_revert_safely(): void
    {
        $this->putJson(route('admin.courses.update', $this->course), $this->payload(['slug' => 'new-fixture', 'faqs' => [$this->faqIds[1]]]))->assertRedirect();
        $this->assertDatabaseHas('slug_redirects', ['old_slug' => 'fixture-course', 'redirectable_id' => $this->course->id]);
        $this->assertDatabaseHas('join_now_queries', ['course_id' => $this->course->id, 'course_slug' => 'new-fixture', 'course' => 'Updated fixture']);
        $this->assertDatabaseHas('testimonials', ['course_id' => $this->course->id, 'course_name' => 'Updated fixture']);
        $this->putJson(route('admin.courses.update', $this->course), $this->payload(['slug' => 'fixture-course']))->assertRedirect();
        $this->assertDatabaseMissing('slug_redirects', ['old_slug' => 'fixture-course']);
        $this->assertDatabaseHas('slug_redirects', ['old_slug' => 'new-fixture']);
        $this->expectException(ServiceUnavailableHttpException::class);
        $this->course->fresh()->delete();
    }

    public static function failures(): array
    {
        return ['course save' => ['courses'], 'pivot insert after detach' => ['course_faq'], 'related write after sync' => ['join_now_queries']];
    }

    #[DataProvider('failures')]
    public function test_sql_failure_rolls_back_course_pivot_history_and_related_rows(string $table): void
    {
        $before = $this->snapshot();
        $injected = new RuntimeException('Intentional local SQL fault');
        DB::listen(function (QueryExecuted $event) use ($table, $injected): void {
            if (preg_match('/^(update|insert).*?[`"]'.$table.'[`"]/i', $event->sql)) {
                throw $injected;
            }
        });
        $this->withoutExceptionHandling();
        try {
            $this->putJson(route('admin.courses.update', $this->course), $this->payload(['slug' => 'rollback-slug', 'faqs' => [$this->faqIds[2]]]));
            $this->fail('Expected injected SQL fault');
        } catch (RuntimeException $exception) {
            $this->assertSame($injected, $exception);
        }
        $this->assertSame($before, $this->snapshot());
        $this->assertSame(0, DB::connection()->transactionLevel());
    }

    public static function callerScopes(): array
    {
        return ['caller rollback' => [1, false, false], 'nested rollback' => [2, false, false], 'caller commit' => [1, true, false], 'failed child preserves caller' => [2, true, true]];
    }

    #[DataProvider('callerScopes')]
    public function test_normal_caller_transactions_keep_control_of_their_work(int $depth, bool $commit, bool $fail): void
    {
        $connection = DB::connection();
        $pdo = $connection->getPdo();
        cache()->put('site_settings', 'must survive until root commit');
        for ($level = 0; $level < $depth; $level++) {
            $connection->beginTransaction();
        }
        DB::table('site_settings')->insert(['key' => 'caller-sentinel', 'value' => 'pending']);
        if ($fail) {
            DB::listen(function (QueryExecuted $event): void {
                if (str_starts_with($event->sql, 'insert into') && str_contains($event->sql, 'course_faq')) {
                    throw new RuntimeException('Child fault');
                }
            });
            $this->withoutExceptionHandling();
        }
        try {
            $this->putJson(route('admin.courses.update', $this->course), $this->payload(['faqs' => [$this->faqIds[2]]]))->assertRedirect();
            $this->assertFalse($fail);
        } catch (RuntimeException $exception) {
            $this->assertTrue($fail);
            $this->assertSame('Child fault', $exception->getMessage());
            $this->assertSame('Fixture Course', $this->course->fresh()->name);
            $this->assertSame([$this->faqIds[0]], $this->course->faqs()->pluck('f_a_q_s.id')->all());
        }
        $this->assertSame($pdo, $connection->getPdo());
        $this->assertSame($depth, $connection->transactionLevel());
        $this->assertTrue($pdo->inTransaction());
        $this->assertDatabaseHas('site_settings', ['key' => 'caller-sentinel']);
        $this->assertTrue(cache()->has('site_settings'));
        if ($connection->getDriverName() === 'mysql') {
            config(['database.connections.course_observer' => config('database.connections.mysql')]);
            $this->assertSame(0, DB::connection('course_observer')->table('site_settings')->where('key', 'caller-sentinel')->count());
            $this->assertSame('Fixture Course', DB::connection('course_observer')->table('courses')->where('id', $this->course->id)->value('name'));
        }
        if ($commit) {
            while ($connection->transactionLevel() > 0) {
                $connection->commit();
            }
            $this->assertDatabaseHas('site_settings', ['key' => 'caller-sentinel']);
            $this->assertSame($fail, cache()->has('site_settings'));
        } else {
            $connection->rollBack(0);
            $this->assertDatabaseMissing('site_settings', ['key' => 'caller-sentinel']);
            $this->assertSame('Fixture Course', $this->course->fresh()->name);
            $this->assertSame([$this->faqIds[0]], $this->course->faqs()->pluck('f_a_q_s.id')->all());
            $this->assertTrue(cache()->has('site_settings'));
        }
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public function test_missing_production_fit_note_schema_is_contained_and_existing_migration_restores_updates(): void
    {
        $migration = require database_path('migrations/2026_09_24_200200_add_fit_note_to_courses_table.php');
        $migration->down();
        try {
            $before = $this->snapshot();
            $beginnings = 0;
            Event::listen(TransactionBeginning::class, function () use (&$beginnings): void {
                $beginnings++;
            });
            $this->putJson(route('admin.courses.update', $this->course), $this->payload(['faqs' => [$this->faqIds[1]]]))->assertStatus(503);
            $this->assertSame($before, $this->snapshot());
            $this->assertSame(0, $beginnings);
        } finally {
            $migration->up();
        }
        $this->putJson(route('admin.courses.update', $this->course), $this->payload(['faqs' => [$this->faqIds[1]]]))->assertRedirect();
        $this->assertSame('For beginners', $this->course->fresh()->fit_note);
        $this->assertSame([$this->faqIds[1]], $this->course->faqs()->pluck('f_a_q_s.id')->all());
    }

    public function test_missing_slug_table_is_rejected_before_mutation(): void
    {
        $migration = require database_path('migrations/2026_10_02_125107_create_slug_redirects_table.php');
        $migration->down();
        try {
            $before = $this->course->fresh()->getAttributes();
            $this->putJson(route('admin.courses.update', $this->course), $this->payload(['slug' => 'unrecordable']))->assertStatus(503);
            $this->assertSame($before, $this->course->fresh()->getAttributes());
        } finally {
            $migration->up();
        }
    }

    public function test_store_delete_and_staff_update_remain_blocked(): void
    {
        $this->postJson(route('admin.courses.store'), $this->payload())->assertStatus(503);
        $this->deleteJson(route('admin.courses.destroy', $this->course))->assertStatus(503);
        $staff = User::factory()->create();
        $staff->assignRole('Staff');
        $this->actingAs($staff)->putJson(route('admin.courses.update', $this->course), $this->payload())->assertForbidden();
        auth()->logout();
        $this->putJson(route('admin.courses.update', $this->course), $this->payload())->assertUnauthorized();
    }
}
