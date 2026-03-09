<!DOCTYPE html>
<html>
<head>
    <title>Password Reset</title>
</head>
<body>
    <p>Dear {{
    ($user->first_name && $user->last_name)
        ? $user->first_name.' '.$user->last_name
        : ($user->company ?? 'User')
}},</p>

    <p>We received a request to reset the password for your account. If you made this request, please click the button below to set a new password:</p>

    <p><a href="{{ url('/login') }}" style="background-color: #3490dc; color: white; padding: 10px 20px; text-decoration: none;">Reset Password</a></p>

    <p>For security reasons, this link will expire in 24 hours.</p>

    <p>Thank you for being a valued member of our community!</p>
</body>
</html>
