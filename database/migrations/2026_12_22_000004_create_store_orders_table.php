<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && ! Schema::hasColumn('products', 'description')) {
            Schema::table('products', function (Blueprint $table) {
                $table->text('description')->nullable()->after('name');
            });
        }

        if (! Schema::hasTable('store_orders')) {
            Schema::create('store_orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_code', 20)->unique();
                $table->foreignId('gym_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->string('product_name');
                $table->string('product_type', 30)->default('ready-to-sell');
                $table->string('product_image_url', 500)->nullable();
                $table->string('variant_label', 80)->nullable();
                $table->decimal('unit_price', 10, 2)->default(0);
                $table->unsignedInteger('quantity')->default(1);
                $table->decimal('total_amount', 10, 2)->default(0);
                $table->string('fulfillment', 30)->default('self_pickup');
                $table->string('payment_method', 30)->default('pay_at_gym');
                $table->string('payment_status', 30)->default('unpaid');
                $table->string('utr_number', 80)->nullable();
                $table->string('notes', 300)->nullable();
                $table->string('status', 30)->default('pending');
                $table->boolean('pt_credited')->default(false);
                $table->timestamp('picked_up_at')->nullable();
                $table->timestamps();

                $table->index(['gym_id', 'status']);
                $table->index(['member_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('store_orders');

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'description')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('description');
            });
        }
    }
};
