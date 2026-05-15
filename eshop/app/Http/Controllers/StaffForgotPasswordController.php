<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\StaffPasswordResetRequest;
use App\Services\StaffPasswordResetNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffForgotPasswordController extends Controller
{
    public function showSubadmin(): View
    {
        return view('admin.staff-forgot-password', [
            'role' => 'subadmin',
            'title' => 'Subadmin — forgot password',
            'formAction' => route('subadmin.forgot_password.submit'),
        ]);
    }

    public function submitSubadmin(Request $request, StaffPasswordResetNotifier $notifier): RedirectResponse
    {
        return $this->submit($request, 'subadmin', $notifier);
    }

    public function showVendor(): View
    {
        return view('admin.staff-forgot-password', [
            'role' => 'vendor',
            'title' => 'Vendor — forgot password',
            'formAction' => route('vendor.forgot_password.submit'),
        ]);
    }

    public function submitVendor(Request $request, StaffPasswordResetNotifier $notifier): RedirectResponse
    {
        return $this->submit($request, 'vendor', $notifier);
    }

    private function submit(Request $request, string $role, StaffPasswordResetNotifier $notifier): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $admin = Admin::query()
            ->where('email', $request->input('email'))
            ->where('role', $role)
            ->where('status', 1)
            ->first();

        if ($admin) {
            $hasOpen = StaffPasswordResetRequest::query()
                ->where('admin_id', $admin->id)
                ->where('status', 'pending')
                ->where('created_at', '>', now()->subDay())
                ->exists();

            if (! $hasOpen) {
                $record = StaffPasswordResetRequest::create([
                    'admin_id' => $admin->id,
                    'email' => $admin->email,
                    'role' => $role,
                    'status' => 'pending',
                ]);

                try {
                    $notifier->notifyOperators($record);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Staff forgot-password notify failed: '.$e->getMessage());
                }
            }
        }

        return back()->with('status', 'If an account matches that email, your request has been recorded. An administrator will assist you.');
    }
}
