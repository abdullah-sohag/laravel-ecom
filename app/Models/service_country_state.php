<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class service_country_state extends Model
{
    protected $fillable = ['state','status','service_country_id'];

    public function country(){
        return $this->belongsTo(service_country::class);
    }
}
