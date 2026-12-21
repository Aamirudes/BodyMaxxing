<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['admin', 'owner'])->default('owner');
            $table->string('gym_name')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('mobile')->unique();
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            $table->string('reset_otp', 10)->nullable();
            $table->timestamp('reset_otp_expiry')->nullable();

            $table->string('payment_proof_url')->nullable();
            $table->string('identity_proof_url')->nullable();

            $table->string('upi_id')->nullable();
            $table->string('upi_qr_url')->nullable();

            $table->timestamp('activation_date')->nullable();
            $table->timestamp('expiry_date')->nullable();
            $table->boolean('is_locked')->default(false);

            $table->boolean('renewal_pending')->default(false);
            $table->string('renewal_payment_proof_url')->nullable();
            $table->unsignedInteger('renewal_expected_fee')->nullable();
            $table->timestamp('renewal_requested_at')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->string('owner_referral_code')->nullable()->unique();
            $table->foreignId('referred_by_owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('successful_owner_referrals')->default(0);

            $table->boolean('is_free_trial')->default(false);
            $table->string('applied_admin_code')->nullable();

            $table->rememberToken();
            $table->timestamps();

            $table->index(['role', 'status']);
            $table->index(['role', 'is_locked']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
