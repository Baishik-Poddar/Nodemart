<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AuthorizesAdminModule;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\VendorApplication;
use App\Models\VendorProfile;
use App\Services\Vendor\VendorOnboardingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VendorApprovalController extends Controller
{
    use AuthorizesAdminModule;

    public function __construct(private VendorOnboardingService $onboarding)
    {
    }

    public function index()
    {
        $this->authorizeAdminAction('vendors', 'view');
        $applications = VendorApplication::query()
            ->latest()
            ->paginate(20, ['*'], 'applications_page');

        $vendors = Admin::query()
            ->where('role', 'vendor')
            ->with('vendorProfile')
            ->latest()
            ->paginate(20, ['*'], 'vendors_page');

        return view('admin.vendors.list', compact('applications', 'vendors'));
    }

    public function create()
    {
        $this->authorizeAdminAction('vendors', 'full');
        $admin = auth()->guard('admin')->user();
        $storeRoute = $admin->isSubadmin() ? route('subadmins.vendors.store', ['subadminId' => $admin->id]) : route('admin.vendors.store');
        return view('admin.vendors.create', compact('storeRoute'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdminAction('vendors', 'full');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'mobile' => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:6'],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'shop_address' => ['nullable', 'string', 'max:255'],
            'shop_contact' => ['nullable', 'string', 'max:255'],
            'gst_number' => ['required', 'string', 'max:100', 'unique:vendor_profiles,gst_number'],
            'pan_number' => ['required', 'string', 'max:100', 'unique:vendor_profiles,pan_number'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        $vendor = Admin::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'mobile' => $data['mobile'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'vendor',
            'status' => (int) ($data['status'] ?? 1),
        ]);
        $vendor->update(['vendor_id' => $vendor->id]);

        VendorProfile::query()->create([
            'admin_id' => $vendor->id,
            'shop_name' => $data['shop_name'] ?? null,
            'shop_address' => $data['shop_address'] ?? null,
            'shop_contact' => $data['shop_contact'] ?? null,
            'gst_number' => $data['gst_number'],
            'pan_number' => $data['pan_number'],
            'status' => (int) ($data['status'] ?? 1),
        ]);

        $admin = auth()->guard('admin')->user();
        $route = $admin->isSubadmin() ? 'subadmins.vendors.index' : 'admin.vendors.index';
        $params = $admin->isSubadmin() ? ['subadminId' => $admin->id] : [];
        return redirect()->route($route, $params)->with('success_message', 'Vendor created successfully.');
    }

    public function approve(int $vendorId)
    {
        $this->authorizeAdminAction('vendors', 'full');
        $admin = auth()->guard('admin')->user();
        if ($admin->isSubadmin() && !$admin->hasFullAccessForModules(['categories', 'products', 'vendors'])) {
            abort(403, 'Access Denied: Full access required for vendor approval.');
        }

        $vendor = Admin::query()->whereKey($vendorId)->where('role', 'vendor')->firstOrFail();
        $this->onboarding->approveVendor($vendor);
        return redirect()->back()->with('success_message', 'Vendor approved successfully.');
    }

    public function suspend(int $vendorId)
    {
        $this->authorizeAdminAction('vendors', 'full');
        $admin = auth()->guard('admin')->user();
        if ($admin->isSubadmin() && !$admin->hasFullAccessForModules(['categories', 'products', 'vendors'])) {
            abort(403, 'Access Denied: Full access required for vendor suspension.');
        }

        $vendor = Admin::query()->whereKey($vendorId)->where('role', 'vendor')->firstOrFail();
        $this->onboarding->suspendVendor($vendor);
        return redirect()->back()->with('success_message', 'Vendor suspended successfully.');
    }

    public function updateApplicationStatus(Request $request, int $applicationId)
    {
        $this->authorizeVendorModeration();
        $data = $request->validate([
            'status' => ['required', 'in:0,1,2'],
        ]);

        $application = VendorApplication::query()->whereKey($applicationId)->firstOrFail();
        $application->status = (int) $data['status'];
        $application->save();

        return redirect()->back()->with('success_message', 'Application status updated.');
    }

    public function toggleStatus(Request $request, int $vendorId)
    {
        $this->authorizeVendorModeration();
        $vendor = Admin::query()->whereKey($vendorId)->where('role', 'vendor')->firstOrFail();
        $vendor->status = $vendor->status ? 0 : 1;
        $vendor->save();

        VendorProfile::query()->updateOrCreate(
            ['admin_id' => $vendor->id],
            ['status' => (int) $vendor->status]
        );

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => true,
                'vendor_status' => (int) $vendor->status,
                'label' => $vendor->status ? 'Approved' : 'Suspended',
            ]);
        }

        return redirect()->back()->with('success_message', 'Vendor status updated.');
    }

    private function authorizeVendorModeration(): void
    {
        $this->authorizeAdminAction('vendors', 'full');
    }
}

