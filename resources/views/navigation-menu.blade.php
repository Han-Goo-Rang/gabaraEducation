<<<<<<< HEAD
<nav class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-6 py-3 bg-white border-b border-gray-200 shadow-sm">
=======
<!-- resources/views/livewire/navigation-menu.blade.php -->
<nav class="flex items-center justify-between py-3 px-6 border-b border-gray-100 sticky top-0 z-50">
>>>>>>> 35240e7fed54e861615c34b3f82491655a2da8a4
    <!-- Hamburger + Logo -->
    <div class="flex items-center">
        <button id="hamburger-btn" class="block md:hidden focus:outline-none" aria-label="Toggle navigation">
            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
        </button>
        <a href="{{ route('home') }}" class="ml-4">
            <x-application-mark />
        </a>
    </div>

    <!-- Main Navigation -->
<<<<<<< HEAD
    <div id="nav-menu"
        class="absolute left-0 z-40 flex-col items-center hidden w-full p-6 space-y-4 bg-white shadow-md md:flex md:flex-row md:space-y-0 md:space-x-6 md:static md:w-auto md:bg-transparent md:p-0 md:shadow-none top-16">
=======
    <div id="nav-menu "
        class="hidden md:flex items-center space-x-6 flex-col md:flex-row md:space-y-0 space-y-4 absolute md:static top-16 left-0 w-full md:w-auto md:bg-transparent p-6 md:p-0 z-50 shadow-md md:shadow-none">
>>>>>>> 35240e7fed54e861615c34b3f82491655a2da8a4
        <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')" class="text-lg font-semibold">
            Home
        </x-nav-link>
        <x-nav-link href="{{ route('posts.index') }}" :active="request()->routeIs('posts.index')" class="text-lg font-semibold">
            Mata Pelajaran
        </x-nav-link>
        <x-nav-link href="{{ route('tentangGabara') }}" :active="request()->routeIs('tentangGabara')" class="text-lg font-semibold">
            Tentang Gabara
        </x-nav-link>
        <x-nav-link href="{{ route('programKomunitas') }}" :active="request()->routeIs('programKomunitas')" class="text-lg font-semibold">
            Program Komunitas
        </x-nav-link>
        <x-nav-link href="{{ route('news.index') }}" :active="request()->routeIs('news.index')" class="text-lg font-semibold">
<<<<<<< HEAD
            Berita
=======
            {{ __('Berita') }}
>>>>>>> 35240e7fed54e861615c34b3f82491655a2da8a4
        </x-nav-link>
        <x-nav-link href="{{ route('testimoni') }}" :active="request()->routeIs('testimoni')" class="text-lg font-semibold">
            Testimoni
        </x-nav-link>
        <x-nav-link href="{{ route('kontak') }}" :active="request()->routeIs('kontak')" class="text-lg font-semibold">
            Contact
        </x-nav-link>
    </div>

    <!-- User Right Links -->
    <div id="nav-right" class="flex items-center">
        @auth
            @include('layouts.partials.header-right-auth')
        @else
            @include('layouts.partials.header-right-guest')
        @endauth
    </div>
</nav>

<script>
function initHamburgerMenu() {
    const hamburgerBtn = document.getElementById("hamburger-btn");
    const navMenu = document.getElementById("nav-menu");

    if (hamburgerBtn && navMenu) {
        hamburgerBtn.onclick = () => {
            navMenu.classList.toggle("hidden");
        };
    }
}

// Inisialisasi awal
document.addEventListener("DOMContentLoaded", initHamburgerMenu);

// Re-inisialisasi setiap Livewire update DOM
document.addEventListener("livewire:navigated", initHamburgerMenu); // untuk Livewire v3
if (window.Livewire) {
    Livewire.hook("morph.updated", () => { // fallback untuk versi lama
        initHamburgerMenu();
    });
}
</script>
