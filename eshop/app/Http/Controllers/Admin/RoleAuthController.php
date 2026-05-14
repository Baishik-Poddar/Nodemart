<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminLoginRequest;
use App\Http\Requests\Admin\SubadminLoginRequest;
use App\Http\Requests\Admin\VendorLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RoleAuthController extends Controller
{
    public function showAdminLogin(): View|RedirectResponse
    {
        return $this->showLogin('superadmin', 'admin.login.post', 'Admin Login');
    }

    public function loginAdmin(AdminLoginRequest $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request->validated(), 'superadmin');
    }

    public function showSubadminLogin(): View|RedirectResponse
    {
        return $this->showLogin('subadmin', 'subadmin.login.post', 'Subadmin Login');
    }

    public function loginSubadmin(SubadminLoginRequest $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request->validated(), 'subadmin');
    }

    public function showVendorLogin(): View|RedirectResponse
    {
        return $this->showLogin('vendor', 'vendor.login.post', 'Vendor Login');
    }

    public function loginVendor(VendorLoginRequest $request): RedirectResponse
    {
        return $this->attemptRoleLogin($request->validated(), 'vendor');
    }

    private function showLogin(string $role, string $actionRoute, string $title): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('store.search');
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->to($this->authenticatedAdminDashboardUrl());
        }

        [$rememberEmailCookie, $rememberPasswordCookie, $rememberFlagCookie] = $this->rememberCookieNames($role);

        return view('admin.login', [
            'loginActionRoute' => $actionRoute,
            'loginTitle' => $title,
            'rememberCookies' => true,
            'rememberedEmail' => request()->cookie($rememberEmailCookie, ''),
            'rememberedPassword' => request()->cookie($rememberPasswordCookie, ''),
            'rememberChecked' => request()->cookie($rememberFlagCookie) === '1',
            'role' => $role,
        ]);
    }

    private function attemptRoleLogin(array $credentials, string $expectedRole): RedirectResponse
    {
        $remember = (bool) ($credentials['remember'] ?? false);

        if (!Auth::guard('admin')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'status' => 1,
            'role' => $expectedRole,
        ], $remember)) {
            return back()->withInput($credentials)->with('msg', 'Invalid Email or Password');
        }

        $response = redirect()->to($this->authenticatedAdminDashboardUrl());
        return $this->attachRememberCookies($response, $expectedRole, $credentials['email'], $credentials['password'], $remember);
    }

    private function authenticatedAdminDashboardUrl(): string
    {
        $role = (string) (Auth::guard('admin')->user()->role ?? '');

        return $this->dashboardUrl($role);
    }

    private function dashboardUrl(string $role): string
    {
        return match ($role) {
            'vendor' => url('/vendor/dashboard'),
            'subadmin' => url('/subadmin/dashboard'),
            default => url('/admin/dashboard'),
        };
    }

    private function rememberCookieNames(string $role): array
    {
        return [
            "remember_login_{$role}_email",
            "remember_login_{$role}_password",
            "remember_login_{$role}_flag",
        ];
    }

    private function attachRememberCookies(RedirectResponse $response, string $role, string $email, string $password, bool $remember): RedirectResponse
    {
        [$emailCookie, $passwordCookie, $flagCookie] = $this->rememberCookieNames($role);
        $minutes = 60 * 24 * 5;

        if ($remember) {
            $response->withCookie(cookie($emailCookie, $email, $minutes, null, null, false, true, false, 'Lax'));
            $response->withCookie(cookie($passwordCookie, $password, $minutes, null, null, false, true, false, 'Lax'));
            $response->withCookie(cookie($flagCookie, '1', $minutes, null, null, false, true, false, 'Lax'));
            return $response;
        }

        $response->withCookie(Cookie::forget($emailCookie));
        $response->withCookie(Cookie::forget($passwordCookie));
        $response->withCookie(Cookie::forget($flagCookie));
        return $response;
    }
}
