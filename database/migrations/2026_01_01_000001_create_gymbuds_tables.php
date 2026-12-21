<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('global_qr_url')->nullable();
            $table->string('admin_upi_id')->nullable();
            $table->string('admin_upi_name')->default('GymBuds');
            $table->unsignedInteger('monthly_fee')->default(499);
            $table->string('latest_app_version')->default('1.0.0');
            $table->string('latest_apk_url')->nullable();
            $table->timestamps();
        });

        Schema::create('admin_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->boolean('is_used')->default(false);
            $table->foreignId('used_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gym_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('whatsapp_number');
            $table->timestamp('joining_date');
            $table->timestamp('expiry_date');
            $table->string('member_token')->unique();
            $table->string('referral_code')->nullable()->unique();
            $table->foreignId('referred_by_member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->json('history')->nullable();
            $table->unsignedInteger('pt_balance')->default(0);
            $table->string('assigned_trainer')->default('');
            $table->json('pt_history')->nullable();
            $table->unsignedInteger('streak_current')->default(0);
            $table->unsignedInteger('streak_max')->default(0);
            $table->timestamp('streak_last_check_in')->nullable();
            $table->boolean('ghost_mode')->default(false);
            $table->json('prs')->nullable();
            $table->timestamps();

            $table->unique(['gym_id', 'whatsapp_number']);
            $table->index(['gym_id', 'expiry_date']);
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gym_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->timestamp('checked_in_at')->useCurrent();
            $table->string('date_string', 10);
            $table->timestamps();

            $table->unique(['member_id', 'gym_id', 'date_string']);
            $table->index(['gym_id', 'date_string']);
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gym_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('image_url')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('type', ['ready-to-sell', 'prebooking', 'pt-package']);
            $table->unsignedInteger('pt_sessions')->default(0);
            $table->integer('quantity')->default(0);
            $table->json('variants')->nullable();
            $table->timestamps();

            $table->index(['gym_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('members');
        Schema::dropIfExists('admin_codes');
        Schema::dropIfExists('settings');
    }
};
