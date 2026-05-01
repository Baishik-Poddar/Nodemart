<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status')->default('pending')->after('payment_gateway');
            }
            if (!Schema::hasColumn('orders', 'razorpay_order_id')) {
                $table->string('razorpay_order_id')->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('orders', 'razorpay_payment_id')) {
                $table->string('razorpay_payment_id')->nullable()->after('razorpay_order_id');
            }
            if (!Schema::hasColumn('orders', 'razorpay_signature')) {
                $table->string('razorpay_signature')->nullable()->after('razorpay_payment_id');
            }
            if (!Schema::hasColumn('orders', 'billing_name')) {
                $table->string('billing_name')->nullable()->after('coupon_amount');
            }
            if (!Schema::hasColumn('orders', 'billing_email')) {
                $table->string('billing_email')->nullable()->after('billing_name');
            }
            if (!Schema::hasColumn('orders', 'billing_mobile')) {
                $table->string('billing_mobile')->nullable()->after('billing_email');
            }
            if (!Schema::hasColumn('orders', 'billing_address')) {
                $table->text('billing_address')->nullable()->after('billing_mobile');
            }
            if (!Schema::hasColumn('orders', 'billing_city')) {
                $table->string('billing_city')->nullable()->after('billing_address');
            }
            if (!Schema::hasColumn('orders', 'billing_state')) {
                $table->string('billing_state')->nullable()->after('billing_city');
            }
            if (!Schema::hasColumn('orders', 'billing_country')) {
                $table->string('billing_country')->nullable()->after('billing_state');
            }
            if (!Schema::hasColumn('orders', 'billing_pincode')) {
                $table->string('billing_pincode')->nullable()->after('billing_country');
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('razorpay_signature');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index('payment_status', 'orders_payment_status_idx');
            $table->unique('razorpay_order_id', 'orders_razorpay_order_unique');
            $table->unique('razorpay_payment_id', 'orders_razorpay_payment_unique');
        });
    }

    public function down(): void
    {
        // No destructive rollback for production safety.
    }
};
