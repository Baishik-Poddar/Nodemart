<p style="margin:0 0 16px;">Dear {{ $billingName }},</p>
<p style="margin:0 0 16px;">{{ $introLine }}</p>

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:20px 0;border:1px solid #e5e7eb;border-radius:6px;">
    <tr>
        <td style="padding:12px 16px;background:#f9fafb;font-weight:600;">Order #{{ $orderId }}</td>
        <td style="padding:12px 16px;background:#f9fafb;text-align:right;">{{ $orderDate }}</td>
    </tr>
</table>

<table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="border-collapse:collapse;font-size:14px;">
    <thead>
        <tr style="background:#f3f4f6;">
            <th align="left">Item</th>
            <th align="center">Qty</th>
            <th align="right">Price</th>
            <th align="right">Line</th>
        </tr>
    </thead>
    <tbody>
        @foreach($lines as $line)
        <tr style="border-bottom:1px solid #eee;">
            <td>{{ $line['name'] }}</td>
            <td align="center">{{ $line['qty'] }}</td>
            <td align="right">{{ $line['unit'] }}</td>
            <td align="right">{{ $line['total'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<p style="margin:16px 0 8px;font-size:16px;"><strong>Grand total:</strong> {{ $grandTotal }}</p>

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:20px;font-size:14px;">
    <tr><td style="padding:4px 0;"><strong>Payment method:</strong></td><td>{{ $paymentMethod }}</td></tr>
    <tr><td style="padding:4px 0;"><strong>Payment status:</strong></td><td>{{ $paymentStatus }}</td></tr>
    <tr><td style="padding:4px 0;"><strong>Order status:</strong></td><td>{{ $orderStatus }}</td></tr>
    @if(!empty($razorpayPaymentId))
    <tr><td style="padding:4px 0;"><strong>Payment reference:</strong></td><td>{{ $razorpayPaymentId }}</td></tr>
    @endif
</table>

<h3 style="margin:24px 0 8px;font-size:15px;">Billing details</h3>
<p style="margin:0;font-size:14px;line-height:1.6;">
    {{ $billingName }}<br>
    {{ $billingEmail }}<br>
    {{ $billingMobile }}<br>
    {!! nl2br(e($billingAddress)) !!}<br>
    {{ $billingCity }}, {{ $billingState }} {{ $billingPincode }}<br>
    {{ $billingCountry }}
</p>

<p style="margin:24px 0 0;">
    <a href="{{ $orderUrl }}" style="color:#1a56db;font-weight:600;">View order in your account</a>
</p>
