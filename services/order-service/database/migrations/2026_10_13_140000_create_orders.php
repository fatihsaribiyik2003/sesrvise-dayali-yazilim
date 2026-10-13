<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('cart_items',function(Blueprint $t){
            $t->id(); $t->unsignedBigInteger('user_id'); $t->unsignedBigInteger('product_id');
            $t->unsignedInteger('quantity'); $t->timestamps(); $t->unique(['user_id','product_id']);
        });
        Schema::create('orders',function(Blueprint $t){
            $t->uuid('id')->primary(); $t->unsignedBigInteger('user_id'); $t->string('status');
            $t->string('idempotency_key',128); $t->string('request_hash',64); $t->decimal('total_amount',12,2);
            $t->json('shipping'); $t->string('correlation_id',64); $t->string('payment_token')->nullable()->unique();
            $t->string('payment_id')->nullable(); $t->text('payment_url')->nullable(); $t->timestamps();
            $t->unique(['user_id','idempotency_key']);
        });
        Schema::create('order_items',function(Blueprint $t){
            $t->id(); $t->uuid('order_id'); $t->foreign('order_id')->references('id')->on('orders');
            $t->unsignedBigInteger('product_id'); $t->string('product_name'); $t->unsignedInteger('quantity');
            $t->decimal('unit_price',12,2); $t->decimal('total_price',12,2); $t->timestamps();
        });
        Schema::create('saga_transitions',function(Blueprint $t){
            $t->id(); $t->uuid('order_id'); $t->string('from_state'); $t->string('to_state');
            $t->uuid('event_id')->nullable(); $t->timestamps();
        });
        Schema::create('outbox_events',function(Blueprint $t){
            $t->uuid('id')->primary(); $t->string('type'); $t->json('payload'); $t->string('correlation_id',64);
            $t->timestamp('published_at')->nullable(); $t->timestamps();
        });
        Schema::create('processed_events',function(Blueprint $t){$t->uuid('id')->primary();$t->timestamps();});
    }
    public function down(): void
    {
        foreach(['processed_events','outbox_events','saga_transitions','order_items','orders','cart_items'] as $table) Schema::dropIfExists($table);
    }
};
