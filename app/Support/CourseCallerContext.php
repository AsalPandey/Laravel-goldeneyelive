<?php

namespace App\Support;

use App\Services\CourseMutation;
use LogicException;
use PDO;
use Throwable;
use WeakReference;

final class CourseCallerContext
{
    private bool $released = false;

    private bool $childActive = false;

    private int $childSequence = 0;

    private string $phase = 'Enrolled';

    private ?WeakReference $disposal = null;

    private function __construct(private ?PDO $connection, private int $lease, private readonly string $profileIdentity, private readonly string $scopeNonce) {}

    /** The trusted caller enrolls before beginning B and retains its own strong PDO reference. */
    public static function enroll(PDO $connection, SharedHostingConnectionProfile $profile): self
    {
        $identity = $profile->identity();
        $lease = NativeMutationBoundary::acquireCallerRoot();
        try {
            $state = NativeMutationBoundary::enter();
        } catch (Throwable $primary) {
            NativeMutationBoundary::releaseCallerRoot($lease);
            throw $primary;
        }
        try {
            $profile->qualifyCaller($connection);
            $scopeNonce = bin2hex(random_bytes(12));
        } catch (Throwable $primary) {
            NativeMutationBoundary::releaseCallerRoot($lease);
            throw $primary;
        } finally {
            NativeMutationBoundary::leave($state);
        }

        return new self($connection, $lease, $identity, $scopeNonce);
    }

