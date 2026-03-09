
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

    <p>Thank you for your purchase of @foreach($order->orderItems as $item){{$item->product->product_name}}@endforeach on {{ \Carbon\Carbon::parse($order->created_at)->format('M j, Y') }} from the St. Charles County Historical Society store. Your store purchases help ensure the preservation and appreciation of our local history. </p>

    <p><strong>Receipt Details:</strong></p>
    <p>Purchased on: {{ \Carbon\Carbon::parse($order->created_at)->format('M j, Y') }}</p>
     @foreach($order->orderItems as $item)
      <p>
        {{ $item->product->product_name ?? 'Product Name Missing' }} ………………… ${{ $item->total_price }}
      </p>
    @endforeach
    {{-- <p>{{ $order->orderItems->product->product_name }}………………{{$order->sale_price}}</p> --}}
    <p>Shipping Cost……………….${{$order->shipping_cost}}</p>
    <p>________________________________________</p>
    <p>Total (USD)……………………${{$order->order_amount}}</p>
    <p>________________________________________</p>
    <p><strong>Payment:</strong></p>
    <p>Amount Paid (USD)…………${{$order->order_amount}}</p>

   
     
</body>
</html>
