# GOLDEN EYE ACADEMY — PHASE IV
# Slice G — G-CIR2 independent acceptance review

Completed **2026-10-25 (Asia/Katmandu)**. **PASS — local implementation only.**

Candidate **8c54ad5ec43c01c2014a1ea7514018c69e06c569**; sole parent **8bae9302fd89b815f06db71efc7f4f71a2d6c36f**; frozen F **d8a2aec4e5382880b6b5345562cdc2303f770004**.

Evidence: [phase-iv-g-cir2-independent-review-20261025](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025>). Application source and committed tests were not modified. This report and ignored reviewer-only evidence are the review deliverables.

## 1. Exact ancestry and reviewer independence

Fresh Git inspection verifies the exact candidate, its required sole parent, frozen F ancestry and clean tracked/staged state. Accepted A/B/C/D-D02/E/F checkpoints remain ancestors. The reviewer did not implement the correction and began this review from the supplied candidate and preserved reports. Existing implementation results were treated as claims; fresh source interpretation, new probe authorship, execution, failure adjudication and the final verdict belong to this review. This is independent agent-context engineering review, not an external human audit.

The repository Laravel best-practices skill required a delegated rule reader. That read-only agent inspected the relevant nine rule files and native/public integration, made no edits or runtime changes, and found no confirmed source defect. The primary reviewer owns the behavioral evidence and verdict. [read-inventory.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/read-inventory.json>) records actual report/contract/source reading scopes and hashes; historical reports are not all claimed as complete reads. The current correction report and immediately previous independent FAIL were read completely. [ancestry.txt](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/ancestry.txt>), [git-before.txt](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/git-before.txt>), [verified-ancestors.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/verified-ancestors.json>) and [delegated-source-review.txt](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/delegated-source-review.txt>) retain the identity and role evidence.

## 2. Complete two-path correction diff

The sole-parent diff contains exactly two paths, **250 additions/five deletions**: the existing incoming-key guard and one additive 242-line native PHPUnit class. There is no migration, dependency, configuration, UI, product-content or frozen-writer change. Both complete files were inspected. The full diff follows and is also retained verbatim in [complete-correction.diff](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/complete-correction.diff>).

