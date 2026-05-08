<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_applications', 'password')) {
                $table->string('password')->nullable()->after('mobile');
            }
            if (!Schema::hasColumn('vendor_applications', 'shop_name')) {
                $table->string('shop_name')->nullable()->after('password');
            }
            if (!Schema::hasColumn('vendor_applications', 'shop_contact')) {
                $table->string('shop_contact')->nullable()->after('shop_name');
            }
            if (!Schema::hasColumn('vendor_applications', 'shop_address')) {
                $table->string('shop_address')->nullable()->after('shop_contact');
            }
            if (!Schema::hasColumn('vendor_applications', 'gst_number')) {
                $table->string('gst_number')->nullable()->after('shop_address');
            }
            if (!Schema::hasColumn('vendor_applications', 'pan_number')) {
                $table->string('pan_number')->nullable()->after('gst_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vendor_applications', function (Blueprint $table) {
            $dropColumns = [];
            foreach (['password', 'shop_name', 'shop_contact', 'shop_address', 'gst_number', 'pan_number'] as $column) {
                if (Schema::hasColumn('vendor_applications', $column)) {
                    $dropColumns[] = $column;
                }
            }

            if (!empty($dropColumns)) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
