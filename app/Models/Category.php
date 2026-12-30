<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model {
 protected $fillable=['name','slug','status'];
 public function bikes(){return $this->hasMany(Bike::class);}
}
