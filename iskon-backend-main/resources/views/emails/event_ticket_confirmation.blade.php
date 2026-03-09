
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
    ($order->user->first_name && $order->user->last_name)
        ? $order->user->first_name.' '.$order->user->last_name
        : ($order->user->company ?? 'Customer')
}},</p>
    <p>You have successfully registered for {{ $order->qty }} tickets to {{ $order->event->title }} taking place on
       @if($order->event->single_day == 1)
 {{ \Carbon\Carbon::parse($order->event->date)->format('M, j, Y') }}
   @else
  {{ \Carbon\Carbon::parse($order->event->start_date)->format('M, j, Y') }} To {{ \Carbon\Carbon::parse($order->event->end_date)->format('M, j, Y') }}
   @endif. </p>

   <p><strong>Event Details:</strong></p>
   <p>{{ $order->event->title }}</p>
   @if($order->event->single_day == 1)
   <p>{{ \Carbon\Carbon::parse($order->event->date)->format('M, j, Y') }}</p>
   @else
   <p>{{ \Carbon\Carbon::parse($order->event->start_date)->format('M, j, Y') }} To {{ \Carbon\Carbon::parse($order->event->end_date)->format('M, j, Y') }}</p>
   @endif
   @if($order->event->all_day == 0)
   <p>{{$order->event->start_time}} to {{$order->event->end_time}}</p>
   @endif
   <p>{{$order->event->location}}</p>
   <br>

   <p><strong>Registration Receipt:</strong></p>
   <p>Purchased On: {{ \Carbon\Carbon::parse($order->purchased_at)->format('M, j, Y') }}</p>
   <p>{{ $order->event->title }}………………{{$order->ticket_price}} x {{$order->qty}} Tickets</p>
   <p>________________________________________</p>
   <p>Total (USD)……………………${{ $order->amount }}</p>
   <p>________________________________________</p>
   <p><strong>Payment</strong></p>
   <p>Amount Paid (USD)…………${{ $order->amount }}</p>

  
</body>
</html>
