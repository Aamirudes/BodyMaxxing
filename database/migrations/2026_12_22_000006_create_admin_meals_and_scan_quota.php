<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admin_meals')) {
            Schema::create('admin_meals', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('category', 20)->default('Lunch'); // Breakfast, Lunch, Snacks, Dinner
                $table->string('image_url', 500)->nullable();
                $table->string('serving_label', 80)->default('1 serving');
                $table->decimal('calories', 8, 1)->default(0);
                $table->decimal('protein_g', 7, 1)->default(0);
                $table->decimal('carbs_g', 7, 1)->default(0);
                $table->decimal('fat_g', 7, 1)->default(0);
                $table->decimal('fiber_g', 7, 1)->default(0);
                $table->string('show_from', 5)->default('00:00'); // HH:MM (24h IST)
                $table->string('show_until', 5)->default('23:59'); // HH:MM (24h IST)
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['is_active', 'category']);
            });
        }

        if (! Schema::hasTable('daily_food_scans')) {
            Schema::create('daily_food_scans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->string('scan_date', 10); // YYYY-MM-DD in Asia/Kolkata (resets at 12:00 AM)
                $table->unsignedTinyInteger('scan_count')->default(0);
                $table->timestamps();

                $table->unique(['member_id', 'scan_date']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_food_scans');
        Schema::dropIfExists('admin_meals');
    }
};
