<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class postcategory extends Model
{
    protected $table = 'postcategories';

    use Sluggable;
    public function Sluggable():array
    {
        return [
            'slug'=>[
                'source'=>'name',
                'onUpdate' => true,
            ]
        ];
    }

}
