<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'color',
    ];

    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'room_features');
    }
}
