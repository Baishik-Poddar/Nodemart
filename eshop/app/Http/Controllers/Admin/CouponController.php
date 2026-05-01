<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Services\Admin\CouponManagementService;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function __construct(private CouponManagementService $coupons)
    {
    }

    public function index()
    {
        $coupons = $this->coupons->paginate(null, 20);
        return view('admin.coupons.list', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.add_edit', [
            'coupon' => new Coupon(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->coupons->save($data);
        return redirect()->route('coupons.index')->with('success_message', 'Coupon created successfully.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.add_edit', [
            'coupon' => $coupon,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $this->validated($request, $coupon->id);
        $this->coupons->save($data, $coupon->id);
        return redirect()->route('coupons.index')->with('success_message', 'Coupon updated successfully.');
    }

    public function destroy(Coupon $coupon)
    {
        $this->coupons->delete($coupon->id);
        return redirect()->route('coupons.index')->with('success_message', 'Coupon deleted successfully.');
    }

    public function show(Coupon $coupon)
    {
        return redirect()->route('coupons.edit', $coupon->id);
    }

    private function validated(Request $request, ?int $couponId = null): array
    {
        return $request->validate([
            'vendor_id' => ['nullable', 'integer', 'min:0'],
            'coupon_option' => ['required', 'in:Automatic,Manual'],
            'coupon_code' => ['required', 'string', 'max:255', 'unique:coupons,coupon_code,' . ($couponId ?? 'NULL') . ',id'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['nullable'],
            'users' => ['nullable', 'array'],
            'users.*' => ['nullable'],
            'coupon_type' => ['required', 'in:Single,Multiple'],
            'amount_type' => ['required', 'in:Percentage,Fixed'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:0,1'],
        ]);
    }
}

