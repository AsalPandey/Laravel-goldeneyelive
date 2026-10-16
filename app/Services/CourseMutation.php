<?php

namespace App\Services;

use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\NativeMutationBoundary;
use App\Support\PublicAsset;
use App\Support\SharedHostingConnectionProfile;
use InvalidArgumentException;
use PDO;
use PDOException;
use RuntimeException;
use Throwable;

final class CourseMutation
{
    public const Scope = 'course/v1';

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
    }

    public function profileIdentity(): string
    {
        return $this->profile->identity();
    }

    /** A missing receipt remains unresolved; only a complete matching receipt proves commitment.
     *
     * @return ?array<string, mixed>
     */
    public function completedReceipt(string $receipt, string $actor, string $action, string $payloadHash): ?array
    {
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $row = self::row($connection, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?', [self::Scope, $receipt]);
            if ($row === null || $row['actor'] !== $actor || $row['action'] !== $action || $row['payload_hash'] !== $payloadHash || $row['completed_at'] === null || $row['result'] === null) {
                return null;
            }

            return self::decodeResult($row['result']);
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /** Candidate lookup only; the serialized claim still verifies the exact command digest.
     *
     * @return ?array<string, mixed>
     */
    public function replayCandidate(string $receipt, string $actor): ?array
    {
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $row = self::row($connection, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?', [self::Scope, $receipt]);
            if ($row === null || $row['actor'] !== $actor || $row['action'] !== 'course.save' || $row['completed_at'] === null || $row['result'] === null) {
                return null;
            }

            return self::decodeResult($row['result']);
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

    /** @return list<string> */
    public function pendingCacheReceipts(): array
    {
        $connection = null;
        $statement = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $statement = $connection->prepare('SELECT id FROM cms_mutations WHERE scope=? AND cache_pending=1 AND completed_at IS NOT NULL ORDER BY id LIMIT 100');
            $statement->execute([self::Scope]);

            return $statement->fetchAll(PDO::FETCH_COLUMN);
        } finally {
            $statement = null;
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /** @param list<string> $receipts */
    public function acknowledgeCache(array $receipts): void
    {
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            foreach ($receipts as $receipt) {
                self::statement($connection, 'UPDATE cms_mutations SET cache_pending=0 WHERE scope=? AND id=? AND completed_at IS NOT NULL', [self::Scope, $receipt]);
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
        foreach ($attributes as $field => $value) {
            if (! in_array($field, $inverseFaq ? self::FaqFields : self::FIELDS, true) || (! is_scalar($value) && $value !== null) || is_float($value)) {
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
        ksort($attributes);
        $hash = hash('sha256', json_encode([self::Scope, $action, $courseId, $attributes, $faqIds, $photoAssetId], JSON_THROW_ON_ERROR));
        $documentId = self::uuid();
        $incarnation = self::uuid();
        $now = gmdate('Y-m-d H:i:s');
        $this->lastOutcome = ['state' => 'NotStarted', 'receipt' => $receipt, 'secondary' => null, 'action' => 'course.'.$action, 'payload_hash' => $hash];
        $connection = null;
        $observer = null;
        $began = false;
        $commitAttempted = false;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $caller === null ? $this->profile->open() : $caller->borrow($this->profile->identity());
            if ($caller === null) {
                $connection->beginTransaction();
                $began = true;
            }
            try {
                self::statement($connection, 'INSERT INTO cms_mutations (scope,id,actor,action,payload_hash,cache_pending) VALUES (?,?,?,?,?,0)', [self::Scope, $receipt, $actor, 'course.'.$action, $hash]);
            } catch (PDOException $claimError) {
                if ($claimError->getCode() !== '23000' || ! in_array((int) ($claimError->errorInfo[1] ?? 0), [19, 1062], true)) {
                    throw $claimError;
                }
                try {
                    $existing = self::row($connection, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?'.($this->profile->driver === 'mysql' ? ' LOCK IN SHARE MODE' : ''), [self::Scope, $receipt]);
                } catch (Throwable $lookupError) {
                    $this->lastOutcome['secondary'] = $lookupError::class.': '.$lookupError->getMessage();
                    throw $claimError;
                }
                if ($existing === null) {
                    throw $claimError;
                }
                if ($existing['actor'] !== $actor || $existing['action'] !== 'course.'.$action || $existing['payload_hash'] !== $hash || $existing['completed_at'] === null || $existing['result'] === null) {
                    throw new CourseMutationRejected('mutation_id', 'This form has already been used for a different save. Reload the form before saving again.');
                }
                $result = self::decodeResult($existing['result']);
            }
            if (! isset($result)) {
                $result = $inverseFaq
                    ? $this->writeFaq($connection, $action, $courseId, $attributes, $faqIds ?? [], $now)
                    : $this->writeCourse($connection, $action, $courseId, $attributes, $faqIds, $photoAssetId, $documentId, $incarnation, $now);
                self::statement($connection, 'UPDATE cms_mutations SET result=?,completed_at=?,cache_pending=1 WHERE scope=? AND id=?', [json_encode($result, JSON_THROW_ON_ERROR), $now, self::Scope, $receipt]);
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
                    $observed = self::row($observer, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?', [self::Scope, $receipt]);
                    if ($observed !== null && $observed['actor'] === $actor && $observed['action'] === 'course.'.$action && $observed['payload_hash'] === $hash && $observed['completed_at'] !== null && $observed['result'] !== null) {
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
        if (isset($attributes['teacher_id'])) {
            $teacher = self::row($connection, 'SELECT name FROM teachers WHERE id=?'.$lock, [$attributes['teacher_id']]);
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
        self::statement($connection, 'UPDATE testimonials SET course_name=? WHERE course_id=?', [$data['name'], $courseId]);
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

    private static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0F) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3F) | 0x80);
        $hex = bin2hex($bytes);

        return substr($hex, 0, 8).'-'.substr($hex, 8, 4).'-'.substr($hex, 12, 4).'-'.substr($hex, 16, 4).'-'.substr($hex, 20);
    }

    /** @return array<string, mixed> */
    private static function decodeResult(string $json): array
    {
        $result = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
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
