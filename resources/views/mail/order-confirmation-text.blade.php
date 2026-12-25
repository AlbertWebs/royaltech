Hi {!! $firstName !!},

We’ve received your RoyalTech order #{{ $order['id'] }}. Payment is pending. We haven’t charged you.
Our team will contact you to arrange payment and delivery. You don’t need to order again.

@foreach ($order['items'] as $item)
{!! $item['name'] !!} · {{ $item['quantity'] }} × KES {{ number_format($item['price'], 2) }} = KES {{ number_format($item['price'] * $item['quantity'], 2) }}
@endforeach

Subtotal   KES {{ number_format($order['totals']['subtotal'], 2) }}
Shipping   KES {{ number_format($order['totals']['shipping'], 2) }}
Amount due KES {{ number_format($order['totals']['total'], 2) }}

Questions or changes? Reply to this email or chat with us on WhatsApp.
{!! $whatsapp !!}

Thank you for choosing RoyalTech Computers Limited.
