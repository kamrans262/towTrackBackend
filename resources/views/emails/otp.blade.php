<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TowTrackWhiz verification code</title>
</head>
<body style="margin:0;background:#f5fbfb;color:#102c3e;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:560px;margin:32px auto;padding:0 18px;">
        <div style="background:#ffffff;border:1px solid #d9e9e8;border-radius:18px;overflow:hidden;">
            <div style="padding:24px;text-align:center;background:#0ad1db;">
                <strong style="font-size:24px;color:#102c3e;">TowTrack<span style="color:#ffffff;">Whiz</span></strong>
            </div>
            <div style="padding:32px 28px;text-align:center;">
                <h1 style="margin:0 0 12px;font-size:24px;color:#102c3e;">Your verification code</h1>
                <p style="margin:0 0 24px;color:#667085;font-size:16px;line-height:1.5;">
                    Use this code to {{ $data['purpose'] ?? 'continue' }}.
                </p>
                <div style="display:inline-block;padding:14px 24px;border-radius:12px;background:#e9faf8;color:#102c3e;font-size:32px;font-weight:700;letter-spacing:8px;">
                    {{ $data['code'] ?? '' }}
                </div>
                <p style="margin:24px 0 0;color:#667085;font-size:14px;line-height:1.5;">
                    This code expires in 10 minutes. If you did not request it, you can safely ignore this email.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