```diff
diff --git a/app/Support/BrandingSettingBuilder.php b/app/Support/BrandingSettingBuilder.php
index ab34337..eb8efb7 100644
--- a/app/Support/BrandingSettingBuilder.php
+++ b/app/Support/BrandingSettingBuilder.php
@@ -33,7 +33,7 @@ private function assertUnmanagedKey(array $values): void
         }
     }
 
-    /** Compare incoming identities using the actual unique column, including absent protected rows. */
+    /** Compare incoming and storage-converted identities using the actual unique column. */
     private function isManagedKey(string $key): bool
     {
         $keys = BrandingFieldCatalogue::keys();
@@ -44,17 +44,20 @@ private function isManagedKey(string $key): bool
             return false;
         }
         $column = $this->connection->selectOne(
-            'SELECT CHARACTER_SET_NAME AS charset, COLLATION_NAME AS collation FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?',
+            'SELECT CHARACTER_MAXIMUM_LENGTH AS max_length, CHARACTER_SET_NAME AS charset, COLLATION_NAME AS collation FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?',
             ['site_settings', 'key'],
             false,
         );
-        if ($column === null || ! is_string($column->charset) || ! is_string($column->collation)
+        $length = filter_var($column?->max_length, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
+        if ($column === null || $length === false || ! is_string($column->charset) || ! is_string($column->collation)
             || preg_match('/\A[a-zA-Z0-9_]+\z/', $column->charset) !== 1 || preg_match('/\A[a-zA-Z0-9_]+\z/', $column->collation) !== 1) {
             throw new LogicException('The SiteSetting key comparison could not be qualified.');
         }
+        $converted = 'CONVERT(? USING '.$column->charset.')';
+        $membership = ' COLLATE '.$column->collation.' IN ('.implode(', ', array_fill(0, count($keys), '?')).')';
         $comparison = $this->connection->selectOne(
-            'SELECT CONVERT(? USING '.$column->charset.') COLLATE '.$column->collation.' IN ('.implode(', ', array_fill(0, count($keys), '?')).') AS protected_key',
-            [$key, ...$keys],
+            'SELECT '.$converted.$membership.' OR LEFT('.$converted.', ?)'.$membership.' AS protected_key',
+            [$key, ...$keys, $key, $length, ...$keys],
             false,
         );
 
diff --git a/tests/Feature/SharedHostingBrandingStorageAdmissionNativeTest.php b/tests/Feature/SharedHostingBrandingStorageAdmissionNativeTest.php
new file mode 100644
index 0000000..6824681
--- /dev/null
+++ b/tests/Feature/SharedHostingBrandingStorageAdmissionNativeTest.php
@@ -0,0 +1,242 @@
+<?php
+
+namespace Tests\Feature;
+
+use App\Models\SiteSetting;
+use App\Services\CourseMutation;
+use App\Support\BrandingFieldCatalogue;
+use App\Support\SharedHostingConnectionProfile;
+use Illuminate\Database\QueryException;
+use Illuminate\Support\Facades\DB;
+use Illuminate\Support\Str;
+use LogicException;
+use PHPUnit\Framework\Attributes\DataProvider;
+use Symfony\Component\Process\Process;
+use Tests\TestCase;
+
+final class SharedHostingBrandingStorageAdmissionNativeTest extends TestCase
+{
+    private CourseMutation $writer;
+
+    /** @var array<int, array<string, mixed>> */
+    private array $observations = [];
+
+    protected function setUp(): void
+    {
+        parent::setUp();
+        if (config('database.default') !== 'mysql') {
+            $this->markTestSkipped('Requires owned MariaDB Branding storage-admission qualification.');
+        }
+        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
+        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
+        config(['goldeneye.phase_iv_branding' => false]);
+        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertSuccessful();
+        $this->writer = new CourseMutation(SharedHostingConnectionProfile::fromConfiguration(config('database.connections.mysql')));
+        DB::listen(function ($event): void {
+            $this->observations[] = ['sql' => $event->sql, 'bindings' => $event->bindings];
+        });
+        $this->observations[] = ['metadata' => (array) DB::selectOne('SELECT COLUMN_TYPE, CHARACTER_MAXIMUM_LENGTH, CHARACTER_SET_NAME, COLLATION_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?', ['site_settings', 'key']), 'sql_mode' => (array) DB::selectOne('SELECT @@sql_mode AS mode')];
+        config(['goldeneye.phase_iv_branding' => true]);
+    }
+
+    protected function tearDown(): void
+    {
+        $directory = getenv('GE_NOTICE_CORRECTION_EVIDENCE');
+        if ($directory && isset($this->writer)) {
+            if (! is_dir($directory)) {
+                mkdir($directory, 0700, true);
+            }
+            file_put_contents($directory.'/storage-'.substr(hash('sha256', $this->nameWithDataSet()), 0, 20).'.json', json_encode(['case' => $this->nameWithDataSet(), 'observations' => $this->observations, 'state' => $this->state(), 'public' => SiteSetting::publicValues()], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
+        }
+        DB::purge();
+        parent::tearDown();
+    }
+
+    public static function storageAssignments(): iterable
+    {
+        $prefixes = ['ascii' => 'hero_title', 'combining' => "he\u{0301}ro_title", 'width' => 'ｈｅｒｏ＿ｔｉｔｌｅ'];
+        foreach ($prefixes as $name => $prefix) {
+            $key = $prefix.str_repeat(' ', 255 - mb_strlen($prefix)).'X';
+            foreach (['insert', 'insert-ignore', 'insert-id', 'update', 'upsert-row', 'upsert-assignment', 'model-save', 'save-quietly', 'save-or-fail', 'update-quietly', 'update-or-fail', 'update-or-create', 'increment-extra'] as $operation) {
+                yield $name.'-'.$operation => [$key, $operation];
+            }
+        }
+    }
+
+    #[DataProvider('storageAssignments')]
+    public function test_storage_converted_protected_inputs_leave_complete_state_unchanged(string $key, string $operation): void
+    {
+        $this->assertSame(256, mb_strlen($key));
+        $actual = DB::selectOne('SELECT CONVERT(? USING utf8mb4) COLLATE utf8mb4_unicode_ci = ? AS full_equal, LEFT(CONVERT(? USING utf8mb4), 255) COLLATE utf8mb4_unicode_ci = ? AS stored_equal', [$key, 'hero_title', $key, 'hero_title']);
+        $this->assertSame(0, (int) $actual->full_equal);
+        $this->assertSame(1, (int) $actual->stored_equal);
+        $this->seedPreservedState();
+        $before = $this->state();
+        $public = SiteSetting::publicValues();
+        $row = ['key' => $key, 'value' => 'UNRECEIPTED-TRUNCATED-PROTECTED', 'type' => 'text'];
+        $setting = SiteSetting::where('key', 'scratch_storage')->firstOrFail();
+        try {
+            match ($operation) {
+                'insert' => SiteSetting::query()->toBase()->insert($row),
+                'insert-ignore' => SiteSetting::query()->toBase()->insertOrIgnore($row),
+                'insert-id' => SiteSetting::query()->toBase()->insertGetId($row),
+                'update' => SiteSetting::where('key', 'scratch_storage')->toBase()->update(['site_settings.KEY' => $key]),
+                'upsert-row' => SiteSetting::query()->toBase()->upsert([$row], ['key'], ['value']),
+                'upsert-assignment' => SiteSetting::query()->toBase()->upsert([['key' => 'scratch_storage', 'value' => 'incoming', 'type' => 'text']], ['key'], ['site_settings.KEY' => $key, 'value' => 'incoming']),
+                'model-save' => (new SiteSetting($row))->save(),
+                'save-quietly' => (new SiteSetting($row))->saveQuietly(),
+                'save-or-fail' => (new SiteSetting($row))->saveOrFail(),
+                'update-quietly' => $setting->updateQuietly($row),
+                'update-or-fail' => $setting->updateOrFail($row),
+                'update-or-create' => SiteSetting::updateOrCreate(['key' => 'scratch_storage'], $row),
+                'increment-extra' => SiteSetting::where('key', 'scratch_storage')->increment('value', 1, ['key' => $key]),
+            };
+            $this->observations[] = ['returned_without_rejection' => $operation, 'warnings' => DB::select('SHOW WARNINGS')];
+        } catch (LogicException $error) {
+            $this->observations[] = ['rejection' => get_class($error), 'message' => $error->getMessage()];
+        } catch (QueryException $error) {
+            $this->observations[] = ['strict_rejection' => $error->errorInfo, 'sql' => $error->getSql(), 'bindings' => $error->getBindings()];
+            $this->assertSame(1406, (int) $error->errorInfo[1]);
+        }
+        $this->assertSame($before, $this->state());
+        $this->assertSame($public, SiteSetting::publicValues());
+        $this->assertDatabaseMissing('site_settings', ['key' => 'hero_title']);
+        $this->assertSame(0, DB::transactionLevel());
+    }
+
+    public function test_ignore_batch_rejects_before_any_unowned_member_is_inserted(): void
+    {
+        $this->seedPreservedState();
+        $before = $this->state();
+        $public = SiteSetting::publicValues();
+        try {
+            SiteSetting::query()->toBase()->insertOrIgnore([
+                ['key' => 'scratch_new_batch', 'value' => 'must not commit', 'type' => 'text'],
+                ['key' => 'hero_title'.str_repeat(' ', 245).'X', 'value' => 'must reject', 'type' => 'text'],
+            ]);
+        } catch (LogicException) {
+        }
+        $this->assertSame($before, $this->state());
+        $this->assertSame($public, SiteSetting::publicValues());
+        $this->assertDatabaseMissing('site_settings', ['key' => 'scratch_new_batch']);
+    }
+
+    public static function unicodeBoundaries(): iterable
+    {
+        yield 'ascii' => [str_repeat('u', 255)];
+        yield 'three-byte' => [str_repeat('界', 255)];
+        yield 'four-byte' => [str_repeat('😀', 255)];
+        yield 'combining-characters' => [str_repeat("a\u{0301}", 127).'Z'];
+    }
+
+    #[DataProvider('unicodeBoundaries')]
+    public function test_genuine_unowned_character_boundary_retains_strict_ignore_and_upsert_semantics(string $key): void
+    {
+        $this->assertSame(255, mb_strlen($key));
+        $builder = SiteSetting::query()->toBase();
+        $this->assertTrue($builder->insert(['key' => $key, 'value' => 'boundary', 'type' => 'text']));
+        $stored = DB::selectOne('SELECT CHAR_LENGTH(`key`) AS characters, LENGTH(`key`) AS bytes FROM site_settings WHERE `key`=?', [$key]);
+        $this->assertSame(255, (int) $stored->characters);
+        $this->assertSame(strlen($key), (int) $stored->bytes);
+        $before = $this->state();
+        try {
+            $builder->insert(['key' => $key.'X', 'value' => 'strict overflow', 'type' => 'text']);
+            $this->fail('Strict INSERT must retain native 1406 behavior for genuine unowned overflow.');
+        } catch (QueryException $error) {
+            $this->assertSame(1406, (int) $error->errorInfo[1]);
+        }
+        $this->assertSame($before, $this->state());
+        $this->assertSame(0, $builder->insertOrIgnore(['key' => $key.'X', 'value' => 'ignored duplicate', 'type' => 'text']));
+        $this->assertSame($before, $this->state());
+        $builder->upsert([['key' => $key, 'value' => 'incoming', 'type' => 'text']], ['key'], ['site_settings.value' => DB::raw("concat(site_settings.value, '-expression')")]);
+        $this->assertSame('boundary-expression', SiteSetting::publicValues()[$key]);
+        $this->assertDatabaseCount('cms_content_documents', 0);
+        $this->assertDatabaseCount('cms_mutations', 0);
+    }
+
+    public function test_new_long_unowned_ignored_input_keeps_native_truncation_and_warning(): void
+    {
+        $input = 'scratch_'.str_repeat('界', 300);
+        $prefix = mb_substr($input, 0, 255);
+        $this->assertSame(1, SiteSetting::query()->toBase()->insertOrIgnore(['key' => $input, 'value' => 'still unowned', 'type' => 'text']));
+        $warnings = DB::select('SHOW WARNINGS');
+        $this->observations[] = ['input' => $input, 'stored_prefix' => $prefix, 'warnings' => $warnings];
+        $this->assertSame(1265, (int) $warnings[0]->Code);
+        $this->assertSame('still unowned', SiteSetting::publicValues()[$prefix]);
+        $this->assertSame($prefix, DB::table('site_settings')->value('key'));
+        $this->assertDatabaseCount('cms_content_documents', 0);
+        $this->assertDatabaseCount('cms_mutations', 0);
+    }
+
+    public function test_same_builder_uses_actual_changed_character_limit_without_cached_metadata(): void
+    {
+        $builder = SiteSetting::query()->toBase();
+        DB::statement('ALTER TABLE site_settings MODIFY `key` VARCHAR(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
+        $input = 'hero_title'.str_repeat(' ', 118).'X';
+        $before = $this->state();
+        try {
+            $builder->insertOrIgnore(['key' => $input, 'value' => 'must reject', 'type' => 'text']);
+        } catch (LogicException) {
+        }
+        $this->assertSame($before, $this->state());
+        DB::statement('ALTER TABLE site_settings MODIFY `key` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
+        $this->assertSame(1, $builder->insertOrIgnore(['key' => $input, 'value' => 'now genuinely unowned', 'type' => 'text']));
+        $this->assertSame($input, DB::table('site_settings')->value('key'));
+        $this->assertDatabaseMissing('site_settings', ['key' => 'hero_title']);
+        $this->assertDatabaseCount('cms_mutations', 0);
+    }
+
+    public function test_concurrent_qualified_creation_remains_intact_when_converted_input_is_rejected(): void
+    {
+        $created = null;
+        $fired = false;
+        DB::listen(function ($event) use (&$created, &$fired): void {
+            if (! $fired && str_contains($event->sql, ' AS protected_key')) {
+                $fired = true;
+                $created = $this->qualifiedPeer();
+            }
+        });
+        try {
+            SiteSetting::query()->toBase()->insertOrIgnore(['key' => 'hero_title'.str_repeat(' ', 245).'X', 'value' => 'must not overwrite peer', 'type' => 'text']);
+        } catch (LogicException) {
+        }
+        $this->assertTrue($fired);
+        $this->assertSame($created, $this->state());
+        $this->assertSame('STORAGE-QUALIFIED-WINNER', SiteSetting::publicValues()['hero_title']);
+        $this->assertDatabaseCount('cms_mutations', 1);
+        $this->assertDatabaseCount('cms_content_documents', 1);
+    }
+
+    private function seedPreservedState(): void
+    {
+        SiteSetting::create(['key' => 'scratch_storage', 'value' => '10', 'type' => 'text']);
+        $this->writer->saveBranding((string) Str::uuid(), 'storage-admission', ['about_content_title' => ['value' => 'preserved native head', 'expected' => BrandingFieldCatalogue::version(null)]]);
+    }
+
+    /** @return array<string, mixed> */
+    private function state(): array
+    {
+        return json_decode(json_encode(['rows' => DB::table('site_settings')->orderBy('id')->get()->all(), 'documents' => DB::table('cms_content_documents')->orderBy('id')->get()->all(), 'receipts' => DB::table('cms_mutations')->orderBy('id')->get()->all(), 'admissions' => DB::table('cms_document_admissions')->orderBy('document_id')->get()->all()], JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR);
+    }
+
+    /** @return array<string, mixed> */
+    private function qualifiedPeer(): array
+    {
+        $script = <<<'PHP'
+require $argv[1].'/vendor/autoload.php';
+$input=json_decode(stream_get_contents(STDIN),true,flags:JSON_THROW_ON_ERROR);
+$app=require $argv[1].'/bootstrap/app.php';
+$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
+config(['database.default'=>'mysql','database.connections.mysql'=>$input['configuration'],'goldeneye.phase_iv_branding'=>true]);
+Illuminate\Support\Facades\DB::purge('mysql');
+(new App\Services\CourseMutation(App\Support\SharedHostingConnectionProfile::fromConfiguration($input['configuration'])))->saveBranding($input['receipt'],'storage-peer',['hero_title'=>['value'=>'STORAGE-QUALIFIED-WINNER','expected'=>App\Support\BrandingFieldCatalogue::version(null)]]);
+echo json_encode(['rows'=>Illuminate\Support\Facades\DB::table('site_settings')->orderBy('id')->get()->all(),'documents'=>Illuminate\Support\Facades\DB::table('cms_content_documents')->orderBy('id')->get()->all(),'receipts'=>Illuminate\Support\Facades\DB::table('cms_mutations')->orderBy('id')->get()->all(),'admissions'=>Illuminate\Support\Facades\DB::table('cms_document_admissions')->orderBy('document_id')->get()->all()],JSON_THROW_ON_ERROR);
+PHP;
+        $process = new Process([PHP_BINARY, '-d', 'zend.exception_ignore_args=1', '-r', $script, base_path()]);
+        $process->setInput(json_encode(['configuration' => config('database.connections.mysql'), 'receipt' => (string) Str::uuid()], JSON_THROW_ON_ERROR));
+        $process->setTimeout(20);
+        $process->mustRun();
+
+        return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
+    }
+}
```

