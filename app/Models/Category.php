<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name','parent_id','image'];

    public function products(){
        return $this->hasMany(Product::class);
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
