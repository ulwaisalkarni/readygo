<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rg_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('rg_categories', 'departure_time')) {
                $table->string('departure_time', 10)->nullable()->after('icon');
            }
            if (!Schema::hasColumn('rg_categories', 'is_custom')) {
                $table->boolean('is_custom')->default(false)->after('is_full_width');
            }
        });

        Schema::table('rg_items', function (Blueprint $table) {
            if (!Schema::hasColumn('rg_items', 'is_essential')) {
                $table->boolean('is_essential')->default(false)->after('is_checked');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rg_categories', function (Blueprint $table) {
            $table->dropColumn(['departure_time', 'is_custom']);
        });

        Schema::table('rg_items', function (Blueprint $table) {
            $table->dropColumn('is_essential');
        });
    }
};