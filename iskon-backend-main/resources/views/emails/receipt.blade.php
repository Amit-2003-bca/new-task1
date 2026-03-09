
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
    <p>Dear {{ $donation->first_name.' '.$donation->last_name }},</p>

    <p>Thank you so much for your generous donation of ${{ number_format($donation->paid_amount, 2) }} on {{ $donation->paid_date->format('M, d, Y') }} to the St. Charles County Historical Society. </p>

    <p>Your contribution will help ensure the preservation and appreciation of our local history. Additionally, your donation will help our organization and archives stay accessible to modern audiences. </p>

    <p>The Society is a 501(c)(3) non-profit organization, so your donation is tax-deductible to the full extent allowed by law.</p>

    
    <p>Thank you again for your thoughtful gift to SCCHS. We are so grateful for your support!</p>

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