## 3. Exact original G-CIR2-01 reproduction

The byte-identical preserved `FreshCirIndependentTest.v2.php` (SHA-256 `dd2fe98eca9fd85a09ad4a238ba4d46112670cc162f28d52fbc5f7d60d82ec4b`) ran against separate exact-parent and candidate fixtures. Both dedicated labels executed the actual method `test_ignore_storage_truncation_cannot_create_a_previously_absent_protected_identity`; neither is a zero-test invocation.

```php
SiteSetting::query()->toBase()->insertOrIgnore([
    'key' => 'hero_title'.str_repeat(' ', 245).'X',
    'value' => 'UNRECEIPTED-TRUNCATED-PROTECTED',
    'type' => 'text',
]);
```

Actual MariaDB metadata is VARCHAR(255), utf8mb4/utf8mb4_unicode_ci. The original input is 256 characters. SQL confirms full-input equality **0**, stored-prefix equality **1**. On the required parent, actual `insert ignore into site_settings (key,value,type) values (?,?,?)` with the original bindings affects **one** row and emits **1265, Data truncated for column 'key' at row 1**. The stored key is `hero_title` plus 245 spaces, 255 characters/bytes. Canonical lookup finds it; incarnation/document/image heads are null, revision is zero, documents/receipts/admissions are empty, and public settings contain the padded alias rather than canonical hero_title. The parent test fails: **one case/seven assertions/one failure**, no error or skip.

