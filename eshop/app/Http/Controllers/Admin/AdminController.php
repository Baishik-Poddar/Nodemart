<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminsRole;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Requests\Admin\PasswordRequest;
use App\Http\Requests\Admin\SubadminRequest;
use App\Http\Requests\Admin\DetailRequest;
use App\Models\Product;
use App\Models\StaffPasswordResetRequest;
use App\Services\Admin\AdminService;
use Session;

class AdminController extends Controller
{
    protected $adminService;
    /**
     * Injecting AdminService using Constructor
     */
    public function __construct(AdminService $adminService){
        $this->adminService = $adminService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('admin.login');
        }

        if ($admin->role === 'vendor') {
            return redirect()->route('vendor.dashboard');
        }

        if ($admin->role === 'subadmin') {
            return redirect()->route('subadmin.dashboard');
        }

        $vendorProductSummary = Product::query()
            ->selectRaw('vendor_id, SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as pending_count, SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as approved_count')
            ->where('vendor_id', '>', 0)
            ->groupBy('vendor_id')
            ->orderByDesc('pending_count')
            ->with('vendor.vendorProfile')
            ->get();

        $platformPendingCount = Product::query()->where('vendor_id', 0)->where('status', 0)->count();
        $platformApprovedCount = Product::query()->where('vendor_id', 0)->where('status', 1)->count();
        $totalPendingProducts = Product::query()->where('status', 0)->count();
        $totalApprovedProducts = Product::query()->where('status', 1)->count();
        $totalRejectedProducts = Product::query()->where('status', 2)->count();

