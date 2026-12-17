<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rg_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('subtitle');
            $table->string('icon');
            $table->boolean('is_full_width')->default(false);
            $table->timestamps();
        });

        Schema::create('rg_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('rg_categories')->cascadeOnDelete();
            $table->string('name');
            $table->boolean('is_checked')->default(false);
            $table->timestamps();
        });

        Schema::create('rg_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('rg_categories')->cascadeOnDelete();
            $table->string('category_name');
            $table->string('category_icon');
            $table->integer('checked_count');
            $table->integer('total_count');
            $table->boolean('is_complete')->default(true);
            $table->date('completed_at');
            $table->timestamps();
        });

        Schema::create('rg_search_logs', function (Blueprint $table) {
            $table->id();
            $table->string('keyword');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rg_search_logs');
        Schema::dropIfExists('rg_histories');
        Schema::dropIfExists('rg_items');
        Schema::dropIfExists('rg_categories');
    }
};