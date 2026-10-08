<?php

namespace App\Concerns;

use App\Support\TracksUploadTransactionContinuity;
use App\Support\UploadRollbackTransactionsManager;
use PDO;
use PDOException;
use Throwable;
use WeakReference;

trait ProvesUploadRollback
{
    /** @var array<int, array{pdo: WeakReference, generation: int, marker: string}> */
    private array $uploadRollbackScopes = [];

    /** Keep the original native interval independent of Laravel's public savepoint name. */
    protected function createSavepoint(): void
    {
        parent::createSavepoint();
        unset($this->uploadRollbackScopes[$this->transactions]);
        try {
            $pdo = $this->getRawPdo();
            if ($pdo instanceof TracksUploadTransactionContinuity && $pdo->inTransaction()) {
                $generation = $pdo->nativeTransactionGeneration();
                $marker = 'ge_rollback_'.bin2hex(random_bytes(16));
                if ($pdo->exec($this->queryGrammar->compileSavepoint($marker)) !== false) {
                    $this->uploadRollbackScopes[$this->transactions] = ['pdo' => WeakReference::create($pdo), 'generation' => $generation, 'marker' => $marker];
                }
            }
        } catch (Throwable) {
            // Public savepoint behavior is preserved; unavailable scope proof retains bytes.
        }
    }

    /** Native execution, not manager retirement, grants one-use compensation authority. */
    protected function performRollBack($toLevel): void
    {
        $manager = $this->transactionsManager;
        $pdo = $this->getRawPdo();
        if (! $manager instanceof UploadRollbackTransactionsManager || ! $pdo instanceof PDO) {
            parent::performRollBack($toLevel);

            return;
        }

        $manager->discardRollbackAuthorization();
        $generation = null;
        $callbacks = [];
        try {
            if ($pdo instanceof TracksUploadTransactionContinuity && $pdo->inTransaction()) {
                $generation = $pdo->nativeTransactionGeneration();
                $callbacks = $manager->prepareNativeRollback((int) $toLevel);
            }
        } catch (Throwable) {
            // Evidence failure revokes compensation, never the requested native operation.
        }

        $performed = false;
        if ($toLevel === 0) {
            if ($pdo->inTransaction()) {
                $performed = $pdo->rollBack();
            }
        } elseif ($this->queryGrammar->supportsSavepoints()) {
            $scope = $this->uploadRollbackScopes[$toLevel] ?? null;
            $scopeFailure = null;
            if ($scope !== null && $scope['pdo']->get() === $pdo && $scope['generation'] === $generation) {
                try {
                    $performed = $pdo->exec($this->queryGrammar->compileSavepointRollBack($scope['marker'])) !== false;
                } catch (Throwable $primary) {
                    $missingScope = $primary instanceof PDOException && (
                        ($this->getDriverName() === 'mysql' && ($primary->errorInfo[1] ?? null) === 1305)
                        || ($this->getDriverName() === 'sqlite' && str_contains($primary->getMessage(), 'no such savepoint: '.$scope['marker']))
                    );
                    if (! $missingScope) {
                        throw $primary;
                    }
                    $scopeFailure = $primary;
                }
            }
            if (! $performed) {
                $callbacks = [];
                try {
                    $pdo->exec($this->queryGrammar->compileSavepointRollBack('trans'.($toLevel + 1)));
                } catch (Throwable $fallbackFailure) {
                    throw $scopeFailure ?? $fallbackFailure;
                }
            }
        }

        $this->uploadRollbackScopes = array_filter($this->uploadRollbackScopes, static fn (int $level): bool => $level < $toLevel, ARRAY_FILTER_USE_KEY);

        try {
            if ($performed && $generation !== null && $this->getRawPdo() === $pdo
                && $pdo->inTransaction() === ($toLevel !== 0)
                && $pdo->nativeTransactionGeneration() === $generation + ($toLevel === 0 ? 1 : 0)) {
                $manager->authorizeNativeRollback((int) $toLevel, $callbacks);
            }
        } catch (Throwable) {
            // A successful database rollback with unavailable proof retains bytes.
        }
    }
}
