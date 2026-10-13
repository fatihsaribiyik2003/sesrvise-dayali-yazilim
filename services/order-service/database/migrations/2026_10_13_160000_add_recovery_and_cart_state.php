<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $t) {
            $t->unsignedBigInteger('user_id')->primary(); $t->unsignedBigInteger('version')->default(0); $t->timestamps();
        });
        Schema::table('orders', function (Blueprint $t) {
            $t->timestamp('payment_deadline')->nullable()->index();
            $t->timestamp('reconciled_at')->nullable();
            $t->text('recovery_reason')->nullable();
        });
        Schema::table('outbox_events', function (Blueprint $t) {
            $t->uuid('claim_id')->nullable(); $t->timestamp('claimed_at')->nullable();
            $t->index(['published_at', 'claimed_at']);
        });
    }
    public function down(): void
    {
        Schema::table('outbox_events', function (Blueprint $t) { $t->dropIndex(['published_at','claimed_at']); $t->dropColumn(['claim_id','claimed_at']); });
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['payment_deadline','reconciled_at','recovery_reason']));
        Schema::dropIfExists('carts');
    }
};