Candidate retains the same 0/1 SQL identity facts, then throws `LogicException: Branding keys require the finite Branding mutation.` before INSERT. There is no affected count or truncation warning, canonical lookup is null, and rows/documents/receipts/admissions/public settings remain empty. It passes **one case/nine assertions**. The extra two assertions are reached original assertions, not edits. Exact SQL, bindings, warnings, stored hex and immediate authority/public observations are in [observations/gcir2ir-original-case-parent/fresh-dfb368baa911cbf88fde.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/observations/gcir2ir-original-case-parent/fresh-dfb368baa911cbf88fde.json>) and [observations/gcir2ir-original-case-candidate/fresh-dfb368baa911cbf88fde.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/observations/gcir2ir-original-case-candidate/fresh-dfb368baa911cbf88fde.json>). Dedicated post-case dumps preserve the actual failing and passing states; [database-export-integrity.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/database-export-integrity.json>) checks their marker and hashes.

## 4. Actual storage conversion and collation analysis

`BrandingSettingBuilder::isManagedKey` reads `CHARACTER_MAXIMUM_LENGTH`, `CHARACTER_SET_NAME` and `COLLATION_NAME` from the actual column using the writer connection (`selectOne(..., false)`). It reads metadata afresh for each noncanonical incoming string. Positive integer length validation and strict alphanumeric/underscore identifier validation fail closed on missing/invalid metadata. Incoming values, table/column lookup values, the character limit and both finite catalogue lists are bound. Only validated server-derived charset/collation names enter SQL identifiers.

The comparison retains full-key membership and adds `LEFT(CONVERT(? USING actual_charset), actual_character_limit) COLLATE actual_collation` membership. The length is a database character limit, not PHP byte count or a hard-coded 255. Both comparisons use actual SQL identity, including absent protected rows. The comparison has **643 bound parameters** for the existing 320-key catalogue. Exact canonical keys short-circuit safely. The existing SQLite branch retains its non-truncating binary-key behavior.

