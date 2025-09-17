<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        
        'title',
        'description',
        'porfolio_link',
        'portfolio_image',
    ];
}
