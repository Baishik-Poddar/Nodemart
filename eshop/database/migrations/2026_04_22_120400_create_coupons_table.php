<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('coupons')) {
            return;
        }

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id')->default(0);
            $table->enum('coupon_option', ['Automatic', 'Manual'])->default('Manual');
            $table->string('coupon_code')->unique();
            $table->json('categories')->nullable();
            $table->json('users')->nullable();
            $table->enum('coupon_type', ['Single', 'Multiple'])->default('Single');
            $table->enum('amount_type', ['Percentage', 'Fixed'])->default('Percentage');
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('expiry_date')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
