<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\HotelImage;

class Hotel extends Model
{
    use HasFactory;

protected $fillable = ['name', 'location', 'amenities', 'slug', 'description'];

    protected $casts = [
        'amenities' => 'array',
    ];

    // Automatically generate slug when creating or updating a hotel
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($hotel) {
            if (empty($hotel->slug)) {
                $hotel->slug = Str::slug($hotel->name);
            }
        });

        static::updating(function ($hotel) {
            if (empty($hotel->slug)) {
                $hotel->slug = Str::slug($hotel->name);
            }
        });
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
    public function images()
{
    return $this->hasMany(HotelImage::class);
}
}
