<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class SharedHostingMediaSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_reference_blocks_retirement_and_a_retired_asset_cannot_admit_a_reference(): void
    {
        [$asset, $document] = $this->assetAndDocument();
        $reference = ['document_id' => $document, 'asset_id' => $asset, 'slot' => 'photo'];
        DB::table('cms_media_references')->insert($reference);
        $this->assertConstraintRejects(fn () => DB::table('cms_asset_admissions')->where('asset_id', $asset)->delete());
        $this->assertSame('Ready', DB::table('cms_media_assets')->where('id', $asset)->value('state'));

        DB::table('cms_media_references')->delete();
        DB::table('cms_asset_admissions')->where('asset_id', $asset)->delete();
        DB::table('cms_media_assets')->where('id', $asset)->update(['state' => 'Retiring']);
        $this->assertConstraintRejects(fn () => DB::table('cms_media_references')->insert($reference));
    }

    public function test_course_heads_and_holds_each_protect_document_admission(): void
    {
        [$asset, $document] = $this->assetAndDocument();
        $course = Course::factory()->create();
        DB::table('courses')->where('id', $course->id)->update(['current_document_id' => $document, 'photo_asset_id' => $asset]);
        $this->assertConstraintRejects(fn () => DB::table('cms_document_admissions')->where('document_id', $document)->delete());
        $this->assertConstraintRejects(fn () => DB::table('cms_asset_admissions')->where('asset_id', $asset)->delete());

        DB::table('cms_document_holds')->insert([
            'id' => (string) Str::uuid(), 'document_id' => $document, 'kind' => 'PublicSnapshot',
            'audience' => 'public', 'expires_at' => '2000-01-01 00:00:00',
        ]);
        DB::table('courses')->where('id', $course->id)->update(['current_document_id' => null, 'photo_asset_id' => null]);
        $this->assertConstraintRejects(fn () => DB::table('cms_document_admissions')->where('document_id', $document)->delete());
        DB::table('cms_document_holds')->delete();
        DB::table('cms_document_admissions')->where('document_id', $document)->delete();
        DB::table('cms_content_documents')->where('id', $document)->update(['state' => 'Retired']);
        $this->assertConstraintRejects(fn () => DB::table('cms_document_holds')->insert([
            'id' => (string) Str::uuid(), 'document_id' => $document, 'kind' => 'PublicSnapshot', 'audience' => 'public',
        ]));
    }

    public function test_reference_work_rolls_back_with_its_receipt(): void
    {
        [$asset, $document] = $this->assetAndDocument();
        $receipt = (string) Str::uuid();
        DB::beginTransaction();
        DB::table('cms_mutations')->insert(['id' => $receipt, 'actor' => 'test', 'action' => 'course.update', 'payload_hash' => str_repeat('a', 64)]);
        DB::table('cms_media_references')->insert(['document_id' => $document, 'asset_id' => $asset, 'slot' => 'photo']);
        DB::rollBack();
        $this->assertDatabaseMissing('cms_mutations', ['id' => $receipt]);
        $this->assertDatabaseCount('cms_media_references', 0);
    }

    public function test_staff_and_cleanup_identities_cannot_preclaim_each_others_namespace(): void
    {
        $identity = (string) Str::uuid();
        $row = ['id' => $identity, 'actor' => 'test', 'action' => 'course.save', 'payload_hash' => str_repeat('a', 64)];
        DB::table('cms_mutations')->insert($row + ['scope' => 'course/v1']);
        DB::table('cms_mutations')->insert($row + ['scope' => 'media-delete/v1']);
        $this->assertDatabaseCount('cms_mutations', 2);
        $this->assertConstraintRejects(fn () => DB::table('cms_mutations')->insert($row + ['scope' => 'course/v1']));
    }

    /** @return array{string, string} */
    private function assetAndDocument(): array
    {
        $asset = (string) Str::uuid();
        $document = (string) Str::uuid();
        DB::table('cms_media_assets')->insert([
            'id' => $asset, 'state' => 'Ready', 'object_key' => $asset.'.png', 'collect_after' => now(),
        ]);
        DB::table('cms_asset_admissions')->insert(['asset_id' => $asset]);
        DB::table('cms_content_documents')->insert([
            'id' => $document, 'owner_type' => 'course', 'owner_key' => '1',
            'owner_incarnation' => (string) Str::uuid(), 'revision' => 1, 'coverage_version' => 1,
            'payload' => '{}', 'payload_hash' => hash('sha256', '{}'), 'manifest_hash' => hash('sha256', '[]'),
        ]);
        DB::table('cms_document_admissions')->insert(['document_id' => $document]);

        return [$asset, $document];
    }

    private function assertConstraintRejects(\Closure $operation): void
    {
        try {
            $operation();
            $this->fail('The database must reject the unsafe transition.');
        } catch (QueryException $exception) {
            $this->assertSame('23000', $exception->errorInfo[0]);
        }
    }
}
