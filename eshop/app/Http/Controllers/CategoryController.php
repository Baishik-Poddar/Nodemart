<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesAdminModule;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\Admin\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CategoryController extends Controller
{
    use AuthorizesAdminModule;

    private CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorizeAdminAction('categories', 'view');
        Session::put('page', 'categories');
        $categories = Category::with('parent')->orderBy('cat_id', 'desc')->get();

        return view('admin.categories.list', [
            'cats' => $categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdminAction('categories', 'edit');
        Session::put('page', 'categories');
        $categories = Category::whereNull('parent_id')->orderBy('cname', 'asc')->get();

        return view('admin.categories.index', [
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryStoreRequest $request)
    {
        $this->authorizeAdminAction('categories', 'edit');
        $validated = $request->validated();

        if ($request->hasFile('cimage')) {
            $validated['cimage'] = $this->uploadCategoryFile($request->file('cimage'), 'category_img');
        }

        if ($request->hasFile('reference_doc')) {
            $validated['reference_doc'] = $this->uploadCategoryFile($request->file('reference_doc'), 'category_docs');
        }

        $validated['discount'] = $validated['discount'] ?? 0.0;
        $validated['menu_status'] = $validated['menu_status'] ?? 1;
        $validated['status'] = $validated['status'] ?? 1;

        Category::create($validated);

        return $this->redirectToCategoryList()->with('success_message', 'Category added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id = null)
    {
        $this->authorizeAdminAction('categories', 'edit');
        $categoryId = $id ?? request('eid');
        $category = Category::find($categoryId);

        if (!$category) {
            return $this->redirectToCategoryList();
        }

        $categories = Category::whereNull('parent_id')
            ->where('cat_id', '!=', $category->cat_id)
            ->orderBy('cname', 'asc')
            ->get();

        return view('admin.categories.edit', [
            'cdata' => $category,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryUpdateRequest $request, string $id = null)
    {
        $this->authorizeAdminAction('categories', 'edit');
        $categoryId = $id ?? $request->id;
        $category = Category::find($categoryId);

        if (!$category) {
            return $this->redirectToCategoryList();
        }

        $validated = $request->validated();

        if ($request->hasFile('cimage')) {
            $this->deleteCategoryFile('category_img', $category->cimage);
            $validated['cimage'] = $this->uploadCategoryFile($request->file('cimage'), 'category_img');
        }

        if ($request->hasFile('reference_doc')) {
            $this->deleteCategoryFile('category_docs', $category->reference_doc);
            $validated['reference_doc'] = $this->uploadCategoryFile($request->file('reference_doc'), 'category_docs');
        }

        $category->update($validated);

        return $this->redirectToCategoryList()->with('success_message', 'Category updated successfully.');
    }

    /**
     * Toggle category status via AJAX.
     */
    public function toggleStatus(Request $request)
    {
        $this->authorizeAdminAction('categories', 'edit');
        $validated = $request->validate([
            'id' => 'required|integer|exists:categories,cat_id',
        ]);

        $category = Category::find($validated['id']);
        $category->status = $category->status ? 0 : 1;
        $category->save();

        return response()->json([
            'success' => true,
            'status' => (int) $category->status,
            'status_label' => $category->status ? 'Active' : 'Inactive',
        ]);
    }

    public function deleteImage(Request $request, int $id)
    {
        $this->authorizeAdminAction('categories', 'edit');
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['success' => false, 'message' => 'Category not found.'], 404);
        }

        $result = $this->categoryService->deleteCategoryMedia($category, 'image');

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function deleteReferenceDocument(Request $request, int $id)
    {
        $this->authorizeAdminAction('categories', 'edit');
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['success' => false, 'message' => 'Category not found.'], 404);
        }

        $result = $this->categoryService->deleteCategoryMedia($category, 'reference_doc');

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id = null)
    {
        $this->authorizeAdminAction('categories', 'full');
        $categoryId = $id ?? request('did');
        $category = Category::find($categoryId);

        if (!$category) {
            return $this->redirectToCategoryList();
        }

        $this->deleteCategoryFile('category_img', $category->cimage);
        $this->deleteCategoryFile('category_docs', $category->reference_doc);
        Product::where('cat_id', $category->cat_id)->delete();
        $category->delete();

        return $this->redirectToCategoryList()->with('success_message', 'Category deleted successfully.');
    }

    private function uploadCategoryFile($file, string $directory): string
    {
        $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
        $file->move(public_path($directory), $fileName);

        return $fileName;
    }

    private function deleteCategoryFile(string $directory, ?string $fileName): void
    {
        if (empty($fileName)) {
            return;
        }

        $filePath = public_path($directory . DIRECTORY_SEPARATOR . $fileName);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    private function redirectToCategoryList(): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        if (($admin->role ?? null) === 'subadmin') {
            return redirect()->route('subadmins.categories.index', ['subadminId' => $admin->id]);
        }

        return redirect()->route('list-cat');
    }
}
