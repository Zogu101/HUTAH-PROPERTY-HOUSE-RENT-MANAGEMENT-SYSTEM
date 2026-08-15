{{--
|--------------------------------------------------------------------------
| OTP Email Template
|--------------------------------------------------------------------------
| File: resources/views/emails/otp.blade.php
|
| Used by OtpMail which passes: $otp, $type
|
| CHANGE FROM ORIGINAL:
|   $code    → $otp    (matches the public property in OtpMail)
|   $purpose → $type   (matches the public property in OtpMail)
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Hutah Verification Code</title>
</head>
<body style="margin:0;padding:0;background-color:#f5f5f5;font-family:Arial,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0"
           style="background:#f5f5f5;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0"
                       style="background:#ffffff;border-radius:12px;
                              overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:#e56a00;padding:28px 40px;text-align:center;">
                            <h1 style="color:#ffffff;margin:0;font-size:22px;
                                       font-weight:700;letter-spacing:0.5px;">
                                Hutah
                            </h1>
                            <p style="color:rgba(255,255,255,0.85);margin:6px 0 0;
                                      font-size:13px;">
                                Property & House Rent Management
                            </p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:36px 40px;">

                            <p style="color:#333;font-size:16px;margin:0 0 12px;">
                                Hello,
                            </p>

                            {{-- CHANGE: $purpose → $type --}}
                            @if($type === 'email_verification')
                                <p style="color:#555;font-size:15px;line-height:1.6;margin:0 0 24px;">
                                    Thank you for registering on Hutah. Please use the
                                    verification code below to confirm your email address
                                    and activate your account.
                                </p>
                            @else
                                <p style="color:#555;font-size:15px;line-height:1.6;margin:0 0 24px;">
                                    We received a request to reset your password.
                                    Use the code below to continue. If you did not request
                                    this, please ignore this email.
                                </p>
                            @endif

                            {{-- OTP Code Box --}}
                            <div style="background:#fff8f0;border:2px dashed #e56a00;
                                        border-radius:10px;padding:24px;text-align:center;
                                        margin:0 0 24px;">
                                <p style="color:#888;font-size:12px;margin:0 0 8px;
                                          text-transform:uppercase;letter-spacing:1px;">
                                    Your verification code
                                </p>
                                {{-- CHANGE: $code → $otp --}}
                                <p style="color:#e56a00;font-size:40px;font-weight:700;
                                          letter-spacing:10px;margin:0;font-family:monospace;">
                                    {{ $otp }}
                                </p>
                                <p style="color:#aaa;font-size:12px;margin:10px 0 0;">
                                    This code expires in <strong>60 minutes</strong>
                                </p>
                            </div>

                            <p style="color:#888;font-size:13px;line-height:1.6;margin:0;">
                                If you didn't create an account on Hutah, you can safely
                                ignore this email. Your account will not be activated
                                without the code.
                            </p>

                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#f9f9f9;padding:20px 40px;
                                   border-top:1px solid #eeeeee;text-align:center;">
                            <p style="color:#aaa;font-size:12px;margin:0;">
                                &copy; {{ date('Y') }} Hutah &mdash;
                                Property & House Rent Management Platform
                            </p>
                            <p style="color:#ccc;font-size:11px;margin:6px 0 0;">
                                This is an automated message. Please do not reply.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>