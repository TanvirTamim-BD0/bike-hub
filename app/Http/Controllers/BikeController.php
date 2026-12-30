<?php
namespace App\Http\Controllers;
use App\Models\Bike;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
class BikeController extends Controller {
 public function index(Request $request){
  $query=Bike::with(['brand','primaryImage'])->where('status','published');
  if($request->filled('q')) $query->where('title','like','%'.$request->q.'%');
  if($request->filled('brand')) $query->where('brand_id',$request->brand);
  if($request->filled('category')) $query->where('category_id',$request->category);
  if($request->filled('min')) $query->where('price','>=',$request->min);
  if($request->filled('max')) $query->where('price','<=',$request->max);
  if($request->filled('sort') && $request->sort==='low') $query->orderBy('price');
  elseif($request->sort==='high') $query->orderByDesc('price');
  else $query->latest();
  $bikes=$query->paginate(12)->withQueryString();
  $brands=Brand::where('status',1)->get(); $categories=Category::where('status',1)->get();
  return view('bikes.index',compact('bikes','brands','categories'));
 }
 public function show(Bike $bike){
  abort_unless($bike->status==='published',404);
  $bike->load(['brand','category','images']);
  $related=Bike::with(['brand','primaryImage'])->where('status','published')->where('brand_id',$bike->brand_id)->whereKeyNot($bike->id)->take(4)->get();
  return view('bikes.show',compact('bike','related'));
 }
}
