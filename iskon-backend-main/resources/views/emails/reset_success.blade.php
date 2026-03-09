<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Updated - ISKCON</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0; background-color:#f4f6f9;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.08);">

    <!-- Header -->
    <tr>
        <td align="center" style="padding:25px; background-color:#B84637;">
            <h2 style="color:#ffffff; margin:0;">Password Updated Successfully</h2>
        </td>
    </tr>

    <!-- Body -->
    <tr>
        <td style="padding:35px 30px; color:#333;">

            <p style="font-size:15px; line-height:1.6;">
                Hello <strong>{{ $user->full_name ?? 'User' }}</strong>,
            </p>

            <p style="font-size:15px; line-height:1.6;">
                This is a confirmation that your account password has been successfully changed.
            </p>

            <div style="background-color:#f8f9fa; padding:15px; border-left:4px solid #B84637; margin:25px 0;">
                <p style="margin:0; font-size:14px; color:#555;">
                    If you made this change, no further action is required.
                </p>
            </div>

            <p style="font-size:14px; color:#666;">
                If you did <strong>not</strong> perform this action, please contact our support team immediately to secure your account.
            </p>

            <div style="text-align:center; margin:30px 0;">
                <a href="{{ url('/') }}"
                   style="background-color:#B84637; color:#ffffff; padding:12px 28px; text-decoration:none; border-radius:5px; font-size:14px; display:inline-block;">
                   Visit Website
                </a>
            </div>

            <hr style="border:none; border-top:1px solid #eeeeee; margin:30px 0;">

            <p style="font-size:12px; color:#999;">
                This is an automated email. Please do not reply directly to this message.
            </p>

        </td>
    </tr>

    <!-- Footer -->
    <tr>
        <td align="center" style="padding:20px; background-color:#fafafa; font-size:13px; color:#777;">
            © {{ date('Y') }} ISKCON. All rights reserved.
        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>
