<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bike extends Model {
    use HasFactory;
    protected $fillable = ['brand_id','category_id','title','slug','model_name','year','engine_cc','mileage','condition','fuel_type','transmission','color','price','old_price','description','location','featured','status','stock'];
    protected $casts = ['featured'=>'boolean','price'=>'decimal:2','old_price'=>'decimal:2'];
    public function brand(){ return $this->belongsTo(Brand::class); }
    public function category(){ return $this->belongsTo(Category::class); }
    public function images(){ return $this->hasMany(BikeImage::class)->orderBy('sort_order'); }
    public function primaryImage(){ return $this->hasOne(BikeImage::class)->where('is_primary',true); }
}
