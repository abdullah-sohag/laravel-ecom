<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sku extends Model
{
    protected $fillable = ['SKU','regular_price','sales_price','weight','quantity','img','product_id'];

    public function s_product(){
        return $this->belongsTo(Product::class);
    }

    public function sku2attribute(){
        return $this->hasMany(Product_attribute::class);
    }

    public function product_attribute_sku(){
        return $this->hasMany(Product_attribute_sku::class);
    }
}
