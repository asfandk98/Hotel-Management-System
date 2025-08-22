<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

protected $fillable = [
    'hotel_id',
    'title',      // not 'name'
    'room_type',  // not 'type'
    'guests',     // add if in DB
    'size',
    'price',
    'image',
    'status',
    'description', // if exists in DB
];
public function blockedDates()
{
    return $this->hasMany(BlockedDate::class);
}

public function hotel()
{
    return $this->belongsTo(Hotel::class);
}
}
