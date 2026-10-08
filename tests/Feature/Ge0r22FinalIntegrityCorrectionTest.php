<?php

namespace Tests\Feature {

    use App\Http\Controllers\Controller;
    use App\Models\BlogPost;
    use App\Models\Course;
    use App\Models\CourseCategory;
    use App\Models\FAQ;
    use App\Models\Notice;
    use App\Models\SiteSetting;
    use App\Models\Teacher;
    use App\Models\Testimonial;
    use App\Models\User;
    use App\Support\UploadTransactionSafety;
    use App\Traits\InteractsWithAssets;
    use Closure;
    use Database\Seeders\RoleSeeder;
    use Illuminate\Database\DatabaseTransactionsManager;
    use Illuminate\Database\Events\TransactionCommitting;
    use Illuminate\Database\Events\TransactionRolledBack;
    use Illuminate\Filesystem\Filesystem;
    use Illuminate\Foundation\Testing\RefreshDatabase;
    use Illuminate\Foundation\Testing\RefreshDatabaseState;
    use Illuminate\Http\UploadedFile;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Str;
    use Illuminate\Validation\ValidationException;
    use LogicException;
    use PHPUnit\Framework\Attributes\DataProvider;
    use RuntimeException;
    use Symfony\Component\Finder\SplFileInfo;
    use Symfony\Component\HttpFoundation\File\Exception\FileException;
    use Tests\TestCase;
    use Throwable;

    final class IntegrityErrorLog
    {
        public static bool $fail = false;
    }

    final class IntegrityAssetHarness extends Controller
    {
        use InteractsWithAssets;

        public function upload(UploadedFile $file): string
        {
            return $this->uploadAsset($file);
        }

        /** @param list<string|null> $paths */
        public function persist(Closure $callback, array $paths): mixed
        {
            return $this->persistWithUploadedAssets($callback, $paths);
        }

        /** @return array<string, true> */
        public function owned(): array
        {
            return $this->ownedUploads;
        }
    }

    final class Ge0r22FinalIntegrityCorrectionTest extends TestCase
    {
        use RefreshDatabase;

        private string $root;

        /** @var list<string> */
        private array $temps = [];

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
            $this->root = storage_path('framework/testing/ge0r22-').bin2hex(random_bytes(12));
            File::makeDirectory($this->root.'/site/img', 0755, true);
            $this->app->usePublicPath($this->root);
        }

        protected function tearDown(): void
        {
            IntegrityErrorLog::$fail = false;
            Str::createRandomStringsNormally();
            RefreshDatabaseState::$migrated = false;
            $fs = new Filesystem;
            $fs->deleteDirectory($this->root);
            $fs->delete($this->temps);
            parent::tearDown();
        }

