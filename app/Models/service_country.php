<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class service_country extends Model
{
    protected $fillable = ['country_name','status'];

    public function states(){
        return $this->hasMany(service_country_state::class);
    }
}
