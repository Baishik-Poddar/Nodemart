<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class CustomerMailService
{
    public function __construct(
        private readonly NodemartMailer $mailer
    ) {}

    public function sendWelcomeIfNeeded(User $user): void
    {
        if ($user->welcome_email_sent_at !== null) {
            return;
        }

        try {
            $inner = view('mails.welcome', [
                'name' => $user->name,
                'storeUrl' => route('store.home'),
            ])->render();
            $html = $this->mailer->renderLayout('Welcome to '.config('app.name', 'Nodemart'), $inner);
            $this->mailer->sendHtml($user->email, $user->name, 'Welcome to '.config('app.name', 'Nodemart'), $html);
            $user->forceFill(['welcome_email_sent_at' => now()])->save();
        } catch (PHPMailerException $e) {
            Log::warning('Welcome email failed for user '.$user->id.': '.$e->getMessage());
        }
    }

    public function sendOrderPlacedIfNeeded(Order $order): void
    {
        if ($order->order_placed_email_sent_at !== null) {
            return;
        }

        $order->loadMissing('items');
        $to = $order->billing_email ?: $order->user?->email;
        if (! $to) {
            return;
        }

        try {
            $html = $this->buildOrderSummaryHtml($order, 'Thank you for your order. Here is a summary of your purchase.');
            $this->mailer->sendHtml($to, $order->billing_name, 'Order #'.$order->id.' — '.config('app.name', 'Nodemart'), $html);
            $order->forceFill(['order_placed_email_sent_at' => now()])->save();
        } catch (PHPMailerException $e) {
            Log::warning('Order placed email failed for order '.$order->id.': '.$e->getMessage());
        }
    }

    public function sendPaymentReceivedIfNeeded(Order $order): void
    {
        if ($order->payment_received_email_sent_at !== null) {
            return;
        }

        $order->loadMissing('items');
        $to = $order->billing_email ?: $order->user?->email;
        if (! $to) {
            return;
        }

        try {
            $html = $this->buildOrderSummaryHtml(
                $order,
                'Your payment was received successfully. Thank you — your order is being processed.'
            );
            $this->mailer->sendHtml(
                $to,
                $order->billing_name,
                'Payment received — Order #'.$order->id.' — '.config('app.name', 'Nodemart'),
                $html
            );
            $order->forceFill(['payment_received_email_sent_at' => now()])->save();
        } catch (PHPMailerException $e) {
            Log::warning('Payment received email failed for order '.$order->id.': '.$e->getMessage());
        }
    }

    private function buildOrderSummaryHtml(Order $order, string $introLine): string
    {
        $lines = [];
        foreach ($order->items as $item) {
            $qty = (int) $item->product_qty;
            $unit = (float) $item->product_price;
            $lines[] = [
                'name' => $item->product_name,
                'qty' => $qty,
                'unit' => $this->money($unit),
                'total' => $this->money($unit * $qty),
            ];
        }

        $inner = view('mails.order-summary', [
            'introLine' => $introLine,
            'billingName' => $order->billing_name,
            'orderId' => $order->id,
            'orderDate' => $order->created_at?->format('M j, Y g:i A') ?? '',
            'lines' => $lines,
            'grandTotal' => $this->money((float) $order->grand_total),
            'paymentMethod' => strtoupper(str_replace('_', ' ', (string) $order->payment_method)),
            'paymentStatus' => ucfirst((string) $order->payment_status),
            'orderStatus' => (string) $order->order_status,
            'razorpayPaymentId' => $order->razorpay_payment_id,
            'billingEmail' => $order->billing_email,
            'billingMobile' => $order->billing_mobile,
            'billingAddress' => $order->billing_address,
            'billingCity' => $order->billing_city,
            'billingState' => $order->billing_state,
            'billingPincode' => $order->billing_pincode,
            'billingCountry' => $order->billing_country,
            'orderUrl' => route('store.orders.show', $order),
        ])->render();

        return $this->mailer->renderLayout('Order #'.$order->id, $inner);
    }

    private function money(float $amount): string
    {
        return '₹'.number_format($amount, 2);
    }
}
