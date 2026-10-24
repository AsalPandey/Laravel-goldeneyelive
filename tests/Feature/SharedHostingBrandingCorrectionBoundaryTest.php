<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\CourseMutation;
use App\Support\BrandingFieldCatalogue;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class SharedHostingBrandingCorrectionBoundaryTest extends TestCase
{
    private string $database;

    private CourseMutation $writer;

    protected function setUp(): void
    {
        parent::setUp();
        ini_set('zend.exception_ignore_args', '1');
        $this->database = tempnam(sys_get_temp_dir(), 'ge-branding-boundary-');
        if (config('database.default') === 'mysql') {
            $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
            $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
        } else {
            config(['database.connections.sqlite.database' => $this->database]);
            DB::purge('sqlite');
        }
        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
        $this->writer = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration(config('database.connections.'.config('database.default'))));
        config(['goldeneye.phase_iv_branding' => true]);
    }

    protected function tearDown(): void
    {
        DB::purge();
        if (isset($this->database)) {
            unlink($this->database);
        }
        parent::tearDown();
    }

    public function test_before_query_or_predicate_cannot_escape_the_final_atomic_exclusion(): void
    {
        SiteSetting::create(['key' => 'scratch_callback', 'value' => 'unowned', 'type' => 'text']);
        $armed = true;
        DB::listen(function ($event) use (&$armed): void {
            if ($armed && str_contains(strtolower($event->sql), 'select exists') && str_contains($event->sql, 'site_settings')) {
                $armed = false;
                $this->createWinner();
            }
        });
        SiteSetting::where('key', 'scratch_callback')->toBase()
            ->beforeQuery(static function ($query): void {
                $query->orWhere('key', 'hero_title');
            })->update(['value' => 'unreceipted']);
        $this->assertFalse($armed);
        $this->assertSame('BOUNDARY-WINNER', SiteSetting::publicValues()['hero_title'] ?? null);
        $this->assertDatabaseHas('site_settings', ['key' => 'hero_title', 'value' => 'BOUNDARY-WINNER', 'content_revision' => 1]);
        $this->assertDatabaseHas('site_settings', ['key' => 'scratch_callback', 'value' => 'unreceipted']);
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    public function test_atomic_exclusion_does_not_change_subsequent_reads_on_reused_builder(): void
    {
        SiteSetting::create(['key' => 'scratch_reuse', 'value' => 'unowned', 'type' => 'text']);
        $query = SiteSetting::where('key', 'scratch_reuse')->orWhere('key', 'hero_title')->toBase();
        $query->update(['value' => 'changed']);
        $this->createWinner();
        $this->assertSame(['hero_title', 'scratch_reuse'], $query->orderBy('key')->pluck('key')->all());
        $this->assertSame('BOUNDARY-WINNER', SiteSetting::publicValues()['hero_title']);
    }

    public function test_before_query_callback_is_consumed_once_when_unowned_builder_is_reused(): void
    {
        SiteSetting::create(['key' => 'scratch_once', 'value' => 'original', 'type' => 'text']);
        $calls = 0;
        $query = SiteSetting::where('key', 'scratch_once')->toBase()->beforeQuery(static function () use (&$calls): void {
            $calls++;
        });
        $query->update(['value' => 'changed']);
        $this->assertSame(1, $calls);
        $this->assertSame('changed', $query->value('value'));
        $this->assertSame(1, $calls);
        $query->update(['value' => 'changed again']);
        $this->assertSame(1, $calls);
    }

    public function test_qualified_key_assignment_cannot_create_a_protected_key_from_unowned_row(): void
    {
        SiteSetting::create(['key' => 'scratch_rename', 'value' => 'unowned', 'type' => 'text']);
        try {
            SiteSetting::where('key', 'scratch_rename')->toBase()->update(['site_settings.key' => 'hero_title']);
            $this->fail('Qualified key assignment must respect the same protected-key guard.');
        } catch (\LogicException) {
            $this->assertDatabaseHas('site_settings', ['key' => 'scratch_rename', 'value' => 'unowned']);
            $this->assertDatabaseMissing('site_settings', ['key' => 'hero_title']);
            $this->assertDatabaseCount('cms_mutations', 0);
        }
    }

    public static function flatInsertWriters(): iterable
    {
        foreach (['insert', 'insertOrIgnore', 'insertGetId', 'insertOrIgnoreReturning', 'upsert'] as $operation) {
            yield $operation => [$operation];
        }
    }

    #[DataProvider('flatInsertWriters')]
    public function test_flat_rows_with_case_insensitive_key_column_name_cannot_skip_creation_guard(string $operation): void
    {
        $query = SiteSetting::query()->toBase();
        $values = ['KEY' => 'hero_title', 'value' => 'bypass', 'type' => 'text'];
        try {
            if ($operation === 'upsert') {
                $query->upsert($values, ['key'], ['value']);
            } else {
                $query->{$operation}($values);
            }
            $this->fail('A valid SQL column spelling must not bypass the finite creation guard.');
        } catch (\LogicException) {
            $this->assertDatabaseCount('site_settings', 0);
            $this->assertDatabaseCount('cms_content_documents', 0);
            $this->assertDatabaseCount('cms_mutations', 0);
        }
    }

    public static function assignments(): iterable
    {
        yield 'list' => [['key', 'value']];
        yield 'scalar' => [['value' => "quote ' bound"]];
        yield 'expression' => [['content_revision' => 'expression']];
    }

    #[DataProvider('assignments')]
    public function test_portable_upsert_id_collision_cannot_change_authoritative_row(array $update): void
    {
        if (($update['content_revision'] ?? null) === 'expression') {
            $update['content_revision'] = DB::raw('content_revision + 1');
        }
        $armed = true;
        DB::listen(function ($event) use (&$armed): void {
            if ($armed && str_contains(strtolower($event->sql), 'select exists') && str_contains($event->sql, 'site_settings')) {
                $armed = false;
                $this->createWinner();
            }
        });
        SiteSetting::query()->toBase()->upsert([['id' => 1, 'key' => 'scratch_collision', 'value' => 'bypass', 'type' => 'text']], ['id'], $update);
        $this->assertFalse($armed);
        $this->assertDatabaseHas('site_settings', ['id' => 1, 'key' => 'hero_title', 'value' => 'BOUNDARY-WINNER', 'content_revision' => 1]);
        $this->assertSame('BOUNDARY-WINNER', SiteSetting::publicValues()['hero_title'] ?? null);
        $this->assertDatabaseCount('cms_mutations', 1);
    }

    public function test_portable_explicit_id_unowned_upsert_preserves_scalar_and_expression_bindings(): void
    {
        SiteSetting::query()->toBase()->upsert([['id' => 41, 'key' => 'scratch_allowed', 'value' => 'first', 'type' => 'text']], ['id']);
        SiteSetting::query()->toBase()->upsert([['id' => 41, 'key' => 'scratch_allowed', 'value' => 'unused', 'type' => 'text']], ['id'], ['value' => "quote ' bound", 'content_revision' => DB::raw('content_revision + 1')]);
        $this->assertDatabaseHas('site_settings', ['id' => 41, 'key' => 'scratch_allowed', 'value' => "quote ' bound", 'content_revision' => 1]);
        $this->assertDatabaseCount('cms_mutations', 0);
    }

    private function createWinner(): void
    {
        $this->writer->saveBranding((string) Str::uuid(), 'boundary', ['hero_title' => ['value' => 'BOUNDARY-WINNER', 'expected' => BrandingFieldCatalogue::version(null)]]);
    }
}
