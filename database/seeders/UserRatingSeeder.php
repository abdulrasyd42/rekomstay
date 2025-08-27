<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $hotels = Hotel::all();

        // Jika belum ada user, buat dummy user
        if ($users->isEmpty()) {
            $users = User::factory()->count(5)->create();
        }

        // Untuk setiap user, beri rating ke 2-3 hotel
        foreach ($users as $user) {
            $hotelIds = $hotels->random(rand(4, 5))->pluck('id');

            foreach ($hotelIds as $hotelId) {
                // Hindari duplikat entry
                DB::table('user_ratings')->updateOrInsert(
                    ['user_id' => $user->id, 'hotel_id' => $hotelId],
                    [
                        'rating' => rand(3, 5), // rating 3-5
                        'comment' => fake()->sentence(),
                    ]
                );
            }
        }
    }
}
