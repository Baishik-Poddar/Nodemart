<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\StaffPasswordResetRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class StaffPasswordResetNotifier
{
    public function __construct(
        private readonly NodemartMailer $mailer
    ) {}

    public function notifyOperators(StaffPasswordResetRequest $request): void
    {
        $request->loadMissing('admin');

        $recipients = $this->recipientEmails($request);
        if ($recipients->isEmpty()) {
            Log::warning('StaffPasswordResetNotifier: no operator emails for request '.$request->id);

            return;
        }

        $roleLabel = $request->role === 'vendor' ? 'Vendor' : 'Subadmin';
        $inner = view('mails.staff-password-reset-request', [
            'roleLabel' => $roleLabel,
            'staffName' => $request->admin?->name ?? 'Unknown',
            'staffEmail' => $request->email,
            'requestedAt' => $request->created_at?->timezone(config('app.timezone'))->format('M j, Y g:i A') ?? '',
            'dashboardUrl' => url('/admin/home'),
        ])->render();

        $subject = '['.config('app.name', 'Nodemart').'] '.$roleLabel.' password reset request — '.$request->email;
        $html = $this->mailer->renderLayout('Staff password reset request', $inner);

        $this->mailer->sendHtmlToEach($recipients->all(), $subject, $html);
    }

    /**
     * @return Collection<int, string>
     */
    private function recipientEmails(StaffPasswordResetRequest $request): Collection
    {
        $emails = Admin::query()
            ->where('role', 'superadmin')
            ->where('status', 1)
            ->pluck('email');

        if ($request->role === 'vendor') {
            $vendorAwareSubadmins = Admin::query()
                ->where('role', 'subadmin')
                ->where('status', 1)
                ->get()
                ->filter(fn (Admin $a) => $a->hasAnyModuleAccess('vendors'))
                ->pluck('email');

            $emails = $emails->merge($vendorAwareSubadmins);
        }

        return $emails->filter()->unique()->values();
    }
}
