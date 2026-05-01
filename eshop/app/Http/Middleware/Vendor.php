<?php

namespace App\Http\Middleware;

use App\Models\VendorProfile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Vendor
{
    /**
     * Allow only approved vendor-role admin accounts.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login');
        }

        $admin = Auth::guard('admin')->user()->loadMissing('vendorProfile');

        if (!$admin->isVendor()) {
            abort(403, 'Vendor access only.');
        }

        if (!$admin->isApprovedVendor()) {
            abort(403, 'Vendor account not approved.');
        }

        $profileStatus = (int) $admin->isActive();
        if (!$admin->vendorProfile) {
            VendorProfile::query()->create([
                'admin_id' => $admin->id,
                'status' => $profileStatus,
            ]);
        } elseif ((int) $admin->vendorProfile->status !== $profileStatus) {
            $admin->vendorProfile->update(['status' => $profileStatus]);
        }

        return $next($request);
    }
}

