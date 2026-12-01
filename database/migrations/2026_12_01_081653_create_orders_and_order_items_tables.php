<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status_group', 30)->default('dikirim');
            $table->string('status_text', 60)->default('Dalam Perjalanan');
            $table->unsignedTinyInteger('step')->default(1);
            $table->string('payment_method', 60)->nullable();
            $table->string('payment_channel', 60)->nullable();
            $table->string('voucher_code', 40)->nullable();
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('total_amount')->default(0);
            $table->timestamp('ordered_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('item_type', 30)->default('product');
            $table->string('item_name');
            $table->string('variant_color', 60)->nullable();
            $table->string('variant_size', 120)->nullable();
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('qty')->default(1);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};