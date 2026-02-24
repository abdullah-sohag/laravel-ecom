<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_attribute extends Model
{
    protected $fillable = ['name','product_id'];

    public function product_attribute_skus(){
        return $this->hasMany(Product_attribute_sku::class);
    }
}
