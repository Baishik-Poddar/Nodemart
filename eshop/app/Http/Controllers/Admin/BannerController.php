<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\Admin\BannerService;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function __construct(private BannerService $banners)
    {
    }

    public function index()
    {
        $banners = $this->banners->paginate(20);
        return view('admin.banners.list', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.add_edit', [
            'banner' => new Banner(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->banners->save($data);
        return redirect()->route('banners.index')->with('success_message', 'Banner created successfully.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.add_edit', [
            'banner' => $banner,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $this->validated($request, $banner->id);
        $this->banners->save($data, $banner->id);
        return redirect()->route('banners.index')->with('success_message', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner)
    {
        $this->banners->delete($banner->id);
        return redirect()->route('banners.index')->with('success_message', 'Banner deleted successfully.');
    }

    public function show(Banner $banner)
    {
        return redirect()->route('banners.edit', $banner->id);
    }

    private function validated(Request $request, ?int $bannerId = null): array
    {
        return $request->validate([
            'banner_image' => [$bannerId ? 'nullable' : 'required', 'image', 'max:4096'],
            'banner_link' => ['nullable', 'string', 'max:255'],
            'banner_title' => ['nullable', 'string', 'max:255'],
            'banner_alt' => ['nullable', 'string', 'max:255'],
            'banner_type' => ['nullable', 'in:Slider,Fix'],
            'status' => ['nullable', 'in:0,1'],
        ]);
    }
}

