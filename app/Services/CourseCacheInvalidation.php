<?php

namespace App\Services;

use App\Support\NativeMutationBoundary;
use App\Support\PublicCacheDependencies;
use LogicException;
use Throwable;

final class CourseCacheInvalidation
{
    public function __construct(private readonly CourseMutation $mutation) {}

    /** @return array{completed: int, pending: bool, error: ?string} */
    public function flush(bool|string $blog = false): array
    {
        if (NativeMutationBoundary::active()) {
            throw new LogicException('Public cache effects must wait for the entire caller root disposition.');
        }
        try {
            $receipts = $this->mutation->pendingCacheReceipts($blog);
            if ($receipts === []) {
                return ['completed' => 0, 'pending' => false, 'error' => null];
            }
            foreach (PublicCacheDependencies::cms() as $key) {
                if (! cache()->forget($key) && cache()->has($key)) {
                    return ['completed' => 0, 'pending' => true, 'error' => 'Cache deletion was not acknowledged.'];
                }
            }
            $this->mutation->acknowledgeCache($receipts, $blog);

            return ['completed' => count($receipts), 'pending' => false, 'error' => null];
        } catch (Throwable $exception) {
            return ['completed' => 0, 'pending' => true, 'error' => $exception::class.': '.$exception->getMessage()];
        }
    }
}
