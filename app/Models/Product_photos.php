<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_photos extends Model
{
    protected $fillable = ['photo','product_id'];

    public function photos2product(){
        return $this->belongsTo(Product::class);
    }
}
