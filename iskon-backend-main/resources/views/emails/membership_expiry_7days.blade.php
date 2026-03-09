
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
    
     <p>Dear {{
    ($user->first_name && $user->last_name)
        ? $user->first_name.' '.$user->last_name
        : ($user->company ?? 'Member')
}},</p>   
    <p>This email is to notify you that your annual <strong>{{ $plan->name }}</strong> (${{ number_format($plan->price, 2) }}) Membership expires in 7 days on <strong>{{ \Carbon\Carbon::parse($membership->end_date)->format('F d, Y') }}</strong>, and you must renew your membership before then to continue receiving membership benefits after that date.</p>

    <p>You may renew your membership via credit card at any time online at <a href="https://scchs.org" style="color: #0066cc;">scchs.org</a>, or by calling our office at (636)946-9828 during business hours (we are open 10am-3pm Mondays, Wednesdays, and Fridays). You may also mail a check to the St. Charles County Historical Society at 101 S. Main Street, St. Charles, MO 63301. Please make all checks payable to SCCHS.</p>

    <p>We would greatly appreciate your continued membership support, as your annual membership helps to support the ongoing programs of the Society and to ensure the preservation and appreciation of our local history. The Society is a 501(c)(3) non-profit organization, and your membership dues are tax-deductible to the full extent allowed by law. </p>

    <p>If you are looking for ways to further support SCCHS, you could consider moving upward to a higher membership tier or recruiting a new friend or family member to join with you. To review the membership benefits at each level, visit the <a href="https://scchs.org" style="color: #0066cc;">membership benefits page on our website.</a> </p>


    <p>In the renewal process, please be sure to update us of any changes in your name, phone number, email address, mailing address, or any other contact information. </p>

    
    <p>We appreciate your membership this past year, and we hope to continue seeing you at upcoming events and programs! </p>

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
