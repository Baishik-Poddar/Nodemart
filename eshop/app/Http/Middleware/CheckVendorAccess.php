<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckVendorAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect('/admin/login');
        }

        if ($admin->isSuperadmin() || $admin->hasPermission('vendors', 'full')) {
            return $next($request);
        }

        abort(403, 'Access Denied: Full access required for vendor management.');
    }
}
