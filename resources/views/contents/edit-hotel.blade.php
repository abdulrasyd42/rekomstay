<!-- resources/views/hotels/edit.blade.php -->
@extends('layouts.main')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Data Hotel</h1>
            <p class="mt-2 text-gray-600">Perbarui informasi hotel dan fasilitasnya</p>
        </div>

        @if (session('error'))
        <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800" role="alert">
            <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
            </svg>
            <span class="sr-only">Info</span>
            <div>
                <span class="font-medium">Error!</span>
                {{session('error')}}
            </div>
        </div>
        @endif

        <form action="{{ route('data-hotel.update', $hotel->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Informasi Dasar Hotel -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Dasar Hotel</h2>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="hotelName" class="block text-sm font-medium text-gray-700 mb-2">Nama Hotel</label>
                            <input type="text" name="hotelName" id="hotelName" value="{{ old('hotelName', $hotel->name) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan nama hotel" required>
                        </div>

                        <div>
                            <label for="hotelLocation" class="block text-sm font-medium text-gray-700 mb-2">Kecamatan</label>
                            <input type="text" name="hotelLocation" id="hotelLocation" value="{{ old('hotelLocation', $hotel->location) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan kecamatan" required>
                        </div>
                    </div>

                    <div>
                        <label for="hotelAddress" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                        <textarea name="hotelAddress" id="hotelAddress" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Masukkan alamat lengkap hotel" required>{{ old('hotelAddress', $hotel->address) }}</textarea>
                    </div>

                    <div>
                        <label for="hotelDescription" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Hotel</label>
                        <textarea name="hotelDescription" id="hotelDescription" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Masukkan deskripsi hotel" required>{{ old('hotelDescription', $hotel->description) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Gambar Hotel -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Gambar Hotel</h2>
                    <p class="mt-1 text-sm text-gray-500">Gambar yang sudah diupload:</p>
                </div>
                <div class="p-6">
                    <div id="gambar-container">
                        @foreach($hotel->images as $index => $image)
                        <div class="gambar-item space-y-4 p-4 border border-gray-200 rounded-md mb-4">
                            <div class="flex items-center">
                                <img src="{{ asset($image->filename) }}" class="h-20 w-20 object-cover rounded">
                                <div class="ml-4">
                                    <p class="text-sm text-gray-700">Gambar {{ $index + 1 }}</p>
                                    <input type="hidden" name="existing_images[]" value="{{ $image->id }}">
                                </div>
                                <button type="button" onclick="hapusGambar(this, {{ $image->id }})"
                                    class="ml-auto px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700">
                                    Hapus
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Input untuk gambar baru -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tambah Gambar Baru</label>
                        <div id="new-images-container">
                            <div class="new-image-item mb-4">
                                <input type="file" name="new_images[]" accept="image/*"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <button type="button" onclick="tambahInputGambar()"
                            class="mt-2 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            + Tambah Gambar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Fasilitas Umum -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Fasilitas Umum Hotel</h2>
                </div>
                <div class="p-6">
                    <div id="fasilitas-container">
                        @foreach($hotel->facilities as $index => $facility)
                        <div class="fasilitas-item space-y-4 p-4 border border-gray-200 rounded-md mb-4">
                            <div class="flex justify-between items-center">
                                <h3 class="text-md font-medium text-gray-700">Fasilitas {{ $index + 1 }}</h3>
                                <button type="button" onclick="hapusFasilitas(this, {{ $facility->id }})"
                                    class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                    Hapus
                                </button>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas</label>
                                <select name="existing_facilities[{{ $facility->id }}]" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @foreach($hotelFacilities as $hf)
                                    <option value="{{ $hf->id }}" {{ $hf->id == $facility->id ? 'selected' : '' }}>{{ $hf->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Input untuk fasilitas baru -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tambah Fasilitas Baru</label>
                        <div id="new-facilities-container">
                            <!-- Akan diisi oleh JavaScript -->
                        </div>
                        <button type="button" onclick="tambahFasilitasBaru()"
                            class="mt-2 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            + Tambah Fasilitas
                        </button>
                    </div>
                </div>
            </div>

            <!-- Data Kamar -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Data Kamar</h2>
                </div>
                <div class="p-6">
                    <div id="kamar-container">
                        @foreach($hotel->rooms as $room)
                        <div class="kamar-item space-y-6 p-6 border border-gray-200 rounded-md bg-gray-50 mb-6">
                            <input type="hidden" name="rooms[{{ $room->id }}][id]" value="{{ $room->id }}">

                            <div class="flex justify-between items-center">
                                <h3 class="text-md font-semibold text-gray-800">Kamar {{ $loop->iteration }}</h3>
                                <button type="button" onclick="hapusKamar(this, {{ $room->id }})"
                                    class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                    Hapus
                                </button>
                            </div>

                            <!-- Informasi Dasar Kamar -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Kamar
                                    </label>
                                    <input type="text" name="rooms[{{ $room->id }}][nama]" value="{{ old('rooms.'.$room->id.'.nama', $room->name) }}" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                        placeholder="Deluxe Room">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Ukuran (m²)
                                    </label>
                                    <input type="number" name="rooms[{{ $room->id }}][ukuran]" value="{{ old('rooms.'.$room->id.'.ukuran', $room->size) }}" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                        placeholder="25">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Jumlah Bed
                                    </label>
                                    <input type="number" name="rooms[{{ $room->id }}][jumlah_bed]" value="{{ old('rooms.'.$room->id.'.jumlah_bed', $room->bed) }}" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                        placeholder="1">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Harga Kamar (Rp)
                                    </label>
                                    <input type="number" name="rooms[{{ $room->id }}][harga]" value="{{ old('rooms.'.$room->id.'.harga', $room->price) }}" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                        placeholder="500000">
                                </div>
                            </div>

                            <!-- Gambar Kamar -->
                            <div class="border-t border-gray-200 pt-4">
                                <h4 class="text-sm font-semibold text-gray-800 mb-3">Gambar Kamar</h4>
                                @if($room->image)
                                <div class="flex items-center mb-4">
                                    <img src="{{ asset($room->image) }}" class="h-20 w-32 object-cover rounded">
                                    <div class="ml-4">
                                        <p class="text-sm text-gray-700">Gambar saat ini</p>
                                        <input type="hidden" name="rooms[{{ $room->id }}][existing_image]" value="{{ $room->image }}">
                                    </div>
                                    <button type="button" onclick="hapusGambarKamar(this)"
                                        class="ml-auto px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700">
                                        Hapus
                                    </button>
                                </div>
                                @endif
                                <input type="file" name="rooms[{{ $room->id }}][image]" accept="image/*"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <p class="mt-1 text-xs text-gray-500">Upload gambar baru akan mengganti gambar lama</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Kamar</label>
                                <textarea name="rooms[{{ $room->id }}][deskripsi]" rows="3" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                    placeholder="Deskripsi lengkap kamar">{{ old('rooms.'.$room->id.'.deskripsi', $room->description) }}</textarea>
                            </div>

                            <!-- Fitur Kamar -->
                            <div class="border-t border-gray-200 pt-4">
                                <h4 class="text-sm font-semibold text-gray-800 mb-3">Fitur Kamar</h4>
                                <div class="fitur-kamar-container" data-room-id="{{ $room->id }}">
                                    @foreach($room->features as $featureIndex => $feature)
                                    <div class="fitur-kamar-item gap-4 p-3 border border-gray-300 rounded-md bg-white mb-2">
                                        <div class="flex items-end">
                                            <div class="flex-1">
                                                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Fitur</label>
                                                <select name="rooms[{{ $room->id }}][existing_features][{{ $feature->id }}]" required
                                                    class="w-full px-2 py-1.5 border border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                                    @foreach($roomFeatures as $rf)
                                                    <option value="{{ $rf->id }}" {{ $rf->id == $feature->id ? 'selected' : '' }}>{{ $rf->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="button" onclick="hapusFitur(this, {{ $feature->id }})"
                                                class="ml-2 px-2 py-1.5 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" onclick="tambahFiturKamar({{ $room->id }})"
                                    class="mt-2 px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                                    + Tambah Fitur
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Input untuk kamar baru -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tambah Kamar Baru</label>
                        <div id="new-rooms-container">
                            <!-- Akan diisi oleh JavaScript -->
                        </div>
                        <button type="button" onclick="tambahKamarBaru()"
                            class="mt-4 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            + Tambah Kamar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('data-hotel.index') }}"
                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Counter untuk elemen baru
    let newImageCounter = 0;
    let newFacilityCounter = 0;
    let newRoomCounter = 0;
    let newFeatureCounters = {};

    // Fungsi untuk menambah input gambar baru
    function tambahInputGambar() {
        const container = document.getElementById('new-images-container');
        const newItem = document.createElement('div');
        newItem.className = 'new-image-item mb-4';
        newItem.innerHTML = `
            <div class="flex items-center">
                <input type="file" name="new_images[]" accept="image/*"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <button type="button" onclick="hapusElement(this)" 
                        class="ml-2 px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    Hapus
                </button>
            </div>
        `;
        container.appendChild(newItem);
        newImageCounter++;
    }

    // Fungsi untuk menambah fasilitas baru
    function tambahFasilitasBaru() {
        const container = document.getElementById('new-facilities-container');
        const newItem = document.createElement('div');
        newItem.className = 'fasilitas-item space-y-4 p-4 border border-gray-200 rounded-md mb-4';
        newItem.innerHTML = `
            <div class="flex justify-between items-center">
                <h3 class="text-md font-medium text-gray-700">Fasilitas Baru</h3>
                <button type="button" onclick="hapusElement(this)" 
                        class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                    Hapus
                </button>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas</label>
                <select name="new_facilities[${newFacilityCounter}]" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">--pilih fasilitas hotel--</option>
                    @foreach($hotelFacilities as $facility)
                    <option value="{{ $facility->id }}">{{$facility->name}}</option>
                    @endforeach
                </select>
            </div>
        `;
        container.appendChild(newItem);
        newFacilityCounter++;
    }

    // Fungsi untuk menambah kamar baru
    function tambahKamarBaru() {
        const container = document.getElementById('new-rooms-container');
        const newItem = document.createElement('div');
        newItem.className = 'kamar-item space-y-6 p-6 border border-gray-200 rounded-md bg-gray-50 mb-6';

        // Inisialisasi counter fitur untuk kamar ini dimulai dari 1 (karena sudah ada 1 fitur default)
        newFeatureCounters[newRoomCounter] = 1;

        newItem.innerHTML = `
        <div class="flex justify-between items-center">
            <h3 class="text-md font-semibold text-gray-800">Kamar Baru</h3>
            <button type="button" onclick="hapusElement(this)" 
                    class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                Hapus
            </button>
        </div>
        
        <!-- Informasi Dasar Kamar -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kamar</label>
                <input type="text" name="new_rooms[${newRoomCounter}][nama]" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                       placeholder="Deluxe Room">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran (m²)</label>
                <input type="number" name="new_rooms[${newRoomCounter}][ukuran]" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                       placeholder="25">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bed</label>
                <input type="number" name="new_rooms[${newRoomCounter}][jumlah_bed]" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                       placeholder="1">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Kamar (Rp)</label>
                <input type="number" name="new_rooms[${newRoomCounter}][harga]" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                       placeholder="500000">
            </div>
        </div>

        <!-- Deskripsi Kamar -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Kamar</label>
            <textarea name="new_rooms[${newRoomCounter}][deskripsi]" rows="3" required
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                      placeholder="Deskripsi lengkap kamar"></textarea>
        </div>

        <!-- Gambar Kamar -->
        <div class="border-t border-gray-200 pt-4">
            <h4 class="text-sm font-semibold text-gray-800 mb-3">Gambar Kamar</h4>
            <input type="file" name="new_rooms[${newRoomCounter}][image]" accept="image/*" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <p class="mt-1 text-xs text-gray-500">Format: jpg, png (max 2MB)</p>
        </div>

        <!-- Fitur Kamar -->
        <div class="border-t border-gray-200 pt-4">
            <h4 class="text-sm font-semibold text-gray-800 mb-3">Fitur Kamar</h4>
            <div class="fitur-kamar-container" data-new-room-index="${newRoomCounter}">
                <!-- Fitur default pertama -->
                <div class="fitur-kamar-item gap-4 p-3 border border-gray-300 rounded-md bg-white mb-2">
                    <div class="flex items-end">
                        <div class="flex-1">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Nama Fitur</label>
                            <select name="new_rooms[${newRoomCounter}][features][0]" required
                                    class="w-full px-2 py-1.5 border border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                <option value="">--pilih fitur kamar--</option>
                                @foreach($roomFeatures as $feature)
                                <option value="{{ $feature->id }}">{{ $feature->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" onclick="hapusElement(this)" 
                                class="ml-2 px-2 py-1.5 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
            <button type="button" onclick="tambahFiturKamarBaru(${newRoomCounter})"
                    class="mt-2 px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                + Tambah Fitur
            </button>
        </div>
    `;

        container.appendChild(newItem);
        newRoomCounter++;
    }

    // Fungsi untuk menambah fitur pada kamar yang sudah ada
    function tambahFiturKamar(roomId) {
        // Perbaikan selektor - tambahkan titik sebelum kelas fitur-kamar-container
        const container = document.querySelector(`.fitur-kamar-container[data-room-id="${roomId}"]`);

        if (!container) {
            console.error('Container not found for room ID:', roomId);
            return;
        }

        const newItem = document.createElement('div');
        newItem.className = 'fitur-kamar-item gap-4 p-3 border border-gray-300 rounded-md bg-white mb-2';
        newItem.innerHTML = `
        <div class="flex items-end">
            <div class="flex-1">
                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Fitur</label>
                <select name="rooms[${roomId}][new_features][]" required
                        class="w-full px-2 py-1.5 border border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="">--pilih fitur kamar--</option>
                    @foreach($roomFeatures as $feature)
                    <option value="{{ $feature->id }}">{{ $feature->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" onclick="hapusElement(this)" 
                    class="ml-2 px-2 py-1.5 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                Hapus
            </button>
        </div>
    `;

        container.appendChild(newItem);
    }

    // Fungsi untuk menambah fitur kamar baru
    function tambahFiturKamarBaru(roomIndex) {
        const container = document.querySelector(`[data-new-room-index="${roomIndex}"]`);
        const featureIndex = newFeatureCounters[roomIndex];

        const newItem = document.createElement('div');
        newItem.className = 'fitur-kamar-item gap-4 p-3 border border-gray-300 rounded-md bg-white mb-2';
        newItem.innerHTML = `
            <div class="flex items-end">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nama Fitur</label>
                    <select name="new_rooms[${roomIndex}][features][${featureIndex}]" required
                            class="w-full px-2 py-1.5 border border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <option value="">--pilih fitur kamar--</option>
                        @foreach($roomFeatures as $feature)
                        <option value="{{ $feature->id }}">{{ $feature->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" onclick="hapusElement(this)" 
                        class="ml-2 px-2 py-1.5 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                    Hapus
                </button>
            </div>
        `;

        container.appendChild(newItem);
        newFeatureCounters[roomIndex]++;
    }

    // Fungsi untuk menghapus elemen
    function hapusElement(button) {
        button.closest('.new-image-item, .fasilitas-item, .kamar-item, .fitur-kamar-item').remove();
    }

    // Fungsi untuk menandai gambar yang akan dihapus
    function hapusGambar(button, imageId) {
        const container = button.closest('.gambar-item');
        container.innerHTML = `
            <input type="hidden" name="deleted_images[]" value="${imageId}">
            <p class="text-sm text-gray-500">Gambar akan dihapus</p>
        `;
    }

    // Fungsi serupa untuk fasilitas, kamar, dan fitur kamar
    function hapusFasilitas(button, facilityId) {
        const container = button.closest('.fasilitas-item');
        container.innerHTML = `
            <input type="hidden" name="deleted_facilities[]" value="${facilityId}">
            <p class="text-sm text-gray-500">Fasilitas akan dihapus</p>
        `;
    }

    // function hapusKamar(button, roomId) {
    //     const container = button.closest('.kamar-item');
    //     container.innerHTML = `
    //         <input type="hidden" name="deleted_rooms[]" value="${roomId}">
    //         <p class="text-sm text-gray-500">Kamar akan dihapus</p>
    //     `;
    // }

    function hapusFitur(button, featureId) {
        const container = button.closest('.fitur-kamar-item');
        container.innerHTML = `
            <input type="hidden" name="deleted_features[]" value="${featureId}">
            <p class="text-sm text-gray-500">Fitur akan dihapus</p>
        `;
    }

    // Fungsi untuk menghapus gambar kamar
    function hapusGambarKamar(button) {
        const container = button.closest('.flex.items-center');
        container.innerHTML = `
            <input type="hidden" name="${button.closest('.kamar-item').querySelector('input[name*="[image]"]').name}_delete" value="1">
            <p class="text-sm text-gray-500">Gambar akan dihapus</p>
        `;
    }

    // Fungsi untuk menghapus kamar
    function hapusKamar(button, roomId) {
        const container = button.closest('.kamar-item');
        container.innerHTML = `
            <input type="hidden" name="deleted_rooms[]" value="${roomId}">
            <p class="text-sm text-gray-500">Kamar akan dihapus</p>
        `;
    }
</script>
@endsection