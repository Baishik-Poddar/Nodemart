<?php

namespace App\Http\Controllers\Concerns;

use App\Models\AdminsRole;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

trait AuthorizesAdminModule
{
    protected function authorizeAdminAction(string $module, string $action = 'view'): void
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 401);

        if ($admin->isSuperadmin()) {
            return;
        }

        $role = AdminsRole::query()
            ->where('subadmin_id', $admin->id)
            ->where('module', $module)
            ->first();

        $isAllowed = $role && match ($action) {
            'view' => (bool) ($role->view_access || $role->edit_access || $role->full_access),
            'edit' => (bool) ($role->edit_access || $role->full_access),
            'full', 'delete' => (bool) $role->full_access,
            default => false,
        };

        if ($isAllowed) {
            return;
        }

        if (request()->expectsJson() || request()->ajax()) {
            throw new HttpResponseException(response()->json([
                'status' => false,
                'message' => 'Access Denied: You do not have permission for this action.',
            ], 403));
        }

        abort(403, 'Access Denied: You do not have permission for this action.');
    }
}
