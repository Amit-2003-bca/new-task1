<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    
	
	<div style="margin-bottom: 20px;">
    <img src="{{url('logo_img.png')}}" alt="SCCHS Logo" style="max-width: 180px; height: auto; display: block;">
  </div>

  <p>Dear {{ $user->prefix.' '.$user->first_name.' '.$user->last_name }},</p>

  <p>Thank you for signing up on the <strong>St. Charles County Historical Society (SCCHS)</strong> website. We're thrilled to welcome you!</p>

  <p>Your account has been created successfully. You can now log in and explore our resources, stay updated on events, access historical archives, and connect with fellow history enthusiasts.</p>

  <p>If you have any questions or need help getting started, feel free to contact us at <a href="mailto:contact@scchs.org" style="color: #0066cc;">contact@scchs.org</a> or call us at (636) 946-9828. We’re available from 10am–3pm on Mondays, Wednesdays, and Fridays.</p>

  <p>We're glad to have you with us and hope you enjoy exploring the history of St. Charles County!</p>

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
