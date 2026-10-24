<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class SharedHostingBrandingCorrectionNativeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Requires owned MariaDB separate-process Branding bulk-write qualification.');
        }
        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        ini_set('zend.exception_ignore_args', '1');
        config(['goldeneye.phase_iv_branding' => false]);
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        config(['goldeneye.phase_iv_branding' => true]);
    }

    public static function bulkWriters(): iterable
    {
        foreach (['update', 'delete', 'increment', 'decrement', 'incrementEach', 'decrementEach'] as $operation) {
            yield $operation => [$operation];
        }
    }

    #[DataProvider('bulkWriters')]
    public function test_absent_managed_key_created_after_guard_is_atomically_excluded_from_dml(string $operation): void
    {
        SiteSetting::create(['key' => 'scratch_unowned', 'value' => 'original', 'type' => 'text']);
        SiteSetting::where('key', 'scratch_unowned')->increment('content_revision', 5);
        $armed = true;
        $observed = [];
        $winner = [];
        DB::listen(function ($event) use (&$armed, &$observed, &$winner): void {
            $observed[] = ['sql' => $event->sql, 'bindings' => $event->bindings];
            if ($armed && str_contains(strtolower($event->sql), 'select exists') && str_contains($event->sql, 'site_settings')) {
                $armed = false;
                $winner = $this->peerCreate();
            }
        });
        $query = SiteSetting::query()->where('key', 'scratch_unowned')->orWhere('key', 'hero_title')->toBase();
        try {
            match ($operation) {
                'update' => $query->update(['value' => 'unreceipted']),
                'delete' => $query->delete(),
                'increment' => $query->increment('content_revision'),
                'decrement' => $query->decrement('content_revision'),
                'incrementEach' => $query->incrementEach(['content_revision' => 1]),
                'decrementEach' => $query->decrementEach(['content_revision' => 1]),
            };
        } catch (LogicException) {
        }
        $row = (array) DB::table('site_settings')->where('key', 'hero_title')->first();
        $this->evidence($operation, ['statements' => $observed, 'winner' => $winner, 'actual' => $row, 'public' => SiteSetting::publicValues()]);
        $this->assertFalse($armed, 'Qualified creation must finish after actual guard SELECT and before actual DML.');
        $this->assertSame($winner['row'], $row, 'Unreceipted inherited DML must not alter the qualified winning row.');
        $this->assertSame('QUALIFIED-WINNER', SiteSetting::publicValues()['hero_title'] ?? null);
        $this->assertDatabaseCount('cms_content_documents', 1);
        $this->assertDatabaseCount('cms_mutations', 1);
        $this->assertSame($winner['document'], (array) DB::table('cms_content_documents')->first());
        $this->assertSame($winner['receipt'], (array) DB::table('cms_mutations')->first());
        $this->assertDatabaseHas('site_settings', ['key' => 'scratch_peer_unowned', 'value' => 'independent']);
        if ($operation === 'delete') {
            $this->assertDatabaseMissing('site_settings', ['key' => 'scratch_unowned']);
        } elseif ($operation === 'update') {
            $this->assertDatabaseHas('site_settings', ['key' => 'scratch_unowned', 'value' => 'unreceipted']);
        } else {
            $this->assertSame(str_starts_with($operation, 'increment') ? 6 : 4, DB::table('site_settings')->where('key', 'scratch_unowned')->value('content_revision'));
        }
    }

    public static function upsertUpdates(): iterable
    {
        yield 'list' => [['key', 'value', 'content_revision']];
        yield 'scalar' => [['value' => 'bound replacement']];
        yield 'expression' => [['content_revision' => 'expression']];
    }

    #[DataProvider('upsertUpdates')]
    public function test_upsert_id_collision_after_guard_cannot_update_new_managed_row(array $update): void
    {
        if (($update['content_revision'] ?? null) === 'expression') {
            $update['content_revision'] = DB::raw('content_revision + 1');
        }
        $armed = true;
        $winner = [];
        DB::listen(function ($event) use (&$armed, &$winner): void {
            if ($armed && str_contains(strtolower($event->sql), 'select exists') && str_contains($event->sql, 'site_settings')) {
                $armed = false;
                $winner = $this->peerCreate();
            }
        });
        try {
            SiteSetting::query()->toBase()->upsert([['id' => 1, 'key' => 'scratch_upsert', 'value' => 'unreceipted', 'type' => 'text', 'content_revision' => 99]], ['id'], $update);
        } catch (LogicException) {
        }
        $actual = (array) DB::table('site_settings')->where('id', 1)->first();
        $this->evidence('upsert-'.$this->dataName(), ['winner' => $winner, 'actual' => $actual]);
        $this->assertFalse($armed);
        $this->assertSame($winner['row'], $actual);
        $this->assertSame('QUALIFIED-WINNER', SiteSetting::publicValues()['hero_title'] ?? null);
        $this->assertSame($winner['document'], (array) DB::table('cms_content_documents')->first());
        $this->assertSame($winner['receipt'], (array) DB::table('cms_mutations')->first());
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    public function test_existing_protected_broad_delete_insert_and_base_helpers_reject_without_authority_changes(): void
    {
        $this->peerCreate();
        SiteSetting::create(['key' => 'scratch_unowned', 'value' => 'allowed', 'type' => 'text']);
        $before = $this->state();
        $writers = [
            fn () => SiteSetting::where('key', 'hero_title')->update(['value' => 'bypass']),
            fn () => SiteSetting::where('key', 'scratch_unowned')->orWhere('key', 'hero_title')->update(['value' => 'bypass']),
            fn () => SiteSetting::query()->toBase()->delete(),
            fn () => SiteSetting::where('key', 'hero_title')->getQuery()->incrementEach(['content_revision' => 1]),
            fn () => SiteSetting::query()->toBase()->insert(['key' => 'hero_title', 'value' => 'bypass']),
            fn () => SiteSetting::query()->toBase()->insertOrIgnore(['key' => 'hero_title', 'value' => 'bypass']),
            fn () => SiteSetting::query()->toBase()->insertGetId(['key' => 'hero_title', 'value' => 'bypass']),
            fn () => SiteSetting::query()->toBase()->insertOrIgnoreReturning(['key' => 'hero_title', 'value' => 'bypass']),
            fn () => SiteSetting::upsert([['key' => 'hero_title', 'value' => 'bypass']], ['key'], ['value']),
            fn () => SiteSetting::query()->toBase()->insertUsing(['key'], DB::table('site_settings')->select('key')),
            fn () => SiteSetting::query()->toBase()->insertOrIgnoreUsing(['key'], DB::table('site_settings')->select('key')),
            fn () => SiteSetting::query()->toBase()->updateFrom(['value' => 'bypass']),
            fn () => SiteSetting::query()->toBase()->truncate(),
            fn () => SiteSetting::where('key', 'scratch_unowned')->update(['key' => DB::raw("'hero_title'")]),
        ];
        foreach ($writers as $writer) {
            try {
                $writer();
                $this->fail('Protected inherited entry point must reject.');
            } catch (LogicException) {
                $this->assertSame($before, $this->state());
            }
        }
        $this->assertSame('QUALIFIED-WINNER', SiteSetting::publicValues()['hero_title']);
    }

    public function test_explicit_id_and_key_only_unowned_upserts_numeric_and_base_operations_remain_supported(): void
    {
        SiteSetting::query()->toBase()->insert(['id' => 41, 'key' => 'scratch_first', 'value' => 'first', 'type' => 'text']);
        SiteSetting::query()->toBase()->upsert([['id' => 41, 'key' => 'scratch_first', 'value' => 'second', 'type' => 'text']], ['id'], ['value']);
        $this->assertDatabaseHas('site_settings', ['id' => 41, 'key' => 'scratch_first', 'value' => 'second']);
        SiteSetting::query()->toBase()->upsert([['key' => 'scratch_first', 'value' => 'third', 'type' => 'text']], ['key'], ['value']);
        SiteSetting::query()->toBase()->upsert([['id' => 42, 'key' => 'scratch_second', 'value' => 'new', 'type' => 'text']], ['id'], ['value']);
        SiteSetting::query()->toBase()->upsert([['id' => 41, 'key' => 'scratch_first', 'value' => 'ignored', 'type' => 'text']], ['id'], ['value' => "quoted ' value"]);
        SiteSetting::query()->toBase()->upsert([['id' => 41, 'key' => 'scratch_first', 'value' => 'ignored', 'type' => 'text']], ['id'], ['content_revision' => DB::raw('content_revision + 2')]);
        SiteSetting::where('key', 'scratch_first')->orWhere('key', 'scratch_second')->toBase()->incrementEach(['content_revision' => 1]);
        $this->assertDatabaseHas('site_settings', ['id' => 41, 'value' => "quoted ' value", 'content_revision' => 3]);
        $this->assertDatabaseHas('site_settings', ['id' => 42, 'value' => 'new', 'content_revision' => 1]);
        $this->assertDatabaseCount('cms_content_documents', 0);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    /** @return array<string, mixed> */
    private function peerCreate(): array
    {
        $script = <<<'PHP'
require $argv[1].'/vendor/autoload.php';
$input=json_decode(stream_get_contents(STDIN),true,flags:JSON_THROW_ON_ERROR);
$app=require $argv[1].'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['database.default'=>'mysql','database.connections.mysql'=>$input['configuration'],'goldeneye.phase_iv_branding'=>true]);
Illuminate\Support\Facades\DB::purge('mysql');
$profile=App\Support\SharedHostingConnectionProfile::fromConfiguration($input['configuration']);
(new App\Services\CourseMutation($profile))->saveBranding($input['receipt'],'correction-peer',['hero_title'=>['value'=>'QUALIFIED-WINNER','expected'=>App\Support\BrandingFieldCatalogue::version(null)]]);
App\Models\SiteSetting::create(['key'=>'scratch_peer_unowned','value'=>'independent','type'=>'text']);
echo json_encode(['row'=>(array)Illuminate\Support\Facades\DB::table('site_settings')->where('key','hero_title')->first(),'document'=>(array)Illuminate\Support\Facades\DB::table('cms_content_documents')->first(),'receipt'=>(array)Illuminate\Support\Facades\DB::table('cms_mutations')->first()],JSON_THROW_ON_ERROR);
PHP;
        $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', '-r', $script, base_path()]);
        $process->setInput(json_encode(['configuration' => config('database.connections.mysql'), 'receipt' => (string) Str::uuid()], JSON_THROW_ON_ERROR));
        $process->setTimeout(20);
        $process->mustRun();

        return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
    }

    /** @return array<string, mixed> */
    private function state(): array
    {
        return json_decode(json_encode(['rows' => DB::table('site_settings')->orderBy('id')->get()->toArray(), 'documents' => DB::table('cms_content_documents')->get()->toArray(), 'receipts' => DB::table('cms_mutations')->get()->toArray()], JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR);
    }

    private function evidence(string $name, array $observation): void
    {
        $directory = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
        if ($directory) {
            if (! is_dir($directory)) {
                mkdir($directory, 0700, true);
            }
            file_put_contents($directory.'/branding-correction-'.$name.'.json', json_encode($observation, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        }
    }
}
