<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_attributes')) {
            return;
        }

        Schema::table('product_attributes', function (Blueprint $table) {
            if (!Schema::hasColumn('product_attributes', 'size')) {
                $table->string('size')->nullable()->after('color');
            }
            if (!Schema::hasColumn('product_attributes', 'product_price')) {
                $table->decimal('product_price', 12, 2)->default(0)->after('selling_price');
            }
        });
    }

    public function down(): void
    {
        // No destructive rollback.
    }
};
