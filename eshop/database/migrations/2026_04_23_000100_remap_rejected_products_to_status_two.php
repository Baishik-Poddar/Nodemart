<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')
            ->where('status', 0)
            ->whereNotNull('rejection_reason')
            ->whereRaw("TRIM(rejection_reason) <> ''")
            ->update(['status' => 2]);
    }

    public function down(): void
    {
        DB::table('products')
            ->where('status', 2)
            ->update(['status' => 0]);
    }
};
