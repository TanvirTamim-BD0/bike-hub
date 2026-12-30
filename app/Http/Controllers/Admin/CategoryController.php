<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\Category;use Illuminate\Http\Request;use Illuminate\Support\Str;
class CategoryController extends Controller {
 public function index(){ $categories=Category::latest()->paginate(20);return view('admin.categories.index',compact('categories')); }
 public function create(){return view('admin.categories.form');}
 public function store(Request $r){$d=$r->validate(['name'=>'required|max:100','status'=>'required|boolean']);$d['slug']=Str::slug($d['name']);Category::create($d);return back()->with('success','Category created.');}
 public function edit(Category $category){return view('admin.categories.form',compact('category'));}
 public function update(Request $r,Category $category){$d=$r->validate(['name'=>'required|max:100','status'=>'required|boolean']);$d['slug']=Str::slug($d['name']);$category->update($d);return back()->with('success','Category updated.');}
 public function destroy(Category $category){$category->delete();return back()->with('success','Category deleted.');}
}
