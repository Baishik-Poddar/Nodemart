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

        if ($this->foreignKeyExists('products', 'products_vendor_id_foreign')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropForeign('products_vendor_id_foreign');
            });
        }

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'vendor_id')) {
                $table->unsignedBigInteger('vendor_id')->default(0)->nullable(false)->change();
            } else {
                $table->unsignedBigInteger('vendor_id')->default(0)->after('id');
            }

            if (!Schema::hasColumn('products', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('vendor_id');
            }

            if (!Schema::hasColumn('products', 'admin_type')) {
                $table->string('admin_type', 30)->nullable()->after('admin_id');
            }

            if (Schema::hasColumn('products', 'status')) {
                $table->tinyInteger('status')->default(0)->change();
            } else {
                $table->tinyInteger('status')->default(0)->after('admin_type');
            }

            if (!Schema::hasColumn('products', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
        });

        DB::table('products')->update([
            'vendor_id' => DB::raw('COALESCE(vendor_id, 0)'),
            'status' => DB::raw('CASE WHEN status = 1 THEN 1 ELSE 0 END'),
        ]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }

            if (Schema::hasColumn('products', 'status')) {
                $table->tinyInteger('status')->default(1)->change();
            }
        });
    }

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        return DB::selectOne(
            'SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_TYPE = "FOREIGN KEY" AND CONSTRAINT_NAME = ?',
            [$table, $constraint]
        ) !== null;
    }
};
