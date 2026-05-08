<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Banner;
use App\Models\Product;
use App\Services\Vendor\VendorOnboardingService;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function __construct(private VendorOnboardingService $vendorOnboarding)
    {
    }

    public function index()
    {
        $categories = Category::orderBy('cname')->get();
        $sliderBanners = Banner::where('status', 1)->where('banner_type', 'Slider')->latest()->take(5)->get();
        $fixedBanners = Banner::where('status', 1)->where('banner_type', 'Fix')->latest()->take(4)->get();
        $products = Product::with(['category', 'attributes'])
            ->withMin('attributes', 'selling_price')
            ->where('status', 1)
            ->orderByDesc('id')
            ->take(12)
            ->get();

        return view('store.index', [
            'categories' => $categories,
            'sliderBanners' => $sliderBanners,
            'fixedBanners' => $fixedBanners,
            'products' => $products,
        ]);
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category');
        $sort = $request->input('sort', 'default');
        $perPage = (int) $request->input('show', 12);
        if (! in_array($perPage, [12, 24, 36], true)) {
            $perPage = 12;
        }

        $categories = Category::orderBy('cname')->get();

        $query = Product::query()
            ->with(['category', 'attributes'])
            ->withMin('attributes', 'selling_price')
            ->where('status', 1);

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('products.name', 'like', '%'.$q.'%')
                    ->orWhere('products.long_description', 'like', '%'.$q.'%')
                    ->orWhere('products.brand', 'like', '%'.$q.'%')
                    ->orWhereHas('category', function ($c) use ($q) {
                        $c->where('cname', 'like', '%'.$q.'%');
                    });
            });
        }

        if ($categoryId !== null && $categoryId !== '') {
            $query->where('cat_id', $categoryId);
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('attributes_min_selling_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('attributes_min_selling_price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderByDesc('id');
        }

        $products = $query->paginate($perPage)->withQueryString();

        return view('store.search', [
            'categories' => $categories,
            'products' => $products,
            'q' => $q,
            'categoryId' => $categoryId,
            'sort' => $sort,
            'perPage' => $perPage,
        ]);
    }

    public function product(Product $product)
    {
        $categories = Category::orderBy('cname')->get();
        $product->load(['category', 'attributes', 'specifications', 'images', 'vendor']);
        $relatedProducts = Product::with(['category', 'attributes'])
            ->withMin('attributes', 'selling_price')
            ->where('status', 1)
            ->where('cat_id', $product->cat_id)
            ->where('id', '!=', $product->id)
            ->take(8)
            ->get();

        return view('store.product', [
            'categories' => $categories,
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function showBecomeSeller()
    {
        $categories = Category::orderBy('cname')->get();
        return view('store.become-seller', compact('categories'));
    }

    public function submitSellerApplication(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:vendor_applications,email', 'unique:admins,email'],
            'mobile' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'shop_contact' => ['nullable', 'string', 'max:255'],
            'shop_address' => ['nullable', 'string', 'max:255'],
            'gst_number' => ['required', 'string', 'max:100', 'unique:vendor_applications,gst_number', 'unique:vendor_profiles,gst_number'],
            'pan_number' => ['required', 'string', 'max:100', 'unique:vendor_applications,pan_number', 'unique:vendor_profiles,pan_number'],
        ]);

        $this->vendorOnboarding->submitApplication($validated);

        return redirect()->route('store.vendor.apply')
            ->with('success', 'Your seller application has been submitted. Our team will contact you soon.');
    }
}
