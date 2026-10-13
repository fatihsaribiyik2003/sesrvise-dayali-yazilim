<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->uuid('checkout_token')->nullable()->unique();
            $table->string('payment_token')->nullable()->unique();
            $table->text('payment_url')->nullable();
            $table->string('payment_id')->nullable()->unique();
            $table->boolean('stock_reserved')->default(false);
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('product_name')->nullable();
            $table->json('options')->nullable();
            $table->string('payment_transaction_id')->nullable();
            $table->decimal('paid_price', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn(['product_name', 'options', 'payment_transaction_id', 'paid_price']));
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['checkout_token']);
            $table->dropUnique(['payment_token']);
            $table->dropUnique(['payment_id']);
            $table->dropColumn(['checkout_token', 'stock_reserved', 'contact_name', 'contact_email', 'contact_phone', 'payment_token', 'payment_url', 'payment_id']);
        });
    }
};
