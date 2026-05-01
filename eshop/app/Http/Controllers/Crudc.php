<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class Crudc extends Controller
{
    // Homepages
    public function display_home()
    {
        return view("a");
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
