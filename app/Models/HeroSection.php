<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'subtitle',
        'title',
        'description',
        'image',
        'button_1_text',
        'button_1_link',
        'button_2_text',
        'button_2_link',
    ];
}
