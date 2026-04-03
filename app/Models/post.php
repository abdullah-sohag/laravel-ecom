<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class post extends Model
{
    protected $table = 'posts';

    public function postComents(){
        return $this->hasMany(postcomment::class);
    }

    public function postcategory(){
        return $this->belongsTo(postcategory::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function tags(){
        return $this->belongsToMany(tag::class);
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
