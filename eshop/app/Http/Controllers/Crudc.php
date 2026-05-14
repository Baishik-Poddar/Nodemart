<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class Crudc extends Controller
{
    // Homepages
    public function display_home()
    {
        $vendorProductSummary = Product::query()
            ->selectRaw('vendor_id, SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as pending_count, SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as approved_count')
            ->where('vendor_id', '>', 0)
            ->groupBy('vendor_id')
            ->orderByDesc('pending_count')
            ->with('vendor.vendorProfile')
            ->get();

        $platformPendingCount = Product::query()->where('vendor_id', 0)->where('status', 0)->count();
        $platformApprovedCount = Product::query()->where('vendor_id', 0)->where('status', 1)->count();
        $totalPendingProducts = Product::query()->where('status', 0)->count();
        $totalApprovedProducts = Product::query()->where('status', 1)->count();
        $totalRejectedProducts = Product::query()->where('status', 2)->count();

        return view("a", compact(
            'vendorProductSummary',
            'platformPendingCount',
            'platformApprovedCount',
            'totalPendingProducts',
            'totalApprovedProducts',
            'totalRejectedProducts'
        ));
    }
    // Categories
    public function addcategory()
    {
        return view("addcat");
    }
     public function listcategory()
    {
        $d=Category::all();
        return view("listcat")->with(["cats"=>$d]);
    }
    public function inscat(Request $r)
    {
        $cn = $r->cname;
        $cd = $r->cdescr;

        $obj= new Category();
        $obj->cname=$cn;
        $obj->cdes=$cd;
        $obj->save();
        return redirect(route('list-cat'));
    }
    public function delcat($did)
    {
        $id = $did;
        $obj = Category::find($id);
        if ($obj) {
            $obj->delete();
        }

        return redirect(route('list-cat'));
    }
    public function editcategory($eid)
    {
        $cdata = Category::find($eid);
        if (! $cdata) {
            return redirect(route('list-cat'));
        }
        return view ('editcat')->with(["cdata"=>$cdata]);
    }
    public function updatecat(Request $r)
    {
        $cn = $r->cname;
        $cd = $r->cdescr;
        $id= $r->id;
        $obj = Category::find($id);
        $obj->cname=$cn;
        $obj->cdes=$cd;
        $obj->update();
        return redirect(route('list-cat'));
    }
}
