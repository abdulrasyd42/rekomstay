<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Feature;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HotelRecommendationController extends Controller
{
    public function index()
    {
        $hotels = Hotel::with([
            'facilities',
            'ratedByUsers' => function ($query) {
                $query->select('users.id'); // minimize columns
            }
        ])
            ->latest() // urutkan berdasarkan created_at desc
            ->get()
            ->map(function ($hotel) {
                $average = $hotel->ratedByUsers->avg('pivot.rating') ?? 0;
                $count = $hotel->ratedByUsers->count();

                $hotel->average_rating = $average;
                $hotel->rating_count = $count;

                return $hotel;
            });

        return view('contents.rekomendasi-hotel', [
            'hotels' => $hotels,
            'facilities' => Facility::latest()->get(),
            'features' => Feature::latest()->get(),
        ]);
    }

    public function recommend(Request $request)
    {
        $selectedLocation = $request->input('location');
        $selectedItems = $request->input('facilities', []);
        $minRating = $request->input('min_rating', 0);

        // Pisahkan facility & feature ID dari input
        $selectedFacilityIds = collect($selectedItems)->filter(fn($val) => str_starts_with($val, 'facility_'))
            ->map(fn($val) => (int) str_replace('facility_', '', $val))->toArray();

        $selectedFeatureIds = collect($selectedItems)->filter(fn($val) => str_starts_with($val, 'feature_'))
            ->map(fn($val) => (int) str_replace('feature_', '', $val))->toArray();

        // Ambil semua ID master (urutan penting untuk vektor!)
        $allFacilityIds = Facility::pluck('id')->map(fn($id) => 'facility_' . $id)->toArray();
        $allFeatureIds  = Feature::pluck('id')->map(fn($id) => 'feature_' . $id)->toArray();

        $fullReference = array_merge($allFacilityIds, $allFeatureIds);

        // Vektor preferensi user
        $userVector = array_map(function ($item) use ($selectedItems) {
            return in_array($item, $selectedItems) ? 1 : 0;
        }, $fullReference);

        // Ambil semua hotel
        $hotels = Hotel::with(['facilities', 'rooms.features', 'ratedByUsers'])
            ->when($selectedLocation, fn($q) => $q->where('location', $selectedLocation))
            ->get();

        // Proses cosine similarity
        $recommended = $hotels->filter(function ($hotel) use (
            $minRating,
            $userVector,
            $fullReference
        ) {
            $avgRating = $hotel->ratedByUsers->avg('pivot.rating') ?? 0;
            if ($avgRating < $minRating) return false;

            // Ambil fitur & fasilitas hotel
            $facilityIds = $hotel->facilities->pluck('id')->map(fn($id) => 'facility_' . $id)->toArray();
            $featureIds = $hotel->rooms->flatMap(fn($room) => $room->features->pluck('id'))
                ->unique()->map(fn($id) => 'feature_' . $id)->toArray();

            $hotelFullIds = array_merge($facilityIds, $featureIds);

            $hotelVector = array_map(function ($item) use ($hotelFullIds) {
                return in_array($item, $hotelFullIds) ? 1 : 0;
            }, $fullReference);

            // Hitung cosine similarity
            $dot = 0;
            $userMag = 0;
            $hotelMag = 0;
            foreach ($userVector as $i => $val) {
                $dot += $val * $hotelVector[$i];
                $userMag += $val ** 2;
                $hotelMag += $hotelVector[$i] ** 2;
            }

            $denominator = sqrt($userMag) * sqrt($hotelMag);
            $similarity = $denominator == 0 ? 0 : $dot / $denominator;

            $hotel->similarity = $similarity;
            $hotel->average_rating = $avgRating;

            return $similarity > 0;
        })->sortByDesc('similarity');

        return view('contents.rekomendasi-hotel', [
            'hotels' => $recommended,
            'selectedLocation' => $selectedLocation,
            'selectedFacilities' => $selectedItems,
            'minRating' => $minRating,
            'facilities' => Facility::latest()->get(),
            'features' => Feature::latest()->get(),
        ]);
    }


    public function show(Hotel $hotel)
    {
        $hotel->with(['userRatings' => function ($query) {
            $query->select('users.id', 'users.name', 'user_ratings.rating', 'user_ratings.comment', 'user_ratings.created_at');
        }])
            ->withAvg('userRatings as average_rating', 'user_ratings.rating')
            ->withCount('userRatings as rating_count')
            ->get();

        return view('contents.detailhotel', [
            'hotel' => $hotel
        ]);
    }

    // HotelController.php
    public function rate(Request $request, Hotel $hotel)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:500'
        ]);

        // Cek apakah user sudah memberikan rating sebelumnya
        $existingRating = DB::table('user_ratings')
            ->where('user_id',  Auth::user()->id)
            ->where('hotel_id', $hotel->id)
            ->first();

        if ($existingRating) {
            // Update rating yang sudah ada
            DB::table('user_ratings')
                ->where('id', $existingRating->id)
                ->update([
                    'rating' => $request->rating,
                    'comment' => $request->comment,
                    'updated_at' => now()
                ]);
        } else {
            // Tambahkan rating baru
            DB::table('user_ratings')->insert([
                'user_id' => Auth::user()->id,
                'hotel_id' => $hotel->id,
                'rating' => $request->rating,
                'comment' => $request->comment,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
