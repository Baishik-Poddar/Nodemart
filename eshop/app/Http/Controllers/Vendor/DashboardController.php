<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderProduct;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return view('vendor.dashboard');
    }

    public function myProducts()
    {
        $products = Product::query()->latest()->paginate(20);
        return view('admin.vendor_dashboard.my_products', compact('products'));
    }

    public function myOrders()
    {
        $items = OrderProduct::query()->with(['order', 'product'])->latest()->get();
        return view('admin.vendor_dashboard.my_orders', compact('items'));
    }

    public function myRevenue()
    {
        $vendor = Auth::guard('admin')->user();
        $totalSales = (float) OrderProduct::query()->sum(\DB::raw('product_price * product_qty'));
        $commissionRate = 0.1;
        $commissionDeducted = round($totalSales * $commissionRate, 2);
        $netPayout = round($totalSales - $commissionDeducted, 2);

        return view('admin.vendor_dashboard.my_revenue', compact('vendor', 'totalSales', 'commissionDeducted', 'netPayout'));
    }
}

