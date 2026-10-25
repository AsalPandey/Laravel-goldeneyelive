<?php

namespace App\Services;

use App\Support\BrandingFieldCatalogue;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\NativeMutationBoundary;
use App\Support\PublicAsset;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Container\Container;
use InvalidArgumentException;
use PDO;
use PDOException;
use RuntimeException;
use Throwable;

final class CourseMutation
{
    /** @var list<string> */
    private readonly array $brandingKeys;

    private readonly bool $vaultEnabled;

    /** @var array<string, bool> */
    private array $vaultOwners = [];

    public const Scope = 'course/v1';

    public const BlogScope = 'blog/v1';

    public const NoticeScope = 'notice/v1';

    public const BrandingScope = 'branding/v1';

    public const VaultScope = 'media-vault/v1';

    private const NoticeFields = ['title', 'subtitle', 'image', 'badge', 'link', 'button_text', 'status', 'is_urgent', 'display_type', 'starts_at', 'expires_at', 'display_version', 'trigger_mode', 'delay_seconds', 'scroll_threshold', 'dismissal_hours', 'excluded_paths', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    public const TestimonialScope = 'testimonial/v1';

    private const TestimonialFields = ['student_name', 'course_name', 'course_id', 'photo', 'content', 'rating', 'status', 'is_featured'];

    public const TeacherScope = 'teacher/v1';

    private const TeacherFields = ['name', 'designation', 'photo', 'bio', 'facebook_url', 'linkedin_url', 'status', 'is_featured', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    public const CategoryScope = 'category/v1';

    private const CategoryFields = ['name', 'slug', 'image', 'status', 'order_priority', 'description', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    private const BlogFields = ['title', 'slug', 'content', 'image', 'author', 'category', 'status', 'published_at', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    private const FIELDS = [
        'name', 'badge_text', 'slug', 'category', 'category_slug', 'category_id', 'price',
        'duration', 'instructor', 'teacher_id', 'capacity', 'description', 'course_outline',
        'fit_note', 'photo', 'rating_star', 'rating_count', 'meta_title', 'meta_description',
        'meta_keywords', 'aeo_summary', 'schema_markup', 'status', 'is_featured', 'display_order',
    ];

    private const FaqFields = ['question', 'answer', 'status', 'order_priority', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup'];

    /** @var array{state: string, receipt: string, secondary: ?string, action?: string, payload_hash?: string} */
    public array $lastOutcome = ['state' => 'NotStarted', 'receipt' => '', 'secondary' => null];

    public function __construct(private readonly SharedHostingConnectionProfile $profile)
    {
        class_exists(CourseMutationRejected::class);
        class_exists(PublicAsset::class);
        class_exists(BrandingFieldCatalogue::class);
        $this->brandingKeys = BrandingFieldCatalogue::keys();
        $this->vaultEnabled = Container::getInstance()->bound('config')
            && config('goldeneye.phase_iv_media_vault') === true;
    }

    public function profileIdentity(): string
    {
        return $this->profile->identity();
    }

    /** A missing receipt remains unresolved; only a complete matching receipt proves commitment.
     *
     * @return ?array<string, mixed>
     */
    public function completedReceipt(string $receipt, string $actor, string $action, string $payloadHash, bool|string $blog = false): ?array
    {
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $row = self::row($connection, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?', [self::scope($blog), $receipt]);
            if ($row === null || $row['actor'] !== $actor || $row['action'] !== $action || $row['payload_hash'] !== $payloadHash || $row['completed_at'] === null || $row['result'] === null) {
                return null;
            }

            return self::decodeResult($row['result'], $blog === 'vault');
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /** Candidate lookup only; the serialized claim still verifies the exact command digest.
     *
     * @return ?array<string, mixed>
     */
    public function replayCandidate(string $receipt, string $actor, bool|string $blog = false): ?array
    {
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $row = self::row($connection, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?', [self::scope($blog), $receipt]);
            if ($row === null || $row['actor'] !== $actor || ($blog === 'vault' ? ! in_array($row['action'], ['vault.publish', 'vault.replace'], true) : $row['action'] !== ($blog === 'branding' ? 'branding.save' : ($blog === 'notice' ? 'notice.save' : ($blog === 'testimonial' ? 'testimonial.save' : ($blog === 'teacher' ? 'teacher.save' : ($blog === 'category' ? 'category.save' : ($blog ? 'blog.save' : 'course.save'))))))) || $row['completed_at'] === null || $row['result'] === null) {
                return null;
            }

            return self::decodeResult($row['result'], $blog === 'vault');
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /**
     * Inputs are compiled and authorized before a caller begins B. A caller owns its operation
     * savepoint and must roll it back on failure; this child never performs native lifecycle SQL.
     *
     * @param  array<string, string|int|bool|null>  $attributes
     * @param  ?list<int>  $faqIds  Null means omitted; [] explicitly clears the association.
     * @return array{id: int, document_id: ?string, state: string}
     */
    public function save(string $receipt, string $actor, ?int $courseId, array $attributes, ?array $faqIds, ?string $photoAssetId = null, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('save', $receipt, $actor, $courseId, $attributes, $faqIds, $photoAssetId, $caller);
    }

    /** @return array{id: int, document_id: ?string, state: string} */
    public function delete(string $receipt, string $actor, int $courseId, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('delete', $receipt, $actor, $courseId, [], null, null, $caller);
    }

    /** @return array{id: int, document_id: ?string, state: string} */
    public function toggle(string $receipt, string $actor, int $courseId, string $field): array
    {
        if (! in_array($field, ['status', 'is_featured'], true)) {
            throw new InvalidArgumentException('Unsupported Course toggle.');
        }

        return $this->mutate('toggle.'.$field, $receipt, $actor, $courseId, [], null, null, null);
    }

    /**
     * @param  list<int>  $faqIds
     * @return array<string, mixed>
     */
    public function syncFaqs(string $receipt, string $actor, int $courseId, array $faqIds): array
    {
        return $this->mutate('save', $receipt, $actor, $courseId, [], $faqIds, null, null);
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @param  list<int>  $courseIds
     * @return array<string, mixed>
     */
    public function saveFaq(string $receipt, string $actor, ?int $faqId, array $attributes, array $courseIds): array
    {
        return $this->mutate('faq.save', $receipt, $actor, $faqId, $attributes, $courseIds, null, null);
    }

    /** @param list<int> $courseIds
     * @return array<string, mixed>
     */
    public function syncFaqCourses(string $receipt, string $actor, int $faqId, array $courseIds): array
    {
        return $this->mutate('faq.sync', $receipt, $actor, $faqId, [], $courseIds, null, null);
    }

    /** @return array<string, mixed> */
    public function deleteFaq(string $receipt, string $actor, int $faqId): array
    {
        return $this->mutate('faq.delete', $receipt, $actor, $faqId, [], [], null, null);
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @param  ?list<int>  $courseIds
     * @return array<string, mixed>
     */
    public function saveBlog(string $receipt, string $actor, ?int $blogId, array $attributes, ?array $courseIds, ?string $imageAssetId = null, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('blog.save', $receipt, $actor, $blogId, $attributes, $courseIds, $imageAssetId, $caller);
    }

    /** @return array<string, mixed> */
    public function deleteBlog(string $receipt, string $actor, int $blogId, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('blog.delete', $receipt, $actor, $blogId, [], null, null, $caller);
    }

    /** @return array<string, mixed> */
    public function toggleBlog(string $receipt, string $actor, int $blogId): array
    {
        return $this->mutate('blog.toggle', $receipt, $actor, $blogId, [], null, null, null);
    }

    /**
     * Lock Blog owners in ascending order before Course rows, then derive current selections.
     * A newly discovered owner conflicts instead of acquiring a Blog lock after Course locks.
     *
     * @param  list<int>  $blogIds
     * @return array<string, mixed>
     */
    public function syncCourseBlogs(string $receipt, string $actor, int $courseId, array $blogIds): array
    {
        return $this->mutate('blog.inverse', $receipt, $actor, $courseId, [], $blogIds, null, null);
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @return array<string, mixed>
     */
    public function saveCategory(string $receipt, string $actor, ?int $categoryId, array $attributes, ?string $imageAssetId = null, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('category.save', $receipt, $actor, $categoryId, $attributes, null, $imageAssetId, $caller);
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @return array<string, mixed>
     */
    public function saveNotice(string $receipt, string $actor, ?int $noticeId, array $attributes, ?string $imageAssetId = null, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('notice.save', $receipt, $actor, $noticeId, $attributes, null, $imageAssetId, $caller);
    }

    /**
     * @param  array<string, array{value: string, expected: string, asset?: ?string}>  $changes
     * @return array<string, mixed>
     */
    public function saveBranding(string $receipt, string $actor, array $changes, ?CourseCallerContext $caller = null): array
    {
        $keys = $this->brandingKeys;
        if ($changes === [] || count($changes) > count($keys)) {
            throw new InvalidArgumentException('Submit an existing Branding setting selection.');
        }
        foreach ($changes as $key => &$change) {
            if (! in_array($key, $keys, true) || ! is_array($change)
                || array_diff(array_keys($change), ['value', 'expected', 'asset']) !== []
                || ! is_string($change['value'] ?? null) || ! is_string($change['expected'] ?? null)
                || ! preg_match('/\A[0-9a-f]{64}\z/', $change['expected'])
                || (isset($change['asset']) && (! is_string($change['asset']) || ! preg_match('/\A[0-9a-f-]{36}\z/', $change['asset']) || ! in_array($key, BrandingFieldCatalogue::IMAGE_KEYS, true)))) {
                throw new CourseMutationRejected('branding_versions', 'Reload the Branding form before saving these settings.');
            }
            if (PublicAsset::isManagedPath($change['value'])) {
                throw new CourseMutationRejected($key, 'Select managed images through the upload field.');
            }
            $change['asset'] ??= null;
            ksort($change);
        }
        unset($change);
        ksort($changes);

        return $this->mutate('branding.save', $receipt, $actor, null, $changes, null, null, $caller);
    }

    /**
     * The Vault owns library admission and the existing finite global primary-image plan.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function vault(string $receipt, string $actor, string $operation, array $input, ?CourseCallerContext $caller = null): array
    {
        if (! $this->vaultEnabled || ! in_array($operation, ['publish', 'replace', 'remove', 'purge'], true)) {
            throw new InvalidArgumentException('Choose an enabled Media Vault operation.');
        }
        $allowed = match ($operation) {
            'publish' => ['asset', 'name'], 'replace' => ['asset', 'name', 'path', 'expected'],
            'remove' => ['path', 'expected'], 'purge' => ['versions'],
        };
        if (array_diff(array_keys($input), $allowed) !== [] || array_diff($allowed, array_keys($input)) !== []) {
            throw new InvalidArgumentException('Submit a complete finite Media Vault selection.');
        }
        if (array_key_exists('asset', $input) && (! is_string($input['asset']) || ! preg_match('/\A[0-9a-f-]{36}\z/', $input['asset']))) {
            throw new CourseMutationRejected('image', 'Choose an admitted image.');
        }
        if (array_key_exists('name', $input) && (! is_string($input['name']) || $input['name'] === '' || mb_strlen($input['name']) > 180 || preg_match('~[\\\\/\x00-\x1f\x7f]~', $input['name']))) {
            throw new CourseMutationRejected('image', 'Choose a valid image filename.');
        }
        $versions = $operation === 'purge' ? $input['versions'] : (array_key_exists('path', $input) ? [$input['path'] => $input['expected']] : []);
        if (! is_array($versions) || count($versions) > 25) {
            throw new CourseMutationRejected('media', 'Select at most 25 library images.');
        }
        foreach ($versions as $path => $version) {
            self::assertVaultPath($path);
            if (! is_string($version) || ! preg_match('/\A[0-9a-f]{64}\z/', $version)) {
                throw new CourseMutationRejected('media', 'Reload the media library before changing this image.');
            }
        }
        if ($operation === 'purge') {
            ksort($versions);
            $input['versions'] = $versions;
        }
        foreach (['course' => 'courses', 'blog' => 'blog', 'category' => 'categories', 'teacher' => 'teachers', 'testimonial' => 'testimonials', 'notice' => 'notices', 'branding' => 'branding'] as $owner => $flag) {
            $this->vaultOwners[$owner] = config('goldeneye.phase_iv_'.$flag) === true;
        }

        return $this->mutate('vault.'.$operation, $receipt, $actor, null, $input, null, null, $caller);
    }

    public function vaultVersion(string $path): string
    {
        self::assertVaultPath($path);
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();

            return $this->vaultState($connection, $path, false)['version'];
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /** @return array<string, mixed> */
    public function deleteNotice(string $receipt, string $actor, int $noticeId, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('notice.delete', $receipt, $actor, $noticeId, [], null, null, $caller);
    }

    /** @return array<string, mixed> */
    public function toggleNotice(string $receipt, string $actor, int $noticeId): array
    {
        return $this->mutate('notice.toggle', $receipt, $actor, $noticeId, [], null, null, null);
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @return array<string, mixed>
     */
    public function saveTestimonial(string $receipt, string $actor, ?int $testimonialId, array $attributes, ?string $photoAssetId = null, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('testimonial.save', $receipt, $actor, $testimonialId, $attributes, null, $photoAssetId, $caller);
    }

    /** @return array<string, mixed> */
    public function deleteTestimonial(string $receipt, string $actor, int $testimonialId, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('testimonial.delete', $receipt, $actor, $testimonialId, [], null, null, $caller);
    }

    /** @return array<string, mixed> */
    public function toggleTestimonial(string $receipt, string $actor, int $testimonialId, bool $featured = false): array
    {
        return $this->mutate($featured ? 'testimonial.featured' : 'testimonial.toggle', $receipt, $actor, $testimonialId, [], null, null, null);
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @return array<string, mixed>
     */
    public function saveTeacher(string $receipt, string $actor, ?int $teacherId, array $attributes, ?string $photoAssetId = null, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('teacher.save', $receipt, $actor, $teacherId, $attributes, null, $photoAssetId, $caller);
    }

    /** @return array<string, mixed> */
    public function deleteTeacher(string $receipt, string $actor, int $teacherId, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('teacher.delete', $receipt, $actor, $teacherId, [], null, null, $caller);
    }

    /** @return array<string, mixed> */
    public function toggleTeacher(string $receipt, string $actor, int $teacherId, bool $featured = false): array
    {
        return $this->mutate($featured ? 'teacher.featured' : 'teacher.toggle', $receipt, $actor, $teacherId, [], null, null, null);
    }

    /** @return array<string, mixed> */
    public function deleteCategory(string $receipt, string $actor, int $categoryId, ?CourseCallerContext $caller = null): array
    {
        return $this->mutate('category.delete', $receipt, $actor, $categoryId, [], null, null, $caller);
    }

    /** @return array<string, mixed> */
    public function toggleCategory(string $receipt, string $actor, int $categoryId): array
    {
        return $this->mutate('category.toggle', $receipt, $actor, $categoryId, [], null, null, null);
    }

    /** @return list<string> */
    public function pendingCacheReceipts(bool|string $blog = false): array
    {
        $connection = null;
        $statement = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $statement = $connection->prepare('SELECT id FROM cms_mutations WHERE scope=? AND cache_pending=1 AND completed_at IS NOT NULL ORDER BY id LIMIT 100');
            $statement->execute([self::scope($blog)]);

            return $statement->fetchAll(PDO::FETCH_COLUMN);
        } finally {
            $statement = null;
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /** @param list<string> $receipts */
    public function acknowledgeCache(array $receipts, bool|string $blog = false): void
    {
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            foreach ($receipts as $receipt) {
                self::statement($connection, 'UPDATE cms_mutations SET cache_pending=0 WHERE scope=? AND id=? AND completed_at IS NOT NULL', [self::scope($blog), $receipt]);
            }
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /**
     * @param  array<string, string|int|bool|null>  $attributes
     * @param  ?list<int>  $faqIds
     * @return array{id: int, document_id: ?string, state: string}
     */
    private function mutate(string $action, string $receipt, string $actor, ?int $courseId, array $attributes, ?array $faqIds, ?string $photoAssetId, ?CourseCallerContext $caller): array
    {
        $this->profile->assertCurrentRuntime();
        $receipt = strtolower($receipt);
        if (! preg_match('/\A[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\z/D', $receipt) || $actor === '' || strlen($actor) > 100) {
            throw new InvalidArgumentException('A stable mutation UUID and actor are required.');
        }
        $inverseFaq = in_array($action, ['faq.save', 'faq.sync', 'faq.delete'], true);
        $blog = in_array($action, ['blog.save', 'blog.delete', 'blog.toggle', 'blog.inverse'], true);
        $category = in_array($action, ['category.save', 'category.delete', 'category.toggle'], true);
        $teacher = in_array($action, ['teacher.save', 'teacher.delete', 'teacher.toggle', 'teacher.featured'], true);
        $testimonial = in_array($action, ['testimonial.save', 'testimonial.delete', 'testimonial.toggle', 'testimonial.featured'], true);
        $notice = in_array($action, ['notice.save', 'notice.delete', 'notice.toggle'], true);
        $branding = $action === 'branding.save';
        $vault = in_array($action, ['vault.publish', 'vault.replace', 'vault.remove', 'vault.purge'], true);
        $scope = $vault ? self::VaultScope : ($branding ? self::BrandingScope : ($notice ? self::NoticeScope : ($testimonial ? self::TestimonialScope : ($teacher ? self::TeacherScope : ($category ? self::CategoryScope : ($blog ? self::BlogScope : self::Scope))))));
        $receiptAction = ($vault || $blog || $category || $teacher || $testimonial || $notice || $branding) ? $action : 'course.'.$action;
        foreach ($attributes as $field => $value) {
            if ($branding || $vault) {
                continue;
            }
            if (! in_array($field, $notice ? [...self::NoticeFields, '_expected_revision', '_reset_dismissal'] : ($testimonial ? [...self::TestimonialFields, '_expected_revision'] : ($teacher ? [...self::TeacherFields, '_expected_revision'] : ($category ? self::CategoryFields : ($blog ? [...self::BlogFields, '_slug_input', '_publish_now'] : ($inverseFaq ? self::FaqFields : self::FIELDS))))), true) || (! is_scalar($value) && $value !== null) || is_float($value)) {
                throw new InvalidArgumentException('Unsupported Course field or value.');
            }
            if (is_string($value) && PublicAsset::isManagedPath($value)) {
                throw new CourseMutationRejected($field, 'Select managed images through the image field.');
            }
        }
        foreach ($faqIds ?? [] as $faqId) {
            if (! is_int($faqId) || $faqId < 1) {
                throw new InvalidArgumentException('FAQ identities must be positive integers.');
            }
        }
        if ($faqIds !== null) {
            $faqIds = array_values(array_unique($faqIds));
            sort($faqIds);
        }
        if ($blog && array_key_exists('_publish_now', $attributes) && ! is_bool($attributes['_publish_now'])) {
            throw new InvalidArgumentException('The Blog publication default must be explicit boolean intent.');
        }
        ksort($attributes);
        $commandAttributes = $attributes;
        if ($blog && array_key_exists('_slug_input', $attributes)) {
            if (! is_string($attributes['_slug_input'])) {
                throw new InvalidArgumentException('The submitted Blog slug identity must be a string.');
            }
            unset($commandAttributes['slug']);
        }
        $hash = hash('sha256', json_encode([$scope, $action, $courseId, $commandAttributes, $faqIds, $photoAssetId], JSON_THROW_ON_ERROR));
        $documentId = self::uuid();
        $incarnation = self::uuid();
        $now = gmdate('Y-m-d H:i:s');
        $this->lastOutcome = ['state' => 'NotStarted', 'receipt' => $receipt, 'secondary' => null, 'action' => $receiptAction, 'payload_hash' => $hash];
        $connection = null;
        $observer = null;
        $began = false;
        $commitAttempted = false;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $caller === null ? $this->profile->open() : $caller->borrow($this->profile->identity());
            if ($vault) {
                $this->assertVaultEngines($connection);
            }
            if ($caller === null) {
                $connection->beginTransaction();
                $began = true;
            }
            try {
                self::statement($connection, 'INSERT INTO cms_mutations (scope,id,actor,action,payload_hash,cache_pending) VALUES (?,?,?,?,?,0)', [$scope, $receipt, $actor, $receiptAction, $hash]);
            } catch (PDOException $claimError) {
                if ($claimError->getCode() !== '23000' || ! in_array((int) ($claimError->errorInfo[1] ?? 0), [19, 1062], true)) {
                    throw $claimError;
                }
                try {
                    $existing = self::row($connection, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?'.($this->profile->driver === 'mysql' ? ' LOCK IN SHARE MODE' : ''), [$scope, $receipt]);
                } catch (Throwable $lookupError) {
                    $this->lastOutcome['secondary'] = $lookupError::class.': '.$lookupError->getMessage();
                    throw $claimError;
                }
                if ($existing === null) {
                    throw $claimError;
                }
                if ($existing['actor'] !== $actor || $existing['action'] !== $receiptAction || $existing['payload_hash'] !== $hash || $existing['completed_at'] === null || $existing['result'] === null) {
                    throw new CourseMutationRejected('mutation_id', 'This form has already been used for a different save. Reload the form before saving again.');
                }
                $result = self::decodeResult($existing['result'], $vault);
            }
            if (! isset($result)) {
                $result = $vault ? $this->writeVault($connection, substr($action, 6), $attributes, $documentId, $incarnation, $now) : ($branding
                    ? $this->writeBranding($connection, $attributes, $now)
                    : ($notice
                    ? $this->writeNotice($connection, $action, $courseId, $attributes, $photoAssetId, $documentId, $incarnation, $now)
                    : ($testimonial
                    ? $this->writeTestimonial($connection, $action, $courseId, $attributes, $photoAssetId, $documentId, $incarnation, $now)
                    : ($teacher
                    ? $this->writeTeacher($connection, $action, $courseId, $attributes, $photoAssetId, $documentId, $incarnation, $now)
                    : ($category
                    ? $this->writeCategory($connection, $action, $courseId, $attributes, $photoAssetId, $documentId, $incarnation, $now)
                    : ($action === 'blog.inverse'
                    ? $this->writeCourseBlogs($connection, $courseId, $faqIds ?? [], $now)
                    : ($blog
                    ? $this->writeBlog($connection, $action, $courseId, $attributes, $faqIds, $photoAssetId, $documentId, $incarnation, $now)
                    : ($inverseFaq
                    ? $this->writeFaq($connection, $action, $courseId, $attributes, $faqIds ?? [], $now)
                    : $this->writeCourse($connection, $action, $courseId, $attributes, $faqIds, $photoAssetId, $documentId, $incarnation, $now)))))))));
                if ($this->vaultEnabled && ! $vault) {
                    if ($photoAssetId !== null) {
                        $this->assertVaultSelection($connection, $photoAssetId);
                    }
                    if ($branding) {
                        foreach ($attributes as $change) {
                            if (isset($change['asset'])) {
                                $this->assertVaultSelection($connection, $change['asset']);
                            }
                        }
                    }
                }
                self::statement($connection, 'UPDATE cms_mutations SET result=?,completed_at=?,cache_pending=1 WHERE scope=? AND id=?', [json_encode($result, JSON_THROW_ON_ERROR), $now, $scope, $receipt]);
            }
            if ($caller === null) {
                $commitAttempted = true;
                $connection->commit();
            }
            $this->lastOutcome['state'] = $caller === null ? 'Committed' : 'Provisional';
            $result['state'] = $this->lastOutcome['state'];

            return $result;
        } catch (Throwable $primary) {
            $this->lastOutcome['state'] = $commitAttempted ? 'Attention' : 'Failed';
            if ($caller === null && $began && ! $commitAttempted) {
                try {
                    $connection->rollBack();
                    $this->lastOutcome['state'] = 'RolledBack';
                } catch (Throwable $rollbackError) {
                    $this->lastOutcome['secondary'] = $rollbackError::class.': '.$rollbackError->getMessage();
                    $this->lastOutcome['state'] = 'Attention';
                }
            }
            $connection = null;
            if ($commitAttempted) {
                try {
                    $observer = $this->profile->open();
                    $observed = self::row($observer, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?', [$scope, $receipt]);
                    if ($observed !== null && $observed['actor'] === $actor && $observed['action'] === $receiptAction && $observed['payload_hash'] === $hash && $observed['completed_at'] !== null && $observed['result'] !== null) {
                        $this->lastOutcome['state'] = 'CommittedAcknowledgementFailure';
                    }
                } catch (Throwable $observationError) {
                    $this->lastOutcome['secondary'] = $observationError::class.': '.$observationError->getMessage();
                }
            }

            throw $primary;
        } finally {
            $observer = null;
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    private static function assertVaultPath(mixed $path): void
    {
        if (! is_string($path) || strlen($path) > 512 || str_contains($path, '..') || preg_match('~[\\\\\x00-\x1f\x7f?#%:]~', $path)
            || (! str_starts_with($path, 'site/img/') && ! preg_match('~\Acms-managed/[0-9a-f-]{36}\.(jpg|png|gif|webp)\z~', $path))) {
            throw new CourseMutationRejected('media', 'Choose an existing Media Vault image.');
        }
    }

    private function assertVaultEngines(PDO $connection): void
    {
        if ($this->profile->driver !== 'mysql') {
            return;
        }
        $tables = ['cms_mutations', 'cms_media_assets', 'cms_asset_admissions', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references', 'cms_document_holds', 'courses', 'blog_posts', 'course_categories', 'teachers', 'testimonials', 'notices', 'site_settings', 'slug_redirects', 'join_now_queries', 'blog_course', 'course_faq', 'f_a_q_s'];
        $rows = self::rows($connection, 'SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('.implode(',', array_fill(0, count($tables), '?')).')', $tables);
        if (count($rows) !== count($tables)) {
            throw new RuntimeException('Media Vault requires the complete admitted CMS schema.');
        }
        foreach ($rows as $row) {
            if (strtoupper($row['ENGINE'] ?? '') !== 'INNODB') {
                throw new RuntimeException('Media Vault requires InnoDB for '.$row['TABLE_NAME'].'.');
            }
        }
    }

    private static function vaultGateId(string $path): string
    {
        $hash = hash('sha256', 'vault-path:'.$path);

        return substr($hash, 0, 8).'-'.substr($hash, 8, 4).'-4'.substr($hash, 13, 3).'-8'.substr($hash, 17, 3).'-'.substr($hash, 20, 12);
    }

    private function vaultGate(PDO $connection, string $path, string $now): void
    {
        try {
            self::statement($connection, 'INSERT INTO cms_mutations (scope,id,actor,action,payload_hash,result,cache_pending,completed_at) VALUES (?,?,?,?,?,?,0,?)', ['vault-gate/v1', self::vaultGateId($path), 'system', 'vault.gate', hash('sha256', $path), '{"generation":0}', $now]);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23000' || ! in_array((int) ($error->errorInfo[1] ?? 0), [19, 1062], true)) {
                throw $error;
            }
        }
        $row = self::row($connection, 'SELECT * FROM cms_mutations WHERE scope=? AND id=?'.($this->profile->driver === 'mysql' ? ' FOR UPDATE' : ''), ['vault-gate/v1', self::vaultGateId($path)]);
        $result = json_decode($row['result'] ?? '', true);
        if ($row === null || $row['actor'] !== 'system' || $row['action'] !== 'vault.gate' || $row['payload_hash'] !== hash('sha256', $path) || $row['completed_at'] === null || (int) $row['cache_pending'] !== 0 || ! is_int($result['generation'] ?? null)) {
            throw new RuntimeException('The Media Vault selection gate is inconsistent.');
        }
    }

    /** @return array<string, mixed> */
    private function vaultState(PDO $connection, string $path, bool $lock): array
    {
        $suffix = $lock && $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $gate = self::row($connection, 'SELECT result FROM cms_mutations WHERE scope=? AND id=?', ['vault-gate/v1', self::vaultGateId($path)]);
        $generation = json_decode($gate['result'] ?? '{"generation":0}', true, flags: JSON_THROW_ON_ERROR)['generation'];
        $asset = str_starts_with($path, 'cms-managed/') ? self::row($connection, 'SELECT * FROM cms_media_assets WHERE object_key=?'.$suffix, [substr($path, 12)]) : null;
        $pin = $asset === null ? null : self::row($connection, "SELECT d.*,h.id AS pin_id FROM cms_content_documents d JOIN cms_document_admissions a ON a.document_id=d.id JOIN cms_document_holds h ON h.document_id=d.id WHERE d.owner_type='vault' AND d.owner_key=? AND d.state='Ready' AND h.kind='VaultPin' AND h.audience='library' AND h.expires_at IS NULL", [$asset['id']]);
        $targets = [];
        foreach (['course' => ['courses', 'photo'], 'blog' => ['blog_posts', 'image'], 'category' => ['course_categories', 'image'], 'teacher' => ['teachers', 'photo'], 'testimonial' => ['testimonials', 'photo'], 'notice' => ['notices', 'image'], 'branding' => ['site_settings', 'value']] as $owner => [$table,$column]) {
            $exact = $this->profile->driver === 'mysql' ? ' AND CAST('.$column.' AS BINARY)=CAST(? AS BINARY)' : ' AND CAST('.$column.' AS BLOB)=CAST(? AS BLOB)';
            $predicate = $column.'=?'.$exact;
            $targets[$owner] = self::rows($connection, 'SELECT * FROM '.$table.' WHERE '.$predicate.' ORDER BY id', [$path, $path]);
            if ($suffix !== '') {
                $locked = [];
                foreach ($targets[$owner] as $target) {
                    $current = self::row($connection, 'SELECT * FROM '.$table.' WHERE id=? AND '.$predicate.$suffix, [(int) $target['id'], $path, $path]);
                    if ($current !== null) {
                        $locked[] = $current;
                    }
                }
                $currentIds = self::rows($connection, 'SELECT id FROM '.$table.' WHERE '.$predicate.' ORDER BY id', [$path, $path]);
                if (array_column($locked, 'id') !== array_column($currentIds, 'id')) {
                    throw new CourseMutationRejected('media', 'This image or its references changed. Reload the media library before replacing it.');
                }
                $targets[$owner] = $locked;
            }
        }

        return ['asset' => $asset, 'pin' => $pin, 'targets' => $targets, 'generation' => $generation, 'version' => hash('sha256', json_encode([$path, $generation, $asset, $pin, $targets], JSON_THROW_ON_ERROR))];
    }

    private function assertVaultSelection(PDO $connection, string $asset): void
    {
        $origin = self::row($connection, "SELECT id FROM cms_content_documents WHERE owner_type='vault' AND owner_key=?", [$asset]);
        if ($origin !== null && self::row($connection, "SELECT h.id FROM cms_document_holds h JOIN cms_document_admissions a ON a.document_id=h.document_id JOIN cms_content_documents d ON d.id=a.document_id WHERE d.owner_type='vault' AND d.owner_key=? AND d.state='Ready' AND h.kind='VaultPin' AND h.audience='library' AND h.expires_at IS NULL", [$asset]) === null) {
            throw new CourseMutationRejected('media', 'This image was removed from the media library. Reload and choose an available image.');
        }
    }

    /** @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    private function writeVault(PDO $connection, string $operation, array $input, string $documentId, string $incarnation, string $now): array
    {
        if ($operation === 'publish') {
            return $this->publishVault($connection, $input, $documentId, $incarnation);
        }
        if ($operation === 'purge') {
            $removed = 0;
            $protected = 0;
            foreach ($input['versions'] as $path => $version) {
                $change = $this->removeVault($connection, $path, $version, $now, true);
                $removed += $change['removed'];
                $protected += $change['protected'];
            }

            return ['owner' => 'vault', 'id' => $documentId, 'document_id' => null, 'state' => 'Provisional', 'removed' => $removed, 'protected' => $protected, 'affected' => 0];
        }
        if ($operation === 'remove') {
            return $this->removeVault($connection, $input['path'], $input['expected'], $now, false);
        }
        $path = $input['path'];
        $this->vaultGate($connection, $path, $now);
        $current = $this->vaultState($connection, $path, true);
        if ($current['version'] !== $input['expected']) {
            throw new CourseMutationRejected('media', 'This image or its references changed. Reload the media library before replacing it.');
        }
        if ($current['asset'] !== null && $current['pin'] === null) {
            throw new CourseMutationRejected('media', 'This image is no longer available for replacement.');
        }
        foreach ($current['targets'] as $owner => $rows) {
            if ($rows !== [] && ! ($this->vaultOwners[$owner] ?? false)) {
                throw new CourseMutationRejected('media', 'This image is used by a website section that is currently read-only.');
            }
            if ($owner === 'branding') {
                foreach ($rows as $row) {
                    if (! in_array($row['key'], $this->brandingKeys, true) || ! in_array($row['key'], BrandingFieldCatalogue::IMAGE_KEYS, true)) {
                        throw new CourseMutationRejected('media', 'This image has a setting reference that cannot be replaced here.');
                    }
                }
            }
        }
        $affected = 0;
        foreach ($current['targets'] as $owner => $rows) {
            foreach ($rows as $row) {
                $id = (int) $row['id'];
                $doc = self::uuid();
                $ownerIncarnation = self::uuid();
                match ($owner) {
                    'course' => $this->writeCourse($connection, 'save', $id, [], null, $input['asset'], $doc, $ownerIncarnation, $now),
                    'blog' => $this->writeBlog($connection, 'blog.save', $id, [], null, $input['asset'], $doc, $ownerIncarnation, $now),
                    'category' => $this->writeCategory($connection, 'category.save', $id, [], $input['asset'], $doc, $ownerIncarnation, $now),
                    'teacher' => $this->writeTeacher($connection, 'teacher.save', $id, [], $input['asset'], $doc, $ownerIncarnation, $now),
                    'testimonial' => $this->writeTestimonial($connection, 'testimonial.save', $id, [], $input['asset'], $doc, $ownerIncarnation, $now),
                    'notice' => $this->writeNotice($connection, 'notice.save', $id, [], $input['asset'], $doc, $ownerIncarnation, $now),
                    'branding' => $this->writeBranding($connection, [$row['key'] => ['value' => '', 'expected' => BrandingFieldCatalogue::version($row), 'asset' => $input['asset']]], $now),
                };
                $affected++;
            }
        }
        $result = $this->publishVault($connection, $input, $documentId, $incarnation);
        if ($current['pin'] !== null) {
            self::statement($connection, 'DELETE FROM cms_document_holds WHERE id=?', [$current['pin']['pin_id']]);
        }
        self::statement($connection, 'UPDATE cms_mutations SET result=? WHERE scope=? AND id=?', [json_encode(['generation' => $current['generation'] + 1], JSON_THROW_ON_ERROR), 'vault-gate/v1', self::vaultGateId($path)]);
        $result['affected'] = $affected;

        return $result;
    }

    /** @return array<string,mixed> */
    private function removeVault(PDO $connection, string $path, string $version, string $now, bool $unusedOnly): array
    {
        if (! str_starts_with($path, 'cms-managed/')) {
            throw new CourseMutationRejected('media', 'Legacy public files are retained; remove their website references separately.');
        }
        $this->vaultGate($connection, $path, $now);
        $current = $this->vaultState($connection, $path, true);
        if ($current['version'] !== $version) {
            throw new CourseMutationRejected('media', 'This image changed. Reload the media library before removing it.');
        }
        $asset = $current['asset'];
        $pin = $current['pin'];
        $protected = false;
        if ($unusedOnly && $pin !== null) {
            $protected = self::row($connection, 'SELECT document_id FROM cms_media_references WHERE asset_id=? AND document_id<>?', [$asset['id'], $pin['id']]) !== null;
            foreach ($current['targets'] as $rows) {
                if ($rows !== []) {
                    $protected = true;
                }
            }
        }
        if ($pin !== null && ! $protected) {
            self::statement($connection, 'DELETE FROM cms_document_holds WHERE id=?', [$pin['pin_id']]);
            self::statement($connection, 'UPDATE cms_mutations SET result=? WHERE scope=? AND id=?', [json_encode(['generation' => $current['generation'] + 1], JSON_THROW_ON_ERROR), 'vault-gate/v1', self::vaultGateId($path)]);
        }

        return ['owner' => 'vault', 'id' => $asset['id'] ?? self::vaultGateId($path), 'document_id' => null, 'path' => $path, 'state' => 'Provisional', 'removed' => (int) ($pin !== null && ! $protected), 'protected' => (int) $protected, 'affected' => 0];
    }

    /** @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function publishVault(PDO $connection, array $input, string $documentId, string $incarnation): array
    {
        $asset = self::row($connection, 'SELECT a.* FROM cms_media_assets a JOIN cms_asset_admissions x ON x.asset_id=a.id WHERE a.id=? AND a.state=?'.($this->profile->driver === 'mysql' ? ' FOR UPDATE' : ''), [$input['asset'], 'Ready']);
        if ($asset === null || ! preg_match('/\A[0-9a-f-]{36}\.(jpg|png|gif|webp)\z/', $asset['object_key']) || ! is_string($asset['sha256']) || ! preg_match('/\A[0-9a-f]{64}\z/', $asset['sha256']) || (int) $asset['byte_size'] <= 0) {
            throw new CourseMutationRejected('image', 'The uploaded image is no longer admitted.');
        }
        if (self::row($connection, "SELECT id FROM cms_content_documents WHERE owner_type='vault' AND owner_key=?", [$asset['id']]) !== null) {
            throw new CourseMutationRejected('image', 'This upload has already been registered. Reload before choosing another image.');
        }
        $payload = json_encode(['asset' => $asset['id'], 'name' => $input['name'], 'key' => $asset['object_key'], 'sha256' => $asset['sha256'], 'bytes' => (int) $asset['byte_size'], 'mime' => $asset['mime_type']], JSON_THROW_ON_ERROR);
        $manifest = [['asset' => $asset['id'], 'slot' => 'image']];
        self::insert($connection, 'cms_content_documents', ['id' => $documentId, 'state' => 'Ready', 'owner_type' => 'vault', 'owner_key' => $asset['id'], 'owner_incarnation' => $incarnation, 'revision' => 1, 'coverage_version' => 1, 'payload' => $payload, 'payload_hash' => hash('sha256', $payload), 'manifest_hash' => hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR))]);
        self::statement($connection, 'INSERT INTO cms_document_admissions (document_id) VALUES (?)', [$documentId]);
        self::statement($connection, 'INSERT INTO cms_media_references (document_id,asset_id,slot) VALUES (?,?,?)', [$documentId, $asset['id'], 'image']);
        self::statement($connection, 'INSERT INTO cms_document_holds (id,document_id,kind,audience,expires_at) VALUES (?,?,?,?,NULL)', [self::uuid(), $documentId, 'VaultPin', 'library']);

        return ['owner' => 'vault', 'id' => $asset['id'], 'document_id' => $documentId, 'path' => 'cms-managed/'.$asset['object_key'], 'state' => 'Provisional', 'removed' => 0, 'protected' => 0, 'affected' => 0];
    }

    /** @param list<string|int|null> $values
     * @return list<array<string,mixed>>
     */
    private static function rows(PDO $connection, string $sql, array $values): array
    {
        $statement = null;
        try {
            $statement = $connection->prepare($sql);
            $statement->execute($values);

            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } finally {
            $statement = null;
        }
    }

    /**
     * Parent FAQ and its complete inverse membership share the existing receipt/root.
     * Each affected Course uses the same forward document/history/pivot SQL plan.
     *
     * @param  array<string, string|int|bool|null>  $attributes
     * @param  list<int>  $courseIds
     * @return array<string, mixed>
     */
    private function writeFaq(PDO $connection, string $action, ?int $faqId, array $attributes, array $courseIds, string $now): array
    {
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $old = $faqId === null ? null : self::row($connection, 'SELECT * FROM f_a_q_s WHERE id=?'.$lock, [$faqId]);
        if ($faqId !== null && $old === null) {
            throw new CourseMutationRejected('faq', 'The FAQ no longer exists.');
        }
        $current = $faqId === null ? [] : self::ids($connection, 'SELECT course_id FROM course_faq WHERE faq_id=?'.$lock, [$faqId]);
        $desired = $action === 'faq.delete' ? [] : $courseIds;
        $data = $old === null ? $attributes : array_replace(array_intersect_key($old, array_flip(self::FaqFields)), $attributes);
        $data += ['status' => 'inactive', 'order_priority' => 0];
        if ($data['status'] !== 'active' && array_diff($desired, $current) !== []) {
            throw new CourseMutationRejected('courses', 'A newly assigned FAQ must be active.');
        }
        if ($action === 'faq.save') {
            $data['updated_at'] = $now;
            if ($old === null) {
                $data['created_at'] = $now;
                self::insert($connection, 'f_a_q_s', $data);
                $faqId = (int) $connection->lastInsertId();
            } else {
                self::update($connection, 'f_a_q_s', $data, $faqId);
            }
        }
        $affected = array_values(array_unique([...$current, ...$desired]));
        sort($affected);
        foreach ($affected as $id) {
            $course = self::row($connection, 'SELECT id,status FROM courses WHERE id=?'.$lock, [$id]);
            if ($course === null || (! in_array($id, $current, true) && $course['status'] !== 'active')) {
                throw new CourseMutationRejected('courses', 'New Course selections must refer to an active Course.');
            }
            $selection = self::ids($connection, 'SELECT faq_id FROM course_faq WHERE course_id=?', [$id]);
            $selection = array_values(array_diff($selection, [$faqId]));
            if (in_array($id, $desired, true)) {
                $selection[] = $faqId;
            }
            sort($selection);
            $this->writeCourse($connection, 'save', $id, [], $selection, null, self::uuid(), self::uuid(), $now);
        }
        if ($action === 'faq.delete') {
            self::statement($connection, 'DELETE FROM f_a_q_s WHERE id=?', [$faqId]);
        }

        return ['id' => $faqId, 'document_id' => null, 'state' => 'Provisional', 'entity' => 'faq',
            'pivots' => ['attached' => array_values(array_diff($desired, $current)), 'detached' => array_values(array_diff($current, $desired)), 'updated' => []]];
    }

    /** @param list<int> $blogIds
     * @return array<string, mixed>
     */
    private function writeCourseBlogs(PDO $connection, int $courseId, array $blogIds, string $now): array
    {
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $course = self::row($connection, 'SELECT status FROM courses WHERE id=?', [$courseId]);
        if ($course === null) {
            throw new CourseMutationRejected('course', 'The Course no longer exists.');
        }
        $current = self::ids($connection, 'SELECT blog_id FROM blog_course WHERE course_id=?', [$courseId]);
        $affected = array_values(array_unique([...$current, ...$blogIds]));
        sort($affected);
        foreach ($affected as $blogId) {
            if (self::row($connection, 'SELECT * FROM blog_posts WHERE id=?'.$lock, [$blogId]) === null) {
                throw new CourseMutationRejected('blog', 'The article no longer exists.');
            }
        }
        $courseIds = [$courseId];
        foreach ($affected as $blogId) {
            $courseIds = [...$courseIds, ...self::ids($connection, 'SELECT course_id FROM blog_course WHERE blog_id=?', [$blogId])];
        }
        $courseIds = array_values(array_unique($courseIds));
        sort($courseIds);
        foreach ($courseIds as $selectedCourseId) {
            $selectedCourse = self::row($connection, 'SELECT status FROM courses WHERE id=?'.$lock, [$selectedCourseId]);
            if ($selectedCourseId === $courseId) {
                $course = $selectedCourse;
            }
        }
        if ($course === null) {
            throw new CourseMutationRejected('course', 'The Course no longer exists.');
        }
        $current = self::ids($connection, 'SELECT blog_id FROM blog_course WHERE course_id=?', [$courseId]);
        if (array_diff($current, $affected) !== []) {
            throw new CourseMutationRejected('blogs', 'The Blog selection changed concurrently. Reload it before saving again.');
        }
        if ($course['status'] !== 'active' && array_diff($blogIds, $current) !== []) {
            throw new CourseMutationRejected('courses', 'New Course selections must refer to an active Course.');
        }
        $affected = array_values(array_unique([...$current, ...$blogIds]));
        sort($affected);
        foreach ($affected as $blogId) {
            $selection = self::ids($connection, 'SELECT course_id FROM blog_course WHERE blog_id=?', [$blogId]);
            $selection = array_values(array_diff($selection, [$courseId]));
            if (in_array($blogId, $blogIds, true)) {
                $selection[] = $courseId;
            }
            sort($selection);
            $this->writeBlog($connection, 'blog.save', $blogId, [], $selection, null, self::uuid(), self::uuid(), $now);
        }

        return ['id' => $courseId, 'document_id' => null, 'state' => 'Provisional', 'entity' => 'blog-course',
            'pivots' => ['attached' => array_values(array_diff($blogIds, $current)), 'detached' => array_values(array_diff($current, $blogIds)), 'updated' => []]];
    }

    /**
     * Blog parent, history, complete Course selection and immutable image authority share one root.
     * Transport-only _slug_input and _publish_now bind CMS intent before server defaults.
     *
     * @param  array<string, string|int|bool|null>  $attributes
     * @param  ?list<int>  $courseIds
     * @return array<string, mixed>
     */
    private function writeBlog(PDO $connection, string $action, ?int $blogId, array $attributes, ?array $courseIds, ?string $imageAssetId, string $documentId, string $incarnation, string $now): array
    {
        $slugInput = $attributes['_slug_input'] ?? null;
        $publishNow = $attributes['_publish_now'] ?? false;
        unset($attributes['_slug_input'], $attributes['_publish_now']);
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $old = $blogId === null ? null : self::row($connection, 'SELECT * FROM blog_posts WHERE id=?'.$lock, [$blogId]);
        if ($blogId !== null && $old === null) {
            throw new CourseMutationRejected('blog', 'The article no longer exists.');
        }
        if ($action === 'blog.delete') {
            self::statement($connection, 'DELETE FROM slug_redirects WHERE redirectable_type=? AND redirectable_id=?', ['App\\Models\\BlogPost', $blogId]);
            self::statement($connection, 'DELETE FROM blog_course WHERE blog_id=?', [$blogId]);
            self::statement($connection, 'DELETE FROM blog_posts WHERE id=?', [$blogId]);

            return ['id' => $blogId, 'document_id' => null, 'state' => 'Provisional'];
        }
        if ($action === 'blog.toggle') {
            $attributes['status'] = $old['status'] === 'published' ? 'draft' : 'published';
        }
        if ($imageAssetId !== null) {
            $asset = self::row($connection, 'SELECT object_key FROM cms_media_assets WHERE id=? AND state=?'.$lock, [$imageAssetId, 'Ready']);
            if ($asset === null) {
                throw new CourseMutationRejected('image', 'The uploaded image is no longer available. Please select it again.');
            }
            $attributes['image'] = 'cms-managed/'.$asset['object_key'];
        } elseif ($old !== null && ! array_key_exists('image', $attributes)) {
            $imageAssetId = $old['image_asset_id'];
        }
        $data = $old === null ? $attributes : array_replace(array_intersect_key($old, array_flip(self::BlogFields)), $attributes);
        $data += ['status' => 'draft', 'image' => null, 'published_at' => null];
        if (! in_array($data['status'], ['draft', 'published'], true)) {
            throw new CourseMutationRejected('status', 'Choose draft or published.');
        }
        if (($action === 'blog.toggle' || $publishNow) && $data['status'] === 'published' && $data['published_at'] === null) {
            $data['published_at'] = $now;
        }
        if (! is_string($data['slug'] ?? null) || ! preg_match('/\A[a-zA-Z0-9_-]+\z/D', $data['slug'])) {
            throw new CourseMutationRejected('slug', 'Choose a valid article URL slug.');
        }
        $conflictingHistory = self::row($connection, 'SELECT redirectable_id FROM slug_redirects WHERE redirectable_type=? AND old_slug=?'.$lock, ['App\\Models\\BlogPost', $data['slug']]);
        if ($conflictingHistory !== null && (int) $conflictingHistory['redirectable_id'] !== $blogId) {
            throw new CourseMutationRejected('slug', 'This URL slug has already been used by another article.');
        }
        $conflictingPost = self::row($connection, 'SELECT id FROM blog_posts WHERE slug=?'.$lock, [$data['slug']]);
        if ($conflictingPost !== null && (int) $conflictingPost['id'] !== $blogId) {
            throw new CourseMutationRejected('slug', 'This URL slug is already used by another article.');
        }
        $data['owner_incarnation'] = $old['owner_incarnation'] ?? $incarnation;
        $data['content_revision'] = ($old['content_revision'] ?? 0) + 1;
        $data['image_asset_id'] = $imageAssetId;
        $data['updated_at'] = $now;
        $data['created_at'] = $old['created_at'] ?? $now;
        if ($old === null) {
            self::insert($connection, 'blog_posts', $data);
            $blogId = (int) $connection->lastInsertId();
        } else {
            self::update($connection, 'blog_posts', $data, $blogId);
            if ($old['slug'] !== $data['slug']) {
                self::statement($connection, 'DELETE FROM slug_redirects WHERE redirectable_type=? AND old_slug=? AND redirectable_id=?', ['App\\Models\\BlogPost', $data['slug'], $blogId]);
                self::statement($connection, 'INSERT INTO slug_redirects (redirectable_type,redirectable_id,old_slug,created_at,updated_at) VALUES (?,?,?,?,?)', ['App\\Models\\BlogPost', $blogId, $old['slug'], $now, $now]);
            }
        }
        $current = self::ids($connection, 'SELECT course_id FROM blog_course WHERE blog_id=?', [$blogId]);
        $changes = ['attached' => [], 'detached' => [], 'updated' => []];
        if ($courseIds !== null) {
            foreach ($courseIds as $courseId) {
                $course = self::row($connection, 'SELECT status FROM courses WHERE id=?'.$lock, [$courseId]);
                if ($course === null || ($course['status'] !== 'active' && ! in_array($courseId, $current, true))) {
                    throw new CourseMutationRejected('courses', 'New Course selections must refer to an active Course.');
                }
            }
            $changes['attached'] = array_values(array_diff($courseIds, $current));
            $changes['detached'] = array_values(array_diff($current, $courseIds));
            self::statement($connection, 'DELETE FROM blog_course WHERE blog_id=?', [$blogId]);
            foreach ($courseIds as $courseId) {
                self::statement($connection, 'INSERT INTO blog_course (blog_id,course_id) VALUES (?,?)', [$blogId, $courseId]);
            }
        }
        $payload = json_encode(array_intersect_key($data, array_flip(self::BlogFields)), JSON_THROW_ON_ERROR);
        $manifest = $imageAssetId === null ? [] : [['asset' => $imageAssetId, 'slot' => 'image']];
        self::insert($connection, 'cms_content_documents', [
            'id' => $documentId, 'state' => 'Ready', 'owner_type' => 'blog', 'owner_key' => (string) $blogId,
            'owner_incarnation' => $data['owner_incarnation'], 'revision' => $data['content_revision'],
            'coverage_version' => 1, 'payload' => $payload, 'payload_hash' => hash('sha256', $payload),
            'manifest_hash' => hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR)),
        ]);
        self::statement($connection, 'INSERT INTO cms_document_admissions (document_id) VALUES (?)', [$documentId]);
        if ($imageAssetId !== null) {
            self::statement($connection, 'INSERT INTO cms_media_references (document_id,asset_id,slot) VALUES (?,?,?)', [$documentId, $imageAssetId, 'image']);
        }
        self::statement($connection, 'UPDATE blog_posts SET current_document_id=? WHERE id=?', [$documentId, $blogId]);

        return ['id' => $blogId, 'document_id' => $documentId, 'state' => 'Provisional',
            'attributes' => $data + ['id' => $blogId, 'current_document_id' => $documentId], 'pivots' => $changes, 'slug_input' => $slugInput];
    }

    /**
     * Match Course -> Teacher lock order. Recheck membership under the Teacher lock;
     * a new participant rejects instead of acquiring a Course lock after its Teacher.
     *
     * @param  array<string, string|int|bool|null>  $attributes
     * @return array<string, mixed>
     */
    /**
     * The reserved receipt row serializes publication, including an initially empty Notice set.
     * It remains in the same native root/savepoint; no cache lease or external lock is involved.
     *
     * @param  array<string, string|int|bool|null>  $attributes
     * @return array<string, mixed>
     */
    /** @param array<string, array{value: string, expected: string, asset: ?string}> $changes */
    private function writeBranding(PDO $connection, array $changes, string $now): array
    {
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $settings = [];
        foreach ($changes as $key => $change) {
            $old = self::row($connection, 'SELECT * FROM site_settings WHERE `key`=?'.$lock, [$key]);
            if ($old === null) {
                $claim = $connection->prepare($this->profile->driver === 'mysql'
                    ? 'INSERT IGNORE INTO site_settings (`key`,value,type,created_at,updated_at) VALUES (?,?,?,?,?)'
                    : 'INSERT OR IGNORE INTO site_settings (`key`,value,type,created_at,updated_at) VALUES (?,?,?,?,?)');
                try {
                    $claim->execute([$key, '', 'text', $now, $now]);
                    $created = $claim->rowCount() === 1;
                } finally {
                    $claim = null;
                }
                $old = self::row($connection, 'SELECT * FROM site_settings WHERE `key`=?'.$lock, [$key]);
            } else {
                $created = false;
            }
            if ($old === null || $old['key'] !== $key || ! hash_equals(BrandingFieldCatalogue::version($created ? null : $old), $change['expected'])) {
                throw new CourseMutationRejected('branding_versions', 'These settings changed after this form was opened. Reload the Branding form before saving again.');
            }
            $assetId = $change['asset'];
            $value = $change['value'];
            if ($assetId === null && $value === '' && in_array($key, BrandingFieldCatalogue::IMAGE_KEYS, true) && ! in_array($key, BrandingFieldCatalogue::REMOVABLE_IMAGE_KEYS, true)) {
                throw new CourseMutationRejected($key, 'Select an image to replace this Branding asset.');
            }
            if ($assetId !== null) {
                $asset = self::row($connection, 'SELECT object_key FROM cms_media_assets WHERE id=? AND state=?'.$lock, [$assetId, 'Ready']);
                if ($asset === null) {
                    throw new CourseMutationRejected($key, 'The prepared Branding image is no longer available.');
                }
                $value = 'cms-managed/'.$asset['object_key'];
            }
            $type = in_array($key, BrandingFieldCatalogue::IMAGE_KEYS, true) ? 'image' : 'text';
            $incarnation = $old['owner_incarnation'] ?? self::uuid();
            $revision = (int) $old['content_revision'] + 1;
            $documentId = self::uuid();
            $payload = json_encode(['key' => $key, 'value' => $value, 'type' => $type], JSON_THROW_ON_ERROR);
            $manifest = $assetId === null ? [] : [['asset' => $assetId, 'slot' => 'image']];
            self::insert($connection, 'cms_content_documents', ['id' => $documentId, 'state' => 'Ready', 'owner_type' => 'branding', 'owner_key' => (string) $old['id'], 'owner_incarnation' => $incarnation, 'revision' => $revision, 'coverage_version' => 1, 'payload' => $payload, 'payload_hash' => hash('sha256', $payload), 'manifest_hash' => hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR))]);
            self::statement($connection, 'INSERT INTO cms_document_admissions (document_id) VALUES (?)', [$documentId]);
            if ($assetId !== null) {
                self::statement($connection, 'INSERT INTO cms_media_references (document_id,asset_id,slot) VALUES (?,?,?)', [$documentId, $assetId, 'image']);
            }
            self::update($connection, 'site_settings', ['value' => $value, 'type' => $type, 'owner_incarnation' => $incarnation, 'content_revision' => $revision, 'current_document_id' => $documentId, 'image_asset_id' => $assetId, 'updated_at' => $now], (int) $old['id']);
            $settings[$key] = ['id' => (int) $old['id'], 'value' => $value, 'document_id' => $documentId, 'revision' => $revision];
        }

        return ['id' => reset($settings)['id'], 'document_id' => null, 'state' => 'Provisional', 'settings' => $settings];
    }

    private function writeNotice(PDO $connection, string $action, ?int $noticeId, array $attributes, ?string $imageAssetId, string $documentId, string $incarnation, string $now): array
    {
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $gate = ['notice/publication/v1', '00000000-0000-4000-8000-000000000001', 'system', 'notice.publication', hash('sha256', 'notice/publication/v1'), '{}', $now];
        $gateSql = 'INSERT INTO cms_mutations (scope,id,actor,action,payload_hash,result,completed_at,cache_pending) VALUES (?,?,?,?,?,?,?,0)';
        self::statement($connection, $this->profile->driver === 'mysql' ? $gateSql.' ON DUPLICATE KEY UPDATE id=id' : str_replace('INSERT INTO', 'INSERT OR IGNORE INTO', $gateSql), $gate);
        $old = $noticeId === null ? null : self::row($connection, 'SELECT * FROM notices WHERE id=?'.$lock, [$noticeId]);
        if ($noticeId !== null && $old === null) {
            throw new CourseMutationRejected('notice', 'The notice no longer exists.');
        }
        if (array_key_exists('_expected_revision', $attributes)) {
            if (! is_int($attributes['_expected_revision']) || $attributes['_expected_revision'] !== (int) ($old['content_revision'] ?? 0)) {
                throw new CourseMutationRejected('notice_revision', 'This notice was changed by another edit. Reload it before saving again.');
            }
            unset($attributes['_expected_revision']);
        }
        if ($action === 'notice.delete') {
            self::statement($connection, 'DELETE FROM notices WHERE id=?', [$noticeId]);

            return ['id' => $noticeId, 'document_id' => null, 'state' => 'Provisional'];
        }
        $reset = $attributes['_reset_dismissal'] ?? false;
        if (! is_bool($reset)) {
            throw new InvalidArgumentException('Notice dismissal reset requires explicit boolean intent.');
        }
        unset($attributes['_reset_dismissal']);
        if ($action === 'notice.toggle') {
            $attributes['status'] = $old['status'] === 'active' ? 'inactive' : 'active';
        }
        if ($imageAssetId !== null) {
            $asset = self::row($connection, 'SELECT object_key FROM cms_media_assets WHERE id=? AND state=?'.$lock, [$imageAssetId, 'Ready']);
            if ($asset === null) {
                throw new CourseMutationRejected('image', 'The uploaded image is no longer available. Please select it again.');
            }
            $attributes['image'] = 'cms-managed/'.$asset['object_key'];
        } elseif ($old !== null && ! array_key_exists('image', $attributes)) {
            $imageAssetId = $old['image_asset_id'];
        }
        $data = $old === null ? $attributes : array_replace(array_intersect_key($old, array_flip(self::NoticeFields)), $attributes);
        $data += ['subtitle' => null, 'image' => null, 'badge' => null, 'link' => null, 'button_text' => null, 'status' => 'active', 'display_type' => 'popup', 'is_urgent' => 0, 'starts_at' => null, 'expires_at' => null, 'display_version' => 1, 'trigger_mode' => 'delay_or_scroll', 'delay_seconds' => 10, 'scroll_threshold' => 25, 'dismissal_hours' => 12, 'excluded_paths' => '/join-now'];
        foreach (['title' => 60, 'subtitle' => 160, 'badge' => 20, 'link' => 500, 'button_text' => 50, 'excluded_paths' => 1000] as $field => $maximum) {
            if (($field === 'title' && (! is_string($data[$field] ?? null) || trim($data[$field]) === '')) || (isset($data[$field]) && (! is_string($data[$field]) || mb_strlen($data[$field]) > $maximum))) {
                throw new CourseMutationRejected($field, 'Please enter valid notice text within the existing field limit.');
            }
        }
        foreach (['status' => ['active', 'inactive'], 'display_type' => ['bar', 'popup', 'standard'], 'trigger_mode' => ['immediate', 'delay', 'scroll', 'delay_or_scroll']] as $field => $values) {
            if (! in_array($data[$field], $values, true)) {
                throw new CourseMutationRejected($field, 'Choose an existing notice option.');
            }
        }
        foreach (['delay_seconds' => [0, 60], 'scroll_threshold' => [0, 100], 'dismissal_hours' => [1, 720]] as $field => [$minimum, $maximum]) {
            if (filter_var($data[$field], FILTER_VALIDATE_INT) === false || $data[$field] < $minimum || $data[$field] > $maximum) {
                throw new CourseMutationRejected($field, 'Choose a value within the existing notice limits.');
            }
        }
        foreach (['starts_at', 'expires_at'] as $field) {
            if ($data[$field] !== null) {
                $date = is_string($data[$field]) ? \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $data[$field], new \DateTimeZone('UTC')) : false;
                if ($date === false || $date->format('Y-m-d H:i:s') !== $data[$field] || $data[$field] < '1970-01-01 00:00:00' || $data[$field] > '2038-01-18 23:59:59') {
                    throw new CourseMutationRejected($field, 'Choose a valid notice date.');
                }
            }
        }
        if ($data['starts_at'] !== null && $data['expires_at'] !== null && $data['expires_at'] < $data['starts_at']) {
            throw new CourseMutationRejected('expires_at', 'Expiry must follow the notice start.');
        }
        $activation = $data['status'] === 'active' && ($old === null || $old['status'] !== 'active' || $old['display_type'] !== $data['display_type']);
        $contentChanged = false;
        foreach (['title', 'subtitle', 'badge', 'image', 'link', 'button_text', 'display_type'] as $field) {
            $contentChanged = $contentChanged || ($old !== null && (string) ($old[$field] ?? '') !== (string) ($data[$field] ?? ''));
        }
        $data['display_version'] = $old === null ? 1 : ((int) $old['display_version'] + (int) ($activation || $contentChanged || $reset));
        if ($activation) {
            $surface = $data['display_type'] === 'bar' ? ['bar', 'bar'] : ['popup', 'standard'];
            $peerIds = self::ids($connection, 'SELECT id FROM notices WHERE status=? AND display_type IN (?,?) AND id<>? ORDER BY id', ['active', ...$surface, $noticeId ?? 0]);
            $peers = [];
            foreach ($peerIds as $peerId) {
                $peer = self::row($connection, 'SELECT id,status,display_type,starts_at,expires_at FROM notices WHERE id=?'.$lock, [$peerId]);
                if ($peer !== null && $peer['status'] === 'active' && in_array($peer['display_type'], $surface, true)) {
                    $peers[] = $peer;
                }
            }
            $publicationDecisionTime = gmdate('Y-m-d H:i:s');
            if (($data['starts_at'] === null || $data['starts_at'] <= $publicationDecisionTime) && ($data['expires_at'] === null || $data['expires_at'] >= $publicationDecisionTime)) {
                foreach ($peers as $peer) {
                    if (($peer['starts_at'] === null || $peer['starts_at'] <= $publicationDecisionTime) && ($peer['expires_at'] === null || $peer['expires_at'] >= $publicationDecisionTime)) {
                        $this->writeNotice($connection, 'notice.save', (int) $peer['id'], ['status' => 'inactive'], null, self::uuid(), self::uuid(), $now);
                    }
                }
            }
        }
        $data['owner_incarnation'] = $old['owner_incarnation'] ?? $incarnation;
        $data['content_revision'] = ($old['content_revision'] ?? 0) + 1;
        $data['image_asset_id'] = $imageAssetId;
        $data['created_at'] = $old['created_at'] ?? $now;
        $data['updated_at'] = $now;
        if ($old === null) {
            self::insert($connection, 'notices', $data);
            $noticeId = (int) $connection->lastInsertId();
        } else {
            self::update($connection, 'notices', $data, $noticeId);
        }
        $payload = json_encode(array_intersect_key($data, array_flip(self::NoticeFields)), JSON_THROW_ON_ERROR);
        $manifest = $imageAssetId === null ? [] : [['asset' => $imageAssetId, 'slot' => 'image']];
        self::insert($connection, 'cms_content_documents', ['id' => $documentId, 'state' => 'Ready', 'owner_type' => 'notice', 'owner_key' => (string) $noticeId, 'owner_incarnation' => $data['owner_incarnation'], 'revision' => $data['content_revision'], 'coverage_version' => 1, 'payload' => $payload, 'payload_hash' => hash('sha256', $payload), 'manifest_hash' => hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR))]);
        self::statement($connection, 'INSERT INTO cms_document_admissions (document_id) VALUES (?)', [$documentId]);
        if ($imageAssetId !== null) {
            self::statement($connection, 'INSERT INTO cms_media_references (document_id,asset_id,slot) VALUES (?,?,?)', [$documentId, $imageAssetId, 'image']);
        }
        self::statement($connection, 'UPDATE notices SET current_document_id=? WHERE id=?', [$documentId, $noticeId]);

        return ['id' => $noticeId, 'document_id' => $documentId, 'state' => 'Provisional', 'attributes' => $data + ['id' => $noticeId, 'current_document_id' => $documentId]];
    }

    private function writeTestimonial(PDO $connection, string $action, ?int $testimonialId, array $attributes, ?string $photoAssetId, string $documentId, string $incarnation, string $now): array
    {
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $observed = $testimonialId === null ? null : self::row($connection, 'SELECT course_id FROM testimonials WHERE id=?', [$testimonialId]);
        $selectedCourse = array_key_exists('course_id', $attributes) ? $attributes['course_id'] : ($observed['course_id'] ?? null);
        $courseIds = [];
        foreach ([$observed['course_id'] ?? null, $selectedCourse] as $id) {
            if ($id !== null && ! in_array((int) $id, $courseIds, true)) {
                $courseIds[] = (int) $id;
            }
        }
        sort($courseIds, SORT_NUMERIC);
        $selectedName = null;
        foreach ($courseIds as $id) {
            $course = self::row($connection, 'SELECT name FROM courses WHERE id=?'.$lock, [$id]);
            if ($id == $selectedCourse) {
                if ($course === null) {
                    throw new CourseMutationRejected('course_id', 'The selected course no longer exists.');
                }
                $selectedName = $course['name'];
            }
        }
        $old = $testimonialId === null ? null : self::row($connection, 'SELECT * FROM testimonials WHERE id=?'.$lock, [$testimonialId]);
        if ($testimonialId !== null && $old === null) {
            throw new CourseMutationRejected('testimonial', 'The testimonial no longer exists.');
        }
        if (($old['course_id'] ?? null) != ($observed['course_id'] ?? null)) {
            throw new CourseMutationRejected('course_id', 'The course assignment changed concurrently. Reload the testimonial before saving again.');
        }
        if (array_key_exists('_expected_revision', $attributes)) {
            if (! is_int($attributes['_expected_revision']) || $attributes['_expected_revision'] !== (int) ($old['content_revision'] ?? 0)) {
                throw new CourseMutationRejected('testimonial_revision', 'This testimonial was changed by another edit. Reload it before saving again.');
            }
            unset($attributes['_expected_revision']);
        }
        if ($action === 'testimonial.delete') {
            self::statement($connection, 'DELETE FROM testimonials WHERE id=?', [$testimonialId]);

            return ['id' => $testimonialId, 'document_id' => null, 'state' => 'Provisional'];
        }
        if ($action === 'testimonial.toggle') {
            $attributes['status'] = $old['status'] === 'active' ? 'inactive' : 'active';
        }
        if ($action === 'testimonial.featured') {
            $attributes['is_featured'] = ! $old['is_featured'];
        }
        if ($selectedCourse !== null) {
            $attributes['course_name'] = $selectedName;
        }
        if ($photoAssetId !== null) {
            $asset = self::row($connection, 'SELECT object_key FROM cms_media_assets WHERE id=? AND state=?'.$lock, [$photoAssetId, 'Ready']);
            if ($asset === null) {
                throw new CourseMutationRejected('photo', 'The uploaded image is no longer available. Please select it again.');
            }
            $attributes['photo'] = 'cms-managed/'.$asset['object_key'];
        } elseif ($old !== null && ! array_key_exists('photo', $attributes)) {
            $photoAssetId = $old['photo_asset_id'];
        }
        $data = $old === null ? $attributes : array_replace(array_intersect_key($old, array_flip(self::TestimonialFields)), $attributes);
        $data += ['course_id' => null, 'course_name' => null, 'status' => 'active', 'is_featured' => 0, 'photo' => null, 'rating' => 5];
        if (! is_string($data['student_name'] ?? null) || trim($data['student_name']) === '' || mb_strlen($data['student_name']) > 255) {
            throw new CourseMutationRejected('student_name', 'Please enter a student name of at most 255 characters.');
        }
        if (! is_string($data['content'] ?? null) || trim($data['content']) === '' || mb_strlen($data['content']) > 10000) {
            throw new CourseMutationRejected('content', 'Please enter the original quote of at most 10000 characters.');
        }
        if (filter_var($data['rating'], FILTER_VALIDATE_INT) === false || $data['rating'] < 1 || $data['rating'] > 5) {
            throw new CourseMutationRejected('rating', 'Rating must be an integer from 1 to 5.');
        }
        if (! in_array($data['status'], ['active', 'inactive'], true)) {
            throw new CourseMutationRejected('status', 'Testimonial status must be active or inactive.');
        }
        $data['owner_incarnation'] = $old['owner_incarnation'] ?? $incarnation;
        $data['content_revision'] = ($old['content_revision'] ?? 0) + 1;
        $data['photo_asset_id'] = $photoAssetId;
        $data['created_at'] = $old['created_at'] ?? $now;
        $data['updated_at'] = $now;
        if ($old === null) {
            self::insert($connection, 'testimonials', $data);
            $testimonialId = (int) $connection->lastInsertId();
        } else {
            self::update($connection, 'testimonials', $data, $testimonialId);
        }
        $payload = json_encode(array_intersect_key($data, array_flip(self::TestimonialFields)), JSON_THROW_ON_ERROR);
        $manifest = $photoAssetId === null ? [] : [['asset' => $photoAssetId, 'slot' => 'photo']];
        self::insert($connection, 'cms_content_documents', [
            'id' => $documentId, 'state' => 'Ready', 'owner_type' => 'testimonial', 'owner_key' => (string) $testimonialId,
            'owner_incarnation' => $data['owner_incarnation'], 'revision' => $data['content_revision'],
            'coverage_version' => 1, 'payload' => $payload, 'payload_hash' => hash('sha256', $payload),
            'manifest_hash' => hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR)),
        ]);
        self::statement($connection, 'INSERT INTO cms_document_admissions (document_id) VALUES (?)', [$documentId]);
        if ($photoAssetId !== null) {
            self::statement($connection, 'INSERT INTO cms_media_references (document_id,asset_id,slot) VALUES (?,?,?)', [$documentId, $photoAssetId, 'photo']);
        }
        self::statement($connection, 'UPDATE testimonials SET current_document_id=? WHERE id=?', [$documentId, $testimonialId]);

        return ['id' => $testimonialId, 'document_id' => $documentId, 'state' => 'Provisional',
            'attributes' => $data + ['id' => $testimonialId, 'current_document_id' => $documentId]];
    }

    private function writeTeacher(PDO $connection, string $action, ?int $teacherId, array $attributes, ?string $photoAssetId, string $documentId, string $incarnation, string $now): array
    {
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $participants = $teacherId === null ? [] : self::ids($connection, 'SELECT id FROM courses WHERE teacher_id=? ORDER BY id', [$teacherId]);
        foreach ($participants as $courseId) {
            self::row($connection, 'SELECT id FROM courses WHERE id=?'.$lock, [$courseId]);
        }
        $old = $teacherId === null ? null : self::row($connection, 'SELECT * FROM teachers WHERE id=?'.$lock, [$teacherId]);
        if ($teacherId !== null && $old === null) {
            throw new CourseMutationRejected('teacher', 'The teacher no longer exists.');
        }
        $current = $teacherId === null ? [] : self::ids($connection, 'SELECT id FROM courses WHERE teacher_id=? ORDER BY id', [$teacherId]);
        if (array_diff($current, $participants) !== []) {
            throw new CourseMutationRejected('courses', 'Course assignments changed concurrently. Reload the teacher before saving again.');
        }
        if (array_key_exists('_expected_revision', $attributes)) {
            if (! is_int($attributes['_expected_revision']) || $attributes['_expected_revision'] !== (int) ($old['content_revision'] ?? 0)) {
                throw new CourseMutationRejected('teacher_revision', 'This teacher was changed by another edit. Reload the profile before saving again.');
            }
            unset($attributes['_expected_revision']);
        }
        if ($action === 'teacher.delete') {
            foreach ($current as $courseId) {
                $this->writeCourse($connection, 'save', $courseId, ['teacher_id' => null], null, null, self::uuid(), self::uuid(), $now);
            }
            self::statement($connection, 'DELETE FROM teachers WHERE id=?', [$teacherId]);

            return ['id' => $teacherId, 'document_id' => null, 'state' => 'Provisional'];
        }
        if ($action === 'teacher.toggle') {
            $attributes['status'] = $old['status'] === 'active' ? 'inactive' : 'active';
        }
        if ($action === 'teacher.featured') {
            $attributes['is_featured'] = ! $old['is_featured'];
        }
        if ($photoAssetId !== null) {
            $asset = self::row($connection, 'SELECT object_key FROM cms_media_assets WHERE id=? AND state=?'.$lock, [$photoAssetId, 'Ready']);
            if ($asset === null) {
                throw new CourseMutationRejected('photo', 'The uploaded image is no longer available. Please select it again.');
            }
            $attributes['photo'] = 'cms-managed/'.$asset['object_key'];
        } elseif ($old !== null && ! array_key_exists('photo', $attributes)) {
            $photoAssetId = $old['photo_asset_id'];
        }
        $data = $old === null ? $attributes : array_replace(array_intersect_key($old, array_flip(self::TeacherFields)), $attributes);
        $data += ['status' => 'active', 'is_featured' => 0, 'photo' => null];
        if (! is_string($data['name'] ?? null) || trim($data['name']) === '' || strlen($data['name']) > 1020) {
            throw new CourseMutationRejected('name', 'Please enter a teacher name.');
        }
        if (! in_array($data['status'], ['active', 'inactive'], true)) {
            throw new CourseMutationRejected('status', 'Teacher status must be active or inactive.');
        }
        $data['owner_incarnation'] = $old['owner_incarnation'] ?? $incarnation;
        $data['content_revision'] = ($old['content_revision'] ?? 0) + 1;
        $data['photo_asset_id'] = $photoAssetId;
        $data['created_at'] = $old['created_at'] ?? $now;
        $data['updated_at'] = $now;
        if ($old === null) {
            self::insert($connection, 'teachers', $data);
            $teacherId = (int) $connection->lastInsertId();
        } else {
            self::update($connection, 'teachers', $data, $teacherId);
        }
        if ($old !== null && $old['name'] !== $data['name']) {
            foreach ($current as $courseId) {
                $this->writeCourse($connection, 'save', $courseId, ['instructor' => $data['name']], null, null, self::uuid(), self::uuid(), $now);
            }
        }
        $payload = json_encode(array_intersect_key($data, array_flip(self::TeacherFields)), JSON_THROW_ON_ERROR);
        $manifest = $photoAssetId === null ? [] : [['asset' => $photoAssetId, 'slot' => 'photo']];
        self::insert($connection, 'cms_content_documents', [
            'id' => $documentId, 'state' => 'Ready', 'owner_type' => 'teacher', 'owner_key' => (string) $teacherId,
            'owner_incarnation' => $data['owner_incarnation'], 'revision' => $data['content_revision'],
            'coverage_version' => 1, 'payload' => $payload, 'payload_hash' => hash('sha256', $payload),
            'manifest_hash' => hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR)),
        ]);
        self::statement($connection, 'INSERT INTO cms_document_admissions (document_id) VALUES (?)', [$documentId]);
        if ($photoAssetId !== null) {
            self::statement($connection, 'INSERT INTO cms_media_references (document_id,asset_id,slot) VALUES (?,?,?)', [$documentId, $photoAssetId, 'photo']);
        }
        self::statement($connection, 'UPDATE teachers SET current_document_id=? WHERE id=?', [$documentId, $teacherId]);

        return ['id' => $teacherId, 'document_id' => $documentId, 'state' => 'Provisional',
            'attributes' => $data + ['id' => $teacherId, 'current_document_id' => $documentId]];
    }

    /**
     * Match Course -> Category lock order. Recheck membership under the Category lock;
     * a new participant rejects instead of acquiring a Course lock after its Category.
     *
     * @param  array<string, string|int|bool|null>  $attributes
     * @return array<string, mixed>
     */
    private function writeCategory(PDO $connection, string $action, ?int $categoryId, array $attributes, ?string $imageAssetId, string $documentId, string $incarnation, string $now): array
    {
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $participants = $categoryId === null ? [] : self::ids($connection, 'SELECT id FROM courses WHERE category_id=? ORDER BY id', [$categoryId]);
        foreach ($participants as $courseId) {
            self::row($connection, 'SELECT id FROM courses WHERE id=?'.$lock, [$courseId]);
        }
        $old = $categoryId === null ? null : self::row($connection, 'SELECT * FROM course_categories WHERE id=?'.$lock, [$categoryId]);
        if ($categoryId !== null && $old === null) {
            throw new CourseMutationRejected('category', 'The category no longer exists.');
        }
        $current = $categoryId === null ? [] : self::ids($connection, 'SELECT id FROM courses WHERE category_id=? ORDER BY id', [$categoryId]);
        if (array_diff($current, $participants) !== []) {
            throw new CourseMutationRejected('courses', 'Course assignments changed concurrently. Reload the category before saving again.');
        }
        if ($action === 'category.delete') {
            if ($current !== []) {
                throw new CourseMutationRejected('courses', 'This category contains courses. Reassign or remove them first.');
            }
            self::statement($connection, 'DELETE FROM course_categories WHERE id=?', [$categoryId]);

            return ['id' => $categoryId, 'document_id' => null, 'state' => 'Provisional'];
        }
        if ($action === 'category.toggle') {
            $attributes['status'] = $old['status'] === 'active' ? 'inactive' : 'active';
        }
        if ($imageAssetId !== null) {
            $asset = self::row($connection, 'SELECT object_key FROM cms_media_assets WHERE id=? AND state=?'.$lock, [$imageAssetId, 'Ready']);
            if ($asset === null) {
                throw new CourseMutationRejected('image', 'The uploaded image is no longer available. Please select it again.');
            }
            $attributes['image'] = 'cms-managed/'.$asset['object_key'];
        } elseif ($old !== null && ! array_key_exists('image', $attributes)) {
            $imageAssetId = $old['image_asset_id'];
        }
        $data = $old === null ? $attributes : array_replace(array_intersect_key($old, array_flip(self::CategoryFields)), $attributes);
        $data += ['status' => 'active', 'order_priority' => 0, 'image' => null];
        if (! is_string($data['name'] ?? null) || trim($data['name']) === '' || strlen($data['name']) > 1020) {
            throw new CourseMutationRejected('name', 'Please enter a category name.');
        }
        if (! is_string($data['slug'] ?? null) || strlen($data['slug']) > 255 || ! preg_match('/\A[a-zA-Z0-9_-]+\z/D', $data['slug'])) {
            throw new CourseMutationRejected('slug', 'Please enter a valid category URL slug.');
        }
        if (! in_array($data['status'], ['active', 'inactive'], true)) {
            throw new CourseMutationRejected('status', 'Category status must be active or inactive.');
        }
        if (filter_var($data['order_priority'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 9999]]) === false) {
            throw new CourseMutationRejected('order_priority', 'Order priority must be between 0 and 9999.');
        }
        $conflict = self::row($connection, 'SELECT id FROM course_categories WHERE slug=?', [$data['slug']]);
        if ($conflict !== null && (int) $conflict['id'] !== $categoryId) {
            throw new CourseMutationRejected('slug', 'This category slug is already in use. Please choose a unique slug.');
        }
        $data['owner_incarnation'] = $old['owner_incarnation'] ?? $incarnation;
        $data['content_revision'] = ($old['content_revision'] ?? 0) + 1;
        $data['image_asset_id'] = $imageAssetId;
        $data['created_at'] = $old['created_at'] ?? $now;
        $data['updated_at'] = $now;
        try {
            if ($old === null) {
                self::insert($connection, 'course_categories', $data);
                $categoryId = (int) $connection->lastInsertId();
            } else {
                self::update($connection, 'course_categories', $data, $categoryId);
            }
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000' && in_array((int) ($exception->errorInfo[1] ?? 0), [19, 1062], true)) {
                throw new CourseMutationRejected('slug', 'This category slug is already in use. Please choose a unique slug.');
            }
            throw $exception;
        }
        if ($old !== null && ($old['name'] !== $data['name'] || $old['slug'] !== $data['slug'])) {
            foreach ($current as $courseId) {
                $this->writeCourse($connection, 'save', $courseId, ['category' => $data['name'], 'category_slug' => $data['slug']], null, null, self::uuid(), self::uuid(), $now);
            }
        }
        $payload = json_encode(array_intersect_key($data, array_flip(self::CategoryFields)), JSON_THROW_ON_ERROR);
        $manifest = $imageAssetId === null ? [] : [['asset' => $imageAssetId, 'slot' => 'image']];
        self::insert($connection, 'cms_content_documents', [
            'id' => $documentId, 'state' => 'Ready', 'owner_type' => 'category', 'owner_key' => (string) $categoryId,
            'owner_incarnation' => $data['owner_incarnation'], 'revision' => $data['content_revision'],
            'coverage_version' => 1, 'payload' => $payload, 'payload_hash' => hash('sha256', $payload),
            'manifest_hash' => hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR)),
        ]);
        self::statement($connection, 'INSERT INTO cms_document_admissions (document_id) VALUES (?)', [$documentId]);
        if ($imageAssetId !== null) {
            self::statement($connection, 'INSERT INTO cms_media_references (document_id,asset_id,slot) VALUES (?,?,?)', [$documentId, $imageAssetId, 'image']);
        }
        self::statement($connection, 'UPDATE course_categories SET current_document_id=? WHERE id=?', [$documentId, $categoryId]);

        return ['id' => $categoryId, 'document_id' => $documentId, 'state' => 'Provisional',
            'attributes' => $data + ['id' => $categoryId, 'current_document_id' => $documentId]];
    }

    /** @param list<int> $values
     * @return list<int>
     */
    private static function ids(PDO $connection, string $sql, array $values): array
    {
        $statement = null;
        try {
            $statement = $connection->prepare($sql);
            $statement->execute($values);
            $ids = [];
            foreach ($statement->fetchAll(PDO::FETCH_COLUMN) as $id) {
                $ids[] = (int) $id;
            }

            return $ids;
        } finally {
            $statement = null;
        }
    }

    /**
     * @param  array<string, string|int|bool|null>  $attributes
     * @param  ?list<int>  $faqIds
     * @return array{id: int, document_id: ?string, state: string}
     */
    private function writeCourse(PDO $connection, string $action, ?int $courseId, array $attributes, ?array $faqIds, ?string $photoAssetId, string $documentId, string $incarnation, string $now): array
    {
        $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
        $old = $courseId === null ? null : self::row($connection, 'SELECT * FROM courses WHERE id=?'.$lock, [$courseId]);
        if ($courseId !== null && $old === null) {
            throw new CourseMutationRejected('course', 'The Course no longer exists.');
        }
        if ($action === 'delete') {
            foreach (self::ids($connection, 'SELECT id FROM testimonials WHERE course_id=? AND current_document_id IS NOT NULL ORDER BY id', [$courseId]) as $testimonialId) {
                $this->writeTestimonial($connection, 'testimonial.save', $testimonialId, ['course_id' => null], null, self::uuid(), self::uuid(), $now);
            }
            self::statement($connection, 'DELETE FROM slug_redirects WHERE redirectable_type=? AND redirectable_id=?', ['App\\Models\\Course', $courseId]);
            self::statement($connection, 'DELETE FROM courses WHERE id=?', [$courseId]);

            return ['id' => $courseId, 'document_id' => null, 'state' => 'Provisional'];
        }
        if ($action === 'toggle.status') {
            $attributes['status'] = $old['status'] === 'active' ? 'inactive' : 'active';
        } elseif ($action === 'toggle.is_featured') {
            $attributes['is_featured'] = ! $old['is_featured'];
        }
        if (isset($attributes['category_id'])) {
            $category = self::row($connection, 'SELECT name,slug FROM course_categories WHERE id=?'.$lock, [$attributes['category_id']]);
            if ($category === null) {
                throw new CourseMutationRejected('category_id', 'The selected category no longer exists.');
            }
            $attributes['category'] = $category['name'];
            $attributes['category_slug'] = $category['slug'];
        }
        $selectedTeacher = array_key_exists('teacher_id', $attributes) ? $attributes['teacher_id'] : ($old['teacher_id'] ?? null);
        if ($selectedTeacher !== null) {
            $teacher = self::row($connection, 'SELECT name FROM teachers WHERE id=?'.$lock, [$selectedTeacher]);
            if ($teacher === null) {
                throw new CourseMutationRejected('teacher_id', 'The selected teacher no longer exists.');
            }
            $attributes['instructor'] = $teacher['name'];
        }
        if ($photoAssetId !== null) {
            $asset = self::row($connection, 'SELECT object_key FROM cms_media_assets WHERE id=? AND state=?'.$lock, [$photoAssetId, 'Ready']);
            if ($asset === null) {
                throw new CourseMutationRejected('photo', 'The uploaded image is no longer available. Please select it again.');
            }
            $attributes['photo'] = 'cms-managed/'.$asset['object_key'];
        } elseif ($old !== null && ! array_key_exists('photo', $attributes)) {
            $photoAssetId = $old['photo_asset_id'];
        }
        $data = $old === null ? $attributes : array_replace(array_intersect_key($old, array_flip(self::FIELDS)), $attributes);
        $data['owner_incarnation'] = $old['owner_incarnation'] ?? $incarnation;
        $data['content_revision'] = ($old['content_revision'] ?? 0) + 1;
        $data['photo_asset_id'] = $photoAssetId;
        $data['updated_at'] = $now;
        $data['created_at'] = $old['created_at'] ?? $now;
        $conflictingHistory = self::row($connection, 'SELECT redirectable_id FROM slug_redirects WHERE redirectable_type=? AND old_slug=?'.$lock, ['App\\Models\\Course', $data['slug'] ?? '']);
        if ($conflictingHistory !== null && (int) $conflictingHistory['redirectable_id'] !== $courseId) {
            throw new CourseMutationRejected('slug', 'This URL slug has already been used by another Course.');
        }
        $conflictingCourse = self::row($connection, 'SELECT id FROM courses WHERE slug=?'.$lock, [$data['slug'] ?? '']);
        if ($conflictingCourse !== null && (int) $conflictingCourse['id'] !== $courseId) {
            throw new CourseMutationRejected('slug', 'This URL slug is already used by another Course.');
        }
        if ($old === null) {
            $data += ['photo' => 'site/img/carousel-1.png', 'rating_star' => '0', 'rating_count' => '0', 'status' => 'inactive', 'is_featured' => 0, 'display_order' => 100];
            $data['created_at'] = $now;
            self::insert($connection, 'courses', $data);
            $courseId = (int) $connection->lastInsertId();
        } else {
            self::update($connection, 'courses', $data, $courseId);
            if ($old['slug'] !== $data['slug']) {
                self::statement($connection, 'DELETE FROM slug_redirects WHERE redirectable_type=? AND old_slug=? AND redirectable_id=?', ['App\\Models\\Course', $data['slug'], $courseId]);
                self::statement($connection, 'INSERT INTO slug_redirects (redirectable_type,redirectable_id,old_slug,created_at,updated_at) VALUES (?,?,?,?,?)', ['App\\Models\\Course', $courseId, $old['slug'], $now, $now]);
            }
        }
        $pivotChanges = ['attached' => [], 'detached' => [], 'updated' => []];
        if ($faqIds !== null) {
            $statement = null;
            try {
                $statement = $connection->prepare('SELECT faq_id FROM course_faq WHERE course_id=?');
                $statement->execute([$courseId]);
                $currentFaqIds = [];
                foreach ($statement->fetchAll(PDO::FETCH_COLUMN) as $currentFaqId) {
                    $currentFaqIds[] = (int) $currentFaqId;
                }
            } finally {
                $statement = null;
            }
            $pivotChanges['attached'] = array_values(array_diff($faqIds, $currentFaqIds));
            $pivotChanges['detached'] = array_values(array_diff($currentFaqIds, $faqIds));
            foreach ($faqIds as $faqId) {
                $faq = self::row($connection, 'SELECT status FROM f_a_q_s WHERE id=?'.$lock, [$faqId]);
                $assigned = self::row($connection, 'SELECT faq_id FROM course_faq WHERE course_id=? AND faq_id=?', [$courseId, $faqId]);
                if ($faq === null || ($faq['status'] !== 'active' && $assigned === null)) {
                    throw new CourseMutationRejected('faqs', 'A newly assigned FAQ must be active.');
                }
            }
            self::statement($connection, 'DELETE FROM course_faq WHERE course_id=?', [$courseId]);
            foreach ($faqIds as $faqId) {
                self::statement($connection, 'INSERT INTO course_faq (course_id,faq_id) VALUES (?,?)', [$courseId, $faqId]);
            }
        }
        self::statement($connection, 'UPDATE join_now_queries SET course=?,course_slug=? WHERE course_id=?', [$data['name'], $data['slug'], $courseId]);
        self::statement($connection, 'UPDATE testimonials SET course_name=? WHERE course_id=? AND current_document_id IS NULL', [$data['name'], $courseId]);
        if ($old !== null && $old['name'] !== $data['name']) {
            foreach (self::ids($connection, 'SELECT id FROM testimonials WHERE course_id=? AND current_document_id IS NOT NULL ORDER BY id', [$courseId]) as $testimonialId) {
                $this->writeTestimonial($connection, 'testimonial.save', $testimonialId, ['course_name' => $data['name']], null, self::uuid(), self::uuid(), $now);
            }
        }
        $payload = json_encode(array_intersect_key($data, array_flip(self::FIELDS)), JSON_THROW_ON_ERROR);
        $manifest = $photoAssetId === null ? [] : [['asset' => $photoAssetId, 'slot' => 'photo']];
        self::insert($connection, 'cms_content_documents', [
            'id' => $documentId, 'state' => 'Ready', 'owner_type' => 'course', 'owner_key' => (string) $courseId,
            'owner_incarnation' => $data['owner_incarnation'], 'revision' => $data['content_revision'],
            'coverage_version' => 1, 'payload' => $payload, 'payload_hash' => hash('sha256', $payload),
            'manifest_hash' => hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR)),
        ]);
        self::statement($connection, 'INSERT INTO cms_document_admissions (document_id) VALUES (?)', [$documentId]);
        if ($photoAssetId !== null) {
            self::statement($connection, 'INSERT INTO cms_media_references (document_id,asset_id,slot) VALUES (?,?,?)', [$documentId, $photoAssetId, 'photo']);
        }
        self::statement($connection, 'UPDATE courses SET current_document_id=? WHERE id=?', [$documentId, $courseId]);

        return ['id' => $courseId, 'document_id' => $documentId, 'state' => 'Provisional',
            'attributes' => $data + ['id' => $courseId, 'current_document_id' => $documentId], 'pivots' => $pivotChanges];
    }

    /** @param array<string, string|int|bool|null> $values */
    private static function insert(PDO $connection, string $table, array $values): void
    {
        self::statement($connection, 'INSERT INTO '.$table.' ('.implode(',', array_keys($values)).') VALUES ('.implode(',', array_fill(0, count($values), '?')).')', array_values($values));
    }

    /** @param array<string, string|int|bool|null> $values */
    private static function update(PDO $connection, string $table, array $values, int $id): void
    {
        $assignments = [];
        foreach (array_keys($values) as $field) {
            $assignments[] = $field.'=?';
        }
        self::statement($connection, 'UPDATE '.$table.' SET '.implode(',', $assignments).' WHERE id=?', [...array_values($values), $id]);
    }

    /** @param list<string|int|bool|null> $values */
    private static function statement(PDO $connection, string $sql, array $values): void
    {
        $statement = null;
        try {
            $statement = $connection->prepare($sql);
            foreach ($values as $index => $value) {
                $statement->bindValue($index + 1, is_bool($value) ? (int) $value : $value,
                    $value === null ? PDO::PARAM_NULL : (is_int($value) || is_bool($value) ? PDO::PARAM_INT : PDO::PARAM_STR));
            }
            $statement->execute();
        } finally {
            $statement = null;
        }
    }

    /**
     * @param  list<string|int|bool|null>  $values
     * @return ?array<string, string|int|null>
     */
    private static function row(PDO $connection, string $sql, array $values): ?array
    {
        $statement = null;
        try {
            $statement = $connection->prepare($sql);
            $statement->execute($values);
            $row = $statement->fetch(PDO::FETCH_ASSOC);

            return $row === false ? null : $row;
        } finally {
            $statement = null;
        }
    }

    private static function scope(bool|string $owner): string
    {
        return match ($owner) {
            'vault' => self::VaultScope, 'branding' => self::BrandingScope, 'notice' => self::NoticeScope, 'testimonial' => self::TestimonialScope, 'teacher' => self::TeacherScope, 'category' => self::CategoryScope, true => self::BlogScope, default => self::Scope,
        };
    }

    private static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0F) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3F) | 0x80);
        $hex = bin2hex($bytes);

