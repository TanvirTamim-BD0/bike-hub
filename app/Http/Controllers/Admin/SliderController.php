<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\Slider;use Illuminate\Http\Request;
class SliderController extends Controller {
 public function index(){ $sliders=Slider::orderBy('sort_order')->paginate(15);return view('admin.sliders.index',compact('sliders')); }
 public function create(){return view('admin.sliders.form');}
 public function store(Request $r){$d=$r->validate(['title'=>'required|max:180','subtitle'=>'nullable|max:255','button_text'=>'nullable|max:50','button_url'=>'nullable|max:255','sort_order'=>'required|integer','status'=>'required|boolean','image'=>'required|image|max:4096']);$d['image_path']=$r->file('image')->store('sliders','public');unset($d['image']);Slider::create($d);return redirect()->route('admin.sliders.index')->with('success','Slider added.');}
 public function edit(Slider $slider){return view('admin.sliders.form',compact('slider'));}
 public function update(Request $r,Slider $slider){$d=$r->validate(['title'=>'required|max:180','subtitle'=>'nullable|max:255','button_text'=>'nullable|max:50','button_url'=>'nullable|max:255','sort_order'=>'required|integer','status'=>'required|boolean','image'=>'nullable|image|max:4096']);if($r->hasFile('image'))$d['image_path']=$r->file('image')->store('sliders','public');unset($d['image']);$slider->update($d);return redirect()->route('admin.sliders.index')->with('success','Slider updated.');}
 public function destroy(Slider $slider){$slider->delete();return back()->with('success','Slider deleted.');}
}
