<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invitation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background-color:#f4f6fb;font-family:Arial,Helvetica,sans-serif;color:#111827;">
<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f4f6fb;padding:24px 0;">
    <tr>
        <td align="center">
            <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="width:600px;max-width:92%;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 10px 30px rgba(17,24,39,0.08);">
                <tr>
                    <td style="padding:24px 28px;background:linear-gradient(90deg,#0ea5e9,#22c55e);color:#ffffff;">
                        <div style="font-size:14px;letter-spacing:1px;text-transform:uppercase;opacity:0.9;">EasyColoc</div>
                        <div style="font-size:22px;font-weight:700;margin-top:6px;">You're invited</div>
                        <div style="font-size:14px;margin-top:4px;opacity:0.9;">
                            Join your colocation and start managing shared expenses
                        </div>
                    </td>
                </tr>

                <tr>
                    <td style="padding:28px;">
                        <p style="margin:0 0 14px 0;font-size:15px;line-height:1.6;color:#374151;">
                            Hello,
                        </p>

                        <p style="margin:0 0 14px 0;font-size:15px;line-height:1.6;color:#374151;">
                            <strong>{{ $inviterName ?? 'A member' }}</strong> invited you to join
                            <strong>{{ $colocationName ?? 'a colocation' }}</strong>.
                        </p>

                        <p style="margin:0 0 18px 0;font-size:15px;line-height:1.6;color:#374151;">
                            Click the button below to accept invitation and get started.
                        </p>

                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 auto 18px auto;">
                            <tr>
                                <td align="center" bgcolor="#0ea5e9" style="border-radius:8px;">
                                    <a href="{{ $url }}" style="display:inline-block;padding:12px 22px;color:#ffffff;text-decoration:none;font-weight:600;font-size:15px;">
                                        Accept Invitation
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <p style="margin:0;font-size:13px;line-height:1.6;color:#6b7280;">
                            If the button doesn’t work, copy and paste this link:
                            <br>
                            <a href="{{ $url }}" style="color:#2563eb;word-break:break-all;">{{ $url }}</a>
                        </p>
                    </td>
                </tr>

                <tr>
                    <td style="padding:18px 28px;background:#f9fafb;color:#9ca3af;font-size:12px;text-align:center;">
                        If you didn’t expect this invitation, you can safely ignore this email.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
