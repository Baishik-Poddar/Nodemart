<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('vendor_id');
            }
            if (!Schema::hasColumn('products', 'admin_type')) {
                $table->string('admin_type')->nullable()->after('admin_id');
            }
            if (!Schema::hasColumn('products', 'brand_id')) {
                $table->unsignedBigInteger('brand_id')->nullable()->after('cat_id');
            }
            if (!Schema::hasColumn('products', 'pname')) {
                $table->string('pname')->nullable()->after('brand_id');
            }
            if (!Schema::hasColumn('products', 'pcode')) {
                $table->string('pcode')->nullable()->after('pname');
            }
            if (!Schema::hasColumn('products', 'pcolor')) {
                $table->string('pcolor')->nullable()->after('pcode');
            }
            if (!Schema::hasColumn('products', 'pprice')) {
                $table->decimal('pprice', 12, 2)->default(0)->after('pcolor');
            }
            if (!Schema::hasColumn('products', 'pdiscount')) {
                $table->decimal('pdiscount', 12, 2)->default(0)->after('pprice');
            }
            if (!Schema::hasColumn('products', 'pdescription')) {
                $table->longText('pdescription')->nullable()->after('pdiscount');
            }
            if (!Schema::hasColumn('products', 'pvideo')) {
                $table->string('pvideo')->nullable()->after('pdescription');
            }
            if (!Schema::hasColumn('products', 'pweight')) {
                $table->string('pweight')->nullable()->after('pvideo');
            }
            if (!Schema::hasColumn('products', 'main_image')) {
                $table->string('main_image')->nullable()->after('pweight');
            }
            if (!Schema::hasColumn('products', 'is_featured')) {
                $table->tinyInteger('is_featured')->default(0)->after('main_image');
            }
        });

        if (Schema::hasTable('products') && Schema::hasTable('brands')) {
            Schema::table('products', function (Blueprint $table) {
                if (!$this->foreignKeyExists('products', 'products_brand_id_foreign')) {
                    $table->foreign('brand_id')->references('id')->on('brands')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        // No destructive rollback.
    }

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        return DB::selectOne(
            'SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_TYPE = "FOREIGN KEY" AND CONSTRAINT_NAME = ?',
            [$table, $constraint]
        ) !== null;
    }
};
