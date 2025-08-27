<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'address',
        'location',
        'description',
    ];


    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'hotel_facilities');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    // app/Models/Hotel.php
    public function userRatings()
    {
        return $this->belongsToMany(User::class, 'user_ratings')
            ->withPivot('rating', 'comment', 'created_at')
            ->orderBy('pivot_created_at', 'desc');
    }

    // Helper methods
    public function getAverageRatingAttribute()
    {
        return $this->userRatings()->avg('user_ratings.rating') ?? 0;
    }

    public function getRatingCountAttribute()
    {
        return $this->userRatings()->count();
    }

    public function ratedByUsers()
    {
        return $this->belongsToMany(User::class, 'user_ratings')
            ->withPivot('rating', 'comment')
            ->withTimestamps();
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }
}
