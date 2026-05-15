<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('welcome_email_sent_at')->nullable()->after('remember_token');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('order_placed_email_sent_at')->nullable()->after('paid_at');
            $table->timestamp('payment_received_email_sent_at')->nullable()->after('order_placed_email_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('welcome_email_sent_at');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['order_placed_email_sent_at', 'payment_received_email_sent_at']);
        });
    }
};
