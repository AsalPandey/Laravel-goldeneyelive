<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            $tables = ['teachers', 'course_categories', 'blog_posts', 'blog_course', 'courses', 'course_faq', 'f_a_q_s', 'slug_redirects', 'join_now_queries', 'testimonials', 'cms_mutations', 'cms_media_assets', 'cms_asset_admissions', 'cms_content_documents', 'cms_document_admissions', 'cms_media_references', 'cms_document_holds'];
            $engines = DB::table('information_schema.tables')->whereRaw('table_schema = DATABASE()')->whereIn('table_name', $tables)->pluck('engine', 'table_name');
            foreach ($tables as $name) {
                if (strcasecmp((string) $engines->get($name), 'InnoDB') !== 0) {
                    throw new RuntimeException('Testimonial native ownership requires InnoDB for '.$name.'.');
                }
            }
        }
        Schema::table('testimonials', function (Blueprint $table): void {
            $table->uuid('owner_incarnation')->nullable();
            $table->unsignedBigInteger('content_revision')->default(0);
            $table->uuid('current_document_id')->nullable();
            $table->uuid('photo_asset_id')->nullable();
            $table->foreign('current_document_id', 'testimonial_document_admission')->references('document_id')->on('cms_document_admissions')->restrictOnDelete();
            $table->foreign('photo_asset_id', 'testimonial_photo_admission')->references('asset_id')->on('cms_asset_admissions')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table): void {
            $table->dropForeign(DB::connection()->getDriverName() === 'sqlite' ? ['current_document_id'] : 'testimonial_document_admission');
            $table->dropForeign(DB::connection()->getDriverName() === 'sqlite' ? ['photo_asset_id'] : 'testimonial_photo_admission');
            $table->dropColumn(['owner_incarnation', 'content_revision', 'current_document_id', 'photo_asset_id']);
        });
    }
};
