<?php

namespace App\Models;

use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\ManagedCourseBuilder;
use App\Support\ManagedCourseQueryBuilder;
use App\Support\NativeMutationBoundary;
use App\Support\PublicAsset;
use App\Support\SharedHostingConnectionProfile;
use Database\Factories\NoticeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use LogicException;
use Throwable;

class Notice extends Model
{
    /** @use HasFactory<NoticeFactory> */
    use HasFactory;

    protected $fillable = [
        'title', 'subtitle', 'image', 'badge', 'link', 'button_text', 'status',
        'is_urgent', 'display_type', 'starts_at', 'expires_at',
        'display_version', 'trigger_mode', 'delay_seconds', 'scroll_threshold',
        'dismissal_hours', 'excluded_paths',
        'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup',
    ];

    protected $casts = [
        'is_urgent' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'display_version' => 'integer',
        'delay_seconds' => 'integer',
        'scroll_threshold' => 'integer',
        'dismissal_hours' => 'integer',
    ];

    /** @var ?array{payload: array<string, mixed>, hold: string, asset: ?string, audience: string} */
    private ?array $managedSnapshot = null;

    private bool $managedSnapshotLoaded = false;

    private bool $nativeRequiresReload = false;

    private bool $nativeDeleted = false;

    /** @var ?array{receipt: string, action: string, payload_hash: string} */
    private ?array $nativeRecovery = null;

    public function requiresReload(): bool
    {
        return $this->nativeRequiresReload;
    }

    public function refresh(): static
    {
        $this->assertStandaloneAdapter(false);
        if ($this->nativeRequiresReload) {
            if ($this->nativeRecovery === null) {
                throw new LogicException('The uncertain Notice mutation identity is unavailable.');
            }
            $result = app(CourseMutation::class)->completedReceipt($this->nativeRecovery['receipt'], 'application', $this->nativeRecovery['action'], $this->nativeRecovery['payload_hash'], 'notice');
            if ($result === null) {
                throw new LogicException('The notice save has not yet been confirmed.');
            }
            if ($this->nativeRecovery['action'] === 'notice.delete') {
                $this->exists = false;
                $this->nativeDeleted = true;
                $this->nativeRequiresReload = false;
                $this->nativeRecovery = null;

                return $this;
            }
            $this->setRawAttributes($result['attributes'], true);
            $this->exists = true;
        }
        parent::refresh();
        $this->nativeRequiresReload = false;
        $this->nativeRecovery = null;
        $this->managedSnapshot = null;
        $this->managedSnapshotLoaded = false;

        return $this;
    }

    public function newEloquentBuilder(mixed $query): Builder
    {
        return config('goldeneye.phase_iv_notices') === true ? new ManagedCourseBuilder($query) : parent::newEloquentBuilder($query);
    }

    public function saveOrIgnore(array $options = [], array|string|null $uniqueBy = null): bool
    {
        if (config('goldeneye.phase_iv_notices') === true) {
            throw new LogicException('Use an explicit Notice mutation identity for idempotent creation.');
        }

        return parent::saveOrIgnore($options, $uniqueBy);
    }

    public function push(): bool
    {
        if (config('goldeneye.phase_iv_notices') === true) {
            throw new LogicException('Recursive Notice graph writes require an admitted finite plan.');
        }

        return parent::push();
    }

    public function pushQuietly(): bool
    {
        return config('goldeneye.phase_iv_notices') === true ? $this->push() : parent::pushQuietly();
    }

    protected function incrementOrDecrement(mixed $column, mixed $amount, mixed $extra, mixed $method): mixed
    {
        if (config('goldeneye.phase_iv_notices') === true) {
            throw new LogicException('Use explicit Notice attributes instead of an inherited numeric writer.');
        }

        return parent::incrementOrDecrement($column, $amount, $extra, $method);
    }

    protected function incrementOrDecrementEach(array $columns, array $extra, string $method): mixed
    {
        if (config('goldeneye.phase_iv_notices') === true) {
            throw new LogicException('Use explicit Notice attributes instead of an inherited numeric writer.');
        }

        return parent::incrementOrDecrementEach($columns, $extra, $method);
    }

    public static function destroy(mixed $ids): int
    {
        if (config('goldeneye.phase_iv_notices') === true) {
            throw new LogicException('Bulk Notice deletion requires an admitted finite plan.');
        }

        return parent::destroy($ids);
    }

