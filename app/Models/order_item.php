<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order_item extends Model
{
    use HasFactory;
    protected $table = 'order_items';

    public function order(){
        return $this->belongsTo(order::class);
    }
    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function sku(){
        return $this->belongsTo(Sku::class);
    }
}
