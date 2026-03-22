<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class f_shipping_methods extends Model
{
    protected $fillable = [
        'charge',
        'cart_amount',
        'qty',
        'is_weight_class',
        'state_id',
    ];
}
