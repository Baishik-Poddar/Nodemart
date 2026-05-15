<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Services\CustomerMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use Throwable;

class CheckoutController extends Controller
{
    public function cart()
    {
        $user = Auth::user();
        $categories = Category::orderBy('cname')->get();
        $cartItems = Cart::with(['product', 'attribute'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $summary = $this->cartSummary($cartItems);

        return view('store.cart', compact('categories', 'cartItems', 'summary'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $validated = $request->validate([
            'attribute_id' => ['required', 'integer', 'exists:product_attributes,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'submit_action' => ['nullable', 'in:add_to_cart,buy_now'],
        ]);

        $attribute = ProductAttribute::where('id', $validated['attribute_id'])
            ->where('product_id', $product->id)
            ->where('status', 1)
            ->firstOrFail();

        if ($attribute->stock < $validated['quantity']) {
            return back()->with('msg', 'Requested quantity is not available in stock.');
        }

        $existing = Cart::where('user_id', Auth::id())
            ->where('product_attribute_id', $attribute->id)
            ->first();

        if ($existing) {
            $newQuantity = min(10, $existing->quantity + (int) $validated['quantity']);
            if ($attribute->stock < $newQuantity) {
                return back()->with('msg', 'Stock is lower than requested quantity in cart.');
            }
            $existing->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'product_attribute_id' => $attribute->id,
                'quantity' => (int) $validated['quantity'],
            ]);
        }

        if (($validated['submit_action'] ?? null) === 'buy_now') {
            return redirect()->route('store.checkout');
        }

        return back()->with('success', 'Item added to cart.');
    }

    public function updateCart(Request $request, Cart $cart)
    {
        $this->authorizeCart($cart);
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $attribute = $cart->attribute;
        if (!$attribute || $attribute->stock < $validated['quantity']) {
            return back()->with('msg', 'Requested quantity is not in stock.');
        }

        $cart->update(['quantity' => (int) $validated['quantity']]);

        return back()->with('success', 'Cart updated.');
    }

    public function removeFromCart(Cart $cart)
    {
        $this->authorizeCart($cart);
        $cart->delete();

        return back()->with('success', 'Item removed from cart.');
    }

    public function checkout()
    {
        $user = Auth::user();
        $categories = Category::orderBy('cname')->get();
        $cartItems = Cart::with(['product', 'attribute'])
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('store.cart')->with('msg', 'Your cart is empty.');
        }

        $summary = $this->cartSummary($cartItems);

        return view('store.checkout', compact('categories', 'cartItems', 'summary', 'user'));
    }

    public function addAddress(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'billing_name' => ['required', 'string', 'max:100'],
            'billing_email' => ['required', 'email', 'max:255'],
            'billing_mobile' => ['required', 'string', 'max:20'],
            'billing_address' => ['required', 'string', 'max:500'],
            'billing_city' => ['required', 'string', 'max:100'],
            'billing_state' => ['required', 'string', 'max:100'],
            'billing_country' => ['required', 'string', 'max:100'],
            'billing_pincode' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', 'in:online,cod,pay_later'],
        ]);

        DB::beginTransaction();

        try {
            $cartItems = Cart::with(['product', 'attribute'])
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw new \RuntimeException('Your cart is empty.');
            }

            $total = 0;
            foreach ($cartItems as $item) {
                $attribute = $item->attribute;
                if (!$attribute || $attribute->status !== true || $attribute->stock < $item->quantity) {
                    throw new \RuntimeException("Stock issue for {$item->product?->name}");
                }
                $total += (float) $attribute->selling_price * $item->quantity;
            }

            $paymentMethod = (string) $validated['payment_method'];
            $isOnlinePayment = $paymentMethod === 'online';

            $order = Order::create([
                'user_id' => $user->id,
                'order_status' => 'Pending',
                'payment_method' => $paymentMethod,
                'payment_gateway' => $isOnlinePayment ? 'razorpay' : null,
                'payment_status' => $isOnlinePayment ? 'pending' : 'due',
                'grand_total' => $total,
                'shipping_charges' => 0,
                'coupon_amount' => 0,
                'billing_name' => $validated['billing_name'],
                'billing_email' => $validated['billing_email'],
                'billing_mobile' => $validated['billing_mobile'],
                'billing_address' => $validated['billing_address'],
                'billing_city' => $validated['billing_city'],
                'billing_state' => $validated['billing_state'],
                'billing_country' => $validated['billing_country'],
                'billing_pincode' => $validated['billing_pincode'],
            ]);

            foreach ($cartItems as $item) {
                $product = $item->product;
                $attribute = $item->attribute;

                OrderProduct::create([
                    'order_id' => $order->id,
                    'vendor_id' => $product?->vendor_id,
                    'product_id' => $product?->id,
                    'product_attribute_id' => $attribute?->id,
                    'product_name' => $product?->name ?? 'Product',
                    'product_code' => $product?->pcode,
                    'product_color' => $attribute?->color,
                    'product_size' => $attribute?->size ?? $attribute?->variant_name,
                    'product_price' => $attribute?->selling_price ?? 0,
                    'product_qty' => $item->quantity,
                    'item_status' => 'Pending',
                ]);

                $affected = ProductAttribute::query()
                    ->where('id', $attribute?->id)
                    ->where('stock', '>=', (int) $item->quantity)
                    ->decrement('stock', (int) $item->quantity);

                if ($affected === 0) {
                    throw new \RuntimeException("Stock issue for {$item->product?->name}");
                }
            }

            Cart::where('user_id', $user->id)->delete();
            DB::commit();

            app(CustomerMailService::class)->sendOrderPlacedIfNeeded($order->fresh(['items']));
        } catch (Throwable $e) {
            DB::rollBack();
            return redirect()->route('store.cart')->with('msg', 'Unable to place order: '.$e->getMessage());
        }

