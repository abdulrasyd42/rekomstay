<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'hotel_id',
        'name',
        'size',
        'bed',
        'price',
        'description',
        'image',
    ];

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'room_features');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