The independently executed length/charset/collation matrix agrees with MariaDB storage for the supported VARCHAR definitions. [MariaDB VARCHAR documentation](https://mariadb.com/docs/server/reference/data-types/string-data-types/varchar), [CONVERT documentation](https://mariadb.com/docs/server/reference/sql-functions/string-functions/convert) and [INSERT IGNORE documentation](https://mariadb.com/docs/server/reference/sql-statements/data-manipulation/inserting-loading-data/insert-ignore) support the character-limit, transcoding and ignored-error semantics; the actual local executions supply the acceptance proof. Boost tools were not exposed, so the installed version-specific SearchDocs handler was invoked. It returned a cURL getaddrinfo failure, retained in [search-docs-response.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/search-docs-response.json>); wrapper exit zero is not claimed as a successful docs lookup. Installed Laravel 13 builder/grammar source supplied the integration evidence.

## 5. Corrected inherited-write admission

INSERT, INSERT IGNORE and insertGetId validate every incoming row before delegation. Model save, saveQuietly/saveOrFail, updateQuietly/updateOrFail and updateOrCreate converge on the same guarded builder. UPDATE key assignments and numeric-helper extra assignments converge on the same incoming-key check. UPSERT checks both incoming rows and associative duplicate-key assignments, including qualified/case-varied column spelling.

The maintained storage lane freshly passes **47 cases/477 assertions**: 39 storage-coercible assignments across thirteen supported operations plus eight boundary/batch/concurrency cases. Per-case SQL observations confirm all 39 assignment cases reject through the incoming `LogicException` guard before DML; [storage-guard-adjudication.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/storage-guard-adjudication.json>) retains their identities and the independent peer's distinct session IDs. Existing CIR/correction lanes and original23 retain explicit-ID collisions, mixed protected/unowned targets, list/scalar/expression UPSERTs, callback consumption and builder reuse. Unsupported finite insertUsing/insertOrIgnoreUsing/updateFrom/truncate surfaces remain explicitly rejected. The installed MySQL grammar does not support returning-IGNORE; this review does not invent a qualification for it.

Final UPDATE/DELETE DML still groups all original predicates before its protected-key exclusion. Every UPSERT conflict assignment still conditionally preserves an existing protected row, including races after advisory selection. No supported executed model-derived operation creates a protected-equivalent identity without the accepted native owner. No new writer or owner was added.

## 6. Legitimate unowned settings preservation

Fresh maintained, preserved and new controls retain exact-255 ASCII, combining-codepoint and three/four-byte boundaries. The new mixed emoji/combining key contains 255 characters and more than 255 bytes, stores exactly, and remains writable through qualified expression UPSERT. Ordinary overlength unowned INSERT retains native **1406**; an ignored overlength duplicate returns **zero** and preserves its row; a new genuinely unowned ignored input stores its 255-character prefix with affected count **one/warning 1265**.

Unowned operations create no Branding documents/receipts. Qualified/unqualified/case-varied/list/scalar/expression/repeated/no-op and explicit-ID compatibility remains covered. SQL, rather than visual appearance, determines equivalence: binary `HERO_TITLE` is allowed when distinct, whereas unicode_ci rejects it. Original23 also retains long-s, joiner and soft-hyphen identity controls. There is no blanket oversized-input ban, catalogue expansion or automatic legacy normalization.

## 7. Changed actual length, charset, collation and reused builder

New independent cases change disposable actual VARCHAR limits to **96, 191 and 384**, with utf8mb4_unicode_ci, utf8mb4_bin, latin1_swedish_ci and ascii_general_ci. Each verifies actual SQL membership and a valid unowned key at that actual limit. These include limits both below and above 255 and charset/configuration disagreement. The maintained test separately covers actual 128→255.

One new case reuses the same builder through 96/unicode_ci→192/binary→192/unicode_ci. It first rejects a newly protected truncated identity, then accepts the same full input when it fits and an actual binary uppercase unowned key, then rejects the uppercase identity after collation changes back. Original23 independently changes actual collation with deliberate configuration disagreement. A supplementary one-case/fourteen-assertion challenge verifies non-ASCII accented input under latin1 and ASCII: protected membership follows actual converted SQL identity, a 96-character accented unowned key stores in 96 latin1 bytes, and ignored ASCII replacement stores exactly the database CONVERT result with its native warning. No stale metadata cache or configured-collation substitution was observed. All ALTER statements affect disposable fixtures only. See [gcir2ir-charset-extra.xml](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-charset-extra.xml>) and [observations/gcir2ir-charset-extra/non-ascii-conversion.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/observations/gcir2ir-charset-extra/non-ascii-conversion.json>).

## 8. Real MariaDB concurrency

The new peer challenge starts a separate PHP process after the actual incoming comparison SELECT. It records distinct parent and peer `CONNECTION_ID()` values. The peer commits canonical hero_title through `saveBranding`; the inherited converted write rejects without INSERT IGNORE DML. The peer's canonical public value, receipt, admitted document and admission survive. The maintained storage creator case and earlier native UPDATE/DELETE/numeric/UPSERT races also pass.

The original G-IR-01 race and full-state explicit-ID collision challenges remain active. These are actual database sessions/processes under READ COMMITTED, not mocks. Engine/fault lanes retain their existing actual MariaDB/fault-proxy schedules, including timeout/deadlock/uncertain-acknowledgment and caller preservation. [gcir2ir-fresh-first.xml](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-fresh-first.xml>) and its SQL/state observations retain the new session evidence.

## 9. Native key/document/receipt integrity

`CourseMutation` and `SiteSetting` are unchanged by this correction. The existing finite branding/v1 command uses canonical keys; locked lookup/claim reread rejects stored noncanonical identities before document creation. Original23 exercises five legacy alias batches with earlier existing/new members and verifies complete atomic rollback. The new native integrity case verifies canonical revision one, one receipt/document/admission, exact receipt replay, conflicting receipt rejection and stale-version rejection, followed by unchanged authority after a rejected converted write.

The accepted caller/savepoint, failed-child/succeeding-sibling, receipt/outbox and first-exception/fault contracts pass in maintained native/fault lanes. Public projection still rejects invalid managed heads and matching-payload noncanonical forged aliases in all five original23 cases. No display-only mapping conceals an incoherent canonical Branding value.

## 10. Original G-IR and G-CIR regression outcomes

The exact unchanged original sources freshly pass:

| Preserved source | Cases | Assertions | Raw evidence |
|---|---:|---:|---|
| Original G reviewer, SHA-256 c1abb2f4aa56db1d06611552855848230ee5929b689c0c9519eec055981d2a63 | 13 | 570 | [gcir2ir-original13-qualified.xml](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-original13-qualified.xml>) |
| Original correction reviewer v5, SHA-256 92591c90dbd2db973be4f90cb7792421e9e60d9cb5f258c4497f8158ccdcd42e | 12 | 144 | [gcir2ir-original12.xml](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-original12.xml>) |
| Original CIR reviewer v2, SHA-256 dd2fe98eca9fd85a09ad4a238ba4d46112670cc162f28d52fbc5f7d60d82ec4b | 23 | 169 | [gcir2ir-original23.xml](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-original23.xml>) |

These cover G-IR-01 final-DML races; G-IR-02 coherent scalar/image response snapshots, held bytes, bounded recapture, exception cleanup and next-request freshness; G-IR-03 actual Branding-only scheduled recovery; G-CIR-01 collated aliases/canonical native admission/public rejection; and G-CIR-02 qualified unowned UPSERT. Original source byte parity is recorded in [original-sources.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/original-sources.json>). No business expectation was edited.

The first original13 invocation had **11 passes/two errors/236 assertions** because its evidence directory did not exist. Its raw XML/log/dump remain under the original label. Creating only that disposable output directory yielded the valid unchanged 13/570 run above. This is a harness error, not an application failure. [original13-harness-adjudication.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/original13-harness-adjudication.json>) records the distinction. No zero-test invocation is counted.

## 11. Managed media, public rendering and product preservation

Fresh original12/13 and maintained Branding functional/native/fault/correction lanes retain actual HTML, title/metadata identity, held image byte/MIME/dimension serving, multiple image acquisition, at-most-three capture attempts, finally cleanup and subsequent-request freshness. Public/admin scope and audience visibility, authenticated preview, cache invalidation/recovery, sitemap, escaping and rich-text sanitation remain unchanged and pass their relevant regressions.

No media owner/collector/form/view/controller/presentation/scheduler/content file changes in the correction. Golden Eye Academy/Brilliant Education wording and existing source content are preserved by hashes and original HTML expectations. The review never connected to or modified the real application database. It claims local software behavior and preservation, not a production-content audit or interactive visual approval. The original rendered reviewer outputs are exported in [original13-reviewer-output](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/original13-reviewer-output>).

## 12. Catalogue, image policy, ownership and containment

The original live-form inventory freshly confirms **320 keys and eleven image slots**. The catalogue remains 141 explicit text plus 168 generated text plus eleven images; the existing 39 no-form compatibility keys remain intact. Eight slots remain removable; hero/logo/favicon retain replacement-only policy. Admin authorization and current form validation, legitimate uncatalogued/security settings, Marketing popup versus Notice ownership, managed images and held serving remain preserved.

All seven actual feature defaults remain **OFF**, release containment **ON**, with no real environment overrides for those keys. Disposable tests opt in only within their fixture/process; the full portable runner uses its historical process-only containment override. [catalogue-summary.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/catalogue-summary.json>) and [preservation-after.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/preservation-after.json>) retain the inventory/default/preservation evidence. No activation, product redesign or feature expansion occurred.

## 13. New reviewer-owned challenges

[IndependentStorageBoundaryTest.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/IndependentStorageBoundaryTest.php>) is new independent reviewer-only PHPUnit source, kept outside maintained application/test paths. Its executed v1 bytes are separately preserved. **All thirteen cases/129 assertions pass on their first actual execution**, zero errors/failures/skips. Four datasets challenge whole-batch pre-DML rejection with original ASCII/accent/combining/full-width prefixes; five vary actual length/charset/collation with positive unowned controls; four cover reused metadata, mixed multibyte strict/ignore/qualified UPSERT behavior, native canonical replay/conflict/stale integrity and a distinct-session native creator.

[gcir2ir-fresh-first-result.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-fresh-first-result.json>) retains the actual command, raw JUnit/log, elapsed time, SQL, bindings, warnings, authority/public observations and database export hash. The supplementary [IndependentCharsetConversionTest.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/IndependentCharsetConversionTest.php>) also passes on its first execution: one case/fourteen assertions. The fresh reviewer set therefore has **fourteen unique successful cases/143 assertions**, separate from maintained and preserved totals. The preserved exact original single case supplies independent parent sensitivity; it is not replaced by a simpler fresh input.

## 14. Frozen A–F regressions

All **28 frozen maintained qualification lanes** pass without errors/failures/skips. They cover Courses/FAQ and profile/caller behavior; Blog concurrent business writes; Categories; Teachers D-01/D-02; Testimonials; Notices F-01/F-02 gate/target/peer/publication timing; editor/HTTP/media; shared collectors and S2 receipts/caller/fault behavior; historical G03/RV29/RV30/RV17/source/containment contracts. Section 15 lists each fresh lane.

Six additional preserved reviewer groups pass **62 executions/62 unique identities**. The historically documented Notice publication observer-only SQL adaptation is explicit in the original/copied source manifest; business mutations/assertions remain intact. Other required original filenames/workers and peer-sequence sources retain parity. [reviewer-controls-complete.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/reviewer-controls-complete.json>), [original-controls-qualified-source.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/original-controls-qualified-source.json>) and [peer-sequence-preserved-source.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/peer-sequence-preserved-source.json>) record their scopes. No frozen business writer or existing committed test was changed.

## 15. Fresh full-suite and native qualification ledger

The fresh complete portable suite executes **3,132 cases: 2,627 passed, 505 skipped, 25,838 assertions, zero failures/errors**. Raw: [gcir2ir-full.xml](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-full.xml>), [gcir2ir-full.log](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-full.log>), [gcir2ir-full-result.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-full-result.json>). Every case's identity/outcome/assertion count exactly matches the candidate implementation's retained raw full-suite baseline.

The **34 maintained lanes** pass **850 executions, 836 unique successful identities**; all have zero failures/errors/skips. The fourteen repeated executions are not additional unique tests. The new storage lane contributes 47 identities; original33 retain 803 executions/789 unique successes.

| Maintained lane / raw JUnit | Mode | Passed | Assertions |
|---|---|---:|---:|
| [frozen-regression-command-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-command-final.xml>) | native | 29 | 566 |
| [frozen-regression-teacher-native](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-teacher-native.xml>) | native | 15 | 134 |
| [frozen-regression-teacher-engines](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-teacher-engines.xml>) | engine | 4 | 36 |
| [frozen-regression-teacher-faults](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-teacher-faults.xml>) | fault | 17 | 614 |
| [frozen-regression-course-profile](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-course-profile.xml>) | native | 7 | 53 |
| [frozen-regression-course-faults](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-course-faults.xml>) | fault | 16 | 612 |
| [frozen-regression-blog-business-concurrency](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-blog-business-concurrency.xml>) | native | 125 | 1001 |
| [frozen-regression-blog-faults](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-blog-faults.xml>) | fault | 17 | 614 |
| [frozen-regression-category-engines](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-category-engines.xml>) | engine | 4 | 36 |
| [frozen-regression-category-faults](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-category-faults.xml>) | fault | 17 | 614 |
| [frozen-regression-course-http-media](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-course-http-media.xml>) | native | 30 | 313 |
| [frozen-regression-historical-source-contract](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-historical-source-contract.xml>) | native | 37 | 766 |
| [frozen-regression-testimonial-functional](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-testimonial-functional.xml>) | native | 55 | 449 |
| [frozen-regression-testimonial-native](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-testimonial-native.xml>) | native | 15 | 131 |
| [frozen-regression-testimonial-engines](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-regression-testimonial-engines.xml>) | engine | 4 | 36 |
| [frozen-teacher-functional-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-teacher-functional-final.xml>) | native | 55 | 516 |
| [frozen-course-faq-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-course-faq-final.xml>) | native | 8 | 67 |
| [frozen-category-functional-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-category-functional-final.xml>) | native | 47 | 420 |
| [frozen-course-engines-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-course-engines-final.xml>) | engine | 4 | 38 |
| [frozen-blog-engines-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-blog-engines-final.xml>) | engine | 4 | 32 |
| [frozen-testimonial-faults-qualified-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-testimonial-faults-qualified-final.xml>) | fault | 17 | 614 |
| [frozen-notice-final-all](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-notice-final-all.xml>) | native | 38 | 624 |
| [frozen-notice-engines-qualified-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-notice-engines-qualified-final.xml>) | engine | 4 | 36 |
| [frozen-notice-faults-qualified-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-notice-faults-qualified-final.xml>) | fault | 17 | 614 |
| [frozen-category-native-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-category-native-final.xml>) | native | 13 | 108 |
| [frozen-peer-regression](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-peer-regression.xml>) | native | 12 | 264 |
| [frozen-prior-correction-native](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-prior-correction-native.xml>) | native | 17 | 261 |
| [frozen-editor-native](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-frozen-editor-native.xml>) | native | 11 | 122 |
| [g-focused](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-g-focused.xml>) | native | 40 | 687 |
| [g-engine](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-g-engine.xml>) | engine | 12 | 112 |
| [g-fault](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-g-fault.xml>) | fault | 10 | 497 |
| [correction-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-correction-final.xml>) | native | 40 | 463 |
| [cir-native-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-cir-native-final.xml>) | native | 62 | 646 |
| [storage-native-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-storage-native-final.xml>) | native | 47 | 477 |

| Supplemental preserved group / raw JUnit | Passed | Assertions |
|---|---:|---:|
| [preserved-editor](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-preserved-editor.xml>) | 14 | 225 |
| [preserved-publication](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-preserved-publication.xml>) | 14 | 396 |
| [preserved-http-media](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-preserved-http-media.xml>) | 9 | 144 |
| [preserved-deadlock-images](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-preserved-deadlock-images.xml>) | 3 | 36 |
| [preserved-original-qualified](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-preserved-original-qualified.xml>) | 11 | 127 |
| [preserved-peer-sequence](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/gcir2ir-preserved-peer-sequence.xml>) | 11 | 349 |

Original13/12/23, dedicated parent/candidate witness, first harness run and the fourteen new reviewer cases are separately itemized in [independent-ledger.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/independent-ledger.json>); they are not added to maintained totals. The independently authored parser reads leaf testcase identities and assertion attributes, rejects duplicate identities/zero-case XML and checks raw outcomes rather than trusting suite summary counters. [independent_recount.py](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/independent_recount.py>) is retained with the full identity lists.

## 16. Added, removed and skipped identity reconciliation

Against the exact-parent preserved full-suite ledger, **47 identities are added, none removed**. All 3,085 old identity outcomes are unchanged. All 47 additions belong to the new native-only storage class, skip portably, and pass on MariaDB. Of **505 portable skips, 408 match native passes**. The remaining **97 exactly match the original target/runtime/queue-dependent identity set**, with no reclassification or new requirement.

All old per-case assertion counts are unchanged except the existing recursive source-scan test: **471→472** because it scans the one new maintained file. Its source is unchanged. The fresh full suite matches the candidate raw baseline exactly, including this one-file count increase. Source inspection and the independently recomputed added-file diff support that explanation. All **202 pre-existing PHP test files** are unchanged. There is no removed old test or weakened business expectation; the maintained new source is also byte-identical to its preserved pre-implementation RED oracle. [test-source-preservation.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/test-source-preservation.json>) and [independent-ledger.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/independent-ledger.json>) retain source parity, every added/removed/matched/unmatched identity and the precise delta.

## 17. Source, evidence, environment and runtime integrity

Candidate file SHA-256 values are `03168c06ca58b924350a5d419751e658e5070d3f8fc556f8480fa8f26adbd651` (builder) and `cceb1c22514fcb1afd73bd7408ef3612ae7a0a5dcb6540e65b1794976054d399` (new maintained test). Git-filtered workspace blobs match committed `eb8efb73bd7a3a4645fa7f38a7dcd42fab2385a4` and `68246815b165dbf2c4b59372f9c30d05cc428b07`. Parent builder bytes match the sole-parent Git archive. Syntax passes under PHP8.4.26. Installed Pint `--format agent` runs only on disposable copies and leaves both hashes unchanged. Git whitespace passes. All 122 installed Composer packages match unchanged lock version/source/dist metadata; no dependency install/update occurred. See [static-checks.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/static-checks.json>).

Behavioral runtime is cached pinned **PHP8.4.26/mysqlnd8.4.26 and MariaDB11.8.9, READ COMMITTED**, database phase_iv_a. Application privileges are database-scoped; Performance Schema SELECT is denied with 1142. Main/probe fixtures have PFS OFF; frozen fixture has PFS ON with application access still denied. Containers have network-none or its database namespace. Node22.14.0 uses the preserved executable hash. Exact commands and selected overrides accompany every run. This qualifies actual local MariaDB; a separate MySQL server is not claimed.

All **11,920 inventoried pre-existing source/environment/report/evidence files remain byte-identical**. Four candidate runtime source copies match the 768-entry source/report manifest before and after tests. Historical FAIL/RED evidence, acceptance reports, artwork, environment and dependency files remain untouched. Tracked and staged state remain clean; no review commit was created.

All **48 per-run database exports** verify against exit status, byte length and SHA-256, including the dedicated original failing-state dump. Four final live databases were exported before cleanup. The full-suite XML was re-read from the live tmpfs container and exactly matches its retained export. Only **10 positively identified reviewer containers**, two reviewer fault proxies and the reviewer daemon were stopped; no source/container/cache was removed. No owned runtime process remains active. [database-export-integrity.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/database-export-integrity.json>), [cleanup.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/cleanup.json>) and [preservation-after.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/preservation-after.json>) retain the proof.

Harness limitations are retained honestly: the first setup compared Git archive LF to raw Windows CRLF `.env.example` and stopped before tests; candidate fixture copying was corrected to exact raw source parity while the parent retained its exact archive. The first static Git call hit WSL ownership protection; only a per-command exact-workspace safe.directory setting was used. A PowerShell helper replacement failed parsing before execution. An initial overly broad preservation traversal was stopped before tests and replaced with the explicit historical inventory. The first original13 missing-output-directory errors are preserved above. The Boost network response failed. The first report-writing attempt stopped before creating the report because Windows default text decoding could not read the UTF-8 Unicode diff; explicit UTF-8 fixed that reader only, retained in [report-first-harness-error.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir2-independent-review-20261025/report-first-harness-error.json>). None is an application defect or invented successful test, and no business source/assertion was changed to correct a harness.

## 18. Confirmed local implementation findings

**No unresolved confirmed local implementation defect is established on this candidate. G-CIR2-01 is resolved.** The original exact parent reproduces the defect, while the exact candidate rejects it before protected-equivalent storage. Fresh changed-definition, multibyte, mixed-batch, inherited-operation, concurrency, native/public authority and unowned controls pass. Earlier G-IR-01/02/03 and G-CIR-01/02 corrections remain valid in the executed regressions.

No unsupported concern is promoted to a finding. No fix was implemented. The unchanged 97 historical requirements and separately unexecuted production gates do not convert this local implementation result into FAIL/INCOMPLETE.

## 19. Exact next engineering action

Freeze **8c54ad5ec43c01c2014a1ea7514018c69e06c569** as Slice G's locally accepted Branding checkpoint. The next CMS implementation slice may proceed under the user's next implementation instruction; this review starts no Slice H work. Preserve this report and evidence. Keep all seven feature defaults OFF and release containment ON.

Composer advisories/dependency updates, live Hostinger qualification, production cron/migrations/backups/content verification and deployment remain outside this review. None was performed, required for this verdict or converted into a new local blocker. No push, merge, deploy, activation or production operation occurred. Stop after this report and verdict.

## 20. Final verdict

**PASS**

**PHASE IV SHARED-HOSTING SLICE G CIR2 INDEPENDENT REVIEW PASSED — BRANDING FROZEN LOCALLY AT 8c54ad5ec43c01c2014a1ea7514018c69e06c569**

This authorizes the next CMS implementation slice, not production release. No further implementation is performed by this review.
