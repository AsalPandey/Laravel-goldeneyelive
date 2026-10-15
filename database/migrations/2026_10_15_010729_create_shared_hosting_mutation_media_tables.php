<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cms_mutations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('scope', 32)->default('course/v1');
            $table->uuid('id');
            $table->primary(['scope', 'id']);
            $table->string('actor', 100);
            $table->string('action', 50);
            $table->char('payload_hash', 64);
            $table->longText('result')->nullable();
            $table->boolean('cache_pending')->default(false)->index();
            $table->timestamp('completed_at')->nullable();
        });

        Schema::create('cms_media_assets', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->uuid('id')->primary();
            $table->enum('state', ['Reserved', 'Ready', 'Retiring', 'Deleted'])->default('Reserved');
            $table->string('object_key', 180)->unique();
            $table->char('sha256', 64)->nullable();
            $table->unsignedBigInteger('byte_size')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->timestamp('collect_after')->index();
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('cms_asset_admissions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->uuid('asset_id')->primary();
            $table->foreign('asset_id')->references('id')->on('cms_media_assets')->restrictOnDelete();
        });

        Schema::create('cms_content_documents', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->uuid('id')->primary();
            $table->enum('state', ['Ready', 'Retired'])->default('Ready');
            $table->string('owner_type', 50);
            $table->string('owner_key', 100);
            $table->uuid('owner_incarnation');
            $table->unsignedBigInteger('revision');
            $table->unsignedSmallInteger('coverage_version');
            $table->longText('payload');
            $table->char('payload_hash', 64);
            $table->char('manifest_hash', 64);
            $table->index(['owner_type', 'owner_key', 'owner_incarnation'], 'cms_document_owner');
        });

        Schema::create('cms_document_admissions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->uuid('document_id')->primary();
            $table->foreign('document_id')->references('id')->on('cms_content_documents')->restrictOnDelete();
        });

        Schema::create('cms_media_references', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->uuid('document_id');
            $table->uuid('asset_id');
            $table->string('slot', 100);
            $table->primary(['document_id', 'asset_id', 'slot']);
            $table->foreign('document_id')->references('id')->on('cms_content_documents')->restrictOnDelete();
            $table->foreign('asset_id', 'cms_ref_asset_admission')
                ->references('asset_id')->on('cms_asset_admissions')->restrictOnDelete();
        });

        Schema::create('cms_document_holds', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->uuid('id')->primary();
            $table->uuid('document_id');
            $table->string('kind', 50);
            $table->string('audience', 100);
            $table->timestamp('expires_at')->nullable()->index();
            $table->foreign('document_id', 'cms_hold_document_admission')
                ->references('document_id')->on('cms_document_admissions')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cms_document_holds');
        Schema::dropIfExists('cms_media_references');
        Schema::dropIfExists('cms_document_admissions');
        Schema::dropIfExists('cms_content_documents');
        Schema::dropIfExists('cms_asset_admissions');
        Schema::dropIfExists('cms_media_assets');
        Schema::dropIfExists('cms_mutations');
    }
};