    protected function newBaseQueryBuilder(): \Illuminate\Database\Query\Builder
    {
        if (config('goldeneye.phase_iv_notices') !== true) {
            return parent::newBaseQueryBuilder();
        }
        $connection = $this->getConnection();

        return new ManagedCourseQueryBuilder($connection, $connection->getQueryGrammar(), $connection->getPostProcessor());
    }

    public function save(array $options = []): bool
    {
        if (config('goldeneye.phase_iv_notices') !== true) {
            return parent::save($options);
        }
        if ($this->nativeDeleted) {
            throw new LogicException('A deleted Notice instance cannot be saved again.');
        }
        $this->assertStandaloneAdapter();
        $new = ! $this->exists;
        $attributes = $new ? $this->getAttributes() : $this->getDirty();
        unset($attributes['id'], $attributes['created_at'], $attributes['updated_at']);
        $mutation = app(CourseMutation::class);
        try {
            $result = $mutation->saveNotice($options['mutation_id'] ?? (string) Str::uuid(), 'application', $new ? null : (int) $this->getKey(), $attributes);
        } catch (Throwable $primary) {
            $this->nativeRequiresReload = in_array($mutation->lastOutcome['state'], ['Attention', 'CommittedAcknowledgementFailure'], true);
            if ($this->nativeRequiresReload) {
                $this->nativeRecovery = array_intersect_key($mutation->lastOutcome, array_flip(['receipt', 'action', 'payload_hash']));
            }
            throw $primary;
        }
        $this->setRawAttributes($result['attributes'], true);
        $this->exists = true;
        $this->wasRecentlyCreated = $new;
        $this->managedSnapshot = null;
        $this->managedSnapshotLoaded = false;

        return true;
    }

    public function saveOrFail(array $options = []): bool
    {
        return config('goldeneye.phase_iv_notices') === true ? $this->save($options) : parent::saveOrFail($options);
    }

    public function saveQuietly(array $options = []): bool
    {
        return config('goldeneye.phase_iv_notices') === true ? $this->save($options) : parent::saveQuietly($options);
    }

    public function updateOrFail(array $attributes = [], array $options = []): bool
    {
        if (config('goldeneye.phase_iv_notices') !== true) {
            return parent::updateOrFail($attributes, $options);
        }
        if (! $this->exists) {
            return false;
        }

        return $this->fill($attributes)->save($options);
    }

    public function delete(): ?bool
    {
        if (config('goldeneye.phase_iv_notices') !== true) {
            return parent::delete();
        }
        $this->assertStandaloneAdapter();
        if (! $this->exists) {
            return null;
        }
        $mutation = app(CourseMutation::class);
        try {
            $mutation->deleteNotice((string) Str::uuid(), 'application', (int) $this->getKey());
        } catch (Throwable $primary) {
            $this->nativeRequiresReload = in_array($mutation->lastOutcome['state'], ['Attention', 'CommittedAcknowledgementFailure'], true);
            if ($this->nativeRequiresReload) {
                $this->nativeRecovery = array_intersect_key($mutation->lastOutcome, array_flip(['receipt', 'action', 'payload_hash']));
            }
            throw $primary;
        }
        $this->exists = false;
        $this->nativeDeleted = true;

        return true;
    }

    public function deleteOrFail(): bool
    {
        return config('goldeneye.phase_iv_notices') === true ? (bool) $this->delete() : parent::deleteOrFail();
    }

    public function deleteQuietly(): ?bool
    {
        return config('goldeneye.phase_iv_notices') === true ? $this->delete() : parent::deleteQuietly();
    }

    private function assertStandaloneAdapter(bool $requireKnownState = true): void
    {
        if (config('goldeneye.phase_iv_notices') !== true) {
            return;
        }
        if (($requireKnownState && $this->nativeRequiresReload) || NativeMutationBoundary::active() || $this->getConnection()->transactionLevel() > 0) {
            throw new LogicException('Use enrolled CourseCallerContext composition while a caller root is active.');
        }
        if ($this->exists && (string) $this->getKey() !== (string) $this->getRawOriginal($this->getKeyName())) {
            throw new LogicException('The Notice owner key cannot be changed.');
        }
        $profile = SharedHostingConnectionProfile::fromConfiguration($this->getConnection()->getConfig());
        if ($profile->identity() !== app(CourseMutation::class)->profileIdentity()) {
            throw new LogicException('The Notice model belongs to another writer. Use its explicit native mutation profile.');
        }
    }

