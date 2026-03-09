<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Welcome Email</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color:#f7f7f7; color:#333;">

  <table align="center" cellpadding="0" cellspacing="0" width="600" style="background:#fff; margin:30px auto; padding:20px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
    <tr>
      <td align="center" style="padding-bottom:20px;">
        <img src="{{url('logo_img.png')}}" alt="SCCHS Logo" style="max-width:180px; height:auto;">
      </td>
    </tr>

    <tr>
      <td>
        <h2 style="color:#0066cc; font-size:22px;">Hello {{ $membership->user->first_name.' '.$membership->user->last_name }},</h2>
        <p style="font-size:15px; line-height:1.6;">Thank you for joining our membership program. We're delighted to have you with us!</p>
      </td>
    </tr>

    <tr>
      <td style="padding-top:15px;">
        <h3 style="color:#444; border-bottom:2px solid #eee; padding-bottom:5px;">Membership Details</h3>
        <p><strong>Plan:</strong> {{ $plan->name }}</p>
        <p><strong>Membership Number:</strong> {{ $membership->membership_number }}</p>
        <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($membership->start_date)->format('M j, Y') }}</p>
        <p><strong>Expire Date:</strong> 
          @if($membership->end_date)
              {{ \Carbon\Carbon::parse($membership->end_date)->format('M j, Y') }}
          @else
              Lifetime
          @endif
        </p>
        <p><strong>Status:</strong> {{ ucfirst($membership->status) }}</p>

        <h4 style="margin-top:15px; color:#444;">Your Login Details</h4>
        <p><strong>Email:</strong> {{ $membership->user->email }}</p>
        <p><strong>Username:</strong> {{ $membership->user->username }}</p>
        <p><strong>Password:</strong> {{ $plainPassword ?? 'Set by you' }}</p>
      </td>
    </tr>

    <tr>
      <td style="padding-top:15px;">
        <h3 style="color:#444; border-bottom:2px solid #eee; padding-bottom:5px;">Payment Details</h3>
        <table width="100%" cellpadding="8" cellspacing="0" style="border:1px solid #ddd; border-radius:5px; font-size:14px;">
          <tr style="background:#f1f1f1;">
            <td><strong>Payment Method</strong></td>
            <td>{{ $paymentInfo->payment_gateway }}</td>
          </tr>
          @if(!empty($paymentInfo->transaction_id) && trim($paymentInfo->transaction_id) != '')
          <tr>
            <td><strong>Transaction ID</strong></td>
            <td>{{ $paymentInfo->transaction_id }}</td>
          </tr>
          @endif

          @if(!empty($paymentInfo->check_number) && trim($paymentInfo->check_number) != '')
          <tr>
            <td><strong>Check Number</strong></td>
            <td>{{ $paymentInfo->check_number }}</td>
          </tr>
          @endif

          @if(!empty($paymentInfo->card_number) && trim($paymentInfo->card_number) != '')
          <tr>
            <td><strong>Card Number</strong></td>
            <td>{{ $paymentInfo->card_number }}</td>
          </tr>
          @endif

          <tr>
            <td><strong>Amount Paid</strong></td>
            <td>$ {{ $paymentInfo->amount }}</td>
          </tr>
        </table>
      </td>
    </tr>

    <tr>
      <td style="padding-top:20px; text-align:center;">
        <p style="font-size:16px; color:#0066cc;">🎉 We’re excited to have you with us 🎉</p>
      </td>
    </tr>

    <tr>
      <td style="padding-top:30px; border-top:1px solid #eee; text-align:left;">
        <p style="margin:0;"><strong>Joan Koechig</strong><br>
        SCCHS Board President</p>
        <p style="margin:5px 0;">Website: <a href="https://scchs.org" style="color:#0066cc; text-decoration:none;">scchs.org</a></p>
        <img src="{{url('Picture1.png')}}" alt="SCCHS Logo" style="max-width:120px; margin-top:10px;">
      </td>
    </tr>
  </table>

</body>
</html>
