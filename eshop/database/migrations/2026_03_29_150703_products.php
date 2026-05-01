<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
