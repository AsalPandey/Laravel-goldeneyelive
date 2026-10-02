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
        Schema::table('join_now_queries', function (Blueprint $table) {
            $table->string('lastName')->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->string('address')->nullable()->change();
            $table->longText('queries')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('join_now_queries')->whereNull('lastName')->update(['lastName' => '']);
        DB::table('join_now_queries')->whereNull('email')->update(['email' => '']);
        DB::table('join_now_queries')->whereNull('address')->update(['address' => '']);
        DB::table('join_now_queries')->whereNull('queries')->update(['queries' => '']);

        Schema::table('join_now_queries', function (Blueprint $table) {
            $table->string('lastName')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
            $table->string('address')->nullable(false)->change();
            $table->longText('queries')->nullable(false)->change();
        });
    }
};
