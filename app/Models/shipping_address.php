<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shipping_address extends Model
{
    use HasFactory;
    protected $table = 'shipping_addresses';

    public function order(){
        return $this->belongsTo(order::class);
    }
}
