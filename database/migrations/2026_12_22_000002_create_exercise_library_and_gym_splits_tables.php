<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('muscle_group', 40)->index();
            $table->string('secondary_muscles')->nullable();
            $table->string('equipment', 60)->default('Barbell');
            $table->enum('difficulty', ['Beginner', 'Intermediate', 'Advanced'])->default('Beginner');
            $table->string('movement_pattern', 32)->default('press');
            $table->string('tempo', 20)->default('2-1-2-0');
            $table->string('gif_url', 500)->nullable();
            $table->json('form_cues')->nullable();
            $table->string('mistakes', 300)->nullable();
            $table->boolean('is_default')->default(true);
            $table->foreignId('created_by_gym_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('gym_workout_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gym_id')->constrained('users')->cascadeOnDelete();
            $table->string('split_name', 80)->default('Push Pull Legs');
            $table->unsignedTinyInteger('day_of_week'); // 0=Sun..6=Sat
            $table->string('day_title', 80);
            $table->json('exercises')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['gym_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_workout_plans');
        Schema::dropIfExists('exercises');
    }
};
