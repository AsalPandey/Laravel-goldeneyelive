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
        Schema::table('notices', function (Blueprint $table): void {
            if (! Schema::hasColumn('notices', 'trigger_mode')) {
                $table->string('trigger_mode', 30)->default('delay_or_scroll')->after('display_version');
            }
            if (! Schema::hasColumn('notices', 'delay_seconds')) {
                $table->unsignedSmallInteger('delay_seconds')->default(10)->after('trigger_mode');
            }
            if (! Schema::hasColumn('notices', 'scroll_threshold')) {
                $table->unsignedTinyInteger('scroll_threshold')->default(25)->after('delay_seconds');
            }
            if (! Schema::hasColumn('notices', 'dismissal_hours')) {
                $table->unsignedSmallInteger('dismissal_hours')->default(12)->after('scroll_threshold');
            }
            if (! Schema::hasColumn('notices', 'excluded_paths')) {
                $table->text('excluded_paths')->nullable()->after('dismissal_hours');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table): void {
            $columnsToDrop = [
                'excluded_paths',
                'dismissal_hours',
                'scroll_threshold',
                'delay_seconds',
                'trigger_mode',
            ];

            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('notices', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
