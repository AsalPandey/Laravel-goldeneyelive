<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\ReleaseContainment;
use App\Support\UploadTransactionAttempt;
use App\Support\UploadTransactionSafety;
use App\Traits\InteractsWithAssets;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Connection;
use Illuminate\Database\Connectors\MySqlConnector;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\MySqlConnection;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionProperty;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Tests\TestCase;

class HostingerReleaseContainmentTest extends TestCase
{
    use DatabaseTruncation;

    protected function beforeTruncatingDatabase(): void
    {
        static::$allTables = [];
        if (DB::connection()->getDriverName() === 'sqlite') {
            RefreshDatabaseState::$migrated = false;
        }
    }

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

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        $this->withoutVite();
        $this->fixtureRoot = storage_path('framework/testing/containment-'.bin2hex(random_bytes(8)));
        mkdir($this->fixtureRoot.'/site/img', 0755, true);
        file_put_contents($this->fixtureRoot.'/site/img/carousel-1.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));
        foreach (['favicon.ico', 'favicon.svg', 'apple-touch-icon.png'] as $asset) {
            copy(public_path($asset), $this->fixtureRoot.'/'.$asset);
        }
        file_put_contents($this->fixtureRoot.'/site/img/1700000000_aBcDe.png', 'protected-existing-exact-bytes');
        $this->app->usePublicPath($this->fixtureRoot);
        SiteSetting::create(['key' => 'containment-media', 'value' => 'site/img/1700000000_aBcDe.png', 'type' => 'image']);
    }

