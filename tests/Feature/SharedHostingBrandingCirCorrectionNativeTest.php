<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\CourseMutation;
use App\Support\BrandingFieldCatalogue;
use App\Support\CourseMutationRejected;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingBrandingCirCorrectionNativeTest extends TestCase
{
    private CourseMutation $writer;

    /** @var array<int, array<string, mixed>> */
    private array $statements = [];

    /** @var array<string, mixed> */
    private array $keyColumn;

    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires owned MariaDB actual-column-collation Branding CIR qualification.');
        }
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_branding' => false]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $this->writer = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql')));
        $this->keyColumn = (array) DB::selectOne('SELECT COLUMN_TYPE, CHARACTER_SET_NAME, COLLATION_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?', ['site_settings', 'key']);
        $this->assertSame('utf8mb4_unicode_ci', $this->keyColumn['COLLATION_NAME']);
        DB::listen(function ($event): void {
            $this->statements[] = ['sql' => $event->sql, 'bindings' => $event->bindings];
        });
        config(['goldeneye.phase_iv_branding' => true]);
    }

    protected function tearDown(): void
    {
        $directory = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
        if ($directory && isset($this->writer)) {
            if (! is_dir($directory)) {
                mkdir($directory, 0700, true);
            }
            $path = $directory.'/cir-'.substr(hash('sha256', $this->nameWithDataSet()), 0, 16).'.json';
            file_put_contents($path, json_encode(['case' => $this->nameWithDataSet(), 'key_column' => $this->keyColumn, 'statements' => $this->statements, 'state' => $this->state(), 'public' => SiteSetting::publicValues()], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        }
        DB::purge();
        parent::tearDown();
    }

    public static function keys(): iterable
    {
        yield 'canonical' => ['hero_title'];
        yield 'case' => ['HERO_TITLE'];
        yield 'trailing-space' => ['hero_title '];
        yield 'accent' => ['héro_title'];
        yield 'combining-accent' => ["he\u{0301}ro_title"];
        yield 'width' => ['ｈero_title'];
    }

    public static function incomingKeys(): iterable
    {
        foreach (self::keys() as $name => [$key]) {
            foreach (['update', 'insert', 'upsert-row', 'upsert-assignment', 'model-save'] as $operation) {
                yield $name.'-'.$operation => [$key, $operation];
            }
        }
    }

    #[DataProvider('incomingKeys')]
    public function test_inherited_writers_reject_actual_collation_equivalent_protected_incoming_keys(string $key, string $operation): void
    {
        $this->assertColumnEquivalent($key);
        SiteSetting::create(['key' => 'scratch_input', 'value' => 'unowned', 'type' => 'text']);
        $before = $this->state();
        try {
            match ($operation) {
                'update' => SiteSetting::where('key', 'scratch_input')->toBase()->update(['site_settings.KEY' => $key]),
                'insert' => SiteSetting::query()->toBase()->insert(['KEY' => $key, 'value' => 'bypass', 'type' => 'text']),
                'upsert-row' => SiteSetting::query()->toBase()->upsert([['key' => $key, 'value' => 'bypass', 'type' => 'text']], ['key'], ['value']),
                'upsert-assignment' => SiteSetting::query()->toBase()->upsert([['key' => 'scratch_input', 'value' => 'bypass', 'type' => 'text']], ['key'], ['KEY' => $key]),
                'model-save' => SiteSetting::create(['key' => $key, 'value' => 'bypass', 'type' => 'text']),
            };
            $this->fail('SQL-equivalent protected identity must reject before inherited mutation.');
        } catch (LogicException) {
            $this->assertSame($before, $this->state());
            $this->assertDatabaseMissing('site_settings', ['key' => 'hero_title']);
        }
    }

    public static function aliases(): iterable
    {
        foreach (self::keys() as $name => [$key]) {
            if ($name !== 'canonical') {
                yield $name => [$key];
            }
        }
    }

    #[DataProvider('aliases')]
    public function test_native_save_rejects_preexisting_noncanonical_identity_and_rolls_back_earlier_batch_member(string $alias): void
    {
        $this->assertColumnEquivalent($alias);
        config(['goldeneye.phase_iv_branding' => false]);
        SiteSetting::create(['key' => $alias, 'value' => 'legacy alias', 'type' => 'text']);
        SiteSetting::create(['key' => 'scratch_preserve', 'value' => 'unchanged', 'type' => 'text']);
        config(['goldeneye.phase_iv_branding' => true]);
        $row = (array) DB::table('site_settings')->where('key', 'hero_title')->first();
        $this->assertSame($alias, $row['key']);
        $before = $this->state();
        $receipt = (string) Str::uuid();
        try {
            $this->writer->saveBranding($receipt, 'cir-native', [
                'about_content_title' => ['value' => 'must roll back', 'expected' => BrandingFieldCatalogue::version(null)],
                'hero_title' => ['value' => 'must reject', 'expected' => BrandingFieldCatalogue::version($row)],
            ]);
            $this->fail('Native canonical save must reject a differently spelled existing identity.');
        } catch (CourseMutationRejected $exception) {
            $this->assertSame('branding_versions', $exception->field);
        }
        $this->assertSame($before, $this->state());
        $this->assertDatabaseMissing('site_settings', ['key' => 'about_content_title']);
        $this->assertDatabaseMissing('cms_mutations', ['id' => $receipt]);
        $this->assertDatabaseCount('cms_content_documents', 0);
    }

    public function test_noncanonical_ready_head_does_not_bypass_public_document_admission(): void
    {
        $this->saveCanonical();
        config(['goldeneye.phase_iv_branding' => false]);
        SiteSetting::where('key', 'hero_title')->update(['key' => 'HERO_TITLE']);
        config(['goldeneye.phase_iv_branding' => true]);
        $before = $this->state();
        $values = SiteSetting::publicValues();
        $this->assertArrayNotHasKey('hero_title', $values);
        $this->assertArrayNotHasKey('HERO_TITLE', $values, 'A noncanonical Ready row cannot skip its document identity check.');
        $this->assertSame($before, $this->state());
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    public function test_instance_quiet_and_or_fail_helpers_cannot_create_a_collated_protected_identity(): void
    {
        SiteSetting::create(['key' => 'scratch_instance', 'value' => 'unowned', 'type' => 'text']);
        $before = $this->state();
        foreach (self::aliases() as [$alias]) {
            foreach (['saveQuietly', 'saveOrFail', 'updateOrFail'] as $operation) {
                $setting = $operation === 'saveQuietly'
                    ? new SiteSetting(['key' => $alias, 'value' => 'bypass', 'type' => 'text'])
                    : SiteSetting::where('key', 'scratch_instance')->firstOrFail();
                try {
                    if ($operation === 'updateOrFail') {
                        $setting->updateOrFail(['key' => $alias]);
                    } else {
                        if ($operation === 'saveOrFail') {
                            $setting->fill(['key' => $alias]);
                        }
                        $setting->{$operation}();
                    }
                    $this->fail('Instance helper must enforce the actual collated protected identity.');
                } catch (LogicException) {
                    $this->assertSame($before, $this->state());
                    $this->assertSame(0, DB::transactionLevel());
                }
            }
        }
    }

    public function test_existing_canonical_identity_alias_predicates_and_mixed_inputs_preserve_complete_authority(): void
    {
        $this->saveCanonical();
        SiteSetting::create(['key' => 'scratch_mixed', 'value' => 'unowned', 'type' => 'text']);
        $before = $this->state();
        foreach (self::keys() as [$key]) {
            foreach (['update', 'delete', 'mixed-upsert'] as $operation) {
                try {
                    match ($operation) {
                        'update' => SiteSetting::where('key', $key)->update(['value' => 'bypass']),
                        'delete' => SiteSetting::where('key', $key)->toBase()->delete(),
                        'mixed-upsert' => SiteSetting::query()->toBase()->upsert([
                            ['key' => 'scratch_mixed', 'value' => 'must roll back'],
                            ['key' => $key, 'value' => 'bypass'],
                        ], ['key'], ['value']),
                    };
                    $this->fail('Existing protected or mixed batch must reject.');
                } catch (LogicException) {
                    $this->assertSame($before, $this->state());
                }
            }
        }
        $this->assertSame('CIR-QUALIFIED-WINNER', SiteSetting::publicValues()['hero_title']);
    }

    public static function collisionAssignments(): iterable
    {
        yield 'qualified-scalar' => [['site_settings.value' => 'after']];
        yield 'unqualified-scalar' => [['value' => 'after']];
        yield 'qualified-expression' => [['site_settings.value' => 'expression']];
        yield 'list' => [['value']];
    }

    #[DataProvider('collisionAssignments')]
    public function test_explicit_id_collision_with_protected_key_keeps_every_authority_column(array $update): void
    {
        $this->saveCanonical();
        if (($update['site_settings.value'] ?? null) === 'expression') {
            $update['site_settings.value'] = DB::raw("concat(site_settings.value, '-expression')");
        }
        $before = $this->state();
        $id = DB::table('site_settings')->where('key', 'hero_title')->value('id');
        try {
            SiteSetting::query()->toBase()->upsert([['ID' => $id, 'key' => 'scratch_collision', 'value' => 'incoming', 'type' => 'text']], ['ID'], $update);
        } catch (LogicException) {
        }
        $this->assertSame($before, $this->state());
        $this->assertSame('CIR-QUALIFIED-WINNER', SiteSetting::publicValues()['hero_title']);
    }

    public static function unownedAssignments(): iterable
    {
        yield 'unqualified-scalar' => [['value' => "after ' scalar"], "after ' scalar", false];
        yield 'qualified-scalar' => [['site_settings.value' => "after ' scalar"], "after ' scalar", false];
        yield 'case-column-scalar' => [['site_settings.VALUE' => "after ' scalar"], "after ' scalar", false];
        yield 'qualified-expression' => [['site_settings.value' => 'expression'], 'before-expression-expression', false];
        yield 'unqualified-expression' => [['value' => 'expression'], 'before-expression-expression', false];
        yield 'unqualified-list' => [['value'], 'incoming', false];
        yield 'case-column-list' => [['VALUE'], 'incoming', false];
        yield 'explicit-id-qualified-scalar' => [['site_settings.value' => "after ' scalar"], "after ' scalar", true];
        yield 'unchanged-qualified-scalar' => [['site_settings.value' => 'before'], 'before', false];
    }

    #[DataProvider('unownedAssignments')]
    public function test_supported_unowned_upserts_preserve_qualified_identifiers_bindings_and_repeat_semantics(array $update, string $expected, bool $byId): void
    {
        SiteSetting::create(['key' => 'scratch_qualified', 'value' => 'before', 'type' => 'text']);
        $id = DB::table('site_settings')->where('key', 'scratch_qualified')->value('id');
        foreach ($update as $column => $value) {
            if ($value === 'expression') {
                $update[$column] = DB::raw("concat(site_settings.value, '-expression')");
            }
        }
        $values = ['key' => 'scratch_qualified', 'value' => 'incoming', 'type' => 'text'];
        if ($byId) {
            $values['ID'] = $id;
        }
        for ($repeat = 0; $repeat < 2; $repeat++) {
            try {
                SiteSetting::query()->toBase()->upsert([$values], [$byId ? 'ID' : 'key'], $update);
            } catch (QueryException $exception) {
                $this->statements[] = ['failed_sql' => $exception->getSql(), 'failed_bindings' => $exception->getBindings(), 'error_info' => $exception->errorInfo];
                throw $exception;
            }
        }
        $this->assertDatabaseHas('site_settings', ['id' => $id, 'key' => 'scratch_qualified', 'value' => $expected]);
        $this->assertDatabaseCount('site_settings', 1);
        $this->assertDatabaseCount('cms_content_documents', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertSame(0, SiteSetting::query()->toBase()->upsert([], ['key'], ['value']));
    }

    public static function aliasRaces(): iterable
    {
        foreach (self::aliases() as $name => [$alias]) {
            foreach (['update', 'delete'] as $operation) {
                yield $name.'-'.$operation => [$alias, $operation];
            }
        }
    }

    #[DataProvider('aliasRaces')]
    public function test_alias_predicate_cannot_change_a_qualified_creator_after_the_bulk_guard(string $alias, string $operation): void
    {
        $this->assertColumnEquivalent($alias);
        SiteSetting::create(['key' => 'scratch_concurrent', 'value' => 'unowned', 'type' => 'text']);
        $armed = true;
        $winner = [];
        DB::listen(function ($event) use (&$armed, &$winner): void {
            if ($armed && str_contains(strtolower($event->sql), 'select exists') && str_contains($event->sql, 'site_settings')) {
                $armed = false;
                $winner = $this->qualifiedPeer();
            }
        });
        $query = SiteSetting::where('key', 'scratch_concurrent')->orWhere('key', $alias)->toBase();
        $operation === 'update' ? $query->update(['value' => 'changed unowned']) : $query->delete();
        $this->assertFalse($armed, 'Separate qualified PHP process must commit between real guard read and actual bulk DML.');
        $this->assertSame($winner['row'], (array) DB::table('site_settings')->where('key', 'hero_title')->first());
        $this->assertSame($winner['document'], (array) DB::table('cms_content_documents')->first());
        $this->assertSame($winner['receipt'], (array) DB::table('cms_mutations')->first());
        $this->assertSame('CIR-QUALIFIED-WINNER', SiteSetting::publicValues()['hero_title']);
        if ($operation === 'update') {
            $this->assertDatabaseHas('site_settings', ['key' => 'scratch_concurrent', 'value' => 'changed unowned']);
        } else {
            $this->assertDatabaseMissing('site_settings', ['key' => 'scratch_concurrent']);
        }
    }

    public function test_genuinely_unowned_case_accent_and_padding_keys_keep_existing_operations(): void
    {
        foreach (['scratch_case', 'SCRATCH_CASE', 'scrátch_accent', 'scratch_padding '] as $key) {
            SiteSetting::query()->toBase()->upsert([['key' => $key, 'value' => 'first', 'type' => 'text']], ['key'], ['value']);
            SiteSetting::where('key', $key)->update(['value' => 'second']);
            $this->assertDatabaseHas('site_settings', ['key' => $key, 'value' => 'second']);
        }
        $this->assertDatabaseCount('cms_mutations', 0);
        $this->assertDatabaseCount('cms_content_documents', 0);
        SiteSetting::where('key', 'scratch_case')->delete();
        $this->assertDatabaseMissing('site_settings', ['key' => 'scratch_case']);
    }

    private function assertColumnEquivalent(string $key): void
    {
        $charset = $this->keyColumn['CHARACTER_SET_NAME'];
        $collation = $this->keyColumn['COLLATION_NAME'];
        $this->assertMatchesRegularExpression('/\A[a-zA-Z0-9_]+\z/', $charset);
        $this->assertMatchesRegularExpression('/\A[a-zA-Z0-9_]+\z/', $collation);
        $equivalent = DB::selectOne('SELECT CONVERT(? USING '.$charset.') COLLATE '.$collation.' = ? AS equivalent', [$key, 'hero_title']);
        $this->assertSame(1, (int) $equivalent->equivalent, 'The actual installed key column must establish the alleged equivalence.');
    }

    private function saveCanonical(): void
    {
        $this->writer->saveBranding((string) Str::uuid(), 'cir-native', ['hero_title' => ['value' => 'CIR-QUALIFIED-WINNER', 'expected' => BrandingFieldCatalogue::version(null)]]);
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
$profile=App\Support\SharedHostingConnectionProfile::fromConfiguration($input['configuration']);
(new App\Services\CourseMutation($profile))->saveBranding($input['receipt'],'cir-peer',['hero_title'=>['value'=>'CIR-QUALIFIED-WINNER','expected'=>App\Support\BrandingFieldCatalogue::version(null)]]);
echo json_encode(['row'=>(array)Illuminate\Support\Facades\DB::table('site_settings')->where('key','hero_title')->first(),'document'=>(array)Illuminate\Support\Facades\DB::table('cms_content_documents')->first(),'receipt'=>(array)Illuminate\Support\Facades\DB::table('cms_mutations')->first()],JSON_THROW_ON_ERROR);
PHP;
        $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', '-r', $script, base_path()]);
        $process->setInput(json_encode(['configuration' => config('database.connections.mysql'), 'receipt' => (string) Str::uuid()], JSON_THROW_ON_ERROR));
        $process->setTimeout(20);
        $process->mustRun();

        return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
    }
}
