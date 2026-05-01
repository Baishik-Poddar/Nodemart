<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_products')) {
            return;
        }

        Schema::table('order_products', function (Blueprint $table) {
            if (!Schema::hasColumn('order_products', 'product_attribute_id')) {
                $table->foreignId('product_attribute_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('product_attributes')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        // No destructive rollback.
    }
};
