<?php

namespace App\Traits;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Services\ManagedCourseMedia;
use App\Support\ReleaseContainment;
use App\Support\TracksUploadTransactionContinuity;
use App\Support\UploadTransactionSafety;
use Closure;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Throwable;

trait InteractsWithAssets
{
    protected function managedLibrarySelection(?string $path, string $field = 'image'): ?string
    {
        if ($path !== null) {
            $path = ltrim(str_replace('\\', '/', trim($path)), '/');
        }
        if (config('goldeneye.phase_iv_media_vault') !== true || $path === null || ! str_starts_with($path, 'cms-managed/')) {
            return null;
        }
        $asset = app(ManagedCourseMedia::class)->vaultSelection($path);
        if ($asset === null) {
            throw ValidationException::withMessages([$field => 'This image is no longer available in the media library. Reload and choose another image.']);
        }

        return $asset;
    }

    /** @var array<string, true> */
    private array $ownedUploads = [];

    /**
     * Protected assets that should never be deleted from the server.
     */
    protected array $protectedAssets = [
        'carousel-1.jpg', 'carousel-1.png', 'carousel-2.jpg', 'carousel-2.png',
        'logo.png', 'favicon.ico', 'placeholder.jpg', 'default.jpg', 'user.png',
        'team-1.jpg', 'team-2.jpg', 'team-3.jpg', 'team-4.jpg',
        'testimonial-1.jpg', 'testimonial-2.jpg', 'testimonial-3.jpg', 'testimonial-4.jpg',
        'cat-1.jpg', 'cat-2.jpg', 'cat-3.jpg', 'cat-4.jpg',
        'premium.png', 'about.jpg', 'founder.jpg', 'message-chairperson.jpg',
    ];

    /**
     * High-level handler for model images in controllers.
     * Supports both file uploads and manual paths from the vault.
     */
    protected function handleAssetUpload($request, string $fieldName, string $directory, ?string $oldPath = null): ?string
    {
        if ($request->hasFile($fieldName)) {
            return $this->uploadAsset($request->file($fieldName), $directory, null, $fieldName);
        }

        if ($request->filled($fieldName.'_path')) {
            $manualPath = $request->input($fieldName.'_path');
            $cleanPath = $this->normalizePublicAssetPath($manualPath);

            if ($cleanPath && File::exists(public_path($cleanPath))) {
                return $cleanPath;
            }

            // If it doesn't exist, we fallback to old path or null to avoid broken links
            return $oldPath;
        }

        return $oldPath;
    }

    /**
     * Resolve an editable asset using one consistent precedence:
     * upload, explicit removal, selected Media Vault path, existing value.
     */
    protected function resolveAssetUpdate(
        $request,
        string $fieldName,
        string $directory,
        ?string $oldPath = null,
        ?string $removeField = null,
    ): ?string {
        if (! $request->hasFile($fieldName) && $removeField && $request->boolean($removeField)) {
            return null;
        }

        return $this->handleAssetUpload($request, $fieldName, $directory, $oldPath);
    }

    /**
     * Handle file upload and return the relative path.
     */
    protected function uploadAsset($file, string $directory = 'site/img', ?string $oldPath = null, ?string $fieldName = null): string
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        $owner = DB::connection();
        $path = public_path($directory);

        if (! File::isDirectory($path)) {
            $created = File::makeDirectory($path, 0755, true, true);
            if (! $created && ! File::isDirectory($path)) {
                Log::error('Asset upload directory could not be created.', [
                    'directory' => $directory,
                    'path' => $path,
                    'field' => $fieldName ?? 'photo',
                ]);

                throw ValidationException::withMessages([
                    $fieldName ?? 'photo' => 'Unable to save the uploaded image to the server disk. Please check directory permissions or select an image from the Media Vault.',
                ]);
            }
        }

