<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - ISKCON</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0; background-color:#f4f6f9;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.08);">

    <!-- Header -->
    <tr>
        <td align="center" style="padding:25px; background-color:#0c284d;">
            <img src="{{ $message->embed(public_path('logo/iskcon_logo.png')) }}"
                 alt="ISKCON Logo"
                 style="max-width:160px; height:auto; display:block;">
        </td>
    </tr>

    <!-- Body -->
    <tr>
        <td style="padding:35px 30px; color:#333;">

            <h2 style="margin-top:0; font-size:22px; color:#0c284d;">
                Reset Your Password
            </h2>

            <p style="font-size:15px; line-height:1.6;">
                Hello <strong>{{ $user->full_name ?? 'User' }}</strong>,
            </p>

            <p style="font-size:15px; line-height:1.6;">
                We received a request to reset your password. Click the button below to choose a new password.
            </p>

            <!-- Button -->
            <div style="text-align:center; margin:30px 0;">
                <a href="{{ $resetUrl }}"
                   style="background-color:#B84637; color:#ffffff; padding:12px 28px; text-decoration:none; border-radius:5px; font-size:15px; display:inline-block;">
                   Reset Password
                </a>
            </div>

            <p style="font-size:14px; color:#666;">
                This password reset link will expire in 60 minutes.
            </p>

            <p style="font-size:14px; color:#666;">
                If you did not request this, you can safely ignore this email.
            </p>

            <hr style="border:none; border-top:1px solid #eeeeee; margin:30px 0;">

            <p style="font-size:12px; color:#999;">
                If the button above does not work, copy and paste this link into your browser:
            </p>

            <p style="font-size:12px; word-break:break-all; color:#B84637;">
                {{ $resetUrl }}
            </p>

        </td>
    </tr>

    <!-- Footer -->
    <tr>
        <td align="center" style="padding:20px; background-color:#fafafa; font-size:13px; color:#777;">
            <img src="{{ $message->embed(public_path('logo/iskcon_logo.png')) }}"
                 alt="ISKCON Logo"
                 style="max-width:120px; display:block; margin-bottom:10px;">
            ISKCON Board President<br>
            © {{ date('Y') }} ISKCON. All rights reserved.
        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>
