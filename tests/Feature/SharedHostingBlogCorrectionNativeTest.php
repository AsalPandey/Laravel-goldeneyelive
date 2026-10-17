<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\User;
use App\Services\CourseMutation;
use App\Support\CmsDateTime;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Carbon\CarbonImmutable;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingBlogCorrectionNativeTest extends TestCase
{
    /** @var list<array{Process,string}> */
    private array $peers = [];

    private SharedHostingConnectionProfile $profile;

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires the owned concurrent MariaDB Blog correction fixture.');
        }
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_courses' => false, 'goldeneye.phase_iv_blog' => false, 'goldeneye.release_containment' => true]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
        $this->profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        foreach ($this->peers as [$peer, $gate]) {
            if ($peer->isRunning()) {
                $peer->stop(1);
            }
            foreach (['', '.json', '.ready'] as $suffix) {
                if (is_file($gate.$suffix)) {
                    unlink($gate.$suffix);
                }
            }
        }
        DB::purge();
        parent::tearDown();
    }

    /** @return iterable<string,array{bool,bool}> */
    public static function dispositions(): iterable
    {
        foreach ([false, true] as $orFail) {
            foreach ([false, true] as $commit) {
                yield ($orFail ? 'syncOrFail' : 'sync').($commit ? '-commit' : '-rollback') => [$orFail, $commit];
            }
        }
    }

    #[DataProvider('dispositions')]
    public function test_inverse_sync_preserves_concurrent_membership_and_caller_disposition(bool $orFail, bool $commit): void
    {
        $post = BlogPost::factory()->draft()->create(['published_at' => null]);
        $first = Course::factory()->create(['status' => 'active']);
        $second = Course::factory()->create(['status' => 'active']);
        [$peer, $gate] = $this->peer((int) $first->id, [(int) $post->id], $orFail);
        $caller = $this->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $mutation = new CourseMutation($this->profile);
        $receipt = (string) Str::uuid();
        $context->begin();
        try {
            $context->saveBlog($mutation, $receipt, 'correction-parent', (int) $post->id, [], [(int) $second->id]);
            file_put_contents($gate, 'go');
            $this->waitForBlockedPeers($caller, 1);
            if ($commit) {
                $context->commit();
            } else {
                $context->rollBack();
            }
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->finishPeer($peer);
        $expected = $commit ? [(int) $first->id, (int) $second->id] : [(int) $first->id];
        $this->assertMemberships((int) $post->id, $expected);
        $this->assertDatabaseCount('cms_mutations', $commit ? 2 : 1);
        $this->assertSame($commit ? 2 : 1, DB::table('cms_mutations')->whereNotNull('completed_at')->count());
        $this->assertDatabaseCount('cms_content_documents', $commit ? 2 : 1);
        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'status' => 'draft', 'published_at' => null]);
    }

    public function test_waiting_inverse_does_not_hold_a_course_needed_by_the_forward_writer(): void
    {
        $post = BlogPost::factory()->draft()->create();
        $first = Course::factory()->create(['status' => 'active']);
        $second = Course::factory()->create(['status' => 'active']);
        [$peer, $gate] = $this->peer((int) $first->id, [(int) $post->id], false);
        $caller = $this->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $caller->query('SELECT id FROM blog_posts WHERE id='.(int) $post->id.' FOR UPDATE')->fetchColumn();
            file_put_contents($gate, 'go');
            $this->waitForBlockedPeers($caller, 1);
            $context->saveBlog(new CourseMutation($this->profile), (string) Str::uuid(), 'correction-parent', (int) $post->id, [], [(int) $first->id, (int) $second->id]);
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->finishPeer($peer);
        $this->assertMemberships((int) $post->id, [(int) $first->id, (int) $second->id]);
        $this->assertSame(2, DB::table('cms_mutations')->whereNotNull('completed_at')->count());
    }

    public function test_inverse_selections_with_reversed_blog_order_do_not_deadlock(): void
    {
        $posts = BlogPost::factory()->count(2)->draft()->create();
        $first = Course::factory()->create(['status' => 'active']);
        $second = Course::factory()->create(['status' => 'active']);
        $first->blogs()->attach($posts[1]->id);
        $second->blogs()->attach($posts[0]->id);
        [$peerA, $gateA] = $this->peer((int) $first->id, [(int) $posts[1]->id, (int) $posts[0]->id], false);
        [$peerB, $gateB] = $this->peer((int) $second->id, [(int) $posts[0]->id, (int) $posts[1]->id], true);
        $caller = $this->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $caller->query('SELECT id FROM blog_posts WHERE id='.(int) $posts[0]->id.' FOR UPDATE')->fetchColumn();
            file_put_contents($gateA, 'go');
            file_put_contents($gateB, 'go');
            $this->waitForBlockedPeers($caller, 2);
            $context->rollBack();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $this->finishPeer($peerA);
        $this->finishPeer($peerB);
        foreach ($posts as $post) {
            $this->assertMemberships((int) $post->id, [(int) $first->id, (int) $second->id]);
        }
        $this->assertSame(2, DB::table('cms_mutations')->whereNotNull('completed_at')->count());
        $this->assertDatabaseCount('cms_content_documents', 4);
    }

    public function test_selection_expansion_conflicts_without_partial_inverse_updates_or_receipts(): void
    {
        $posts = BlogPost::factory()->count(2)->draft()->create();
        $course = Course::factory()->create(['status' => 'active']);
        $course->blogs()->attach($posts[0]->id);
        [$peer, $gate] = $this->peer((int) $course->id, [(int) $posts[0]->id], false);
        $caller = $this->open();
        $context = CourseCallerContext::enroll($caller, $this->profile);
        $context->begin();
        try {
            $context->saveBlog(new CourseMutation($this->profile), (string) Str::uuid(), 'correction-parent', (int) $posts[1]->id, [], [(int) $course->id]);
            file_put_contents($gate, 'go');
            $this->waitForBlockedPeers($caller, 1, 'SELECT status FROM courses WHERE id=');
            $context->commit();
        } finally {
            if ($caller->inTransaction()) {
                $context->rollBack();
            }
            $context->releaseAfterDisposition();
        }
        $exit = $peer->wait();
        file_put_contents(storage_path('app/blog-correction-observations.jsonl'), json_encode(['expected_conflict' => true, 'peer_exit' => $exit, 'stdout' => $peer->getOutput(), 'stderr' => $peer->getErrorOutput()], JSON_THROW_ON_ERROR)."\n", FILE_APPEND);
        $this->assertSame(1, $exit);
        $this->assertStringContainsString('The Blog selection changed concurrently.', $peer->getErrorOutput());
        foreach ($posts as $post) {
            $this->assertMemberships((int) $post->id, [(int) $course->id]);
        }
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
        $this->assertDatabaseHas('blog_posts', ['id' => $posts[0]->id, 'current_document_id' => null]);
    }

    /** @return iterable<string,array{string}> */
    public static function drivers(): iterable
    {
        yield 'mysql' => ['mysql'];
        yield 'mariadb' => ['mariadb'];
    }

    #[DataProvider('drivers')]
    public function test_native_publication_schedule_and_replay_agree_with_fresh_readers(string $driver): void
    {
        $this->reader($driver);
        $this->admin();
        config(['goldeneye.phase_iv_blog' => true]);
        $payload = $this->payload('immediate-correction', null);
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->get(route('blog-detail', $payload['slug']))->assertOk();
        $this->get(route('blog'))->assertSee($payload['title']);
        $this->get('/sitemap.xml')->assertSee($payload['slug']);
        $this->assertSame('+00:00', DB::selectOne('SELECT @@session.time_zone AS zone')->zone);
        $id = (int) DB::table('blog_posts')->where('slug', $payload['slug'])->value('id');
        $timestamp = DB::table('blog_posts')->where('id', $id)->value('published_at');
        $this->waitForClockChange();
        $this->post(route('admin.blog.store'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($timestamp, DB::table('blog_posts')->where('id', $id)->value('published_at'));
        $future = CarbonImmutable::now('UTC')->addMinutes(10)->setSecond(37);
        $scheduled = $this->payload('scheduled-correction', CmsDateTime::forStaffInput($future));
        $this->post(route('admin.blog.store'), $scheduled)->assertRedirect()->assertSessionHasNoErrors();
        $scheduledId = (int) DB::table('blog_posts')->where('slug', $scheduled['slug'])->value('id');
        $stored = $future->setSecond(0)->format('Y-m-d H:i:s');
        $this->assertSame($stored, DB::table('blog_posts')->where('id', $scheduledId)->value('published_at'));
        $this->get(route('blog-detail', $scheduled['slug']))->assertNotFound();
        $this->get(route('blog'))->assertDontSee($scheduled['title']);
        $this->get('/sitemap.xml')->assertDontSee($scheduled['slug']);
        $this->get(route('admin.blog.edit', $scheduledId))->assertOk()->assertSee(CmsDateTime::forStaffInput($future));
        $edit = array_replace($scheduled, ['mutation_id' => (string) Str::uuid(), 'title' => 'Scheduled correction edited']);
        $this->put(route('admin.blog.update', $scheduledId), $edit)->assertRedirect()->assertSessionHasNoErrors();
        $this->put(route('admin.blog.update', $scheduledId), $edit)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($stored, DB::table('blog_posts')->where('id', $scheduledId)->value('published_at'));
        DB::purge($driver);
        $this->assertSame('+00:00', DB::selectOne('SELECT @@session.time_zone AS zone')->zone);
        $this->assertSame(3, DB::table('cms_mutations')->whereNotNull('completed_at')->count());
    }

    #[DataProvider('drivers')]
    public function test_legacy_timestamp_instants_and_kathmandu_editing_remain_compatible(string $driver): void
    {
        $this->reader($driver);
        $this->admin();
        $legacy = BlogPost::factory()->create(['slug' => 'legacy-correction', 'published_at' => null]);
        $future = CarbonImmutable::now('UTC')->addHour()->setSecond(37);
        $writer = $this->open();
        $writer->exec("SET SESSION time_zone='+05:45'");
        $statement = $writer->prepare('UPDATE blog_posts SET published_at=FROM_UNIXTIME(?) WHERE id=?');
        $statement->execute([$future->getTimestamp(), (int) $legacy->id]);
        $statement = null;
        $before = $writer->query('SELECT UNIX_TIMESTAMP(published_at) FROM blog_posts WHERE id='.(int) $legacy->id)->fetchColumn();
        $writer = null;
        DB::purge($driver);
        $fresh = BlogPost::findOrFail($legacy->id);
        $this->assertSame($future->getTimestamp(), $fresh->published_at->getTimestamp());
        $this->assertSame(CmsDateTime::forStaffInput($future), CmsDateTime::forStaffInput($fresh->published_at));
        $this->get(route('blog-detail', $legacy->slug))->assertNotFound();
        config(['goldeneye.phase_iv_blog' => true]);
        $this->get(route('admin.blog.edit', $legacy->id))->assertOk()->assertSee(CmsDateTime::forStaffInput($future));
        $payload = $this->payload($legacy->slug, CmsDateTime::forStaffInput($future));
        $this->put(route('admin.blog.update', $legacy->id), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame((int) $before, (int) DB::selectOne('SELECT UNIX_TIMESTAMP(published_at) AS instant FROM blog_posts WHERE id=?', [$legacy->id])->instant);
        $this->get(route('blog-detail', $legacy->slug))->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee($legacy->slug);
        $nullDate = $this->payload('null-legacy-correction', null);
        config(['goldeneye.phase_iv_blog' => false]);
        $hidden = BlogPost::factory()->create(['slug' => $nullDate['slug'], 'status' => 'published', 'published_at' => null]);
        $past = BlogPost::factory()->published()->create(['slug' => 'past-legacy-correction', 'published_at' => now()->subHour()]);
        $draft = BlogPost::factory()->draft()->create(['slug' => 'draft-legacy-correction']);
        config(['goldeneye.phase_iv_blog' => true]);
        app(CourseMutation::class)->saveBlog((string) Str::uuid(), 'legacy-correction', (int) $hidden->id, ['title' => 'Unrelated edit'], null);
        $this->assertDatabaseHas('blog_posts', ['id' => $hidden->id, 'status' => 'published', 'published_at' => null]);
        $this->get(route('blog-detail', $hidden->slug))->assertNotFound();
        $this->get(route('blog-detail', $past->slug))->assertOk();
        $this->get(route('blog-detail', $draft->slug))->assertNotFound();
        $this->assertStringStartsWith('timestamp', DB::selectOne("SHOW COLUMNS FROM blog_posts WHERE Field='published_at'")->Type);
    }

    private function reader(string $driver): void
    {
        config(['database.default' => $driver]);
        DB::purge($driver);
        $this->assertSame($driver, DB::connection()->getDriverName());
        $this->assertSame(config('database.connections.'.$driver.'.database'), DB::selectOne('SELECT DATABASE() AS name')->name);
    }

    private function admin(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
    }

    /** @return array<string,mixed> */
    private function payload(string $slug, ?string $date): array
    {
        return ['title' => 'Title '.$slug, 'slug' => $slug, 'content' => '<p>Correction content</p>', 'status' => 'published', 'published_at' => $date, 'mutation_id' => (string) Str::uuid(), 'mutation_scope' => CourseMutation::BlogScope];
    }

    /** @param list<int> $blogs
     * @return array{Process,string}
     */
    private function peer(int $course, array $blogs, bool $orFail): array
    {
        $gate = sys_get_temp_dir().'/ge-blog-correction-'.Str::uuid();
        file_put_contents($gate.'.json', json_encode(['course' => $course, 'blogs' => $blogs, 'or_fail' => $orFail], JSON_THROW_ON_ERROR));
        $peer = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', base_path('tests/phase_iv_blog_correction_peer.php'), $gate], base_path());
        $peer->setTimeout(30);
        $peer->start();
        $this->peers[] = [$peer, $gate];
        $deadline = microtime(true) + 10;
        while (! is_file($gate.'.ready') && microtime(true) < $deadline) {
            usleep(20000);
        }
        $this->assertFileExists($gate.'.ready', $peer->getErrorOutput());

        return [$peer, $gate];
    }

    private function waitForBlockedPeers(PDO $caller, int $expected, string $sql = 'SELECT * FROM blog_posts WHERE id='): void
    {
        $deadline = microtime(true) + 10;
        $blocked = [];
        do {
            $blocked = array_filter($caller->query('SHOW FULL PROCESSLIST')->fetchAll(PDO::FETCH_ASSOC), static fn (array $row): bool => str_contains((string) $row['Info'], $sql) && str_contains((string) $row['Info'], 'FOR UPDATE'));
            if (count($blocked) === $expected) {
                break;
            }
            usleep(20000);
        } while (microtime(true) < $deadline);
        $this->assertCount($expected, $blocked, 'Positively observe concurrent peers waiting at Blog owner locks.');
    }

    private function finishPeer(Process $peer): void
    {
        $exit = $peer->wait();
        file_put_contents(storage_path('app/blog-correction-observations.jsonl'), json_encode(['peer_exit' => $exit, 'stdout' => $peer->getOutput(), 'stderr' => $peer->getErrorOutput()], JSON_THROW_ON_ERROR)."\n", FILE_APPEND);
        $this->assertSame(0, $exit, $peer->getErrorOutput());
        $result = json_decode($peer->getOutput(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertArrayHasKey('attached', $result);
    }

    /** @param list<int> $expected */
    private function assertMemberships(int $blog, array $expected): void
    {
        sort($expected);
        $actual = DB::table('blog_course')->where('blog_id', $blog)->orderBy('course_id')->pluck('course_id')->map(intval(...))->all();
        file_put_contents(storage_path('app/blog-correction-observations.jsonl'), json_encode(['blog' => $blog, 'expected' => $expected, 'actual' => $actual], JSON_THROW_ON_ERROR)."\n", FILE_APPEND);
        $this->assertSame($expected, $actual);
    }

    private function open(): PDO
    {
        $state = NativeMutationBoundary::enter();
        try {
            return $this->profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }

    private function waitForClockChange(): void
    {
        $before = gmdate('Y-m-d H:i:s');
        $deadline = microtime(true) + 2;
        while (gmdate('Y-m-d H:i:s') === $before && microtime(true) < $deadline) {
            usleep(20000);
        }
        $this->assertNotSame($before, gmdate('Y-m-d H:i:s'));
    }
}
