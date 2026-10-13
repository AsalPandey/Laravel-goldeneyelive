<?php

namespace App\Traits;

use App\Models\SlugRedirect;
use App\Support\ReleaseContainment;
use App\Support\UploadTransactionSafety;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Log;
use PDO;
use Throwable;

trait HasSlugRedirects
{
    /**
     * Integrity work runs before deleted-event dispatch, in the same SQL transaction.
     * Rollback restores deletion state, dirty attributes, and loaded relation collections.
     */
    public function delete(): ?bool
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        if (! $this->exists) {
            return parent::delete();
        }
        $connection = $this->getConnection();
        $startingLevel = $connection->transactionLevel();
        $snapshot = clone $this;
        foreach (['relations', 'classCastCache', 'attributeCastCache'] as $property) {
            $snapshot->{$property} = array_map(fn (mixed $value): mixed => is_object($value) ? clone $value : $value, $snapshot->{$property});
        }
        $canRestore = true;
        $committing = false;
        $attempt = null;
        $restore = function () use ($snapshot, &$canRestore): void {
            if (! $canRestore) {
                return;
            }
            foreach (['exists', 'wasRecentlyCreated', 'attributes', 'original', 'changes', 'previous',
                'relations', 'classCastCache', 'attributeCastCache'] as $property) {
                $this->{$property} = $snapshot->{$property};
            }
            $this->unsetRelation('slugRedirects');
        };
        try {
            $safety = app(UploadTransactionSafety::class);
            $attempt = $safety->beginAttempt($connection);
            try {
                $attempt->begin();
            } finally {
                $attempt->restoreDispatcher();
            }
            $attempt->completedBeginning();
            $connection->afterRollBack($restore);
            $result = parent::delete();
            $committing = true;
            $connection->commit();

            return $result;
        } catch (Throwable $exception) {
            if ($attempt?->mayRollbackConnection() && $connection->transactionLevel() > $startingLevel) {
                if ($committing && $startingLevel === 0) {
                    $canRestore = false;
                    try {
                        $pdo = $connection->getRawPdo();
                        $canRestore = $pdo instanceof PDO && $pdo->inTransaction();
                    } catch (Throwable) {
                        // Retain the original failure and avoid guessing durable model state.
                    }
                }
                try {
                    $attempt->rollbackPending();
                    $restore();
                } catch (Throwable $rollbackFailure) {
                    try {
                        Log::warning('Slug owner deletion rollback failed.', [
                            'exception' => $rollbackFailure::class, 'primary_exception' => $exception::class,
                        ]);
                    } catch (Throwable $loggingFailure) {
                        try {
                            error_log('Slug owner deletion rollback failed. Logging failure: '.$loggingFailure->getMessage());
                        } catch (Throwable) {
                            // Both diagnostic sinks are secondary to the deletion exception.
                        }
                    }
                }
            }
            throw $exception;
        } finally {
            $attempt?->restoreDispatcher();
            $attempt?->release();
        }
    }

    /** delete() already owns the atomic boundary; avoid an unsafe outer helper. */
    public function deleteOrFail(): bool
    {
        app(ReleaseContainment::class)->assertAdvancedOperationsAvailable();
        if (! $this->exists) {
            return false;
        }

        return $this->delete() ?? false;
    }

    protected function performDeleteOnModel(): void
    {
        parent::performDeleteOnModel();
        $this->slugRedirects()->delete();
    }

    /**
     * Get all historical slug redirects for the model.
     */
    public function slugRedirects(): MorphMany
    {
        return $this->morphMany(SlugRedirect::class, 'redirectable');
    }
}
