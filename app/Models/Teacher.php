<?php

namespace App\Models;

use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CanonicalUrl;
use App\Support\ManagedCategoryCourses;
use App\Support\ManagedCourseBuilder;
use App\Support\ManagedCourseQueryBuilder;
use App\Support\NativeMutationBoundary;
use App\Support\PublicAsset;
use App\Support\SharedHostingConnectionProfile;
use Database\Factories\TeacherFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use LogicException;
use Throwable;

class Teacher extends Model
{
    /** @use HasFactory<TeacherFactory> */
    use HasFactory;

    protected $fillable = ['name', 'designation', 'photo', 'bio', 'facebook_url', 'linkedin_url', 'status', 'is_featured', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    /** @var ?array{payload: array<string, mixed>, hold: string, asset: ?string, audience: string} */
    private ?array $managedSnapshot = null;

    private bool $managedSnapshotLoaded = false;

    private bool $nativeRequiresReload = false;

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
                throw new LogicException('The uncertain Teacher mutation identity is unavailable.');
            }
            $result = app(CourseMutation::class)->completedReceipt($this->nativeRecovery['receipt'], 'application', $this->nativeRecovery['action'], $this->nativeRecovery['payload_hash'], 'teacher');
            if ($result === null) {
                throw new LogicException('The teacher save has not yet been confirmed.');
            }
            if ($this->nativeRecovery['action'] === 'teacher.delete') {
                $this->exists = false;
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
        return config('goldeneye.phase_iv_teachers') === true ? new ManagedCourseBuilder($query) : parent::newEloquentBuilder($query);
    }

