<header class="relative bg-[#ffff] bg-opacity-25">
    <nav class="max-w-7xl mx-auto flex items-center justify-between px-4 sm:px-6 lg:px-8 h-14">
        <a class="font-bold text-lg text-black" href="#">
            Rekom
            <span class="font-extrabold italic text-blue-500">
                Stay.
            </span>
        </a>
        <ul class="flex space-x-6 text-sm font-medium text-black">
            <li>
                <a class="{{ request()->routeIs('home') ? 'text-[#006CE4] border-b-2 border-[#006CE4] pb-1' : 'text-gray-900 hover:text-[#006CE4]' }}" href="{{ route('home') }}">
                    Home
                </a>
            </li>
            <li x-data="{ open: false }" class="relative">
                <div @click="open = !open" @click.away="open = false"
                    class="cursor-pointer flex items-center gap-1 {{ request()->is('hotel*') || request()->is('data-hotel*') ? 'text-[#006CE4] border-b-2 border-[#006CE4] pb-1' : 'text-gray-900 hover:text-[#006CE4]' }}">
                    <span>Hotel</span>
                    <i class="fa fa-chevron-down text-xs transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                </div>

                <div x-show="open" x-transition
                    class="absolute top-full right-0 mt-2 bg-gray-100 w-52 p-2 space-y-2 rounded-lg shadow-lg z-20">
                    @if (auth()->user()->name === 'Abdul')
                    <a href="{{ route('data-hotel.index') }}" class="block px-4 py-2 text-sm {{ request()->is('data-hotel*') ? 'bg-blue-500 text-white' : 'text-gray-800 hover:bg-blue-500 hover:text-white' }} rounded-lg">
                        Data Hotel
                    </a>
                    @endif
                    <a href="{{ route('hotel.index') }}" class="block px-4 py-2 text-sm {{ request()->is('hotel*') ? 'bg-blue-500 text-white' : 'text-gray-800 hover:bg-blue-500 hover:text-white' }} rounded-lg">
                        Rekomendasi Hotel
                    </a>
                </div>
            </li>
            <li>
            </li>
            @auth
            <form action="{{ route('logout') }}" method="post">
                <li>
                    <button type="submit" class="{{ request()->routeIs('login') ? 'text-[#006CE4] border-b-2 border-[#006CE4] pb-1' : 'text-gray-900 hover:text-[#006CE4]' }} cursor-pointer">
                        Logout
                    </button>
                </li>

                @csrf
            </form>
            @else
            <li>
                <a class="{{ request()->routeIs('login') ? 'text-[#006CE4] border-b-2 border-[#006CE4] pb-1' : 'text-gray-900 hover:text-[#006CE4]' }}" href="{{ route('login') }}">
                    Masuk
                </a>
            </li>
            <li>
                <a class="{{ request()->routeIs('register') ? 'text-[#006CE4] border-b-2 border-[#006CE4] pb-1' : 'text-gray-900 hover:text-[#006CE4]' }}" href="{{ route('register') }}">
                    Daftar
                </a>
            </li>
            @endauth

        </ul>

    </nav>
</header>