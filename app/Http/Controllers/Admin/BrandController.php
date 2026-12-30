<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\Brand;use Illuminate\Http\Request;use Illuminate\Support\Str;
class BrandController extends Controller {
 public function index(){ $brands=Brand::latest()->paginate(20);return view('admin.brands.index',compact('brands')); }
 public function create(){return view('admin.brands.form');}
 public function store(Request $r){$d=$r->validate(['name'=>'required|max:100','status'=>'required|boolean']);$d['slug']=Str::slug($d['name']);Brand::create($d);return back()->with('success','Brand created.');}
 public function edit(Brand $brand){return view('admin.brands.form',compact('brand'));}
 public function update(Request $r,Brand $brand){$d=$r->validate(['name'=>'required|max:100','status'=>'required|boolean']);$d['slug']=Str::slug($d['name']);$brand->update($d);return back()->with('success','Brand updated.');}
 public function destroy(Brand $brand){$brand->delete();return back()->with('success','Brand deleted.');}
}
