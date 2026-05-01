<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepositoryInterface $products,
        private ProductService $productService
    ) {
    }

    public function index()
    {
        $vendor = Auth::guard('admin')->user();
        $products = $this->products->paginatedForAdmin($vendor, 20);
        return view('vendor.products.list', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('vendor.products.add_edit', [
            'product' => new Product(),
            'categories' => $categories,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedPayload($request);
        $vendor = Auth::guard('admin')->user();
        $data['vendor_id'] = (int) ($vendor->vendor_id ?: $vendor->id);
        $data['admin_id'] = (int) $vendor->id;
        $data['admin_type'] = 'vendor';
        $data['status'] = 0;
        $data['rejection_reason'] = null;

        $this->productService->saveProduct($data);

        return redirect()->route('vendor.products.index')->with('swal_success', 'Product submitted for approval.');
    }

    public function edit(int $id)
    {
        $vendor = Auth::guard('admin')->user();
        $product = $this->products->findForAdmin($id, $vendor);
        abort_if(!$product, 404);
        $vendorId = (int) ($vendor->vendor_id ?: $vendor->id);
        abort_unless((int) $product->vendor_id === $vendorId, 403, 'Forbidden: product does not belong to this vendor.');

        $categories = Category::where('status', 1)->get();
        $product->load(['attributes', 'specifications']);

        return view('vendor.products.add_edit', [
            'product' => $product,
            'categories' => $categories,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $vendor = Auth::guard('admin')->user();
        $product = $this->products->findForAdmin($id, $vendor);
        abort_if(!$product, 404);
        $vendorId = (int) ($vendor->vendor_id ?: $vendor->id);
        abort_unless((int) $product->vendor_id === $vendorId, 403, 'Forbidden: product does not belong to this vendor.');

        $data = $this->validatedPayload($request, $product->id);
        $data['vendor_id'] = $vendorId;
        $data['admin_id'] = (int) $vendor->id;
        $data['admin_type'] = 'vendor';
        $data['status'] = 0;
        $data['rejection_reason'] = null;

        $this->productService->saveProduct($data, $product->id);

        return redirect()->route('vendor.products.index')->with('swal_success', 'Product submitted for approval.');
    }

    public function destroy(int $id)
    {
        $vendor = Auth::guard('admin')->user();
        $product = $this->products->findForAdmin($id, $vendor);
        abort_if(!$product, 404);
        $vendorId = (int) ($vendor->vendor_id ?: $vendor->id);
        abort_unless((int) $product->vendor_id === $vendorId, 403, 'Forbidden: product does not belong to this vendor.');

        $product->delete();

        return redirect()->route('vendor.products.index')->with('success_message', 'Product deleted successfully.');
    }

    public function show(int $id)
    {
        return redirect()->route('vendor.products.edit', $id);
    }

    private function validatedPayload(Request $request, ?int $productId = null): array
    {
        return $request->validate([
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
}

