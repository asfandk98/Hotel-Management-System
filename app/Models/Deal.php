<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 'original_price', 'discounted_price', 'features', 'category'
    ];

    protected $casts = [
        'features' => 'array',
    ];
}