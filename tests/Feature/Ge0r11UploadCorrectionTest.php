<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\CmsPublicContent;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Ge0r11UploadCorrectionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    /** @var array<int, string> */
    private array $existingFiles;

    /** @var array<int, string> */
    private array $temporaryFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling([ValidationException::class]);
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
        $this->existingFiles = $this->publicImages();
    }

    protected function tearDown(): void
    {
        foreach (array_diff($this->publicImages(), $this->existingFiles) as $path) {
            File::delete($path);
        }
        File::delete($this->temporaryFiles);
        parent::tearDown();
    }

    private function publicImages(): array
    {
        $paths = array_map(fn ($file): string => $file->getPathname(), File::allFiles(public_path('site/img')));
        sort($paths);

        return $paths;
    }

    private function image(): UploadedFile
    {
        return $this->temporaryUpload(base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true,
        ));
    }

    private function temporaryUpload(string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'rr02_upload_');
        file_put_contents($path, $content);
        $this->temporaryFiles[] = $path;

        return new UploadedFile($path, 'correction.png', 'image/png', UPLOAD_ERR_OK, true);
    }

    public static function imageFlows(): array
    {
        $flows = [];
        foreach (['course', 'category', 'blog', 'teacher', 'testimonial', 'notice', 'branding', 'media', 'branding asset'] as $flow) {
            $flows[$flow] = [$flow];
        }

        return $flows;
    }

    public static function failedUploads(): array
    {
        $cases = [];
        foreach (array_keys(self::imageFlows()) as $flow) {
            foreach ([UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE, UPLOAD_ERR_PARTIAL, UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_EXTENSION, 'disappeared', 'nonfile', 'array'] as $state) {
                $cases[$flow.' '.$state] = [$flow, $state];
            }
        }

        return $cases;
    }

    /** @return array{0: string, 1: string, 2: array<string, mixed>, 3: string, 4: ?object, 5: string} */
    private function flow(string $flow, bool $update = false): array
    {
        if ($flow === 'course') {
            $category = CourseCategory::factory()->create();
            $model = Course::factory()->make(['category_id' => $category->id]);
            $resource = 'courses';
            $field = 'photo';
        } elseif ($flow === 'category') {
            $model = CourseCategory::factory()->make();
            $resource = 'categories';
            $field = 'image';
        } elseif ($flow === 'blog') {
            $model = BlogPost::factory()->make(['status' => 'draft']);
            $resource = 'blog';
            $field = 'image';
        } elseif ($flow === 'teacher') {
            $model = Teacher::factory()->make();
            $resource = 'teachers';
            $field = 'photo';
        } elseif ($flow === 'testimonial') {
            $model = Testimonial::factory()->make();
            $resource = 'testimonials';
            $field = 'photo';
        } elseif ($flow === 'notice') {
            $model = Notice::factory()->make();
            $resource = 'notices';
            $field = 'image';
        } else {
            $route = match ($flow) {
                'branding' => 'admin.branding.update',
                'media' => 'admin.media.store',
                'branding asset' => 'admin.branding.asset.store',
            };

            return ['POST', route($route), [], $flow === 'branding' ? 'site_logo' : 'image', null, ''];
        }

        if ($update) {
            $model->save();
        }
        $payload = $model->getAttributes();
        unset($payload[$field]);

        return [$update ? 'PUT' : 'POST', route("admin.{$resource}.".($update ? 'update' : 'store'), $update ? $model : []), $payload, $field, $model, $field];
    }

    #[DataProvider('failedUploads')]
    public function test_unusable_upload_is_a_field_error_without_records_or_file_leaks(string $flow, int|string $state): void
    {
        [$method, $url, $payload, $field, $model] = $this->flow($flow);
        $counts = $this->recordCounts();
        $path = null;
        if (is_int($state)) {
            $upload = new UploadedFile('', 'failed.png', 'image/png', $state, false);
        } else {
            $upload = $this->image();
            $this->assertTrue($upload->isValid());
            $path = $upload->getPathname();
            $this->assertFileExists($path);
            $this->assertSame('image/png', $upload->getMimeType());
            if ($state === 'disappeared' || $state === 'nonfile') {
                unlink($path);
                if ($state === 'nonfile') {
                    mkdir($path);
                }
                clearstatcache(true, $path);
                $this->assertTrue($upload->isValid());
            } else {
                $upload = [$upload];
            }
        }

        try {
            $response = $this->actingAs($this->admin)->call($method, $url, array_replace($payload, [$field => $upload]));
            $response->assertSessionHasErrors($field);
        } finally {
            $this->assertSame($this->existingFiles, $this->publicImages(), 'Failure path changed public files before cleanup.');
            $this->assertSame($counts, $this->recordCounts());
            if ($path !== null && is_dir($path)) {
                rmdir($path);
            }
        }
    }

    private function recordCounts(): array
    {
        return array_map(fn (string $model): int => $model::count(), [
            Course::class, CourseCategory::class, BlogPost::class, Teacher::class, Testimonial::class, Notice::class, SiteSetting::class,
        ]);
    }

    #[DataProvider('imageFlows')]
    public function test_readable_image_is_stored_and_exists(string $flow): void
    {
        [$method, $url, $payload, $field, $model, $column] = $this->flow($flow);
        $this->actingAs($this->admin)->call($method, $url, array_replace($payload, [$field => $this->image()]))
            ->assertSessionHasNoErrors()->assertRedirect();

        $newFiles = array_values(array_diff($this->publicImages(), $this->existingFiles));
        $this->assertCount(1, $newFiles);
        $this->assertFileExists($newFiles[0]);
        if ($model !== null) {
            $saved = $model::query()->latest('id')->firstOrFail();
            $this->assertFileExists(public_path($saved->{$column}));
        } elseif ($flow === 'branding') {
            $this->assertFileExists(public_path(SiteSetting::where('key', 'site_logo')->value('value')));
        }
    }

    public static function updateFlows(): array
    {
        return array_intersect_key(self::imageFlows(), array_flip(['course', 'category', 'blog', 'teacher', 'testimonial', 'notice']));
    }

    #[DataProvider('updateFlows')]
    public function test_disappearing_upload_does_not_mutate_existing_model(string $flow): void
    {
        [$method, $url, $payload, $field, $model] = $this->flow($flow, true);
        $before = $model->fresh()->getAttributes();
        $upload = $this->image();
        $this->assertTrue($upload->isValid());
        unlink($upload->getPathname());
        $response = $this->actingAs($this->admin)->call($method, $url, array_replace($payload, [$field => $upload]));
        $this->assertSame($this->existingFiles, $this->publicImages());
        $this->assertSame($before, $model->fresh()->getAttributes());
        $response->assertSessionHasErrors($field);
    }

    public function test_all_branding_image_fields_reject_disappearing_uploads(): void
    {
        $keys = array_unique(array_merge(['site_logo', 'site_favicon', 'hero_image', 'homepage_social_image', 'about_image', 'popup_image', 'external_review_screenshot'], CmsPublicContent::imageKeys()));
        foreach ($keys as $field) {
            $upload = $this->image();
            $this->assertTrue($upload->isValid());
            unlink($upload->getPathname());
            $response = $this->actingAs($this->admin)->post(route('admin.branding.update'), [$field => $upload]);
            $this->assertSame($this->existingFiles, $this->publicImages());
            $response->assertSessionHasErrors($field);
        }
        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_nested_unusable_file_attaches_a_dotted_field_error_before_validation(): void
    {
        $upload = $this->image();
        $this->assertTrue($upload->isValid());
        unlink($upload->getPathname());
        $response = $this->actingAs($this->admin)->post(route('admin.media.store'), ['image' => [$upload]], ['Accept' => 'application/json']);
        $this->assertSame($this->existingFiles, $this->publicImages());
        $response->assertUnprocessable()->assertJsonValidationErrors('image.0');
    }

    public function test_readable_nonimage_is_still_rejected_without_file_leaks(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.media.store'), [
            'image' => $this->temporaryUpload('This is not an image.'),
        ]);
        $this->assertSame($this->existingFiles, $this->publicImages());
        $response->assertSessionHasErrors('image');
    }

    public function test_real_php_upload_is_valid_before_and_after_its_temporary_file_disappears(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0', $errorCode, $errorMessage);
        $this->assertIsResource($socket, $errorMessage);
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        $router = tempnam(sys_get_temp_dir(), 'rr02_router_');
        $serverLog = tempnam(sys_get_temp_dir(), 'rr02_server_');
        $source = <<<'PHP'
<?php
require __AUTOLOAD__;
$app = require __BOOTSTRAP__;
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['cache.default' => 'array']);
cache()->put('setting_image_size_limit', 2048, 3600);
$request = Illuminate\Http\Request::capture();
$file = $request->file('image');
$before = $file->isValid();
$readable = is_readable($file->getPathname());
unlink($file->getPathname());
clearstatcache(true, $file->getPathname());
$after = $file->isValid();
header('X-Upload-Valid-Before: '.(int) $before);
header('X-Upload-Valid-After: '.(int) $after);
try {
    (new App\Http\Middleware\CheckImageSize)->handle($request, function ($request) {
        Illuminate\Support\Facades\Validator::make($request->all(), ['image' => ['required', 'image', 'mimes:png']])->validate();
        return response('accepted');
    });
    $status = 200;
    $errors = [];
} catch (Illuminate\Validation\ValidationException $exception) {
    $status = 422;
    $errors = $exception->errors();
}
http_response_code($status);
header('Content-Type: application/json');
echo json_encode(compact('before', 'readable', 'after', 'errors'));
PHP;
        $source = str_replace(['__AUTOLOAD__', '__BOOTSTRAP__'], [var_export(base_path('vendor/autoload.php'), true), var_export(base_path('bootstrap/app.php'), true)], $source);
        file_put_contents($router, $source);
        $server = proc_open([PHP_BINARY, '-d', 'upload_tmp_dir='.sys_get_temp_dir(), '-d', 'display_errors=0', '-S', $address, $router], [
            0 => ['pipe', 'r'], 1 => ['file', $serverLog, 'a'], 2 => ['file', $serverLog, 'a'],
        ], $pipes, base_path(), array_replace(getenv(), [
            'APP_ENV' => 'testing', 'CACHE_STORE' => 'array', 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:',
        ]), ['bypass_shell' => true]);
        $this->assertIsResource($server);
        fclose($pipes[0]);

        try {
            $deadline = microtime(true) + 10;
            do {
                $connection = @stream_socket_client('tcp://'.$address, $errorCode, $errorMessage, 0.1);
                if ($connection !== false) {
                    fclose($connection);
                    break;
                }
                usleep(20000);
            } while (microtime(true) < $deadline && proc_get_status($server)['running']);
            $this->assertNotFalse($connection, file_get_contents($serverLog));
            $upload = $this->image();
            $curl = curl_init('http://'.$address);
            $headers = '';
            curl_setopt_array($curl, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
                CURLOPT_HEADERFUNCTION => function ($curl, string $header) use (&$headers): int {
                    $headers .= $header;

                    return strlen($header);
                },
                CURLOPT_POSTFIELDS => ['image' => new \CURLFile($upload->getPathname(), 'image/png', 'real.png')]]);
            $body = curl_exec($curl);
            $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
            $this->assertStringContainsString('X-Upload-Valid-Before: 1', $headers);
            $this->assertStringContainsString('X-Upload-Valid-After: 1', $headers);
            $this->assertSame(422, $status, substr((string) $body, 0, 1500).file_get_contents($serverLog));
            $result = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
            $this->assertTrue($result['before']);
            $this->assertTrue($result['readable']);
            $this->assertTrue($result['after']);
            $this->assertArrayHasKey('image', $result['errors']);
        } finally {
            proc_terminate($server);
            proc_close($server);
            File::delete([$router, $serverLog]);
        }

    }
}
