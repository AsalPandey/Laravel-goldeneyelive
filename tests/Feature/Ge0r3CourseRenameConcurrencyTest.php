<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Ge0r3CourseRenameConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private string $root;

    /** @return list<string> */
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
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->course = Course::factory()->create(['slug' => 'rename-a', 'status' => 'active', 'category_id' => CourseCategory::factory()->create(['status' => 'active'])->id]);
        $this->root = storage_path('framework/testing/ge0r3-course-').bin2hex(random_bytes(8));
        File::makeDirectory($this->root.'/site/img/courses', 0755, true);
        File::copy(public_path('site/img/carousel-1.png'), $this->root.'/site/img/carousel-1.png');
        foreach (['favicon.ico', 'favicon.svg', 'apple-touch-icon.png'] as $asset) {
            File::copy(public_path($asset), $this->root.'/'.$asset);
        }
        $this->app->usePublicPath($this->root);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->root);
        RefreshDatabaseState::$migrated = false;
        parent::tearDown();
    }

    /** @param array<string, mixed> $changes */
    private function rename(string $slug, array $changes = []): TestResponse
    {
        $payload = $this->course->getAttributes();
        unset($payload['photo']);

        return $this->put(route('admin.courses.update', $this->course), array_replace($payload, ['slug' => $slug], $changes));
    }

    /** @return list<string> */
    private function history(): array
    {
        return $this->course->slugRedirects()->orderBy('old_slug')->pluck('old_slug')->all();
    }

    private function image(): UploadedFile
    {
        $path = $this->root.'/source.png';
        File::put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));

        return new UploadedFile($path, 'rename.png', 'image/png', null, true);
    }

    /** @param list<string> $slugs */
    private function stageRenames(array $slugs): void
    {
        $armed = true;
        Course::retrieved(function (Course $retrieved) use (&$armed, $slugs): void {
            if (! $armed || $retrieved->getKey() !== $this->course->getKey()) {
                return;
            }
            $armed = false;
            foreach ($slugs as $slug) {
                $this->rename($slug)->assertRedirect();
                $this->assertSame($slug, $this->course->fresh()->slug);
                $this->assertSame(0, DB::transactionLevel());
            }
        });
    }

    /** @return array<string, array{0: list<string>, 1: list<string>}> */
    public static function renameSequences(): array
    {
        return ['single' => [['rename-b'], ['rename-a']], 'sequential' => [['rename-b', 'rename-c'], ['rename-a', 'rename-b']], 'reversion' => [['rename-b', 'rename-a'], ['rename-b']]];
    }

    #[DataProvider('renameSequences')]
    public function test_committed_rename_sequences_preserve_history(array $slugs, array $history): void
    {
        foreach ($slugs as $slug) {
            $this->rename($slug)->assertRedirect();
        }
        $this->assertSame(end($slugs), $this->course->fresh()->slug);
        $this->assertSame($history, $this->history());
    }

    /** @return array<string, array{0: list<string>, 1: string, 2: list<string>}> */
    public static function staleRenames(): array
    {
        return ['two stale writers' => [['rename-b'], 'rename-c', ['rename-a', 'rename-b']], 'three stale writers' => [['rename-b', 'rename-c'], 'rename-d', ['rename-a', 'rename-b', 'rename-c']]];
    }

    #[DataProvider('staleRenames')]
    public function test_request_loaded_before_other_commits_records_actual_predecessor(array $staged, string $final, array $history): void
    {
        $this->stageRenames($staged);
        $this->rename($final)->assertRedirect();
        $this->assertSame($final, $this->course->fresh()->slug);
        $this->assertSame($history, $this->history());
        foreach ($history as $old) {
            $this->get(route('courses-detail', $old).'?source_page=history')->assertStatus(301)->assertRedirect(route('courses-detail', $final).'?source_page=history');
        }
        $this->get(route('courses-detail', $final))->assertOk();
        $this->get(route('sitemap'))->assertOk()->assertSee('/courses/'.$final)->assertDontSee('/courses/rename-a</loc>', false)->assertDontSee('/courses/rename-b</loc>', false);
        $this->course->fresh()->update(['status' => 'inactive']);
        $this->get(route('courses-detail', $history[0]))->assertNotFound();
    }

    public function test_non_slug_update_and_collision_do_not_create_history(): void
    {
        $this->rename('rename-a', ['description' => 'Changed description'])->assertRedirect();
        $this->assertSame([], $this->history());
        Course::factory()->create(['slug' => 'taken-slug']);
        $this->rename('taken-slug')->assertSessionHasErrors('slug');
        $this->assertSame('rename-a', $this->course->fresh()->slug);
        $this->assertSame([], $this->history());
    }

    /** @return array<string, array{0: string}> */
    public static function commitOutcomes(): array
    {
        return ['success' => ['success'], 'precommit rollback' => ['rollback'], 'durable ambiguity' => ['ambiguous']];
    }

    #[DataProvider('commitOutcomes')]
    public function test_upload_and_slug_history_share_r2_commit_outcome(string $outcome): void
    {
        $primary = new \LogicException('Rename commit boundary');
        if ($outcome !== 'success') {
            app('events')->listen(TransactionCommitting::class, function () use ($outcome, $primary): void {
                if ($outcome === 'ambiguous') {
                    DB::connection()->getPdo()->commit();
                }
                throw $primary;
            });
        }
        $image = $this->image();
        $bytes = file_get_contents($image->getPathname());
        $this->withoutExceptionHandling();
        $caught = null;
        try {
            $this->rename('rename-b', ['photo' => $image])->assertRedirect();
        } catch (\Throwable $error) {
            $caught = $error;
        }
        $this->assertSame($outcome === 'success' ? null : $primary, $caught, $caught ? $caught::class.': '.$caught->getMessage() : 'No exception');
        $durable = $outcome !== 'rollback';
        $this->assertSame($durable ? 'rename-b' : 'rename-a', $this->course->fresh()->slug);
        $this->assertSame($durable ? ['rename-a'] : [], $this->history());
        $this->assertCount($durable ? 1 : 0, File::allFiles(public_path('site/img/courses')));
        if ($durable) {
            $this->assertSame($bytes, File::get(public_path($this->course->fresh()->photo)));
        }
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
    }
}
