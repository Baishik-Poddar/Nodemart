<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check())
        {
            return redirect('/admin/login');
        }

        $admin = Auth::guard('admin')->user();
        if (
            $admin->isVendor()
            && ($request->is('admin*') || $request->is('subadmins*'))
        ) {
            abort(403, 'Vendors are not allowed to access admin or subadmin management areas.');
        }

        return $next($request);
    }
}
