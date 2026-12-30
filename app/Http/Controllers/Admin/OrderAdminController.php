<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\Order;use Illuminate\Http\Request;
class OrderAdminController extends Controller {
 public function index(){ $orders=Order::with('items')->latest()->paginate(20);return view('admin.orders.index',compact('orders')); }
 public function update(Request $r,Order $order){$d=$r->validate(['status'=>'required|in:pending,confirmed,processing,completed,cancelled','payment_status'=>'required|in:pending,paid,refunded']);$order->update($d);if($d['status']==='cancelled')foreach($order->items as $item)if($item->bike)$item->bike->update(['status'=>'published','stock'=>1]);return back()->with('success','Order updated.');}
}
