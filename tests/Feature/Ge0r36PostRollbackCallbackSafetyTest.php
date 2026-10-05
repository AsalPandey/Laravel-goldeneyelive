<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\DatabaseTransactionRecord;
use Illuminate\Database\DatabaseTransactionsManager;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;
use Throwable;

#[Group('ge0r36')]
class Ge0r36PostRollbackCallbackSafetyTest extends TestCase
{
    use RefreshDatabase;

    private string $fixtureRoot;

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
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->fixtureRoot = storage_path('framework/testing/ge0r36-').bin2hex(random_bytes(8));
        File::makeDirectory($this->fixtureRoot.'/site/img', 0755, true);
        $this->app->usePublicPath($this->fixtureRoot);
        $this->bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    }

    protected function tearDown(): void
    {
        foreach (DB::getConnections() as $connection) {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack(0);
            }
        }
        File::deleteDirectory($this->fixtureRoot);
        RefreshDatabaseState::$migrated = false;
        parent::tearDown();
    }

    private function image(): UploadedFile
    {
        $source = $this->fixtureRoot.'/source-'.bin2hex(random_bytes(8)).'.png';
        File::put($source, $this->bytes);

        return new UploadedFile($source, 'callback.png', 'image/png', null, true);
    }

    private function notice(): Notice
    {
        return Notice::factory()->create(['title' => 'Before', 'subtitle' => 'Before content', 'image' => null, 'display_version' => 5]);
    }

    private function upload(Notice $notice): void
    {
        $this->put(route('admin.notices.update', $notice), ['title' => 'Route final', 'subtitle' => 'Route content', 'status' => 'active', 'image' => $this->image()])->assertRedirect(route('admin.notices.index'));
    }

    private function uploadedPath(): string
    {
        $files = File::allFiles(public_path('site/img'));
        $this->assertCount(1, $files);

        return str_replace('\\', '/', substr($files[0]->getPathname(), strlen(public_path()) + 1));
    }

    private function record(): DatabaseTransactionRecord
    {
        return app('db.transactions')->getPendingTransactions()->last(fn (DatabaseTransactionRecord $record): bool => $record->connection === DB::connection()->getName());
    }

    private function assertIdle(): void
    {
        $this->assertSame(0, DB::transactionLevel());
        $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        $this->assertCount(0, app('db.transactions')->getPendingTransactions());
        $this->assertCount(0, app('db.transactions')->getCommittedTransactions());
    }

    private function assertFailure(Notice $notice, Throwable $primary): void
    {
        $caught = null;
        try {
            $this->upload($notice);
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertTrue($caught === $primary, $caught === null ? 'Expected primary exception.' : $caught::class.': '.$caught->getMessage());
    }

    /** @return array<string,array{string}> */
    public static function referenceEffects(): array
    {
        return ['direct' => ['direct'], 'native-direct' => ['native'], 'committed-sibling' => ['sibling'],
            'removed-reference' => ['removed'], 'rolled-back-reference' => ['rolled-back'], 'multiple-callbacks' => ['multiple'],
            'throws-after-reference' => ['throws'], 'sibling-throws-after-reference' => ['sibling-throws']];
    }

    #[DataProvider('referenceEffects')]
    public function test_rv10_post_callback_references_never_lose_uploaded_bytes(string $mode): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $caller = $this->record();
        $counts = ['caller' => 0, 'helper' => 0, 'new' => 0, 'rollback' => 0, 'second' => 0];
        DB::afterCommit(function () use (&$counts): void {
            $counts['caller']++;
        });
        $primary = new LogicException('RV10 primary');
        $secondary = new LogicException('Rollback callback after reference');
        $armed = true;
        $path = null;
        $helper = null;
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $mode, $primary, $secondary, &$armed, &$path, &$helper, &$counts): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
            $helper = $this->record();
            Log::spy();
            DB::table('notices')->where('id', $notice->id)->update(['title' => 'Reverted helper', 'image' => $path, 'display_version' => 6]);
            DB::afterCommit(function () use (&$counts): void {
                $counts['helper']++;
            });
            DB::connection()->afterRollBack(function () use ($notice, $mode, $secondary, &$path, &$counts): void {
                $counts['rollback']++;
                $sibling = in_array($mode, ['sibling', 'sibling-throws', 'rolled-back']);
                if ($sibling) {
                    DB::beginTransaction();
                }
                if ($mode === 'native') {
                    DB::connection()->getPdo()->prepare('UPDATE notices SET title = ?, subtitle = ?, image = ?, display_version = ? WHERE id = ?')
                        ->execute(['New reference', 'Callback content', $path, 7, $notice->id]);
                } else {
                    DB::table('notices')->where('id', $notice->id)->update(['title' => 'New reference', 'subtitle' => 'Callback content', 'image' => $path, 'display_version' => 7]);
                }
                DB::afterCommit(function () use (&$counts): void {
                    $counts['new']++;
                });
                if ($mode === 'removed') {
                    DB::table('notices')->where('id', $notice->id)->update(['image' => null]);
                }
                if ($sibling) {
                    $mode === 'rolled-back' ? DB::rollBack() : DB::commit();
                }
                if (in_array($mode, ['throws', 'sibling-throws'])) {
                    throw $secondary;
                }
            });
            if ($mode === 'multiple') {
                DB::connection()->afterRollBack(function () use ($notice, &$counts): void {
                    $counts['second']++;
                    DB::table('notices')->where('id', $notice->id)->update(['badge' => 'Unrelated callback']);
                });
            }
            DB::commit();
            throw $primary;
        });
        $this->assertFailure($notice, $primary);
        $this->assertSame(1, DB::transactionLevel());
        $this->assertSame($caller, $this->record());
        $this->assertFalse(app('db.transactions')->getCommittedTransactions()->contains(fn ($record): bool => $record === $helper));
        DB::commit();
        $actual = $notice->fresh();
        $this->assertSame($mode === 'rolled-back' ? 'Before' : 'New reference', $actual->title);
        $this->assertSame($mode === 'rolled-back' ? 'Before content' : 'Callback content', $actual->subtitle);
        $this->assertSame($mode === 'rolled-back' ? 5 : 7, $actual->display_version);
        $this->assertSame(in_array($mode, ['removed', 'rolled-back']) ? null : $path, $actual->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertSame(['caller' => 1, 'helper' => 0, 'new' => $mode === 'rolled-back' ? 0 : 1, 'rollback' => 1, 'second' => $mode === 'multiple' ? 1 : 0], $counts);
        Log::shouldHaveReceived('warning')->withArgs(fn (string $message, array $context): bool => $message === 'Rollback callbacks may have created new work; uploads retained for reconciliation.'
            && $context['rollback_callback_state_changed'] === in_array($mode, ['sibling', 'sibling-throws'])
            && $context['rollback_callback_exception'] === (in_array($mode, ['throws', 'sibling-throws']) ? LogicException::class : null));
        $this->assertIdle();
    }

    /** @return array<string,array{string,int}> */
    public static function siblingEffects(): array
    {
        return ['pending' => ['pending', 1], 'deep-pending' => ['pending', 3], 'committed' => ['committed', 1],
            'rolled-back' => ['rolled-back', 1], 'native-savepoint' => ['native', 1]];
    }

    #[DataProvider('siblingEffects')]
    public function test_rv11_callback_created_savepoints_preserve_caller_rollback_scope(string $mode, int $depth): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $caller = $this->record();
        $counts = ['caller' => 0, 'helper' => 0, 'rollback' => 0, 'sibling' => 0];
        DB::afterCommit(function () use (&$counts): void {
            $counts['caller']++;
        });
        $primary = new LogicException('RV11 primary');
        $armed = true;
        $path = null;
        $siblings = [];
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $mode, $depth, $primary, &$armed, &$path, &$counts, &$siblings): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
            DB::table('notices')->where('id', $notice->id)->update(['title' => 'Failed helper', 'image' => $path, 'display_version' => 6]);
            DB::afterCommit(function () use (&$counts): void {
                $counts['helper']++;
            });
            DB::connection()->afterRollBack(function () use ($notice, $mode, $depth, &$counts, &$siblings): void {
                $counts['rollback']++;
                DB::table('notices')->where('id', $notice->id)->update(['title' => 'Caller title', 'display_version' => 7]);
                for ($index = 1; $index <= $depth; $index++) {
                    if ($mode === 'native') {
                        DB::connection()->getPdo()->exec('SAVEPOINT callback_native');
                    } else {
                        DB::beginTransaction();
                        $siblings[] = $this->record();
                    }
                    DB::table('notices')->where('id', $notice->id)->update(['subtitle' => 'Sibling '.$index]);
                    if ($mode !== 'native') {
                        DB::afterCommit(function () use (&$counts): void {
                            $counts['sibling']++;
                        });
                    }
                }
                if ($mode === 'committed') {
                    DB::commit();
                } elseif ($mode === 'rolled-back') {
                    DB::rollBack();
                }
            });
            DB::commit();
            throw $primary;
        });
        $this->assertFailure($notice, $primary);
        $this->assertSame($mode === 'pending' ? 1 + $depth : 1, DB::transactionLevel());
        $this->assertSame($mode === 'pending' ? $siblings[array_key_last($siblings)] : $caller, $this->record());
        $this->assertSame('Caller title', $notice->fresh()->title);
        foreach ($siblings as $index => $sibling) {
            $this->assertSame($index === 0 ? $caller : $siblings[$index - 1], $sibling->parent);
        }
        if ($mode === 'pending') {
            for ($index = $depth; $index >= 1; $index--) {
                DB::rollBack();
                $this->assertSame($index === 1 ? 'Before content' : 'Sibling '.($index - 1), $notice->fresh()->subtitle);
                $this->assertSame('Caller title', $notice->fresh()->title);
            }
        } elseif ($mode === 'native') {
            DB::connection()->getPdo()->exec('ROLLBACK TO SAVEPOINT callback_native');
            DB::connection()->getPdo()->exec('RELEASE SAVEPOINT callback_native');
        }
        DB::commit();
        $actual = $notice->fresh();
        $this->assertSame('Caller title', $actual->title);
        $this->assertSame($mode === 'committed' ? 'Sibling 1' : 'Before content', $actual->subtitle);
        $this->assertSame(7, $actual->display_version);
        $this->assertNull($actual->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertSame(['caller' => 1, 'helper' => 0, 'rollback' => 1, 'sibling' => $mode === 'committed' ? 1 : 0], $counts);
        $this->assertIdle();
    }

    public function test_no_rollback_callbacks_still_authorize_compensation(): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $primary = new LogicException('No rollback callbacks');
        $armed = true;
        $path = null;
        $count = 0;
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $primary, &$armed, &$path, &$count): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
            DB::table('notices')->where('id', $notice->id)->update(['title' => 'Reverted helper', 'image' => $path]);
            DB::afterCommit(function () use (&$count): void {
                $count++;
            });
            DB::commit();
            throw $primary;
        });
        $this->assertFailure($notice, $primary);
        DB::commit();
        $this->assertSame('Before', $notice->fresh()->title);
        $this->assertNull($notice->fresh()->image);
        $this->assertSame(0, $count);
        $this->assertFileDoesNotExist(public_path($path));
        $this->assertIdle();
    }

    public function test_registered_compensation_callback_cannot_delete_before_later_reference_callback(): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $primary = new LogicException('Persistence logical commit before failure');
        $path = null;
        $count = 0;
        Notice::updating(function (Notice $updating) use ($primary, &$path, &$count): void {
            if ($updating->title !== 'Route final') {
                return;
            }
            $path = $updating->image;
            DB::connection()->afterRollBack(function () use ($updating, &$path, &$count): void {
                DB::table('notices')->where('id', $updating->id)->update(['title' => 'Later reference', 'image' => $path, 'display_version' => 8]);
                DB::afterCommit(function () use (&$count): void {
                    $count++;
                });
            });
            DB::commit();
            throw $primary;
        });
        $this->assertFailure($notice, $primary);
        DB::commit();
        $this->assertSame('Later reference', $notice->fresh()->title);
        $this->assertSame(8, $notice->fresh()->display_version);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertSame(1, $count);
        $this->assertIdle();
    }

    public function test_two_helpers_preserve_first_success_and_new_callback_work(): void
    {
        $first = $this->notice();
        $second = $this->notice();
        DB::beginTransaction();
        $primary = new LogicException('Second helper only');
        $counts = ['first' => 0, 'second' => 0, 'new' => 0];
        $beginnings = 0;
        $paths = [];
        app('events')->listen(TransactionBeginning::class, function () use ($second, $primary, &$beginnings, &$counts, &$paths): void {
            $beginnings++;
            $files = File::allFiles(public_path('site/img'));
            $found = array_map(fn ($file): string => str_replace('\\', '/', substr($file->getPathname(), strlen(public_path()) + 1)), $files);
            $paths = array_merge($paths, array_values(array_diff($found, $paths)));
            if ($beginnings === 1) {
                DB::afterCommit(function () use (&$counts): void {
                    $counts['first']++;
                });
            } elseif ($beginnings === 2) {
                DB::afterCommit(function () use (&$counts): void {
                    $counts['second']++;
                });
                DB::connection()->afterRollBack(function () use ($second, &$counts, &$paths): void {
                    DB::table('notices')->where('id', $second->id)->update(['title' => 'Callback second', 'image' => $paths[1], 'display_version' => 9]);
                    DB::afterCommit(function () use (&$counts): void {
                        $counts['new']++;
                    });
                });
                DB::commit();
                throw $primary;
            }
        });
        $this->upload($first);
        $firstPath = $first->fresh()->image;
        $this->assertFailure($second, $primary);
        DB::commit();
        $this->assertSame('Route final', $first->fresh()->title);
        $this->assertSame($firstPath, $first->fresh()->image);
        $this->assertSame('Callback second', $second->fresh()->title);
        $this->assertSame(9, $second->fresh()->display_version);
        $this->assertNotSame($firstPath, $second->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($firstPath)));
        $this->assertSame($this->bytes, File::get(public_path($second->fresh()->image)));
        $this->assertSame(['first' => 1, 'second' => 0, 'new' => 1], $counts);
        $this->assertIdle();
    }

    public function test_other_connection_work_survives_callback_boundary(): void
    {
        config(['database.connections.r36_other' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
        $other = DB::connection('r36_other');
        $other->setTransactionManager(app('db.transactions'));
        $other->statement('CREATE TABLE evidence (value TEXT)');
        $other->beginTransaction();
        $other->beginTransaction();
        $other->table('evidence')->insert(['value' => 'Other work']);
        $counts = ['other' => 0, 'new' => 0];
        $other->afterCommit(function () use (&$counts): void {
            $counts['other']++;
        });
        $other->commit();
        $notice = $this->notice();
        DB::beginTransaction();
        $primary = new LogicException('Default helper only');
        $armed = true;
        $path = null;
        app('events')->listen(TransactionBeginning::class, function (TransactionBeginning $event) use ($notice, $primary, &$armed, &$path, &$counts): void {
            if (! $armed || $event->connection !== DB::connection()) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
            DB::connection()->afterRollBack(function () use ($notice, &$path, &$counts): void {
                DB::table('notices')->where('id', $notice->id)->update(['title' => 'Default callback', 'image' => $path]);
                DB::afterCommit(function () use (&$counts): void {
                    $counts['new']++;
                });
            });
            DB::commit();
            throw $primary;
        });
        $this->assertFailure($notice, $primary);
        $other->commit();
        DB::commit();
        $this->assertSame('Other work', $other->table('evidence')->value('value'));
        $this->assertSame(['other' => 1, 'new' => 1], $counts);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertSame(0, $other->transactionLevel());
        $this->assertFalse($other->getPdo()->inTransaction());
        $this->assertIdle();
    }

    public function test_callback_root_commit_and_replacement_preserve_reference_and_new_root(): void
    {
        $notice = $this->notice();
        DB::beginTransaction();
        $caller = $this->record();
        $counts = ['caller' => 0, 'new' => 0];
        DB::afterCommit(function () use (&$counts): void {
            $counts['caller']++;
        });
        $primary = new LogicException('Rollback callback replaces native root');
        $armed = true;
        $path = null;
        $replacement = null;
        app('events')->listen(TransactionBeginning::class, function () use ($notice, $primary, &$armed, &$path, &$replacement, &$counts): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
            DB::connection()->afterRollBack(function () use ($notice, &$path, &$replacement, &$counts): void {
                DB::table('notices')->where('id', $notice->id)->update(['title' => 'Committed callback reference', 'image' => $path, 'display_version' => 10]);
                DB::commit();
                DB::beginTransaction();
                $replacement = $this->record();
                DB::table('notices')->where('id', $notice->id)->update(['subtitle' => 'Replacement caller root']);
                DB::afterCommit(function () use (&$counts): void {
                    $counts['new']++;
                });
            });
            DB::commit();
            throw $primary;
        });
        $this->assertFailure($notice, $primary);
        $this->assertSame(1, DB::transactionLevel());
        $this->assertNotSame($caller, $replacement);
        $this->assertSame($replacement, $this->record());
        DB::commit();
        $this->assertSame('Committed callback reference', $notice->fresh()->title);
        $this->assertSame('Replacement caller root', $notice->fresh()->subtitle);
        $this->assertSame(10, $notice->fresh()->display_version);
        $this->assertSame($path, $notice->fresh()->image);
        $this->assertSame($this->bytes, File::get(public_path($path)));
        $this->assertSame(['caller' => 1, 'new' => 1], $counts);
        $this->assertIdle();
    }

    /** @return array<string,array{string}> */
    public static function callers(): array
    {
        return ['course' => ['course'], 'testimonial' => ['testimonial'], 'branding' => ['branding']];
    }

    #[DataProvider('callers')]
    public function test_other_authenticated_callers_still_compensate_ordinary_rollback(string $kind): void
    {
        $course = Course::factory()->create(['category_id' => CourseCategory::factory()->create()->id, 'photo' => 'site/img/old-course.png']);
        $testimonial = Testimonial::factory()->create(['photo' => null]);
        SiteSetting::updateOrCreate(['key' => 'about_image'], ['value' => '']);
        DB::beginTransaction();
        $caller = $this->record();
        $count = 0;
        DB::afterCommit(function () use (&$count): void {
            $count++;
        });
        $primary = new LogicException('Ordinary caller rollback');
        $armed = true;
        $path = null;
        app('events')->listen(TransactionBeginning::class, function () use ($primary, &$armed, &$path): void {
            if (! $armed) {
                return;
            }
            $armed = false;
            $path = $this->uploadedPath();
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
                $this->put(route('admin.testimonials.update', $testimonial), ['student_name' => 'Caller testimonial', 'content' => 'Changed', 'rating' => 5, 'status' => 'active', 'photo' => $this->image()]);
            } else {
                $this->post(route('admin.branding.update'), ['site_name' => 'Caller branding', 'about_image' => $this->image()]);
            }
        } catch (Throwable $exception) {
            $caught = $exception;
        }
        $this->assertTrue($caught === $primary, $caught === null ? 'Expected primary' : $caught::class.': '.$caught->getMessage());
        $this->assertSame(1, DB::transactionLevel());
        $this->assertSame($caller, $this->record());
        DB::commit();
        $this->assertSame(1, $count);
        $this->assertSame('site/img/old-course.png', $course->fresh()->photo);
        $this->assertNull($testimonial->fresh()->photo);
        $this->assertSame('', SiteSetting::where('key', 'about_image')->value('value'));
        $this->assertFileDoesNotExist(public_path($path));
        $this->assertIdle();
    }
}
