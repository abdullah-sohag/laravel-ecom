<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Product extends Model
{
    protected $fillable = ['name','short_description','description','img','category_id','brand_id'];

    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function brand(){
        return $this->belongsTo(Product_Brand::class);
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
