<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;
use App\Models\Facility;
use App\Models\Feature;
use App\Models\Room;

class HotelFacilitySeeder extends Seeder
{
    public function run(): void
    {
        // Buat fasilitas umum
        $facilities = [
            [
                'name' => 'WiFi',
                'icon' => 'fa fa-wifi',
                'color' => 'gray'
            ],
            [
                'name' => 'Kolam Renang',
                'icon' => 'fa fa-water-ladder',
                'color' => 'blue'
            ],
            [
                'name' => 'Parkir',
                'icon' => 'fa fa-square-parking',
                'color' => 'purple'
            ],
            [
                'name' => 'Layanan Kamar',
                'icon' => 'fa fa-bell-concierge',
                'color' => 'pink'
            ],
            [
                'name' => 'Pusat Kebugaran',
                'icon' => 'fa fa-dumbbell',
                'color' => 'orange'
            ],
            [
                'name' => 'Taman',
                'icon' => 'fa fa-dungeon',
                'color' => 'red'
            ],
        ];

        // Buat fitur kamar
        $features = [
            [
                'name' => 'Shower',
                'icon' => 'fa fa-shower',
                'color' => 'gray'
            ],
            [
                'name' => 'Bathtub',
                'icon' => 'fa fa-bath',
                'color' => 'amber'
            ],
            [
                'name' => 'Televisi',
                'icon' => 'fa fa-tv',
                'color' => 'blue'
            ],
            [
                'name' => 'Telepon',
                'icon' => 'fa fa-phone',
                'color' => 'pink'
            ],
            [
                'name' => 'Water Heater',
                'icon' => 'fa fa-fire',
                'color' => 'purple'
            ],
            [
                'name' => 'Dispenser',
                'icon' => 'fa fa-glass-water-droplet',
                'color' => 'yellow'
            ],
            [
                'name' => 'Sofa',
                'icon' => 'fa fa-couch',
                'color' => 'orange'
            ],
            [
                'name' => 'AC',
                'icon' => 'fa fa-snowflake',
                'color' => 'red'
            ],
            [
                'name' => 'Kulkas',
                'icon' => 'fa fa-boxes-packaging',
                'color' => 'emerald'
            ],
            [
                'name' => 'Breakfast',
                'icon' => 'fa fa-utensils',
                'color' => 'indigo'
            ],
        ];

        // Insert fasilitas
        foreach ($facilities as $facility) {
            Facility::firstOrCreate([
                'name' => $facility['name'],
                'icon' => $facility['icon'],
                'color' => $facility['color'],
            ]);
        }

        // Insert fitur
        foreach ($features as $feature) {
            Feature::firstOrCreate([
                'name' => $feature['name'],
                'icon' => $feature['icon'],
                'color' => $feature['color'],
            ]);
        }

        // Buat 5 hotel
        $hotels = [
            [
                'name' => 'Hotel Merdeka',
                'address' => 'Jl. Sudirman No.1, Surakarta',
                'location' => 'Jebres',
                'description' => 'Hotel nyaman di pusat kota dengan akses mudah ke mall dan stasiun.'
            ],
            [
                'name' => 'Hotel Nusantara',
                'address' => 'Jl. Slamet Riyadi No.12, Surakarta',
                'location' => 'Laweyan',
                'description' => 'Fasilitas lengkap dengan layanan ramah dan dekat tempat wisata.'
            ],
            [
                'name' => 'Hotel Pusaka',
                'address' => 'Jl. Ahmad Yani No.5, Surakarta',
                'location' => 'Banjarsari',
                'description' => 'Harga terjangkau dan cocok untuk backpacker maupun keluarga.'
            ],
            [
                'name' => 'Hotel Mega Indah',
                'address' => 'Jl. Adi Sucipto No.8, Surakarta',
                'location' => 'Serengan',
                'description' => 'Hotel mewah dengan fasilitas premium dan restoran internasional.'
            ],
            [
                'name' => 'Hotel Santika Solo',
                'address' => 'Jl. Gajah Mada No.99, Surakarta',
                'location' => 'Pasar Kliwon',
                'description' => 'Dekat bandara dan terminal, cocok untuk perjalanan bisnis.'
            ],
        ];

        foreach ($hotels as $index => $hotelData) {
            $hotel = Hotel::create($hotelData);

            // Assign 3-5 fasilitas acak
            $facilityIds = Facility::inRandomOrder()->limit(rand(3, 5))->pluck('id');
            $hotel->facilities()->attach($facilityIds);

            // Tambahkan 2 gambar untuk setiap hotel
            $hotel->images()->createMany([
                ['filename' => "storage/images/hotel.jpg"],
                ['filename' => "storage/images/kamar1.jpg"],
                ['filename' => "storage/images/kamar2.jpg"],
            ]);
        }

        // Buat 5 kamar
        $rooms = [
            [
                'hotel_id' => 1,
                'name' => 'Standar Room',
                'size' => '5',
                'bed' => '1',
                'price' => 450000,
                'description' => 'Lorem ipsum dolor sit amet.',
                'image' => 'storage/images/kamar1.jpg'
            ],
            [
                'hotel_id' => 2,
                'name' => 'Superior Room',
                'size' => '5',
                'bed' => '2',
                'price' => 550000,
                'description' => 'Lorem ipsum dolor sit amet.',
                'image' => 'storage/images/kamar2.jpg'
            ],
            [
                'hotel_id' => 3,
                'name' => 'Deluxe Room',
                'size' => '10',
                'bed' => '3',
                'price' => 650000,
                'description' => 'Lorem ipsum dolor sit amet.',
                'image' => 'storage/images/kamar1.jpg'
            ],
            [
                'hotel_id' => 4,
                'name' => 'Twin Room',
                'size' => '10',
                'bed' => '2',
                'price' => 500000,
                'description' => 'Lorem ipsum dolor sit amet.',
                'image' => 'storage/images/kamar2.jpg'
            ],
            [
                'hotel_id' => 5,
                'name' => 'Single Room',
                'size' => '6',
                'bed' => '1',
                'price' => 480000,
                'description' => 'Lorem ipsum dolor sit amet.',
                'image' => 'storage/images/kamar1.jpg'
            ],
        ];

        foreach ($rooms as $room) {
            $room = Room::create($room);

            $featureIds = Feature::inRandomOrder()->limit(rand(3, 5))->pluck('id');
            $room->features()->attach($featureIds);
        }
    }
}
