<?php
namespace App\Http\Controllers;
use App\Models\Bike;
use App\Models\Slider;
use App\Models\Brand;
use App\Models\Category;
use App\Models\SiteSetting;
class HomeController extends Controller {
 public function index(){
  $sliders=Slider::where('status',1)->orderBy('sort_order')->get();
  $featured=Bike::with(['brand','primaryImage'])->where('status','published')->where('featured',1)->latest()->take(8)->get();
  $latest=Bike::with(['brand','primaryImage'])->where('status','published')->latest()->take(12)->get();
  $brands=Brand::where('status',1)->orderBy('name')->get();
  $categories=Category::where('status',1)->orderBy('name')->get();
  $settings=SiteSetting::pluck('value','key');
  return view('home',compact('sliders','featured','latest','brands','categories','settings'));
 }
}
