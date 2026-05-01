<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            return;
        }

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('order_status')->default('Pending');
            $table->string('payment_method')->nullable();
            $table->string('payment_gateway')->nullable();
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->decimal('shipping_charges', 12, 2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->decimal('coupon_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
