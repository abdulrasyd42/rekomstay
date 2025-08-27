<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Feature;
use App\Models\Hotel;
use App\Models\Image;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DataHotelController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');

        $hotels = Hotel::with(['facilities', 'rooms', 'images'])
            ->with(['ratedByUsers' => function ($query) {
                $query->select('users.id', 'user_ratings.rating', 'user_ratings.hotel_id');
            }])
            ->when($query, function ($q) use ($query) {
                return $q->where('name', 'like', "%$query%");
            })
            ->latest()
            ->paginate(12)
            ->through(function ($hotel) {
                // Calculate average rating and count
                $hotel->average_rating = $hotel->ratedByUsers->avg('pivot.rating') ?? 0;
                $hotel->rating_count = $hotel->ratedByUsers->count();

                return $hotel;
            });

        return view('contents.data-hotel', [
            'hotels' => $hotels,
            'searchQuery' => $query // Kirim query pencarian ke view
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

    public function create()
    {
        $hotelFacilities = Facility::latest()->get();
        $roomFeatures = Feature::latest()->get();

        return view('contents.tambah-hotel', [
            'hotelFacilities' => $hotelFacilities,
            'roomFeatures' => $roomFeatures
        ]);
    }

    public function store(Request $request)
    {
        // $request->validate()
        $hotel = Hotel::create([
            'name' => $request->hotelName,
            'address' => $request->hotelAddress,
            'location' => $request->hotelLocation,
            'description' => $request->hotelDescription,
        ]);

        foreach ($request->file('hotelImages') as $index => $image) {
            $imageExtension = $image->getClientOriginalExtension();
            $imageName = $request->hotelName . ($index + 1) . '-' . time() . '.' . $imageExtension;
            $path = $image->storeAs('images/hotel-images', $imageName, 'public');
            Image::create([
                'hotel_id' => $hotel->id,
                'filename' => 'storage/' . $path,
            ]);
        }

        foreach ($request->facilities as $facility) {
            $hotel->facilities()->attach($facility['id']);
        }

        foreach ($request->rooms as $room) {
            $roomImageExtension = $room['gambar']->getClientOriginalExtension();
            $roomImageName = $room['nama'] . '-' . time() . '.' . $roomImageExtension;
            $roomImagePath = $room['gambar']->storeAs('images/room-images', $roomImageName, 'public');

            $createdRoom = $hotel->rooms()->create([
                'name' => $room['nama'],
                'size' => $room['ukuran'],
                'bed' => $room['jumlah_bed'],
                'price' => $room['harga'],
                'description' => $room['deskripsi'],
                'image' => 'storage/' . $roomImagePath
            ]);

            foreach ($room['features'] as $feature) {
                $createdRoom->features()->attach($feature['id']);
            }
        }

        return redirect(route('data-hotel.index'))->with('success', 'Data hotel berhasil ditambahkan');
    }

    public function edit(Hotel $hotel)
    {
        // Eager load relationships untuk hotel yang spesifik
        $hotel->load(['facilities', 'rooms', 'ratedByUsers', 'images']);

        // Hitung rating
        $average = $hotel->ratedByUsers->avg('pivot.rating') ?? 0;
        $count = $hotel->ratedByUsers->count();

        // Tambahkan properti
        $hotel->average_rating = $average;
        $hotel->rating_count = $count;

        $hotelFacilities = Facility::latest()->get();
        $roomFeatures = Feature::latest()->get();

        return view('contents.edit-hotel', [
            'hotel' => $hotel,
            'hotelFacilities' => $hotelFacilities,
            'roomFeatures' => $roomFeatures,
        ]);
    }

    public function update(Request $request, Hotel $hotel)
    {
        $hotel->load(['images', 'facilities', 'rooms', 'rooms.features']);

        // Validasi input
        // $validated = $request->validate([
        //     'name' => 'required|string|max:255',
        //     'location' => 'required|string|max:255',
        //     'address' => 'required|string',
        //     'description' => 'required|string',
        //     'new_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        //     'rooms.*.image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        //     'new_rooms.*.image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        // ]);

        // Mulai transaction
        DB::beginTransaction();
        try {
            // Update data dasar hotel
            $hotel->update([
                'name' => $request->hotelName,
                'location' => $request->hotelLocation,
                'address' => $request->hotelAddress,
                'description' => $request->hotelDescription
            ]);

            // Handle upload gambar hotel baru
            if ($request->hasFile('new_images')) {
                foreach ($request->file('new_images') as $index => $image) {
                    $imageExtension = $image->getClientOriginalExtension();
                    $imageName = $request->hotelName . ($index + 1) . '-' . time() . '.' . $imageExtension;
                    $path = $image->storeAs('images/hotel-images', $imageName, 'public');

                    Image::create([
                        'hotel_id' => $hotel->id,
                        'filename' => 'storage/' . $path,
                    ]);
                }
            }

            // Handle gambar hotel yang dihapus
            if ($request->has('deleted_images')) {
                $imagesToDelete = Image::whereIn('id', $request->deleted_images)->get();
                foreach ($imagesToDelete as $image) {
                    // Hapus file dari storage
                    $filePath = str_replace('storage/', '', $image->filename);
                    Storage::disk('public')->delete($filePath);
                    // Hapus record dari database
                    $image->delete();
                }
            }

            // Handle fasilitas
            if ($request->has('deleted_facilities')) {
                $hotel->facilities()->detach($request->deleted_facilities);
            }

            // Handle fasilitas baru
            if ($request->has('new_facilities')) {
                $hotel->facilities()->attach($request->new_facilities);
            }

            // Handle kamar yang dihapus
            if ($request->has('deleted_rooms')) {
                $roomsToDelete = Room::whereIn('id', $request->deleted_rooms)->get();
                foreach ($roomsToDelete as $room) {
                    // Hapus gambar kamar dari storage
                    if ($room->image) {
                        $filePath = str_replace('storage/', '', $room->image);
                        Storage::disk('public')->delete($filePath);
                    }
                    $room->delete();
                }
            }

            // Handle kamar yang diupdate
            foreach ($request->rooms as $roomId => $roomData) {
                $room = $hotel->rooms()->findOrFail($roomId);

                $updateData = [
                    'name' => $roomData['nama'],
                    'size' => $roomData['ukuran'],
                    'bed' => $roomData['jumlah_bed'],
                    'price' => $roomData['harga'],
                    'description' => $roomData['deskripsi']
                ];

                // Handle penghapusan gambar kamar
                if (isset($roomData['image_delete'])) {
                    // Hapus gambar lama
                    if ($room->image) {
                        $filePath = str_replace('storage/', '', $room->image);
                        Storage::disk('public')->delete($filePath);
                    }
                    $updateData['image'] = null;
                }

                // Handle upload gambar kamar baru
                if (isset($roomData['image']) && $roomData['image'] instanceof UploadedFile) {
                    // Hapus gambar lama jika ada
                    if ($room->image) {
                        $filePath = str_replace('storage/', '', $room->image);
                        Storage::disk('public')->delete($filePath);
                    }

                    // Upload gambar baru
                    $imageExtension = $roomData['image']->getClientOriginalExtension();
                    $imageName = $roomData['nama'] . '-' . time() . '.' . $imageExtension;
                    $path = $roomData['image']->storeAs('images/room-images', $imageName, 'public');
                    $updateData['image'] = 'storage/' . $path;
                }

                // Update data kamar
                $room->update($updateData);

                // Handle fitur kamar
                if (isset($roomData['deleted_features'])) {
                    $room->features()->detach($roomData['deleted_features']);
                }

                if (isset($roomData['existing_features'])) {
                    $room->features()->sync($roomData['existing_features']);
                }

                if (isset($roomData['new_features'])) {
                    $room->features()->attach($roomData['new_features']);
                }
            }

            // Handle kamar baru
            if ($request->has('new_rooms')) {
                foreach ($request->new_rooms as $newRoom) {
                    // Upload gambar kamar baru
                    $imageExtension = $newRoom['image']->getClientOriginalExtension();
                    $imageName = $newRoom['nama'] . '-' . time() . '.' . $imageExtension;
                    $path = $newRoom['image']->storeAs('images/room-images', $imageName, 'public');

                    $createdRoom = $hotel->rooms()->create([
                        'name' => $newRoom['nama'],
                        'size' => $newRoom['ukuran'],
                        'bed' => $newRoom['jumlah_bed'],
                        'price' => $newRoom['harga'],
                        'description' => $newRoom['deskripsi'],
                        'image' => 'storage/' . $path
                    ]);

                    // Tambahkan fitur kamar baru
                    if (isset($newRoom['features'])) {
                        $createdRoom->features()->attach($newRoom['features']);
                    }
                }
            }

            DB::commit();
            return redirect()->route('data-hotel.index')->with('success', 'Hotel berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui hotel: ' . $e->getMessage());
        }
    }

    public function destroy(Hotel $hotel)
    {
        DB::beginTransaction();
        try {
            // Hapus semua gambar hotel
            foreach ($hotel->images as $image) {
                // Hapus file dari storage
                $filePath = str_replace('storage/', '', $image->filename);
                Storage::disk('public')->delete($filePath);
                // Hapus record dari database
                $image->delete();
            }

            // Hapus semua kamar dan gambar kamar
            foreach ($hotel->rooms as $room) {
                // Hapus gambar kamar jika ada
                if ($room->image) {
                    $roomImagePath = str_replace('storage/', '', $room->image);
                    Storage::disk('public')->delete($roomImagePath);
                }

                // Hapus semua relasi fitur kamar
                $room->features()->detach();

                // Hapus kamar itu sendiri
                $room->delete();
            }

            // Hapus relasi fasilitas hotel
            $hotel->facilities()->detach();

            // Hapus rating hotel (jika ada relasi ratedByUsers)
            if (method_exists($hotel, 'ratedByUsers')) {
                $hotel->ratedByUsers()->detach();
            }

            // Hapus hotel itu sendiri
            $hotel->delete();

            DB::commit();

            return redirect()->route('data-hotel.index')
                ->with('success', 'Hotel dan semua data terkait berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus hotel: ' . $e->getMessage());
        }
    }
}
