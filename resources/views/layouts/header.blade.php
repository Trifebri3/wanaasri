<nav class="bg-forest/95 backdrop-blur-md sticky top-0 z-50 shadow-sm relative border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">

            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center">
                    <img class="h-12 w-auto" src="{{ asset('images/logo.png') }}" alt="WAnA Logo">
                </a>
            </div>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ request()->is('/') ? '#tentang' : route('home') . '#tentang' }}" class="text-gray-300 hover:text-orange_wana font-medium transition duration-300">
                    {{ app()->getLocale() === 'en' ? 'About' : 'Tentang Kami' }}
                </a>
                <a href="{{ request()->is('/') ? '#proyek' : route('home') . '#proyek' }}" class="text-gray-300 hover:text-orange_wana font-medium transition duration-300">
                    {{ app()->getLocale() === 'en' ? 'Programs' : 'Program' }}
                </a>
                <a href="{{ route('public.tim-mitra') }}" class="text-gray-300 hover:text-orange_wana font-medium transition duration-300 {{ request()->routeIs('public.tim-mitra') ? 'text-orange_wana' : '' }}">
                    {{ app()->getLocale() === 'en' ? 'Team & Partners' : 'Tim & Mitra' }}
                </a>
                <a href="{{ route('public.kegiatan-galeri') }}" class="text-gray-300 hover:text-orange_wana font-medium transition duration-300 {{ request()->routeIs('public.kegiatan-galeri') ? 'text-orange_wana' : '' }}">
                    {{ app()->getLocale() === 'en' ? 'Activities & Gallery' : 'Kegiatan & Galeri' }}
                </a>
                <a href="{{ route('public.berita.index') }}" class="text-gray-300 hover:text-orange_wana font-medium transition duration-300 {{ request()->routeIs('public.berita.*') ? 'text-orange_wana' : '' }}">
                    {{ app()->getLocale() === 'en' ? 'News' : 'Berita' }}
                </a>
                
                <!-- Language Switcher -->
                <div class="flex items-center space-x-2 border-l border-white/10 pl-6">
                    <a href="{{ route('lang.switch', 'id') }}" class="text-xs font-bold transition {{ app()->getLocale() === 'id' ? 'text-orange_wana font-extrabold' : 'text-gray-400 hover:text-white' }}">ID</a>
                    <span class="text-white/20 text-xs">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="text-xs font-bold transition {{ app()->getLocale() === 'en' ? 'text-orange_wana font-extrabold' : 'text-gray-400 hover:text-white' }}">EN</a>
                </div>

                <a href="#kontak" class="px-6 py-2.5 text-sm font-semibold text-white bg-orange_wana rounded-full hover:bg-orange_wana/80 shadow-lg shadow-orange_wana/20 transition-all duration-300">
                    {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Hubungi Kami' }}
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden space-x-4">
                <!-- Mobile Language Switcher -->
                <div class="flex items-center space-x-1.5 bg-white/5 border border-white/10 px-2.5 py-1 rounded-lg">
                    <a href="{{ route('lang.switch', 'id') }}" class="text-[10px] font-bold {{ app()->getLocale() === 'id' ? 'text-orange_wana' : 'text-gray-400' }}">ID</a>
                    <span class="text-white/10 text-[10px]">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="text-[10px] font-bold {{ app()->getLocale() === 'en' ? 'text-orange_wana' : 'text-gray-400' }}">EN</a>
                </div>

                <button id="mobile-menu-button" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white focus:outline-none">
                    <svg class="h-7 w-7" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path id="hamburger" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                        <path id="cross" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="absolute bottom-0 left-0 w-full h-[1px] bg-gradient-to-r from-forest via-orange_wana/50 to-forest"></div>

    <!-- Mobile Drawer Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-forest/95 backdrop-blur-md absolute w-full animate-fade-in-down shadow-xl z-50">
        <div class="px-6 pt-4 pb-8 space-y-3 border-t border-white/5">
            <a href="{{ request()->is('/') ? '#tentang' : route('home') . '#tentang' }}" class="block text-base font-medium text-gray-300 hover:text-orange_wana transition-colors">
                {{ app()->getLocale() === 'en' ? 'About' : 'Tentang Kami' }}
            </a>
            <a href="{{ request()->is('/') ? '#proyek' : route('home') . '#proyek' }}" class="block text-base font-medium text-gray-300 hover:text-orange_wana transition-colors">
                {{ app()->getLocale() === 'en' ? 'Programs' : 'Program' }}
            </a>
            <a href="{{ route('public.tim-mitra') }}" class="block text-base font-medium text-gray-300 hover:text-orange_wana transition-colors">
                {{ app()->getLocale() === 'en' ? 'Team & Partners' : 'Tim & Mitra' }}
            </a>
            <a href="{{ route('public.kegiatan-galeri') }}" class="block text-base font-medium text-gray-300 hover:text-orange_wana transition-colors">
                {{ app()->getLocale() === 'en' ? 'Activities & Gallery' : 'Kegiatan & Galeri' }}
            </a>
            <a href="{{ route('public.berita.index') }}" class="block text-base font-medium text-gray-300 hover:text-orange_wana transition-colors">
                {{ app()->getLocale() === 'en' ? 'News' : 'Berita' }}
            </a>
            <div class="pt-4 mt-4 border-t border-white/5">
                <a href="#kontak" class="w-full flex justify-center py-3 px-4 rounded-lg text-white font-semibold bg-orange_wana hover:bg-orange_wana/80 transition-all">
                    {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Hubungi Kami' }}
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
    (function() {
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const hamburger = document.getElementById('hamburger');
        const cross = document.getElementById('cross');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            hamburger.classList.toggle('hidden');
            cross.classList.toggle('hidden');
        });

        const navLinks = menu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
                hamburger.classList.remove('hidden');
                cross.classList.add('hidden');
            });
        });
    })();
</script>

<style>
    @keyframes fade-in-down {
        0% { opacity: 0; transform: translateY(-5px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down {
        animation: fade-in-down 0.2s ease-out;
    }
</style>
