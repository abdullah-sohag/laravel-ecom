<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class postcategory extends Model
{
    protected $table = 'postcategories';

    public function nextCategory(){
        return $this->hasMany(postcategory::class,'parent_id');
    }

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
