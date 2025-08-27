@extends('layouts.main')

@section('content')
<section class="relative">
  <img class="w-full h-[320px] sm:h-[400px] md:h-[500px] object-cover" height="500" src="{{asset('storage/images/gambar1.jpg')}}" width="1440" />
  <div class="absolute inset-0 bg-black/30 flex flex-col justify-center px-6 sm:px-12 md:px-20 max-w-7xl mx-auto" style="max-width: 1440px;">
    <h1 class="text-white font-extrabold text-6xl sm:text-6xl md:text-6xl leading-tight max-w-lg text-shadow-lg/30">
      Mari Nikmati
      <br />
      Hidup dengan
      <br />
      <span class="text-[#006CE4] font-bold text-6xl text-shadow-lg/30">
        Staycation
      </span>
    </h1>
    <p class="text-white text-xs sm:text-lg mt-2 max-w-xs text-shadow-lg/30">
      Temukan hotel terbaik yang sesuai dengan kriteria anda!
    </p>
    <button class="bg-[#006CE4] hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mt-4 max-w-xs">
      <a href="{{ route('hotel.index') }}">Cari Sekarang</a>
    </button>

  </div>
</section>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-16">
  <div class="flex justify-between items-center mb-6">
    <h2 class="font-semibold text-sm sm:text-base">
      Rekomendasi yang mungkin anda sukai
    </h2>
    <a class="text-xs sm:text-sm font-semibold text-black" href="{{ route('hotel.index') }}">
      Lihat selengkapnya
    </a>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
    @foreach ($hotels as $hotel)
    <div class="border border-gray-200 rounded-md overflow-hidden">
      <!-- <img alt="{{$hotel->name}}" class="w-full h-44 object-cover" height="180" src="https://storage.googleapis.com/a1aa/image/181b8ff4-3f0a-4120-5d30-7fdca79678b6.jpg" width="300" /> -->
      <img alt="{{$hotel->name}}" class="w-full h-44 object-cover" height="180" src="{{asset($hotel->images[0]->filename) }}" width="300" />
      <div class="p-3 text-xs sm:text-sm">
        <h3 class="font-semibold mb-1">
          {{$hotel->name}}
        </h3>
        <div class="flex space-x-1">
          <p class="text-gray-500">
            Mulai dari -
          </p>
          <p class="text-[#006CE4] font-semibold mb-1">
            @rupiah($hotel->rooms->min('price'))
          </p>
        </div>
        <p class="text-gray-400 mb-1">
          Belum termasuk pajak
        </p>
        @php
        $fullStars = floor($hotel->average_rating);
        $halfStar = ($hotel->average_rating - $fullStars) >= 0.5;
        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
        @endphp

        <div class="flex items-center text-yellow-400 space-x-1">
          @for ($i = 0; $i < $fullStars; $i++)
            <i class="fas fa-star"></i>
            @endfor

            @if ($halfStar)
            <i class="fas fa-star-half-alt"></i>
            @endif

            @for ($i = 0; $i < $emptyStars; $i++)
              <i class="far fa-star"></i>
              @endfor

              <span class="text-gray-600 ml-2 text-sm">
                {{ number_format($hotel->average_rating, 1, ',', '.') }}/5 ({{ $hotel->rating_count }})
              </span>
        </div>
        <div class="flex items-center text-gray-500 text-xs space-x-1">
          <i class="fas fa-map-marker-alt">
          </i>
          <span>
            {{ $hotel->address }}
          </span>
        </div>
      </div>
    </div>
    @endforeach

  </div>
</main>

@endsection