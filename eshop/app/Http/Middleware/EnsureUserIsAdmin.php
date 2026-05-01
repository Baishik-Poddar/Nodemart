<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user->is_admin) {
            return redirect()
                ->route('store.home')
                ->with(
                    'info',
                    'The dashboard is for staff only. You are signed in as a customer — use Log out, then sign in at Admin login (or open /admin/login).'
                );
        }

        return $next($request);
    }
}
