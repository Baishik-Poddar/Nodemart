<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                if ($request->routeIs('admin.login')) {
                    return $user->is_admin
                        ? redirect()->route('display_home')
                        : redirect()->route('store.search');
                }

                if ($request->routeIs('mylogin', 'signup')) {
                    return $user->is_admin
                        ? redirect()->route('display_home')
                        : redirect()->route('store.search');
                }

                return redirect()->route('store.search');
            }
        }

        return $next($request);
    }
}
