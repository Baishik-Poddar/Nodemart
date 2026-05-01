<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $table="categories";
    protected $primaryKey="cat_id";
    protected $fillable = [
        'parent_id',
        'cname',
        'cimage',
        'reference_doc',
        'discount',
        'cdes',
        'curl',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'menu_status',
        'status',
    ];
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'cat_id')
            ->select('cat_id', 'cname', 'curl')
            ->where('status', 1)
            ->orderBy('cat_id', 'ASC');
    }

    public function parentcategory()
    {
        return $this->parent();
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'cat_id', 'cat_id');
    }

}
