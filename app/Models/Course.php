<?php

namespace App\Models;

use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CanonicalUrl;
use App\Support\ManagedCategoryCourses;
use App\Support\ManagedCourseBuilder;
use App\Support\ManagedCourseQueryBuilder;
use App\Support\ManagedCourseRelations;
use App\Support\ManagedCourseTeacher;
use App\Support\NativeMutationBoundary;
use App\Support\PublicAsset;
use App\Support\ReadOnlyCourseFaqPivot;
use App\Support\SharedHostingConnectionProfile;
use App\Traits\HasSlugRedirects;
use App\Traits\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Str;
use LogicException;
use Throwable;

class Course extends Model
{
    use HasFactory, HasUniqueSlug;
    use HasSlugRedirects {
        delete as private deleteLegacyCourse;
        deleteOrFail as private deleteLegacyCourseOrFail;
    }

    protected $fillable = [
        'name', 'badge_text', 'slug', 'category', 'category_slug', 'category_id', 'price', 'duration',
        'instructor', 'teacher_id', 'capacity', 'description', 'course_outline', 'fit_note', 'photo',
        'rating_star', 'rating_count', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup', 'status', 'is_featured', 'display_order',
    ];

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
                throw new LogicException('The uncertain Course mutation identity is unavailable.');
            }
            $result = app(CourseMutation::class)->completedReceipt($this->nativeRecovery['receipt'], 'application', $this->nativeRecovery['action'], $this->nativeRecovery['payload_hash']);
            if ($result === null) {
                throw new LogicException('The Course save has not yet been confirmed.');
            }
            if ($this->nativeRecovery['action'] === 'course.delete') {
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
        return (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) ? new ManagedCourseBuilder($query) : parent::newEloquentBuilder($query);
    }

    public function saveOrIgnore(array $options = [], array|string|null $uniqueBy = null): bool
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            throw new LogicException('Use an explicit Course mutation identity for idempotent creation.');
        }

        return parent::saveOrIgnore($options, $uniqueBy);
    }

    public function push(): bool
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            throw new LogicException('Recursive Course graph writes require an admitted finite plan.');
        }

        return parent::push();
    }

    public function pushQuietly(): bool
    {
        return (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) ? $this->push() : parent::pushQuietly();
    }

    protected function incrementOrDecrement(mixed $column, mixed $amount, mixed $extra, mixed $method): mixed
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            throw new LogicException('Use explicit Course attributes instead of an inherited numeric writer.');
        }

        return parent::incrementOrDecrement($column, $amount, $extra, $method);
    }

    protected function incrementOrDecrementEach(array $columns, array $extra, string $method): mixed
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            throw new LogicException('Use explicit Course attributes instead of an inherited numeric writer.');
        }

        return parent::incrementOrDecrementEach($columns, $extra, $method);
    }

    public static function destroy(mixed $ids): int
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            throw new LogicException('Bulk Course deletion requires an admitted finite plan.');
        }

        return parent::destroy($ids);
    }

    protected function newBaseQueryBuilder(): \Illuminate\Database\Query\Builder
    {
        if ((config('goldeneye.phase_iv_courses') !== true && config('goldeneye.phase_iv_categories') !== true && config('goldeneye.phase_iv_teachers') !== true && config('goldeneye.phase_iv_testimonials') !== true)) {
            return parent::newBaseQueryBuilder();
        }
        $connection = $this->getConnection();

        return new ManagedCourseQueryBuilder($connection, $connection->getQueryGrammar(), $connection->getPostProcessor());
    }

    public function save(array $options = []): bool
    {
        if ((config('goldeneye.phase_iv_courses') !== true && config('goldeneye.phase_iv_categories') !== true && config('goldeneye.phase_iv_teachers') !== true && config('goldeneye.phase_iv_testimonials') !== true)) {
            return parent::save($options);
        }
        $this->assertStandaloneAdapter();
        $new = ! $this->exists;
        $attributes = $new ? $this->getAttributes() : $this->getDirty();
        unset($attributes['id'], $attributes['created_at'], $attributes['updated_at']);
        if (isset($attributes['rating_star']) && is_float($attributes['rating_star']) && is_finite($attributes['rating_star'])) {
            $attributes['rating_star'] = (string) $attributes['rating_star'];
        }
        $mutation = app(CourseMutation::class);
        try {
            $result = $mutation->save($options['mutation_id'] ?? (string) Str::uuid(), 'application', $new ? null : (int) $this->getKey(), $attributes, null);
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
        return (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) ? $this->save($options) : parent::saveOrFail($options);
    }

    public function saveQuietly(array $options = []): bool
    {
        return (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) ? $this->save($options) : parent::saveQuietly($options);
    }

    public function updateOrFail(array $attributes = [], array $options = []): bool
    {
        if ((config('goldeneye.phase_iv_courses') !== true && config('goldeneye.phase_iv_categories') !== true && config('goldeneye.phase_iv_teachers') !== true && config('goldeneye.phase_iv_testimonials') !== true)) {
            return parent::updateOrFail($attributes, $options);
        }
        if (! $this->exists) {
            return false;
        }

        return $this->fill($attributes)->save($options);
    }

    public function delete(): ?bool
    {
        if ((config('goldeneye.phase_iv_courses') !== true && config('goldeneye.phase_iv_categories') !== true && config('goldeneye.phase_iv_teachers') !== true && config('goldeneye.phase_iv_testimonials') !== true)) {
            return $this->deleteLegacyCourse();
        }
        $this->assertStandaloneAdapter();
        if (! $this->exists) {
            return null;
        }
        $mutation = app(CourseMutation::class);
        try {
            $mutation->delete((string) Str::uuid(), 'application', (int) $this->getKey());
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
        return (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) ? (bool) $this->delete() : $this->deleteLegacyCourseOrFail();
    }

    public function deleteQuietly(): ?bool
    {
        return (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) ? $this->delete() : parent::deleteQuietly();
    }

    private function assertStandaloneAdapter(bool $requireKnownState = true): void
    {
        if ((config('goldeneye.phase_iv_courses') !== true && config('goldeneye.phase_iv_categories') !== true && config('goldeneye.phase_iv_teachers') !== true && config('goldeneye.phase_iv_testimonials') !== true)) {
            return;
        }
        if (($requireKnownState && $this->nativeRequiresReload) || NativeMutationBoundary::active() || $this->getConnection()->transactionLevel() > 0) {
            throw new LogicException('Use enrolled CourseCallerContext composition while a caller root is active.');
        }
        $profile = SharedHostingConnectionProfile::fromConfiguration($this->getConnection()->getConfig());
        if ($profile->identity() !== app(CourseMutation::class)->profileIdentity()) {
            throw new LogicException('The Course model belongs to another writer. Use its explicit native mutation profile.');
        }
    }

    public function getAttribute(mixed $key): mixed
    {
        if ($this->nativeRequiresReload && is_string($key) && in_array($key, $this->fillable, true)) {
            throw new LogicException('Refresh the Course after its uncertain native outcome.');
        }
        if (is_string($key) && (config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)
            && request()->route() !== null
            && ($this->attributes['current_document_id'] ?? null) !== null
            && in_array($key, $this->fillable, true)) {
            if (NativeMutationBoundary::active()) {
                throw new LogicException('Hydrate Course presentation only after caller root disposition.');
            }
            if (! $this->managedSnapshotLoaded) {
                $profile = SharedHostingConnectionProfile::fromConfiguration($this->getConnection()->getConfig());
                if ($profile->identity() !== app(CourseMutation::class)->profileIdentity()) {
                    throw new LogicException('The Course presentation belongs to another writer.');
                }
                $audience = request()->routeIs('admin.*') && auth()->check()
                    ? 'user:'.auth()->id() : 'public';
                $this->managedSnapshot = app(ManagedCourseMedia::class)->snapshot((int) $this->getKey(), $audience);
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

            return $this->managedSnapshot['payload'][$key] ?? null;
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
        $photo = $this->getAttribute('photo');
        if (($this->attributes['current_document_id'] ?? null) !== null && $this->managedSnapshot !== null && $this->managedSnapshot['asset'] !== null) {
            return $canonical ? CanonicalUrl::to($photo) : $photo;
        }

        return $canonical ? PublicAsset::canonicalUrl($photo, 'site/img/cat-1.jpg') : PublicAsset::url($photo, 'site/img/cat-1.jpg');
    }

    public function hasPresentation(): bool
    {
        return (config('goldeneye.phase_iv_courses') !== true && config('goldeneye.phase_iv_categories') !== true && config('goldeneye.phase_iv_teachers') !== true && config('goldeneye.phase_iv_testimonials') !== true)
            || ($this->attributes['current_document_id'] ?? null) === null
            || $this->getAttribute('slug') !== null;
    }

    /** @param array<string, mixed> $attributes */
    public function newPivot(Model $parent, array $attributes, mixed $table, mixed $exists, mixed $using = null): Pivot
    {
        if (config('goldeneye.phase_iv_blog') === true && $table === 'blog_course') {
            $using = ReadOnlyCourseFaqPivot::class;
        }
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true) && $table === 'course_faq') {
            $using = ReadOnlyCourseFaqPivot::class;
        }

        return parent::newPivot($parent, $attributes, $table, $exists, $using);
    }

    public function faqs(): BelongsToMany
    {
        if ((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true)) {
            $related = new FAQ;

            return (new ManagedCourseRelations($related->newQuery(), $this, 'course_faq', 'course_id', 'faq_id', 'id', 'id', 'faqs'))->using(ReadOnlyCourseFaqPivot::class);
        }

        return $this->belongsToMany(FAQ::class, 'course_faq', 'course_id', 'faq_id');
    }

    public function courseCategory(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function teacher(): BelongsTo
    {
        if (config('goldeneye.phase_iv_teachers') === true) {
            $related = new Teacher;
            $related->setConnection($this->getConnectionName());

            return new ManagedCourseTeacher($related->newQuery(), $this, 'teacher_id', 'id', 'teacher');
        }

        return $this->belongsTo(Teacher::class);
    }

    public function testimonials(): HasMany
    {
        if (config('goldeneye.phase_iv_testimonials') === true) {
            $related = new Testimonial;
            $related->setConnection($this->getConnectionName());

            return new ManagedCategoryCourses($related->newQuery(), $this, 'testimonials.course_id', 'id');
        }

        return $this->hasMany(Testimonial::class);
    }

    public function blogs(): BelongsToMany
    {
        if (config('goldeneye.phase_iv_blog') === true) {
            $related = new BlogPost;
            $related->setConnection($this->getConnectionName());

            return new ManagedCourseRelations($related->newQuery()->forBlogAssociation(), $this, 'blog_course', 'course_id', 'blog_id', 'id', 'id', 'blogs');
        }

        return $this->belongsToMany(BlogPost::class, 'blog_course', 'course_id', 'blog_id');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where('status', 'active')
            ->whereNotNull('slug')
            ->where(function (Builder $query): void {
                $query->whereNull('category_id')
                    ->orWhereHas('courseCategory', function (Builder $categoryQuery): void {
                        $categoryQuery->where('status', 'active');
                    });
            });
    }

    public function scopeSalesOrdered(Builder $query): Builder
    {
        return $query
            ->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->latest();
    }
}
