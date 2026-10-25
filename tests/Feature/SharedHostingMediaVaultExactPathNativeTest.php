<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use App\Support\CourseMutationRejected;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingMediaVaultExactPathNativeTest extends TestCase
{
    private CourseMutation $writer;

    private ManagedCourseMedia $media;

    private SharedHostingConnectionProfile $profile;

    private string $directory;

    /** @var list<string> */
    private array $publicFiles = [];

    /** @var list<array<string, mixed>> */
    private array $observations = [];

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires owned MariaDB and case-sensitive Linux files.');
        }
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        config(['goldeneye.phase_iv_media_vault' => true]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $this->profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $this->writer = new CourseMutation($this->profile);
        $this->directory = sys_get_temp_dir().'/ge-vault-exact-'.Str::uuid();
        $this->media = new ManagedCourseMedia($this->profile, $this->directory);
    }

    protected function tearDown(): void
    {
        if (isset($this->directory)) {
            $output = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
            if ($output) {
                File::ensureDirectoryExists($output);
                file_put_contents($output.'/exact-'.substr(hash('sha256', $this->nameWithDataSet()), 0, 20).'.json', json_encode(['identity' => $this->nameWithDataSet(), 'observations' => $this->observations, 'state' => $this->authority()], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
            }
            File::deleteDirectory($this->directory);
        }
        foreach ($this->publicFiles as $path) {
            unlink(public_path($path));
        }
        DB::purge();
        parent::tearDown();
    }

    /** @return iterable<string, array{string, string}> */
    public static function selectors(): iterable
    {
        foreach (['course', 'blog', 'category', 'teacher', 'testimonial', 'notice', 'branding'] as $owner) {
            foreach (['case', 'accent', 'combining', 'padding', 'multibyte-case'] as $variant) {
                yield $owner.' '.$variant => [$owner, $variant];
            }
        }
    }

    /** @return array{string, string} */
    private function paths(string $variant): array
    {
        $prefix = 'site/img/h-correction-'.Str::uuid().'-';
        [$one, $two] = match ($variant) {
            'case' => ['image.jpg', 'IMAGE.JPG'],
            'accent' => ['image-e.jpg', 'image-é.jpg'],
            'combining' => ['image-é.jpg', "image-e\u{0301}.jpg"],
            'padding' => ['image.jpg', 'image.jpg '],
            'multibyte-case' => ['image-ü.jpg', 'image-Ü.jpg'],
        };
        $paths = [$prefix.$one, $prefix.$two];
        foreach ($paths as $path) {
            copy(public_path('site/img/about.jpg'), public_path($path));
            $this->publicFiles[] = $path;
        }
        $this->assertNotSame(fileinode(public_path($paths[0])), fileinode(public_path($paths[1])));
        $this->observations[] = ['files' => array_map(static fn (string $path): array => ['path' => $path, 'hex' => bin2hex($path), 'inode' => fileinode(public_path($path)), 'sha256' => hash_file('sha256', public_path($path))], $paths)];

        return $paths;
    }

    /** @return array{string, string, int} */
    private function owner(string $owner, string $path, bool $second = false): array
    {
        $row = match ($owner) {
            'course' => Course::factory()->create(['photo' => $path]),
            'blog' => BlogPost::factory()->create(['image' => $path]),
            'category' => CourseCategory::factory()->create(['image' => $path]),
            'teacher' => Teacher::factory()->create(['photo' => $path]),
            'testimonial' => Testimonial::factory()->create(['photo' => $path]),
            'notice' => Notice::factory()->create(['image' => $path]),
            'branding' => SiteSetting::create(['key' => $second ? 'site_logo' : 'hero_image', 'type' => 'image', 'value' => $path]),
        };

        return [$row->getTable(), match ($owner) {
            'course', 'teacher', 'testimonial' => 'photo', 'branding' => 'value', default => 'image'
        }, $row->id];
    }

    private function enableOwners(): void
    {
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices', 'branding'] as $flag) {
            config(['goldeneye.phase_iv_'.$flag => true]);
        }
        $this->writer = new CourseMutation($this->profile);
    }

    /** @return array{string, array<string, mixed>} */
    private function replacement(string $path): array
    {
        $receipt = (string) Str::uuid();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII=');
        $asset = $this->media->stage(UploadedFile::fake()->createWithContent('replacement.png', $png), $receipt, 'test', 'vault');

        return [$receipt, ['asset' => $asset, 'name' => 'replacement.png', 'path' => $path, 'expected' => $this->writer->vaultVersion($path)]];
    }

    #[DataProvider('selectors')]
    public function test_sql_target_locks_versions_and_receipts_use_only_byte_exact_paths(string $owner, string $variant): void
    {
        [$one, $two] = $this->paths($variant);
        [$table, $column, $first] = $this->owner($owner, $one);
        [, , $second] = $this->owner($owner, $two, true);
        $sql = DB::selectOne('SELECT ? COLLATE utf8mb4_unicode_ci = ? AS collated, CAST(? AS BINARY) = CAST(? AS BINARY) AS exact_bytes', [$one, $two, $one, $two]);
        $this->assertSame(1, (int) $sql->collated);
        $this->assertSame(0, (int) $sql->exact_bytes);
        $this->observations[] = ['comparison' => (array) $sql, 'column' => DB::select('SELECT COLUMN_TYPE, COLLATION_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?', [$table, $column]), 'plan' => DB::select('EXPLAIN SELECT * FROM '.$table.' WHERE '.$column.'=? AND CAST('.$column.' AS BINARY)=CAST(? AS BINARY) ORDER BY id', [$one, $one])];
        $preserved = (array) DB::table($table)->where('id', $second)->first();
        $this->enableOwners();
        $otherVersion = $this->writer->vaultVersion($two);
        [$receipt, $input] = $this->replacement($one);
        $result = $this->writer->vault($receipt, 'test', 'replace', $input);
        $this->assertSame(1, $result['affected']);
        $this->assertSame($preserved, (array) DB::table($table)->where('id', $second)->first());
        $changed = DB::table($table)->where('id', $first)->first();
        $this->assertStringStartsWith('cms-managed/', $changed->{$column});
        $this->assertSame(1, (int) $changed->content_revision);
        $this->assertSame($otherVersion, $this->writer->vaultVersion($two));
        $this->assertNotSame($input['expected'], $this->writer->vaultVersion($one));
        $this->assertDatabaseCount('cms_content_documents', 2);
        $this->assertDatabaseCount('cms_document_admissions', 2);
        $this->assertDatabaseCount('cms_media_references', 2);
        $this->assertDatabaseCount('cms_document_holds', 1);
        $gate = DB::table('cms_mutations')->where('scope', 'vault-gate/v1')->sole();
        $this->assertSame(hash('sha256', $one), $gate->payload_hash);
        $this->assertSame(['generation' => 1], json_decode($gate->result, true));
        $after = $this->authority();
        $this->assertSame($result, $this->writer->vault($receipt, 'test', 'replace', $input));
        $this->assertSame($after, $this->authority());
        try {
            $this->writer->vault((string) Str::uuid(), 'test', 'replace', $input);
            $this->fail('Stale exact-path replacement accepted.');
        } catch (CourseMutationRejected) {
            $this->assertSame($after, $this->authority());
        }
        $this->observations[] = ['receipt' => $result, 'preserved' => $preserved, 'after' => $after];
    }

    public function test_mixed_module_replacement_excludes_collated_but_unsupported_other_owner(): void
    {
        [$one, $two] = $this->paths('case');
        $this->owner('course', $one);
        $this->owner('blog', $one);
        [, , $teacher] = $this->owner('teacher', $two);
        SiteSetting::create(['key' => 'unsupported_vault_setting', 'type' => 'image', 'value' => $two]);
        $this->enableOwners();
        config(['goldeneye.phase_iv_teachers' => false]);
        $this->writer = new CourseMutation($this->profile);
        [$receipt, $input] = $this->replacement($one);
        $result = $this->writer->vault($receipt, 'test', 'replace', $input);
        $this->assertSame(2, $result['affected']);
        $this->assertSame($two, DB::table('teachers')->where('id', $teacher)->value('photo'));
        $this->assertSame($two, DB::table('site_settings')->value('value'));
    }

    public function test_case_distinct_path_replacement_progresses_during_other_path_caller_root(): void
    {
        [$one, $two] = $this->paths('case');
        $this->owner('branding', $one);
        $this->owner('branding', $two, true);
        $this->enableOwners();
        [$receipt, $input] = $this->replacement($one);
        [$otherReceipt, $otherInput] = $this->replacement($two);
        $state = NativeMutationBoundary::enter();
        try {
            $pdo = $this->profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
        $caller = CourseCallerContext::enroll($pdo, $this->profile);
        $caller->begin();
        $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', base_path('tests/phase_iv_media_vault_worker.php'), base_path()]);
        $process->setInput(json_encode(['configuration' => config('database.connections.mysql'), 'operation' => 'replace', 'receipt' => $otherReceipt, 'input' => $otherInput], JSON_THROW_ON_ERROR));
        $process->setTimeout(10);
        try {
            $caller->vault($this->writer, $receipt, 'test', 'replace', $input);
            $process->start();
            $deadline = microtime(true) + 5;
            while ($process->isRunning() && microtime(true) < $deadline) {
                usleep(20000);
            }
            $this->observations[] = ['parent_session' => $pdo->query('SELECT CONNECTION_ID()')->fetchColumn(), 'processes' => DB::select('SHOW FULL PROCESSLIST')];
            $this->assertFalse($process->isRunning(), 'A different byte-exact path must progress independently.');
            $this->assertTrue($process->isSuccessful(), $process->getErrorOutput());
            $peer = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame('Committed', $peer['state']);
            $this->assertSame(1, $peer['result']['affected']);
            $this->assertTrue($pdo->inTransaction());
            $caller->rollBack();
        } finally {
            $process->stop();
            $caller->disposeConnection($pdo);
            $caller->releaseAfterDisposition();
        }
        $this->assertSame($one, DB::table('site_settings')->where('key', 'hero_image')->value('value'));
        $this->assertStringStartsWith('cms-managed/', DB::table('site_settings')->where('key', 'site_logo')->value('value'));
        $this->assertDatabaseMissing('cms_mutations', ['scope' => CourseMutation::VaultScope, 'id' => $receipt]);
        $this->observations[] = ['peer' => $peer, 'root_rolled_back' => true];
    }

    /** @return array<string, mixed> */
    private function authority(): array
    {
        $state = [];
        foreach (['courses', 'blog_posts', 'course_categories', 'teachers', 'testimonials', 'notices', 'site_settings', 'cms_media_assets', 'cms_asset_admissions', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references', 'cms_document_holds', 'cms_mutations'] as $table) {
            $rows = DB::table($table)->get()->map(static fn ($row): array => (array) $row)->all();
            usort($rows, static fn (array $a, array $b): int => strcmp(json_encode($a), json_encode($b)));
            $state[$table] = $rows;
        }

        return $state;
    }
}
