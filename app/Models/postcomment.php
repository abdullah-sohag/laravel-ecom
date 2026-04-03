<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class postcomment extends Model
{
    protected $table = 'postcomments';

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function replay(){
        return $this->hasMany(postcomment::class);
    }
}
