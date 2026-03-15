<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_attribute extends Model
{
    protected $fillable = ['name','product_id'];

    public function attr_product(){
        return $this->belongsTo(Product::class);
    }

    public function product_attribute_skus(){
        return $this->hasMany(Product::class);
    }
    public function attributeValue(){
        return $this->hasMany(Product_attribute_sku::class);
    }
}
