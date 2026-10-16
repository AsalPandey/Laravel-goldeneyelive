<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
                $tables = ['blog_posts', 'blog_course', 'courses', 'slug_redirects', 'cms_mutations', 'cms_media_assets', 'cms_asset_admissions', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references', 'cms_document_holds'];
                $engines = DB::table('information_schema.tables')->whereRaw('table_schema = DATABASE()')->whereIn('table_name', $tables)->pluck('engine', 'table_name');
                foreach ($tables as $name) {
                    if (strcasecmp((string) $engines->get($name), 'InnoDB') !== 0) {
                        throw new RuntimeException('Blog native ownership requires InnoDB for '.$name.'.');
                    }
                }
            }
            Schema::table('blog_posts', function (Blueprint $table): void {
                $table->uuid('owner_incarnation')->nullable();
                $table->unsignedBigInteger('content_revision')->default(0);
                $table->uuid('current_document_id')->nullable();
                $table->uuid('image_asset_id')->nullable();
                $table->foreign('current_document_id', 'blog_document_admission')->references('document_id')->on('cms_document_admissions')->restrictOnDelete();
                $table->foreign('image_asset_id', 'blog_image_admission')->references('asset_id')->on('cms_asset_admissions')->restrictOnDelete();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            Schema::table('blog_posts', function (Blueprint $table): void {
                if (DB::connection()->getDriverName() === 'sqlite') {
                    $table->dropForeign(['current_document_id']);
                    $table->dropForeign(['image_asset_id']);
                } else {
                    $table->dropForeign('blog_document_admission');
                    $table->dropForeign('blog_image_admission');
                }
                $table->dropColumn(['owner_incarnation', 'content_revision', 'current_document_id', 'image_asset_id']);
            });
        });
    }
};
