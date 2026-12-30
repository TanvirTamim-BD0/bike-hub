<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\SiteSetting;use Illuminate\Http\Request;
class SettingController extends Controller {
 public function edit(){ $settings=SiteSetting::pluck('value','key');return view('admin.settings',compact('settings')); }
 public function update(Request $r){$d=$r->validate(['site_name'=>'required|max:120','phone'=>'nullable|max:40','email'=>'nullable|email|max:120','address'=>'nullable|max:255','shipping_fee'=>'required|numeric|min:0']);foreach($d as $k=>$v)SiteSetting::updateOrCreate(['key'=>$k],['value'=>$v]);return back()->with('success','Settings saved.');}
}
