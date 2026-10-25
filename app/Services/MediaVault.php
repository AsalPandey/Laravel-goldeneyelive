<?php

namespace App\Services;

use App\Rules\PublicMediaPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

final class MediaVault
{
    public function __construct(private readonly CourseMutation $mutation, private readonly ManagedCourseMedia $media) {}

    /** @return array<string,mixed> */
    public function upload(UploadedFile $file, string $receipt, string $actor, ?string $path = null, ?string $expected = null): array
    {
        $candidate = $this->mutation->replayCandidate($receipt, $actor, 'vault');
        if ($path !== null && $path !== '' && $candidate === null) {
            Validator::make(['replace_path' => $path], ['replace_path' => [new PublicMediaPath]])->validate();
        }
        $asset = $candidate !== null ? $this->media->replayImage($file, $receipt, $actor, 'vault') : $this->media->stage($file, $receipt, $actor, 'vault');
        $input = ['asset' => $asset, 'name' => mb_substr(preg_replace('/[\x00-\x1f\x7f]/u', '', basename(str_replace('\\', '/', $file->getClientOriginalName()))), 0, 180)];
        $operation = filled($path) ? 'replace' : 'publish';
        if ($operation === 'replace') {
            $input += ['path' => $path, 'expected' => $expected];
        }

        return $this->mutation->vault($receipt, $actor, $operation, $input);
    }

    public function selectedAsset(string $path): ?string
    {
        return $this->media->vaultSelection($path);
    }

    /** @return list<array<string,mixed>> */
    public function images(int $userId, bool $legacyOnly = false, bool $management = false): array
    {
        $usage = $this->usage();
        $images = [];
        $root = realpath(public_path());
        if ($root !== false && File::isDirectory(public_path('site/img'))) {
            foreach (File::allFiles(public_path('site/img')) as $file) {
                try {
                    $real = $file->getRealPath();
                    $extension = strtolower($file->getExtension());
                    if (! $file->isFile() || $file->isLink() || str_starts_with($file->getFilename(), '.') || $real === false || ! str_starts_with(strtolower($real), strtolower($root.DIRECTORY_SEPARATOR)) || ! in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true) || $file->getSize() <= 0) {
                        continue;
                    }
                    if ($extension !== 'svg' && @getimagesize($real) === false) {
                        continue;
                    }
                    $path = str_replace('\\', '/', substr($real, strlen($root) + 1));
                    $images[] = ['name' => $file->getFilename(), 'path' => $path, 'url' => asset($path), 'size' => number_format($file->getSize() / 1024, 2).' KB', 'managed' => false, 'can_embed' => true, 'is_unused' => ! isset($usage[$path]), 'uses' => $usage[$path] ?? [], 'version' => ''];
                } catch (RuntimeException) {
                    continue;
                }
            }
        }
        if (! $legacyOnly) {
            $protectedAssets = DB::table('cms_media_references as r')->join('cms_content_documents as d', 'd.id', '=', 'r.document_id')->where('d.owner_type', '<>', 'vault')->distinct()->pluck('r.asset_id')->flip()->all();
            $assets = DB::table('cms_media_assets as a')->join('cms_content_documents as d', function ($join): void {
                $join->on('d.owner_key', '=', 'a.id')->where('d.owner_type', 'vault');
            })->join('cms_document_holds as h', 'h.document_id', '=', 'd.id')->where('h.kind', 'VaultPin')->where('h.audience', 'library')->whereNull('h.expires_at')->where('a.state', 'Ready')->select('a.id', 'a.object_key', 'a.byte_size')->distinct()->get();
            foreach ($assets as $asset) {
                $preview = $this->media->vaultPreview($asset->id, 'user:'.$userId);
                if ($preview === null) {
                    continue;
                }
                $path = 'cms-managed/'.$asset->object_key;
                if (! isset($usage[$path]) && isset($protectedAssets[$asset->id])) {
                    $usage[$path] = ['Protected content snapshot'];
                }
                $images[] = ['name' => $preview['payload']['name'], 'path' => $path, 'url' => route('courses.managed-media', ['hold' => $preview['hold'], 'asset' => $asset->id, 'preview' => 1]), 'size' => number_format($asset->byte_size / 1024, 2).' KB', 'managed' => true, 'can_embed' => false, 'is_unused' => ! isset($usage[$path]), 'uses' => $usage[$path] ?? [], 'version' => $management ? $this->mutation->vaultVersion($path) : ''];
            }
        }
        usort($images, static fn (array $a, array $b): int => strcasecmp($a['name'], $b['name']));

        return $images;
    }

    /** @return array<string,list<string>> */
    private function usage(): array
    {
        $result = [];
        foreach (['courses' => ['photo', 'name', ['description', 'course_outline']], 'blog_posts' => ['image', 'title', ['content']], 'course_categories' => ['image', 'name', ['description']], 'teachers' => ['photo', 'name', ['bio']], 'testimonials' => ['photo', 'student_name', ['content']], 'notices' => ['image', 'title', ['subtitle']], 'site_settings' => ['value', 'key', ['value']], 'f_a_q_s' => ['answer', 'question', ['answer']]] as $table => [$column,$label,$rich]) {
            foreach (DB::table($table)->select(array_unique(['id', $column, $label, ...$rich]))->get() as $row) {
                $description = ucwords(str_replace('_', ' ', $table)).': '.$row->{$label};
                if (is_string($row->{$column}) && $row->{$column} !== '') {
                    $result[ltrim($row->{$column}, '/')][] = $description;
                }
                foreach ($rich as $field) {
                    if (is_string($row->{$field})) {
                        preg_match_all('~site/img/[^\s"\'<>]+~', $row->{$field}, $matches);
                        foreach ($matches[0] as $path) {
                            $result[$path][] = $description;
                        }
                    }
                }
            }
        }

        return $result;
    }
}