        private function image(): UploadedFile
        {
            $path = dirname($this->root).'/upload-'.bin2hex(random_bytes(12)).'.png';
            $this->temps[] = $path;
            File::put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));

            return new UploadedFile($path, 'probe.png', 'image/png', null, true);
        }

        private function assertIdle(): void
        {
            $this->assertSame(0, DB::transactionLevel());
            $this->assertFalse(DB::connection()->getPdo()->inTransaction());
        }

        private function commitFailure(LogicException $failure, bool $durable): void
        {
            app('events')->listen(TransactionCommitting::class, function () use ($failure, $durable): void {
                if ($durable) {
                    DB::connection()->getPdo()->commit();
                }
                throw $failure;
            });
        }

        /**
         * @param  list<string>  $paths
         * @param  list<IntegrityAssetHarness>  $participants
         */
        private function writeTree(int $depth, array &$paths, array &$participants): void
        {
            $harness = new IntegrityAssetHarness;
            $path = $harness->upload($this->image());
            $index = count($paths);
            $paths[] = $path;
            $participants[] = $harness;
            $harness->persist(function () use ($depth, $path, $index, &$paths, &$participants): void {
                if ($depth > 1) {
                    $this->writeTree($depth - 1, $paths, $participants);
                }
                if ($index === 0) {
                    $course = Course::factory()->create(['photo' => $path]);
                    $course->faqs()->attach(FAQ::factory()->create());
                } else {
                    Testimonial::factory()->create(['photo' => $path]);
                }
            }, [$path]);
        }

        public static function transactionOutcomes(): array
        {
            $cases = [];
            foreach ([1, 2, 3] as $depth) {
                foreach (['commit', 'rollback', 'ambiguous'] as $outcome) {
                    $cases["$depth $outcome"] = [$depth, $outcome];
                }
            }
            $cases['caller outer rollback'] = [2, 'caller-rollback'];

            return $cases;
        }

        #[DataProvider('transactionOutcomes')]
        public function test_root_outcome_controls_every_upload(int $depth, string $outcome): void
        {
            Log::spy();
            $primary = new LogicException('Root commit failure');
            if (in_array($outcome, ['rollback', 'ambiguous'], true)) {
                $this->commitFailure($primary, $outcome === 'ambiguous');
            }
            if ($outcome === 'caller-rollback') {
                DB::beginTransaction();
            }
            $paths = $participants = [];
            $caught = null;
            try {
                $this->writeTree($depth, $paths, $participants);
            } catch (Throwable $error) {
                $caught = $error;
            }
            if ($outcome === 'caller-rollback') {
                DB::rollBack();
            }
            $durable = in_array($outcome, ['commit', 'ambiguous'], true);
            $this->assertSame(in_array($outcome, ['rollback', 'ambiguous'], true) ? $primary : null, $caught);
            $this->assertDatabaseCount('courses', $durable ? 1 : 0);
            $this->assertDatabaseCount('course_faq', $durable ? 1 : 0);
            $this->assertDatabaseCount('testimonials', $durable ? $depth - 1 : 0);
            foreach ($paths as $path) {
                if ($durable) {
                    $this->assertFileExists(public_path($path));
                    $this->assertGreaterThan(0, filesize(public_path($path)));
                } else {
                    $this->assertFileDoesNotExist(public_path($path));
                }
            }
            if ($durable) {
                $this->assertSame($paths[0], Course::sole()->photo);
                $this->assertSame(array_slice($paths, 1), Testimonial::orderByDesc('id')->pluck('photo')->all());
            }
            foreach ($participants as $participant) {
                $this->assertSame([], $participant->owned(), 'Completed participants must retire destructive ownership.');
            }
            if ($outcome === 'ambiguous') {
                Log::shouldHaveReceived('warning')->withArgs(fn (string $message): bool => str_contains($message, 'reconciliation'))->atLeast()->once();
            } else {
                Log::shouldNotHaveReceived('warning');
            }
            $this->assertIdle();
        }

        public function test_failed_inner_savepoint_does_not_poison_healthy_outer_commit(): void
        {
            Log::spy();
            DB::beginTransaction();
            $outer = new IntegrityAssetHarness;
            $inner = new IntegrityAssetHarness;
            $a = $outer->upload($this->image());
            $b = $inner->upload($this->image());
            $primary = new LogicException('Inner failure');
            $outer->persist(function () use ($inner, $a, $b, $primary): void {
                try {
                    $inner->persist(function () use ($b, $primary): void {
                        Testimonial::factory()->create(['photo' => $b]);
                        throw $primary;
                    }, [$b]);
                    $this->fail('Missing inner failure');
                } catch (LogicException $caught) {
                    $this->assertSame($primary, $caught);
                }
                $this->assertSame(2, DB::transactionLevel());
                $this->assertTrue(DB::connection()->getPdo()->inTransaction());
                Course::factory()->create(['photo' => $a]);
            }, [$a]);
            $this->assertSame(1, DB::transactionLevel());
            DB::commit();
            $this->assertFileExists(public_path($a));
            $this->assertFileDoesNotExist(public_path($b));
            $this->assertDatabaseCount('testimonials', 0);
            $this->assertSame($a, Course::sole()->photo);
            $this->assertSame([], $outer->owned());
            $this->assertSame([], $inner->owned());
            Log::shouldNotHaveReceived('warning');
            $this->assertIdle();
        }

        public function test_sequential_roots_on_same_participant_have_independent_safety(): void
        {
            $harness = new IntegrityAssetHarness;
            $first = $harness->upload($this->image());
            $primary = new LogicException('Durable first root');
            $this->commitFailure($primary, true);
            try {
                $harness->persist(fn () => Testimonial::factory()->create(['photo' => $first]), [$first]);
                $this->fail('Missing ambiguity');
            } catch (LogicException $caught) {
                $this->assertSame($primary, $caught);
            }
            $this->assertFileExists(public_path($first));
            $this->assertSame([], $harness->owned());
            app('events')->forget(TransactionCommitting::class);
            $second = $harness->upload($this->image());
            try {
                $harness->persist(function () use ($primary): void {
                    throw $primary;
                }, [$second]);
                $this->fail('Missing rollback');
            } catch (LogicException $caught) {
                $this->assertSame($primary, $caught);
            }
            $third = $harness->upload($this->image());
            $harness->persist(fn () => Testimonial::factory()->create(['photo' => $third]), [$third]);
            $this->assertFileExists(public_path($first));
            $this->assertFileDoesNotExist(public_path($second));
            $this->assertFileExists(public_path($third));
            $this->assertDatabaseCount('testimonials', 2);
            $this->assertSame([], $harness->owned());
            $this->assertIdle();
        }

        public function test_caller_owned_ambiguous_root_retains_nested_uploads(): void
        {
            DB::beginTransaction();
            $paths = $participants = [];
            $this->writeTree(2, $paths, $participants);
            $primary = new LogicException('External root durable');
            $this->commitFailure($primary, true);
            try {
                DB::commit();
                $this->fail('Missing external ambiguity');
            } catch (LogicException $caught) {
                $this->assertSame($primary, $caught);
            }
            DB::rollBack();
            $this->assertDatabaseCount('courses', 1);
            $this->assertDatabaseCount('testimonials', 1);
            foreach ($paths as $path) {
                $this->assertFileExists(public_path($path));
            }
            $this->assertIdle();
        }

        public function test_uncertainty_is_isolated_between_connections(): void
        {
            config(['database.connections.integrity_second' => array_replace(config('database.connections.sqlite'), ['database' => ':memory:'])]);
            $first = DB::connection();
            $second = DB::connection('integrity_second');
            $second->unprepared('CREATE TABLE uploads (path TEXT NOT NULL)');
            $outer = new IntegrityAssetHarness;
            $inner = new IntegrityAssetHarness;
            $a = $outer->upload($this->image());
            $b = $inner->upload($this->image());
            $primary = new LogicException('First connection durable ambiguity');
            $secondary = new LogicException('Second connection confirmed rollback');
            app('events')->listen(TransactionCommitting::class, function (TransactionCommitting $event) use ($first, $second, $inner, $b, $primary, $secondary): void {
                if ($event->connection !== $first) {
                    return;
                }
                DB::setDefaultConnection('integrity_second');
                try {
                    $inner->persist(function () use ($second, $b, $secondary): void {
                        $second->table('uploads')->insert(['path' => $b]);
                        throw $secondary;
                    }, [$b]);
                    $this->fail('Missing second connection rollback');
                } catch (LogicException $caught) {
                    $this->assertSame($secondary, $caught);
                } finally {
                    DB::setDefaultConnection($first->getName());
                }
                $first->getPdo()->commit();
                throw $primary;
            });
            try {
                $outer->persist(fn () => Course::factory()->create(['photo' => $a]), [$a]);
                $this->fail('Missing first connection ambiguity');
            } catch (LogicException $caught) {
                $this->assertSame($primary, $caught);
            }
            $this->assertSame($a, Course::sole()->photo);
            $this->assertFileExists(public_path($a));
            $this->assertFileExists(public_path($b), 'A connected non-pristine pending peer requires conservative retention.');
            $this->assertSame([], $outer->owned());
            $this->assertSame([], $inner->owned());
            $this->assertSame(0, $second->table('uploads')->count());
            $this->assertSame(0, $second->transactionLevel());
            $this->assertFalse($second->getPdo()->inTransaction());
            $this->assertIdle();
        }

        public function test_completed_root_identity_is_released_and_service_is_scoped(): void
        {
            DB::beginTransaction();
            $safety = app(UploadTransactionSafety::class);
            $root = $safety->root(DB::connection());
            $weak = \WeakReference::create($root);
            $paths = $participants = [];
            $this->writeTree(2, $paths, $participants);
            DB::commit();
            unset($root);
            gc_collect_cycles();
            $this->assertNull($weak->get());
            $this->assertSame($safety, app(UploadTransactionSafety::class));
            $this->app->forgetScopedInstances();
            $this->assertNotSame($safety, app(UploadTransactionSafety::class));
            foreach ($paths as $path) {
                $this->assertFileExists(public_path($path));
            }
            $this->assertIdle();
        }

        public function test_asset_diagnostic_and_fallback_failures_preserve_exact_primary(): void
        {
            $harness = new IntegrityAssetHarness;
            $path = $harness->upload($this->image());
            $primary = new LogicException('PRIMARY PERSISTENCE');
            File::partialMock()->shouldReceive('delete')->andThrow(new RuntimeException('CLEANUP FAILURE'));
            Log::shouldReceive('warning')->andThrow(new RuntimeException('LOGGER FAILURE'));
            IntegrityErrorLog::$fail = true;
            try {
                $harness->persist(function () use ($primary): void {
                    throw $primary;
                }, [$path]);
                $this->fail('Missing primary');
            } catch (Throwable $caught) {
                $this->assertSame($primary, $caught);
            } finally {
                IntegrityErrorLog::$fail = false;
            }
            $this->assertFileExists(public_path($path));
            $this->assertSame([], $harness->owned());
            $this->assertIdle();
        }

        public static function historyMutations(): array
        {
            $cases = [];
            foreach ([Course::class, BlogPost::class] as $class) {
                foreach (['member-mutation', 'member-delete', 'membership', 'parent', 'unloaded', 'retry', 'fresh', 'multiple'] as $mode) {
                    $cases[$class.' '.$mode] = [$class, $mode];
                }
            }

            return $cases;
        }

        #[DataProvider('historyMutations')]
        public function test_history_rollback_invalidates_stale_children_without_queries(string $class, string $mode): void
        {
            $owner = $class::factory()->create();
            foreach (['old-one', 'old-two', 'old-three'] as $slug) {
                $owner->slugRedirects()->create(['old_slug' => $slug]);
            }
            if ($mode !== 'unloaded') {
                $owner->load('slugRedirects');
            }
            $stale = $owner->relationLoaded('slugRedirects') ? $owner->slugRedirects->first() : null;
            $owner->setRelation('unrelated', collect(['retained']));
            $snapshot = [$owner->getAttributes(), $owner->getRawOriginal(), $owner->getChanges(), $owner->getPrevious()];
            $primary = new LogicException('History listener failure');
            $allowQueries = true;
            $rollbackQueries = [];
            DB::connection()->beforeExecuting(function (string $query) use (&$allowQueries, &$rollbackQueries): void {
                if (! $allowQueries) {
                    $rollbackQueries[] = $query;
                    throw new RuntimeException('Database unavailable during rollback');
                }
            });
            $event = 'eloquent.deleted: '.$class;
            app('events')->listen($event, function () use ($owner, $stale, $mode, $primary, &$allowQueries): void {
                if (in_array($mode, ['member-mutation', 'multiple'], true)) {
                    $stale->old_slug = 'stale-mutation';
                }
                if (in_array($mode, ['member-delete', 'multiple'], true)) {
                    $stale->delete();
                }
                if ($mode === 'membership') {
                    $owner->slugRedirects->pop();
                }
                $owner->slug = 'stale-parent';
                $owner->syncChanges();
                $allowQueries = false;
                throw $primary;
            });
            $caught = null;
            try {
                $owner->delete();
            } catch (Throwable $error) {
                $caught = $error;
            } finally {
                $allowQueries = true;
            }
            $this->assertSame($primary, $caught);
            $this->assertSame([], $rollbackQueries);
            $this->assertTrue($owner->exists);
            $this->assertModelExists($owner);
            $this->assertSame($snapshot, [$owner->getAttributes(), $owner->getRawOriginal(), $owner->getChanges(), $owner->getPrevious()]);
            $this->assertSame(['retained'], $owner->unrelated->all());
            $this->assertFalse($owner->relationLoaded('slugRedirects'));
            $this->assertSame(3, $owner->slugRedirects()->count());
            $reloaded = $owner->slugRedirects;
            $this->assertCount(3, $reloaded);
            $this->assertNotSame($stale, $reloaded->first());
            $this->assertTrue($reloaded->first()->exists);
            $this->assertSame('old-one', $reloaded->first()->old_slug);
            $this->assertTrue($reloaded->first()->update(['old_slug' => 'valid-update']));
            $this->assertSame('valid-update', $reloaded->first()->fresh()->old_slug);
            app('events')->forget($event);
            $this->assertTrue($owner->delete());
            $this->assertModelMissing($owner);
            $this->assertSame(0, $owner->slugRedirects()->count());
            $freshOwner = $class::factory()->create();
            $freshOwner->slugRedirects()->create(['old_slug' => 'fresh-old']);
            $fresh = $freshOwner->fresh()->load('slugRedirects');
            $this->assertTrue($fresh->delete());
            $this->assertModelMissing($fresh);
            $this->assertSame(0, $fresh->slugRedirects()->count());
            $this->assertIdle();
        }

        public static function diagnosticFailures(): array
        {
            $cases = [];
            foreach ([Course::class, BlogPost::class] as $class) {
                foreach (['primary', 'secondary', 'logger', 'secondary-logger', 'fallback'] as $mode) {
                    $cases[$class.' '.$mode] = [$class, $mode];
                }
            }

            return $cases;
        }

        #[DataProvider('diagnosticFailures')]
        public function test_secondary_diagnostics_never_replace_primary_delete_exception(string $class, string $mode): void
        {
            $owner = $class::factory()->create();
            $owner->slugRedirects()->create(['old_slug' => 'diagnostic-old']);
            $owner->load('slugRedirects');
            $primary = new LogicException('PRIMARY DELETE');
            app('events')->listen('eloquent.deleted: '.$class, function () use ($primary): void {
                throw $primary;
            });
            if (in_array($mode, ['secondary', 'secondary-logger', 'fallback'], true)) {
                app('events')->listen(TransactionRolledBack::class, function (): void {
                    throw new RuntimeException('SECONDARY ROLLBACK');
                });
            }
            if (in_array($mode, ['logger', 'secondary-logger', 'fallback'], true)) {
                Log::shouldReceive('warning')->andThrow(new RuntimeException('LOGGER FAILURE'));
            } else {
                Log::spy();
            }
            IntegrityErrorLog::$fail = $mode === 'fallback';
            $caught = null;
            try {
                $owner->delete();
            } catch (Throwable $error) {
                $caught = $error;
            } finally {
                IntegrityErrorLog::$fail = false;
            }
            $this->assertSame($primary, $caught);
            $this->assertTrue($owner->exists);
            $this->assertModelExists($owner);
            $this->assertFalse($owner->relationLoaded('slugRedirects'));
            $this->assertSame('diagnostic-old', $owner->slugRedirects->sole()->old_slug);
            $this->assertIdle();
        }

        public static function vaultReplacements(): array
        {
            return array_map(fn (string $mode): array => [$mode], array_combine(
                ['success', 'move-failure', 'reservation-failure', 'cleanup-failure', 'protected', 'referenced', 'missing', 'collision', 'persistence-failure', 'committing-failure', 'ambiguous'],
                ['success', 'move-failure', 'reservation-failure', 'cleanup-failure', 'protected', 'referenced', 'missing', 'collision', 'persistence-failure', 'committing-failure', 'ambiguous'],
            ));
        }

        #[DataProvider('vaultReplacements')]
        public function test_vault_replacement_preserves_original_until_durable_success(string $mode): void
        {
            $this->seed(RoleSeeder::class);
            $admin = User::factory()->create();
            $admin->assignRole('Admin');
            $this->actingAs($admin);
            $old = $mode === 'protected' ? 'site/img/about.jpg' : 'site/img/1700000000_OLDab.png';
            if ($mode !== 'missing') {
                File::put(public_path($old), 'original bytes');
            }
            $shared = in_array($mode, ['referenced', 'persistence-failure'], true);
            $references = [];
            if ($shared) {
                foreach ([Course::class => 'photo', Teacher::class => 'photo', BlogPost::class => 'image',
                    Testimonial::class => 'photo', Notice::class => 'image', CourseCategory::class => 'image'] as $class => $field) {
                    $references[] = [$class::factory()->create([$field => $old]), $field];
                }
                $references[] = [SiteSetting::factory()->create(['key' => 'hero_image', 'value' => $old, 'type' => 'image']), 'value'];
            }
            $image = $this->image();
            $expected = file_get_contents($image->getPathname());
            if ($mode === 'move-failure') {
                $image = new class($image->getPathname(), 'probe.png', 'image/png', null, true) extends UploadedFile
                {
                    public function move(string $directory, ?string $name = null): \Symfony\Component\HttpFoundation\File\File
                    {
                        throw new FileException('Replacement move failed');
                    }
                };
            }
            $collisions = [];
            $calls = 0;
            if (in_array($mode, ['reservation-failure', 'collision'], true)) {
                Str::createRandomStringsUsing(function (int $length) use ($mode, &$calls, &$collisions): string {
                    if ($length !== 5) {
                        return substr(bin2hex(random_bytes($length)), 0, $length);
                    }
                    $calls++;
                    if ($mode === 'reservation-failure' || $calls === 1) {
                        $path = 'site/img/'.time().'_COLLI.png';
                        File::put(public_path($path), 'unrelated collision bytes');
                        $collisions[$path] = true;

                        return 'COLLI';
                    }

                    return 'NEWab';
                });
            }
            Log::spy();
            if ($mode === 'cleanup-failure') {
                $fs = new Filesystem;
                File::partialMock()->shouldReceive('delete')->andReturnUsing(fn (mixed $path): bool => $path === public_path($old) ? false : $fs->delete($path));
            }
            $primary = new LogicException('Vault persistence failure');
            $inject = true;
            if ($mode === 'persistence-failure') {
                DB::connection()->beforeExecuting(function (string $query) use ($primary, &$inject): void {
                    if ($inject && str_starts_with($query, 'update "courses"')) {
                        throw $primary;
                    }
                });
            }
            if (in_array($mode, ['committing-failure', 'ambiguous'], true)) {
                $this->commitFailure($primary, $mode === 'ambiguous');
            }
            $this->withoutExceptionHandling();
            $caught = $response = null;
            try {
                $response = $this->post(route('admin.branding.asset.store'), ['image' => $image, 'replace_path' => $old]);
            } catch (Throwable $error) {
                $caught = $error;
            } finally {
                $inject = false;
                Str::createRandomStringsNormally();
            }
            $failed = in_array($mode, ['move-failure', 'reservation-failure', 'persistence-failure', 'committing-failure'], true);
            if (in_array($mode, ['move-failure', 'reservation-failure'], true)) {
                $this->assertInstanceOf(ValidationException::class, $caught);
            } elseif (in_array($mode, ['persistence-failure', 'committing-failure', 'ambiguous'], true)) {
                $this->assertSame($primary, $caught);
            } else {
                $this->assertNull($caught);
                $response->assertRedirect();
            }
            foreach (array_keys($collisions) as $path) {
                $this->assertSame('unrelated collision bytes', file_get_contents(public_path($path)));
            }
            $newFiles = array_values(array_filter((new Filesystem)->allFiles(public_path('site/img')), fn (SplFileInfo $file): bool => $file->getFilename() !== basename($old) && ! isset($collisions['site/img/'.$file->getFilename()])));
            if ($failed) {
                $this->assertSame('original bytes', file_get_contents(public_path($old)));
                $this->assertCount(0, $newFiles);
                if ($shared) {
                    foreach ($references as [$reference, $field]) {
                        $this->assertSame($old, $reference->fresh()->{$field});
                    }
                }
            } else {
                $this->assertCount(1, $newFiles);
                $new = 'site/img/'.$newFiles[0]->getFilename();
                $this->assertSame($expected, file_get_contents(public_path($new)));
                if (in_array($mode, ['protected', 'referenced', 'cleanup-failure', 'ambiguous'], true)) {
                    $this->assertSame('original bytes', file_get_contents(public_path($old)));
                } else {
                    $this->assertFileDoesNotExist(public_path($old));
                }
                if ($shared) {
                    foreach ($references as [$reference, $field]) {
                        $this->assertSame($new, $reference->fresh()->{$field});
                    }
                }
            }
            if ($mode === 'cleanup-failure') {
                Log::shouldHaveReceived('warning')->with('Asset filesystem deletion failed.', ['asset' => $old, 'result' => false])->once();
            }
            $this->assertIdle();
        }
    }
}

namespace App\Traits {
    use Tests\Feature\IntegrityErrorLog;

    /** Test-only injection of failure in the final diagnostic fallback. */
    function error_log(string $message): bool
    {
        if (IntegrityErrorLog::$fail) {
            throw new \RuntimeException('FALLBACK FAILURE');
        }

        return \error_log($message);
    }
}
