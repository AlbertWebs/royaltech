<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RoyalTech order #{{ $order['id'] }} received</title>
    <style>
        @media only screen and (max-width: 520px) {
            .outer { padding: 10px !important }
            .pad { padding-left: 18px !important; padding-right: 18px !important }
            h1 { font-size: 26px !important }
            .money { font-size: 14px !important }
        }
    </style>
</head>
<body style="margin:0;background:#eff4f9;color:#192f56;font-family:Arial,Helvetica,sans-serif">
<div style="display:none;max-height:0;overflow:hidden">Payment is pending. We’ll contact you to arrange payment and delivery.</div>
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#eff4f9">
<tr><td align="center" class="outer" style="padding:32px 12px">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="max-width:600px;border-radius:18px;overflow:hidden;text-align:left">
        <tr><td class="pad" style="padding:16px 36px">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
                <td><a href="{{ url('/') }}"><img src="{{ asset('uploads/logo-theme.png') }}" alt="RoyalTech" width="102" style="display:block;border:0;color:#192f56"></a></td>
                <td align="right" style="font-size:14px;color:#53647b">Order <strong style="color:#192f56">#{{ $order['id'] }}</strong></td>
            </tr></table>
        </td></tr>
        <tr><td class="pad" bgcolor="#192f56" style="padding:30px 36px;color:white">
            <div style="font-size:12px;letter-spacing:2px;font-weight:bold;color:#76f1df">&#10003; &nbsp; ORDER RECEIVED</div>
            <h1 style="font-size:32px;line-height:1.2;letter-spacing:-0.8px;margin:14px 0 10px;overflow-wrap:anywhere">Thank you, {{ $firstName }}!</h1>
            <p style="margin:0;color:#e2ebf7;font-size:16px;line-height:25px">We’ve saved your order. Our team will contact you to arrange payment and delivery. You don’t need to order again.</p>
        </td></tr>
        <tr><td class="pad" style="padding:28px 36px 24px">
            <h2 style="font-size:20px;margin:0 0 6px">Your order</h2>
            <table width="100%" cellpadding="0" cellspacing="0" style="color:#192f56;font-size:15px;line-height:22px">
                @foreach ($order['items'] as $item)
                    <tr>
                        <th scope="row" align="left" style="padding:16px 10px 16px 0;border-bottom:1px solid #dfe7ef;overflow-wrap:anywhere">
                            {{ $item['name'] }}<br>
                            <span style="font-weight:normal;color:#53647b;font-size:14px">{{ $item['quantity'] }} × KES {{ number_format($item['price'], 2) }}</span>
                        </th>
                        <td align="right" valign="top" class="money" style="padding:16px 0;white-space:nowrap;border-bottom:1px solid #dfe7ef;font-weight:bold">KES {{ number_format($item['quantity'] * $item['price'], 2) }}</td>
                    </tr>
                @endforeach
                <tr style="color:#53647b"><td style="padding:16px 0 6px">Subtotal</td><td align="right" class="money" style="white-space:nowrap;padding:16px 0 6px">KES {{ number_format($order['totals']['subtotal'], 2) }}</td></tr>
                <tr style="color:#53647b"><td style="padding-bottom:16px">Shipping</td><td align="right" class="money" style="white-space:nowrap;padding-bottom:16px">KES {{ number_format($order['totals']['shipping'], 2) }}</td></tr>
            </table>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#e6f8f5" style="color:#075e5d;border-radius:10px">
                <tr style="font-size:18px;font-weight:bold"><td style="padding:17px 0 0 16px">Amount due</td><td align="right" class="money" style="padding:17px 16px 0 0">KES {{ number_format($order['totals']['total'], 2) }}</td></tr>
                <tr><td colspan="2" style="font-size:14px;padding:6px 16px 17px">Payment pending · We haven’t charged you.</td></tr>
            </table>
        </td></tr>
        <tr><td align="center" class="pad" style="padding:4px 36px 32px">
            <h2 style="font-size:18px;margin:0 0 8px">Need to change something?</h2>
            <p style="font-size:15px;line-height:22px;margin:0 0 18px;color:#53647b">Reply to this email or message us with order #{{ $order['id'] }}.</p>
            <a href="{{ $whatsapp }}" style="display:inline-block;background:#00696c;color:#fff;font-size:15px;font-weight:bold;text-decoration:none;padding:15px 24px;border-radius:9px">Chat on WhatsApp &nbsp; &#8599;</a>
        </td></tr>
    </table>
    <p style="margin:20px 0;color:#53647b;font-size:13px;line-height:22px">RoyalTech Computers Limited<br><a href="{{ url('/') }}" style="color:#00696c">royaltech.co.ke</a> &nbsp; · &nbsp; <a href="tel:+254724404935" style="color:#00696c">0724 404 935</a></p>
</td></tr>
</table>
</body>
</html>
