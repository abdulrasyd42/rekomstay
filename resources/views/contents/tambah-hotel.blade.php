@extends('layouts.main')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Tambah Hotel Baru</h1>
            <p class="mt-2 text-gray-600">Lengkapi informasi hotel dan fasilitasnya</p>
        </div>

        <form action="{{ route('data-hotel.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Informasi Dasar Hotel -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Dasar Hotel</h2>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="hotelName" class="block text-sm font-medium text-gray-700 mb-2">Nama Hotel</label>
                            <input type="text" name="hotelName" id="hotelName"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan nama hotel" required>
                        </div>

                        <div>
                            <label for="hotelLocation" class="block text-sm font-medium text-gray-700 mb-2">Kecamatan</label>
                            <input type="text" name="hotelLocation" id="hotelLocation"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan kecamatan" required>
                        </div>
                    </div>

                    <div>
                        <label for="hotelAddress" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                        <textarea name="hotelAddress" id="hotelAddress" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Masukkan alamat lengkap hotel" required></textarea>
                    </div>

                    <div>
                        <label for="hotelDescription" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Hotel</label>
                        <textarea name="hotelDescription" id="hotelDescription" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Masukkan deskripsi hotel" required></textarea>
                    </div>
                </div>
            </div>

            <!-- Gambar Hotel -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Gambar Hotel</h2>
                </div>
                <div class="p-6">
                    <div id="gambar-container">
                        <div class="gambar-item space-y-4 p-4 border border-gray-200 rounded-md">
                            <div class="flex justify-between items-center">
                                <h3 class="text-md font-medium text-gray-700">Gambar 1</h3>
                                <!-- <button type="button" onclick="hapusElement(this)"
                                    class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                    Hapus
                                </button> -->
                            </div>
                            <input type="file" name="hotelImages[]" accept="image/*" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <button type="button" onclick="tambahGambar()"
                        class="mt-4 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        + Tambah Gambar
                    </button>
                </div>
            </div>

            <!-- Fasilitas Umum -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Fasilitas Umum Hotel</h2>
                </div>
                <div class="p-6">
                    <div id="fasilitas-container">
                        <div class="fasilitas-item space-y-4 p-4 border border-gray-200 rounded-md">
                            <div class="flex justify-between items-center">
                                <h3 class="text-md font-medium text-gray-700">Fasilitas 1</h3>
                                <!-- <button type="button" onclick="hapusElement(this)"
                                    class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                    Hapus
                                </button> -->
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas</label>
                                <select name="facilities[0][id]" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">--pilih fasilitas hotel--</option>
                                    @foreach ($hotelFacilities as $facility)
                                    <option value="{{ $facility->id }}">{{$facility->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="tambahFasilitas()"
                        class="mt-4 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        + Tambah Fasilitas
                    </button>
                </div>
            </div>

            <!-- Data Kamar -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Data Kamar</h2>
                </div>
                <div class="p-6">
                    <div id="kamar-container">
                        <div class="kamar-item space-y-6 p-6 border border-gray-200 rounded-md bg-gray-50">
                            <div class="flex justify-between items-center">
                                <h3 class="text-md font-semibold text-gray-800">Kamar 1</h3>
                                <!-- <button type="button" onclick="hapusElement(this)"
                                    class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                    Hapus
                                </button> -->
                            </div>

                            <!-- Informasi Dasar Kamar -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kamar</label>
                                    <input type="text" name="rooms[0][nama]" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                        placeholder="Deluxe Room">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran (m²)</label>
                                    <input type="number" name="rooms[0][ukuran]" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                        placeholder="25">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bed</label>
                                    <input type="number" name="rooms[0][jumlah_bed]" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                        placeholder="1">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Kamar (Rp)</label>
                                    <input type="number" name="rooms[0][harga]" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                        placeholder="500000">
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center">
                                    <h3 class="text-md font-medium text-gray-700">Gambar Kamar</h3>
                                </div>
                                <input type="file" name="rooms[0][gambar]" accept="image/*" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Kamar</label>
                                <textarea name="rooms[0][deskripsi]" rows="3" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                                    placeholder="Deskripsi lengkap kamar"></textarea>
                            </div>

                            <!-- Fitur Kamar -->
                            <div class="border-t border-gray-200 pt-4">
                                <h4 class="text-sm font-semibold text-gray-800 mb-3">Fitur Kamar</h4>
                                <div class="fitur-kamar-container" data-kamar-index="0">
                                    <div class="fitur-kamar-item gap-4 p-3 border border-gray-300 rounded-md bg-white mb-2">
                                        <div class="flex items-end">
                                            <div class="flex-1">
                                                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Fitur</label>
                                                <select name="rooms[0][features][0][id]" required
                                                    class="w-full px-2 py-1.5 border border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                                    <option value="">--pilih fitur kamar--</option>
                                                    @foreach ($roomFeatures as $feature)
                                                    <option value="{{ $feature->id }}">
                                                        {{ $feature->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- <button type="button" onclick="hapusElement(this)"
                                                class="ml-2 px-2 py-1.5 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                                Hapus
                                            </button> -->
                                        </div>
                                    </div>
                                </div>
                                <button type="button" onclick="tambahFiturKamar(0)"
                                    class="mt-2 px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                    + Tambah Fitur
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="tambahKamar()"
                        class="mt-4 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        + Tambah Kamar
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('hotel.index') }}"
                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Simpan Hotel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let gambarCounter = 1;
    let fasilitasCounter = 1;
    let kamarCounter = 1;
    let fiturKamarCounters = {
        0: 1
    };

    function tambahGambar() {
        const container = document.getElementById('gambar-container');
        const newGambar = document.createElement('div');
        newGambar.className = 'gambar-item space-y-4 p-4 border border-gray-200 rounded-md mt-4';
        newGambar.innerHTML = `
            <div class="flex justify-between items-center">
                <h3 class="text-md font-medium text-gray-700">Gambar ${gambarCounter + 1}</h3>
                <button type="button" onclick="hapusElement(this)" 
                        class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                    Hapus
                </button>
            </div>
            <input type="file" name="hotelImages[]" accept="image/*" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        `;
        container.appendChild(newGambar);
        gambarCounter++;
    }

    function tambahFasilitas() {
        const container = document.getElementById('fasilitas-container');
        const newFasilitas = document.createElement('div');
        newFasilitas.className = 'fasilitas-item space-y-4 p-4 border border-gray-200 rounded-md mt-4';
        newFasilitas.innerHTML = `
            <div class="flex justify-between items-center">
                <h3 class="text-md font-medium text-gray-700">Fasilitas ${fasilitasCounter + 1}</h3>
                <button type="button" onclick="hapusElement(this)" 
                        class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                    Hapus
                </button>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Fasilitas</label>
                <select name="facilities[${fasilitasCounter}][id]" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">--pilih fasilitas hotel--</option>
                    @foreach ($hotelFacilities as $facility)
                    <option value="{{ $facility->id }}">{{$facility->name}}</option>
                    @endforeach
                </select>
            </div>
        `;
        container.appendChild(newFasilitas);
        fasilitasCounter++;
    }

    function tambahKamar() {
        const container = document.getElementById('kamar-container');
        const newKamar = document.createElement('div');
        newKamar.className = 'kamar-item space-y-6 p-6 border border-gray-200 rounded-md bg-gray-50 mt-4';
        fiturKamarCounters[kamarCounter] = 1;

        newKamar.innerHTML = `
            <div class="flex justify-between items-center">
                <h3 class="text-md font-semibold text-gray-800">Kamar ${kamarCounter + 1}</h3>
                <button type="button" onclick="hapusElement(this)" 
                        class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                    Hapus
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kamar</label>
                    <input type="text" name="rooms[${kamarCounter}][nama]" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white" 
                           placeholder="Deluxe Room">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran (m²)</label>
                    <input type="number" name="rooms[${kamarCounter}][ukuran]" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white" 
                           placeholder="25">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bed</label>
                    <input type="number" name="rooms[${kamarCounter}][jumlah_bed]" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white" 
                           placeholder="1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Kamar (Rp)</label>
                    <input type="number" name="rooms[${kamarCounter}][harga]" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white" 
                           placeholder="500000">
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center">
                    <h3 class="text-md font-medium text-gray-700">Gambar Kamar</h3>
                </div>
                <input type="file" name="rooms[${kamarCounter}][gambar]" accept="image/*" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Kamar</label>
                <textarea name="rooms[${kamarCounter}][deskripsi]" rows="3" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white" 
                          placeholder="Deskripsi lengkap kamar"></textarea>
            </div>

            <div class="border-t border-gray-200 pt-4">
                <h4 class="text-sm font-semibold text-gray-800 mb-3">Fitur Kamar</h4>
                <div class="fitur-kamar-container" data-kamar-index="${kamarCounter}">
                    <div class="fitur-kamar-item gap-4 p-3 border border-gray-300 rounded-md bg-white mb-2">
                        <div class="flex items-end">
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Fitur</label>
                                <select name="rooms[${kamarCounter}][features][0][id]" required
                                        class="w-full px-2 py-1.5 border border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    <option value="">--pilih fitur kamar--</option>
                                    @foreach ($roomFeatures as $feature)
                                    <option value="{{ $feature->id }}">
                                        {{ $feature->name }}
                                    </option>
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
                <button type="button" onclick="tambahFiturKamar(${kamarCounter})" 
                        class="mt-2 px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    + Tambah Fitur
                </button>
            </div>
        `;
        container.appendChild(newKamar);
        kamarCounter++;
    }

    function tambahFiturKamar(kamarIndex) {
        const container = document.querySelector(`[data-kamar-index="${kamarIndex}"]`);
        const newFitur = document.createElement('div');
        const fiturIndex = fiturKamarCounters[kamarIndex];

        newFitur.className = 'fitur-kamar-item gap-4 p-3 border border-gray-300 rounded-md bg-white mb-2';
        newFitur.innerHTML = `
            <div class="flex items-end">
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nama Fitur</label>
                    <select name="rooms[${kamarIndex}][features][${fiturIndex}][id]" required
                            class="w-full px-2 py-1.5 border border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <option value="">--pilih fitur kamar--</option>
                        @foreach ($roomFeatures as $feature)
                        <option value="{{ $feature->id }}">
                            {{ $feature->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="button" onclick="hapusElement(this)" 
                        class="ml-2 px-2 py-1.5 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                    Hapus
                </button>
            </div>
        `;
        container.appendChild(newFitur);
        fiturKamarCounters[kamarIndex]++;
    }

    function hapusElement(button) {
        const element = button.closest('.gambar-item, .fasilitas-item, .kamar-item, .fitur-kamar-item');
        if (element) {
            element.remove();
        }
    }
</script>
@endsection