<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Services\Admin\BrandService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class BrandController extends Controller
{
    public function __construct(private BrandService $brands)
    {
    }

    public function index()
    {
        $brands = $this->brands->paginate(20);
        return view('admin.brands.list', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.add_edit', [
            'brand' => new Brand(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->brands->save($data);
        return $this->redirectToBrandIndex()->with('success_message', 'Brand created successfully.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.add_edit', [
            'brand' => $brand,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $this->validated($request, $brand->id);
        $this->brands->save($data, $brand->id);
        return $this->redirectToBrandIndex()->with('success_message', 'Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        $this->brands->delete($brand->id);
        return $this->redirectToBrandIndex()->with('success_message', 'Brand deleted successfully.');
    }

    public function show(Brand $brand)
    {
        return redirect()->route('brands.edit', $brand->id);
    }

    private function validated(Request $request, ?int $brandId = null): array
    {
        return $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'brand_url' => ['required', 'string', 'max:255', 'unique:brands,brand_url,' . ($brandId ?? 'NULL') . ',id'],
            'brand_description' => ['nullable', 'string'],
            'brand_image' => [$brandId ? 'nullable' : 'nullable', 'image', 'max:4096'],
            'brand_logo' => ['nullable', 'image', 'max:4096'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'status' => ['nullable', 'in:0,1'],
        ]);
    }

    private function redirectToBrandIndex(): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        if (($admin->role ?? null) === 'subadmin') {
            return redirect()->route('subadmins.brands.index', ['subadminId' => $admin->id]);
        }

        return redirect()->route('brands.index');
    }
}

