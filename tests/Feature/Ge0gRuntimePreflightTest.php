<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use Throwable;

final class Ge0gRuntimePreflightTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        if (($_SERVER['GE0G_RUNTIME'] ?? getenv('GE0G_RUNTIME')) !== '1') {
            $this->markTestSkipped('Requires the isolated GE-0G MySQL runtime.');
        }
        $this->assertSame('ge0g_owner', $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE'));
        $this->assertSame('127.0.0.1', $_SERVER['DB_HOST'] ?? getenv('DB_HOST'));
        $this->assertSame('33067', $_SERVER['DB_PORT'] ?? getenv('DB_PORT'));
        parent::setUp();
    }

    public function runDatabaseMigrations(): void
    {
        $this->refreshTestDatabase();
        $this->beforeApplicationDestroyed(function (): void {
            RefreshDatabaseState::$migrated = false;
        });
    }

    public function test_exact_linux_runtime_and_all_migrations_are_inventoried(): void
    {
        $this->assertSame(8, PHP_MAJOR_VERSION);
        $this->assertSame(4, PHP_MINOR_VERSION);
        $this->assertSame('Linux', PHP_OS_FAMILY);
        $this->assertSame('mysql', DB::connection()->getDriverName());
        $this->assertSame(54, DB::table('migrations')->count());
        $runtime = (array) DB::selectOne('SELECT VERSION() AS version, @@sql_mode AS sql_mode, @@character_set_connection AS charset, @@collation_connection AS collation, @@transaction_isolation AS isolation_level, @@default_storage_engine AS engine, @@foreign_key_checks AS foreign_keys');
        $this->assertStringContainsString('STRICT_TRANS_TABLES', $runtime['sql_mode']);
        $this->assertSame('utf8mb4_unicode_ci', $runtime['collation']);
        $this->assertSame('InnoDB', $runtime['engine']);
        $this->assertSame(1, $runtime['foreign_keys']);
        $tables = DB::select('SELECT TABLE_NAME, ENGINE, TABLE_COLLATION FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE="BASE TABLE"');
        foreach ($tables as $table) {
            $this->assertSame('InnoDB', $table->ENGINE, $table->TABLE_NAME);
        }
        $settings = ['memory_limit', 'max_execution_time', 'upload_max_filesize', 'post_max_size', 'max_file_uploads', 'upload_tmp_dir', 'sys_temp_dir', 'date.timezone', 'opcache.enable', 'opcache.enable_cli'];
        $evidence = ['php' => PHP_VERSION, 'sapi' => PHP_SAPI, 'binary' => PHP_BINARY, 'ini' => php_ini_loaded_file(), 'extensions' => get_loaded_extensions(), 'settings' => array_combine($settings, array_map(ini_get(...), $settings)), 'database' => $runtime, 'tables' => $tables];
        if (! is_dir(storage_path('app/ge0g-evidence'))) {
            mkdir(storage_path('app/ge0g-evidence'), 0755, true);
        }
        file_put_contents(storage_path('app/ge0g-evidence/linux-cli.json'), json_encode($evidence, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        $this->withoutVite();
        $this->get('/')->assertOk();
    }

    public function test_ge13_display_order_rollback_and_reapply_preserve_other_columns(): void
    {
        $migration = require database_path('migrations/2026_05_04_032707_add_display_order_to_courses_table.php');
        $before = Schema::getColumnListing('courses');
        for ($cycle = 0; $cycle < 2; $cycle++) {
            $this->assertTrue(Schema::hasIndex('courses', 'courses_display_order_index'));
            $migration->down();
            $this->assertFalse(Schema::hasColumn('courses', 'display_order'));
            $migration->up();
            $this->assertEqualsCanonicalizing($before, Schema::getColumnListing('courses'));
            $this->assertTrue(Schema::hasIndex('courses', 'courses_display_order_index'));
        }
    }

    public function test_strict_constraints_reject_coercion_truncation_nulls_and_invalid_dates(): void
    {
        DB::unprepared('CREATE TABLE ge0g_strict (id INT NOT NULL, value VARCHAR(255) NOT NULL, moment DATE NOT NULL, flag ENUM("yes","no") NOT NULL) ENGINE=InnoDB');
        $invalidRows = [
            [1, str_repeat('x', 256), '2026-10-09', 'yes'],
            [1, null, '2026-10-09', 'yes'],
            ['word', 'valid', '2026-10-09', 'yes'],
            [1, 'valid', '2026-02-30', 'yes'],
            [1, 'valid', '2026-10-09', 'unknown'],
        ];
        foreach ($invalidRows as $values) {
            $rejected = false;
            try {
                DB::insert('INSERT INTO ge0g_strict VALUES (?,?,?,?)', $values);
            } catch (Throwable $exception) {
                $rejected = true;
                $this->assertInstanceOf(QueryException::class, $exception);
            }
            $this->assertTrue($rejected);
        }
        $this->assertSame(0, DB::table('ge0g_strict')->count());
    }

    public function test_real_linux_moves_preserve_bytes_and_reserved_destinations(): void
    {
        $directory = storage_path('framework/testing/ge0g-moves/').bin2hex(random_bytes(8));
        mkdir($directory.'/nested/assets', 0755, true);
        try {
            for ($move = 0; $move < 100; $move++) {
                $bytes = random_bytes(1024);
                $source = $directory.'/source-'.$move;
                file_put_contents($source, $bytes);
                $name = 'asset-'.$move.'.bin';
                $reservation = fopen($directory.'/nested/assets/'.$name, 'x');
                $this->assertNotFalse($reservation);
                fclose($reservation);
                (new UploadedFile($source, $name, 'application/octet-stream', null, true))->move($directory.'/nested/assets', $name);
                $this->assertSame(hash('sha256', $bytes), hash_file('sha256', $directory.'/nested/assets/'.$name));
                $this->assertFileDoesNotExist($source);
            }
        } finally {
            $this->app['files']->deleteDirectory($directory);
        }
    }
}
