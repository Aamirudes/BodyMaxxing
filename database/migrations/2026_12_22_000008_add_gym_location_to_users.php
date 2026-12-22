<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'gym_address')) {
                $table->string('gym_address', 255)->nullable()->after('gym_name');
            }
            if (! Schema::hasColumn('users', 'gym_city')) {
                $table->string('gym_city', 100)->nullable()->after('gym_address');
            }
            if (! Schema::hasColumn('users', 'gym_pincode')) {
                $table->string('gym_pincode', 15)->nullable()->after('gym_city');
            }
            if (! Schema::hasColumn('users', 'gym_latitude')) {
                $table->decimal('gym_latitude', 10, 7)->nullable()->after('gym_pincode');
            }
            if (! Schema::hasColumn('users', 'gym_longitude')) {
                $table->decimal('gym_longitude', 10, 7)->nullable()->after('gym_latitude');
            }
            if (! Schema::hasColumn('users', 'monthly_membership_fee')) {
                $table->unsignedInteger('monthly_membership_fee')->nullable()->after('gym_longitude');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            foreach (['monthly_membership_fee', 'gym_longitude', 'gym_latitude', 'gym_pincode', 'gym_city', 'gym_address'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
