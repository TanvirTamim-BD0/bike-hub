<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;use App\Models\User;use App\Models\Brand;use App\Models\Category;use App\Models\SiteSetting;
class DatabaseSeeder extends Seeder {
 public function run():void{
 User::updateOrCreate(['email'=>'admin@bikehub.test'],['name'=>'BikeHub Admin','password'=>'password','is_admin'=>true]);
 foreach(['Honda','Yamaha','Suzuki','Bajaj','TVS','Runner','Hero','Kawasaki'] as $name)Brand::firstOrCreate(['slug'=>strtolower($name)],['name'=>$name,'status'=>true]);
 foreach(['Commuter','Sports','Scooter','Cruiser','Touring'] as $name)Category::firstOrCreate(['slug'=>strtolower($name)],['name'=>$name,'status'=>true]);
 foreach(['site_name'=>'BikeHub','phone'=>'01700000000','email'=>'hello@bikehub.test','address'=>'Dhaka, Bangladesh','shipping_fee'=>'0'] as $key=>$value)SiteSetting::updateOrCreate(['key'=>$key],['value'=>$value]);
 }
}
