@extends('layouts.nodemart')

@section('title', 'Complete Payment')

@section('content')
    <h1 class="nm-page-title">Complete Payment</h1>
    <p>Order #{{ $order->id }} - Pay ₹{{ number_format((float) $order->grand_total, 2) }}</p>
    <button id="rzp-pay-btn" class="nm-btn nm-btn--warn">Pay with Razorpay</button>
    <p id="nm-payment-message" class="nm-payment-message"></p>
@endsection

@push('scripts')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        (function () {
            var payBtn = document.getElementById('rzp-pay-btn');
            var messageEl = document.getElementById('nm-payment-message');
            if (!payBtn) return;

            function showMessage(text) {
                if (messageEl) messageEl.textContent = text;
            }

            payBtn.addEventListener('click', async function () {
                payBtn.disabled = true;
                showMessage('Creating secure payment order...');

                try {
                    var createResponse = await fetch("{{ route('store.payment.create') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
                        },
                        body: JSON.stringify({})
                    });

                    var orderData = await createResponse.json();
                    if (!createResponse.ok) {
                        throw new Error(orderData.message || 'Unable to create payment order.');
                    }

                    var options = {
                        key: orderData.key,
                        amount: orderData.amount,
                        currency: orderData.currency,
                        name: orderData.name,
                        description: orderData.description,
                        order_id: orderData.order_id,
                        prefill: orderData.prefill,
                        handler: async function (response) {
                            var verifyRes = await fetch("{{ route('store.payment.verify') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
                                },
                                body: JSON.stringify({
                                    local_order_id: orderData.local_order_id,
                                    razorpay_payment_id: response.razorpay_payment_id,
                                    razorpay_order_id: response.razorpay_order_id,
                                    razorpay_signature: response.razorpay_signature
                                })
                            });

                            var verifyData = await verifyRes.json();
                            if (!verifyRes.ok) {
                                throw new Error(verifyData.message || 'Payment verification failed.');
                            }

                            window.location.href = verifyData.redirect_url;
                        },
                        modal: {
                            ondismiss: function () {
                                showMessage('Payment popup closed. You can retry from your order page.');
                                payBtn.disabled = false;
                            }
                        }
                    };

                    var rzp = new Razorpay(options);
                    rzp.open();
                } catch (e) {
                    showMessage(e.message || 'Payment failed to initialize.');
                    payBtn.disabled = false;
                }
            });
        })();
    </script>
@endpush
