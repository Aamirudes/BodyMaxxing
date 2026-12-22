<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('members')) {
            Schema::table('members', function (Blueprint $table) {
                $table->foreignId('gym_id')->nullable()->change();
                if (! Schema::hasColumn('members', 'email')) {
                    $table->string('email')->nullable()->unique()->after('whatsapp_number');
                }
                if (! Schema::hasColumn('members', 'password')) {
                    $table->string('password')->nullable()->after('email');
                }
                if (! Schema::hasColumn('members', 'is_solo')) {
                    $table->boolean('is_solo')->default(false)->after('password');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('members')) {
            Schema::table('members', function (Blueprint $table) {
                if (Schema::hasColumn('members', 'is_solo')) {
                    $table->dropColumn('is_solo');
                }
                if (Schema::hasColumn('members', 'password')) {
                    $table->dropColumn('password');
                }
                if (Schema::hasColumn('members', 'email')) {
                    $table->dropUnique(['email']);
                    $table->dropColumn('email');
                }
            });
        }
    }
};
