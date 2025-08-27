@extends('layouts.main')

@section('content')
<!-- Hotel Header -->
<div class="relative bg-gradient-to-r from-blue-50 to-indigo-50">
    <div class="container mx-auto px-6 py-12">
        <div class="flex flex-col md:flex-row items-start gap-8">
            <!-- Hotel Images -->
            <div class="w-full md:w-2/3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($hotel->images as $index => $image)
                    <div class="{{ $index === 0 ? 'col-span-2' : '' }} transform hover:scale-105 transition duration-300">
                        <img
                            src="{{asset($image->filename)}}"
                            alt="Hotel {{$hotel->name}}"
                            class="w-full {{ $index === 0 ? 'h-96' : 'h-48' }} object-cover rounded-xl shadow-xl hover:shadow-2xl">
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Hotel Quick Info -->
            <div class="w-full md:w-1/3 sticky top-4">
                <div class="bg-white rounded-xl shadow-xl p-6 transition-all hover:shadow-2xl">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">
                        {{$hotel->name}}
                    </h1>

                    <!-- Rating Stars -->
                    <div class="flex items-center mb-4">
                        @php
                        $fullStars = floor($hotel->average_rating);
                        $halfStar = ($hotel->average_rating - $fullStars) >= 0.5;
                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                        @endphp

                        <div class="flex items-center text-yellow-400 space-x-1">
                            @for ($i = 0; $i < $fullStars; $i++)
                                <i class="fas fa-star text-base"></i>
                                @endfor

                                @if ($halfStar)
                                <i class="fas fa-star-half-alt text-base"></i>
                                @endif

                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <i class="far fa-star text-base"></i>
                                    @endfor
                        </div>
                        <span class="text-gray-600 ml-2 text-sm font-medium">
                            {{ number_format($hotel->average_rating, 1) }} ({{ $hotel->rating_count }} ulasan)
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-map-marker-alt mr-2 text-indigo-500"></i>
                            <span class="text-gray-700 text-sm">
                                {{ $hotel->address }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 border-t pt-4">
                        <h3 class="text-base font-semibold text-gray-900">Harga Mulai Dari</h3>
                        <p class="text-3xl font-bold text-indigo-600">
                            @rupiah($hotel->rooms->min('price'))
                            <span class="text-sm font-normal text-gray-500">/malam</span>
                        </p>
                    </div>

                    <div class="mt-6">
                        <a href="#book-now" class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold py-3 px-4 rounded-lg flex items-center justify-center transition-all transform hover:scale-105">
                            <i class="fas fa-calendar-check mr-2"></i> Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container mx-auto px-6 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Left Column (Hotel Details) -->
        <div class="lg:w-2/3 space-y-6">
            <!-- Hotel Description -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-indigo-500 mr-2"></i>
                    Deskripsi Hotel
                </h2>
                <p class="text-gray-700 text-sm leading-relaxed">
                    {{ $hotel->description }}
                </p>
            </div>

            <!-- Hotel Features -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-umbrella-beach text-indigo-500 mr-2"></i>
                    Fasilitas Hotel
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($hotel->facilities as $facility)
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-indigo-50 transition">
                        <i class="{{$facility->icon}} text-{{$facility->color}}-500 text-base mr-3"></i>
                        <span class="text-gray-700 text-sm font-medium">
                            {{ $facility->name }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Room Types -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-bed text-indigo-500 mr-2"></i>
                    Tipe Kamar
                </h2>
                <div class="space-y-6">
                    @foreach ($hotel->rooms as $room)
                    <div class="border border-gray-300 rounded-xl overflow-hidden transition-all hover:shadow-lg">
                        <div class="flex flex-col md:flex-row">
                            <div class="w-full md:w-1/3 relative">
                                <img
                                    src="{{asset($room->image)}}"
                                    alt="{{$room->name}}"
                                    class="w-full h-full min-h-48 object-cover">
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                                    <span class="text-white font-semibold text-lg">@rupiah($room->price)</span>
                                    <span class="text-white/80 text-sm block">per malam</span>
                                </div>
                            </div>
                            <div class="w-full md:w-2/3 p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">
                                    {{ $room->name }}
                                </h3>
                                <div class="flex items-center mb-3">
                                    <span class="text-sm text-gray-500">Ukuran: {{$room->size}} m²</span>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    {{ $room->description }}
                                </p>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    @foreach($room->features as $feature)
                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 text-xs rounded-full">
                                        <i class="{{$feature->icon}} mr-1"></i> {{$feature->name}}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column (Reviews & Rating) -->
        <div class="lg:w-1/3 space-y-6">
            <!-- Rating Summary -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-star text-yellow-400 mr-2"></i>
                    Rating & Ulasan
                </h2>

                <div class="flex items-center mb-4">
                    <div class="text-4xl font-bold text-gray-800 mr-4">
                        {{ number_format($hotel->average_rating, 1) }}
                    </div>
                    <div>
                        <div class="flex items-center text-yellow-400 mb-1">
                            @for ($i = 0; $i < 5; $i++)
                                <i class="fas fa-star text-xs"></i>
                                @endfor
                        </div>
                        <div class="text-gray-600 text-xs">
                            {{ $hotel->rating_count }} ulasan
                        </div>
                    </div>
                </div>

                <!-- Rating Breakdown -->
                <div class="space-y-2 mb-6">
                    @php
                    // Hitung total rating per bintang
                    $ratingCounts = [];
                    $totalRatings = $hotel->rating_count;

                    for ($i = 1; $i <= 5; $i++) {
                        $ratingCounts[$i]=$hotel->userRatings->filter(function($rating) use ($i) {
                        return $rating->pivot->rating == $i;
                        })->count();
                        }
                        @endphp

                        @for ($i = 5; $i >= 1; $i--)
                        @php
                        $count = $ratingCounts[$i] ?? 0;
                        $percentage = $totalRatings > 0 ? ($count / $totalRatings * 100) : 0;
                        @endphp

                        <div class="flex items-center">
                            <span class="w-16 text-gray-600 text-xs">{{$i}} bintang</span>
                            <div class="flex-1 mx-3 h-2.5 bg-gray-200 rounded-full overflow-hidden">
                                <div
                                    class="h-full bg-yellow-400 transition-all duration-500"
                                    style="width: {{ $percentage }}%"
                                    title="{{ $count }} rating">
                                </div>
                            </div>
                            <span class="text-gray-600 text-xs w-8 text-right">
                                {{ $count }}
                            </span>
                        </div>
                        @endfor
                </div>
            </div>

            <!-- User Reviews -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    Ulasan Terbaru
                </h3>

                <div class="space-y-4">
                    @forelse($hotel->userRatings as $userRating)
                    <div class="border-b pb-4 last:border-0 last:pb-0">
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mr-3">
                                {{ substr($userRating->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-medium">{{ $userRating->name }}</div>
                                <div class="flex items-center text-yellow-400 text-xs">
                                    @for ($i = 0; $i < $userRating->pivot->rating; $i++)
                                        <i class="fas fa-star"></i>
                                        @endfor
                                        @for ($i = $userRating->pivot->rating; $i < 5; $i++)
                                            <i class="far fa-star"></i>
                                            @endfor
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm">{{ $userRating->pivot->comment }}</p>
                        <div class="text-xs text-gray-500 mt-2">
                            {{ $userRating->pivot->created_at?->diffForHumans() }}
                        </div>
                    </div>
                    @empty
                    <div class="text-gray-500 text-center py-4">
                        Belum ada ulasan untuk hotel ini
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Add Review Form -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    Beri Ulasan Anda
                </h3>

                <form action="{{ route('rate-hotel', $hotel->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Rating Anda</label>
                        <div class="rating-stars flex space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                <input type="radio" id="star{{$i}}" name="rating" value="{{$i}}" {{ old('rating') == $i ? 'checked' : '' }} class="hidden">
                                <label for="star{{$i}}" class="text-2xl cursor-pointer text-gray-300 hover:text-yellow-400 transition">
                                    <i class="fas fa-star"></i>
                                </label>
                                @endfor
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="comment" class="block text-gray-700 mb-2">Ulasan Anda</label>
                        <textarea name="comment" id="comment" rows="4" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Bagaimana pengalaman Anda menginap di hotel ini?">{{ old('comment') }}</textarea>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition">
                        Kirim Ulasan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Star Rating -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.rating-stars input');
        const starLabels = document.querySelectorAll('.rating-stars label');

        stars.forEach((star, index) => {
            star.addEventListener('change', function() {
                starLabels.forEach((label, i) => {
                    if (i <= index) {
                        label.querySelector('i').classList.add('text-yellow-400');
                        label.querySelector('i').classList.remove('text-gray-300');
                    } else {
                        label.querySelector('i').classList.add('text-gray-300');
                        label.querySelector('i').classList.remove('text-yellow-400');
                    }
                });
            });

            // Initialize stars based on selected value
            if (star.checked) {
                for (let i = 0; i <= index; i++) {
                    starLabels[i].querySelector('i').classList.add('text-yellow-400');
                    starLabels[i].querySelector('i').classList.remove('text-gray-300');
                }
            }
        });
    });
</script>

<style>
    .rating-stars label i {
        transition: all 0.2s ease;
    }
</style>
@endsection