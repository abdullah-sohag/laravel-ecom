<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class w_shipping_methods extends Model
{
    protected $fillable = [
        'weight',
        'charge',
        'state_id',
    ];
}
