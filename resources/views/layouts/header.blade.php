<nav class="sticky top-0 z-50 shadow-sm relative border-b border-gray-100 font-sans bg-white/95 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">

            <!-- 1. Logo WAnA -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center group">
                    <img class="h-10 sm:h-12 w-auto transition-transform duration-300 group-hover:scale-105" src="{{ asset('images/logo1.png') }}" alt="WAnA Logo">
                </a>
            </div>

            <!-- 2. Desktop Navigation Menu (hidden on mobile, visible on desktop lg+) -->
            <div class="hidden lg:flex items-center space-x-6 xl:space-x-8">

                <!-- Beranda / Home -->
                <a href="{{ route('home') }}" class="text-sm font-medium transition duration-300 {{ request()->routeIs('home') && !request()->has('section') ? 'text-[#365e3e] font-bold border-b-2 border-[#365e3e] pb-1' : 'text-gray-700 hover:text-[#365e3e]' }}">
                    {{ app()->getLocale() === 'en' ? 'Home' : 'Beranda' }}
                </a>

                <!-- Tentang WAnA (Dropdown 4 item) -->
                <div class="relative group">
                    <button type="button" class="inline-flex items-center text-sm font-medium py-2 transition duration-300 focus:outline-none {{ request()->routeIs('public.tentang') || request()->routeIs('public.mitra') || request()->routeIs('public.tim') || request()->routeIs('public.kontak') ? 'text-[#365e3e] font-bold' : 'text-gray-700 hover:text-[#365e3e]' }}">
                        <span>{{ app()->getLocale() === 'en' ? 'About WAnA' : 'Tentang WAnA' }}</span>
                        <svg class="w-4 h-4 ml-1 transition-transform duration-200 group-hover:rotate-180 opacity-70 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Bar -->
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 transform translate-y-2 group-hover:translate-y-0 absolute top-full left-0 w-64 pt-2 z-50">
                        <div class="border border-gray-100 rounded-2xl p-2 shadow-2xl space-y-1 bg-white">
                            <a href="{{ route('public.tentang') }}" class="block px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group/item">
                                <span class="block text-xs font-semibold text-gray-800 group-hover/item:text-[#365e3e] transition-colors">
                                    {{ app()->getLocale() === 'en' ? 'What is WAnA' : 'Apa Itu WAnA' }}
                                </span>
                                <span class="block text-[10px] text-gray-500 font-light mt-0.5">
                                    {{ app()->getLocale() === 'en' ? 'Vision, mission & movement' : 'Visi, misi & pergerakan alam' }}
                                </span>
                            </a>
                            <a href="{{ route('public.mitra') }}" class="block px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group/item">
                                <span class="block text-xs font-semibold text-gray-800 group-hover/item:text-[#365e3e] transition-colors">
                                    {{ app()->getLocale() === 'en' ? 'WAnA Partners' : 'Mitra WAnA' }}
                                </span>
                                <span class="block text-[10px] text-gray-500 font-light mt-0.5">
                                    {{ app()->getLocale() === 'en' ? 'Agencies & community partners' : 'Lembaga & kolaborator konservasi' }}
                                </span>
                            </a>
                            <a href="{{ route('public.tim') }}" class="block px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group/item">
                                <span class="block text-xs font-semibold text-gray-800 group-hover/item:text-[#365e3e] transition-colors">
                                    {{ app()->getLocale() === 'en' ? 'WAnA Team' : 'Tim WAnA' }}
                                </span>
                                <span class="block text-[10px] text-gray-500 font-light mt-0.5">
                                    {{ app()->getLocale() === 'en' ? 'Board & youth field leaders' : 'Susunan pengurus & tim penggerak' }}
                                </span>
                            </a>
                            <a href="{{ route('public.kontak') }}" class="block px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group/item">
                                <span class="block text-xs font-semibold text-gray-800 group-hover/item:text-[#365e3e] transition-colors">
                                    {{ app()->getLocale() === 'en' ? 'Contact WAnA' : 'Kontak WAnA' }}
                                </span>
                                <span class="block text-[10px] text-gray-500 font-light mt-0.5">
                                    {{ app()->getLocale() === 'en' ? 'Secretariat & message form' : 'Alamat sekretariat & form pesan' }}
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Program WAnA -->
                <a href="{{ route('public.program') }}" class="text-sm font-medium transition duration-300 {{ request()->routeIs('public.program') ? 'text-[#365e3e] font-bold border-b-2 border-[#365e3e] pb-1' : 'text-gray-700 hover:text-[#365e3e]' }}">
                    {{ app()->getLocale() === 'en' ? 'WAnA Programs' : 'Program WAnA' }}
                </a>

                <!-- Kegiatan & Galeri (Dropdown 2 bar) -->
                <div class="relative group">
                    <button type="button" class="inline-flex items-center text-sm font-medium py-2 transition duration-300 focus:outline-none {{ request()->routeIs('public.kegiatan') || request()->routeIs('public.galeri.*') ? 'text-[#365e3e] font-bold' : 'text-gray-700 hover:text-[#365e3e]' }}">
                        <span>{{ app()->getLocale() === 'en' ? 'Activities & Gallery' : 'Kegiatan & Galeri' }}</span>
                        <svg class="w-4 h-4 ml-1 transition-transform duration-200 group-hover:rotate-180 opacity-70 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Bar -->
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 transform translate-y-2 group-hover:translate-y-0 absolute top-full left-0 w-64 pt-2 z-50">
                        <div class="border border-gray-100 rounded-2xl p-2 shadow-2xl space-y-1 bg-white">
                            <a href="{{ route('public.kegiatan') }}" class="block px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group/item">
                                <span class="block text-xs font-semibold text-gray-800 group-hover/item:text-[#365e3e] transition-colors">
                                    {{ app()->getLocale() === 'en' ? 'WAnA Activities' : 'Kegiatan WAnA' }}
                                </span>
                                <span class="block text-[10px] text-gray-500 font-light mt-0.5">
                                    {{ app()->getLocale() === 'en' ? 'Field action reports & timeline' : 'Update kegiatan yang telah dilakukan' }}
                                </span>
                            </a>
                            <a href="{{ route('public.galeri.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group/item">
                                <span class="block text-xs font-semibold text-gray-800 group-hover/item:text-[#365e3e] transition-colors">
                                    {{ app()->getLocale() === 'en' ? 'WAnA Photo Albums' : 'Album Foto WAnA' }}
                                </span>
                                <span class="block text-[10px] text-gray-500 font-light mt-0.5">
                                    {{ app()->getLocale() === 'en' ? 'Visual photo albums & slideshow' : 'Koleksi album foto yang bisa berjalan' }}
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Publikasi WAnA (Dropdown 2 bar) -->
                <div class="relative group">
                    <button type="button" class="inline-flex items-center text-sm font-medium py-2 transition duration-300 focus:outline-none {{ request()->routeIs('public.berita.*') || request()->routeIs('public.perpustakaan') ? 'text-[#365e3e] font-bold' : 'text-gray-700 hover:text-[#365e3e]' }}">
                        <span>{{ app()->getLocale() === 'en' ? 'WAnA Publications' : 'Publikasi WAnA' }}</span>
                        <svg class="w-4 h-4 ml-1 transition-transform duration-200 group-hover:rotate-180 opacity-70 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Bar -->
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 transform translate-y-2 group-hover:translate-y-0 absolute top-full left-0 w-64 pt-2 z-50">
                        <div class="border border-gray-100 rounded-2xl p-2 shadow-2xl space-y-1 bg-white">
                            <a href="{{ route('public.berita.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group/item">
                                <span class="block text-xs font-semibold text-gray-800 group-hover/item:text-[#365e3e] transition-colors">
                                    {{ app()->getLocale() === 'en' ? 'Articles & Opinions' : 'Artikel & Opini' }}
                                </span>
                                <span class="block text-[10px] text-gray-500 font-light mt-0.5">
                                    {{ app()->getLocale() === 'en' ? 'News, educational articles & opinions' : 'Kabar berita, artikel edukasi & opini' }}
                                </span>
                            </a>
                            <a href="{{ route('public.perpustakaan') }}" class="block px-4 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group/item">
                                <span class="block text-xs font-semibold text-gray-800 group-hover/item:text-[#365e3e] transition-colors">
                                    {{ app()->getLocale() === 'en' ? 'Library' : 'Perpustakaan' }}
                                </span>
                                <span class="block text-[10px] text-gray-500 font-light mt-0.5">
                                    {{ app()->getLocale() === 'en' ? 'Annual reports, field manuals & factsheets' : 'Laporan tahunan, buku saku & dokumen' }}
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Language Switcher -->
                <div class="flex items-center space-x-2 border-l border-gray-200 pl-5">
                    <a href="{{ route('lang.switch', 'id') }}" class="text-xs font-bold transition {{ app()->getLocale() === 'id' ? 'text-[#365e3e] font-extrabold' : 'text-gray-400 hover:text-[#365e3e]' }}">ID</a>
                    <span class="text-gray-300 text-xs">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="text-xs font-bold transition {{ app()->getLocale() === 'en' ? 'text-[#365e3e] font-extrabold' : 'text-gray-400 hover:text-[#365e3e]' }}">EN</a>
                </div>

                <!-- CTA Button: Dukung WAnA -->
                <button type="button" onclick="openDukungModal()" class="px-5 py-2.5 text-xs font-bold text-white bg-[#365e3e] hover:bg-[#28462e] rounded-full shadow-md shadow-[#365e3e]/20 transition-all duration-300 hover:scale-105 active:scale-95 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'en' ? 'Support WAnA' : 'Dukung WAnA' }}</span>
                </button>
            </div>

            <!-- Mobile Header Controls (Hamburger + Language) -->
            <div class="flex items-center lg:hidden space-x-3">
                <div class="flex items-center space-x-1.5 bg-gray-100 border border-gray-200 px-2.5 py-1 rounded-lg text-xs">
                    <a href="{{ route('lang.switch', 'id') }}" class="font-bold {{ app()->getLocale() === 'id' ? 'text-[#365e3e]' : 'text-gray-500' }}">ID</a>
                    <span class="text-gray-300">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="font-bold {{ app()->getLocale() === 'en' ? 'text-[#365e3e]' : 'text-gray-500' }}">EN</a>
                </div>

                <button id="mobile-menu-button" type="button" onclick="toggleMobileMenu()" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-700 hover:text-[#365e3e] hover:bg-gray-100 focus:outline-none" aria-label="Toggle Menu">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- FULLSCREEN SOLID OPAQUE MOBILE MENU (Zero bleed-through, completely neat & single smooth scroll) -->
<div id="mobile-menu" class="fixed inset-0 z-[9999] hidden flex-col w-full h-full overflow-y-auto bg-white">
    
    <!-- Pinned Header inside Mobile Menu -->
    <div class="sticky top-0 z-20 h-20 px-5 sm:px-6 flex items-center justify-between border-b border-gray-100 shrink-0 bg-white">
        <a href="{{ route('home') }}" onclick="closeMobileMenu()" class="flex items-center">
            <img class="h-9 w-auto" src="{{ asset('images/logo1.png') }}" alt="WAnA Logo">
        </a>

        <div class="flex items-center space-x-3">
            <!-- Language Switcher in Drawer -->
            <div class="flex items-center space-x-1.5 bg-gray-100 border border-gray-200 px-2.5 py-1 rounded-lg text-xs">
                <a href="{{ route('lang.switch', 'id') }}" class="font-bold {{ app()->getLocale() === 'id' ? 'text-[#365e3e]' : 'text-gray-500' }}">ID</a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('lang.switch', 'en') }}" class="font-bold {{ app()->getLocale() === 'en' ? 'text-[#365e3e]' : 'text-gray-500' }}">EN</a>
            </div>

            <!-- Close Button (X) -->
            <button type="button" onclick="closeMobileMenu()" class="p-2 rounded-xl text-gray-500 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 transition border border-gray-200 focus:outline-none" aria-label="Close Menu">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Navigation Scroll Container (Neat, Card-style rows with full breathing room) -->
    <div class="px-5 py-6 space-y-3 max-w-lg mx-auto w-full pb-20">
        
        <!-- 1. Beranda -->
        <a href="{{ route('home') }}" onclick="closeMobileMenu()" class="flex items-center justify-between p-3.5 rounded-2xl transition-all {{ request()->routeIs('home') && !request()->has('section') ? 'bg-[#365e3e]/10 border border-[#365e3e]/30 text-[#365e3e] font-bold' : 'bg-gray-50 border border-gray-100 text-gray-800 hover:bg-gray-100 hover:text-[#365e3e]' }}">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-[#365e3e]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <span class="text-sm font-semibold tracking-wide">{{ app()->getLocale() === 'en' ? 'Home' : 'Beranda' }}</span>
            </div>
        </a>

        <!-- 2. Tentang WAnA (Accordion) -->
        <div class="rounded-2xl bg-gray-50 border border-gray-100 overflow-hidden">
            <button type="button" onclick="toggleSubmenu('mob-tentang', 'chev-tentang')" class="w-full flex items-center justify-between p-3.5 text-gray-800 hover:text-[#365e3e] transition-colors focus:outline-none">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-[#365e3e]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-sm font-semibold tracking-wide">{{ app()->getLocale() === 'en' ? 'About WAnA' : 'Tentang WAnA' }}</span>
                </div>
                <svg id="chev-tentang" class="w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div id="mob-tentang" class="hidden px-3 pb-3 pt-1 space-y-1.5 border-t border-gray-100 bg-white">
                <a href="{{ route('public.tentang') }}" onclick="closeMobileMenu()" class="block p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    <span class="block text-xs font-semibold text-gray-800 hover:text-[#365e3e]">{{ app()->getLocale() === 'en' ? 'What is WAnA' : 'Apa Itu WAnA' }}</span>
                    <span class="block text-[11px] text-gray-500 font-light mt-0.5">{{ app()->getLocale() === 'en' ? 'Vision, mission & nature movement' : 'Visi, misi & pergerakan alam' }}</span>
                </a>
                <a href="{{ route('public.mitra') }}" onclick="closeMobileMenu()" class="block p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    <span class="block text-xs font-semibold text-gray-800 hover:text-[#365e3e]">{{ app()->getLocale() === 'en' ? 'WAnA Partners' : 'Mitra WAnA' }}</span>
                    <span class="block text-[11px] text-gray-500 font-light mt-0.5">{{ app()->getLocale() === 'en' ? 'Agencies & community partners' : 'Lembaga & kolaborator konservasi' }}</span>
                </a>
                <a href="{{ route('public.tim') }}" onclick="closeMobileMenu()" class="block p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    <span class="block text-xs font-semibold text-gray-800 hover:text-[#365e3e]">{{ app()->getLocale() === 'en' ? 'WAnA Team' : 'Tim WAnA' }}</span>
                    <span class="block text-[11px] text-gray-500 font-light mt-0.5">{{ app()->getLocale() === 'en' ? 'Board & youth field leaders' : 'Susunan pengurus & tim penggerak' }}</span>
                </a>
                <a href="{{ route('public.kontak') }}" onclick="closeMobileMenu()" class="block p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    <span class="block text-xs font-semibold text-gray-800 hover:text-[#365e3e]">{{ app()->getLocale() === 'en' ? 'Contact WAnA' : 'Kontak WAnA' }}</span>
                    <span class="block text-[11px] text-gray-500 font-light mt-0.5">{{ app()->getLocale() === 'en' ? 'Secretariat & message form' : 'Alamat sekretariat & form pesan' }}</span>
                </a>
            </div>
        </div>

        <!-- 3. Program WAnA -->
        <a href="{{ route('public.program') }}" onclick="closeMobileMenu()" class="flex items-center justify-between p-3.5 rounded-2xl bg-gray-50 border border-gray-100 text-gray-800 hover:bg-gray-100 hover:text-[#365e3e] transition-all">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center text-orange_wana">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <span class="text-sm font-semibold tracking-wide">{{ app()->getLocale() === 'en' ? 'WAnA Programs' : 'Program WAnA' }}</span>
            </div>
        </a>

        <!-- 4. Kegiatan & Galeri (Accordion) -->
        <div class="rounded-2xl bg-gray-50 border border-gray-100 overflow-hidden">
            <button type="button" onclick="toggleSubmenu('mob-kegiatan', 'chev-kegiatan')" class="w-full flex items-center justify-between p-3.5 text-gray-800 hover:text-[#365e3e] transition-colors focus:outline-none">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-[#365e3e]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-sm font-semibold tracking-wide">{{ app()->getLocale() === 'en' ? 'Activities & Gallery' : 'Kegiatan & Galeri' }}</span>
                </div>
                <svg id="chev-kegiatan" class="w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div id="mob-kegiatan" class="hidden px-3 pb-3 pt-1 space-y-1.5 border-t border-gray-100 bg-white">
                <a href="{{ route('public.kegiatan') }}" onclick="closeMobileMenu()" class="block p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    <span class="block text-xs font-semibold text-gray-800 hover:text-[#365e3e]">{{ app()->getLocale() === 'en' ? 'WAnA Activities' : 'Kegiatan WAnA' }}</span>
                    <span class="block text-[11px] text-gray-500 font-light mt-0.5">{{ app()->getLocale() === 'en' ? 'Field action reports & timeline' : 'Update kegiatan yang telah dilakukan' }}</span>
                </a>
                <a href="{{ route('public.galeri.index') }}" onclick="closeMobileMenu()" class="block p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    <span class="block text-xs font-semibold text-gray-800 hover:text-[#365e3e]">{{ app()->getLocale() === 'en' ? 'WAnA Photo Albums' : 'Album Foto WAnA' }}</span>
                    <span class="block text-[11px] text-gray-500 font-light mt-0.5">{{ app()->getLocale() === 'en' ? 'Visual photo albums & slideshow' : 'Koleksi album foto yang bisa berjalan' }}</span>
                </a>
            </div>
        </div>

        <!-- 5. Publikasi WAnA (Accordion) -->
        <div class="rounded-2xl bg-gray-50 border border-gray-100 overflow-hidden">
            <button type="button" onclick="toggleSubmenu('mob-publikasi', 'chev-publikasi')" class="w-full flex items-center justify-between p-3.5 text-gray-800 hover:text-[#365e3e] transition-colors focus:outline-none">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-[#365e3e]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <span class="text-sm font-semibold tracking-wide">{{ app()->getLocale() === 'en' ? 'WAnA Publications' : 'Publikasi WAnA' }}</span>
                </div>
                <svg id="chev-publikasi" class="w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div id="mob-publikasi" class="hidden px-3 pb-3 pt-1 space-y-1.5 border-t border-gray-100 bg-white">
                <a href="{{ route('public.berita.index') }}" onclick="closeMobileMenu()" class="block p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    <span class="block text-xs font-semibold text-gray-800 hover:text-[#365e3e]">{{ app()->getLocale() === 'en' ? 'Articles & Opinions' : 'Artikel & Opini' }}</span>
                    <span class="block text-[11px] text-gray-500 font-light mt-0.5">{{ app()->getLocale() === 'en' ? 'News, educational articles & opinions' : 'Kabar berita, artikel edukasi & opini' }}</span>
                </a>
                <a href="{{ route('public.perpustakaan') }}" onclick="closeMobileMenu()" class="block p-2.5 rounded-xl hover:bg-gray-50 transition-colors">
                    <span class="block text-xs font-semibold text-gray-800 hover:text-[#365e3e]">{{ app()->getLocale() === 'en' ? 'Library' : 'Perpustakaan' }}</span>
                    <span class="block text-[11px] text-gray-500 font-light mt-0.5">{{ app()->getLocale() === 'en' ? 'Annual reports, field manuals & documents' : 'Laporan tahunan, buku saku & dokumen' }}</span>
                </a>
            </div>
        </div>

        <!-- 6. Dukung WAnA CTA & Careline Section inside Scroll Area -->
        <div class="pt-4 space-y-3">
            <button type="button" onclick="closeMobileMenu(); openDukungModal();" class="w-full flex items-center justify-center gap-2.5 py-4 px-6 rounded-2xl text-white font-bold text-sm bg-[#365e3e] hover:bg-[#28462e] shadow-xl shadow-[#365e3e]/20 active:scale-[0.98] transition-all">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <span>{{ app()->getLocale() === 'en' ? 'Support WAnA' : 'Dukung WAnA' }}</span>
            </button>

            <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-100 text-center text-xs text-gray-500 font-light">
                <span>Careline / WhatsApp:</span>
                <a href="https://wa.me/6281263388499" target="_blank" rel="noopener noreferrer" class="ml-1 text-[#365e3e] font-bold hover:underline">+62 812 6338 8499</a>
            </div>
        </div>

    </div>
</div>

<!-- Modal Dukung WAnA (Akun Rekening & Kontak) -->
<div id="dukung-modal" class="fixed inset-0 z-[10000] hidden items-center justify-center p-4">
    <!-- Backdrop -->
    <div id="dukung-backdrop" class="fixed inset-0 bg-[#365e3e]/80 backdrop-blur-sm transition-opacity" onclick="closeDukungModal()"></div>

    <!-- Modal Content -->
    <div class="relative border border-white/10 rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl z-10 text-white" style="background-color: #365e3e;">
        <!-- Close Button -->
        <button type="button" onclick="closeDukungModal()" class="absolute top-5 right-5 text-gray-400 hover:text-white p-2 rounded-full hover:bg-white/10 transition" aria-label="Close">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-2xl bg-orange_wana/20 text-orange_wana flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] uppercase font-bold tracking-[0.2em] text-orange_wana block">
                    {{ app()->getLocale() === 'en' ? 'Support WAnA' : 'Dukung Gerakan WAnA' }}
                </span>
                <h3 class="text-xl font-bold text-white leading-tight">
                    {{ app()->getLocale() === 'en' ? 'Bank Account & Careline' : 'Akun Rekening & Kontak Resmi' }}
                </h3>
            </div>
        </div>

        <p class="text-xs text-gray-300 font-light leading-relaxed mb-6">
            {{ app()->getLocale() === 'en'
                ? 'Your support directly empowers Aceh youth in preserving wildlife, restoring native forest ecosystems, and fostering local communities.'
                : 'Setiap kontribusi Anda menjadi energi nyata bagi para pemuda Aceh dalam menjaga rimba, melindungi satwa liar, dan memulihkan bumi.' }}
        </p>

        <!-- Akun Rekening -->
        <div class="space-y-3 mb-6">
            <p class="text-[10px] uppercase tracking-wider font-semibold text-gray-400">
                {{ app()->getLocale() === 'en' ? 'Official Bank Accounts' : 'Rekening Donasi & Kemitraan' }}
            </p>

            <!-- Rekening 1: BSI -->
            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-orange_wana block">Bank Syariah Indonesia (BSI)</span>
                    <span class="text-base font-extrabold tracking-wider text-white font-mono block mt-0.5">7244 8920 18</span>
                    <span class="text-[10px] text-gray-400 block mt-0.5">a.n. Yayasan Warna Asri Untuk Alam</span>
                </div>
                <button type="button" onclick="copyToClipboard('7244892018', this)" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-orange_wana text-white text-xs font-medium transition flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Salin</span>
                </button>
            </div>

            <!-- Rekening 2: Bank Aceh -->
            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-orange_wana block">Bank Aceh Syariah</span>
                    <span class="text-base font-extrabold tracking-wider text-white font-mono block mt-0.5">0100 2240 8891</span>
                    <span class="text-[10px] text-gray-400 block mt-0.5">a.n. Warna Asri Untuk Alam</span>
                </div>
                <button type="button" onclick="copyToClipboard('010022408891', this)" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-orange_wana text-white text-xs font-medium transition flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Salin</span>
                </button>
            </div>
        </div>

        <!-- Tombol Aksi Konfirmasi & Kontak -->
        <div class="pt-4 border-t border-white/10 flex flex-col sm:flex-row gap-3">
            <a href="https://wa.me/6281263388499?text=Halo%20WAnA,%20saya%20ingin%20mengonfirmasi%20dukungan%20/%20donasi%20untuk%20gerakan%20WAnA." target="_blank" rel="noopener noreferrer" class="flex-1 py-3 px-4 rounded-xl bg-orange_wana text-white text-xs font-semibold hover:bg-orange_wana/90 transition text-center flex items-center justify-center gap-2 shadow-lg shadow-orange_wana/20">
                <span>Konfirmasi via WhatsApp</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            </a>
            <a href="#kontak" onclick="closeDukungModal()" class="py-3 px-4 rounded-xl bg-white/5 hover:bg-white/10 text-gray-300 text-xs font-medium transition text-center border border-white/10">
                Kontak Lainnya
            </a>
        </div>
    </div>
</div>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        if (menu) {
            menu.classList.remove('hidden');
            menu.classList.add('flex');
            document.body.style.overflow = 'hidden';
            document.documentElement.style.overflow = 'hidden';
        }
    }

    function closeMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        if (menu) {
            menu.classList.add('hidden');
            menu.classList.remove('flex');
            document.body.style.overflow = '';
            document.documentElement.style.overflow = '';
        }
    }

    function toggleSubmenu(id, chevronId) {
        const submenu = document.getElementById(id);
        const chevron = document.getElementById(chevronId);
        if (submenu) {
            submenu.classList.toggle('hidden');
        }
        if (chevron) {
            chevron.classList.toggle('rotate-180');
        }
    }

    function openDukungModal() {
        const modal = document.getElementById('dukung-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeDukungModal() {
        const modal = document.getElementById('dukung-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            // only remove overflow-hidden if mobile menu is not open
            const mobMenu = document.getElementById('mobile-menu');
            if (!mobMenu || mobMenu.classList.contains('hidden')) {
                document.body.classList.remove('overflow-hidden');
            }
        }
    }

    function copyToClipboard(text, btnElement) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                showCopiedFeedback(btnElement);
            });
        } else {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            showCopiedFeedback(btnElement);
        }
    }

    function showCopiedFeedback(btn) {
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<span>Tersalin!</span>';
        btn.classList.add('bg-orange_wana');
        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.classList.remove('bg-orange_wana');
        }, 2000);
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDukungModal();
            closeMobileMenu();
        }
    });
</script>

