<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RekomStay</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- CSS kamu -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite('resources/css/app.css')
</head>

<body style="font-family: 'Poppins', sans-serif;"></body>

<body class="bg-white text-black">
    @include('layouts.header')

    @yield('content')

    <footer class="bg-gradient-to-b from-slate-300 to-slate-400 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex justify-center space-x-8 mb-6 text-2xl text-black">
                <a aria-label="Instagram" class="hover:text-blue-700" href="#">
                    <i class="fab fa-instagram">
                    </i>
                </a>
                <a aria-label="X (Twitter)" class="hover:text-blue-700" href="#">
                    <i class="fab fa-x-twitter">
                    </i>
                </a>
                <a aria-label="Facebook" class="hover:text-blue-700" href="#">
                    <i class="fab fa-facebook-f">
                    </i>
                </a>
            </div>
            <nav aria-label="Footer Navigation" class="flex justify-center space-x-6 text-sm font-semibold text-black mb-4">
                <a class="hover:text-[#006CE4]" href="{{ route('home') }}">
                    Home
                </a>
                <a class="hover:text-[#006CE4]" href="{{ route('hotel.index') }}">
                    Rekomendasi
                </a>
            </nav>
            <p class="text-xs font-bold text-black">
                Created by
                <span class="italic">
                    AbdulRasydImawan.
                </span>
                | © 2025.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>

</html>