        try {
            for ($attempt = 0; $attempt < 16; $attempt++) {
                $safeName = time().'_'.Str::random(5).'.'.$file->extension();
                $relativePath = trim($directory, '/').'/'.$safeName;
                $reservation = @fopen($path.DIRECTORY_SEPARATOR.$safeName, 'x');
                if ($reservation !== false) {
                    fclose($reservation);
                    $this->ownedUploads[$relativePath] = true;
                    break;
                }
                if (! File::exists($path.DIRECTORY_SEPARATOR.$safeName)) {
                    throw new FileException('Unable to reserve an exclusive upload filename.');
                }
            }
            if ($reservation === false) {
                throw new FileException('Unable to reserve an exclusive upload filename.');
            }
            $file->move($path, $safeName);
        } catch (Throwable $e) {
            $this->compensateUploadedAssets(isset($relativePath) ? [$relativePath] : []);
            if (! $e instanceof FileException) {
                throw $e;
            }
            Log::error('Asset upload failed due to filesystem error.', [
                'directory' => $directory,
                'path' => $path,
                'field' => $fieldName ?? 'photo',
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            throw ValidationException::withMessages([
                $fieldName ?? 'photo' => 'Unable to save the uploaded image to the server disk. Please check directory permissions or select an image from the Media Vault.',
            ]);
        }

        if ($oldPath) {
            $this->deleteAsset($oldPath, $owner);
        }

        return trim($directory, '/').'/'.$safeName;
    }

    /**
     * Delete an asset from the server if it's not protected.
     */
    protected function deleteAsset(?string $path, ?Connection $owner = null): bool
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        $owner ??= DB::connection();
        $cleanPath = $this->normalizePublicAssetPath($path);

        if (! $cleanPath || $this->isProtectedAsset($cleanPath) || ! $this->isRuntimeUploadedAsset($cleanPath)) {
            return false;
        }

        $fullPath = public_path($cleanPath);
        $publicRoot = realpath(public_path());
        $realPath = realpath($fullPath);

        if (! $publicRoot || ! $realPath || ! str_starts_with(strtolower($realPath), strtolower($publicRoot.DIRECTORY_SEPARATOR))) {
            return false;
        }

        if (File::exists($fullPath)) {
            $pdo = $owner->getPdo();
            $generation = $pdo instanceof TracksUploadTransactionContinuity ? $pdo->nativeTransactionGeneration() : null;
            if ($owner->transactionLevel() > 0) {
                $this->afterAssetCommit($owner, fn (): bool => $this->deleteAsset($cleanPath, $owner));

                return true;
            }

            if ($owner->getPdo()->inTransaction()) {
                return false;
            }

            // Check if ANY other model or setting is still using this exact path
            if ($this->isAssetInUse($cleanPath, $owner)) {
                return false;
            }

            if ($owner->getRawPdo() !== $pdo || ($generation !== null && $pdo->nativeTransactionGeneration() !== $generation)) {
                return false;
            }

            if ($owner->transactionLevel() > 0) {
                $this->afterAssetCommit($owner, fn (): bool => $this->deleteAsset($cleanPath, $owner));

                return true;
            }
            if ($owner->getPdo()->inTransaction()) {
                return false;
            }

            return $this->deleteAssetFile($cleanPath);
        }

        return false;
    }

