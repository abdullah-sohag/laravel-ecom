<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Product extends Model
{
    protected $fillable = ['name','short_description','description','img','category_id','brand_id'];

    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function brand(){
        return $this->belongsTo(Product_Brand::class);
    }
    public function product2sku(){
        return $this->hasMany(Sku::class);
    }

    public function product2attribute(){
        return $this->hasMany(Product_attribute::class);
    }

    public function product2attribute2sku(){
        return $this->hasMany(Product_attribute_sku::class);
    }

    public function product2photos(){
        return $this->hasMany(Product_photos::class);
    }
    
    public function orders(){
        return $this->hasMany(order_item::class);
    }

    public function reviews(){
        return $this->hasMany(product_review::class);
    }

    public function productClass(){
        return $this->belongsToMany(classproduct::class);
    }

    use Sluggable;
    public function Sluggable():array
    {
        return [
            'slug'=>[
                'source'=>'name',
                'onUpdate' => true,
            ]
        ];
    }
}