    public function getAttribute(mixed $key): mixed
    {
        if ($this->nativeRequiresReload && is_string($key) && in_array($key, $this->fillable, true)) {
            throw new LogicException('Refresh the notice after its uncertain native outcome.');
        }
        if (is_string($key) && config('goldeneye.phase_iv_notices') === true
            && request()->route() !== null
            && ($this->attributes['current_document_id'] ?? null) !== null
            && in_array($key, $this->fillable, true)) {
            if (NativeMutationBoundary::active()) {
                throw new LogicException('Hydrate Notice presentation only after caller root disposition.');
            }
            if (! $this->managedSnapshotLoaded) {
                $profile = SharedHostingConnectionProfile::fromConfiguration($this->getConnection()->getConfig());
                if ($profile->identity() !== app(CourseMutation::class)->profileIdentity()) {
                    throw new LogicException('The Notice presentation belongs to another writer.');
                }
                $audience = request()->routeIs('admin.*') && auth()->check()
                    ? 'user:'.auth()->id() : 'public';
                $this->managedSnapshot = app(ManagedCourseMedia::class)->snapshot((int) $this->getKey(), $audience, 'notice');
                $this->managedSnapshotLoaded = true;
            }
            if ($this->managedSnapshot === null) {
                return null;
            }
            if ($key === 'image' && $this->managedSnapshot['asset'] !== null) {
                return route('courses.managed-media', [
                    'hold' => $this->managedSnapshot['hold'], 'asset' => $this->managedSnapshot['asset'],
                    ...($this->managedSnapshot['audience'] === 'public' ? [] : ['preview' => 1]),
                ]);
            }

            $value = $this->managedSnapshot['payload'][$key] ?? null;

            return $this->hasCast($key) ? $this->castAttribute($key, $value) : $value;
        }

        return parent::getAttribute($key);
    }

    public function __wakeup(): void
    {
        $this->managedSnapshot = null;
        $this->managedSnapshotLoaded = false;
        parent::__wakeup();
    }

    public function hasPresentation(): bool
    {
        return config('goldeneye.phase_iv_notices') !== true
            || ($this->attributes['current_document_id'] ?? null) === null
            || $this->getAttribute('title') !== null;
    }

    public function imageUrl(): string
    {
        $image = $this->getAttribute('image');
        if ($this->managedSnapshotLoaded && $this->managedSnapshot !== null && $this->managedSnapshot['asset'] !== null && is_string($image)) {
            return $image;
        }

        return PublicAsset::url($image, 'site/img/carousel-1.png');
    }

    /** @return ?array<string, mixed> */
    public function presentation(): ?array
    {
        if (! $this->hasPresentation()) {
            return null;
        }
        $data = $this->toArray();
        $data['image_url'] = $this->imageUrl();
        $data['_notice_version'] = sha1(json_encode($this->getAttributes(), JSON_THROW_ON_ERROR));
        foreach ($this->fillable as $field) {
            $data[$field] = $this->getAttribute($field);
        }

        return $data;
    }

    public function scopeCurrentlyEligible(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where(function (Builder $query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }

    public function scopeInPublicPriority(Builder $query): Builder
    {
        return $query->orderByDesc('is_urgent')
            ->orderByRaw('CASE WHEN starts_at IS NOT NULL THEN 1 ELSE 0 END DESC')
            ->latest('starts_at')
            ->latest('updated_at')
            ->latest('id');
    }

    public function publicationState(): string
    {
        if ($this->status !== 'active') {
            return 'inactive';
        }

        if ($this->starts_at?->isFuture()) {
            return 'scheduled';
        }

        if ($this->expires_at?->isPast()) {
            return 'expired';
        }

        return 'live';
    }

    /**
     * @return array<int, string>
     */
    public function excludedPathsList(): array
    {
        $raw = $this->excluded_paths ?? '/join-now';
        $paths = preg_split('/[\r\n,]+/', (string) $raw) ?: [];

        return array_values(array_filter(array_map('trim', $paths)));
    }

    public function triggerSummary(): string
    {
        if ($this->display_type === 'bar') {
            return 'Top announcement bar';
        }

        $mode = $this->trigger_mode ?? 'delay_or_scroll';
        $delay = $this->delay_seconds ?? 10;
        $scroll = $this->scroll_threshold ?? 25;

        return match ($mode) {
            'immediate' => 'Immediate on page load',
            'delay' => "After {$delay}s delay",
            'scroll' => "After {$scroll}% page scroll",
            default => "After {$delay}s OR {$scroll}% scroll",
        };
    }

    public function dismissalSummary(): string
    {
        if ($this->display_type === 'bar') {
            return 'Suppressed for 12h after close';
        }

        $hours = $this->dismissal_hours ?? 12;
        $version = $this->display_version ?? 1;

        return "Suppressed for {$hours}h after close (v{$version})";
    }
}
