<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class transaction extends Model
{
    protected $table = 'transactions';

    public function order(){
        return $this->belongsTo(order::class);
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
