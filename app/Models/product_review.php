<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product_review extends Model
{
    protected $table = 'product_reviews';

    public function user(){
        return $this->belongsTo(User::class);
    }
}
