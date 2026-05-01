<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Services\Admin\CmsPageService;
use Illuminate\Http\Request;

class CmsPageController extends Controller
{
    public function __construct(private CmsPageService $pages)
    {
    }

    public function index()
    {
        $pages = $this->pages->paginate(20);
        return view('admin.cms_pages.list', compact('pages'));
    }

    public function create()
    {
        return view('admin.cms_pages.add_edit', [
            'page' => new CmsPage(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->pages->save($data);
        return redirect()->route('cms-pages.index')->with('success_message', 'CMS page created successfully.');
    }

    public function edit(CmsPage $cms_page)
    {
        return view('admin.cms_pages.add_edit', [
            'page' => $cms_page,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, CmsPage $cms_page)
    {
        $data = $this->validated($request, $cms_page->id);
        $this->pages->save($data, $cms_page->id);
        return redirect()->route('cms-pages.index')->with('success_message', 'CMS page updated successfully.');
    }

    public function destroy(CmsPage $cms_page)
    {
        $this->pages->delete($cms_page->id);
        return redirect()->route('cms-pages.index')->with('success_message', 'CMS page deleted successfully.');
    }

    public function show(CmsPage $cms_page)
    {
        return redirect()->route('cms-pages.edit', $cms_page->id);
    }

    private function validated(Request $request, ?int $pageId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255', 'unique:cms_pages,url,' . ($pageId ?? 'NULL') . ',id'],
            'description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'status' => ['nullable', 'in:0,1'],
        ]);
    }
}

