<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Order\OrderManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct(private OrderManagementService $orders)
    {
    }

    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $items = $this->orders->listOrderItems($admin);
        return view('admin.orders.list', compact('items'));
    }

    public function updateStatus(Request $request, int $itemId)
    {
        $data = $request->validate([
            'item_status' => ['required', 'string', 'max:255'],
        ]);

        $admin = Auth::guard('admin')->user();
        $this->orders->updateItemStatus($admin, $itemId, $data['item_status']);

        return redirect()->back()->with('success_message', 'Order item status updated.');
    }
}