    protected function tearDown(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            RefreshDatabaseState::$migrated = false;
        }
        if (isset($this->fixtureRoot)) {
            $this->app['files']->deleteDirectory($this->fixtureRoot);
        }
        parent::tearDown();
    }

    public static function blockedRequests(): array
    {
        $cases = [];
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices'] as $resource) {
            foreach (['POST' => '/admin/'.$resource, 'PUT' => '/admin/'.$resource.'/1', 'PATCH' => '/admin/'.$resource.'/1', 'DELETE' => '/admin/'.$resource.'/1'] as $method => $uri) {
                foreach ([false, true] as $file) {
                    $cases[$resource.'-'.$method.'-'.(int) $file] = [$method, $uri, $file];
                }
            }
        }
        foreach ([['POST', '/admin/branding/update'], ['POST', '/admin/branding/asset'], ['DELETE', '/admin/branding/asset'], ['POST', '/admin/branding/asset/purge'], ['POST', '/admin/media']] as [$method, $uri]) {
            foreach ([false, true] as $file) {
                $cases[$uri.'-'.$method.'-'.(int) $file] = [$method, $uri, $file];
            }
        }

        return $cases;
    }

    #[DataProvider('blockedRequests')]
    public function test_every_blocked_request_rejects_before_business_or_media_mutation(string $method, string $uri, bool $file): void
    {
        $before = SiteSetting::orderBy('id')->get()->toArray();
        $path = $this->fixtureRoot.'/site/img/1700000000_aBcDe.png';
        $hash = hash_file('sha256', $path);
        $transactions = 0;
        Event::listen(TransactionBeginning::class, function () use (&$transactions): void {
            $transactions++;
        });
        $payload = ['name' => 'must-not-save', 'path' => 'site/img/1700000000_aBcDe.png'];
        $files = $file ? ['image' => UploadedFile::fake()->image('new.png'), 'photo' => UploadedFile::fake()->image('new-photo.png')] : [];
        $response = $this->call($method, $uri, $payload, [], $files, ['HTTP_ACCEPT' => 'application/json']);
        $response->assertStatus(503)->assertJsonPath('message', 'This operation is temporarily unavailable while maintenance is in progress.');
        $this->assertSame($before, SiteSetting::orderBy('id')->get()->toArray());
        foreach (['courses', 'blog_posts', 'course_categories', 'teachers', 'testimonials', 'notices'] as $table) {
            $this->assertSame(0, DB::table($table)->count());
        }
        $this->assertSame($hash, hash_file('sha256', $path));
        $this->assertSame(strlen('protected-existing-exact-bytes'), filesize($path));
        $this->assertCount(5, $this->app['files']->allFiles($this->fixtureRoot));
        $this->assertSame(0, $transactions);
        $this->assertSame(0, DB::connection()->transactionLevel());
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public function test_browser_receives_an_unavailable_page_and_safe_get_remains_available(): void
    {
        $this->post('/admin/courses', [])->assertStatus(503)->assertSee('temporarily unavailable');
        $this->get('/admin/courses')->assertOk();
        $this->get('/')->assertOk();
    }

    public function test_method_overrides_removal_flags_and_invalid_uploads_cannot_bypass_the_gate(): void
    {
        $before = SiteSetting::orderBy('id')->get()->toArray();
        $protected = $this->fixtureRoot.'/site/img/1700000000_aBcDe.png';
        $hash = hash_file('sha256', $protected);
        $transactions = 0;
        Event::listen(TransactionBeginning::class, function () use (&$transactions): void {
            $transactions++;
        });
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices'] as $resource) {
            foreach (['PUT', 'PATCH', 'DELETE'] as $method) {
                $temporary = UploadedFile::fake()->create('invalid.png', 1, 'text/plain');
                $invalid = new UploadedFile($temporary->getPathname(), 'invalid.png', 'text/plain', UPLOAD_ERR_PARTIAL, true);
                $this->call('POST', '/admin/'.$resource.'/1', [
                    '_method' => $method,
                    'photo_path' => 'site/img/1700000000_aBcDe.png',
                    'image_path' => 'site/img/1700000000_aBcDe.png',
                    'remove_photo' => true,
                    'remove_image' => true,
                ], [], ['photo' => $invalid], ['HTTP_ACCEPT' => 'application/json'])
                    ->assertStatus(503)->assertJsonPath('message', ReleaseContainment::MESSAGE);
            }
        }
        $this->assertSame($before, SiteSetting::orderBy('id')->get()->toArray());
        $this->assertSame($hash, hash_file('sha256', $protected));
        $this->assertCount(5, $this->app['files']->allFiles($this->fixtureRoot));
        $this->assertSame(0, $transactions);
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
    }

    public function test_fresh_application_restores_stock_mysql_factory_and_no_global_safety_listener(): void
    {
        $this->assertTrue(config('goldeneye.release_containment'));
        $this->assertSame(MySqlConnector::class, $this->app->make('db.connector.mysql')::class);
        $resolver = Connection::getResolver('mysql');
        $connection = $resolver(static fn (): PDO => new PDO('sqlite::memory:'), 'unused', '', ['driver' => 'mysql']);
        $this->assertSame(MySqlConnection::class, $connection::class);
        DB::transaction(fn (): int => DB::table('site_settings')->insertGetId(['key' => 'normal-commit', 'value' => 'yes']));
        $this->assertFalse($this->app->resolved(UploadTransactionSafety::class));
        $this->assertDatabaseHas('site_settings', ['key' => 'normal-commit']);
    }

    public function test_invalid_policy_values_fail_closed(): void
    {
        foreach ([null, 0, 'false', '', 'unexpected'] as $value) {
            config(['goldeneye.release_containment' => $value]);
            $this->assertTrue(app(ReleaseContainment::class)->enabled());
        }
        config(['goldeneye.release_containment' => true]);
    }

    public function test_route_gate_preserves_authentication_and_role_rejection(): void
    {
        auth()->logout();
        $this->post('/admin/courses')->assertRedirect(route('login'));
        $student = User::factory()->create();
        $student->assignRole('Student');
        $this->actingAs($student)->post('/admin/courses')->assertForbidden();
    }

    public static function guardedEntries(): array
    {
        $cases = [];
        foreach (['upload', 'persist', 'compensate', 'delete-file', 'destroy', 'after-commit', 'begin-attempt', 'bind-manager', 'callback-factory', 'callback-execution', 'attempt-constructor', 'course-delete', 'blog-delete', 'course-delete-or-fail', 'blog-delete-or-fail', 'course-destroy', 'blog-destroy'] as $entry) {
            foreach ([false, true] as $replacement) {
                $cases[$entry.'-'.(int) $replacement] = [$entry, $replacement];
            }
        }

        return $cases;
    }

    #[DataProvider('guardedEntries')]
    public function test_direct_rejection_leaves_caller_owned_root_untouched(string $entry, bool $replacement): void
    {
        $course = Course::factory()->create();
        $blog = BlogPost::factory()->create();
        $default = DB::getDefaultConnection();
        if (DB::connection()->getDriverName() === 'sqlite') {
            $database = $this->fixtureRoot.'/caller.sqlite';
            DB::connection()->getPdo()->exec('VACUUM INTO '.DB::connection()->getPdo()->quote($database));
            config(['database.connections.containment_owner' => array_replace(DB::connection()->getConfig(), ['database' => $database, 'url' => null])]);
            DB::setDefaultConnection('containment_owner');
        }
        $owner = DB::connection();
        if ($replacement) {
            config(['database.connections.containment_peer' => $owner->getConfig()]);
            $owner = DB::connection('containment_peer');
            $this->assertNotSame(DB::connection()->getPdo(), $owner->getPdo());
        }
        $config = $owner->getConfig();
        $observer = $owner->getDriverName() === 'sqlite'
            ? new PDO('sqlite:'.$config['database'])
            : new PDO('mysql:host='.$config['host'].';port='.$config['port'].';dbname='.$config['database'], $config['username'], $config['password']);
        $pdo = $owner->getPdo();
        $manager = (new ReflectionProperty(Connection::class, 'transactionsManager'))->getValue($owner);
        $callbacks = 0;
        try {
            $owner->beginTransaction();
            $owner->table('site_settings')->insert(['key' => 'pending-sentinel', 'value' => $entry]);
            $owner->afterRollBack(function () use (&$callbacks): void {
                $callbacks++;
            });
            $safety = app(UploadTransactionSafety::class);
            $bodyRan = false;
            if ($entry === 'callback-execution') {
                $attempt = (new \ReflectionClass(UploadTransactionAttempt::class))->newInstanceWithoutConstructor();
                (new ReflectionProperty(UploadTransactionAttempt::class, 'rollbackCompensationAuthorized'))->setValue($attempt, true);
                config(['goldeneye.release_containment' => false]);
                $dormant = $safety->compensationCallback(function () use (&$bodyRan): void {
                    $bodyRan = true;
                }, $attempt);
                config(['goldeneye.release_containment' => true]);
            }
            $expected = new ServiceUnavailableHttpException(null, 'Exact containment rejection');
            $this->mock(ReleaseContainment::class, function (MockInterface $mock) use ($expected): void {
                $mock->shouldReceive('assertAdvancedOperationsAvailable')->once()->andThrow($expected);
            });
            $harness = new class
            {
                use InteractsWithAssets;

                public function invoke(string $entry, Connection $owner, Course $course): void
                {
                    match ($entry) {
                        'upload' => $this->uploadAsset(UploadedFile::fake()->image('must-not-move.png')),
                        'persist' => $this->persistWithUploadedAssets(static fn (): never => throw new \LogicException('callback must not run'), [], $owner),
                        'compensate' => $this->compensateUploadedAssets(['site/img/1700000000_aBcDe.png'], $owner),
                        'delete-file' => $this->deleteAsset('site/img/1700000000_aBcDe.png', $owner),
                        'destroy' => $this->destroyWithAsset($course, $course->photo),
                        'after-commit' => $this->afterAssetCommit($owner, static fn (): never => throw new \LogicException('callback must not run')),
                    };
                }
            };
            $primary = null;
            try {
                match ($entry) {
                    'begin-attempt' => $safety->beginAttempt($owner),
                    'bind-manager' => $safety->bindCallbacksToConnection($owner),
                    'callback-factory' => $safety->compensationCallback(static fn (): null => null, (new \ReflectionClass(UploadTransactionAttempt::class))->newInstanceWithoutConstructor()),
                    'callback-execution' => $dormant(),
                    'attempt-constructor' => new UploadTransactionAttempt($owner, $safety),
                    'course-delete' => $course->delete(),
                    'blog-delete' => $blog->delete(),
                    'course-delete-or-fail' => $course->deleteOrFail(),
                    'blog-delete-or-fail' => $blog->deleteOrFail(),
                    'course-destroy' => Course::destroy($course->id),
                    'blog-destroy' => BlogPost::destroy($blog->id),
                    default => $harness->invoke($entry, $owner, $course),
                };
            } catch (ServiceUnavailableHttpException $exception) {
                $primary = $exception;
            }
            $this->assertInstanceOf(ServiceUnavailableHttpException::class, $primary);
            $this->assertSame($expected, $primary);
            $this->assertSame(503, $primary->getStatusCode());
            $this->assertSame($pdo, $owner->getPdo());
            $this->assertTrue($pdo->inTransaction());
            $this->assertSame(1, $owner->transactionLevel());
            $this->assertSame($entry, $owner->table('site_settings')->where('key', 'pending-sentinel')->value('value'));
            $this->assertFalse($observer->query("SELECT value FROM site_settings WHERE `key`='pending-sentinel'")->fetchColumn());
            $this->assertSame($manager, (new ReflectionProperty(Connection::class, 'transactionsManager'))->getValue($owner));
            $this->assertSame(0, $callbacks);
            foreach (['attempts', 'compensationCallbacks'] as $property) {
                $this->assertCount($entry === 'callback-execution' && $property === 'compensationCallbacks' ? 1 : 0, (new ReflectionProperty(UploadTransactionSafety::class, $property))->getValue($safety));
            }
            $this->assertFalse($bodyRan);
            $this->assertSame('protected-existing-exact-bytes', file_get_contents($this->fixtureRoot.'/site/img/1700000000_aBcDe.png'));
            $this->assertModelExists($course);
            $this->assertModelExists($blog);
            if ($entry === 'callback-execution') {
                $this->assertTrue((new ReflectionProperty(UploadTransactionAttempt::class, 'rollbackCompensationAuthorized'))->getValue($attempt));
                $owner->commit();
                $this->assertSame(0, $callbacks);
                $this->assertSame($entry, $observer->query("SELECT value FROM site_settings WHERE `key`='pending-sentinel'")->fetchColumn());
            } else {
                $owner->rollBack();
                $this->assertSame(1, $callbacks);
                $this->assertFalse($owner->table('site_settings')->where('key', 'pending-sentinel')->exists());
            }
        } finally {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            unset($observer);
            DB::purge('containment_owner');
            DB::purge('containment_peer');
            DB::setDefaultConnection($default);
        }
    }
}
