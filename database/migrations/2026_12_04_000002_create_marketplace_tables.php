<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('short_description')->nullable();
                $table->text('description')->nullable();
                $table->decimal('price', 12, 2);
                $table->decimal('compare_price', 12, 2)->nullable();
                $table->string('currency', 3)->default('NGN');
                $table->integer('stock_qty')->nullable();
                $table->string('image')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->boolean('is_featured')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number', 30)->unique();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('customer_name');
                $table->string('customer_email');
                $table->string('customer_phone')->nullable();
                $table->text('address');
                $table->string('city')->nullable();
                $table->string('state_region')->nullable();
                $table->string('country')->nullable();
                $table->text('notes')->nullable();
                $table->decimal('subtotal', 12, 2);
                $table->decimal('shipping_fee', 12, 2)->default(0);
                $table->decimal('total', 12, 2);
                $table->string('currency', 3)->default('NGN');
                $table->string('paystack_reference')->nullable()->index();
                $table->string('payment_status', 20)->default('pending')->index(); // pending|paid|failed
                $table->string('status', 30)->default('pending')->index(); // pending|processing|shipped|delivered|cancelled
                $table->string('tracking_number')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
                $table->string('product_name');
                $table->string('product_image')->nullable();
                $table->decimal('unit_price', 12, 2);
                $table->unsignedInteger('quantity');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