    public function saveOrIgnore(array $options = [], array|string|null $uniqueBy = null): bool
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            throw new LogicException('Use an explicit Teacher mutation identity for idempotent creation.');
        }

        return parent::saveOrIgnore($options, $uniqueBy);
    }

    public function push(): bool
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            throw new LogicException('Recursive Teacher graph writes require an admitted finite plan.');
        }

        return parent::push();
    }

    public function pushQuietly(): bool
    {
        return config('goldeneye.phase_iv_teachers') === true ? $this->push() : parent::pushQuietly();
    }

    protected function incrementOrDecrement(mixed $column, mixed $amount, mixed $extra, mixed $method): mixed
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            throw new LogicException('Use explicit Teacher attributes instead of an inherited numeric writer.');
        }

        return parent::incrementOrDecrement($column, $amount, $extra, $method);
    }

    protected function incrementOrDecrementEach(array $columns, array $extra, string $method): mixed
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            throw new LogicException('Use explicit Teacher attributes instead of an inherited numeric writer.');
        }

        return parent::incrementOrDecrementEach($columns, $extra, $method);
    }

    public static function destroy(mixed $ids): int
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            throw new LogicException('Bulk Teacher deletion requires an admitted finite plan.');
        }

        return parent::destroy($ids);
    }

    protected function newBaseQueryBuilder(): \Illuminate\Database\Query\Builder
    {
        if (config('goldeneye.phase_iv_teachers') !== true) {
            return parent::newBaseQueryBuilder();
        }
        $connection = $this->getConnection();

        return new ManagedCourseQueryBuilder($connection, $connection->getQueryGrammar(), $connection->getPostProcessor());
    }

    public function save(array $options = []): bool
    {
        if (config('goldeneye.phase_iv_teachers') !== true) {
            return parent::save($options);
        }
        $this->assertStandaloneAdapter();
        $new = ! $this->exists;
        $attributes = $new ? $this->getAttributes() : $this->getDirty();
        unset($attributes['id'], $attributes['created_at'], $attributes['updated_at']);
        $mutation = app(CourseMutation::class);
        try {
            $result = $mutation->saveTeacher($options['mutation_id'] ?? (string) Str::uuid(), 'application', $new ? null : (int) $this->getKey(), $attributes);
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
        return config('goldeneye.phase_iv_teachers') === true ? $this->save($options) : parent::saveOrFail($options);
    }

    public function saveQuietly(array $options = []): bool
    {
        return config('goldeneye.phase_iv_teachers') === true ? $this->save($options) : parent::saveQuietly($options);
    }

    public function updateOrFail(array $attributes = [], array $options = []): bool
    {
        if (config('goldeneye.phase_iv_teachers') !== true) {
            return parent::updateOrFail($attributes, $options);
        }
        if (! $this->exists) {
            return false;
        }

        return $this->fill($attributes)->save($options);
    }

    public function delete(): ?bool
    {
        if (config('goldeneye.phase_iv_teachers') !== true) {
            return parent::delete();
        }
        $this->assertStandaloneAdapter();
        if (! $this->exists) {
            return null;
        }
        $mutation = app(CourseMutation::class);
        try {
            $mutation->deleteTeacher((string) Str::uuid(), 'application', (int) $this->getKey());
        } catch (Throwable $primary) {
            $this->nativeRequiresReload = in_array($mutation->lastOutcome['state'], ['Attention', 'CommittedAcknowledgementFailure'], true);
            if ($this->nativeRequiresReload) {
                $this->nativeRecovery = array_intersect_key($mutation->lastOutcome, array_flip(['receipt', 'action', 'payload_hash']));
            }
            throw $primary;
        }
        $this->exists = false;

        return true;
    }

    public function deleteOrFail(): bool
    {
        return config('goldeneye.phase_iv_teachers') === true ? (bool) $this->delete() : parent::deleteOrFail();
    }

    public function deleteQuietly(): ?bool
    {
        return config('goldeneye.phase_iv_teachers') === true ? $this->delete() : parent::deleteQuietly();
    }

    private function assertStandaloneAdapter(bool $requireKnownState = true): void
    {
        if (config('goldeneye.phase_iv_teachers') !== true) {
            return;
        }
        if (($requireKnownState && $this->nativeRequiresReload) || NativeMutationBoundary::active() || $this->getConnection()->transactionLevel() > 0) {
            throw new LogicException('Use enrolled CourseCallerContext composition while a caller root is active.');
        }
        $profile = SharedHostingConnectionProfile::fromConfiguration($this->getConnection()->getConfig());
        if ($profile->identity() !== app(CourseMutation::class)->profileIdentity()) {
            throw new LogicException('The Teacher model belongs to another writer. Use its explicit native mutation profile.');
        }
    }

    public function getAttribute(mixed $key): mixed
    {
        if ($this->nativeRequiresReload && is_string($key) && in_array($key, $this->fillable, true)) {
            throw new LogicException('Refresh the teacher after its uncertain native outcome.');
        }
        if (is_string($key) && config('goldeneye.phase_iv_teachers') === true
            && request()->route() !== null
            && ($this->attributes['current_document_id'] ?? null) !== null
            && in_array($key, $this->fillable, true)) {
            if (NativeMutationBoundary::active()) {
                throw new LogicException('Hydrate Teacher presentation only after caller root disposition.');
            }
            if (! $this->managedSnapshotLoaded) {
                $profile = SharedHostingConnectionProfile::fromConfiguration($this->getConnection()->getConfig());
                if ($profile->identity() !== app(CourseMutation::class)->profileIdentity()) {
                    throw new LogicException('The Teacher presentation belongs to another writer.');
                }
                $audience = request()->routeIs('admin.*') && auth()->check()
                    ? 'user:'.auth()->id() : 'public';
                $this->managedSnapshot = app(ManagedCourseMedia::class)->snapshot((int) $this->getKey(), $audience, 'teacher');
                $this->managedSnapshotLoaded = true;
            }
            if ($this->managedSnapshot === null) {
                return null;
            }
            if ($key === 'photo' && $this->managedSnapshot['asset'] !== null) {
                return route('courses.managed-media', [
                    'hold' => $this->managedSnapshot['hold'], 'asset' => $this->managedSnapshot['asset'],
                    ...($this->managedSnapshot['audience'] === 'public' ? [] : ['preview' => 1]),
                ]);
            }

            $value = $this->managedSnapshot['payload'][$key] ?? null;

            return $value;
        }

        return parent::getAttribute($key);
    }

    public function __wakeup(): void
    {
        $this->managedSnapshot = null;
        $this->managedSnapshotLoaded = false;
        parent::__wakeup();
    }

    public function photoUrl(bool $canonical = false): string
    {
        $photoPath = $this->getAttribute('photo');
        if (($this->attributes['current_document_id'] ?? null) !== null && $this->managedSnapshot !== null && $this->managedSnapshot['asset'] !== null) {
            return $canonical ? CanonicalUrl::to($photoPath) : $photoPath;
        }

        return $canonical ? PublicAsset::canonicalUrl($photoPath, 'site/img/team-1.jpg') : PublicAsset::url($photoPath, 'site/img/team-1.jpg');
    }

    public function hasPresentation(): bool
    {
        return config('goldeneye.phase_iv_teachers') !== true
            || ($this->attributes['current_document_id'] ?? null) === null
            || $this->getAttribute('name') !== null;
    }

    public function courses(): HasMany
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            $related = new Course;
            $related->setConnection($this->getConnectionName());

            return new ManagedCategoryCourses($related->newQuery(), $this, 'courses.teacher_id', 'id');
        }

        return $this->hasMany(Course::class, 'teacher_id');
    }
}