        if ($order->payment_method === 'online') {
            $request->session()->put('LAST_ORDER_ID', $order->id);
            return redirect()->route('store.prepayment');
        }

        return redirect()->route('store.orders.show', $order)->with(
            'success',
            $order->payment_method === 'cod'
                ? 'Order placed successfully with Cash on Delivery.'
                : 'Order placed successfully with Pay Later.'
        );
    }

    public function prepayment()
    {
        $user = Auth::user();
        $categories = Category::orderBy('cname')->get();
        $orderId = (int) session('LAST_ORDER_ID');
        $order = Order::with('items')
            ->where('id', $orderId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('store.prepayment', [
            'categories' => $categories,
            'order' => $order,
            'razorpayKey' => config('services.razorpay.key'),
        ]);
    }

    public function createPaymentOrder(Request $request)
    {
        try {
            $user = Auth::user();
            $orderId = (int) session('LAST_ORDER_ID');
            $order = Order::with('items')
                ->where('id', $orderId)
                ->where('user_id', $user->id)
                ->firstOrFail();

            if ($order->payment_status === 'paid') {
                return response()->json(['message' => 'Order already paid.'], 422);
            }
            if ($order->payment_method !== 'online') {
                return response()->json(['message' => 'Online payment is not enabled for this order.'], 422);
            }

            $amountPaise = (int) round((float) $order->items->sum(fn ($item) => $item->product_price * $item->product_qty) * 100);
            if ($amountPaise <= 0) {
                return response()->json(['message' => 'Invalid order amount.'], 422);
            }

            $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            if (!$order->razorpay_order_id) {
                $razorpayOrder = $api->order->create([
                    'receipt'         => 'order_'.$order->id.'_'.Str::random(6),
                    'amount'          => $amountPaise,
                    'currency'        => 'INR',
                    'payment_capture' => 1,
                ]);
                $order->update(['razorpay_order_id' => $razorpayOrder['id']]);
            } else {
                $razorpayOrder = ['id' => $order->razorpay_order_id];
            }

            return response()->json([
                'key'            => config('services.razorpay.key'),
                'order_id'       => $razorpayOrder['id'],
                'amount'         => $amountPaise,
                'currency'       => 'INR',
                'name'           => config('app.name', 'Nodemart'),
                'description'    => 'Order #'.$order->id,
                'local_order_id' => $order->id,
                'prefill'        => [
                    'name'    => $user->name,
                    'email'   => $user->email,
                    'contact' => $order->billing_mobile ?: $user->mobile,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Payment initialisation failed: '.$e->getMessage(),
            ], 500);
        }
    }


    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'local_order_id' => ['required', 'integer', 'exists:orders,id'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        return DB::transaction(function () use ($validated) {
            $order = Order::where('id', $validated['local_order_id'])
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_status === 'paid') {
                return response()->json(['redirect_url' => route('store.orders.show', $order)]);
            }

            if ($order->razorpay_order_id !== $validated['razorpay_order_id']) {
                return response()->json(['message' => 'Order mismatch.'], 422);
            }

            $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            try {
                $api->utility->verifyPaymentSignature([
                    'razorpay_order_id' => $validated['razorpay_order_id'],
                    'razorpay_payment_id' => $validated['razorpay_payment_id'],
                    'razorpay_signature' => $validated['razorpay_signature'],
                ]);
            } catch (SignatureVerificationError $e) {
                $this->markOrderFailed($order);
                return response()->json(['message' => 'Payment signature verification failed.'], 422);
            }

            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'Processing',
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'razorpay_signature' => $validated['razorpay_signature'],
                'paid_at' => now(),
            ]);

            app(CustomerMailService::class)->sendPaymentReceivedIfNeeded($order->fresh(['items']));

            return response()->json(['redirect_url' => route('store.orders.show', $order)]);
        });
    }

    public function paymentWebhook(Request $request)
    {
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $secret = (string) config('services.razorpay.webhook_secret');
        $payload = $request->getContent();
        $expected = hash_hmac('sha256', $payload, $secret);

        if (!$secret || !hash_equals($expected, $signature)) {
            return response()->json(['message' => 'Invalid webhook signature'], 400);
        }

        $event = (string) data_get($request->all(), 'event');
        $entity = data_get($request->all(), 'payload.payment.entity', []);
        $rzOrderId = (string) ($entity['order_id'] ?? '');
        $paymentId = (string) ($entity['id'] ?? '');
        $paymentSignature = (string) ($entity['signature'] ?? '');

        $order = Order::where('razorpay_order_id', $rzOrderId)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($event === 'payment.captured') {
            if ($order->payment_status !== 'paid') {
                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => 'Processing',
                    'razorpay_payment_id' => $paymentId ?: $order->razorpay_payment_id,
                    'razorpay_signature' => $paymentSignature ?: $order->razorpay_signature,
                    'paid_at' => now(),
                ]);
                app(CustomerMailService::class)->sendPaymentReceivedIfNeeded($order->fresh(['items']));
            }
        } elseif ($event === 'payment.failed') {
            $this->markOrderFailed($order);
        }

        return response()->json(['ok' => true]);
    }

    public function orders(Request $request)
    {
        $categories = Category::orderBy('cname')->get();
        $orders = Order::withCount('items')
            ->with(['items.product.attributes'])
            ->where('user_id', Auth::id())
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($inner) use ($request) {
                    $search = trim((string) $request->input('q'));
                    $inner->where('id', $search)
                        ->orWhere('billing_name', 'like', "%{$search}%")
                        ->orWhere('billing_email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('payment_status'), function ($query) use ($request) {
                $query->where('payment_status', (string) $request->input('payment_status'));
            })
            ->when($request->filled('order_time'), function ($query) use ($request) {
                $orderTime = (string) $request->input('order_time');
                if ($orderTime === 'last_30_days') {
                    $query->where('created_at', '>=', now()->subDays(30));
                } elseif ($orderTime === '2024') {
                    $query->whereYear('created_at', 2024);
                } elseif ($orderTime === '2023') {
                    $query->whereYear('created_at', 2023);
                } elseif ($orderTime === 'older') {
                    $query->where('created_at', '<', now()->subYears(3));
                }
            })
            ->latest()
            ->paginate(10);
        $orders->appends($request->only(['q', 'payment_status', 'order_time']));

        return view('store.orders', compact('orders', 'categories'));
    }

    public function orderDetails(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $categories = Category::orderBy('cname')->get();
        $order->load(['items.product.attributes']);

        return view('store.order-details', compact('order', 'categories'));
    }

    public function retryPayment(Order $order, Request $request)
    {
        abort_if($order->user_id !== Auth::id(), 403);
        if ($order->payment_method !== 'online') {
            return back()->with('info', 'Retry payment is only available for online orders.');
        }
        if ($order->payment_status === 'paid') {
            return back()->with('info', 'Order is already paid.');
        }

        $request->session()->put('LAST_ORDER_ID', $order->id);
        return redirect()->route('store.prepayment');
    }

    private function authorizeCart(Cart $cart): void
    {
        abort_if($cart->user_id !== Auth::id(), 403);
    }

    private function cartSummary($cartItems): array
    {
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $price = (float) ($item->attribute?->selling_price ?? 0);
            $subtotal += $price * $item->quantity;
        }

        return [
            'items' => (int) $cartItems->sum('quantity'),
            'subtotal' => $subtotal,
            'grand_total' => $subtotal,
        ];
    }

    private function markOrderFailed(Order $order): void
    {
        if (in_array($order->payment_status, ['failed', 'paid'], true)) {
            return;
        }

        DB::transaction(function () use ($order) {
            $order->load('items');
            foreach ($order->items as $item) {
                $attribute = $item->attribute;
                if ($attribute) {
                    $attribute->increment('stock', $item->product_qty);
                }
            }

            $order->update([
                'payment_status' => 'failed',
                'order_status' => 'Payment Failed',
            ]);
        });
    }
}
