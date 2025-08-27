<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $hotels = Hotel::with('ratedByUsers', 'rooms') // eager load user ratings
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($hotel) {
                $average = $hotel->ratedByUsers->avg('pivot.rating') ?? 0;
                $count = $hotel->ratedByUsers->count();

                // Tambahkan properti ke objek hotel
                $hotel->average_rating = $average;
                $hotel->rating_count = $count;

                return $hotel;
            });

        return view('contents.beranda', [
            'hotels' => $hotels
        ]);
    }
}
