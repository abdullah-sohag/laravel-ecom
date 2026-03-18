<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class coupon extends Model
{
    protected $fillable = ['coupon_code','coupon_type','coupon_value','cart_value','expiry_date'];
}
