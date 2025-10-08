@component('mail::message')
# Order Confirmed! 🎉

Hello **{{ $order->user->name }}**,

Thank you for your order! We've received your order **#{{ $order->id }}** and we're getting it ready for you.

@component('mail::panel')
**Order Number:** #{{ $order->id }}  
**Order Date:** {{ $order->created_at->format('M d, Y') }}  
**Status:** Processing
@endcomponent

## Order Details

@component('mail::table')
| Product | Quantity | Price |
|:--------|:--------:|------:|
@foreach($order->items as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | ₹{{ number_format($item->price, 2) }} |
@endforeach
|  |  |  |
| **Subtotal** | | **₹{{ number_format($order->subtotal ?? $order->total_amount, 2) }}** |
@if(isset($order->shipping_cost) && $order->shipping_cost > 0)
| **Shipping** | | **₹{{ number_format($order->shipping_cost, 2) }}** |
@endif
@if(isset($order->tax) && $order->tax > 0)
| **Tax** | | **₹{{ number_format($order->tax, 2) }}** |
@endif
| **Total** | | **₹{{ number_format($order->total_amount, 2) }}** |
@endcomponent

@if(isset($order->shipping_address))
## Shipping Address

{{ $order->shipping_address->full_name }}  
{{ $order->shipping_address->address_line_1 }}  
@if($order->shipping_address->address_line_2)
{{ $order->shipping_address->address_line_2 }}  
@endif
{{ $order->shipping_address->city }}, {{ $order->shipping_address->state }} {{ $order->shipping_address->postal_code }}  
{{ $order->shipping_address->country }}
@endif


---

**Need Help?**  
Our support team is here to assist you with any questions about your order.

@component('mail::subcopy')
You're receiving this email because you placed an order on {{ config('app.name') }}. If you have any concerns, please contact us at {{ config('mail.from.address') }}.
@endcomponent

Best regards,  
**The {{ config('app.name') }} Team**
@endcomponent