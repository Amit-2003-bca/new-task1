
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Welcome Email</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
  
     <div style="margin-bottom: 20px;">
      <img src="https://admin.scchs.co.in/logo_img.png" alt="SCCHS Logo" style="max-width: 180px; height: auto; display: block;">
    </div>
    
    <p>Dear {{
    ($membership->user->first_name && $membership->user->last_name)
        ? $membership->user->first_name.' '.$membership->user->last_name
        : ($membership->user->company ?? 'Member')
}},</p>
    <p>
        It is with great pleasure that we welcome you back to the St. Charles County Historical Society. Your annual {{ $plan->name }} (${{$paymentInfo->amount}}) Membership helps to support the ongoing programs of the Society and to ensure the preservation and appreciation of our local history. The Society is a 501(c)(3) non-profit organization, and your membership dues are tax-deductible to the full extent allowed by law.
    </p>

    <p>Your renewed membership will be active from {{ \Carbon\Carbon::parse($membership->start_date)->format('M j, Y') }} through {{ \Carbon\Carbon::parse($membership->end_date)->format('M j, Y') }}. </p>

    <p>To review your membership benefits, visit the membership benefits page on<a href="https://scchs.org" style="color: #0066cc;"> our website</a> </p>

    <p>We hope to see you at our upcoming events:</p>
    <ul>
      <li><strong>General Membership Quarterly Luncheon Meetings</strong>, featuring rotating guest speakers after the business portion of the meeting – held the fourth Saturday of January, April, July, and October</li>
      <li><strong>Focus on Genealogy Series</strong>, featuring guest speakers – held the third Tuesday of March, May, September, and November</li>
      <li><strong>Other rotating events, tours, and workshops</strong> – keep an eye out for exciting upcoming events in our Newsletters, e-blasts, and <a href="https://scchs.org" style="color: #0066cc;">event page on our website</a>! </li>
    </ul>
    <p>If you would like to get more involved with SCCHS, check out our  <a href="https://scchs.org" style="color: #0066cc;"> website page</a> that lists upcoming opportunities to get involved! </p>
    <p>Thank you for your continued membership with SCCHS!</p>
    <p style="margin-top: 30px;">Sincerely,</p>
    <div style="margin-bottom: 20px;">
      <img src="https://admin.scchs.co.in/Picture1.png" alt="SCCHS Logo" style="max-width: 180px; height: auto; display: block;">
    </div>
    <p>
      <strong>Joan Koechig</strong><br>
      SCCHS Board President<br>
      Website: <a href="https://scchs.org" style="color: #0066cc;">scchs.org</a>
    </p>

  
</body>
</html>
