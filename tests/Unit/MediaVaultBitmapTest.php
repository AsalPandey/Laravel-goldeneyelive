<?php

namespace Tests\Unit;

use App\Support\MediaVaultBitmap;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

final class MediaVaultBitmapTest extends TestCase
{
    /** @return iterable<string, array{string, string}> */
    public static function formats(): iterable
    {
        yield 'PNG interlaced' => ['png', 'image/png'];
        yield 'GIF full dictionary' => ['gif', 'image/gif'];
        yield 'JPEG progressive' => ['jpeg', 'image/jpeg'];
        yield 'WebP lossless' => ['webp', 'image/webp'];
    }

    #[DataProvider('formats')]
    public function test_complete_nontrivial_codec_output_and_truncated_ending(string $format, string $mime): void
    {
        $image = imagecreatetruecolor(128, 128);
        for ($y = 0; $y < 128; $y++) {
            for ($x = 0; $x < 128; $x++) {
                imagesetpixel($image, $x, $y, (($x * 7919 + $y * 65537) % 16777216));
            }
        }
        imageinterlace($image, true);
        $path = tempnam(sys_get_temp_dir(), 'ge-bitmap-unit-');
        try {
            match ($format) {
                'png' => imagepng($image, $path),
                'gif' => imagegif($image, $path),
                'jpeg' => imagejpeg($image, $path),
                'webp' => imagewebp($image, $path, IMG_WEBP_LOSSLESS),
            };
            $bytes = file_get_contents($path);
            $setting = ini_get('gd.jpeg_ignore_warning');
            $this->assertTrue(MediaVaultBitmap::accepts($path, $mime));
            $this->assertSame($bytes, file_get_contents($path));
            $this->assertSame($setting, ini_get('gd.jpeg_ignore_warning'));
            file_put_contents($path, substr($bytes, 0, -2));
            $this->assertFalse(MediaVaultBitmap::accepts($path, $mime));
            $this->assertSame($setting, ini_get('gd.jpeg_ignore_warning'));
        } finally {
            unlink($path);
        }
    }

    public function test_low_remaining_memory_rejects_before_decoding_without_changing_the_limit(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'ge-bitmap-memory-');
        $image = imagecreatetruecolor(1, 1);
        imagepng($image, $path);
        $previous = ini_get('memory_limit');
        $limit = (string) (memory_get_usage(true) + 8388608);
        try {
            ini_set('memory_limit', $limit);
            $this->assertFalse(MediaVaultBitmap::accepts($path, 'image/png'));
            $this->assertSame($limit, ini_get('memory_limit'));
        } finally {
            ini_set('memory_limit', $previous);
            unlink($path);
        }
    }

    public function test_animation_container_requires_its_animation_header_and_valid_frame_flags(): void
    {
        $still = base64_decode('UklGRjoAAABXRUJQVlA4IC4AAADwAQCdASoCAAIAAUAmJaACdLoB+AAEgwAA/vAb3/89M15g/yc/+Uq8Fjc3wAAA');
        $extended = 'VP8X'.pack('V', 10)."\x02\0\0\0\x01\0\0\x01\0\0";
        $animation = 'ANIM'.pack('V', 6).str_repeat("\0", 6);
        $frameHeader = str_repeat("\0", 6)."\x01\0\0\x01\0\0\x0a\0\0\0";
        $frame = 'ANMF'.pack('V', 16 + strlen($still) - 12).$frameHeader.substr($still, 12);
        $path = tempnam(sys_get_temp_dir(), 'ge-bitmap-animation-');
        try {
            $body = 'WEBP'.$extended.$animation.$frame;
            file_put_contents($path, 'RIFF'.pack('V', strlen($body)).$body);
            $this->assertTrue(MediaVaultBitmap::accepts($path, 'image/webp'));
            $body = 'WEBP'.$extended.$frame;
            file_put_contents($path, 'RIFF'.pack('V', strlen($body)).$body);
            $this->assertFalse(MediaVaultBitmap::accepts($path, 'image/webp'));
            $frame[23] = "\x80";
            $body = 'WEBP'.$extended.$animation.$frame;
            file_put_contents($path, 'RIFF'.pack('V', strlen($body)).$body);
            $this->assertFalse(MediaVaultBitmap::accepts($path, 'image/webp'));
        } finally {
            unlink($path);
        }
    }

    /** @return iterable<string, array{bool}> */
    public static function webpContainers(): iterable
    {
        yield 'still extended canvas' => [false];
        yield 'animated frame canvas' => [true];
    }

    #[DataProvider('webpContainers')]
    public function test_encoded_webp_dimensions_are_checked_before_the_pixel_decoder(bool $animated): void
    {
        $still = base64_decode('UklGRjoAAABXRUJQVlA4IC4AAADwAQCdASoCAAIAAUAmJaACdLoB+AAEgwAA/vAb3/89M15g/yc/+Uq8Fjc3wAAA');
        $extended = 'VP8X'.pack('V', 10).($animated ? "\x02" : "\0").str_repeat("\0", 9);
        $payload = substr($still, 12);
        if ($animated) {
            $payload = 'ANIM'.pack('V', 6).str_repeat("\0", 6).'ANMF'.pack('V', 16 + strlen($payload)).str_repeat("\0", 16).$payload;
        }
        $body = 'WEBP'.$extended.$payload;
        $this->assertRejectedBeforeDecoder('RIFF'.pack('V', strlen($body)).$body, 'image/webp');
    }

    public function test_a_second_jpeg_frame_header_rejects_before_the_pixel_decoder(): void
    {
        $image = imagecreatetruecolor(2, 2);
        ob_start();
        imagejpeg($image);
        $bytes = ob_get_clean();
        $start = strpos($bytes, "\xff\xc0");
        $length = 2 + unpack('n', substr($bytes, $start + 2, 2))[1];
        $frame = substr($bytes, $start, $length);
        $frame = substr_replace($frame, pack('nn', 32767, 32767), 5, 4);
        $this->assertRejectedBeforeDecoder(substr($bytes, 0, $start + $length).$frame.substr($bytes, $start + $length), 'image/jpeg');
    }

    private function assertRejectedBeforeDecoder(string $bytes, string $mime): void
    {
        $script = <<<'PHP'
namespace App\Support;
function imagecreatefromstring(string $bytes): never { throw new \RuntimeException('Pixel decoder reached before dimension rejection.'); }
function imagecreatefromjpeg(string $path): never { throw new \RuntimeException('Pixel decoder reached before frame-header rejection.'); }
require $argv[1];
$path=tempnam(sys_get_temp_dir(),'ge-bitmap-predecode-');
try {
    file_put_contents($path,stream_get_contents(STDIN));
    if (MediaVaultBitmap::accepts($path,$argv[2])) { exit(2); }
    echo 'rejected before pixel decode';
} finally { unlink($path); }
PHP;
        $process = new Process([PHP_BINARY, ...(PHP_OS_FAMILY === 'Windows' ? ['-d', 'extension=gd'] : []), '-r', $script, dirname(__DIR__, 2).'/app/Support/MediaVaultBitmap.php', $mime]);
        $process->setInput($bytes);
        $process->setTimeout(10);
        $process->run();
        $this->assertTrue($process->isSuccessful(), $process->getErrorOutput());
        $this->assertSame('rejected before pixel decode', $process->getOutput());
    }
}
