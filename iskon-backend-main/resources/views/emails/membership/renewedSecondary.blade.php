<!DOCTYPE html>
<html>
<head>
    <title>Membership Renewal Confirmation</title>
</head>
<body>
    <h2>Dear  {{ $childMembership->user->prefix.' '.$childMembership->user->first_name.' '.$childMembership->user->last_name }},</h2>
    <p>Welcome to St. Charles County Historical Society!</p>
    <p>Thank you for Renew the <strong>{{ $plan->name }}</strong> plan.</p>
    <p>Your membership is valid from <strong>{{ \Carbon\Carbon::parse($childMembership->start_date)->format('M j, Y') }}</strong>
        to <strong>{{ \Carbon\Carbon::parse($childMembership->end_date)->format('M j, Y') }}</strong>.</p>

    <p>You now have full access to all the benefits and resources available to our members. We’re thrilled to have you as part of our growing community!</p>
    <p>If you have any questions or need assistance, please don’t hesitate to contact our support team.</p>
    <p>Thank you again for your support.</p>
    <p>Warm regards<br>The SCCHS Team</p>
</body>
</html>
