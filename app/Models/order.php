<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class order extends Model
{
    use HasFactory;
    protected $table = 'orders';

    public function users(){
        return $this->belongsTo(User::class);
    }

    public function orderItems(){
        return $this->hasMany(order_item::class);
    }

    public function shipping(){
        return $this->hasOne(shipping_address::class);
    }

    public function transaction(){
        return $this->hasOne(transaction::class);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function($model){
           if(empty($model->uuid)){
                $model->uuid = Str::uuid();
           } 
        });
    }
}
