<p style="margin:0 0 16px;">Dear {{ $name }},</p>
<p style="margin:0 0 16px;">Welcome to <strong>{{ config('app.name', 'Nodemart') }}</strong>. We are glad you joined us.</p>
<p style="margin:0 0 16px;">You can browse our catalog, save items to your wishlist, and shop with confidence. If you ever need help, our team is here for you.</p>
<p style="margin:0 0 20px;">
    <a href="{{ $storeUrl }}" style="display:inline-block;background:#1a56db;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:6px;font-weight:600;">Visit the store</a>
</p>
<p style="margin:0;color:#6b7280;font-size:14px;">Thank you for choosing {{ config('app.name', 'Nodemart') }}.</p>
