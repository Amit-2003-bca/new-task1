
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
    ($membership->user->first_name && $membership->user->last_name)
        ? $membership->user->first_name.' '.$membership->user->last_name
        : ($membership->user->company ?? 'Member')
}},</p>

    <p>Thank you for joining the St. Charles County Historical Society at the <strong>{{ $plan->name }}</strong> Membership level (<strong>${{$paymentInfo->amount}}</strong> annually)! This membership will be active from <strong>{{ \Carbon\Carbon::parse($membership->start_date)->format('M j, Y') }}</strong> through <strong>{{ \Carbon\Carbon::parse($membership->end_date)->format('M j, Y') }}</strong>.</p>

    <p>Your membership dues help to support the ongoing programs of the Society and to ensure the preservation and appreciation of our local history. The Society is a 501(c)(3) non-profit organization, and your membership dues are tax-deductible to the full extent allowed by law.</p>

    <p>Your membership dues also unlock the following benefits: free research at the archives and online, a 10% store discount, and a subscription to our quarterly publications. Plus, find additional benefits for our Business Members and our sponsor-level membership tiers (Blanchette, DuSable, Boone, and McNair tiers) on <a href="https://scchs.org" style="color: #0066cc;">our website</a> </p>
    <p>If you would like to claim your new member welcome gift, please visit the archives at 101 S. Main Street to pick up your gift! </p>
    <p>We would like to invite you to mark your calendars for our upcoming events:</p>
    <ul>
      <li><strong>General Membership Quarterly Luncheon Meetings</strong>, featuring rotating guest speakers after the business portion of the meeting – held the fourth Saturday of January, April, July, and October</li>
      <li><strong>Focus on Genealogy Series</strong>, featuring guest speakers – held the third Tuesday of March, May, September, and November</li>
      <li><strong>Other rotating events, tours, and workshops</strong> – keep an eye out for exciting upcoming events in our Newsletters, e-blasts, and website posts! </li>
    </ul>
    <p>We look forward to seeing you at our upcoming programs and events. Welcome to SCCHS!</p>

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
