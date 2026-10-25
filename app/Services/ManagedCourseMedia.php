<?php

namespace App\Services;

use App\Support\BrandingFieldCatalogue;
use App\Support\CourseMutationRejected;
use App\Support\MediaVaultBitmap;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Http\UploadedFile;
use LogicException;
use PDO;
use PDOException;
use RuntimeException;
use Throwable;

final class ManagedCourseMedia
{
    /** @var list<string> */
    private array $brandingKeys;

    public ?string $lastSecondaryFailure = null;

    public function __construct(private readonly SharedHostingConnectionProfile $profile, private readonly string $directory)
    {
        class_exists(CourseMutationRejected::class);
        $this->brandingKeys = BrandingFieldCatalogue::keys();
    }

    public function replayImage(UploadedFile $upload, string $mutationId, string $actor, bool|string $blog = false): string
    {
        $identity = self::identity(self::imageFamily($blog).$actor.':'.$mutationId);
        $hash = hash_file('sha256', $upload->getRealPath());
        $size = $upload->getSize();
        $mime = $upload->getMimeType();
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $asset = self::row($connection, 'SELECT sha256,byte_size,mime_type FROM cms_media_assets WHERE id=?', [$identity]);
            if ($asset === null || $asset['sha256'] !== $hash || (int) $asset['byte_size'] !== $size || $asset['mime_type'] !== $mime) {
                throw new CourseMutationRejected('photo', 'This form was saved with a different image. Reload the form before changing it.');
            }

            return $identity;
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /** Prepare before beginning any caller transaction. Failed business SQL never removes these bytes. */
    public function stage(UploadedFile $upload, string $mutationId, string $actor, bool|string $blog = false): string
    {
        if (NativeMutationBoundary::active()) {
            throw new LogicException('Prepare uploads before enrolling the caller transaction.');
        }
        $mime = $upload->getMimeType();
        $branding = is_string($blog) && str_starts_with($blog, 'branding:');
        $vault = $blog === 'vault';
        $extension = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', ...($branding || $vault ? ['image/webp' => 'webp'] : [])][$mime] ?? null;
        if ($extension === null || ! $upload->isValid() || $upload->getSize() <= 0) {
            throw new CourseMutationRejected('photo', $branding ? 'Choose a valid JPEG, PNG, GIF or WebP image.' : 'Choose a valid JPEG, PNG or GIF image.');
        }
        if ($vault) {
            $dimensions = @getimagesize($upload->getRealPath());
            if ($upload->getSize() > 10485760 || ! in_array(strtolower($upload->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) || $dimensions === false || ($dimensions['mime'] ?? null) !== $mime || ! MediaVaultBitmap::accepts($upload->getRealPath(), $mime)) {
                throw new CourseMutationRejected('image', 'Choose a valid JPEG, PNG, GIF or WebP image within the upload limit.');
            }
        }
        $identity = self::identity(self::imageFamily($blog).$actor.':'.$mutationId);
        $key = self::identity(bin2hex(random_bytes(32))).'.'.$extension;
        $hash = hash_file('sha256', $upload->getRealPath());
        $size = $upload->getSize();
        $this->prepareDirectory();
        $lock = $this->lock($identity);
        try {
            $reservation = $this->assetChange('reserve', ['id' => $identity, 'key' => $key, 'hash' => $hash, 'size' => $size, 'mime' => $mime]);
            $key = $reservation['object_key'];
            $destination = $this->directory.'/'.$key;
            if (is_link($destination)) {
                throw new RuntimeException('Managed image storage contains an unexpected symbolic link.');
            }
            if (! is_file($destination)) {
                $output = fopen($destination, 'x+b');
                if ($output === false) {
                    throw new RuntimeException('The Course image could not be prepared.');
                }
                $input = null;
                try {
                    $input = fopen($upload->getRealPath(), 'rb');
                    if ($input === false || stream_copy_to_stream($input, $output) !== $size || ! fflush($output) || ! fsync($output)) {
                        throw new RuntimeException('The Course image could not be sealed.');
                    }
                } finally {
                    if (is_resource($input)) {
                        fclose($input);
                    }
                    fclose($output);
                }
            }
            if (filesize($destination) !== $size || hash_file('sha256', $destination) !== $hash) {
                throw new RuntimeException('The managed image identity already contains different or incomplete bytes.');
            }
            $this->assetChange('seal', ['id' => $identity, 'key' => $key, 'hash' => $hash, 'size' => $size, 'mime' => $mime]);

            return $identity;
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    /**
     * A current read and committed hold precede any emitted managed URL. Private previews never
     * mint public authority; their URLs are additionally checked by the authenticated serving route.
     *
     * @return ?array{payload: array<string, mixed>, hold: string, asset: ?string, audience: string}
     */
    public function snapshot(int $courseId, string $audience = 'public', string $owner = 'course'): ?array
    {
        $this->lastSecondaryFailure = null;
        if (! in_array($owner, ['course', 'blog', 'category', 'teacher', 'testimonial', 'notice', 'branding'], true)) {
            throw new LogicException('Unsupported document owner.');
        }
        if ($audience !== 'public' && ! preg_match('/\Auser:[1-9][0-9]*\z/', $audience)) {
            throw new LogicException('Unsupported Course snapshot audience.');
        }
        $hold = self::identity(bin2hex(random_bytes(32)));
        $connection = null;
        $began = false;
        $commit = false;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $connection->beginTransaction();
            $began = true;
            $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
            $course = $owner === 'branding'
                ? self::row($connection, "SELECT current_document_id,owner_incarnation,content_revision,image_asset_id AS photo_asset_id,'active' AS status,NULL AS category_id,`key`,value,type FROM site_settings WHERE id=?".$lock, [$courseId])
                : ($owner === 'notice'
                ? self::row($connection, 'SELECT current_document_id,owner_incarnation,content_revision,image_asset_id AS photo_asset_id,status,NULL AS category_id,starts_at,expires_at FROM notices WHERE id=?'.$lock, [$courseId])
                : ($owner === 'testimonial'
                ? self::row($connection, 'SELECT current_document_id,owner_incarnation,content_revision,photo_asset_id,status,NULL AS category_id FROM testimonials WHERE id=?'.$lock, [$courseId])
                : ($owner === 'teacher'
                ? self::row($connection, 'SELECT current_document_id,owner_incarnation,content_revision,photo_asset_id,status,NULL AS category_id FROM teachers WHERE id=?'.$lock, [$courseId])
                : ($owner === 'category'
                ? self::row($connection, 'SELECT current_document_id,owner_incarnation,content_revision,image_asset_id AS photo_asset_id,status,NULL AS category_id FROM course_categories WHERE id=?'.$lock, [$courseId])
                : ($owner === 'blog'
                ? self::row($connection, 'SELECT current_document_id,owner_incarnation,content_revision,image_asset_id AS photo_asset_id,status,NULL AS category_id,published_at,slug FROM blog_posts WHERE id=?'.$lock, [$courseId])
                : self::row($connection, 'SELECT current_document_id,owner_incarnation,content_revision,photo_asset_id,status,category_id FROM courses WHERE id=?'.$lock, [$courseId]))))));
            if ($course === null || $course['current_document_id'] === null) {
                $connection->rollBack();
                $began = false;

                return null;
            }
            if ($owner === 'branding' && ! in_array($course['key'], $this->brandingKeys, true)) {
                throw new LogicException('Only existing Branding settings have public document authority.');
            }
            if ($audience === 'public' && $owner === 'notice' && (($course['starts_at'] !== null && $course['starts_at'] > gmdate('Y-m-d H:i:s')) || ($course['expires_at'] !== null && $course['expires_at'] < gmdate('Y-m-d H:i:s')))) {
                $connection->rollBack();
                $began = false;

                return null;
            }
            if ($audience === 'public') {
                $category = $course['category_id'] === null ? null : self::row($connection, 'SELECT status FROM course_categories WHERE id=?'.$lock, [$course['category_id']]);
                if ($owner === 'blog'
                    ? ($course['status'] !== 'published' || $course['published_at'] === null || $course['published_at'] > gmdate('Y-m-d H:i:s') || $course['slug'] === null || $course['slug'] === '')
                    : ($course['status'] !== 'active' || ($course['category_id'] !== null && ($category['status'] ?? null) !== 'active'))) {
                    $connection->rollBack();
                    $began = false;

                    return null;
                }
            }
            $document = self::row($connection, 'SELECT d.* FROM cms_content_documents d JOIN cms_document_admissions a ON a.document_id=d.id WHERE d.id=?'.$lock, [$course['current_document_id']]);
            if ($document === null || $document['state'] !== 'Ready' || $document['owner_type'] !== $owner || (int) $document['owner_key'] !== $courseId || $document['owner_incarnation'] !== $course['owner_incarnation'] || (int) $document['revision'] !== (int) $course['content_revision'] || (int) $document['coverage_version'] !== 1 || hash('sha256', $document['payload']) !== $document['payload_hash']) {
                throw new RuntimeException('The Course document authority is inconsistent.');
            }
            $manifest = [];
            if ($course['photo_asset_id'] !== null) {
                $reference = self::row($connection, 'SELECT asset_id FROM cms_media_references WHERE document_id=? AND slot=?', [$document['id'], in_array($owner, ['category', 'blog', 'notice', 'branding'], true) ? 'image' : 'photo']);
                if (($reference['asset_id'] ?? null) !== $course['photo_asset_id']) {
                    throw new RuntimeException('The Course photo manifest is inconsistent.');
                }
                $manifest[] = ['asset' => $course['photo_asset_id'], 'slot' => in_array($owner, ['category', 'blog', 'notice', 'branding'], true) ? 'image' : 'photo'];
            }
            if (hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR)) !== $document['manifest_hash']) {
                throw new RuntimeException('The Course document manifest is inconsistent.');
            }
            $payload = json_decode($document['payload'], true, flags: JSON_THROW_ON_ERROR);
            if ($audience === 'public' && $owner !== 'branding' && ($owner === 'blog'
                ? (($payload['status'] ?? null) !== 'published' || ($payload['published_at'] ?? null) !== $course['published_at'] || ($payload['slug'] ?? null) !== $course['slug'])
                : (($payload['status'] ?? null) !== 'active' || ($payload['category_id'] ?? null) != $course['category_id']))) {
                $connection->rollBack();
                $began = false;

                return null;
            }
            if ($owner === 'branding' && $payload !== ['key' => $course['key'], 'value' => $course['value'], 'type' => $course['type']]) {
                throw new RuntimeException('The Branding document projection is inconsistent.');
            }
            if ($audience === 'public' && $owner === 'notice' && (($payload['starts_at'] ?? null) !== $course['starts_at'] || ($payload['expires_at'] ?? null) !== $course['expires_at'])) {
                $connection->rollBack();
                $began = false;

                return null;
            }
            self::write($connection, 'INSERT INTO cms_document_holds (id,document_id,kind,audience,expires_at) VALUES (?,?,?,?,?)', [$hold, $document['id'], $audience === 'public' ? 'PublicSnapshot' : 'AuthenticatedPreview', $audience, gmdate('Y-m-d H:i:s', time() + 86400)]);
            $commit = true;
            $connection->commit();

            return ['payload' => $payload, 'hold' => $hold, 'asset' => $course['photo_asset_id'], 'audience' => $audience];
        } catch (Throwable $primary) {
            if ($began && ! $commit) {
                try {
                    $connection->rollBack();
                } catch (Throwable $rollbackError) {
                    $this->lastSecondaryFailure = $rollbackError::class.': '.$rollbackError->getMessage();
                }
            }
            throw $primary;
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /** Returns only a checked private filename; the route opens it before returning a stream. */
    public function vaultSelection(string $path): ?string
    {
        if (! preg_match('~\Acms-managed/([0-9a-f-]{36}\.(?:jpg|png|gif|webp))\z~', $path, $matches)) {
            return null;
        }
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $asset = self::row($connection, 'SELECT id FROM cms_media_assets WHERE object_key=?', [$matches[1]]);
            $metadata = $asset === null ? null : $this->vaultMetadata($connection, $asset['id']);
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }

        return $metadata !== null && $this->validVaultBytes($metadata) ? $metadata['id'] : null;
    }

    /** @return ?array{hold: string,asset: string,payload: array<string,mixed>} */
    public function vaultPreview(string $asset, string $audience): ?array
    {
        if (! preg_match('/\Auser:[1-9][0-9]*\z/', $audience)) {
            throw new LogicException('Vault previews require an authenticated audience.');
        }
        $connection = null;
        $began = false;
        $commit = false;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $connection->beginTransaction();
            $began = true;
            self::row($connection, 'SELECT id FROM cms_media_assets WHERE id=?'.($this->profile->driver === 'mysql' ? ' FOR UPDATE' : ''), [$asset]);
            $metadata = $this->vaultMetadata($connection, $asset);
            if ($metadata === null) {
                $connection->rollBack();
                $began = false;

                return null;
            }
            $hold = self::identity(bin2hex(random_bytes(32)));
            self::write($connection, 'INSERT INTO cms_document_holds (id,document_id,kind,audience,expires_at) VALUES (?,?,?,?,?)', [$hold, $metadata['document_id'], 'AuthenticatedPreview', $audience, gmdate('Y-m-d H:i:s', time() + 86400)]);
            $commit = true;
            $connection->commit();
        } catch (Throwable $vaultError) {
            if ($began && ! $commit) {
                try {
                    $connection->rollBack();
                } catch (Throwable $secondary) {
                    $this->lastSecondaryFailure = $secondary::class.': '.$secondary->getMessage();
                }
            }
            throw $vaultError;
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
        if (! $this->validVaultBytes($metadata)) {
            return null;
        }

        return ['hold' => $hold, 'asset' => $asset, 'payload' => json_decode($metadata['payload'], true, flags: JSON_THROW_ON_ERROR)];
    }

    /** @return ?array<string,mixed> */
    private function vaultMetadata(PDO $connection, string $asset): ?array
    {
        $row = self::row($connection, "SELECT a.*,d.id AS document_id,d.payload,d.payload_hash,d.manifest_hash,d.coverage_version FROM cms_media_assets a JOIN cms_asset_admissions x ON x.asset_id=a.id JOIN cms_content_documents d ON d.owner_key=a.id AND d.owner_type='vault' JOIN cms_document_admissions y ON y.document_id=d.id JOIN cms_document_holds h ON h.document_id=d.id WHERE a.id=? AND a.state='Ready' AND d.state='Ready' AND h.kind='VaultPin' AND h.audience='library' AND h.expires_at IS NULL", [$asset]);
        if ($row === null) {
            return null;
        }
        $payload = json_decode($row['payload'], true);
        $manifest = [['asset' => $asset, 'slot' => 'image']];
        $reference = self::row($connection, "SELECT asset_id FROM cms_media_references WHERE document_id=? AND slot='image'", [$row['document_id']]);
        $count = self::row($connection, 'SELECT COUNT(*) AS total FROM cms_media_references WHERE document_id=?', [$row['document_id']]);
        if (! is_array($payload) || ! is_string($payload['name'] ?? null) || $payload !== ['asset' => $asset, 'name' => $payload['name'], 'key' => $row['object_key'], 'sha256' => $row['sha256'], 'bytes' => (int) $row['byte_size'], 'mime' => $row['mime_type']] || (int) $row['coverage_version'] !== 1 || hash('sha256', $row['payload']) !== $row['payload_hash'] || hash('sha256', json_encode($manifest, JSON_THROW_ON_ERROR)) !== $row['manifest_hash'] || ($reference['asset_id'] ?? null) !== $asset || (int) ($count['total'] ?? 0) !== 1) {
            return null;
        }

        return $row;
    }

    /** @param array<string,mixed> $metadata */
    private function validVaultBytes(array $metadata): bool
    {
        if (! preg_match('/\A[0-9a-f-]{36}\.(jpg|png|gif|webp)\z/', $metadata['object_key']) || ! is_string($metadata['sha256']) || ! preg_match('/\A[0-9a-f]{64}\z/', $metadata['sha256'])) {
            return false;
        }
        $filename = $this->directory.'/'.$metadata['object_key'];

        return ! is_link($filename) && is_file($filename) && @filesize($filename) === (int) $metadata['byte_size'] && @hash_file('sha256', $filename) === $metadata['sha256'];
    }

    public function heldFile(string $hold, string $asset, string $audience = 'public'): ?string
    {
        $connection = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $row = self::row($connection, 'SELECT a.object_key FROM cms_document_holds h JOIN cms_media_references r ON r.document_id=h.document_id JOIN cms_media_assets a ON a.id=r.asset_id WHERE h.id=? AND r.asset_id=? AND h.audience=? AND h.kind=? AND h.expires_at>? AND a.state=?', [$hold, $asset, $audience, $audience === 'public' ? 'PublicSnapshot' : 'AuthenticatedPreview', gmdate('Y-m-d H:i:s'), 'Ready']);
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
        if ($row === null || ! preg_match('/\A[0-9a-f-]{36}\.(jpg|png|gif|webp)\z/', $row['object_key'])) {
            return null;
        }

        return $this->directory.'/'.$row['object_key'];
    }

    /** @return ?array{stream: resource, mime: string} */
    public function openHeldImage(string $hold, string $asset, string $audience = 'public'): ?array
    {
        $this->prepareDirectory();
        $lock = $this->lock($asset);
        try {
            $filename = $this->heldFile($hold, $asset, $audience);
            if ($filename === null || is_link($filename) || ! is_file($filename)) {
                return null;
            }
            if (config('goldeneye.phase_iv_media_vault') === true) {
                $connection = null;
                $state = NativeMutationBoundary::enter();
                try {
                    $connection = $this->profile->open();
                    $metadata = self::row($connection, 'SELECT * FROM cms_media_assets WHERE id=? AND state=?', [$asset, 'Ready']);
                } finally {
                    $connection = null;
                    NativeMutationBoundary::leave($state);
                }
                if ($metadata === null || ! $this->validVaultBytes($metadata)) {
                    return null;
                }
            }
            $stream = fopen($filename, 'rb');
            if ($stream === false) {
                throw new RuntimeException('The held Course image is unavailable.');
            }

            return ['stream' => $stream, 'mime' => match (pathinfo($filename, PATHINFO_EXTENSION)) {
                'jpg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp',
            }];
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    /** @return array{deleted: int, protected: int, failed: int} */
    public function collect(int $limit = 25): array
    {
        if (NativeMutationBoundary::active()) {
            throw new LogicException('Cleanup must run outside all caller roots.');
        }
        $limit = max(1, min(100, $limit));
        $this->prepareDirectory();
        $this->retireUnusedDocuments($limit);
        $connection = null;
        $statement = null;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $statement = $connection->prepare('SELECT a.id FROM cms_media_assets a WHERE a.state<>? AND a.collect_after<=? AND NOT EXISTS (SELECT 1 FROM cms_media_references r WHERE r.asset_id=a.id) AND NOT EXISTS (SELECT 1 FROM courses c WHERE c.photo_asset_id=a.id) AND NOT EXISTS (SELECT 1 FROM blog_posts b WHERE b.image_asset_id=a.id) AND NOT EXISTS (SELECT 1 FROM course_categories k WHERE k.image_asset_id=a.id) AND NOT EXISTS (SELECT 1 FROM teachers t WHERE t.photo_asset_id=a.id) AND NOT EXISTS (SELECT 1 FROM testimonials t WHERE t.photo_asset_id=a.id) AND NOT EXISTS (SELECT 1 FROM notices n WHERE n.image_asset_id=a.id) AND NOT EXISTS (SELECT 1 FROM site_settings s WHERE s.image_asset_id=a.id) ORDER BY a.collect_after,a.id LIMIT '.$limit);
            $statement->execute(['Deleted', gmdate('Y-m-d H:i:s')]);
            $identities = $statement->fetchAll(PDO::FETCH_COLUMN);
        } finally {
            $statement = null;
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
        $result = ['deleted' => 0, 'protected' => 0, 'failed' => 0];
        foreach ($identities as $identity) {
            $lock = $this->lock($identity);
            try {
                $certificate = $this->assetChange('retire', ['id' => $identity]);
                if ($certificate === null) {
                    $result['protected']++;

                    continue;
                }
                $filename = $this->directory.'/'.$certificate['object_key'];
                if (! preg_match('/\A[0-9a-f-]{36}\.(jpg|png|gif|webp)\z/', $certificate['object_key'])
                    || is_link($filename) || (file_exists($filename) && ! is_file($filename))) {
                    $result['failed']++;

                    continue;
                }
                if (is_file($filename) && ! unlink($filename)) {
                    $result['failed']++;

                    continue;
                }
                $this->assetChange('deleted', ['id' => $identity]);
                $result['deleted']++;
            } finally {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }

        return $result;
    }

    private static function imageFamily(bool|string $owner): string
    {
        if ($owner === 'vault') {
            return 'vault-image:';
        }
        if (is_string($owner) && str_starts_with($owner, 'branding:')) {
            if (! in_array(substr($owner, 9), BrandingFieldCatalogue::IMAGE_KEYS, true)) {
                throw new LogicException('Choose an existing Branding image field.');
            }

            return $owner.':';
        }

        return match ($owner) {
            'notice' => 'notice-image:', 'testimonial' => 'testimonial-photo:', 'teacher' => 'teacher-photo:', 'category' => 'category-image:', true => 'blog-image:', default => 'course-photo:',
        };
    }

    private function retireUnusedDocuments(int $limit): void
    {
        $this->lastSecondaryFailure = null;
        $connection = null;
        $statement = null;
        $began = false;
        $commit = false;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $connection->beginTransaction();
            $began = true;
            self::write($connection, 'DELETE FROM cms_document_holds WHERE id IN (SELECT id FROM (SELECT id FROM cms_document_holds WHERE expires_at IS NOT NULL AND expires_at<=? LIMIT '.$limit.') expired_holds)', [gmdate('Y-m-d H:i:s')]);
            $statement = $connection->query("SELECT d.id FROM cms_content_documents d WHERE d.state='Ready' AND NOT EXISTS (SELECT 1 FROM courses c WHERE c.current_document_id=d.id) AND NOT EXISTS (SELECT 1 FROM blog_posts b WHERE b.current_document_id=d.id) AND NOT EXISTS (SELECT 1 FROM course_categories k WHERE k.current_document_id=d.id) AND NOT EXISTS (SELECT 1 FROM teachers t WHERE t.current_document_id=d.id) AND NOT EXISTS (SELECT 1 FROM testimonials t WHERE t.current_document_id=d.id) AND NOT EXISTS (SELECT 1 FROM notices n WHERE n.current_document_id=d.id) AND NOT EXISTS (SELECT 1 FROM site_settings s WHERE s.current_document_id=d.id) AND NOT EXISTS (SELECT 1 FROM cms_document_holds h WHERE h.document_id=d.id) ORDER BY d.id LIMIT ".$limit);
            $documents = $statement->fetchAll(PDO::FETCH_COLUMN);
            $statement = null;
            foreach ($documents as $document) {
                try {
                    self::write($connection, 'DELETE FROM cms_document_admissions WHERE document_id=?', [$document]);
                } catch (PDOException $exception) {
                    if ($exception->getCode() !== '23000') {
                        throw $exception;
                    }

                    continue;
                }
                self::write($connection, 'UPDATE cms_content_documents SET state=? WHERE id=?', ['Retired', $document]);
                self::write($connection, 'DELETE FROM cms_media_references WHERE document_id=?', [$document]);
            }
            $commit = true;
            $connection->commit();
        } catch (Throwable $primary) {
            if ($began && ! $commit) {
                try {
                    $connection->rollBack();
                } catch (Throwable $rollbackError) {
                    $this->lastSecondaryFailure = $rollbackError::class.': '.$rollbackError->getMessage();
                }
            }
            throw $primary;
        } finally {
            $statement = null;
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    /**
     * Finite asset protocol; operation names and all SQL are private, fixed application code.
     *
     * @param  array{id: string, key?: string, hash?: string, size?: int, mime?: string}  $input
     * @return ?array<string, mixed>
     */
    private function assetChange(string $operation, array $input): ?array
    {
        $this->lastSecondaryFailure = null;
        $connection = null;
        $began = false;
        $commit = false;
        $state = NativeMutationBoundary::enter();
        try {
            $connection = $this->profile->open();
            $connection->beginTransaction();
            $began = true;
            $lock = $this->profile->driver === 'mysql' ? ' FOR UPDATE' : '';
            $asset = self::row($connection, 'SELECT * FROM cms_media_assets WHERE id=?'.$lock, [$input['id']]);
            if ($operation === 'reserve') {
                if ($asset === null) {
                    self::write($connection, 'INSERT INTO cms_media_assets (id,object_key,sha256,byte_size,mime_type,collect_after) VALUES (?,?,?,?,?,?)', [$input['id'], $input['key'], $input['hash'], $input['size'], $input['mime'], gmdate('Y-m-d H:i:s', time() + 86400)]);
                    $asset = ['object_key' => $input['key']];
                } elseif (! in_array($asset['state'], ['Reserved', 'Ready'], true) || $asset['sha256'] !== $input['hash'] || (int) $asset['byte_size'] !== $input['size'] || $asset['mime_type'] !== $input['mime']) {
                    throw new CourseMutationRejected('photo', 'This upload form has already been used. Reload it before choosing another image.');
                }
            } elseif ($operation === 'seal') {
                if ($asset === null || ! in_array($asset['state'], ['Reserved', 'Ready'], true) || $asset['sha256'] !== $input['hash']) {
                    throw new LogicException('The immutable upload reservation cannot be sealed.');
                }
                if ($asset['state'] === 'Reserved') {
                    self::write($connection, 'UPDATE cms_media_assets SET state=? WHERE id=?', ['Ready', $input['id']]);
                    self::write($connection, 'INSERT INTO cms_asset_admissions (asset_id) VALUES (?)', [$input['id']]);
                }
            } elseif ($operation === 'retire') {
                if ($asset === null || $asset['state'] === 'Deleted' || $asset['collect_after'] > gmdate('Y-m-d H:i:s')) {
                    $connection->rollBack();
                    $began = false;

                    return null;
                }
                $receiptId = self::identity('delete-bytes:'.$input['id']);
                $certificate = json_encode(['asset' => $asset['id'], 'key' => $asset['object_key'], 'hash' => $asset['sha256']], JSON_THROW_ON_ERROR);
                if ($asset['state'] !== 'Retiring') {
                    self::write($connection, 'INSERT INTO cms_mutations (scope,id,actor,action,payload_hash,result,cache_pending,completed_at) VALUES (?,?,?,?,?,?,0,?)', ['media-delete/v1', $receiptId, 'system', 'media.retire', hash('sha256', $certificate), $certificate, gmdate('Y-m-d H:i:s')]);
                    try {
                        self::write($connection, 'DELETE FROM cms_asset_admissions WHERE asset_id=?', [$input['id']]);
                    } catch (PDOException $exception) {
                        if ($exception->getCode() !== '23000') {
                            throw $exception;
                        }
                        $connection->rollBack();
                        $began = false;

                        return null;
                    }
                    self::write($connection, 'UPDATE cms_media_assets SET state=? WHERE id=?', ['Retiring', $input['id']]);
                }
                $receipt = self::row($connection, 'SELECT actor,action,payload_hash,result,completed_at FROM cms_mutations WHERE scope=? AND id=?', ['media-delete/v1', $receiptId]);
                if ($receipt === null || $receipt['actor'] !== 'system' || $receipt['action'] !== 'media.retire' || $receipt['payload_hash'] !== hash('sha256', $certificate) || $receipt['result'] !== $certificate || $receipt['completed_at'] === null) {
                    throw new RuntimeException('The managed deletion certificate is incomplete or mismatched.');
                }
            } elseif ($operation === 'deleted') {
                if ($asset === null || $asset['state'] !== 'Retiring') {
                    throw new LogicException('Only certified retiring assets can finish deletion.');
                }
                self::write($connection, 'UPDATE cms_media_assets SET state=?,deleted_at=? WHERE id=?', ['Deleted', gmdate('Y-m-d H:i:s'), $input['id']]);
            } else {
                throw new LogicException('Unknown private asset operation.');
            }
            $commit = true;
            $connection->commit();

            return $asset;
        } catch (Throwable $primary) {
            if ($began && ! $commit) {
                try {
                    $connection->rollBack();
                } catch (Throwable $rollbackError) {
                    $this->lastSecondaryFailure = $rollbackError::class.': '.$rollbackError->getMessage();
                }
            }
            throw $primary;
        } finally {
            $connection = null;
            NativeMutationBoundary::leave($state);
        }
    }

    private function prepareDirectory(): void
    {
        if (! is_dir($this->directory) && ! mkdir($this->directory, 0700, true) && ! is_dir($this->directory)) {
            throw new RuntimeException('Managed Course storage is unavailable.');
        }
        if (! is_dir($this->directory.'/.locks') && ! mkdir($this->directory.'/.locks', 0700) && ! is_dir($this->directory.'/.locks')) {
            throw new RuntimeException('Managed Course storage locks are unavailable.');
        }
    }

    /** @return resource */
    private function lock(string $identity)
    {
        if (! preg_match('/\A[0-9a-f-]{36}\z/', $identity)) {
            throw new LogicException('Invalid managed identity.');
        }
        $lock = fopen($this->directory.'/.locks/'.$identity, 'c+b');
        if ($lock === false || ! flock($lock, LOCK_EX)) {
            throw new RuntimeException('Managed Course storage lock failed.');
        }

        return $lock;
    }

    private static function identity(string $input): string
    {
        $hash = hash('sha256', $input);

        return substr($hash, 0, 8).'-'.substr($hash, 8, 4).'-4'.substr($hash, 13, 3).'-8'.substr($hash, 17, 3).'-'.substr($hash, 20, 12);
    }

    /** @param list<string|int|null> $values */
    private static function write(PDO $connection, string $sql, array $values): void
    {
        $statement = null;
        try {
            $statement = $connection->prepare($sql);
            $statement->execute($values);
        } finally {
            $statement = null;
        }
    }

    /**
     * @param  list<string|int|null>  $values
     * @return ?array<string, mixed>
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
}
