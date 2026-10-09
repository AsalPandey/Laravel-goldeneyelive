<?php

namespace Tests\Unit;

use App\Support\CaptureHttpRequest;
use Illuminate\Http\Request;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;
use Symfony\Component\HttpFoundation\Response;

class CaptureHttpRequestTest extends TestCase
{
    /** @var array<string, array> */
    private array $globals;

    protected function setUp(): void
    {
        parent::setUp();
        $this->globals = ['_SERVER' => $_SERVER, '_GET' => $_GET, '_POST' => $_POST, '_FILES' => $_FILES, '_COOKIE' => $_COOKIE];
        $_SERVER = ['REQUEST_METHOD' => 'POST', 'REQUEST_URI' => '/upload', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => 80];
        $_GET = $_POST = $_FILES = $_COOKIE = [];
    }

    protected function tearDown(): void
    {
        SymfonyRequest::setFactory(null);
        foreach ($this->globals as $name => $value) {
            $GLOBALS[$name] = $value;
        }
        parent::tearDown();
    }

    /** @return array<string, mixed> */
    private function upload(string $path, int $error = UPLOAD_ERR_OK): array
    {
        return ['name' => 'private-filename.png', 'full_path' => 'private-filename.png', 'type' => 'image/png', 'tmp_name' => $path, 'error' => $error, 'size' => 10];
    }

    public static function responseHeaders(): array
    {
        return [
            'json' => [['HTTP_ACCEPT' => 'application/json'], true],
            'json-suffix' => [['HTTP_ACCEPT' => 'application/problem+json'], true],
            'ajax' => [['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest', 'HTTP_ACCEPT' => '*/*'], true],
            'browser' => [['HTTP_ACCEPT' => 'text/html,application/json;q=0.5'], false],
            'no-accept' => [[], false],
        ];
    }

    #[DataProvider('responseHeaders')]
    public function test_missing_file_returns_safe_422_using_header_negotiation(array $headers, bool $json): void
    {
        $_SERVER = array_merge($_SERVER, $headers);
        $missing = sys_get_temp_dir().'/missing-private-upload-'.bin2hex(random_bytes(12));
        $_FILES['photo'] = $this->upload($missing);
        $files = $_FILES;

        $response = CaptureHttpRequest::capture();

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(422, $response->getStatusCode());
        $this->assertSame($json, $response instanceof JsonResponse);
        $this->assertSame($files, $_FILES);
        $this->assertStringNotContainsString($missing, $response->getContent());
        $this->assertStringNotContainsString('private-filename', $response->getContent());
        $this->assertStringNotContainsString('FileNotFoundException', $response->getContent());
        $this->assertStringContainsString('Please choose the file again.', $response->getContent());
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        if ($json) {
            $data = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame([$data['message']], $data['errors']['upload']);
        } else {
            $this->assertSame('text/plain; charset=UTF-8', $response->headers->get('Content-Type'));
        }
    }

    public function test_missing_nested_and_multiple_files_reject_the_whole_capture(): void
    {
        $valid = tempnam(sys_get_temp_dir(), 'g07-valid-');
        file_put_contents($valid, 'valid construction');
        try {
            $_FILES['valid'] = $this->upload($valid);
            $_FILES['nested'] = [
                'name' => ['photo' => 'private.png'], 'type' => ['photo' => 'image/png'],
                'tmp_name' => ['photo' => $valid.'-missing'], 'error' => ['photo' => UPLOAD_ERR_OK], 'size' => ['photo' => 10],
            ];
            $this->assertInstanceOf(Response::class, CaptureHttpRequest::capture());
            $this->assertFileExists($valid);
            $this->assertSame('valid construction', file_get_contents($valid));
        } finally {
            unlink($valid);
        }
    }

    public function test_successful_capture_preserves_form_and_file_inputs(): void
    {
        $valid = tempnam(sys_get_temp_dir(), 'g07-valid-');
        file_put_contents($valid, 'valid construction');
        try {
            $_POST = ['name' => 'Ordinary form'];
            $_FILES['photo'] = $this->upload($valid);
            $request = CaptureHttpRequest::capture();
            $this->assertInstanceOf(Request::class, $request);
            $this->assertSame('Ordinary form', $request->input('name'));
            $this->assertSame($valid, $request->file('photo')->getPathname());
            $this->assertSame(UPLOAD_ERR_OK, $request->file('photo')->getError());
            $this->assertFileExists($valid);
        } finally {
            unlink($valid);
        }
    }

    public function test_php_rejected_upload_remains_a_rejected_file_for_laravel_validation(): void
    {
        $_FILES['photo'] = $this->upload('', UPLOAD_ERR_INI_SIZE);
        $request = CaptureHttpRequest::capture();
        $this->assertInstanceOf(Request::class, $request);
        $this->assertSame(UPLOAD_ERR_INI_SIZE, $request->file('photo')->getError());
        $this->assertFalse($request->file('photo')->isValid());
    }

    public function test_unrelated_capture_failure_preserves_original_exception_identity(): void
    {
        $primary = new LogicException('Unrelated capture failure');
        SymfonyRequest::setFactory(static fn (): SymfonyRequest => throw $primary);
        try {
            CaptureHttpRequest::capture();
            $this->fail('Unrelated exception must propagate');
        } catch (LogicException $exception) {
            $this->assertSame($primary, $exception);
        }
    }
}
