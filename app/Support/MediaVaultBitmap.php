<?php

namespace App\Support;

final class MediaVaultBitmap
{
    private const MAX_PIXELS = 16777216;

    private const MAX_FRAME_PIXELS = 33554432;

    private const MAX_FRAMES = 100;

    /** Complete containers and every frame must decode before any Vault reservation. */
    public static function accepts(string $path, string $mime): bool
    {
        if (! function_exists('imagecreatefromstring') || ! in_array($mime, ['image/png', 'image/gif', 'image/webp', 'image/jpeg'], true) || ! is_file($path)) {
            return false;
        }
        $size = filesize($path);
        if ($size === false || $size < 1 || $size > 10485760) {
            return false;
        }
        $limit = self::memoryLimit();
        if ($limit === null || ! self::available($size * 5 + 16777216, $limit)) {
            return false;
        }
        $dimensions = @getimagesize($path);
        if ($dimensions === false || ($dimensions['mime'] ?? null) !== $mime || ! self::bounded($dimensions[0], $dimensions[1])) {
            return false;
        }
        $cost = $dimensions[0] * $dimensions[1] * 16 + $size * 4 + 16777216;
        if (! self::available($cost + $size, $limit)) {
            return false;
        }
        $bytes = @file_get_contents($path, length: $size + 1);
        if ($bytes === false || strlen($bytes) !== $size) {
            return false;
        }
        $actual = @getimagesizefromstring($bytes);
        if ($actual === false || $actual[0] !== $dimensions[0] || $actual[1] !== $dimensions[1] || ($actual['mime'] ?? null) !== $mime || ! self::available($cost, $limit)) {
            return false;
        }

        return match ($mime) {
            'image/png' => self::png($bytes),
            'image/gif' => self::gif($bytes),
            'image/webp' => function_exists('imagecreatefromwebp') && self::webp($bytes),
            'image/jpeg' => function_exists('imagecreatefromjpeg') && self::jpeg($bytes, $path),
            default => false,
        };
    }

    /** Only -1 is unlimited; malformed or overflowing quantities cannot establish a budget. */
    private static function memoryLimit(): ?int
    {
        $setting = trim((string) ini_get('memory_limit'));
        if ($setting === '-1') {
            return -1;
        }
        if (! preg_match('/^\+?(0x[0-9a-f]+|0b[01]+|0o[0-7]+|0[0-7]*|[1-9][0-9]*)\s*([kmg])?$/iD', $setting, $parts)) {
            return null;
        }
        $digits = strtolower($parts[1]);
        $base = match (substr($digits, 0, 2)) {
            '0x' => 16, '0b' => 2, '0o' => 8,
            default => $digits[0] === '0' ? 8 : 10,
        };
        if (in_array(substr($digits, 0, 2), ['0x', '0b', '0o'], true)) {
            $digits = substr($digits, 2);
        }
        $multiplier = match (strtolower($parts[2] ?? '')) {
            'k' => 1024, 'm' => 1048576, 'g' => 1073741824, default => 1,
        };
        $maximum = intdiv(PHP_INT_MAX, $multiplier);
        $value = 0;
        for ($position = 0; $position < strlen($digits); $position++) {
            $digit = (int) hexdec($digits[$position]);
            if ($digit > $maximum || $value > intdiv($maximum - $digit, $base)) {
                return null;
            }
            $value = $value * $base + $digit;
        }

        return $value > 0 ? $value * $multiplier : null;
    }

    private static function available(int $cost, int $limit): bool
    {
        $usage = memory_get_usage(true);

        return $cost <= 402653184 && $usage >= 0 && ($limit === -1 || ($usage <= $limit && $cost <= $limit - $usage));
    }

    private static function bounded(int $width, int $height): bool
    {
        return $width > 0 && $height > 0 && $width <= 8192 && $height <= 8192 && $width * $height <= self::MAX_PIXELS;
    }

    private static function decodes(string $bytes, int $width, int $height): bool
    {
        $image = @imagecreatefromstring($bytes);

        return $image !== false && imagesx($image) === $width && imagesy($image) === $height;
    }

