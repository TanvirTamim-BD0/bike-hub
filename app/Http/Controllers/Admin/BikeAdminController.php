<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Bike; use App\Models\Brand; use App\Models\Category; use Illuminate\Http\Request; use Illuminate\Support\Str;
class BikeAdminController extends Controller {
 public function index(){ $bikes=Bike::with('brand')->latest()->paginate(15);return view('admin.bikes.index',compact('bikes')); }
 public function create(){ $brands=Brand::all();$categories=Category::all();return view('admin.bikes.form',compact('brands','categories')); }
 public function store(Request $r){$data=$this->validateBike($r);$data['slug']=Str::slug($data['title']).'-'.Str::random(5);$bike=Bike::create($data);$this->images($r,$bike);return redirect()->route('admin.bikes.index')->with('success','Bike created.');}
 public function edit(Bike $bike){$brands=Brand::all();$categories=Category::all();return view('admin.bikes.form',compact('bike','brands','categories'));}
 public function update(Request $r,Bike $bike){$data=$this->validateBike($r);$data['slug']=Str::slug($data['title']).'-'.$bike->id;$bike->update($data);$this->images($r,$bike);return redirect()->route('admin.bikes.index')->with('success','Bike updated.');}
 public function destroy(Bike $bike){$bike->delete();return back()->with('success','Bike deleted.');}
 private function validateBike(Request $r){return $r->validate(['brand_id'=>'required|exists:brands,id','category_id'=>'required|exists:categories,id','title'=>'required|string|max:180','model_name'=>'nullable|string|max:120','year'=>'required|integer|min:1980|max:'.(date('Y')+1),'engine_cc'=>'required|integer|min:1','mileage'=>'nullable|integer|min:0','condition'=>'required|in:excellent,good,fair','fuel_type'=>'required|string|max:30','transmission'=>'required|string|max:30','color'=>'nullable|string|max:50','price'=>'required|numeric|min:1','old_price'=>'nullable|numeric|min:0','description'=>'required|string','location'=>'required|string|max:120','featured'=>'nullable|boolean','status'=>'required|in:draft,published,reserved,sold','stock'=>'required|integer|min:0']);}
 private function images(Request $r,Bike $bike){if($r->hasFile('images'))foreach($r->file('images') as $i=>$image){$path=$image->store('bikes','public');$bike->images()->create(['image_path'=>$path,'sort_order'=>$i,'is_primary'=>$i===0]);}}
}
