<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        if ($request->routeIs($this->adminRouteNames())) {
            return route('admin.login');
        }

        return route('mylogin');
    }

    /**
     * @return array<int, string>
     */
    private function adminRouteNames(): array
    {
        return [
            'display_home',
            'addcat',
            'list-cat',
            'editcat',
            'insertcat',
            'updcat',
            'delcat',
            'products.index',
            'products.create',
            'products.store',
            'products.edit',
            'products.update',
            'products.destroy',
        ];
    }
}
