<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_Brand extends Model
{
    protected $fillable = ['brand','image'];

    public function b_products(){
        return $this->hasMany(Product::class);
    }
}
