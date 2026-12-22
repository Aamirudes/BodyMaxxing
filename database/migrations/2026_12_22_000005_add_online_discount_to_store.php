<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'online_discount_flat')) {
            Schema::table('users', function (Blueprint $table) {
                $table->decimal('online_discount_flat', 10, 2)->default(0)->after('upi_qr_url');
            });
        }

        if (Schema::hasTable('store_orders') && ! Schema::hasColumn('store_orders', 'discount_amount')) {
            Schema::table('store_orders', function (Blueprint $table) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('unit_price');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('store_orders') && Schema::hasColumn('store_orders', 'discount_amount')) {
            Schema::table('store_orders', function (Blueprint $table) {
                $table->dropColumn('discount_amount');
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'online_discount_flat')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('online_discount_flat');
            });
        }
    }
};