    /**
     * Only files exclusively reserved by this controller may bypass reference queries.
     *
     * @param  list<string|null>  $paths
     */
    protected function compensateUploadedAssets(array $paths, ?Connection $owner = null): void
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        foreach ($paths as $path) {
            if (! $path || ! isset($this->ownedUploads[$path])) {
                continue;
            }
            try {
                if (! $this->hasConnectedPeerAssetReference($path, $owner)) {
                    $this->deleteAssetFile($path);
                }
            } catch (Throwable $exception) {
                $this->reportAssetCleanupFailure('Failed-upload compensation failed.', [
                    'asset' => $path, 'exception' => $exception::class, 'message' => $exception->getMessage(),
                ]);
            } finally {
                unset($this->ownedUploads[$path]);
            }
        }
    }

    /**
     * Use Laravel's explicit commit boundary so a committing listener cannot discard
     * transaction bookkeeping before rollback. Nested uploads follow outer rollback.
     *
     * @param  Closure(Connection): mixed  $callback
     * @param  list<string|null>  $paths
     */
    protected function persistWithUploadedAssets(Closure $callback, array $paths, ?Connection $owner = null): mixed
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        $started = false;
        $committing = false;
        $root = null;
        $attempt = null;
        try {
            $connection = $owner ?? DB::connection();
            $startingLevel = $connection->transactionLevel();
            $safety = app(UploadTransactionSafety::class);
            $attempt = $safety->beginAttempt($connection);
            try {
                $attempt->begin();
            } finally {
                $attempt->restoreDispatcher();
            }
            $attempt->completedBeginning();
            $started = true;
            $root = $attempt->root;
            $connection->afterRollBack($safety->compensationCallback(function () use ($paths, $safety, $root, $connection): void {
                $safety->protectRollback($connection, $root);
                if (! $safety->mustRetain($root)) {
                    $this->compensateUploadedAssets($paths, $connection);
                } else {
                    $this->reportAssetCleanupFailure('Commit outcome uncertain; uploads retained for reconciliation.', [
                        'assets' => $paths, 'connection' => $root->connection,
                    ]);
                    foreach ($paths as $path) {
                        unset($this->ownedUploads[$path]);
                    }
                }
            }, $attempt));
            $connection->afterCommit(function () use ($paths): void {
                foreach ($paths as $path) {
                    unset($this->ownedUploads[$path]);
                }
            });
            $result = $callback($connection);
            $attempt->confirmCommitOwnership();
            $committing = true;
            $safety->committing($connection);
            $attempt->commit();

            return $result;
        } catch (Throwable $exception) {
            if ($attempt === null) {
                foreach ($paths as $path) {
                    unset($this->ownedUploads[$path]);
                }
                $this->reportAssetCleanupFailure('Transaction setup outcome uncertain; uploads retained for reconciliation.', [
                    'assets' => $paths, 'primary_exception' => $exception::class,
                ]);

                throw $exception;
            }
            $root ??= $attempt->root;
            $provenRollback = $attempt->rollbackOriginal();
            $rollbackFailed = false;
            if ($provenRollback && ! $started) {
                $attempt->restoreBeginningSafety();
            } elseif ($provenRollback && $attempt->mayCompensateAfterRollback() && $committing && $startingLevel === 0 && ! $attempt->requiresBeginningRetention()) {
                $safety->confirmedRollback($root);
            } elseif (! $provenRollback && $root !== null) {
                $safety->uncertain($root);
            }
            if ($attempt->mayRollbackConnection() && ($connection->transactionLevel() > $startingLevel || ($startingLevel === 0 && ! $started && $attempt->observed))) {
                try {
                    if ($connection->transactionLevel() > $startingLevel) {
                        $attempt->rollbackPending();
                    } else {
                        $attempt->rollbackUntrackedReplacement();
                    }
                    if ($provenRollback && $attempt->mayCompensateAfterRollback() && $root !== null && ! $safety->mustRetain($root)) {
                        $this->compensateUploadedAssets($paths, $connection);
                    }
                } catch (Throwable $rollbackFailure) {
                    $rollbackFailed = true;
                    $this->reportAssetCleanupFailure('Asset persistence rollback failed; uploads retained for reconciliation.', [
                        'exception' => $rollbackFailure::class, 'message' => $rollbackFailure->getMessage(),
                        'primary_exception' => $exception::class,
                    ]);
                }
            } elseif (! $started && $provenRollback && $attempt->mayCompensateAfterRollback() && $root !== null && ! $safety->mustRetain($root)) {
                $this->compensateUploadedAssets($paths, $connection);
            }
            if ($attempt->requiresBeginningRetention() || ($attempt->observed && (! $provenRollback || $rollbackFailed || (! $started && $root !== null && $safety->mustRetain($root))))) {
                $ownedPaths = false;
                foreach ($paths as $path) {
                    $ownedPaths = $ownedPaths || isset($this->ownedUploads[$path]);
                    unset($this->ownedUploads[$path]);
                }
                if ($ownedPaths && ! $rollbackFailed) {
                    $this->reportAssetCleanupFailure($attempt->mayCompensateAfterRollback()
                        ? 'Transaction begin outcome uncertain; uploads retained for reconciliation.'
                        : ($attempt->commitOwnershipWasLost()
                            ? 'Transaction ownership may have changed; uploads retained for reconciliation.'
                            : 'Rollback callbacks may have created new work; uploads retained for reconciliation.'), [
                                'assets' => $paths, 'primary_exception' => $exception::class,
                                'rollback_callback_state_changed' => $attempt->rollbackCallbacksChangedTransactionState(),
                                'rollback_callback_exception' => $attempt->failure === null ? null : $attempt->failure::class,
                            ]);
                }
            }
            throw $exception;
        } finally {
            $attempt?->restoreDispatcher();
            $attempt?->release();
        }
    }

    /** Diagnostics must not replace the primary error inside compensation. */
    private function reportAssetCleanupFailure(string $message, array $context): void
    {
        try {
            Log::warning($message, $context);
        } catch (Throwable $loggingFailure) {
            try {
                error_log($message.' Logging failure: '.$loggingFailure->getMessage());
            } catch (Throwable) {
                // Diagnostics must never displace the primary persistence exception.
            }
        }
    }

    /** File deletion diagnostics begin only after ownership/retention guards pass. */
    private function deleteAssetFile(string $path): bool
    {
        $fullPath = public_path($path);
        if (! File::exists($fullPath)) {
            return false;
        }
        try {
            $deleted = File::delete($fullPath);
        } catch (FileException|\ErrorException $exception) {
            Log::warning('Asset filesystem deletion failed.', [
                'asset' => $path, 'exception' => $exception::class, 'message' => $exception->getMessage(),
            ]);

            return false;
        }
        if (! $deleted) {
            Log::warning('Asset filesystem deletion failed.', ['asset' => $path, 'result' => false]);
        }

        return $deleted;
    }

    /**
     * Alias for deleteAsset for clearer model destruction intent.
     */
    protected function secureAssetDeletion(?string $path, ?Connection $owner = null): bool
    {
        return $this->deleteAsset($path, $owner);
    }

    /** Capture native identity before deletion hooks can replace the database. */
    protected function destroyWithAsset(Model $model, ?string $path): void
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        $owner = $model->getConnection();
        $pdo = $owner->getPdo();
        $level = $owner->transactionLevel();
        $generation = $pdo instanceof TracksUploadTransactionContinuity ? $pdo->nativeTransactionGeneration() : null;
        $model->delete();
        if ($owner->getRawPdo() !== $pdo) {
            return;
        }
        if ($generation !== null && $pdo->nativeTransactionGeneration() !== $generation) {
            $completedModelRoot = $level === 0 && $owner->transactionLevel() === 0
                && ! $pdo->inTransaction() && $pdo->nativeTransactionGeneration() === $generation + 2;
            if (! $completedModelRoot) {
                return;
            }
        }
        $this->secureAssetDeletion($path, $owner);
    }

    /**
     * Delete a replaced asset after the owning database record has been updated.
     */
    protected function deleteReplacedAsset(?string $oldPath, ?string $newPath, ?Connection $owner = null): bool
    {
        if (! $oldPath || $oldPath === $newPath) {
            return false;
        }

        return $this->secureAssetDeletion($oldPath, $owner);
    }

    /** Reference checks must use the database whose durable mutation owns the deletion. */
    protected function afterAssetCommit(Connection $connection, Closure $callback): void
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        app(UploadTransactionSafety::class)->bindCallbacksToConnection($connection);
        $pdo = $connection->getPdo();
        $generation = $pdo instanceof TracksUploadTransactionContinuity ? $pdo->nativeTransactionGeneration() : null;
        $deferred = $connection->transactionLevel() > 0;
        $connection->afterCommit(function () use ($connection, $callback, $pdo, $generation, $deferred): mixed {
            if ($connection->getRawPdo() !== $pdo || ($generation !== null && $pdo->nativeTransactionGeneration() !== $generation + (int) $deferred)) {
                return null;
            }

            return DB::usingConnection($connection->getName(), $callback);
        });
    }

    /**
     * Comprehensive check across all database tables to see if a path is still referenced.
     */
    protected function isAssetInUse(string $path, ?Connection $owner = null): bool
    {
        $owner ??= DB::connection();
        $relativePath = $this->normalizePublicAssetPath($path);

        if (! $relativePath) {
            return true;
        }

        if ($this->hasConnectedPeerAssetReference($relativePath, $owner)) {
            return true;
        }

        // 1. Direct Column Checks (Performance Optimized)
        if (SiteSetting::on($owner->getName())->where('value', $relativePath)->exists()) {
            return true;
        }

        if (Course::on($owner->getName())->where('photo', $relativePath)->exists()) {
            return true;
        }

        if (Teacher::on($owner->getName())->where('photo', $relativePath)->exists()) {
            return true;
        }

        if (Testimonial::on($owner->getName())->where('photo', $relativePath)->exists()) {
            return true;
        }

        if (BlogPost::on($owner->getName())->where('image', $relativePath)->exists()) {
            return true;
        }

        if (Notice::on($owner->getName())->where('image', $relativePath)->exists()) {
            return true;
        }

        if (CourseCategory::on($owner->getName())->where('image', $relativePath)->exists()) {
            return true;
        }

        // 2. Rich Text Field Scanning (Security: Prevent breaking embedded images)
        $richTextFields = [
            Course::class => ['description', 'course_outline'],
            BlogPost::class => ['content'],
            FAQ::class => ['answer'],
            Notice::class => ['subtitle'],
            Teacher::class => ['bio'],
            CourseCategory::class => ['description'],
            SiteSetting::class => ['value'],
        ];

        foreach ($richTextFields as $model => $fields) {
            foreach ($fields as $field) {
                // Use where(field, like, %path%) for efficient partial matching in HTML
                if ($model::on($owner->getName())->where($field, 'like', "%{$relativePath}%")->exists()) {
                    return true;
                }
            }
        }

        return false;
    }

    /** Already-open databases share public bytes; their references also veto deletion. */
    private function hasConnectedPeerAssetReference(string $path, ?Connection $owner = null): bool
    {
        $fields = [
            SiteSetting::class => ['value'],
            Course::class => ['photo', 'description', 'course_outline'],
            Teacher::class => ['photo', 'bio'],
            Testimonial::class => ['photo'],
            BlogPost::class => ['image', 'content'],
            Notice::class => ['image', 'subtitle'],
            CourseCategory::class => ['image', 'description'],
            FAQ::class => ['answer'],
        ];
        $owner ??= DB::connection();
        foreach (DB::getConnections() as $connection) {
            if ($connection === $owner) {
                continue;
            }
            if (! $connection->getRawPdo() instanceof \PDO) {
                return true;
            }
            try {
                $tables = $connection->getSchemaBuilder()->getTableListing(schemaQualified: false);
                $assetTables = array_map(fn (string $model): string => (new $model)->getTable(), array_keys($fields));
                if (array_intersect($tables, $assetTables) !== [] && ($connection->transactionLevel() > 0 || $connection->getRawPdo()->inTransaction())) {
                    $pristineMemory = $connection->getDriverName() === 'sqlite'
                        && $connection->getConfig('database') === ':memory:'
                        && (int) $connection->selectOne('select total_changes() as changes')->changes === 0
                        && collect($connection->select('pragma database_list'))->contains(fn (object $database): bool => $database->name === 'main' && $database->file === '');
                    if (! $pristineMemory) {
                        return true;
                    }
                }
                foreach ($fields as $model => $columns) {
                    if (! in_array((new $model)->getTable(), $tables, true)) {
                        continue;
                    }
                    if ($model::on($connection->getName())->where(function (Builder $query) use ($columns, $path): void {
                        foreach ($columns as $column) {
                            $query->orWhere($column, 'like', '%'.$path.'%');
                        }
                    })->exists()) {
                        return true;
                    }
                }
            } catch (Throwable $exception) {
                $this->reportAssetCleanupFailure('Peer asset references uncertain; bytes retained.', [
                    'asset' => $path, 'connection' => $connection->getName(), 'exception' => $exception::class,
                ]);

                return true;
            }
        }

        return false;
    }

    /**
     * Check if an asset is protected.
     */
    protected function isProtectedAsset(string $path): bool
    {
        $filename = basename($path);

        return in_array($filename, $this->protectedAssets);
    }

    /**
     * Runtime uploads use uploadAsset's timestamp/random filename convention.
     * Files outside that convention may be repository/static assets and are retained.
     */
    protected function isRuntimeUploadedAsset(string $path): bool
    {
        return preg_match('/^\d{9,}_[A-Za-z0-9]{5}\.(?:gif|jpe?g|png|svg|webp)$/i', basename($path)) === 1;
    }

    protected function normalizePublicAssetPath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $path = str_replace('\\', '/', str_replace(url('/'), '', $path));
        $path = parse_url($path, PHP_URL_PATH) ?: $path;
        $path = ltrim($path, '/');

        if ($path === '' || str_contains($path, '..') || preg_match('/^[A-Za-z]:/', $path)) {
            return null;
        }

        if (! Str::startsWith($path, 'site/img/')) {
            return null;
        }

        return $path;
    }
}
