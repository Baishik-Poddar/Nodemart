<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AuthorizesAdminModule;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminsRole;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    use AuthorizesAdminModule;

    public function __construct(
        private ProductService $productService,
        private ProductRepositoryInterface $products
    ) {
    }

    public function index()
    {
        $this->authorizeProductListAccess();
        $admin = Auth::guard('admin')->user();
        $products = $this->products->paginatedForAdmin($admin, 20);
        $pendingProducts = Product::query()
            ->where('status', 0)
            ->with(['category', 'vendor.vendorProfile', 'admin', 'attributes'])
            ->latest()
            ->paginate(20, ['*'], 'pending_page');

        return view('admin.products.list', compact('products', 'pendingProducts'));
    }

    public function create()
    {
        $this->authorizeAdminAction('products', 'edit');
        $categories = Category::where('status', 1)->get();
        $admin = Auth::guard('admin')->user();
        $vendors = $admin->role === 'vendor'
            ? collect()
            : Admin::query()->where('role', 'vendor')->orderBy('name')->get(['id', 'name', 'vendor_id']);
        return view('admin.products.add_edit_product', [
            'product' => new Product(),
            'categories' => $categories,
            'vendors' => $vendors,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAdminAction('products', 'edit');
        $data = $this->validatedPayload($request);
        $admin = Auth::guard('admin')->user();

        if (($admin->role ?? null) === 'vendor') {
            $data['vendor_id'] = (int) ($admin->vendor_id ?: $admin->id);
            $data['status'] = 0;
            $data['rejection_reason'] = null;
        } else {
            $data['vendor_id'] = (int) ($data['vendor_id'] ?? 0);
            $data['status'] = 1;
            $data['rejection_reason'] = null;
        }
        $data['admin_id'] = (int) $admin->id;
        $data['admin_type'] = (string) ($admin->role ?? 'superadmin');

        $this->productService->saveProduct($data);

        if (($admin->role ?? null) === 'vendor') {
            return $this->redirectToIndex()->with('swal_success', 'Product submitted for approval.');
        }

        return $this->redirectToIndex()->with('success_message', 'Product created successfully.');
    }

    public function edit($subadminIdOrProduct, $product = null)
    {
        $product = $this->resolveProduct($subadminIdOrProduct, $product);
        $this->authorizeAdminAction('products', 'edit');
        $this->authorizeProductAccess($product);

        $categories = Category::where('status', 1)->get();
        $admin = Auth::guard('admin')->user();
        $vendors = $admin->role === 'vendor'
            ? collect()
            : Admin::query()->where('role', 'vendor')->orderBy('name')->get(['id', 'name', 'vendor_id']);
        $product->load(['attributes', 'specifications']);

        return view('admin.products.add_edit_product', [
            'product' => $product,
            'categories' => $categories,
            'vendors' => $vendors,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, $subadminIdOrProduct, $product = null)
    {
        $product = $this->resolveProduct($subadminIdOrProduct, $product);
        $this->authorizeAdminAction('products', 'edit');
        $this->authorizeProductAccess($product);
        $data = $this->validatedPayload($request, $product->id);

        $admin = Auth::guard('admin')->user();
        if (($admin->role ?? null) === 'vendor') {
            $data['vendor_id'] = (int) ($admin->vendor_id ?: $admin->id);
            $data['status'] = 0;
            $data['rejection_reason'] = null;
        } else {
            $data['vendor_id'] = (int) ($data['vendor_id'] ?? $product->vendor_id ?? 0);
            $data['status'] = 1;
            $data['rejection_reason'] = null;
        }
        $data['admin_id'] = (int) $admin->id;
        $data['admin_type'] = (string) ($admin->role ?? 'superadmin');

        $this->productService->saveProduct($data, $product->id);

        if (($admin->role ?? null) === 'vendor') {
            return $this->redirectToIndex()->with('swal_success', 'Product submitted for approval.');
        }

        return $this->redirectToIndex()->with('success_message', 'Product updated successfully.');
    }

    public function approve($subadminIdOrProduct, $product = null)
    {
        $product = $this->resolveProduct($subadminIdOrProduct, $product);
        $this->authorizeProductModeration();
        $product->status = 1;
        $product->rejection_reason = null;
        $product->admin_id = (int) Auth::guard('admin')->id();
        $product->admin_type = (string) (Auth::guard('admin')->user()?->role ?? 'superadmin');
        $product->save();

        return response()->json([
            'status' => true,
            'product_id' => $product->id,
            'product_status' => 1,
            'message' => 'Product approved successfully.',
        ]);
    }

    public function reject(Request $request, $subadminIdOrProduct, $product = null)
    {
        $product = $this->resolveProduct($subadminIdOrProduct, $product);
        $this->authorizeProductModeration();
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $product->status = 2;
        $product->rejection_reason = $data['reason'] ?? null;
        $product->admin_id = (int) Auth::guard('admin')->id();
        $product->admin_type = (string) (Auth::guard('admin')->user()?->role ?? 'superadmin');
        $product->save();

        return response()->json([
            'status' => true,
            'product_id' => $product->id,
            'product_status' => 2,
            'message' => 'Product rejected.',
        ]);
    }

    public function toggleApproval($subadminIdOrProduct, $product = null)
    {
        $product = $this->resolveProduct($subadminIdOrProduct, $product);
        $this->authorizeProductModeration();
        $product->status = (int) $product->status === 1 ? 2 : 1;
        if ((int) $product->status === 1) {
            $product->rejection_reason = null;
        }
        $product->admin_id = (int) Auth::guard('admin')->id();
        $product->admin_type = (string) (Auth::guard('admin')->user()?->role ?? 'superadmin');
        $product->save();

        return response()->json([
            'status' => true,
            'product_id' => $product->id,
            'product_status' => (int) $product->status,
            'label' => (int) $product->status === 1 ? 'Approved' : 'Rejected',
            'message' => 'Product status updated successfully.',
        ]);
    }

    public function show($subadminIdOrProduct, $product = null)
    {
        $product = $this->resolveProduct($subadminIdOrProduct, $product);
        if (request()->routeIs('subadmins.products.*')) {
            $admin = Auth::guard('admin')->user();
            return redirect()->route('subadmins.products.edit', ['subadminId' => $admin->id, 'product' => $product->id]);
        }

        return redirect()->route('products.edit', $product->id);
    }

    public function destroy($subadminIdOrProduct, $product = null)
    {
        $product = $this->resolveProduct($subadminIdOrProduct, $product);
        $this->authorizeAdminAction('products', 'full');
        $this->authorizeProductAccess($product);
        $product->delete();

        return $this->redirectToIndex()->with('success_message', 'Product deleted successfully.');
    }

    private function authorizeProductAccess(Product $product): void
    {
        $admin = Auth::guard('admin')->user();
        $isPrivileged = ($admin->role ?? null) !== 'vendor';
        $vendorKey = (int) ($admin->vendor_id ?: $admin->id);
        $ownsProduct = (int) $product->vendor_id === $vendorKey;

        abort_unless($isPrivileged || $ownsProduct, 403, 'Unauthorized product operation.');
    }

    private function resolveProduct(mixed $subadminIdOrProduct, mixed $product = null): Product
    {
        $productCandidate = $product ?? $subadminIdOrProduct;
        if ($productCandidate instanceof Product) {
            return $productCandidate;
        }

        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 401);

        $resolved = $this->products->findForAdmin((int) $productCandidate, $admin);
        abort_if(!$resolved, 404, 'Product not found.');

        return $resolved;
    }

    private function authorizeProductListAccess(): void
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 401);

        if (
            $admin->isSuperadmin()
            || $this->hasRolePermission((int) $admin->id, 'products', 'view')
            || $this->hasRolePermission((int) $admin->id, 'vendors', 'full')
        ) {
            return;
        }

        abort(403, 'Access Denied: You do not have permission for this action.');
    }

    private function authorizeProductModeration(): void
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin, 401);

        if (
            $admin->isSuperadmin()
            || $this->hasRolePermission((int) $admin->id, 'products', 'edit')
            || $this->hasRolePermission((int) $admin->id, 'vendors', 'full')
        ) {
            return;
        }

        abort(403, 'Access Denied: You do not have permission for this action.');
    }

    private function validatedPayload(Request $request, ?int $productId = null): array
    {
        $vendorIdRule = [
            'nullable',
            'integer',
            'min:0',
            function (string $attribute, mixed $value, \Closure $fail): void {
                $vendorId = (int) $value;
                if ($vendorId === 0) {
                    return;
                }

                $exists = Admin::query()->where('id', $vendorId)->where('role', 'vendor')->exists();
                if (!$exists) {
                    $fail('Selected vendor is invalid.');
                }
            },
        ];
        if ((Auth::guard('admin')->user()->role ?? null) === 'vendor') {
            $vendorIdRule = ['nullable'];
        }

        return $request->validate([
            'vendor_id' => $vendorIdRule,
            'cat_id' => ['required', 'exists:categories,cat_id'],
            'brand' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'highlights' => ['nullable'],
            'long_description' => ['nullable', 'string'],
            'manufacturer_info' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'status' => ['nullable', 'in:0,1,2'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.sku' => ['required', 'string', 'max:255'],
            'variants.*.color' => ['nullable', 'string', 'max:100'],
            'variants.*.variant_name' => ['required', 'string', 'max:255'],
            'variants.*.mrp' => ['required', 'numeric', 'min:0'],
            'variants.*.selling_price' => ['required', 'numeric', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
            'variants.*.status' => ['nullable', 'in:0,1'],
            'variant_images.*' => ['nullable', 'image', 'max:4096'],
            'specifications' => ['nullable', 'array'],
            'specifications.*.spec_key' => ['nullable', 'string', 'max:255'],
            'specifications.*.spec_value' => ['nullable', 'string'],
            'specifications.*.spec_group' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function redirectToIndex(): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        if (request()->routeIs('subadmins.products.*')) {
            return redirect()->route('subadmins.products.index', ['subadminId' => $admin->id]);
        }

        if (($admin->role ?? null) === 'vendor') {
            return redirect()->route('vendor.products.index');
        }

        return redirect()->route('products.index');
    }

    private function hasRolePermission(int $subadminId, string $module, string $action): bool
    {
        $role = AdminsRole::query()
            ->where('subadmin_id', $subadminId)
            ->where('module', $module)
            ->first();

        if (!$role) {
            return false;
        }

        return match ($action) {
            'view' => (bool) ($role->view_access || $role->edit_access || $role->full_access),
            'edit' => (bool) ($role->edit_access || $role->full_access),
            'full', 'delete' => (bool) $role->full_access,
            default => false,
        };
    }
}
