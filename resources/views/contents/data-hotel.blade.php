@extends('layouts.main')

@section('content')
<!-- Hotel Cards Grid -->
<main class="px-8 py-10">
    @if (session('success'))
    <div class="flex items-center p-4 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800" role="alert">
        <i class="fa fa-circle-check shrink-0 inline text-base me-3"></i>
        <div>
            <span class="font-medium">Berhasil!</span>
            {{session('success')}}
        </div>
    </div>
    @endif
    <div class="flex justify-between mb-4">

        <div class="flex item-center space-x-2">
            <form class="min-w-md max-w-lg" method="GET" action="{{ route('data-hotel.index') }}">
                <label for="hotel-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search Hotels</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="search"
                        id="hotel-search"
                        name="query"
                        class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        placeholder="Search hotels by name, location..."
                        value="{{ $searchQuery ?? '' }}"
                        required />
                    <button type="submit" class="text-white absolute end-1.5 bottom-1 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-1.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
                </div>
            </form>
            @if(isset($searchQuery))
            <a href="{{ route('data-hotel.index') }}" class="px-4 py-2 text-sm bg-gray-500 text-white hover:bg-gray-600 rounded-md flex items-center cursor-pointer">
                Reset
            </a>
            @endif
        </div>

        <a href="{{ route('data-hotel.create') }}" class="px-4 py-2 text-sm bg-blue-500 text-white hover:bg-blue-600 rounded-md flex items-center cursor-pointer">
            Tambah
        </a>
    </div>
    <!-- Grid untuk daftar hotel -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

        @foreach ($hotels as $hotel)
        <!-- Contoh Card Hotel 1 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden transform hover:-translate-y-1 hover:shadow-xl transition duration-300">
            <div class="w-full h-48 relative">
                <img class="w-full h-full object-cover" src="{{ asset($hotel->images[0]?->filename) }}" alt="{{ $hotel->name }}">

                <div class="absolute top-2 right-2 flex justify-between space-x-1">
                    <a href="{{ route('data-hotel.edit', $hotel->id) }}" class="px-2.5 py-1 text-xs bg-green-50 hover:bg-green-100 text-green-700 rounded-full">
                        <i class="fa fa-pencil pr-0.5"></i>
                        Edit
                    </a>
                    <form action="{{ route('data-hotel.destroy', $hotel->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus hotel ini?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2.5 py-1 text-xs bg-red-50 hover:bg-red-100 text-red-700 rounded-full cursor-pointer">
                            <i class="fa fa-trash pr-0.5"></i>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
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


                <a href="{{ route('data-hotel.show', $hotel->id) }}" class="block w-full text-center mt-4 bg-gray-800 text-white py-2 rounded-lg hover:bg-gray-900 transition duration-300">Lihat Detail</a>
            </div>
        </div>
        @endforeach

    </div>
    @if($hotels->hasPages())
    <div class="mt-4">
        {{ $hotels->appends(['query' => $searchQuery])->links() }}
    </div>
    @endif
</main>
@endsection