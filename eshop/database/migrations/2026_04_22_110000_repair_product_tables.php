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
            Schema::create('products', function (Blueprint $t) {
                $t->id();
                $t->foreignId('vendor_id')->nullable()->constrained('admins')->nullOnDelete();
                $t->unsignedBigInteger('cat_id');
                $t->string('brand')->nullable();
                $t->string('name');
                $t->string('model')->nullable();
                $t->string('purl')->unique();
                $t->json('highlights')->nullable();
                $t->longText('long_description')->nullable();
                $t->text('manufacturer_info')->nullable();
                $t->string('meta_title')->nullable();
                $t->text('meta_description')->nullable();
                $t->text('meta_keywords')->nullable();
                $t->tinyInteger('status')->default(1);
                $t->timestamps();

                $t->foreign('cat_id')->references('cat_id')->on('categories')->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('product_attributes') && Schema::hasTable('products')) {
            if (!$this->foreignKeyExists('product_attributes', 'product_attributes_product_id_foreign')) {
                DB::statement('DELETE pa FROM product_attributes pa LEFT JOIN products p ON p.id = pa.product_id WHERE p.id IS NULL');
                Schema::table('product_attributes', function (Blueprint $table) {
                    $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
                });
            }
        }

        if (Schema::hasTable('product_specifications') && Schema::hasTable('products')) {
            if (!$this->foreignKeyExists('product_specifications', 'product_specifications_product_id_foreign')) {
                DB::statement('DELETE ps FROM product_specifications ps LEFT JOIN products p ON p.id = ps.product_id WHERE p.id IS NULL');
                Schema::table('product_specifications', function (Blueprint $table) {
                    $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        // Repair migration: intentionally no destructive rollback.
    }

    private function foreignKeyExists(string $table, string $constraintName): bool
    {
        $dbName = DB::getDatabaseName();
        $result = DB::selectOne(
            'SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_TYPE = "FOREIGN KEY" AND CONSTRAINT_NAME = ?',
            [$dbName, $table, $constraintName]
        );

        return $result !== null;
    }
};
