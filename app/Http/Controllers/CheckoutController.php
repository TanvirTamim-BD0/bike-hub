<?php
namespace App\Http\Controllers;
use App\Models\Bike;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CheckoutController extends Controller {
 public function store(Request $request){
  $data=$request->validate(['customer_name'=>'required|string|max:120','phone'=>'required|string|max:30','address'=>'required|string|max:500','payment_method'=>'required|in:cod','notes'=>'nullable|string|max:1000']);
  $cart=session('cart',[]); abort_if(empty($cart),400,'Cart is empty');
  $order=DB::transaction(function() use($cart,$data,$request){
   $bikes=Bike::whereIn('id',array_keys($cart))->lockForUpdate()->get();
   abort_if($bikes->count()!==count($cart),400,'Bike unavailable');
   foreach($bikes as $bike) abort_unless($bike->status==='published' && $bike->stock>0,409,'Bike already sold');
   $subtotal=$bikes->sum('price');
   $order=Order::create(['user_id'=>$request->user()->id,'order_number'=>'BH'.strtoupper(uniqid()),'customer_name'=>$data['customer_name'],'phone'=>$data['phone'],'address'=>$data['address'],'subtotal'=>$subtotal,'shipping_fee'=>0,'total'=>$subtotal,'payment_method'=>'cod','payment_status'=>'pending','status'=>'pending','notes'=>$data['notes']??null]);
   foreach($bikes as $bike){$order->items()->create(['bike_id'=>$bike->id,'bike_title'=>$bike->title,'price'=>$bike->price,'quantity'=>1]);$bike->update(['status'=>'reserved','stock'=>0]);}
   return $order;
  });
  session()->forget('cart');
  return redirect()->route('orders.mine')->with('success','Order placed. Order #'.$order->order_number);
 }
}
