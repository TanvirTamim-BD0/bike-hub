<?php
namespace App\Http\Controllers;
use App\Models\Bike;
use Illuminate\Http\Request;
class CartController extends Controller {
 public function index(){
  $ids=session('cart',[]); $bikes=Bike::with('primaryImage')->whereIn('id',array_keys($ids))->get();
  return view('cart',compact('bikes','ids'));
 }
 public function add(Bike $bike){
  abort_unless($bike->status==='published' && $bike->stock>0,404);
  $cart=session('cart',[]); $cart[$bike->id]=1; session(['cart'=>$cart]);
  return back()->with('success','Bike added to cart.');
 }
 public function remove(Bike $bike){
  $cart=session('cart',[]); unset($cart[$bike->id]); session(['cart'=>$cart]);
  return back()->with('success','Bike removed.');
 }
}
