<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffPasswordResetRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffPasswordResetRequestController extends Controller
{
    public function complete(StaffPasswordResetRequest $staffPasswordResetRequest): RedirectResponse
    {
        $this->authorizeAction($staffPasswordResetRequest);

        $staffPasswordResetRequest->update([
            'status' => 'completed',
            'resolved_at' => now(),
            'resolved_by_admin_id' => Auth::guard('admin')->id(),
        ]);

        return back()->with('success_message', 'Request marked as completed.');
    }

    public function dismiss(Request $request, StaffPasswordResetRequest $staffPasswordResetRequest): RedirectResponse
    {
        $this->authorizeAction($staffPasswordResetRequest);

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $staffPasswordResetRequest->update([
            'status' => 'dismissed',
            'admin_note' => $validated['admin_note'] ?? null,
            'resolved_at' => now(),
            'resolved_by_admin_id' => Auth::guard('admin')->id(),
        ]);

        return back()->with('success_message', 'Request dismissed.');
    }

    private function authorizeAction(StaffPasswordResetRequest $staffPasswordResetRequest): void
    {
        abort_unless($staffPasswordResetRequest->status === 'pending', 404);

        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 403);

        if ($staffPasswordResetRequest->role === 'subadmin') {
            abort_unless($admin->isSuperadmin(), 403);

            return;
        }

        if ($staffPasswordResetRequest->role === 'vendor') {
            abort_unless($admin->isSuperadmin() || $admin->hasAnyModuleAccess('vendors'), 403);

            return;
        }

        abort(403);
    }
}
