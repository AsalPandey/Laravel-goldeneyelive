<?php

namespace Tests\Feature;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionSafety;
use App\Traits\InteractsWithAssets;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Events\Dispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionProperty;
use Tests\TestCase;
use Throwable;

final class Ge0r38RollbackEventRootCallbackOwnershipTest extends TestCase
{
    use RefreshDatabase;

    private string $fixture;

    private string $bytes;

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
        $this->withoutExceptionHandling();
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Admin');
        $this->actingAs($user);
        $this->fixture = storage_path('framework/testing/ge0r38-').bin2hex(random_bytes(8));
        File::makeDirectory($this->fixture.'/site/img', 0755, true);
        $this->app->usePublicPath($this->fixture);
        $this->bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    protected function tearDown(): void
    {
        foreach (DB::getConnections() as $connection) {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack(0);
            }
        }
        File::deleteDirectory($this->fixture);
        RefreshDatabaseState::$migrated = false;
        parent::tearDown();
    }

    private function notice(): Notice
    {
        return Notice::factory()->create(['title' => 'Original', 'subtitle' => 'Original content', 'image' => null, 'display_version' => 50]);
    }

    private function image(): UploadedFile
    {
        $source = $this->fixture.'/source-'.bin2hex(random_bytes(8)).'.png';
        File::put($source, $this->bytes);

        return new UploadedFile($source, 'review.png', 'image/png', null, true);
    }

    private function update(Notice $notice): void
    {
        $this->put(route('admin.notices.update', $notice), ['title' => 'Route replacement', 'subtitle' => 'Route content', 'status' => 'active', 'image' => $this->image()])->assertRedirect();
    }

    private function paths(): array
    {
        return array_map(fn ($f): string => str_replace('\\', '/', substr($f->getPathname(), strlen(public_path()) + 1)), File::allFiles(public_path('site/img')));
    }

    private function latest(array $known = []): string
    {
        $new = array_values(array_diff($this->paths(), $known));
        $this->assertCount(1, $new);

        return $new[0];
    }

    private function failed(Notice $notice, Throwable $primary): void
    {
        $caught = null;
        try {
            $this->update($notice);
        } catch (Throwable $e) {
            $caught = $e;
        }
        $this->assertTrue($caught === $primary, 'Primary identity: '.($caught?->getMessage() ?? 'no exception'));
    }

    private function write(Notice $notice, string $path): void
    {
        DB::connection()->getPdo()->prepare('UPDATE notices SET title=?,subtitle=?,image=?,display_version=? WHERE id=?')->execute(['Callback durable', 'Callback content', $path, 91, $notice->id]);
    }

    private function reference(Notice $notice, string $path): void
    {
        $final = $notice->fresh();
        $this->assertSame($path, $final->image);
        $this->assertSame('Callback durable', $final->title);
        $this->assertSame('Callback content', $final->subtitle);
        $this->assertSame(91, $final->display_version);

        $this->assertFileExists(public_path($path), 'Committed Notice image must have bytes');
        $this->assertSame($this->bytes, File::get(public_path($path)));
    }

    private function balanced(): void
    {
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
        $safety = app(UploadTransactionSafety::class);
        if ((new \ReflectionClass($safety))->hasProperty('attempts')) {
            $this->assertCount(0, (new ReflectionProperty($safety, 'attempts'))->getValue($safety));
        }
    }

    public static function pendingCases(): array
    {
        $cases = [];
        foreach (['begin', 'persist'] as $stage) {
            foreach ([true, false] as $caller) {
                foreach (['pdo', 'sibling', 'throw', 'wrapper', 'object-twice', 'similar', 'register-during'] as $kind) {
                    $cases[$stage.'-'.($caller ? 'caller' : 'root').'-'.$kind] = [$stage, $caller, $kind];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('pendingCases')]
    public function test_pending_independent(string $stage, bool $caller, string $kind): void
    {
        $notice = $this->notice();
        if ($caller) {
            DB::beginTransaction();
        }
        $primary = new LogicException('Independent pending primary');
        $path = null;
        $ran = 0;
        $newRan = 0;
        $register = function () use ($notice, $kind, &$path, &$ran, &$newRan): void {
            $effect = function () use ($notice, $kind, &$path, &$ran, &$newRan): void {
                $ran++;
                if ($kind === 'sibling') {
                    DB::beginTransaction();
                }
                $this->write($notice, $path);
                if ($kind === 'register-during') {
                    DB::connection()->afterRollBack(function () use (&$newRan): void {
                        $newRan++;
                    });
                }
                if ($kind === 'sibling') {
                    DB::commit();
                }
                if ($kind === 'throw') {
                    throw new LogicException('Independent secondary');
                }
            };
            if ($kind === 'wrapper') {
                DB::connection()->afterRollBack(function () use ($effect): void {
                    $effect();
                });
            } elseif ($kind === 'object-twice') {
                $object = new class($effect)
                {
                    public function __construct(private \Closure $effect) {}

                    public function __invoke(): void
                    {
                        ($this->effect)();
                    }
                };
                DB::connection()->afterRollBack($object);
                DB::connection()->afterRollBack($object);
            } else {
                DB::connection()->afterRollBack($effect);
            }
        };
        if ($stage === 'begin') {
            $armed = true;
            app('events')->listen(TransactionBeginning::class, function () use (&$armed, &$path, $primary, $register): void {
                if (! $armed) {
                    return;
                } $armed = false;
                $path = $this->latest();
                $register();
                throw $primary;
            });
        } else {
            Notice::updating(function (Notice $model) use ($notice, &$path, $register, $primary): void {
                if ($model->id !== $notice->id) {
                    return;
                } $path = $model->image;
                $register();
                throw $primary;
            });
        }
        $this->failed($notice, $primary);
        if ($caller) {
            DB::commit();
        }
        $this->assertSame($kind === 'object-twice' ? 2 : 1, $ran);
        $this->assertSame(0, $newRan, 'Callbacks registered during replay follow the surviving caller/root outcome');
        $this->reference($notice, $path);
        $this->balanced();
    }

    public static function eventCases(): array
    {
        $cases = [];
        foreach (['begin', 'persist'] as $stage) {
            foreach ([true, false] as $caller) {
                foreach (['direct', 'throw', 'multiple', 'wildcard'] as $effect) {
                    $cases[$stage.'-'.($caller ? 'caller' : 'root').'-'.$effect] = [$stage, $caller, $effect];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('eventCases')]
    public function test_rollback_event_reference(string $stage, bool $caller, string $effect): void
    {
        $notice = $this->notice();
        if ($caller) {
            DB::beginTransaction();
        }
        $primary = new LogicException('Rollback-event primary');
        $path = null;
        $events = 0;
        $second = 0;
        $listener = function () use ($notice, $effect, &$path, &$events): void {
            $events++;
            $this->write($notice, $path);
            if ($effect === 'throw') {
                throw new LogicException('Secondary rollback event failure');
            }
        };
        app('events')->listen($effect === 'wildcard' ? 'Illuminate\\Database\\Events\\TransactionRolled*' : TransactionRolledBack::class, $listener);
        if ($effect === 'multiple') {
            app('events')->listen(TransactionRolledBack::class, function () use ($notice, &$second): void {
                $second++;
                DB::table('notices')->where('id', $notice->id)->update(['badge' => 'Second rollback listener']);
            });
        }
        if ($stage === 'begin') {
            $armed = true;
            app('events')->listen(TransactionBeginning::class, function () use (&$armed, &$path, $primary): void {
                if (! $armed) {
                    return;
                } $armed = false;
                $path = $this->latest();
                throw $primary;
            });
        } else {
            Notice::updating(function (Notice $model) use ($notice, &$path, $primary): void {
                if ($model->id !== $notice->id) {
                    return;
                } $path = $model->image;
                throw $primary;
            });
        }
        $this->failed($notice, $primary);
        if ($caller) {
            DB::commit();
        } $this->assertSame(1, $events);
        $this->reference($notice, $path);
        $this->assertSame($effect === 'multiple' ? 1 : 0, $second);
        if ($effect === 'multiple') {
            $this->assertSame('Second rollback listener', $notice->fresh()->badge);
        }
        $this->balanced();
    }

    public static function rootCallbackCases(): array
    {
        return ['before' => [true, 'direct'], 'after' => [false, 'direct'], 'fresh-commit' => [false, 'fresh'], 'fresh-pending' => [false, 'pending'], 'throw' => [false, 'throw']];
    }

    #[DataProvider('rootCallbackCases')]
    public function test_root_batch_retirement_and_reference(bool $before, string $effect): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $root = app('db.transactions')->getPendingTransactions()->last();
        $path = null;
        $ran = 0;
        $revertedCommit = 0;
        $newCommit = 0;
        $newRoot = null;
        $secondary = new LogicException('Caller rollback secondary');
        $register = function () use ($notice, $effect, $secondary, &$path, &$ran, &$newCommit, &$newRoot): void {
            DB::connection()->afterRollBack(function () use ($notice, $effect, $secondary, &$path, &$ran, &$newCommit, &$newRoot): void {
                $ran++;
                if (in_array($effect, ['fresh', 'pending'], true)) {
                    DB::beginTransaction();
                    $newRoot = app('db.transactions')->getPendingTransactions()->last();
                    DB::afterCommit(function () use (&$newCommit): void {
                        $newCommit++;
                    });
                }
                $this->write($notice, $path);
                if ($effect === 'fresh') {
                    DB::commit();
                }
                if ($effect === 'throw') {
                    throw $secondary;
                }
            });
        };
        if ($before) {
            $register();
        }
        Notice::updated(function (Notice $updated) use ($notice, &$revertedCommit): void {
            if ($updated->id === $notice->id) {
                DB::afterCommit(function () use (&$revertedCommit): void {
                    $revertedCommit++;
                });
            }
        });
        $this->update($notice);
        $path = $notice->fresh()->image;
        $this->assertSame(1, DB::transactionLevel());
        $this->assertSame($root, app('db.transactions')->getPendingTransactions()->last());
        $this->assertFileExists(public_path($path));
        if (! $before) {
            $register();
        }
        $caught = null;
        try {
            DB::rollBack(0);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertTrue($caught === ($effect === 'throw' ? $secondary : null));
        $this->assertSame(1, $ran);
        $this->assertSame(0, $revertedCommit, 'A fresh root must not execute reverted helper afterCommit callbacks');
        if ($newRoot !== null) {
            $this->assertNull($newRoot->parent);
        }
        if ($effect === 'pending') {
            $this->assertSame(1, DB::transactionLevel());
            $this->assertSame($newRoot, app('db.transactions')->getPendingTransactions()->last());
            DB::commit();
        }
        $this->assertSame(in_array($effect, ['fresh', 'pending'], true) ? 1 : 0, $newCommit);
        $this->reference($notice, $path);
        $this->balanced();
    }

    public static function multipleHelperReferences(): array
    {
        return ['A' => [[0]], 'B' => [[1]], 'both' => [[0, 1]]];
    }

    #[DataProvider('multipleHelperReferences')]
    public function test_multiple_successful_helpers_then_root_reference(array $selected): void
    {
        $notices = [$this->notice(), $this->notice()];
        DB::beginTransaction();
        $paths = [];
        foreach ($notices as $notice) {
            $this->update($notice);
            $paths[] = $notice->fresh()->image;
        }
        DB::connection()->afterRollBack(function () use ($selected, $notices, $paths): void {
            foreach ($selected as $index) {
                $this->write($notices[$index], $paths[$index]);
            }
        });
        DB::rollBack(0);
        foreach ($selected as $index) {
            $this->reference($notices[$index], $paths[$index]);
        }
        foreach (array_diff([0, 1], $selected) as $index) {
            $this->assertNull($notices[$index]->fresh()->image);
        }
        $this->balanced();
    }

    public static function listenerOwnershipCases(): array
    {
        $cases = [];
        foreach ([true, false] as $caller) {
            foreach (['sql', 'child-commit', 'child-rollback', 'child-pending', 'two-listeners-pending'] as $mode) {
                $cases[($caller ? 'caller' : 'root').'-'.$mode] = [$caller, $mode];
            }
        }

        return $cases;
    }

    #[DataProvider('listenerOwnershipCases')]
    public function test_every_commit_requires_exact_listener_ownership(bool $caller, string $mode): void
    {
        $notice = $this->notice();
        $originalBadge = $notice->badge;
        if ($caller) {
            DB::beginTransaction();
            DB::table('notices')->where('id', $notice->id)->update(['badge' => 'Caller SQL']);
        }
        $parent = app('db.transactions')->getPendingTransactions()->last();
        $helper = null;
        $child = null;
        $first = 0;
        $second = 0;
        if ($mode === 'two-listeners-pending') {
            Notice::updated(function (Notice $updated) use ($notice, &$first): void {
                if ($updated->id === $notice->id) {
                    $first++;
                    DB::table('notices')->where('id', $notice->id)->update(['button_text' => 'First listener']);
                }
            });
        }
        Notice::updated(function (Notice $updated) use ($notice, $mode, &$helper, &$child, &$second): void {
            if ($updated->id !== $notice->id) {
                return;
            }
            $second++;
            $helper = app('db.transactions')->getPendingTransactions()->last();
            if ($mode !== 'sql') {
                DB::beginTransaction();
                $child = app('db.transactions')->getPendingTransactions()->last();
                $this->assertSame($helper, $child->parent);
            }
            DB::connection()->getPdo()->prepare('UPDATE notices SET badge=? WHERE id=?')->execute(['Listener SQL', $notice->id]);
            if ($mode === 'child-commit') {
                DB::commit();
            } elseif ($mode === 'child-rollback') {
                DB::rollBack();
            }
        });
        $caught = null;
        try {
            $this->update($notice);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertSame(1, $second);
        $this->assertSame($mode === 'two-listeners-pending' ? 1 : 0, $first);
        $this->assertSame($parent, $helper->parent);
        $pending = in_array($mode, ['child-pending', 'two-listeners-pending'], true);
        if ($pending) {
            $this->assertInstanceOf(\RuntimeException::class, $caught);
            $this->assertSame('Reentrant upload transaction commit ownership is uncertain.', $caught->getMessage());
            $this->assertSame(($caller ? 1 : 0) + 2, DB::transactionLevel());
            $this->assertSame($child, app('db.transactions')->getPendingTransactions()->last());
            $this->assertTrue(DB::connection()->getPdo()->inTransaction());
            $this->assertSame('Listener SQL', $notice->fresh()->badge);
            $this->assertFileExists(public_path($notice->fresh()->image));
            DB::rollBack(($caller ? 1 : 0));
            $this->assertSame($caller ? 'Caller SQL' : $originalBadge, $notice->fresh()->badge);
            $this->assertSame('Original', $notice->fresh()->title);
        } else {
            $this->assertNull($caught);
            $this->assertSame($caller ? 1 : 0, DB::transactionLevel());
            $this->assertSame($parent, app('db.transactions')->getPendingTransactions()->last());
            $this->assertSame($mode === 'child-rollback' ? ($caller ? 'Caller SQL' : $originalBadge) : 'Listener SQL', $notice->fresh()->badge);
        }
        if ($caller) {
            DB::commit();
        }
        if (! $pending) {
            $final = $notice->fresh();
            $this->assertSame(51, $final->display_version);
            $this->assertSame('Route replacement', $final->title);
            $this->assertSame($this->bytes, File::get(public_path($final->image)));
        }
        $this->balanced();
    }

    public static function persistenceReentryCases(): array
    {
        return ['caller-two' => [true, false], 'root-two' => [false, false], 'caller-three' => [true, true], 'root-three' => [false, true]];
    }

    #[DataProvider('persistenceReentryCases')]
    public function test_persistence_reentry_commits_only_own_record(bool $caller, bool $three): void
    {
        $notice = $this->notice();
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id]);
        if ($caller) {
            DB::beginTransaction();
        }
        $records = [];
        $counts = ['A' => 0, 'B' => 0, 'C' => 0];
        Notice::updated(function (Notice $updated) use ($notice, $testimonial, &$records, &$counts): void {
            if ($updated->id !== $notice->id) {
                return;
            }
            $counts['A']++;
            $records['A'] = app('db.transactions')->getPendingTransactions()->last();
            $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Persistence B', 'content' => 'B content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
            $this->assertSame($records['A'], app('db.transactions')->getPendingTransactions()->last());
        });
        Testimonial::updated(function ($updated) use ($testimonial, $course, $three, &$records, &$counts): void {
            if ($updated->id !== $testimonial->id) {
                return;
            }
            $counts['B']++;
            $records['B'] = app('db.transactions')->getPendingTransactions()->last();
            $this->assertSame($records['A'], $records['B']->parent);
            if ($three) {
                $payload = $course->getAttributes();
                $payload['photo'] = $this->image();
                $this->put(route('admin.courses.update', $course), $payload)->assertRedirect();
                $this->assertSame($records['B'], app('db.transactions')->getPendingTransactions()->last());
            }
        });
        Course::updated(function ($updated) use ($course, &$records, &$counts): void {
            if ($updated->id === $course->id) {
                $counts['C']++;
                $records['C'] = app('db.transactions')->getPendingTransactions()->last();
                $this->assertSame($records['B'], $records['C']->parent);
            }
        });
        $this->update($notice);
        $this->assertSame(['A' => 1, 'B' => 1, 'C' => $three ? 1 : 0], $counts);
        $this->assertSame($caller ? 1 : 0, DB::transactionLevel());
        if ($caller) {
            DB::commit();
        }
        foreach ([$notice->fresh()->image, $testimonial->fresh()->photo, ...($three ? [$course->fresh()->photo] : [])] as $path) {
            $this->assertSame($this->bytes, File::get(public_path($path)));
        }
        $this->balanced();
    }

    public static function eventBoundaryCases(): array
    {
        $cases = [];
        foreach ([false, true] as $three) {
            foreach (['native', 'child-commit', 'child-rollback', 'child-pending'] as $mode) {
                $cases[($three ? 'ABC' : 'AB').'-'.$mode] = [$three, $mode, 'continue'];
            }
        }
        $cases['ABC-B-fails'] = [true, 'native', 'B-fails'];
        $cases['ABC-A-fails'] = [true, 'native', 'A-fails'];
        $cases['ABC-event-throws'] = [true, 'native', 'event-throws'];

        return $cases;
    }

    #[DataProvider('eventBoundaryCases')]
    public function test_events_protect_every_active_route_ancestor(bool $three, string $mode, string $outcome): void
    {
        $outer = $this->notice();
        $target = $this->notice();
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '']);
        DB::beginTransaction();
        $known = [];
        $depth = 0;
        $seen = [];
        $path = null;
        $events = 0;
        $boundary = null;
        $attempts = [];
        $deepest = new LogicException('Deepest event primary');
        $middle = new LogicException('Middle event primary');
        $ancestor = new LogicException('Ancestor event primary');
        app('events')->listen(TransactionRolledBack::class, function () use ($target, $mode, $outcome, &$events, &$path, &$boundary): void {
            if ($events !== 0 || $path === null) {
                return;
            }
            $events++;
            $this->write($target, $path);
            if ($mode === 'native') {
                DB::connection()->getPdo()->exec('SAVEPOINT review_event_native');
            } else {
                DB::beginTransaction();
                $boundary = app('db.transactions')->getPendingTransactions()->last();
            }
            DB::table('notices')->where('id', $target->id)->update(['badge' => 'Event boundary SQL']);
            if ($mode === 'child-commit') {
                DB::commit();
            } elseif ($mode === 'child-rollback') {
                DB::rollBack();
            }
            if ($outcome === 'event-throws') {
                throw new LogicException('Secondary event boundary failure');
            }
        });
        app('events')->listen(TransactionBeginning::class, function () use ($three, $mode, $outcome, $testimonial, $deepest, $middle, $ancestor, &$depth, &$seen, &$known, &$path, &$attempts): void {
            if (isset($seen[$depth])) {
                return;
            }
            $seen[$depth] = true;
            $known[] = $this->latest($known);
            $attempts[] = DB::connection()->getEventDispatcher();
            if ($depth === 0) {
                $depth = 1;
                $caught = null;
                try {
                    $this->post(route('admin.branding.update'), ['site_name' => 'Event ancestor B', 'about_image' => $this->image()])->assertRedirect();
                } catch (Throwable $exception) {
                    $caught = $exception;
                }
                if ($three && $mode === 'child-pending') {
                    $this->assertInstanceOf(\RuntimeException::class, $caught);
                    $this->assertSame('Upload transaction begin outcome is uncertain.', $caught->getMessage());
                } else {
                    $this->assertTrue($caught === ($three ? ($outcome === 'B-fails' ? $middle : null) : $deepest));
                }
                $depth = 0;
                if ($outcome === 'A-fails') {
                    throw $ancestor;
                }

                return;
            }
            if ($three && $depth === 1) {
                $depth = 2;
                $caught = null;
                try {
                    $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Event C', 'content' => 'Event C content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()]);
                } catch (Throwable $exception) {
                    $caught = $exception;
                }
                $this->assertTrue($caught === $deepest);
                $depth = 1;
                if ($outcome === 'B-fails') {
                    throw $middle;
                }

                return;
            }
            $path = end($known);
            throw $deepest;
        });
        $caught = null;
        try {
            $this->update($outer);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        if ($mode === 'child-pending' || $outcome === 'B-fails') {
            $this->assertInstanceOf(\RuntimeException::class, $caught);
            $this->assertSame('Upload transaction begin outcome is uncertain.', $caught->getMessage());
        } else {
            $this->assertTrue($caught === ($outcome === 'A-fails' ? $ancestor : null), 'Ancestor outcome: '.($caught?->getMessage() ?? 'no exception'));
        }
        $this->assertSame(1, $events);
        foreach (array_slice($attempts, 0, -1) as $attempt) {
            $this->assertTrue((new ReflectionProperty($attempt, 'descendantCallbacksRan'))->getValue($attempt));
        }
        if ($mode === 'native') {
            DB::table('notices')->where('id', $target->id)->update(['badge' => 'Later event SQL']);
            DB::connection()->getPdo()->exec('ROLLBACK TO SAVEPOINT review_event_native');
            $this->assertNull($target->fresh()->badge);
            DB::connection()->getPdo()->exec('RELEASE SAVEPOINT review_event_native');
        } elseif ($mode === 'child-pending') {
            $this->assertSame($boundary, app('db.transactions')->getPendingTransactions()->last());
            DB::rollBack($boundary->level - 1);
            $this->assertNull($target->fresh()->badge);
        } else {
            $this->assertSame($mode === 'child-commit' ? 'Event boundary SQL' : null, $target->fresh()->badge);
        }
        while (DB::transactionLevel() > 1) {
            DB::commit();
        }
        DB::commit();
        $this->reference($target, $path);
        $this->balanced();
    }

    public static function combinedSources(): array
    {
        return ['record-event' => [true, false], 'event-root' => [false, true], 'record-event-root' => [true, true]];
    }

    #[DataProvider('combinedSources')]
    public function test_combined_real_rollback_sources(bool $recordCallback, bool $rootCallback): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $path = null;
        $recordCount = 0;
        $rootCount = 0;
        $eventCount = 0;
        $primary = new LogicException('Combined source primary');
        if ($rootCallback) {
            DB::connection()->afterRollBack(function () use ($notice, &$path, &$rootCount): void {
                $rootCount++;
                $this->write($notice, $path);
            });
        }
        app('events')->listen(TransactionRolledBack::class, function () use ($notice, &$path, &$eventCount): void {
            if ($path !== null) {
                $eventCount++;
                $this->write($notice, $path);
            }
        });
        Notice::updating(function (Notice $updated) use ($notice, $recordCallback, $primary, &$path, &$recordCount): void {
            if ($updated->id !== $notice->id) {
                return;
            }
            $path = $updated->image;
            if ($recordCallback) {
                DB::connection()->afterRollBack(function () use ($notice, &$path, &$recordCount): void {
                    $recordCount++;
                    $this->write($notice, $path);
                });
            }
            throw $primary;
        });
        $this->failed($notice, $primary);
        $rootCallback ? DB::rollBack(0) : DB::commit();
        $this->assertSame($recordCallback ? 1 : 0, $recordCount);
        $this->assertSame($rootCallback ? 1 : 0, $rootCount);
        $this->assertSame($rootCallback ? 2 : 1, $eventCount);
        $this->reference($notice, $path);
        $this->balanced();
    }

    public function test_event_uncertainty_is_connection_local(): void
    {
        $notice = $this->notice();
        $first = DB::getDefaultConnection();
        config(['database.connections.ge0r38_event_b' => config('database.connections.'.$first)]);
        $second = DB::connection('ge0r38_event_b');
        $second->setTransactionManager(app('db.transactions'));
        $second->setEventDispatcher(new Dispatcher($this->app));
        $second->getPdo();
        DB::beginTransaction();
        $primary = new LogicException('A primary');
        $path = null;
        $events = 0;
        Notice::updating(function (Notice $updated) use ($notice, $primary, &$path): void {
            if ($updated->id === $notice->id) {
                $path = $updated->image;
                throw $primary;
            }
        });
        app('events')->listen(TransactionRolledBack::class, function () use ($notice, $first, $second, &$path, &$events): void {
            $events++;
            $this->write($notice, $path);
            DB::setDefaultConnection('ge0r38_event_b');
            try {
                $harness = new Ge0r38AssetHarness;
                $otherPath = $harness->upload($this->image());
                $otherPrimary = new LogicException('B clean primary');
                $caught = null;
                try {
                    $harness->persist(static function () use ($otherPrimary): void {
                        throw $otherPrimary;
                    }, [$otherPath]);
                } catch (Throwable $exception) {
                    $caught = $exception;
                }
                $this->assertTrue($caught === $otherPrimary);
                $this->assertFileDoesNotExist(public_path($otherPath));
                $this->assertSame(0, $second->transactionLevel());
                $this->assertFalse($second->getPdo()->inTransaction());
            } finally {
                DB::setDefaultConnection($first);
            }
        });
        $this->failed($notice, $primary);
        DB::commit();
        $this->assertSame(1, $events);
        $this->reference($notice, $path);
        $this->balanced();
    }

    public function test_caller_root_rollback_callback_reference(): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $this->update($notice);
        $path = $notice->fresh()->image;
        $this->assertFileExists(public_path($path));
        $ran = 0;
        DB::connection()->afterRollBack(function () use ($notice, $path, &$ran): void {
            $ran++;
            $this->write($notice, $path);
        });
        DB::rollBack(0);
        $this->assertSame(1, $ran);
        $this->reference($notice, $path);
        $this->balanced();
    }

    public function test_commit_ownership_without_descendant_callback(): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $caller = app('db.transactions')->getPendingTransactions()->last();
        $child = null;
        Notice::updated(function (Notice $model) use ($notice, &$child): void {
            if ($model->id !== $notice->id) {
                return;
            } DB::beginTransaction();
            $child = app('db.transactions')->getPendingTransactions()->last();
        });
        $caught = null;
        try {
            $this->update($notice);
        } catch (Throwable $e) {
            $caught = $e;
        }

        DB::commit();
        $this->assertNotNull($caught, 'Helper must refuse to commit a listener-owned pending child');
    }

    public static function cleanCases(): array
    {
        return ['begin-caller' => ['begin', true], 'begin-root' => ['begin', false], 'persist-caller' => ['persist', true], 'persist-root' => ['persist', false]];
    }

    #[DataProvider('cleanCases')]
    public function test_no_callback_compensation_and_fresh_root(string $stage, bool $caller): void
    {
        $notice = $this->notice();
        if ($caller) {
            DB::beginTransaction();
        } $primary = new LogicException('Clean primary');
        $path = null;
        if ($stage === 'begin') {
            $armed = true;
            app('events')->listen(TransactionBeginning::class, function () use (&$armed, &$path, $primary): void {
                if (! $armed) {
                    return;
                } $armed = false;
                $path = $this->latest();
                throw $primary;
            });
        } else {
            Notice::updating(function (Notice $model) use ($notice, &$path, $primary): void {
                if ($model->id === $notice->id) {
                    $path = $model->image;
                    throw $primary;
                }
            });
        }
        $this->failed($notice, $primary);
        if ($caller) {
            DB::commit();
        } $this->assertFileDoesNotExist(public_path($path));
        $this->assertNull($notice->fresh()->image);
        $this->balanced();
        DB::beginTransaction();
        DB::commit();
        $this->balanced();
    }

    public static function reentrantCases(): array
    {
        return ['AB' => [false, false, false], 'ABC-B-continues' => [true, false, false], 'ABC-B-fails' => [true, true, false], 'ABC-A-fails' => [true, true, true], 'ABC-callback-throws' => [true, false, false, true]];
    }

    #[DataProvider('reentrantCases')]
    public function test_native_boundaries_across_active_route_ancestors(bool $three, bool $failB, bool $failA, bool $throwCallback = false): void
    {
        $outer = $this->notice();
        $target = $this->notice();
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '']);
        DB::beginTransaction();
        $known = [];
        $depth = 0;
        $armed = true;
        $path = null;
        $ran = 0;
        $seen = [];
        $primaryC = new LogicException('Independent deepest primary');
        $primaryB = new LogicException('Independent B primary');
        $primaryA = new LogicException('Independent A primary');
        $attempts = [];
        app('events')->listen(TransactionBeginning::class, function () use ($three, $failB, $failA, $throwCallback, $testimonial, $target, $primaryC, $primaryB, $primaryA, &$depth, &$armed, &$known, &$path, &$ran, &$seen, &$attempts): void {
            if (! $armed || isset($seen[$depth])) {
                return;
            } $seen[$depth] = true;
            $known[] = $this->latest($known);
            $attempts[] = DB::connection()->getEventDispatcher();
            $records = app('db.transactions')->getPendingTransactions()->values();
            $this->assertSame($depth + 2, DB::transactionLevel());
            $this->assertSame($records->get($depth), $records->last()->parent);
            if ($depth === 0) {
                $depth = 1;
                $caught = null;
                try {
                    $this->post(route('admin.branding.update'), ['site_name' => 'Independent B', 'about_image' => $this->image()])->assertRedirect();
                } catch (Throwable $e) {
                    $caught = $e;
                }
                $this->assertTrue($caught === ($three ? ($failB ? $primaryB : null) : $primaryC), 'B exception identity');
                $depth = 0;
                $armed = false;
                if ($failA) {
                    throw $primaryA;
                }

                return;
            }
            if ($three && $depth === 1) {
                $depth = 2;
                $caught = null;
                try {
                    $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Independent C', 'content' => 'Nested content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()])->assertRedirect();
                } catch (Throwable $e) {
                    $caught = $e;
                }
                $this->assertTrue($caught === $primaryC, 'C exception identity');
                $depth = 1;
                if ($failB) {
                    throw $primaryB;
                }

                return;
            }
            $path = end($known);
            DB::connection()->afterRollBack(function () use ($target, $throwCallback, &$path, &$ran): void {
                $ran++;
                $this->write($target, $path);
                DB::connection()->getPdo()->exec('SAVEPOINT review_nested_native');
                DB::table('notices')->where('id', $target->id)->update(['badge' => 'after native marker']);
                if ($throwCallback) {
                    throw new LogicException('Independent C rollback callback secondary');
                }
            });
            DB::commit();
            throw $primaryC;
        });
        $caught = null;
        try {
            $this->update($outer);
        } catch (Throwable $e) {
            $caught = $e;
        }

        if ($three && $failB && ! $failA) {
            $this->assertInstanceOf(\RuntimeException::class, $caught);
            $this->assertSame('Upload transaction begin outcome is uncertain.', $caught->getMessage());
        } else {
            $this->assertTrue($caught === ($failA ? $primaryA : null), 'A exception identity');
        } $this->assertSame(1, $ran);
        foreach (array_slice($attempts, 0, -1) as $attempt) {
            $this->assertTrue((new ReflectionProperty($attempt, 'descendantCallbacksRan'))->getValue($attempt));
        }
        $this->assertCount(0, (new ReflectionProperty(app(UploadTransactionSafety::class), 'attempts'))->getValue(app(UploadTransactionSafety::class)));
        DB::table('notices')->where('id', $target->id)->update(['badge' => 'later SQL']);
        DB::connection()->getPdo()->exec('ROLLBACK TO SAVEPOINT review_nested_native');
        $this->assertNull($target->fresh()->badge);
        DB::connection()->getPdo()->exec('RELEASE SAVEPOINT review_nested_native');
        while (DB::transactionLevel() > 1) {
            DB::commit();
        } DB::commit();
        $this->reference($target, $path);
        $this->balanced();
        DB::beginTransaction();
        DB::commit();
        $this->balanced();
    }

    public static function routeCases(): array
    {
        return ['course' => ['course'], 'testimonial' => ['testimonial'], 'branding' => ['branding']];
    }

    #[DataProvider('routeCases')]
    public function test_independent_cross_caller_pending(string $kind): void
    {
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id]);
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '']);
        DB::beginTransaction();
        $primary = new LogicException('Independent cross-caller primary');
        $path = null;
        $armed = true;
        $ran = 0;
        app('events')->listen(TransactionBeginning::class, function () use ($kind, $course, $testimonial, $primary, &$path, &$armed, &$ran): void {
            if (! $armed) {
                return;
            } $armed = false;
            $path = $this->latest();
            DB::connection()->afterRollBack(function () use ($kind, $course, $testimonial, &$path, &$ran): void {
                $ran++;
                if ($kind === 'course') {
                    DB::connection()->getPdo()->prepare('UPDATE courses SET photo=? WHERE id=?')->execute([$path, $course->id]);
                } elseif ($kind === 'testimonial') {
                    DB::connection()->getPdo()->prepare('UPDATE testimonials SET photo=? WHERE id=?')->execute([$path, $testimonial->id]);
                } else {
                    DB::connection()->getPdo()->prepare('UPDATE site_settings SET value=? WHERE key=?')->execute([$path, 'about_image']);
                }
            });
            throw $primary;
        });
        $caught = null;
        try {
            if ($kind === 'course') {
                $payload = $course->getAttributes();
                $payload['photo'] = $this->image();
                $this->put(route('admin.courses.update', $course), $payload);
            } elseif ($kind === 'testimonial') {
                $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Independent review', 'content' => 'Independent content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()]);
            } else {
                $this->post(route('admin.branding.update'), ['site_name' => 'Independent branding', 'about_image' => $this->image()]);
            }
        } catch (Throwable $e) {
            $caught = $e;
        }
        $this->assertTrue($caught === $primary, 'Cross-caller primary identity');
        DB::commit();
        $this->assertSame(1, $ran);
        $reference = $kind === 'course' ? $course->fresh()->photo : ($kind === 'testimonial' ? $testimonial->fresh()->photo : SiteSetting::where('key', 'about_image')->value('value'));
        $this->assertSame($path, $reference);
        $this->assertSame($this->bytes, File::get(public_path($reference)));
        $this->balanced();
    }

    public static function courseRollbackSources(): array
    {
        return ['event-caller' => [true, false], 'event-root' => [false, false], 'later-root-callback' => [true, true]];
    }

    #[DataProvider('courseRollbackSources')]
    public function test_course_reference_survives_event_or_later_root_callback(bool $caller, bool $rootCallback): void
    {
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id]);
        if ($caller) {
            DB::beginTransaction();
        }
        $primary = new LogicException('Course rollback source primary');
        $path = null;
        $ran = 0;
        $write = function () use ($course, &$path, &$ran): void {
            $ran++;
            DB::connection()->getPdo()->prepare('UPDATE courses SET photo=? WHERE id=?')->execute([$path, $course->id]);
        };
        if (! $rootCallback) {
            app('events')->listen(TransactionBeginning::class, function () use ($primary, &$path): void {
                $path = $this->latest();
                throw $primary;
            });
            app('events')->listen(TransactionRolledBack::class, $write);
        }
        $payload = $course->getAttributes();
        $payload['photo'] = $this->image();
        $caught = null;
        try {
            $this->put(route('admin.courses.update', $course), $payload)->assertRedirect();
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        if ($rootCallback) {
            $this->assertNull($caught);
            $path = $course->fresh()->photo;
            $this->assertSame($this->bytes, File::get(public_path($path)));
            DB::connection()->afterRollBack($write);
            DB::rollBack(0);
        } else {
            $this->assertTrue($caught === $primary, 'Course primary identity: '.($caught?->getMessage() ?? 'no exception'));
            if ($caller) {
                DB::commit();
            }
        }
        $this->assertSame(1, $ran);
        $this->assertSame($path, $course->fresh()->photo);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->balanced();
    }

    public function test_failed_attempt_initialization_does_not_push(): void
    {
        $connection = new class(new \PDO('sqlite::memory:'), '', '', ['name' => 'ge0r38_init']) extends SQLiteConnection
        {
            public function getEventDispatcher()
            {
                throw new LogicException('Independent initialization failure');
            }
        };
        $manager = app('db.transactions');
        $connection->setTransactionManager($manager);
        $connection->beginTransaction();
        $safety = app(UploadTransactionSafety::class);
        $caught = null;
        try {
            $safety->beginAttempt($connection);
        } catch (Throwable $e) {
            $caught = $e;
        }
        $this->assertSame('Independent initialization failure', $caught?->getMessage());
        $this->assertCount(0, (new ReflectionProperty($safety, 'attempts'))->getValue($safety));
        $connection->rollBack();
        $this->balanced();
    }

    public static function stressCases(): array
    {
        return ['success-fail-success' => ['SFS', true], 'fail-fail-success' => ['FFS', true], 'fail-root-rollback' => ['F', false]];
    }

    #[DataProvider('stressCases')]
    public function test_same_root_sequence(string $sequence, bool $commit): void
    {
        $models = [];
        foreach (str_split($sequence) as $step) {
            $models[] = $this->notice();
        }
        DB::beginTransaction();
        $failedPaths = [];
        foreach (str_split($sequence) as $i => $step) {
            if ($step === 'S') {
                $this->update($models[$i]);

                continue;
            }
            $primary = new LogicException('Sequence failure '.$i);
            $state = (object) ['armed' => true, 'path' => null];
            $known = $this->paths();
            app('events')->listen(TransactionBeginning::class, function () use ($state, $primary, $models, $i, $known): void {
                if (! $state->armed) {
                    return;
                } $state->armed = false;
                $state->path = $this->latest($known);
                DB::connection()->afterRollBack(function () use ($models, $i, $state): void {
                    $this->write($models[$i], $state->path);
                });
                throw $primary;
            });
            $this->failed($models[$i], $primary);
            $failedPaths[$i] = $state->path;
            $this->assertCount(0, (new ReflectionProperty(app(UploadTransactionSafety::class), 'attempts'))->getValue(app(UploadTransactionSafety::class)));
        }
        $commit ? DB::commit() : DB::rollBack();
        $this->balanced();
        foreach (str_split($sequence) as $i => $step) {
            if (! $commit) {
                $this->assertNull($models[$i]->fresh()->image);

                continue;
            }
            if ($step === 'F') {
                $this->reference($models[$i], $failedPaths[$i]);
            } else {
                $this->assertSame('Route replacement', $models[$i]->fresh()->title);
                $this->assertSame($this->bytes, File::get(public_path($models[$i]->fresh()->image)));
            }
        }
        $new = $this->notice();
        DB::beginTransaction();
        $armed = true;
        $path = null;
        $primary = new LogicException('Fresh root clean failure');
        $known = $this->paths();
        app('events')->listen(TransactionBeginning::class, function () use (&$armed, &$path, $primary, $known): void {
            if (! $armed) {
                return;
            } $armed = false;
            $path = $this->latest($known);
            throw $primary;
        });
        $this->failed($new, $primary);
        DB::commit();
        $this->assertFileDoesNotExist(public_path($path));
        $this->balanced();
    }

    public static function connectionCases(): array
    {
        return ['A-reentrant-B-clean' => [false], 'both-reentrant' => [true]];
    }

    #[DataProvider('connectionCases')]
    public function test_two_real_connections(bool $both): void
    {
        $first = DB::getDefaultConnection();
        config(['database.connections.ge0r38_b' => config('database.connections.'.$first)]);
        $second = DB::connection('ge0r38_b');
        $second->setTransactionManager(app('db.transactions'));
        $second->getPdo()->exec('CREATE TABLE review_probe (id INTEGER PRIMARY KEY, value TEXT)');
        $second->getPdo()->exec("INSERT INTO review_probe VALUES (1,'origin')");
        $a = DB::connection();
        $a->getPdo()->exec('CREATE TABLE review_probe (id INTEGER PRIMARY KEY, value TEXT)');
        $a->getPdo()->exec("INSERT INTO review_probe VALUES (1,'origin')");
        foreach ([$a, $second] as $connection) {
            $connection->beginTransaction();
        }
        $safety = app(UploadTransactionSafety::class);
        $depths = [];
        $once = [];
        $paths = [];
        $stacks = [];
        app('events')->listen(TransactionBeginning::class, function ($event) use ($second, $first, $both, $safety, &$depths, &$once, &$paths, &$stacks): void {
            $name = $event->connection->getName();
            if (! isset($depths[$name])) {
                return;
            } $depth = $depths[$name];
            $key = $name.':'.$depth;
            if (isset($once[$key])) {
                return;
            } $once[$key] = true;
            $map = (new ReflectionProperty($safety, 'attempts'))->getValue($safety);
            $this->assertCount($depth + 1, $map[$event->connection]);
            $stacks[$name] = max($stacks[$name] ?? 0, count($map[$event->connection]));
            if ($depth < 2) {
                $depths[$name]++;
                $h = new Ge0r38AssetHarness;
                $p = $h->upload($this->image());
                $paths[] = $p;
                $caught = null;
                try {
                    $h->persist(static fn () => null, [$p]);
                } catch (Throwable $e) {
                    $caught = $e;
                }
                $depths[$name]--;
                if ($depth === 1) {
                    $this->assertSame('Connection deepest failure', $caught?->getMessage());
                } else {
                    $this->assertNull($caught);
                }

                return;
            }
            DB::connection()->afterRollBack(function () use ($name, $second, $first, $both, $safety, &$depths, &$paths): void {
                DB::connection()->getPdo()->exec("UPDATE review_probe SET value='callback'");
                DB::connection()->getPdo()->exec('SAVEPOINT review_connection_native');
                if ($name === $first) {
                    DB::setDefaultConnection('ge0r38_b');
                    if ($both) {
                        $depths['ge0r38_b'] = 0;
                        $h = new Ge0r38AssetHarness;
                        $p = $h->upload($this->image());
                        $paths[] = $p;
                        $h->persist(static fn () => null, [$p]);
                    } else {
                        $h = new Ge0r38AssetHarness;
                        $p = $h->upload($this->image());
                        $caught = null;
                        try {
                            $h->persist(static function (): void {
                                throw new LogicException('B clean failure');
                            }, [$p]);
                        } catch (Throwable $e) {
                            $caught = $e;
                        } $this->assertSame('B clean failure', $caught?->getMessage());
                        $this->assertFileDoesNotExist(public_path($p));
                        $this->assertFalse($safety->mustRetain($safety->root($second)));
                    }
                    DB::setDefaultConnection($first);
                }
            });
            DB::commit();
            throw new LogicException('Connection deepest failure');
        });
        $depths[$first] = 0;
        $h = new Ge0r38AssetHarness;
        $p = $h->upload($this->image());
        $paths[] = $p;
        $h->persist(static fn () => null, [$p]);
        $this->assertSame(3, $stacks[$first]);
        if ($both) {
            $this->assertSame(3, $stacks['ge0r38_b']);
        }
        $this->assertCount(0, (new ReflectionProperty($safety, 'attempts'))->getValue($safety));
        foreach ([$a, $second] as $connection) {
            if ($connection === $a || $both) {
                $connection->getPdo()->exec("UPDATE review_probe SET value='later'");
                $connection->getPdo()->exec('ROLLBACK TO SAVEPOINT review_connection_native');
                $this->assertSame('callback', $connection->getPdo()->query('SELECT value FROM review_probe')->fetchColumn());
            } $connection->commit();
        }
        foreach ($paths as $path) {
            $this->assertSame($this->bytes, File::get(public_path($path)));
        } DB::setDefaultConnection($first);
        $this->balanced();
    }

    public static function identityCases(): array
    {
        return ['wrapper' => ['wrapper'], 'clone' => ['clone'], 'reordered' => ['reordered'], 'similar' => ['similar']];
    }

    #[DataProvider('identityCases')]
    public function test_real_internal_callback_identity(string $kind): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $primary = new LogicException('Identity primary');
        $path = null;
        $ran = 0;
        Notice::updating(function (Notice $model) use ($notice, $kind, $primary, &$path, &$ran): void {
            if ($model->id !== $notice->id) {
                return;
            } $path = $model->image;
            $record = app('db.transactions')->getPendingTransactions()->last();
            $original = $record->getCallbacksForRollback();
            $internal = $original[0];
            $this->assertTrue(app(UploadTransactionSafety::class)->isCompensationCallback($internal));
            if ($kind === 'clone') {
                $untrusted = clone $internal;
            } elseif ($kind === 'wrapper') {
                $untrusted = function () use ($internal): void {
                    $internal();
                };
            } else {
                $untrusted = function () use (&$ran): void {
                    $ran++;
                };
            }
            $this->assertFalse(app(UploadTransactionSafety::class)->isCompensationCallback($untrusted));
            DB::connection()->afterRollBack($untrusted);
            DB::connection()->afterRollBack(function () use ($notice, &$path): void {
                $this->write($notice, $path);
            });
            if ($kind === 'reordered') {
                $callbacks = $record->getCallbacksForRollback();
                (new ReflectionProperty($record, 'callbacksForRollback'))->setValue($record, [$callbacks[2], $callbacks[0], $callbacks[1]]);
            }
            throw $primary;
        });
        $this->failed($notice, $primary);
        DB::commit();
        $this->reference($notice, $path);
        $this->balanced();
    }

    public function test_rollback_event_native_boundary_reentrant(): void
    {
        $outer = $this->notice();
        $target = $this->notice();
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '']);
        DB::beginTransaction();
        $depth = 0;
        $seen = [];
        $known = [];
        $path = null;
        $events = 0;
        $primary = new LogicException('Event descendant failure');
        app('events')->listen(TransactionRolledBack::class, function () use ($target, &$path, &$events): void {
            $events++;
            $this->write($target, $path);
            DB::connection()->getPdo()->exec('SAVEPOINT review_event_native');
        });
        app('events')->listen(TransactionBeginning::class, function () use ($primary, &$depth, &$seen, &$known, &$path): void {
            if (isset($seen[$depth])) {
                return;
            } $seen[$depth] = true;
            $known[] = $this->latest($known);
            if ($depth === 0) {
                $depth = 1;
                $caught = null;
                try {
                    $this->post(route('admin.branding.update'), ['site_name' => 'Event B', 'about_image' => $this->image()]);
                } catch (Throwable $e) {
                    $caught = $e;
                } $this->assertTrue($caught === $primary);
                $depth = 0;

                return;
            }
            $path = end($known);
            throw $primary;
        });
        $this->update($outer);
        $this->assertSame(1, $events);
        DB::table('notices')->where('id', $target->id)->update(['badge' => 'event post marker']);
        $error = null;
        try {
            DB::connection()->getPdo()->exec('ROLLBACK TO SAVEPOINT review_event_native');
        } catch (Throwable $e) {
            $error = $e;
        }

        DB::commit();
        $this->assertNull($error, 'Ancestor must preserve rollback-event-created native savepoint');
        $this->reference($target, $path);
        $this->balanced();
    }
}

final class Ge0r38AssetHarness extends Controller
{
    use InteractsWithAssets;

    public function upload(UploadedFile $image): string
    {
        return $this->uploadAsset($image, 'site/img/review');
    }

    public function persist(\Closure $callback, array $paths): mixed
    {
        return $this->persistWithUploadedAssets($callback, $paths);
    }
}
