<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admins')) {
            return;
        }

        if (Schema::hasColumn('admins', 'type')) {
            DB::table('admins')
                ->where(function ($query) {
                    $query->whereNull('role')
                        ->orWhere('role', '');
                })
                ->whereNotNull('type')
                ->update(['role' => DB::raw('type')]);
        }

        if (!Schema::hasTable('admins_roles') || !Schema::hasColumn('admins', 'permissions')) {
            return;
        }

        $subadminIds = DB::table('admins')->where('role', 'subadmin')->pluck('id');

        foreach ($subadminIds as $subadminId) {
            $roles = DB::table('admins_roles')
                ->where('subadmin_id', $subadminId)
                ->get();

            $permissions = [];
            foreach ($roles as $role) {
                $permissions[$role->module] = [
                    'view' => (int) $role->view_access === 1,
                    'edit' => (int) $role->edit_access === 1,
                    'full' => (int) $role->full_access === 1,
                ];
            }

            DB::table('admins')->where('id', $subadminId)->update([
                'permissions' => empty($permissions) ? null : json_encode($permissions),
            ]);
        }
    }

    public function down(): void
    {
    }
};
