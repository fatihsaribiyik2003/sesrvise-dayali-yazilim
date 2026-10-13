<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::table('categories',function(Blueprint $t){
            $t->unsignedBigInteger('legacy_id')->nullable()->unique();$t->unsignedBigInteger('parent_id')->nullable();
            $t->boolean('is_active')->default(true);$t->softDeletes();
        });
        Schema::table('products',function(Blueprint $t){$t->unsignedBigInteger('legacy_id')->nullable()->unique();$t->decimal('discount_price',12,2)->nullable();});
    }
    public function down(): void
    {
        Schema::table('products',fn(Blueprint $t)=>$t->dropColumn(['legacy_id','discount_price']));
        Schema::table('categories',fn(Blueprint $t)=>$t->dropColumn(['legacy_id','parent_id','is_active','deleted_at']));
    }
};
