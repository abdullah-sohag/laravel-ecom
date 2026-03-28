<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    //`

    use Sluggable;
    public function Sluggable():array
    {
        return [
            'slug'=>[
                'source'=>'title',
                'onUpdate' => true,
            ]
        ];
    }
}
