<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\CourseMutation;
use App\Support\BrandingFieldCatalogue;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingBrandingStorageAdmissionNativeTest extends TestCase
{
    private CourseMutation $writer;

    /** @var array<int, array<string, mixed>> */
    private array $observations = [];

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires owned MariaDB Branding storage-admission qualification.');
        }
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        config(['goldeneye.phase_iv_branding' => false]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $this->writer = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql')));
        DB::listen(function ($event): void {
            $this->observations[] = ['sql' => $event->sql, 'bindings' => $event->bindings];
        });
        $this->observations[] = ['metadata' => (array) DB::selectOne('SELECT COLUMN_TYPE, CHARACTER_MAXIMUM_LENGTH, CHARACTER_SET_NAME, COLLATION_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?', ['site_settings', 'key']), 'sql_mode' => (array) DB::selectOne('SELECT @@sql_mode AS mode')];
        config(['goldeneye.phase_iv_branding' => true]);
    }

    protected function tearDown(): void
    {
        $directory = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
        if ($directory && isset($this->writer)) {
            if (! is_dir($directory)) {
                mkdir($directory, 0700, true);
            }
            file_put_contents($directory.'/storage-'.substr(hash('sha256', $this->nameWithDataSet()), 0, 20).'.json', json_encode(['case' => $this->nameWithDataSet(), 'observations' => $this->observations, 'state' => $this->state(), 'public' => SiteSetting::publicValues()], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        }
        DB::purge();
        parent::tearDown();
    }

    public static function storageAssignments(): iterable
    {
        $prefixes = ['ascii' => 'hero_title', 'combining' => "he\u{0301}ro_title", 'width' => 'ｈｅｒｏ＿ｔｉｔｌｅ'];
        foreach ($prefixes as $name => $prefix) {
            $key = $prefix.str_repeat(' ', 255 - mb_strlen($prefix)).'X';
            foreach (['insert', 'insert-ignore', 'insert-id', 'update', 'upsert-row', 'upsert-assignment', 'model-save', 'save-quietly', 'save-or-fail', 'update-quietly', 'update-or-fail', 'update-or-create', 'increment-extra'] as $operation) {
                yield $name.'-'.$operation => [$key, $operation];
            }
        }
    }

    #[DataProvider('storageAssignments')]
    public function test_storage_converted_protected_inputs_leave_complete_state_unchanged(string $key, string $operation): void
    {
        $this->assertSame(256, mb_strlen($key));
        $actual = DB::selectOne('SELECT CONVERT(? USING utf8mb4) COLLATE utf8mb4_unicode_ci = ? AS full_equal, LEFT(CONVERT(? USING utf8mb4), 255) COLLATE utf8mb4_unicode_ci = ? AS stored_equal', [$key, 'hero_title', $key, 'hero_title']);
        $this->assertSame(0, (int) $actual->full_equal);
        $this->assertSame(1, (int) $actual->stored_equal);
        $this->seedPreservedState();
        $before = $this->state();
        $public = SiteSetting::publicValues();
        $row = ['key' => $key, 'value' => 'UNRECEIPTED-TRUNCATED-PROTECTED', 'type' => 'text'];
        $setting = SiteSetting::where('key', 'scratch_storage')->firstOrFail();
        try {
            match ($operation) {
                'insert' => SiteSetting::query()->toBase()->insert($row),
                'insert-ignore' => SiteSetting::query()->toBase()->insertOrIgnore($row),
                'insert-id' => SiteSetting::query()->toBase()->insertGetId($row),
                'update' => SiteSetting::where('key', 'scratch_storage')->toBase()->update(['site_settings.KEY' => $key]),
                'upsert-row' => SiteSetting::query()->toBase()->upsert([$row], ['key'], ['value']),
                'upsert-assignment' => SiteSetting::query()->toBase()->upsert([['key' => 'scratch_storage', 'value' => 'incoming', 'type' => 'text']], ['key'], ['site_settings.KEY' => $key, 'value' => 'incoming']),
                'model-save' => (new SiteSetting($row))->save(),
                'save-quietly' => (new SiteSetting($row))->saveQuietly(),
                'save-or-fail' => (new SiteSetting($row))->saveOrFail(),
                'update-quietly' => $setting->updateQuietly($row),
                'update-or-fail' => $setting->updateOrFail($row),
                'update-or-create' => SiteSetting::updateOrCreate(['key' => 'scratch_storage'], $row),
                'increment-extra' => SiteSetting::where('key', 'scratch_storage')->increment('value', 1, ['key' => $key]),
            };
            $this->observations[] = ['returned_without_rejection' => $operation, 'warnings' => DB::select('SHOW WARNINGS')];
        } catch (LogicException $error) {
            $this->observations[] = ['rejection' => get_class($error), 'message' => $error->getMessage()];
        } catch (QueryException $error) {
            $this->observations[] = ['strict_rejection' => $error->errorInfo, 'sql' => $error->getSql(), 'bindings' => $error->getBindings()];
            $this->assertSame(1406, (int) $error->errorInfo[1]);
        }
        $this->assertSame($before, $this->state());
        $this->assertSame($public, SiteSetting::publicValues());
        $this->assertDatabaseMissing('site_settings', ['key' => 'hero_title']);
        $this->assertSame(0, DB::transactionLevel());
    }

    public function test_ignore_batch_rejects_before_any_unowned_member_is_inserted(): void
    {
        $this->seedPreservedState();
        $before = $this->state();
        $public = SiteSetting::publicValues();
        try {
            SiteSetting::query()->toBase()->insertOrIgnore([
                ['key' => 'scratch_new_batch', 'value' => 'must not commit', 'type' => 'text'],
                ['key' => 'hero_title'.str_repeat(' ', 245).'X', 'value' => 'must reject', 'type' => 'text'],
            ]);
        } catch (LogicException) {
        }
        $this->assertSame($before, $this->state());
        $this->assertSame($public, SiteSetting::publicValues());
        $this->assertDatabaseMissing('site_settings', ['key' => 'scratch_new_batch']);
    }

    public static function unicodeBoundaries(): iterable
    {
        yield 'ascii' => [str_repeat('u', 255)];
        yield 'three-byte' => [str_repeat('界', 255)];
        yield 'four-byte' => [str_repeat('😀', 255)];
        yield 'combining-characters' => [str_repeat("a\u{0301}", 127).'Z'];
    }

    #[DataProvider('unicodeBoundaries')]
    public function test_genuine_unowned_character_boundary_retains_strict_ignore_and_upsert_semantics(string $key): void
    {
        $this->assertSame(255, mb_strlen($key));
        $builder = SiteSetting::query()->toBase();
        $this->assertTrue($builder->insert(['key' => $key, 'value' => 'boundary', 'type' => 'text']));
        $stored = DB::selectOne('SELECT CHAR_LENGTH(`key`) AS characters, LENGTH(`key`) AS bytes FROM site_settings WHERE `key`=?', [$key]);
        $this->assertSame(255, (int) $stored->characters);
        $this->assertSame(strlen($key), (int) $stored->bytes);
        $before = $this->state();
        try {
            $builder->insert(['key' => $key.'X', 'value' => 'strict overflow', 'type' => 'text']);
            $this->fail('Strict INSERT must retain native 1406 behavior for genuine unowned overflow.');
        } catch (QueryException $error) {
            $this->assertSame(1406, (int) $error->errorInfo[1]);
        }
        $this->assertSame($before, $this->state());
        $this->assertSame(0, $builder->insertOrIgnore(['key' => $key.'X', 'value' => 'ignored duplicate', 'type' => 'text']));
        $this->assertSame($before, $this->state());
        $builder->upsert([['key' => $key, 'value' => 'incoming', 'type' => 'text']], ['key'], ['site_settings.value' => DB::raw("concat(site_settings.value, '-expression')")]);
        $this->assertSame('boundary-expression', SiteSetting::publicValues()[$key]);
        $this->assertDatabaseCount('cms_content_documents', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_new_long_unowned_ignored_input_keeps_native_truncation_and_warning(): void
    {
        $input = 'scratch_'.str_repeat('界', 300);
        $prefix = mb_substr($input, 0, 255);
        $this->assertSame(1, SiteSetting::query()->toBase()->insertOrIgnore(['key' => $input, 'value' => 'still unowned', 'type' => 'text']));
        $warnings = DB::select('SHOW WARNINGS');
        $this->observations[] = ['input' => $input, 'stored_prefix' => $prefix, 'warnings' => $warnings];
        $this->assertSame(1265, (int) $warnings[0]->Code);
        $this->assertSame('still unowned', SiteSetting::publicValues()[$prefix]);
        $this->assertSame($prefix, DB::table('site_settings')->value('key'));
        $this->assertDatabaseCount('cms_content_documents', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_same_builder_uses_actual_changed_character_limit_without_cached_metadata(): void
    {
        $builder = SiteSetting::query()->toBase();
        DB::statement('ALTER TABLE site_settings MODIFY `key` VARCHAR(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
        $input = 'hero_title'.str_repeat(' ', 118).'X';
        $before = $this->state();
        try {
            $builder->insertOrIgnore(['key' => $input, 'value' => 'must reject', 'type' => 'text']);
        } catch (LogicException) {
        }
        $this->assertSame($before, $this->state());
        DB::statement('ALTER TABLE site_settings MODIFY `key` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
        $this->assertSame(1, $builder->insertOrIgnore(['key' => $input, 'value' => 'now genuinely unowned', 'type' => 'text']));
        $this->assertSame($input, DB::table('site_settings')->value('key'));
        $this->assertDatabaseMissing('site_settings', ['key' => 'hero_title']);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    public function test_concurrent_qualified_creation_remains_intact_when_converted_input_is_rejected(): void
    {
        $created = null;
        $fired = false;
        DB::listen(function ($event) use (&$created, &$fired): void {
            if (! $fired && str_contains($event->sql, ' AS protected_key')) {
                $fired = true;
                $created = $this->qualifiedPeer();
            }
        });
        try {
            SiteSetting::query()->toBase()->insertOrIgnore(['key' => 'hero_title'.str_repeat(' ', 245).'X', 'value' => 'must not overwrite peer', 'type' => 'text']);
        } catch (LogicException) {
        }
        $this->assertTrue($fired);
        $this->assertSame($created, $this->state());
        $this->assertSame('STORAGE-QUALIFIED-WINNER', SiteSetting::publicValues()['hero_title']);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertDatabaseCount('cms_content_documents', 1);
    }

    private function seedPreservedState(): void
    {
        SiteSetting::create(['key' => 'scratch_storage', 'value' => '10', 'type' => 'text']);
        $this->writer->saveBranding((string) Str::uuid(), 'storage-admission', ['about_content_title' => ['value' => 'preserved native head', 'expected' => BrandingFieldCatalogue::version(null)]]);
    }

    /** @return array<string, mixed> */
    private function state(): array
    {
        return json_decode(json_encode(['rows' => DB::table('site_settings')->orderBy('id')->get()->all(), 'documents' => DB::table('cms_content_documents')->orderBy('id')->get()->all(), 'receipts' => DB::table('cms_mutations')->orderBy('id')->get()->all(), 'admissions' => DB::table('cms_document_admissions')->orderBy('document_id')->get()->all()], JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR);
    }

    /** @return array<string, mixed> */
    private function qualifiedPeer(): array
    {
        $script = <<<'PHP'
require $argv[1].'/vendor/autoload.php';
$input=json_decode(stream_get_contents(STDIN),true,flags:JSON_THROW_ON_ERROR);
$app=require $argv[1].'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default'=>'mysql','database.connections.mysql'=>$input['configuration'],'goldeneye.phase_iv_branding'=>true]);
Illuminate\Support\Facades\DB::purge('mysql');
(new App\Services\CourseMutation(App\Support\SharedHostingConnectionProfile::fromConfiguration($input['configuration'])))->saveBranding($input['receipt'],'storage-peer',['hero_title'=>['value'=>'STORAGE-QUALIFIED-WINNER','expected'=>App\Support\BrandingFieldCatalogue::version(null)]]);
echo json_encode(['rows'=>Illuminate\Support\Facades\DB::table('site_settings')->orderBy('id')->get()->all(),'documents'=>Illuminate\Support\Facades\DB::table('cms_content_documents')->orderBy('id')->get()->all(),'receipts'=>Illuminate\Support\Facades\DB::table('cms_mutations')->orderBy('id')->get()->all(),'admissions'=>Illuminate\Support\Facades\DB::table('cms_document_admissions')->orderBy('document_id')->get()->all()],JSON_THROW_ON_ERROR);
PHP;
        $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', '-r', $script, base_path()]);
        $process->setInput(json_encode(['configuration' => config('database.connections.mysql'), 'receipt' => (string) Str::uuid()], JSON_THROW_ON_ERROR));
        $process->setTimeout(20);
        $process->mustRun();

        return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
    }
}
