@extends('layouts.main')

@section('content')
<section class="relative">

  <div class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- Header -->
    <!-- <header class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-6">
          <div class="flex items-center space-x-3">
            <i class="fas fa-hotel text-3xl text-blue-600"></i>
            <h1 class="text-3xl font-bold text-gray-900">Hotel Surakarta</h1>
          </div>
          <p class="text-gray-600 hidden md:block">Temukan hotel terbaik di Solo</p>
        </div>
      </div>
    </header> -->

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Filter Card -->
      <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 border border-gray-100">
        <!-- <div class="flex items-center mb-4">
          <i class="fas fa-filter text-2xl text-blue-600 mr-3"></i>
          <h2 class="text-2xl font-bold text-gray-800">Filter Pencarian</h2>
        </div> -->

        <!-- Required Fields Notice -->
        <!-- <div class="bg-amber-50 border-l-4 border-amber-400 p-4 mb-6">
          <div class="flex items-center">
            <i class="fas fa-exclamation-triangle text-amber-600 mr-3"></i>
            <div>
              <h3 class="text-sm font-semibold text-amber-800">Wajib Diisi</h3>
              <p class="text-sm text-amber-700 mt-1">Silakan lengkapi semua field berikut untuk mendapatkan rekomendasi hotel terbaik:</p>
            </div>
          </div>
          <div class="mt-3 ml-6">
            <ul class="text-sm text-amber-700 space-y-1">
              <li class="flex items-center"><i class="fas fa-chevron-right text-xs mr-2"></i>Pilih lokasi kecamatan</li>
              <li class="flex items-center"><i class="fas fa-chevron-right text-xs mr-2"></i>Tentukan rating minimal hotel</li>
              <li class="flex items-center"><i class="fas fa-chevron-right text-xs mr-2"></i>Pilih minimal 1 fasilitas yang diinginkan</li>
            </ul>
          </div>
        </div> -->

        <form action="{{ route('hotel.recommend') }}" method="post" class="space-y-6">
          @csrf
          <!-- Step 1: Kecamatan Selection -->
          <div class="space-y-4">
            <div class="flex items-center space-x-2 mb-3">
              <div class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold">1</div>
              <h3 class="text-lg font-semibold text-gray-800">Pilih Lokasi</h3>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-semibold text-gray-700">
                <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>Pilih Kecamatan
                <span class="text-red-500 ml-1">*</span>
              </label>
              <select name="location" class="w-full px-4 py-2 text-sm border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" required>
                <option value="">-- Pilih Kecamatan --</option>
                @foreach (['Laweyan', 'Serengan', 'Jebres', 'Banjarsari', 'Pasar Kliwon'] as $lokasi)
                <option value="{{$lokasi}}" {{ isset($selectedLocation) && $selectedLocation == $lokasi ? 'selected' : '' }}>{{ $lokasi }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <!-- Divider -->
          <div class="border-t border-gray-200"></div>

          <!-- Step 2: Min Rating -->
          <div class="space-y-4">
            <div class="flex items-center space-x-2 mb-3">
              <div class="bg-yellow-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold">2</div>
              <h3 class="text-lg font-semibold text-gray-800">Tentukan Rating</h3>
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-semibold text-gray-700">
                <i class="fas fa-star mr-2 text-yellow-500"></i>Rating Minimal
                <span class="text-red-500 ml-1">*</span>
              </label>
              @php
              $ratingList = [
              [
              'name' => '3+ Bintang',
              'value' => 3
              ],
              [
              'name' => '4+ Bintang',
              'value' => 4
              ],
              [
              'name' => '4.5+ Bintang',
              'value' => 4.5
              ],
              ]
              @endphp
              <select name="min_rating" class="w-full px-4 py-2 text-sm border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                <option value="">Semua Rating</option>
                @foreach ($ratingList as $rating)
                <option value="{{ $rating['value'] }}" {{ isset($minRating) && $minRating == $rating['value'] ? 'selected' : '' }}>{{$rating['name']}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <!-- Divider -->
          <div class="border-t border-gray-200"></div>

          <!-- Step 3: Fasilitas Hotel -->
          <div class="space-y-3">
            <div class="flex items-center space-x-2 mb-3">
              <div class="bg-green-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold">3</div>
              <h3 class="text-lg font-semibold text-gray-800">Pilih Fasilitas & Fitur</h3>
            </div>
            <label class="block text-sm font-semibold text-gray-700">
              <i class="fas fa-concierge-bell mr-2 text-green-600"></i>Fasilitas Hotel
            </label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
              @foreach ($facilities as $facility)
              <label class="flex items-center space-x-2 cursor-pointer group">
                <input type="checkbox" name="facilities[]" value="facility_{{ $facility->id }}"
                  {{ in_array('facility_' . $facility->id, $selectedFacilities ?? []) ? 'checked' : '' }}
                  class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500">
                <i class="{{ $facility->icon }} text-sm pr-1"></i>
                <span class="text-sm">{{ $facility->name }}</span>
              </label>
              @endforeach
            </div>
          </div>

          <!-- Step 4: Fitur Kamar -->
          <div class="space-y-3 mt-6">
            <label class="block text-sm font-semibold text-gray-700">
              <i class="fas fa-bed mr-2 text-indigo-600"></i>Fitur Kamar
            </label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
              @foreach ($features as $feature)
              <label class="flex items-center space-x-2 cursor-pointer group">
                <input type="checkbox" name="facilities[]" value="feature_{{ $feature->id }}"
                  {{ in_array('feature_' . $feature->id, $selectedFacilities ?? []) ? 'checked' : '' }}
                  class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500">
                <i class="{{ $feature->icon }} text-sm pr-1"></i>
                <span class="text-sm">{{ $feature->name }}</span>
              </label>
              @endforeach
            </div>
          </div>

          <!-- Divider -->
          <div class="border-t border-gray-200"></div>

          <!-- Step 4: Submit Button -->
          <div class="space-y-4">
            <div class="flex items-center space-x-2 mb-3">
              <div class="bg-indigo-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold">4</div>
              <h3 class="text-lg font-semibold text-gray-800">Cari Hotel</h3>
            </div>
            <div class="flex justify-center">
              <button type="submit" class="w-full max-w-md bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transform hover:scale-105 transition-all duration-200 shadow-lg text-base cursor-pointer">
                <i class="fas fa-search mr-3"></i>Dapatkan Rekomendasi Hotel
              </button>
            </div>
          </div>
        </form>
      </div>

      @if (isset($hotels) && $hotels->count() > 0)
      <!-- Results Header -->
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">
          <i class="fas fa-list mr-3 text-blue-600"></i>Hotel Direkomendasikan
        </h2>
        <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full font-medium">
          <i class="fas fa-hotel mr-2"></i>{{ isset($hotels) ? $hotels->count() : '' }} Hotel Ditemukan
        </div>
      </div>

      <!-- Hotel Cards Grid -->
      <main>
        <!-- Grid untuk daftar hotel -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

          @foreach ($hotels as $hotel)
          <!-- Contoh Card Hotel 1 -->
          <div class="bg-white rounded-lg shadow-md overflow-hidden transform hover:-translate-y-1 hover:shadow-xl transition duration-300">
            <img class="w-full h-48 object-cover" src="{{ asset($hotel->images[0]->filename) }}" alt="{{ $hotel->name }}">
            <div class="p-6">
              <div class="flex justify-between items-start">
                <h3 class="font-bold text-lg mb-2 text-gray-900">
                  {{ $hotel->name }}
                </h3>
                <div class="flex items-center bg-yellow-400 text-white text-sm font-bold px-2 py-1 rounded">
                  <!-- Ikon Bintang -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                  </svg>
                  {{ number_format($hotel->average_rating, 1, ',', '.') }}
                </div>
              </div>

              <div class="flex items-center text-gray-600 text-xs mb-4">
                <!-- Ikon Lokasi -->
                <i class="fa fa-location-dot pr-1"></i>
                Kec. {{ $hotel->location }}
                | {{ $hotel->similarity }}
              </div>

              <div class="flex flex-wrap gap-2 mb-4">
                @foreach ($hotel->facilities->take(4) as $facility)
                <span class="bg-{{$facility->color}}-100 text-{{$facility->color}}-800 text-xs font-normal px-2.5 py-0.5 rounded-full">
                  <i class="{{ $facility->icon }} text-xs"></i>
                  {{ $facility->name }}
                </span>
                @endforeach
                @if ($hotel->facilities->count() > 4)
                <span class="bg-gray-200 text-gray-800 text-xs font-normal px-2.5 py-0.5 rounded-full">
                  ...
                </span>
                @endif
              </div>
              <p class="text-xs text-gray-500">
                Mulai dari
              </p>
              <p class="text-lg font-bold text-indigo-600">
                @rupiah($hotel->rooms->min('price'))
                <span class="text-sm font-normal text-gray-500">/ malam</span>
              </p>


              <a href="{{ route('hotel.show', $hotel->id) }}" class="block w-full text-center mt-4 bg-gray-800 text-white py-2 rounded-lg hover:bg-gray-900 transition duration-300">Lihat Detail</a>
            </div>
          </div>
          @endforeach

        </div>
      </main>

      @endif

    </div>
  </div>

  @endsection