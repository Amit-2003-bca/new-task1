

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Welcome Email</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
  
     <div style="margin-bottom: 20px;">
      <img src="{{url('logo_img.png')}}" alt="SCCHS Logo" style="max-width: 180px; height: auto; display: block;">
    </div>
    <p>Dear {{ $user->first_name ?? 'User' }},</p> 
<p>This is to inform you that your email address has been successfully updated in our system.</p>

    <p>If you did not request this change, please contact our support team immediately. Call Us (636) 946-9828</p>
    

    <p style="margin-top: 30px;">Sincerely,</p>
    <div style="margin-bottom: 20px;">
      <img src="{{url('Picture1.png')}}" alt="SCCHS Logo" style="max-width: 180px; height: auto; display: block;">
    </div>
    <p>
      <strong>Joan Koechig</strong><br>
      SCCHS Board President<br>
      Website: <a href="https://scchs.org" style="color: #0066cc;">scchs.org</a>
    </p>

  
</body>
</html>
