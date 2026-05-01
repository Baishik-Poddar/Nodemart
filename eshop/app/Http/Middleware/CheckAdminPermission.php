<?php

namespace App\Http\Middleware;

use App\Models\AdminsRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminPermission
{
    public function handle(Request $request, Closure $next, string $module, string $action = 'view'): Response
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect('/admin/login');
        }

        if ($admin->isSuperadmin()) {
            return $next($request);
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
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => false,
                'message' => 'Access Denied: You do not have permission for this action.',
            ], 403);
        }

        return redirect()->back()->with('error_message', 'Access Denied: You do not have permission for this action.');
    }
}
