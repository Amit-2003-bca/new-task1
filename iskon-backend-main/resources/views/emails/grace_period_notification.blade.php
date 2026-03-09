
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
<p>
  We’re reaching out to let you know that your annual {{ $plan->name }} Membership (${{$plan->price}}) has expired as of {{ \Carbon\Carbon::parse($membership->end_date)->format('F d, Y') }}.
</p>
    <p>Your membership for the plan has expired on {{ \Carbon\Carbon::parse($membership->end_date)->format('F d, Y') }}.</p>


    <p>You are now in a 30-day grace period, during which you can still renew your membership and retain all of your member benefits. If your renewal is not completed within this grace period, your membership will lapse, and you will no longer have access to SCCHS member benefits, including event access, publications, and historical resources.</p>

    <p>You can renew your membership using any of the following methods:</p>
    <p>Online: Visit scchs.org to renew via credit card.</p>
    <p>Phone: Call our office at (636) 946-9828 during business hours (10am–3pm, Monday, Wednesday, and Friday).</p>
    <p>Mail: Send a check payable to SCCHS at:</p>
    <p>St. Charles County Historical Society</p>
    <p>101 S. Main Street, St. Charles, MO 63301</p>
    <p>We truly value your support. Your membership helps sustain our programs and efforts to preserve and celebrate our shared local history. As a 501(c)(3) non-profit organization, your dues are also tax-deductible to the extent allowed by law.</p>
    <p>Looking to do even more? Consider upgrading to a higher membership tier or inviting a friend or family member to join! View membership benefit levels here (Update this link with your actual benefits page URL.)</p>
    <p>Please make sure your contact details (name, phone, email, mailing address) are up to date when renewing.</p>
    <p>We hope to welcome you back soon and see you at our upcoming events and programs!</p>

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
