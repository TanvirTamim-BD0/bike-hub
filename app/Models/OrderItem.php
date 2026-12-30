<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model {
 protected $fillable=['order_id','bike_id','bike_title','price','quantity'];
 public function bike(){return $this->belongsTo(Bike::class);}
}