        return view('a', compact(
            'vendorProductSummary',
            'platformPendingCount',
            'platformApprovedCount',
            'totalPendingProducts',
            'totalApprovedProducts',
            'totalRejectedProducts'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin/login');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoginRequest $request)
    {
        $data = $request->all();
        $loginStatus = $this->adminService->login($data);

        if ($loginStatus == "success") {
            $admin = Auth::guard('admin')->user();
            if (($admin->role ?? null) === 'vendor') {
                return redirect()->route('vendor.dashboard');
            }
            if (($admin->role ?? null) === 'subadmin') {
                return redirect()->route('subadmin.dashboard');
            }
            return redirect()->route('dashboard.index');
        } elseif ($loginStatus == "inactive") {
            return redirect()->back()->with('msg', 'Invalid login or password');
        } elseif ($loginStatus == "invalid_credentials") {
            return redirect()->back()->with('msg', 'Invalid login or password');
        } else {
            return redirect()->back()->with('msg', 'Invalid login or password');
        }
    }
    /**
     * Verify the password
     */
    public function verifyPassword(Request $request)
    {
        $data=$request->all();
        return  $this->adminService->verifyPassword($data);
    }
    // Updaate the Password
    public function updatePassword(PasswordRequest $r)
    {
        if($r ->isMethod('post'))
            {
                $data = $r->input();
                $pwdStatus = $this->adminService->updatePassword($data);
                if($pwdStatus['status']=="success")
                {
                    return redirect()->back()->with('succmsg',$pwdStatus['message']);
                }
                else{
                    return redirect()->back()->with('errmsg',$pwdStatus['message']);
                }
            }
    }
    // Edit Admin details
    public function editDetails()
    {
        Session::put('page','updatedetails');
        return view('admin/update_details');
    }
    // Save or update admin details
    public function saveupdateDetails(DetailRequest $r)
    {
        Session::put('page','updatedetails');
        if($r->isMethod('post'))
            {
                $this->adminService->updateDetails($r);
                return redirect()->back()->with('success_message','Admin Details updated successfully');
            }
    }
    // Subadmins
    public function subadmins() 
    {
        abort_unless(Auth::guard('admin')->user()?->isSuperadmin(), 403);
        Session::put('page', 'subadmins');
        $subadmins = $this->adminService->subadmins();
        return view('admin.subadmins.subadmins')->with(compact('subadmins'));
    }
    // Toggle subadmin status (Active/Inactive toggle) in homepage
    public function updateSubadminStatus(Request $request)
    {
        abort_unless(Auth::guard('admin')->user()?->isSuperadmin(), 403);
        if ($request->ajax()) {
            $data = $request->all();
            $status = $this->adminService->updateSubadminStatus($data);
            return response()->json([
                'status' => $status,
                'subadmin_id' => $data['subadmin_id']
            ]);
        }
    }
    // Edit/update subadmin details
    public function addEditSubadmin($id = null)
    {
        abort_unless(Auth::guard('admin')->user()?->isSuperadmin(), 403);
        if (empty($id)) {
            $title = "Add Subadmin";
            $subadmindata = [];
        } else {
            $title = "Edit Subadmin";
            $subadmindata = Admin::find($id);
        }

        return view('admin.subadmins.add_edit_subadmin', compact('title', 'subadmindata'));
    }
    // Post method for Edit/update subadmin details
    public function addEditSubadminRequest(SubadminRequest $request)
    {
        abort_unless(Auth::guard('admin')->user()?->isSuperadmin(), 403);
        if ($request->isMethod('post')) {
            $result = $this->adminService->addEditSubadmin($request);
            return redirect('admin/subadmins')->with('success_message', $result['message']);
        }
    }
    // Delete SubAdmin
    public function deleteSubadmin($id)
    {
        abort_unless(Auth::guard('admin')->user()?->isSuperadmin(), 403);
        $result = $this->adminService->deleteSubadmin($id);
        return redirect()->back()->with('success_message', $result['message']);
    }
    // Update roles in subadmin
    //update role of subadmin form display
    public function updateRole($id)
    {
        abort_unless(Auth::guard('admin')->user()?->isSuperadmin(), 403);
        $subadmin = Admin::where('id', $id)->first();
        $subadminRoles   = AdminsRole::where('subadmin_id', $id)->get()->toArray();
        $subadminDetails = Admin::where('id', $id)->first()->toArray();
        $modules = ['categories', 'products', 'brands', 'orders', 'vendors'];
        $title = "Update " . $subadminDetails['name'] . " Subadmin Roles/Permissions";

        return view('admin.subadmins.update_permissions')->with(compact('title','subadmin', 'id', 'subadminRoles', 'modules'));
    }
    // Post method for update role of subadmin
    public function updateRoleRequest(Request $request)
    {
        abort_unless(Auth::guard('admin')->user()?->isSuperadmin(), 403);
        if ($request->isMethod('post')) 
        {
            $data = $request->all();
            $service = new AdminService();
            $result = $service->updateRole($request);

            return redirect()->back()->with('success_message', $result['message']);
        }
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        Session::put('page','updatepassword');
        return view('admin/update_password');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
    public function deleteProfileImage(Request $request)
    {
        $status = $this->adminService->deleteProfileImage($request->admin_id);
        return response()->json($status);
    }

    public function subadminDashboard()
    {
        abort_unless(Auth::guard('admin')->user()?->role === 'subadmin', 403);
        $admin = Auth::guard('admin')->user();

        $staffSubadminPasswordResets = collect();
        $staffVendorPasswordResets = collect();
        $staffPasswordResetStats = [
            'subadmin_pending' => 0,
            'vendor_pending' => 0,
            'completed_week' => 0,
        ];

        if ($admin->hasAnyModuleAccess('vendors')) {
            $staffPasswordResetStats['vendor_pending'] = StaffPasswordResetRequest::query()
                ->where('role', 'vendor')
                ->where('status', 'pending')
                ->count();
            $staffPasswordResetStats['completed_week'] = StaffPasswordResetRequest::query()
                ->where('role', 'vendor')
                ->where('status', 'completed')
                ->where('resolved_at', '>=', now()->subDays(7))
                ->count();

            $staffVendorPasswordResets = StaffPasswordResetRequest::query()
                ->with('admin')
                ->where('role', 'vendor')
                ->where('status', 'pending')
                ->orderByDesc('created_at')
                ->get();
        }

        return view('admin.subadmin_dashboard', compact(
            'staffSubadminPasswordResets',
            'staffVendorPasswordResets',
            'staffPasswordResetStats'
        ));
    }
}
