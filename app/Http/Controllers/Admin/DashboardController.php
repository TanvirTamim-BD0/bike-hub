<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Bike; use App\Models\Order; use App\Models\User;
class DashboardController extends Controller {
 public function index(){return view('admin.dashboard',['bikeCount'=>Bike::count(),'orderCount'=>Order::count(),'customerCount'=>User::where('is_admin',false)->count(),'revenue'=>Order::where('status','completed')->sum('total'),'orders'=>Order::latest()->take(8)->get()]);}
}
