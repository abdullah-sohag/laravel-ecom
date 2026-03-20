<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class footer_address extends Model
{
    protected $fillable = [
        'address',
        'phone',
        'email',
        'twiter',
        'facebook',
        'youtube',
        'linkdin',
        'telegram',
        'instagram',
    ];
}