    private static function chunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.hash('crc32b', $type.$data, true);
    }

    private static function png(string $bytes): bool
    {
        $position = 8;
        $header = '';
        $palette = '';
        $default = '';
        $frame = null;
        $frames = 0;
        $declared = 0;
        $sequence = 0;
        $pixels = 0;
        $seenData = false;
        $closedData = false;
        while ($position + 12 <= strlen($bytes)) {
            $length = unpack('N', substr($bytes, $position, 4))[1];
            if ($length > strlen($bytes) - $position - 12) {
                return false;
            }
            $type = substr($bytes, $position + 4, 4);
            if ($seenData && $type !== 'IDAT') {
                $closedData = true;
            }
            $data = substr($bytes, $position + 8, $length);
            if (! hash_equals(hash('crc32b', $type.$data, true), substr($bytes, $position + 8 + $length, 4))) {
                return false;
            }
            if ($header === '' && ($type !== 'IHDR' || $length !== 13)) {
                return false;
            }
            if ($type === 'IHDR') {
                if ($header !== '') {
                    return false;
                }
                $header = $data;
                [$width, $height] = array_values(unpack('N2', $header));
                $pixels = $width * $height;
            } elseif ($type === 'PLTE' || $type === 'tRNS') {
                if ($seenData) {
                    return false;
                }
                $palette .= self::chunk($type, $data);
            } elseif ($type === 'acTL') {
                if ($declared !== 0 || $seenData || $length !== 8) {
                    return false;
                }
                $declared = unpack('N', $data)[1];
                if ($declared < 1 || $declared > self::MAX_FRAMES) {
                    return false;
                }
            } elseif ($type === 'fcTL') {
                if ($declared === 0 || $length !== 26 || unpack('N', $data)[1] !== $sequence++) {
                    return false;
                }
                if ($frame !== null && ! self::pngFrame($frame['header'], $palette, $frame['data'])) {
                    return false;
                }
                $control = unpack('Nsequence/Nwidth/Nheight/Nx/Ny', $data);
                if (! self::bounded($control['width'], $control['height']) || $width < $control['x'] + $control['width'] || $height < $control['y'] + $control['height'] || ord($data[24]) > 2 || ord($data[25]) > 1) {
                    return false;
                }
                if (! $seenData && ($control['width'] !== $width || $control['height'] !== $height || $control['x'] !== 0 || $control['y'] !== 0)) {
                    return false;
                }
                $pixels += $control['width'] * $control['height'];
                if (++$frames > self::MAX_FRAMES || $pixels > self::MAX_FRAME_PIXELS) {
                    return false;
                }
                $frame = ['header' => pack('NN', $control['width'], $control['height']).substr($header, 8), 'data' => '', 'default' => ! $seenData];
            } elseif ($type === 'IDAT') {
                if ($closedData || ($frame !== null && ! $frame['default'])) {
                    return false;
                }
                $seenData = true;
                $default .= $data;
                if ($frame !== null) {
                    $frame['data'] .= $data;
                }
            } elseif ($type === 'fdAT') {
                if ($frame === null || $frame['default'] || $length < 5 || unpack('N', $data)[1] !== $sequence++) {
                    return false;
                }
                $frame['data'] .= substr($data, 4);
            } elseif ($type === 'IEND') {
                return $length === 0 && $seenData && $frames === $declared
                    && ($frame === null || self::pngFrame($frame['header'], $palette, $frame['data']))
                    && self::pngFrame($header, $palette, $default);
            } elseif (ord($type[0]) >= 65 && ord($type[0]) <= 90) {
                return false;
            }
            $position += $length + 12;
        }

        return false;
    }

    private static function pngFrame(string $header, string $palette, string $data): bool
    {
        $info = unpack('Nwidth/Nheight/Cdepth/Ccolor/Ccompression/Cfilter/Cinterlace', $header);
        $channels = [0 => 1, 2 => 3, 3 => 1, 4 => 2, 6 => 4][$info['color']] ?? 0;
        if ($channels === 0 || ! in_array($info['depth'], [1, 2, 4, 8, 16], true) || $info['compression'] !== 0 || $info['filter'] !== 0 || $info['interlace'] > 1) {
            return false;
        }
        $passes = $info['interlace'] === 0 ? [[0, 0, 1, 1]] : [[0, 0, 8, 8], [4, 0, 8, 8], [0, 4, 4, 8], [2, 0, 4, 4], [0, 2, 2, 4], [1, 0, 2, 2], [0, 1, 1, 2]];
        $rows = [];
        $expected = 0;
        foreach ($passes as [$x, $y, $dx, $dy]) {
            $width = max(0, (int) ceil(($info['width'] - $x) / $dx));
            $height = max(0, (int) ceil(($info['height'] - $y) / $dy));
            if ($width > 0 && $height > 0) {
                $stride = intdiv($width * $channels * $info['depth'] + 7, 8) + 1;
                $rows[] = [$stride, $height];
                $expected += $stride * $height;
            }
        }
        $raw = @gzuncompress($data, $expected + 1);
        if ($raw === false || strlen($raw) !== $expected) {
            return false;
        }
        $offset = 0;
        foreach ($rows as [$stride, $height]) {
            for ($row = 0; $row < $height; $row++) {
                if (ord($raw[$offset]) > 4) {
                    return false;
                }
                $offset += $stride;
            }
        }
        unset($raw);

        return self::decodes("\x89PNG\r\n\x1a\n".self::chunk('IHDR', $header).$palette.self::chunk('IDAT', $data).self::chunk('IEND', ''), $info['width'], $info['height']);
    }

    private static function gif(string $bytes): bool
    {
        $position = 13;
        $packed = ord($bytes[10]);
        $position += ($packed & 128) ? 3 * (1 << (($packed & 7) + 1)) : 0;
        $prefix = substr($bytes, 0, $position);
        $canvas = unpack('vwidth/vheight', substr($bytes, 6, 4));
        $frames = 0;
        $pixels = 0;
        while ($position < strlen($bytes)) {
            $start = $position;
            $marker = ord($bytes[$position++]);
            if ($marker === 59) {
                return $frames > 0;
            }
            if ($marker === 33) {
                if ($position + 1 >= strlen($bytes)) {
                    return false;
                }
                $label = ord($bytes[$position++]);
                $required = [249 => 4, 255 => 11, 1 => 12][$label] ?? null;
                if ($required !== null && ord($bytes[$position]) !== $required) {
                    return false;
                }
                if (self::gifBlocks($bytes, $position) === null) {
                    return false;
                }

                continue;
            }
            if ($marker !== 44 || $position + 9 >= strlen($bytes)) {
                return false;
            }
            $frame = unpack('vx/vy/vwidth/vheight/Cpacked', substr($bytes, $position, 9));
            if (! self::bounded($frame['width'], $frame['height']) || $canvas['width'] < $frame['x'] + $frame['width'] || $canvas['height'] < $frame['y'] + $frame['height']) {
                return false;
            }
            $pixels += $frame['width'] * $frame['height'];
            if (++$frames > self::MAX_FRAMES || $pixels > self::MAX_FRAME_PIXELS) {
                return false;
            }
            $position += 9;
            $position += ($frame['packed'] & 128) ? 3 * (1 << (($frame['packed'] & 7) + 1)) : 0;
            if ($position >= strlen($bytes)) {
                return false;
            }
            $minimum = ord($bytes[$position++]);
            $data = self::gifBlocks($bytes, $position);
            if ($data === null || ! self::gifPixels($data, $minimum, $frame['width'] * $frame['height']) || ! self::decodes($prefix.substr($bytes, $start, $position - $start).';', $frame['width'], $frame['height'])) {
                return false;
            }
        }

        return false;
    }

    private static function gifBlocks(string $bytes, int &$position): ?string
    {
        $data = '';
        while ($position < strlen($bytes)) {
            $length = ord($bytes[$position++]);
            if ($length === 0) {
                return $data;
            }
            if ($length > strlen($bytes) - $position) {
                return null;
            }
            $data .= substr($bytes, $position, $length);
            $position += $length;
        }

        return null;
    }

    /** Validate LZW termination and exact output length; GD alone tolerates missing pixels. */
    private static function gifPixels(string $data, int $minimum, int $expected): bool
    {
        if ($minimum < 2 || $minimum > 8 || $data === '') {
            return false;
        }
        $clear = 1 << $minimum;
        $end = $clear + 1;
        $size = $minimum + 1;
        $next = $end + 1;
        $lengths = array_fill(0, $clear, 1);
        $previous = null;
        $bits = 0;
        $buffer = 0;
        $position = 0;
        $pixels = 0;
        $started = false;
        while ($position < strlen($data) || $bits >= $size) {
            while ($bits < $size && $position < strlen($data)) {
                $buffer |= ord($data[$position++]) << $bits;
                $bits += 8;
            }
            if ($bits < $size) {
                return false;
            }
            $code = $buffer & ((1 << $size) - 1);
            $buffer >>= $size;
            $bits -= $size;
            if (! $started && $code !== $clear) {
                return false;
            }
            $started = true;
            if ($code === $clear) {
                $size = $minimum + 1;
                $next = $end + 1;
                $lengths = array_fill(0, $clear, 1);
                $previous = null;

                continue;
            }
            if ($code === $end) {
                return $pixels === $expected;
            }
            $length = $code < $next ? ($lengths[$code] ?? 0) : (($code === $next && $previous !== null) ? $previous + 1 : 0);
            if ($length === 0 || ($pixels += $length) > $expected) {
                return false;
            }
            if ($previous !== null && $next < 4096) {
                $lengths[$next++] = $previous + 1;
                if ($next === (1 << $size) && $size < 12) {
                    $size++;
                }
            }
            $previous = $length;
        }

        return false;
    }

    private static function webp(string $bytes): bool
    {
        if (substr($bytes, 0, 4) !== 'RIFF' || substr($bytes, 8, 4) !== 'WEBP') {
            return false;
        }
        $end = unpack('V', substr($bytes, 4, 4))[1] + 8;
        if ($end > strlen($bytes)) {
            return false;
        }
        $position = 12;
        $frames = 0;
        $pixels = 0;
        $animated = false;
        $animationHeader = false;
        $extendedHeader = false;
        while ($position + 8 <= $end) {
            $type = substr($bytes, $position, 4);
            $length = unpack('V', substr($bytes, $position + 4, 4))[1];
            if ($length > $end - $position - 8) {
                return false;
            }
            $data = substr($bytes, $position + 8, $length);
            if ($type === 'VP8X') {
                if ($extendedHeader || $position !== 12 || $length !== 10 || (ord($data[0]) & 193) !== 0 || substr($data, 1, 3) !== "\0\0\0") {
                    return false;
                }
                $extendedHeader = true;
                $animated = (ord($data[0]) & 2) !== 0;
                $width = self::little24(substr($data, 4, 3)) + 1;
                $height = self::little24(substr($data, 7, 3)) + 1;
            }
            if ($type === 'ANIM') {
                if (! $animated || $animationHeader || $frames !== 0 || $length !== 6) {
                    return false;
                }
                $animationHeader = true;
            }
            if ($animated && ($type === 'VP8 ' || $type === 'VP8L' || $type === 'ALPH')) {
                return false;
            }
            if ($type === 'ANMF') {
                if (! $animated || ! $animationHeader || ! isset($width, $height) || $length < 24 || (ord($data[15]) & 252) !== 0) {
                    return false;
                }
                $frameWidth = self::little24(substr($data, 6, 3)) + 1;
                $frameHeight = self::little24(substr($data, 9, 3)) + 1;
                $pixels += $frameWidth * $frameHeight;
                if (! self::bounded($frameWidth, $frameHeight) || self::little24(substr($data, 0, 3)) * 2 + $frameWidth > $width || self::little24(substr($data, 3, 3)) * 2 + $frameHeight > $height || ++$frames > self::MAX_FRAMES || $pixels > self::MAX_FRAME_PIXELS) {
                    return false;
                }
                $frame = substr($data, 16);
                if (substr($frame, 0, 4) === 'ALPH') {
                    $extended = "\x10\0\0\0".substr(pack('V', $frameWidth - 1), 0, 3).substr(pack('V', $frameHeight - 1), 0, 3);
                    $frame = 'VP8X'.pack('V', 10).$extended.$frame;
                }
                if (! self::webpFrame($frame, $frameWidth, $frameHeight)) {
                    return false;
                }
            }
            $position += 8 + $length + ($length % 2);
        }
        if ($position !== $end) {
            return false;
        }

        return $animated ? $frames > 0 : self::webpFrame(substr($bytes, 12, $end - 12), ...array_slice(getimagesizefromstring($bytes), 0, 2));
    }

    private static function little24(string $bytes): int
    {
        return unpack('V', $bytes."\0")[1];
    }

    private static function webpFrame(string $chunks, int $width, int $height): bool
    {
        $position = 0;
        $images = 0;
        $encodedDimensions = false;
        while ($position + 8 <= strlen($chunks)) {
            $type = substr($chunks, $position, 4);
            $length = unpack('V', substr($chunks, $position + 4, 4))[1];
            if ($length > strlen($chunks) - $position - 8) {
                return false;
            }
            if ($type === 'VP8 ' || $type === 'VP8L') {
                $images++;
                $imageChunk = substr($chunks, $position, 8 + $length + ($length % 2));
                $encodedDimensions = @getimagesizefromstring('RIFF'.pack('V', strlen($imageChunk) + 4).'WEBP'.$imageChunk);
            }
            $position += 8 + $length + ($length % 2);
        }

        return $position === strlen($chunks) && $images === 1 && $encodedDimensions !== false
            && $encodedDimensions[0] === $width && $encodedDimensions[1] === $height
            && self::decodes('RIFF'.pack('V', strlen($chunks) + 4).'WEBP'.$chunks, $width, $height);
    }

    private static function jpeg(string $bytes, string $path): bool
    {
        $position = 2;
        $scans = 0;
        $entropy = false;
        $frameSeen = false;
        while ($position < strlen($bytes)) {
            if (ord($bytes[$position++]) !== 255) {
                return false;
            }
            while ($position < strlen($bytes) && ord($bytes[$position]) === 255) {
                $position++;
            }
            if ($position >= strlen($bytes)) {
                return false;
            }
            $marker = ord($bytes[$position++]);
            if ($marker === 217) {
                if ($scans === 0 || ! $entropy) {
                    return false;
                }
                $previous = ini_set('gd.jpeg_ignore_warning', '0');
                try {
                    return @imagecreatefromjpeg($path) !== false;
                } finally {
                    if ($previous !== false) {
                        ini_set('gd.jpeg_ignore_warning', $previous);
                    }
                }
            }
            if ($marker === 0 || $marker === 216 || $position + 2 > strlen($bytes)) {
                return false;
            }
            $length = unpack('n', substr($bytes, $position, 2))[1];
            if ($length < 2 || $length > strlen($bytes) - $position) {
                return false;
            }
            if ($marker >= 192 && $marker <= 207 && ! in_array($marker, [196, 200, 204], true)) {
                if ($frameSeen || $length < 8) {
                    return false;
                }
                $height = unpack('n', substr($bytes, $position + 3, 2))[1];
                $width = unpack('n', substr($bytes, $position + 5, 2))[1];
                if (! self::bounded($width, $height)) {
                    return false;
                }
                $frameSeen = true;
            }
            $position += $length;
            if ($marker === 218) {
                if (++$scans > 1000) {
                    return false;
                }
                while ($position < strlen($bytes)) {
                    if (ord($bytes[$position]) !== 255) {
                        $entropy = true;
                        $position++;
                    } elseif ($position + 1 < strlen($bytes) && (ord($bytes[$position + 1]) === 0 || (ord($bytes[$position + 1]) >= 208 && ord($bytes[$position + 1]) <= 215))) {
                        $position += 2;
                    } else {
                        break;
                    }
                }
            }
        }

        return false;
    }
}
