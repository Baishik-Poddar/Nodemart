<p style="margin:0 0 16px;">Hello,</p>
<p style="margin:0 0 16px;">We received a request to reset the password for your {{ config('app.name', 'Nodemart') }} account.</p>
<p style="margin:0 0 20px;">Click the button below to choose a new password. This link is valid for a limited time and can only be used once.</p>
<p style="margin:0 0 24px;">
    <a href="{{ $resetUrl }}" style="display:inline-block;background:#1a56db;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600;">Reset password</a>
</p>
<p style="margin:0 0 12px;font-size:13px;color:#6b7280;">If the button does not work, copy and paste this link into your browser:</p>
<p style="margin:0;font-size:12px;word-break:break-all;color:#1a56db;">{{ $resetUrl }}</p>
<p style="margin:24px 0 0;font-size:14px;color:#6b7280;">If you did not request a password reset, you can safely ignore this email.</p>
