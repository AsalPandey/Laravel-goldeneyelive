<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Notice;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\BrandingFieldCatalogue;
use App\Support\CourseCallerContext;
use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingMediaVaultNativeTest extends TestCase
{
    private CourseMutation $writer;

    private ManagedCourseMedia $media;

    private SharedHostingConnectionProfile $profile;

    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires owned MariaDB Media Vault qualification.');
        }
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_media_vault' => true, 'goldeneye.release_containment' => true]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $this->profile = SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql'));
        $this->writer = new CourseMutation($this->profile);
        $this->directory = sys_get_temp_dir().'/ge-vault-native-'.Str::uuid();
        $this->media = new ManagedCourseMedia($this->profile, $this->directory);
        $this->app->instance(CourseMutation::class, $this->writer);
        $this->app->instance(ManagedCourseMedia::class, $this->media);
    }

    protected function tearDown(): void
    {
        if (isset($this->directory)) {
            File::deleteDirectory($this->directory);
        }
        DB::purge();
        parent::tearDown();
    }

    public function test_global_replacement_revises_all_seven_owners_and_keeps_embedded_legacy_content(): void
    {
        $this->assertTrue(method_exists($this->writer, 'vault'));
        $old = $this->publish();
        $course = Course::factory()->create(['photo' => 'site/img/about.jpg', 'description' => '<p><img src="/site/img/about.jpg"></p>']);
        $blog = BlogPost::factory()->create(['image' => 'site/img/about.jpg']);
        $category = CourseCategory::factory()->create(['image' => 'site/img/about.jpg']);
        $teacher = Teacher::factory()->create(['photo' => 'site/img/about.jpg']);
        $testimonial = Testimonial::factory()->create(['photo' => 'site/img/about.jpg']);
        $notice = Notice::factory()->create(['image' => 'site/img/about.jpg']);
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices', 'branding'] as $flag) {
            config(['goldeneye.phase_iv_'.$flag => true]);
        }
        $this->writer->save((string) Str::uuid(), 'test', $course->id, [], null, $old['id']);
        $this->writer->saveBlog((string) Str::uuid(), 'test', $blog->id, [], null, $old['id']);
        $this->writer->saveCategory((string) Str::uuid(), 'test', $category->id, [], $old['id']);
        $this->writer->saveTeacher((string) Str::uuid(), 'test', $teacher->id, [], $old['id']);
        $this->writer->saveTestimonial((string) Str::uuid(), 'test', $testimonial->id, [], $old['id']);
        $this->writer->saveNotice((string) Str::uuid(), 'test', $notice->id, [], $old['id']);
        $this->writer->saveBranding((string) Str::uuid(), 'test', ['hero_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version(null), 'asset' => $old['id']]]);
        $held = $this->media->snapshot($course->id, 'user:1');
        $legacyHash = hash_file('sha256', public_path('site/img/about.jpg'));
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image('replacement'), $receipt, 'test', 'vault');
        $result = $this->writer->vault($receipt, 'test', 'replace', ['asset' => $asset, 'name' => 'replacement.png', 'path' => $old['path'], 'expected' => $this->writer->vaultVersion($old['path'])]);
        $this->assertSame(7, $result['affected']);
        foreach (['courses' => ['photo_asset_id', $course->id], 'blog_posts' => ['image_asset_id', $blog->id], 'course_categories' => ['image_asset_id', $category->id], 'teachers' => ['photo_asset_id', $teacher->id], 'testimonials' => ['photo_asset_id', $testimonial->id], 'notices' => ['image_asset_id', $notice->id], 'site_settings' => ['image_asset_id', (int) DB::table('site_settings')->value('id')]] as $table => [$column,$id]) {
            $row = DB::table($table)->where('id', $id)->first();
            $this->assertSame($asset, $row->{$column});
            $this->assertSame(2, (int) $row->content_revision);
            $this->assertDatabaseHas('cms_media_references', ['document_id' => $row->current_document_id, 'asset_id' => $asset]);
        }
        $this->assertSame('<p><img src="/site/img/about.jpg"></p>', DB::table('courses')->where('id', $course->id)->value('description'));
        $this->assertSame($legacyHash, hash_file('sha256', public_path('site/img/about.jpg')));
        $this->assertNotNull($this->media->heldFile($held['hold'], $old['id'], 'user:1'));
    }

    public function test_same_asset_sessions_have_one_winner_and_one_stale_rejection(): void
    {
        $old = $this->publish();
        $expected = $this->writer->vaultVersion($old['path']);
        $processes = [];
        foreach (['first', 'second'] as $name) {
            $receipt = (string) Str::uuid();
            $asset = $this->media->stage($this->image($name), $receipt, 'test', 'vault');
            $processes[] = $this->peer('replace', $receipt, ['asset' => $asset, 'name' => $name.'.png', 'path' => $old['path'], 'expected' => $expected], true);
        }
        foreach ($processes as $process) {
            $process->start();
        }
        foreach ($processes as $process) {
            $process->wait();
        }
        $states = array_map(fn (Process $process): array => json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR), $processes);
        $this->assertCount(1, array_filter($states, fn (array $state): bool => $state['state'] === 'Committed'));
        $this->assertCount(1, array_filter($states, fn (array $state): bool => $state['state'] === 'Rejected'));
        $this->assertSame(1, DB::table('cms_document_holds')->where('kind', 'VaultPin')->count());
        $this->assertSame(3, DB::table('cms_media_assets')->count());
        $this->record('same-asset-sessions', $states);
    }

    public function test_other_asset_progresses_while_a_caller_holds_the_first_asset(): void
    {
        $first = $this->publish();
        $second = $this->publish();
        $state = NativeMutationBoundary::enter();
        try {
            $pdo = $this->profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
        $caller = CourseCallerContext::enroll($pdo, $this->profile);
        $caller->begin();
        try {
            $caller->vault($this->writer, (string) Str::uuid(), 'test', 'remove', ['path' => $first['path'], 'expected' => $this->writer->vaultVersion($first['path'])]);
            $process = $this->peer('remove', (string) Str::uuid(), ['path' => $second['path'], 'expected' => $this->writer->vaultVersion($second['path'])]);
            $process->setTimeout(8);
            $process->mustRun();
            $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame('Committed', $result['state']);
            $this->assertTrue($pdo->inTransaction());
            $caller->rollBack();
        } finally {
            $caller->disposeConnection($pdo);
            $caller->releaseAfterDisposition();
        }
        $this->assertSame(1, DB::table('cms_document_holds')->where('kind', 'VaultPin')->count());
        $this->record('different-asset-session', $result);
    }

    public function test_reference_waiting_for_removed_library_authority_rejects_without_damaging_bytes(): void
    {
        $old = $this->publish();
        config(['goldeneye.phase_iv_branding' => true]);
        $expected = $this->writer->vaultVersion($old['path']);
        $state = NativeMutationBoundary::enter();
        try {
            $pdo = $this->profile->open();
        } finally {
            NativeMutationBoundary::leave($state);
        }
        $caller = CourseCallerContext::enroll($pdo, $this->profile);
        $caller->begin();
        try {
            $caller->vault($this->writer, (string) Str::uuid(), 'test', 'remove', ['path' => $old['path'], 'expected' => $expected]);
            $process = $this->peer('branding', (string) Str::uuid(), ['asset' => $old['id']]);
            $process->start();
            usleep(250000);
            $this->assertTrue($process->isRunning());
            $caller->commit();
            $process->wait();
            $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame('Rejected', $result['state']);
        } finally {
            $caller->disposeConnection($pdo);
            $caller->releaseAfterDisposition();
        }
        $this->assertDatabaseCount('site_settings', 0);
        $this->assertFileExists($this->directory.'/'.DB::table('cms_media_assets')->value('object_key'));
        $this->record('removed-selection-peer', $result);
    }

    public function test_late_sql_failure_rolls_back_every_owner_but_retains_staged_bytes(): void
    {
        $old = $this->publish();
        config(['goldeneye.phase_iv_branding' => true]);
        $this->writer->saveBranding((string) Str::uuid(), 'test', ['hero_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version(null), 'asset' => $old['id']]]);
        $before = DB::table('site_settings')->first();
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image('failure'), $receipt, 'test', 'vault');
        DB::unprepared("CREATE TRIGGER vault_late_refusal BEFORE INSERT ON cms_content_documents FOR EACH ROW BEGIN IF NEW.owner_type='vault' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='vault late refusal'; END IF; END");
        try {
            try {
                $this->writer->vault($receipt, 'test', 'replace', ['asset' => $asset, 'name' => 'fail.png', 'path' => $old['path'], 'expected' => $this->writer->vaultVersion($old['path'])]);
                $this->fail('Late SQL must reject.');
            } catch (\PDOException $error) {
                $this->assertStringContainsString('vault late refusal', $error->getMessage());
            }
        } finally {
            DB::unprepared('DROP TRIGGER vault_late_refusal');
        }
        $this->assertEquals($before, DB::table('site_settings')->first());
        $this->assertDatabaseMissing('cms_mutations', ['scope' => 'media-vault/v1', 'id' => $receipt]);
        $this->assertFileExists($this->directory.'/'.DB::table('cms_media_assets')->where('id', $asset)->value('object_key'));
    }

    public static function drivers(): iterable
    {
        yield 'mysql' => ['mysql', false];
        yield 'mariadb' => ['mariadb', false];
        yield 'nontransactional receipts' => ['mysql', true];
    }

    #[DataProvider('drivers')]
    public function test_native_engine_admission(string $driver, bool $nonTransactional): void
    {
        $this->assertTrue(method_exists($this->writer, 'vault'));
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'test', 'vault');
        $configuration = config('database.connections.mysql');
        $configuration['driver'] = $driver;
        $writer = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration($configuration));
        if ($nonTransactional) {
            DB::statement('ALTER TABLE cms_mutations ENGINE=MyISAM');
        }
        try {
            try {
                $writer->vault($receipt, 'test', 'publish', ['asset' => $asset, 'name' => 'engine.png']);
                $this->assertFalse($nonTransactional);
            } catch (RuntimeException $error) {
                $this->assertTrue($nonTransactional);
                $this->assertStringContainsString('InnoDB', $error->getMessage());
                $this->assertDatabaseCount('cms_document_holds', 0);
            }
        } finally {
            if ($nonTransactional) {
                DB::statement('ALTER TABLE cms_mutations ENGINE=InnoDB');
            }
        }
    }

    public function test_purge_retains_shared_and_legacy_files_but_removes_clean_library_pins(): void
    {
        $unused = $this->publish();
        $shared = $this->publish();
        config(['goldeneye.phase_iv_branding' => true]);
        $this->writer->saveBranding((string) Str::uuid(), 'test', ['hero_image' => ['value' => '', 'expected' => BrandingFieldCatalogue::version(null), 'asset' => $shared['id']]]);
        $legacy = hash_file('sha256', public_path('site/img/about.jpg'));
        $result = $this->writer->vault((string) Str::uuid(), 'test', 'purge', ['versions' => [$unused['path'] => $this->writer->vaultVersion($unused['path']), $shared['path'] => $this->writer->vaultVersion($shared['path'])]]);
        $this->assertSame(1, $result['removed']);
        $this->assertSame(1, $result['protected']);
        $this->assertSame($legacy, hash_file('sha256', public_path('site/img/about.jpg')));
        DB::table('cms_media_assets')->update(['collect_after' => gmdate('Y-m-d H:i:s', time() - 1)]);
        $this->assertSame(1, $this->media->collect(1)['deleted']);
        $this->assertDatabaseHas('cms_media_assets', ['id' => $shared['id'], 'state' => 'Ready']);
    }

    /** @return array<string,mixed> */
    private function publish(): array
    {
        $this->assertTrue(method_exists($this->writer, 'vault'));
        $receipt = (string) Str::uuid();
        $asset = $this->media->stage($this->image(), $receipt, 'test', 'vault');

        return $this->writer->vault($receipt, 'test', 'publish', ['asset' => $asset, 'name' => 'native.png']);
    }

    /** @param array<string,mixed> $input */
    private function peer(string $operation, string $receipt, array $input, bool $delay = false): Process
    {
        $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', base_path('tests/phase_iv_media_vault_worker.php'), base_path()]);
        $process->setInput(json_encode(['configuration' => config('database.connections.mysql'), 'operation' => $operation, 'receipt' => $receipt, 'input' => $input, 'delay' => $delay], JSON_THROW_ON_ERROR));
        $process->setTimeout(20);

        return $process;
    }

    private function image(string $suffix = ''): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('native.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9k8AAAAASUVORK5CYII=').$suffix);
    }

    /** @param array<string,mixed>|list<array<string,mixed>> $observation */
    private function record(string $name, array $observation): void
    {
        $directory = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
        if ($directory) {
            if (! is_dir($directory)) {
                mkdir($directory, 0700, true);
            }file_put_contents($directory.'/'.$name.'.json', json_encode($observation, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        }
    }
}
