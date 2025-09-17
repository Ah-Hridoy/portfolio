<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'name',
        'title', 
        'sub_title', 
        'description', 
        'profile_image',
        'picture_2',
        'cv'
    ];
}
