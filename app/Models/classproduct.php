<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class classproduct extends Model
{
    protected $table = 'classproducts';

    public function product(){
        return $this->belongsToMany(Product::class);
    }
}
