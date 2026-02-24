<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_attribute_sku extends Model
{
    protected $fillable = ['value','sku_id','product_attributes_id','product_id'];

    public function sku(){
        return $this->belongsTo(Sku::class);
    }

    public function product_attributes(){
        return $this->belongsTo(Product_attribute::class);
    }

}
