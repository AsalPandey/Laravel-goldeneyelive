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
        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            $tables = ['courses', 'course_faq', 'f_a_q_s', 'slug_redirects', 'join_now_queries', 'testimonials', 'blog_course', 'course_categories', 'teachers'];
            $engines = DB::table('information_schema.tables')->whereRaw('table_schema = DATABASE()')->whereIn('table_name', $tables)->pluck('engine', 'table_name');
            foreach ($tables as $name) {
                if (strcasecmp((string) $engines->get($name), 'InnoDB') !== 0) {
                    throw new RuntimeException('Course native ownership requires InnoDB for '.$name.'.');
                }
            }
        }
        Schema::table('courses', function (Blueprint $table) {
            $table->uuid('owner_incarnation')->nullable();
            $table->unsignedBigInteger('content_revision')->default(0);
            $table->uuid('current_document_id')->nullable();
            $table->uuid('photo_asset_id')->nullable();
            $table->foreign('current_document_id', 'course_document_admission')
                ->references('document_id')->on('cms_document_admissions')->restrictOnDelete();
            $table->foreign('photo_asset_id', 'course_photo_admission')
                ->references('asset_id')->on('cms_asset_admissions')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (DB::connection()->getDriverName() === 'sqlite') {
                $table->dropForeign(['current_document_id']);
                $table->dropForeign(['photo_asset_id']);
            } else {
                $table->dropForeign('course_document_admission');
                $table->dropForeign('course_photo_admission');
            }
            $table->dropColumn(['owner_incarnation', 'content_revision', 'current_document_id', 'photo_asset_id']);
        });
    }
};
