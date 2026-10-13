<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained(); $t->string('name');
            $t->string('slug')->unique(); $t->string('sku')->unique(); $t->text('description')->nullable();
            $t->decimal('price', 12, 2); $t->unsignedInteger('stock')->default(0);
            $t->boolean('is_active')->default(true); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('product_images', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('url', 2048); $t->unsignedInteger('position')->default(0); $t->timestamps();
        });
        Schema::create('stock_reservations', function (Blueprint $t) {
            $t->id(); $t->uuid('order_id'); $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('quantity'); $t->string('status'); $t->timestamps();
            $t->unique(['order_id', 'product_id']);
        });
        Schema::create('outbox_events', function (Blueprint $t) {
            $t->uuid('id')->primary(); $t->string('type'); $t->json('payload');
            $t->string('correlation_id', 64); $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });
        Schema::create('processed_events', function (Blueprint $t) {
            $t->uuid('id')->primary(); $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['processed_events','outbox_events','stock_reservations','product_images','products','categories'] as $table) Schema::dropIfExists($table);
    }
};
