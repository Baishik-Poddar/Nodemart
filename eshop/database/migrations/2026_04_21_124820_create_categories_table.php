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
        Schema::create('categories', function (Blueprint $t) {
            $t->id('cat_id');
            $t->integer('parent_id')->nullable();
            $t->string('cname');
            $t->string('cimage')->nullable();
            $t->string('reference_doc')->nullable();
            $t->float('discount')->default(0.0);
            $t->text('cdes')->nullable();
            $t->string('curl')->unique();
            $t->string('meta_title')->nullable();
            $t->string('meta_description')->nullable();
            $t->string('meta_keywords')->nullable();
            $t->tinyInteger('menu_status')->default(1);
            $t->tinyInteger('status')->default(1);
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
