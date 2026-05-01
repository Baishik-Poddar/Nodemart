<?php
namespace App\Services\Admin;

use App\Models\Category;
use App\Models\AdminsRole;
use Illuminate\Support\Facades\Auth;

class CategoryService 
{
    public function categories()
    {
        $categories = Category::with('parentcategory')->get();
        $admin = Auth::guard('admin')->user();
        $status = "success";
        $message = "";
        $categoriesModule = [];

        // Admin has full access
        if ($admin->role == "admin") 
        {
            $categoriesModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1,
            ];
        } 
        else 
        {   // Subadmin access
            $categoriesModuleCount = AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'categories'
            ])->count();

            if ($categoriesModuleCount == 0) {
                $status = "error";
                $message = "This feature is restricted for you!";
            } else {
                $categoriesModule = AdminsRole::where([
                    'subadmin_id' => $admin->id,
                    'module' => 'categories'
                ])->first()->toArray();
            }
        }

        return [
            "categories" => $categories,
            "categoriesModule" => $categoriesModule,
            "status" => $status,
            "message" => $message
        ];
    }

    public function deleteCategoryMedia(Category $category, string $mediaType): array
    {
        $map = [
            'image' => ['column' => 'cimage', 'directory' => 'category_img'],
            'reference_doc' => ['column' => 'reference_doc', 'directory' => 'category_docs'],
        ];

        if (!isset($map[$mediaType])) {
            return ['success' => false, 'message' => 'Invalid media type.'];
        }

        $column = $map[$mediaType]['column'];
        $directory = $map[$mediaType]['directory'];
        $fileName = $category->{$column};

        if (empty($fileName)) {
            return ['success' => false, 'message' => 'No file found to delete.'];
        }

        $filePath = public_path($directory . DIRECTORY_SEPARATOR . $fileName);
        if (!file_exists($filePath)) {
            $category->{$column} = null;
            $category->save();

            return ['success' => true, 'message' => 'File reference removed.'];
        }

        unlink($filePath);
        $category->{$column} = null;
        $category->save();

        return ['success' => true, 'message' => 'File deleted successfully.'];
    }
}
