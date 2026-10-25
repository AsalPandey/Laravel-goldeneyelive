<?php

namespace Tests\VaultMemory {
    /** Virtual observations under a generous real process limit; no actual memory pressure. */
    final class BudgetProbe
    {
        public static bool $enabled = false;

        public static string $path = '';

        public static string $limit = '512M';

        public static int $usage = 2097152;

        public static ?int $afterCopy = null;

        public static int|false|null $size = null;

        public static bool $preventCopy = false;

        public static bool $preventDecode = false;

        public static bool $readFails = false;

        public static ?string $missingCodec = null;

        /** @var list<string> */
        public static array $events = [];

        public static function allocation(string $operation): void
        {
            if (! self::$enabled) {
                return;
            }
            self::$events[] = $operation;
            if (($operation === 'copy' && self::$preventCopy) || ($operation !== 'copy' && self::$preventDecode)) {
                throw new \RuntimeException('Resource qualification did not precede '.$operation);
            }
        }
    }
}

namespace App\Support {
    use Tests\VaultMemory\BudgetProbe;

    function ini_get(string $option): string|false
    {
        if (BudgetProbe::$enabled && $option === 'memory_limit') {
            BudgetProbe::$events[] = 'limit';

            return BudgetProbe::$limit;
        }

        return \ini_get($option);
    }

    function memory_get_usage(bool $real_usage = false): int
    {
        if (BudgetProbe::$enabled) {
            BudgetProbe::$events[] = 'usage';

            return BudgetProbe::$usage;
        }

        return \memory_get_usage($real_usage);
    }

    function filesize(string $filename): int|false
    {
        if (BudgetProbe::$enabled && $filename === BudgetProbe::$path && BudgetProbe::$size !== null) {
            return BudgetProbe::$size;
        }

        return \filesize($filename);
    }

    function function_exists(string $function): bool
    {
        return ! (BudgetProbe::$enabled && $function === BudgetProbe::$missingCodec) && \function_exists($function);
    }

    function getimagesize(string $filename): array|false
    {
        if (BudgetProbe::$enabled && $filename === BudgetProbe::$path) {
            BudgetProbe::$events[] = 'header';
        }

        return \getimagesize($filename);
    }

    function file_get_contents(string $filename, bool $use_include_path = false, mixed $context = null, int $offset = 0, ?int $length = null): string|false
    {
        $target = BudgetProbe::$enabled && $filename === BudgetProbe::$path;
        if ($target) {
            BudgetProbe::allocation('copy');
            if (BudgetProbe::$readFails) {
                return false;
            }
        }
        $bytes = \file_get_contents($filename, $use_include_path, $context, $offset, $length);
        if ($target && $bytes !== false) {
            BudgetProbe::$usage = BudgetProbe::$afterCopy ?? BudgetProbe::$usage + strlen($bytes);
        }

        return $bytes;
    }

    function imagecreatefromstring(string $bytes): \GdImage|false
    {
        BudgetProbe::allocation('decode');

        return \imagecreatefromstring($bytes);
    }

    function imagecreatefromjpeg(string $filename): \GdImage|false
    {
        BudgetProbe::allocation('decode');

        return \imagecreatefromjpeg($filename);
    }

    function gzuncompress(string $data, int $max_length = 0): string|false
    {
        BudgetProbe::allocation('inflate');

        return \gzuncompress($data, $max_length);
    }
}
