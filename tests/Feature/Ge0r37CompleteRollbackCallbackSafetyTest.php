<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\UploadTransactionAttempt;
use App\Support\UploadTransactionSafety;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use ReflectionProperty;
use SplFileInfo;
use Tests\TestCase;
use Throwable;

#[Group('ge0r37')]
final class Ge0r37CompleteRollbackCallbackSafetyTest extends TestCase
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
        $this->fixture = storage_path('framework/testing/ge0r37-').bin2hex(random_bytes(8));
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
        return Notice::factory()->create(['title' => 'Origin', 'subtitle' => 'Origin content', 'image' => null, 'display_version' => 40]);
    }

    private function image(): UploadedFile
    {
        $source = $this->fixture.'/source-'.bin2hex(random_bytes(8)).'.png';
        File::put($source, $this->bytes);

        return new UploadedFile($source, 'image.png', 'image/png', null, true);
    }

    private function routeUpdate(Notice $notice): void
    {
        $this->put(route('admin.notices.update', $notice), ['title' => 'Route title', 'subtitle' => 'Route content', 'status' => 'active', 'image' => $this->image()])->assertRedirect();
    }

    private function newPath(array $known = []): string
    {
        $paths = array_map(fn (SplFileInfo $file): string => str_replace('\\', '/', substr($file->getPathname(), strlen(public_path()) + 1)), File::allFiles(public_path('site/img')));
        $new = array_values(array_diff($paths, $known));
        $this->assertCount(1, $new);

        return $new[0];
    }

    private function failRoute(Notice $notice, Throwable $primary): void
    {
        $caught = null;
        try {
            $this->routeUpdate($notice);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertSame($primary, $caught, $caught === null ? 'No primary exception' : $caught::class.': '.$caught->getMessage());
    }

    private function idle(): void
    {
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
    }

    /** @return array<string, array{string, bool, string}> */
    public static function pendingReferences(): array
    {
        $cases = [];
        foreach (['begin', 'persist'] as $stage) {
            foreach ([true, false] as $caller) {
                foreach (['direct', 'pdo', 'sibling', 'throw', 'multiple', 'passive'] as $effect) {
                    $cases[$stage.'-'.($caller ? 'caller' : 'root').'-'.$effect] = [$stage, $caller, $effect];
                }
            }
        }

        return $cases;
    }

    #[DataProvider('pendingReferences')]
    public function test_rv12_pending_callbacks_preserve_committed_references(string $stage, bool $caller, string $effect): void
    {
        $notice = $this->notice();
        if ($caller) {
            DB::beginTransaction();
        }
        $primary = new LogicException('RV12 primary');
        $path = null;
        $armed = true;
        $counts = ['rollback' => 0, 'second' => 0, 'helper' => 0, 'new' => 0];
        $events = 0;
        $dispatcher = DB::connection()->getEventDispatcher();
        app('events')->listen(TransactionRolledBack::class, function () use (&$events): void {
            $events++;
        });
        $register = function () use ($notice, $effect, &$path, &$counts): void {
            DB::afterCommit(function () use (&$counts): void {
                $counts['helper']++;
            });
            DB::connection()->afterRollBack(function () use ($notice, $effect, &$path, &$counts): void {
                $counts['rollback']++;
                if ($effect === 'passive') {
                    return;
                }
                if ($effect === 'sibling') {
                    DB::beginTransaction();
                }
                if ($effect === 'pdo') {
                    DB::connection()->getPdo()->prepare('UPDATE notices SET title=?, subtitle=?, image=?, display_version=? WHERE id=?')
                        ->execute(['Callback reference', 'Callback content', $path, 80, $notice->id]);
                } else {
                    DB::table('notices')->where('id', $notice->id)->update([
                        'title' => 'Callback reference', 'subtitle' => 'Callback content', 'image' => $path, 'display_version' => 80,
                    ]);
                }
                DB::afterCommit(function () use (&$counts): void {
                    $counts['new']++;
                });
                if ($effect === 'sibling') {
                    DB::commit();
                }
                if ($effect === 'throw') {
                    throw new LogicException('Secondary rollback exception');
                }
            });
            if (in_array($effect, ['multiple', 'throw'])) {
                DB::connection()->afterRollBack(function () use ($notice, &$counts): void {
                    $counts['second']++;
                    DB::table('notices')->where('id', $notice->id)->update(['badge' => 'Second callback']);
                });
            }
        };
        if ($stage === 'begin') {
            app('events')->listen(TransactionBeginning::class, function () use ($notice, $primary, $register, &$armed, &$path): void {
                if (! $armed) {
                    return;
                }
                $armed = false;
                $path = $this->newPath();
                DB::table('notices')->where('id', $notice->id)->update(['title' => 'Revert helper', 'image' => $path, 'display_version' => 41]);
                $register();
                throw $primary;
            });
        } else {
            Notice::updating(function (Notice $updating) use ($notice, $primary, $register, &$path): void {
                if ($updating->id !== $notice->id) {
                    return;
                }
                $path = $updating->image;
                $register();
                throw $primary;
            });
        }
        $this->failRoute($notice, $primary);
        if ($caller) {
            DB::commit();
        }
        $final = $notice->fresh();
        $this->assertSame($effect === 'passive' ? 'Origin' : 'Callback reference', $final->title);
        $this->assertSame($effect === 'passive' ? 'Origin content' : 'Callback content', $final->subtitle);
        $this->assertSame($effect === 'passive' ? 40 : 80, $final->display_version);
        $this->assertSame($effect === 'passive' ? null : $path, $final->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertSame(['rollback' => 1, 'second' => $effect === 'multiple' ? 1 : 0, 'helper' => 0, 'new' => $effect === 'passive' ? 0 : 1], $counts);
        $this->assertSame($effect === 'throw' ? 0 : 1, $events);
        $this->assertSame($dispatcher, DB::connection()->getEventDispatcher());
        if ($effect === 'multiple') {
            $this->assertSame('Second callback', $final->badge);
        }
        $this->idle();
        $this->assertNoActiveAttempts();
    }

    /** @return array<string,array{string,bool}> */
    public static function ordinaryFailures(): array
    {
        return ['begin-caller' => ['begin', true], 'begin-root' => ['begin', false],
            'persist-caller' => ['persist', true], 'persist-root' => ['persist', false]];
    }

    #[DataProvider('ordinaryFailures')]
    public function test_no_application_rollback_callback_still_compensates(string $stage, bool $caller): void
    {
        $notice = $this->notice();
        if ($caller) {
            DB::beginTransaction();
        }
        $primary = new LogicException('Ordinary witnessed failure');
        $path = null;
        if ($stage === 'begin') {
            app('events')->listen(TransactionBeginning::class, function () use ($primary, &$path): void {
                $path = $this->newPath();
                throw $primary;
            });
        } else {
            Notice::updating(function (Notice $updating) use ($primary, &$path): void {
                $path = $updating->image;
                throw $primary;
            });
        }
        $this->failRoute($notice, $primary);
        if ($caller) {
            DB::commit();
        }
        $this->assertFileDoesNotExist(public_path($path));
        $this->assertSame('Origin', $notice->fresh()->title);
        $this->assertNull($notice->fresh()->image);
        $this->assertSame(40, $notice->fresh()->display_version);
        $this->idle();
        $this->assertNoActiveAttempts();
    }

    /** @return array<string,array{string}> */
    public static function replacementBoundaries(): array
    {
        return ['pending-sibling' => ['pending'], 'native-savepoint' => ['native'], 'root-replacement' => ['replacement']];
    }

    #[DataProvider('replacementBoundaries')]
    public function test_pending_callbacks_create_live_new_boundaries_after_record_retirement(string $mode): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $caller = app('db.transactions')->getPendingTransactions()->last();
        $primary = new LogicException('Pending topology');
        $armed = true;
        $path = null;
        $replacement = null;
        $count = 0;
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $mode, $primary, $caller, &$armed, &$path, &$replacement, &$count): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->newPath();
            DB::connection()->afterRollBack(function () use ($notice, $mode, $caller, &$path, &$replacement, &$count): void {
                $count++;
                DB::table('notices')->where('id', $notice->id)->update(['title' => 'Caller boundary', 'image' => $path, 'display_version' => 81]);
                if ($mode === 'replacement') {
                    DB::commit();
                }
                if ($mode === 'native') {
                    DB::connection()->getPdo()->exec('SAVEPOINT rv12_native');
                } else {
                    DB::beginTransaction();
                    $replacement = app('db.transactions')->getPendingTransactions()->last();
                    $this->assertSame($mode === 'replacement' ? null : $caller, $replacement->parent);
                }
                DB::table('notices')->where('id', $notice->id)->update(['subtitle' => 'New boundary SQL']);
            });
            throw $primary;
        });
        $this->failRoute($notice, $primary);
        $this->assertSame($mode === 'pending' ? 2 : 1, DB::transactionLevel());
        if ($mode === 'native') {
            DB::connection()->getPdo()->exec('ROLLBACK TO SAVEPOINT rv12_native');
            DB::connection()->getPdo()->exec('RELEASE SAVEPOINT rv12_native');
        } else {
            $this->assertSame($replacement, app('db.transactions')->getPendingTransactions()->last());
            DB::rollBack();
        }
        if ($mode !== 'replacement') {
            DB::commit();
        }
        $final = $notice->fresh();
        $this->assertSame('Caller boundary', $final->title);
        $this->assertSame('Origin content', $final->subtitle);
        $this->assertSame(81, $final->display_version);
        $this->assertSame($path, $final->image);
        $this->assertSame(1, $count);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->idle();
        $this->assertNoActiveAttempts();
    }

    /** @return array<string,array{string,int,bool,string}> */
    public static function reentrantBoundaries(): array
    {
        return [
            'native' => ['native', 1, true, 'success'],
            'native-two-descendants' => ['native', 2, true, 'success'],
            'native-root-rollback' => ['native', 1, false, 'success'],
            'balanced-laravel-child' => ['balanced', 1, true, 'success'],
            'committed-laravel-child' => ['committed', 1, true, 'success'],
            'pending-laravel-child' => ['pending', 1, true, 'success'],
            'native-ancestor-begin-failure' => ['native', 1, true, 'begin-failure'],
            'native-ancestor-persist-failure' => ['native', 1, true, 'persist-failure'],
            'child-no-callback' => ['none', 1, true, 'success'],
            'child-normal-success' => ['normal', 1, true, 'success'],
        ];
    }

    #[DataProvider('reentrantBoundaries')]
    public function test_rv13_active_ancestors_preserve_descendant_boundaries(string $mode, int $children, bool $commit, string $outcome): void
    {
        $outer = $this->notice();
        $inner = $this->notice();
        $later = $this->notice();
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '']);
        DB::beginTransaction();
        $outerPrimary = new LogicException('Ancestor primary');
        $known = [];
        $markers = [];
        $depth = 0;
        $armed = true;
        $count = 0;
        $innerPaths = [];
        $seenChildren = [];
        $attempts = [];
        app('events')->listen(TransactionBeginning::class, function () use ($inner, $mode, $children, $outcome, $outerPrimary, &$known, &$markers, &$depth, &$armed, &$count, &$innerPaths, &$seenChildren, &$attempts): void {
            if (! $armed) {
                $dispatcher = DB::connection()->getEventDispatcher();
                if ($dispatcher instanceof UploadTransactionAttempt) {
                    $markers[] = (new ReflectionProperty($dispatcher, 'marker'))->getValue($dispatcher);
                    $this->assertFalse((new ReflectionProperty($dispatcher, 'descendantCallbacksRan'))->getValue($dispatcher));
                }

                return;
            }
            if ($depth === 0) {
                $known[] = $this->newPath($known);
                $markers[] = (new ReflectionProperty(DB::connection()->getEventDispatcher(), 'marker'))->getValue(DB::connection()->getEventDispatcher());
                for ($index = 0; $index < $children; $index++) {
                    $depth = $index + 1;
                    $primary = new LogicException('Descendant '.$index);
                    $this->app->instance('rv37.child-primary', $primary);
                    $caught = null;
                    try {
                        $this->post(route('admin.branding.update'), ['site_name' => 'Nested branding', 'about_image' => $this->image()])->assertRedirect();
                    } catch (Throwable $exception) {
                        $caught = $exception;
                    }
                    $this->assertSame($mode === 'normal' ? null : $primary, $caught);
                }
                $depth = 0;
                $armed = false;
                if ($outcome === 'begin-failure') {
                    throw $outerPrimary;
                }

                return;
            }
            $child = $depth - 1;
            if (isset($seenChildren[$child])) {
                return;
            }
            $seenChildren[$child] = true;
            $path = $this->newPath($known);
            $known[] = $path;
            $innerPaths[] = $path;
            $dispatcher = DB::connection()->getEventDispatcher();
            $attempts[] = $dispatcher;
            $markers[] = (new ReflectionProperty($dispatcher, 'marker'))->getValue($dispatcher);
            if ($mode === 'normal') {
                return;
            }
            if ($mode !== 'none') {
                DB::connection()->afterRollBack(function () use ($inner, $mode, $child, $path, &$count): void {
                    $count++;
                    DB::table('notices')->where('id', $inner->id)->update(['title' => 'Caller boundary '.$child, 'image' => $path, 'display_version' => 90 + $child]);
                    if ($mode === 'native') {
                        DB::connection()->getPdo()->exec('SAVEPOINT rv13_native_'.$child);
                    } else {
                        DB::beginTransaction();
                    }
                    DB::table('notices')->where('id', $inner->id)->update(['subtitle' => 'Descendant boundary '.$child]);
                    if ($mode === 'balanced') {
                        DB::rollBack();
                    }
                    if ($mode === 'committed') {
                        DB::commit();
                    }
                });
                DB::commit();
            }
            throw app('rv37.child-primary');
        });
        if ($outcome === 'persist-failure') {
            Notice::updating(function (Notice $notice) use ($outer, $outerPrimary): void {
                if ($notice->id === $outer->id) {
                    throw $outerPrimary;
                }
            });
        }
        $ancestorError = null;
        try {
            $this->routeUpdate($outer);
        } catch (Throwable $exception) {
            $ancestorError = $exception;
        }
        if ($outcome !== 'success') {
            $this->assertSame($outerPrimary, $ancestorError);
        } elseif ($mode === 'pending') {
            $this->assertInstanceOf(\RuntimeException::class, $ancestorError);
        } else {
            $this->assertNull($ancestorError);
        }
        $this->assertNoActiveAttempts();
        $this->assertSame(in_array($mode, ['none', 'normal']) ? 0 : $children, $count);
        if ($mode === 'native') {
            for ($child = $children - 1; $child >= 0; $child--) {
                DB::table('notices')->where('id', $inner->id)->update(['subtitle' => 'Later SQL']);
                DB::connection()->getPdo()->exec('ROLLBACK TO SAVEPOINT rv13_native_'.$child);
                $this->assertSame($child === 0 ? 'Origin content' : 'Descendant boundary '.($child - 1), $inner->fresh()->subtitle);
                $this->assertSame('Caller boundary '.$child, $inner->fresh()->title);
                DB::connection()->getPdo()->exec('RELEASE SAVEPOINT rv13_native_'.$child);
            }
        } elseif ($mode === 'pending') {
            $this->assertSame(3, DB::transactionLevel());
            DB::rollBack(2);
            $this->assertSame('Origin content', $inner->fresh()->subtitle);
            $this->assertSame('Caller boundary 0', $inner->fresh()->title);
        }
        if ($outcome !== 'success' || $mode === 'pending') {
            DB::commit();
        }
        $this->assertSame(1, DB::transactionLevel());
        $this->routeUpdate($later);
        $this->assertNoActiveAttempts();
        $this->assertCount(count($markers), array_unique($markers));
        $commit ? DB::commit() : DB::rollBack();
        $final = $inner->fresh();
        if ($commit && ! in_array($mode, ['none', 'normal'])) {
            $this->assertSame('Caller boundary 0', $final->title);
            $this->assertSame($mode === 'committed' ? 'Descendant boundary 0' : 'Origin content', $final->subtitle);
            $this->assertSame(90, $final->display_version);
            $this->assertSame($innerPaths[0], $final->image);
            $this->assertSame($this->bytes, File::get(public_path($final->image)));
        } else {
            $this->assertSame('Origin', $final->title);
            $this->assertNull($final->image);
            $this->assertSame(40, $final->display_version);
        }
        $this->assertSame($commit ? 'Route title' : 'Origin', $later->fresh()->title);
        if ($commit) {
            $this->assertSame($this->bytes, File::get(public_path($later->fresh()->image)));
        }
        if ($mode === 'none') {
            $this->assertTrue($attempts[0]->mayCompensateAfterRollback());
            $this->assertSame($this->bytes, File::get(public_path($innerPaths[0])));
        }
        foreach ($markers as $marker) {
            $missing = false;
            try {
                DB::connection()->getPdo()->exec('ROLLBACK TO SAVEPOINT '.$marker);
            } catch (Throwable) {
                $missing = true;
            }
            $this->assertTrue($missing);
        }
        $this->idle();
    }

    /** @return array<string,array{string}> */
    public static function callers(): array
    {
        return ['course' => ['course'], 'testimonial' => ['testimonial'], 'branding' => ['branding']];
    }

    #[DataProvider('callers')]
    public function test_other_authenticated_callers_preserve_pending_callback_references(string $kind): void
    {
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id, 'photo' => 'site/img/old.png']);
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '']);
        DB::beginTransaction();
        $primary = new LogicException('Pending cross caller');
        $armed = true;
        $path = null;
        $count = 0;
        app('events')->listen(TransactionBeginning::class, function () use ($kind, $course, $testimonial, $primary, &$armed, &$path, &$count): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->newPath();
            DB::connection()->afterRollBack(function () use ($kind, $course, $testimonial, &$path, &$count): void {
                $count++;
                if ($kind === 'course') {
                    DB::table('courses')->where('id', $course->id)->update(['photo' => $path]);
                } elseif ($kind === 'testimonial') {
                    DB::table('testimonials')->where('id', $testimonial->id)->update(['photo' => $path]);
                } else {
                    DB::table('site_settings')->where('key', 'about_image')->update(['value' => $path]);
                }
            });
            throw $primary;
        });
        $caught = null;
        try {
            if ($kind === 'course') {
                $payload = $course->getAttributes();
                $payload['name'] = 'Caller course';
                $payload['photo'] = $this->image();
                $this->put(route('admin.courses.update', $course), $payload);
            } elseif ($kind === 'testimonial') {
                $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Caller review', 'content' => 'Review content', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()]);
            } else {
                $this->post(route('admin.branding.update'), ['site_name' => 'Caller branding', 'about_image' => $this->image()]);
            }
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertSame($primary, $caught);
        DB::commit();
        $reference = $kind === 'course' ? $course->fresh()->photo : ($kind === 'testimonial' ? $testimonial->fresh()->photo : SiteSetting::where('key', 'about_image')->value('value'));
        $this->assertSame($path, $reference);
        $this->assertSame(1, $count);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->idle();
        $this->assertNoActiveAttempts();
    }

    /** @return array<string,array{bool}> */
    public static function rollbackScopes(): array
    {
        return ['nested' => [false], 'root' => [true]];
    }

    #[DataProvider('rollbackScopes')]
    public function test_pending_callback_order_matches_framework_and_precedes_rollback_event(bool $root): void
    {
        $notice = $this->notice();
        if (! $root) {
            DB::beginTransaction();
        }
        $primary = new LogicException('Ordered pending rollback');
        $order = [];
        $armed = true;
        app('events')->listen(TransactionRolledBack::class, function () use (&$order): void {
            $order[] = 'event';
        });
        app('events')->listen(TransactionBeginning::class, function () use ($primary, &$armed, &$order): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            DB::connection()->afterRollBack(function () use (&$order): void {
                $order[] = 'helper';
            });
            foreach (['B', 'C'] as $child) {
                DB::beginTransaction();
                DB::connection()->afterRollBack(function () use ($child, &$order): void {
                    $order[] = $child;
                });
                DB::beginTransaction();
                DB::connection()->afterRollBack(function () use ($child, &$order): void {
                    $order[] = $child.'g';
                });
                DB::commit();
                DB::commit();
            }
            throw $primary;
        });
        $this->failRoute($notice, $primary);
        $this->assertSame(['Bg', 'Cg', 'B', 'C', 'helper', 'event'], $order);
        if (! $root) {
            DB::commit();
        }
        $this->idle();
    }

    public function test_callback_uncertainty_does_not_contaminate_other_connection_attempt(): void
    {
        config(['database.connections.r37_other' => config('database.connections.sqlite')]);
        $other = DB::connection('r37_other');
        $other->setTransactionManager(app('db.transactions'));
        $other->beginTransaction();
        $other->statement('CREATE TABLE isolation (value TEXT)');
        $other->table('isolation')->insert(['value' => 'Caller B']);
        $safety = app(UploadTransactionSafety::class);
        $attempt = $safety->beginAttempt($other);
        $attempt->begin();
        $attempt->restoreDispatcher();
        $attempt->completedBeginning();
        $other->table('isolation')->insert(['value' => 'Helper B']);
        $notice = $this->notice();
        DB::beginTransaction();
        $primary = new LogicException('Connection A callback');
        $armed = true;
        app('events')->listen(TransactionBeginning::class, function (TransactionBeginning $event) use ($primary, &$armed): void {
            if (! $armed || $event->connection !== DB::connection()) {
                return;
            }
            $armed = false;
            DB::connection()->afterRollBack(static function (): void {});
            throw $primary;
        });
        $this->failRoute($notice, $primary);
        DB::commit();
        $this->assertTrue($attempt->rollbackOriginal());
        $this->assertTrue($attempt->mayRollbackConnection());
        $this->assertTrue($attempt->mayCompensateAfterRollback());
        $attempt->rollbackPending();
        $attempt->release();
        $this->assertSame(['Caller B'], $other->table('isolation')->pluck('value')->all());
        $other->commit();
        $this->assertSame(0, $other->transactionLevel());
        $this->assertFalse($other->getPdo()->inTransaction());
        $this->idle();
        $this->assertNoActiveAttempts();
    }

    public function test_persistence_reentrancy_cannot_commit_a_callback_owned_pending_child(): void
    {
        $outer = $this->notice();
        $inner = $this->notice();
        DB::beginTransaction();
        $primary = new LogicException('Reentrant persistence child');
        $path = null;
        $child = null;
        $armed = false;
        $callbacks = 0;
        app('events')->listen(TransactionBeginning::class, function () use ($inner, $primary, &$armed, &$path, &$child, &$callbacks): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $files = File::allFiles(public_path('site/img'));
            $this->assertCount(2, $files);
            foreach ($files as $file) {
                if (! str_contains($file->getPathname(), 'notices')) {
                    $path = str_replace('\\', '/', substr($file->getPathname(), strlen(public_path()) + 1));
                }
            }
            DB::connection()->afterRollBack(function () use ($inner, &$path, &$child, &$callbacks): void {
                $callbacks++;
                DB::table('notices')->where('id', $inner->id)->update(['title' => 'Persistence caller boundary', 'image' => $path, 'display_version' => 83]);
                DB::beginTransaction();
                $child = app('db.transactions')->getPendingTransactions()->last();
                DB::table('notices')->where('id', $inner->id)->update(['subtitle' => 'Callback child SQL']);
            });
            DB::commit();
            throw $primary;
        });
        Notice::updated(function (Notice $notice) use ($outer, $primary, &$armed): void {
            if ($notice->id !== $outer->id) {
                return;
            }
            $armed = true;
            $caught = null;
            try {
                $this->post(route('admin.branding.update'), ['site_name' => 'Reentrant persistence', 'about_image' => $this->image()]);
            } catch (Throwable $exception) {
                $caught = $exception;
            }
            $this->assertSame($primary, $caught);
        });
        $caught = null;
        try {
            $this->routeUpdate($outer);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertInstanceOf(\RuntimeException::class, $caught);
        $this->assertSame('Reentrant upload transaction commit ownership is uncertain.', $caught->getMessage());
        $this->assertSame(3, DB::transactionLevel());
        $this->assertSame($child, app('db.transactions')->getPendingTransactions()->last());
        DB::rollBack(2);
        $this->assertSame('Persistence caller boundary', $inner->fresh()->title);
        $this->assertSame('Origin content', $inner->fresh()->subtitle);
        DB::commit();
        DB::commit();
        $this->assertSame(1, $callbacks);
        $this->assertSame(83, $inner->fresh()->display_version);
        $this->assertSame($this->bytes, File::get(public_path($inner->fresh()->image)));
        $this->assertSame('Route title', $outer->fresh()->title);
        $this->assertSame(41, $outer->fresh()->display_version);
        $this->assertSame($this->bytes, File::get(public_path($outer->fresh()->image)));
        $this->idle();
        $this->assertNoActiveAttempts();
    }

    private function assertNoActiveAttempts(): void
    {
        $safety = app(UploadTransactionSafety::class);
        $active = (new ReflectionProperty($safety, 'attempts'))->getValue($safety);
        $this->assertCount(0, $active);
    }

    #[DataProvider('rollbackScopes')]
    public function test_uncertain_root_retirement_does_not_prevent_new_root_compensation(bool $rollback): void
    {
        $first = $this->notice();
        $second = $this->notice();
        DB::beginTransaction();
        $phase = 0;
        $paths = [];
        $firstPrimary = new LogicException('First root passive callback');
        $secondPrimary = new LogicException('New root ordinary failure');
        app('events')->listen(TransactionBeginning::class, function () use ($firstPrimary, $secondPrimary, &$phase, &$paths): void {
            $paths[] = $this->newPath($paths);
            if ($phase === 0) {
                DB::connection()->afterRollBack(static function (): void {});
                throw $firstPrimary;
            }
            throw $secondPrimary;
        });
        $this->failRoute($first, $firstPrimary);
        $rollback ? DB::rollBack() : DB::commit();
        $this->idle();
        $phase = 1;
        $this->failRoute($second, $secondPrimary);
        $this->assertSame($this->bytes, File::get(public_path($paths[0])));
        $this->assertFileDoesNotExist(public_path($paths[1]));
        $this->assertNull($first->fresh()->image);
        $this->assertNull($second->fresh()->image);
        $this->idle();
        $this->assertNoActiveAttempts();
    }

    public function test_root_pending_callback_can_leave_a_new_root_with_correct_parent(): void
    {
        $notice = $this->notice();
        $primary = new LogicException('Root callback replacement');
        $path = null;
        $replacement = null;
        $count = 0;
        Notice::updating(function (Notice $updating) use ($primary, &$path, &$replacement, &$count): void {
            $path = $updating->image;
            DB::connection()->afterRollBack(function () use ($updating, &$replacement, &$count): void {
                $count++;
                DB::table('notices')->where('id', $updating->id)->update(['title' => 'Durable root reference', 'image' => $updating->image, 'display_version' => 82]);
                DB::beginTransaction();
                $replacement = app('db.transactions')->getPendingTransactions()->last();
                DB::table('notices')->where('id', $updating->id)->update(['subtitle' => 'Replacement SQL']);
            });
            throw $primary;
        });
        $this->failRoute($notice, $primary);
        $this->assertSame(1, DB::transactionLevel());
        $this->assertNull($replacement->parent);
        $this->assertSame($replacement, app('db.transactions')->getPendingTransactions()->last());
        DB::rollBack();
        $final = $notice->fresh();
        $this->assertSame('Durable root reference', $final->title);
        $this->assertSame('Origin content', $final->subtitle);
        $this->assertSame(82, $final->display_version);
        $this->assertSame($path, $final->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertSame(1, $count);
        $this->idle();
        $this->assertNoActiveAttempts();
    }

    public function test_failed_native_rollback_restores_callbacks_on_still_pending_record(): void
    {
        $connection = new class(new \PDO('sqlite::memory:'), ':memory:', '', ['name' => 'r37_failure']) extends SQLiteConnection
        {
            public bool $failRollback = true;

            protected function performRollBack(mixed $toLevel): void
            {
                if ($this->failRollback) {
                    throw new LogicException('Native rollback unavailable');
                }
                parent::performRollBack($toLevel);
            }
        };
        $connection->setTransactionManager(app('db.transactions'));
        $connection->setEventDispatcher(app('events'));
        $connection->beginTransaction();
        $attempt = app(UploadTransactionSafety::class)->beginAttempt($connection);
        $attempt->begin();
        $attempt->restoreDispatcher();
        $attempt->completedBeginning();
        $record = app('db.transactions')->getPendingTransactions()->last();
        $count = 0;
        $callback = function () use (&$count): void {
            $count++;
        };
        $connection->afterRollBack($callback);
        $caught = null;
        try {
            $attempt->rollbackPending();
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertSame('Native rollback unavailable', $caught?->getMessage());
        $this->assertSame(0, $count);
        $this->assertSame(2, $connection->transactionLevel());
        $this->assertSame([$callback], $record->getCallbacksForRollback());
        $connection->failRollback = false;
        $attempt->rollbackPending();
        $this->assertSame(1, $count);
        $this->assertSame([], $record->getCallbacksForRollback());
        $attempt->release();
        $connection->commit();
        $this->assertSame(0, $connection->transactionLevel());
        $this->assertFalse($connection->getPdo()->inTransaction());
        $this->idle();
        $this->assertNoActiveAttempts();
    }
}
