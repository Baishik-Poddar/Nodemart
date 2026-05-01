<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperadmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect('/admin/login');
        }

        if ($admin->role === 'superadmin') {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => false,
                'message' => 'Access Denied: Superadmin only area.',
            ], 403);
        }

        return redirect()->back()->with('error_message', 'Access Denied: Superadmin only area.');
    }
}
