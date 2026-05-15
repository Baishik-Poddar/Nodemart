<p style="margin:0 0 16px;">Hello,</p>
<p style="margin:0 0 16px;">A <strong>{{ $roleLabel }}</strong> has requested a password reset via the forgot-password form.</p>

<table role="presentation" cellspacing="0" cellpadding="8" style="margin:16px 0;font-size:14px;border:1px solid #e5e7eb;border-radius:6px;">
    <tr><td style="font-weight:600;width:140px;">Name</td><td>{{ $staffName }}</td></tr>
    <tr><td style="font-weight:600;">Email</td><td>{{ $staffEmail }}</td></tr>
    <tr><td style="font-weight:600;">Role</td><td>{{ $roleLabel }}</td></tr>
    <tr><td style="font-weight:600;">Requested</td><td>{{ $requestedAt }}</td></tr>
</table>

<p style="margin:0 0 16px;">Please sign in to the admin dashboard, locate this request under <strong>Password reset requests</strong>, set a new password for the account (via Subadmin / Vendor management as applicable), then mark the request as completed.</p>
<p style="margin:0;">
    <a href="{{ $dashboardUrl }}" style="display:inline-block;background:#1a56db;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600;">Open dashboard</a>
</p>
