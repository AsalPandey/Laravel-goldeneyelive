<?php

namespace Tests\Feature;

use App\Models\Notice;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class Ge0r3NoticeVersionConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    private Notice $notice;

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
        $this->notice = Notice::factory()->create(['title' => 'Version A', 'subtitle' => 'Original subtitle', 'display_version' => 1]);
        $this->root = storage_path('framework/testing/ge0r3-notice-').bin2hex(random_bytes(8));
        File::makeDirectory($this->root.'/site/img/notices', 0755, true);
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
    private function edit(array $changes): TestResponse
    {
        return $this->put(route('admin.notices.update', $this->notice), array_replace(['title' => 'Version A', 'status' => 'active'], $changes));
    }

    /** @param list<string> $titles */
    private function stageEdits(array $titles): void
    {
        $armed = true;
        Notice::retrieved(function (Notice $retrieved) use (&$armed, $titles): void {
            if (! $armed || $retrieved->getKey() !== $this->notice->getKey()) {
                return;
            }
            $armed = false;
            foreach ($titles as $index => $title) {
                $this->edit(['title' => $title])->assertRedirect();
                $this->assertSame($index + 2, $this->notice->fresh()->display_version);
                $this->assertSame(0, DB::transactionLevel());
            }
        });
    }

    private function image(): UploadedFile
    {
        $path = $this->root.'/source.png';
        File::put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));

        return new UploadedFile($path, 'notice.png', 'image/png', null, true);
    }

    /** @return array<string, array{0: list<string>, 1: string, 2: int}> */
    public static function staleEdits(): array
    {
        return ['two qualifying' => [['Version B'], 'Version C', 3], 'three qualifying' => [['Version B', 'Version C'], 'Version D', 4], 'identical visible result' => [['Version B'], 'Version B', 2]];
    }

    #[DataProvider('staleEdits')]
    public function test_stale_request_uses_current_display_state_and_version(array $staged, string $final, int $version): void
    {
        $this->stageEdits($staged);
        $this->edit(['title' => $final])->assertRedirect();
        $this->assertSame($final, $this->notice->fresh()->title);
        $this->assertSame($version, $this->notice->fresh()->display_version);
        $this->get(route('home'))->assertOk()->assertSee('data-notice-version="v'.$version.'"', false);
    }

    public function test_sequential_qualifying_and_nonqualifying_edits_are_monotonic(): void
    {
        $this->edit(['title' => 'Version B'])->assertRedirect();
        $this->assertSame(2, $this->notice->fresh()->display_version);
        $this->edit(['title' => 'Version B', 'delay_seconds' => 0])->assertRedirect();
        $this->assertSame(2, $this->notice->fresh()->display_version);
        $this->edit(['title' => 'Version C'])->assertRedirect();
        $this->assertSame(3, $this->notice->fresh()->display_version);
    }

    /** @return array<string, array{0: array<string, mixed>, 1: int}> */
    public static function versionPolicy(): array
    {
        return [
            'title' => [['title' => 'Changed title'], 2],
            'subtitle' => [['subtitle' => 'Changed subtitle'], 2],
            'badge' => [['badge' => 'NEW'], 2],
            'image removal' => [['remove_image' => true], 2],
            'link' => [['link' => '/contact'], 2],
            'button' => [['button_text' => 'Contact us'], 2],
            'surface' => [['display_type' => 'bar'], 2],
            'reset dismissal' => [['reset_dismissal' => true], 2],
            'trigger' => [['trigger_mode' => 'scroll'], 1],
            'delay zero' => [['delay_seconds' => 0], 1],
            'scroll zero' => [['scroll_threshold' => 0], 1],
            'dismissal' => [['dismissal_hours' => 24], 1],
            'exclusions' => [['excluded_paths' => '/faq'], 1],
            'priority' => [['is_urgent' => true], 1],
            'seo' => [['meta_title' => 'Changed SEO'], 1],
            'schedule' => [['starts_at' => '2027-01-01T10:00', 'expires_at' => '2027-01-02T10:00'], 1],
            'deactivate' => [['status' => 'inactive'], 1],
            'no op' => [[], 1],
            'multiple qualifying fields' => [['title' => 'Changed title', 'badge' => 'NEW', 'reset_dismissal' => true], 2],
        ];
    }

    #[DataProvider('versionPolicy')]
    public function test_existing_bump_policy_changes_version_exactly_once(array $changes, int $version): void
    {
        $this->edit($changes)->assertRedirect();
        $this->assertSame($version, $this->notice->fresh()->display_version);
    }

    public function test_activation_and_toggle_preserve_version_policy(): void
    {
        $this->notice->update(['status' => 'inactive']);
        $this->edit(['status' => 'active', 'starts_at' => '2027-01-01T10:00'])->assertRedirect();
        $this->assertSame(2, $this->notice->fresh()->display_version);
        $this->patch(route('admin.notices.toggle', $this->notice))->assertRedirect();
        $this->assertSame(2, $this->notice->fresh()->display_version);
        $this->patch(route('admin.notices.toggle', $this->notice))->assertRedirect();
        $this->assertSame(3, $this->notice->fresh()->display_version);
    }

    public function test_invalid_edit_does_not_bump_version(): void
    {
        $this->edit(['title' => '', 'delay_seconds' => 61])->assertSessionHasErrors(['title', 'delay_seconds']);
        $this->assertSame(1, $this->notice->fresh()->display_version);
    }

    public function test_current_image_and_trigger_defaults_survive_a_stale_nonqualifying_edit(): void
    {
        $path = 'site/img/notices/1800000000_ABCDE.png';
        File::put(public_path($path), 'committed image');
        $armed = true;
        Notice::retrieved(function (Notice $notice) use (&$armed, $path): void {
            if (! $armed || $notice->getKey() !== $this->notice->getKey()) {
                return;
            }
            $armed = false;
            $this->edit(['title' => 'Version B', 'image_path' => $path, 'scroll_threshold' => 80])->assertRedirect();
        });
        $this->edit(['title' => 'Version B', 'delay_seconds' => 0])->assertRedirect();
        $current = $this->notice->fresh();
        $this->assertSame(2, $current->display_version);
        $this->assertSame($path, $current->image);
        $this->assertSame(80, $current->scroll_threshold);
        $this->assertSame(0, $current->delay_seconds);
        $this->assertSame('committed image', File::get(public_path($path)));
    }

    public function test_publication_lock_failure_compensates_only_unpersisted_owned_upload(): void
    {
        $primary = new \LogicException('Publication lock failure');
        $store = new class($primary) extends ArrayStore
        {
            public function __construct(private \LogicException $primary)
            {
                parent::__construct();
            }

            public function lock(mixed $name, mixed $seconds = 0, mixed $owner = null): never
            {
                throw $this->primary;
            }
        };
        Cache::swap(new Repository($store));
        $this->withoutExceptionHandling();
        try {
            $this->edit(['title' => 'Version B', 'image' => $this->image()]);
            $this->fail('Expected publication lock failure.');
        } catch (\LogicException $error) {
            $this->assertSame($primary, $error, $error::class.': '.$error->getMessage());
        }
        $this->assertSame(1, $this->notice->fresh()->display_version);
        $this->assertSame([], File::allFiles(public_path('site/img/notices')));
        $this->assertSame(0, DB::transactionLevel());
    }

    public function test_outer_rollback_reverts_content_version_and_upload(): void
    {
        DB::beginTransaction();
        $this->edit(['title' => 'Version B', 'image' => $this->image()])->assertRedirect();
        $this->assertSame(2, $this->notice->fresh()->display_version);
        $this->assertCount(1, File::allFiles(public_path('site/img/notices')));
        DB::rollBack();
        $this->assertSame('Version A', $this->notice->fresh()->title);
        $this->assertSame(1, $this->notice->fresh()->display_version);
        $this->assertSame([], File::allFiles(public_path('site/img/notices')));
        $this->assertSame(0, DB::transactionLevel());
    }

    public function test_each_committed_version_invalidates_only_older_dismissals_in_real_script(): void
    {
        foreach (['Version B', 'Version C'] as $index => $title) {
            $this->edit(['title' => $title, 'trigger_mode' => 'immediate'])->assertRedirect();
            $version = $index + 2;
            $this->assertSame($version, $this->notice->fresh()->display_version);
            $html = $this->get(route('home'))->assertOk()->getContent();
            foreach ([$version - 1 => [1], $version => [0]] as $dismissed => $counts) {
                $process = new Process(['node', base_path('tests/notice-trigger-probe.mjs')], base_path());
                $process->setInput(json_encode(['html' => $html, 'actions' => [['type' => 'load']], 'dismissedVersion' => 'v'.$dismissed], JSON_THROW_ON_ERROR));
                $process->mustRun();
                $this->assertSame($counts, json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR)['counts']);
            }
        }
    }

    public function test_sql_failure_rolls_back_content_version_and_new_image(): void
    {
        DB::unprepared("CREATE TRIGGER fail_notice BEFORE UPDATE ON notices BEGIN SELECT RAISE(ABORT, 'notice persistence failure'); END");
        $this->edit(['title' => 'Version B', 'image' => $this->image()])->assertStatus(500);
        $this->assertSame('Version A', $this->notice->fresh()->title);
        $this->assertSame(1, $this->notice->fresh()->display_version);
        $this->assertSame([], File::allFiles(public_path('site/img/notices')));
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
    }

    public function test_move_failure_does_not_bump_or_leak(): void
    {
        $source = $this->image();
        $file = new class($source->getPathname(), 'notice.png', 'image/png', null, true) extends UploadedFile
        {
            public function move(string $directory, ?string $name = null): \Symfony\Component\HttpFoundation\File\File
            {
                throw new FileException('notice move failure');
            }
        };
        $this->edit(['title' => 'Version B', 'image' => $file])->assertSessionHasErrors('image');
        $this->assertSame(1, $this->notice->fresh()->display_version);
        $this->assertSame([], File::allFiles(public_path('site/img/notices')));
    }

    /** @return list<array{0: string}> */
    public static function commitOutcomes(): array
    {
        return [['success'], ['rollback'], ['ambiguous']];
    }

    #[DataProvider('commitOutcomes')]
    public function test_image_content_and_version_share_commit_boundary(string $outcome): void
    {
        $primary = new \LogicException('Notice commit boundary');
        if ($outcome !== 'success') {
            app('events')->listen(TransactionCommitting::class, function () use ($outcome, $primary): void {
                if ($outcome === 'ambiguous') {
                    DB::connection()->getPdo()->commit();
                }
                throw $primary;
            });
        }
        $source = $this->image();
        $bytes = file_get_contents($source->getPathname());
        $this->withoutExceptionHandling();
        $caught = null;
        try {
            $this->edit(['title' => 'Version B', 'image' => $source])->assertRedirect();
        } catch (\Throwable $error) {
            $caught = $error;
        }
        $this->assertSame($outcome === 'success' ? null : $primary, $caught, $caught ? $caught::class.': '.$caught->getMessage() : 'No exception');
        $durable = $outcome !== 'rollback';
        $this->assertSame($durable ? 2 : 1, $this->notice->fresh()->display_version);
        $this->assertSame($durable ? 'Version B' : 'Version A', $this->notice->fresh()->title);
        $this->assertCount($durable ? 1 : 0, File::allFiles(public_path('site/img/notices')));
        if ($durable) {
            $this->assertSame($bytes, File::get(public_path($this->notice->fresh()->image)));
        }
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
    }
}
