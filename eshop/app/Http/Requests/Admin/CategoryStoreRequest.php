<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'cat_id')->whereNull('parent_id'),
            ],
            'cname' => 'required|string|max:255',
            'cimage' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'reference_doc' => 'nullable|file|mimes:pdf,doc,docx,txt|max:5120',
            'discount' => 'nullable|numeric',
            'cdes' => 'nullable|string',
            'curl' => 'required|string|max:255|unique:categories,curl',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'menu_status' => 'nullable|integer|in:0,1',
            'status' => 'nullable|integer|in:0,1',
        ];
    }
}
