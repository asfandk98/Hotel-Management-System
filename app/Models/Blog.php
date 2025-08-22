<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
  protected $fillable = [
    'title',
    'slug',
    'image',
    'content',
    'category_id',
    'meta_description',
    'short_description',
    'publisher',
    'views',
    'is_live',
];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}