        return substr($hex, 0, 8).'-'.substr($hex, 8, 4).'-'.substr($hex, 12, 4).'-'.substr($hex, 16, 4).'-'.substr($hex, 20);
    }

    /** @return array<string, mixed> */
    private static function decodeResult(string $json, bool $vault = false): array
    {
        $result = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        if ($vault) {
            if (! is_array($result) || ($result['owner'] ?? null) !== 'vault' || ! is_string($result['id'] ?? null) || ! preg_match('/\A[0-9a-f-]{36}\z/', $result['id']) || ! array_key_exists('document_id', $result) || ! is_string($result['state'] ?? null) || ! is_int($result['removed'] ?? null) || ! is_int($result['protected'] ?? null) || ! is_int($result['affected'] ?? null)) {
                throw new RuntimeException('The completed Media Vault receipt is malformed.');
            }

            return $result;
        }
        if (! is_array($result) || ! is_int($result['id'] ?? null) || $result['id'] < 1
            || ! array_key_exists('document_id', $result) || ! is_string($result['state'] ?? null)) {
            throw new RuntimeException('The completed Course receipt is malformed.');
        }
        if ($result['document_id'] !== null && (! is_string($result['document_id'])
            || ! is_array($result['attributes'] ?? null)
            || ($result['attributes']['id'] ?? null) !== $result['id']
            || ($result['attributes']['current_document_id'] ?? null) !== $result['document_id'])) {
            throw new RuntimeException('The completed Course receipt lacks its owner/document result.');
        }

        return $result;
    }
}
