<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f8;font-family:Segoe UI,Roboto,Helvetica,Arial,sans-serif;color:#333333;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f8;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.08);">
                    <tr>
                        <td style="background:#1a56db;padding:20px 24px;">
                            <p style="margin:0;font-size:20px;font-weight:700;color:#ffffff;">{{ config('app.name', 'Nodemart') }}</p>
                            <p style="margin:6px 0 0;font-size:13px;color:#dbe7ff;">{{ $title }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 24px 32px;font-size:15px;line-height:1.55;">
                            {!! $slot !!}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 24px;background:#f8fafc;border-top:1px solid #e5e7eb;font-size:12px;color:#6b7280;">
                            <p style="margin:0;">This message was sent by {{ config('app.name', 'Nodemart') }}. Please do not reply to automated emails unless instructed.</p>
                            <p style="margin:8px 0 0;">&copy; {{ date('Y') }} {{ config('app.name', 'Nodemart') }}. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
