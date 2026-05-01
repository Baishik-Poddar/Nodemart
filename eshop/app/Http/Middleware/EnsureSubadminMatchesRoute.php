<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubadminMatchesRoute
{
    public function handle(Request $request, Closure $next, string $routeKey = 'subadminId'): Response
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin || ($admin->role ?? null) !== 'subadmin') {
            abort(403, 'Subadmin access only.');
        }

        $pathSubadminId = (int) $request->route($routeKey);
        if ($pathSubadminId !== (int) $admin->id) {
            abort(403, 'Unauthorized subadmin route access.');
        }

        return $next($request);
    }
}
