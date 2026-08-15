<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
</head>
<body style="font-family:sans-serif;background:#f5f5f5;padding:30px;">
    <div style="max-width:500px;margin:0 auto;background:#fff;border-radius:8px;padding:30px;">
        <h2 style="color:#1a56db;margin-bottom:5px;">Hutah</h2>
        <hr style="border:none;border-top:2px solid #1a56db;margin-bottom:25px;">
        <p style="color:#666;">Hello {{ $user->name }},</p>
        <h3 style="color:#222;">{{ $title }}</h3>
        <p style="color:#444;line-height:1.6;">{{ $message }}</p>
        @if($url)
            <div style="text-align:center;margin:30px 0;">
                <a href="{{ $url }}"
                   style="background:#1a56db;color:#fff;padding:12px 30px;
                          border-radius:50px;text-decoration:none;font-weight:bold;">
                    {{ $ctaText }}
                </a>
            </div>
        @endif
        <hr style="border:none;border-top:1px solid #eee;margin:25px 0;">
        <p style="color:#999;font-size:12px;text-align:center;">
            &copy; {{ date('Y') }} Hutah — Property & House Rent Management
        </p>
    </div>
</body>
</html>