    public function begin(): void
    {
        if ($this->phase !== 'Enrolled') {
            throw new LogicException('A caller capability can begin exactly one native root.');
        }
        $state = NativeMutationBoundary::enter();
        try {
            if ($this->connection->inTransaction()) {
                throw new LogicException('The caller root was begun outside its enrolled capability.');
            }
            $this->phase = 'Attention';
            $this->connection->beginTransaction();
            $this->phase = 'Active';
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }

    public function commit(): void
    {
        $this->finish(true);
    }

    public function rollBack(): void
    {
        $this->finish(false);
    }

    private function finish(bool $commit): void
    {
        if ($this->childActive || ! in_array($this->phase, $commit ? ['Active'] : ['Active', 'Attention'], true)) {
            throw new LogicException('The caller capability cannot perform this root disposition.');
        }
        $state = NativeMutationBoundary::enter();
        try {
            $this->phase = 'Attention';
            if ($commit) {
                $this->connection->commit();
            } else {
                $this->connection->rollBack();
            }
            $this->phase = 'Terminal';
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }

    /** Borrowed B was already available to its trusted caller; this never creates or replaces A. */
    public function borrow(string $profileIdentity): PDO
    {
        if ($this->released || $this->phase !== 'Active' || $profileIdentity !== $this->profileIdentity || ! $this->childActive || ! $this->connection->inTransaction()) {
            throw new LogicException('The enrolled caller root must remain active.');
        }

        return $this->connection;
    }

    /**
     * @param  array<string, string|int|bool|null>  $attributes
     * @param  ?list<int>  $faqIds
     * @return array{id: int, document_id: ?string, state: string}
     */
    public function save(CourseMutation $mutation, string $receipt, string $actor, ?int $courseId, array $attributes, ?array $faqIds, ?string $photoAssetId = null): array
    {
        return $this->applyCourse($mutation, false, $receipt, $actor, $courseId, $attributes, $faqIds, $photoAssetId);
    }

    /** @return array{id: int, document_id: ?string, state: string} */
    public function delete(CourseMutation $mutation, string $receipt, string $actor, int $courseId): array
    {
        return $this->applyCourse($mutation, true, $receipt, $actor, $courseId, [], null, null);
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @param  ?list<int>  $courseIds
     * @return array<string, mixed>
     */
    public function saveBlog(CourseMutation $mutation, string $receipt, string $actor, ?int $blogId, array $attributes, ?array $courseIds, ?string $imageAssetId = null): array
    {
        return $this->applyCourse($mutation, false, $receipt, $actor, $blogId, $attributes, $courseIds, $imageAssetId, true);
    }

    /** @return array<string, mixed> */
    public function deleteBlog(CourseMutation $mutation, string $receipt, string $actor, int $blogId): array
    {
        return $this->applyCourse($mutation, true, $receipt, $actor, $blogId, [], null, null, true);
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @return array<string, mixed>
     */
    public function saveCategory(CourseMutation $mutation, string $receipt, string $actor, ?int $categoryId, array $attributes, ?string $imageAssetId = null): array
    {
        return $this->applyCourse($mutation, false, $receipt, $actor, $categoryId, $attributes, null, $imageAssetId, 'category');
    }

    /** @return array<string, mixed> */
    public function deleteCategory(CourseMutation $mutation, string $receipt, string $actor, int $categoryId): array
    {
        return $this->applyCourse($mutation, true, $receipt, $actor, $categoryId, [], null, null, 'category');
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @return array<string, mixed>
     */
    public function saveTeacher(CourseMutation $mutation, string $receipt, string $actor, ?int $teacherId, array $attributes, ?string $photoAssetId = null): array
    {
        return $this->applyCourse($mutation, false, $receipt, $actor, $teacherId, $attributes, null, $photoAssetId, 'teacher');
    }

    /** @return array<string, mixed> */
    public function deleteTeacher(CourseMutation $mutation, string $receipt, string $actor, int $teacherId): array
    {
        return $this->applyCourse($mutation, true, $receipt, $actor, $teacherId, [], null, null, 'teacher');
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @return array<string, mixed>
     */
    public function saveNotice(CourseMutation $mutation, string $receipt, string $actor, ?int $noticeId, array $attributes, ?string $imageAssetId = null): array
    {
        return $this->applyCourse($mutation, false, $receipt, $actor, $noticeId, $attributes, null, $imageAssetId, 'notice');
    }

    /**
     * @param  array<string, array{value: string, expected: string, asset?: ?string}>  $changes
     * @return array<string, mixed>
     */
    public function saveBranding(CourseMutation $mutation, string $receipt, string $actor, array $changes): array
    {
        return $this->applyCourse($mutation, false, $receipt, $actor, null, $changes, null, null, 'branding');
    }

    /** @return array<string, mixed> */
    public function deleteNotice(CourseMutation $mutation, string $receipt, string $actor, int $noticeId): array
    {
        return $this->applyCourse($mutation, true, $receipt, $actor, $noticeId, [], null, null, 'notice');
    }

    /** @param array<string, string|int|bool|null> $attributes
     * @return array<string, mixed>
     */
    public function saveTestimonial(CourseMutation $mutation, string $receipt, string $actor, ?int $testimonialId, array $attributes, ?string $photoAssetId = null): array
    {
        return $this->applyCourse($mutation, false, $receipt, $actor, $testimonialId, $attributes, null, $photoAssetId, 'testimonial');
    }

    /** @return array<string, mixed> */
    public function deleteTestimonial(CourseMutation $mutation, string $receipt, string $actor, int $testimonialId): array
    {
        return $this->applyCourse($mutation, true, $receipt, $actor, $testimonialId, [], null, null, 'testimonial');
    }

    /** @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function vault(CourseMutation $mutation, string $receipt, string $actor, string $operation, array $input): array
    {
        return $this->applyCourse($mutation, false, $receipt, $actor, null, [...$input, '_vault_operation' => $operation], null, null, 'vault');
    }

    /**
     * Caller-owned savepoint disposition surrounds the child; it never completes the caller root.
     *
     * @param  array<string, string|int|bool|null>  $attributes
     * @param  ?list<int>  $faqIds
     * @return array{id: int, document_id: ?string, state: string}
     */
    private function applyCourse(CourseMutation $mutation, bool $delete, string $receipt, string $actor, ?int $courseId, array $attributes, ?array $faqIds, ?string $photoAssetId, bool|string $blog = false): array
    {
        if ($this->released || $this->phase !== 'Active' || $this->childActive || $mutation->profileIdentity() !== $this->profileIdentity) {
            throw new LogicException('The caller context is released or already executing a child.');
        }
        $savepoint = 'ge_course_'.$this->scopeNonce.'_'.(++$this->childSequence);
        $state = NativeMutationBoundary::enter();
        try {
            if (! $this->connection->inTransaction()) {
                throw new LogicException('Begin the enrolled caller root before composing Course work.');
            }
            $this->connection->exec('SAVEPOINT '.$savepoint);
        } finally {
            NativeMutationBoundary::leave($state);
        }
        $this->childActive = true;
        try {
            $result = $blog === 'vault'
                ? $mutation->vault($receipt, $actor, $attributes['_vault_operation'], array_diff_key($attributes, ['_vault_operation' => true]), $this)
                : ($blog === 'branding'
                ? $mutation->saveBranding($receipt, $actor, $attributes, $this)
                : ($blog === 'notice'
                ? ($delete ? $mutation->deleteNotice($receipt, $actor, $courseId, $this) : $mutation->saveNotice($receipt, $actor, $courseId, $attributes, $photoAssetId, $this))
                : ($blog === 'testimonial'
                ? ($delete ? $mutation->deleteTestimonial($receipt, $actor, $courseId, $this) : $mutation->saveTestimonial($receipt, $actor, $courseId, $attributes, $photoAssetId, $this))
                : ($blog === 'teacher'
                ? ($delete ? $mutation->deleteTeacher($receipt, $actor, $courseId, $this) : $mutation->saveTeacher($receipt, $actor, $courseId, $attributes, $photoAssetId, $this))
                : ($blog === 'category'
                ? ($delete ? $mutation->deleteCategory($receipt, $actor, $courseId, $this) : $mutation->saveCategory($receipt, $actor, $courseId, $attributes, $photoAssetId, $this))
                : ($blog
                ? ($delete ? $mutation->deleteBlog($receipt, $actor, $courseId, $this) : $mutation->saveBlog($receipt, $actor, $courseId, $attributes, $faqIds, $photoAssetId, $this))
                : ($delete
                ? $mutation->delete($receipt, $actor, $courseId, $this)
                : $mutation->save($receipt, $actor, $courseId, $attributes, $faqIds, $photoAssetId, $this))))))));
        } catch (Throwable $primary) {
            $state = NativeMutationBoundary::enter();
            try {
                try {
                    $this->connection->exec('ROLLBACK TO SAVEPOINT '.$savepoint);
                    $this->connection->exec('RELEASE SAVEPOINT '.$savepoint);
                } catch (Throwable $rollbackError) {
                    $this->phase = 'Attention';
                    $mutation->lastOutcome['state'] = 'Attention';
                    $mutation->lastOutcome['secondary'] = $rollbackError::class.': '.$rollbackError->getMessage();
                }
            } finally {
                NativeMutationBoundary::leave($state);
            }
            throw $primary;
        } finally {
            $this->childActive = false;
        }
        $state = NativeMutationBoundary::enter();
        try {
            $this->connection->exec('RELEASE SAVEPOINT '.$savepoint);
        } catch (Throwable $primary) {
            $this->phase = 'Attention';
            $mutation->lastOutcome['state'] = 'Attention';
            throw $primary;
        } finally {
            NativeMutationBoundary::leave($state);
        }

        return $result;
    }

    /** Only the caller may invoke this after disposing its entire root, never after a child. */
    public function releaseAfterDisposition(): void
    {
        if ($this->released || $this->phase !== 'Terminal' || ($this->connection !== null && $this->connection->inTransaction())) {
            throw new LogicException('The caller root must be terminal before releasing its fatal lease.');
        }
        NativeMutationBoundary::releaseCallerRoot($this->lease);
        $this->released = true;
    }

    /**
     * The trusted caller first drops every statement and additional PDO alias, then passes its
     * final reference here. Native disposal keeps the fatal lease until B is actually closed.
     * This abandons the connection; it makes no claim about an uncertain commit's outcome.
     */
    public function disposeConnection(?PDO &$callerConnection): void
    {
        if ($this->released || $this->childActive || $callerConnection !== $this->connection) {
            throw new LogicException('Dispose the enrolled caller connection after its child has finished.');
        }
        $state = NativeMutationBoundary::enter();
        try {
            $this->phase = 'Attention';
            $this->disposal ??= WeakReference::create($this->connection);
            $callerConnection = null;
            $this->connection = null;
            if ($this->disposal->get() !== null) {
                throw new LogicException('Drop all caller PDO aliases before completing disposal; the fatal lease remains active.');
            }
            $this->phase = 'Terminal';
        } finally {
            NativeMutationBoundary::leave($state);
        }
    }
}
