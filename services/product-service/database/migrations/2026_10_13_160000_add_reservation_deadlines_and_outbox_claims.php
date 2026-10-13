<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::table('stock_reservations', fn (Blueprint $t) => $t->timestamp('expires_at')->nullable()->index());
        Schema::table('outbox_events', function (Blueprint $t) {
            $t->uuid('claim_id')->nullable(); $t->timestamp('claimed_at')->nullable();
            $t->index(['published_at','claimed_at']);
        });
    }
    public function down(): void
    {
        Schema::table('outbox_events', function (Blueprint $t) { $t->dropIndex(['published_at','claimed_at']); $t->dropColumn(['claim_id','claimed_at']); });
        Schema::table('stock_reservations', fn (Blueprint $t) => $t->dropColumn('expires_at'));
    }
};
