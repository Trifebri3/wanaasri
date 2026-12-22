@extends('layouts.app')

@section('title', $setting('site_title', app()->getLocale() === 'en' ? 'WAnA - Warna Asri untuk Alam' : 'Beranda - Warna Asri untuk Alam (WAnA)'))

@section('content')
@php
    $heroHeight = $setting('hero_height', '720px');
    $overlayOpacity = max(20, min(95, (int) $setting('hero_overlay_opacity', 80))) / 100;
@endphp

<!-- =========================================================================
     SECTION 1: HERO SLIDER (Dynamic from Sliders + Appearance Settings)
========================================================================= -->
<section id="hero-slider" class="relative w-full overflow-hidden select-none bg-[#365e3e]" style="height: {{ $heroHeight }}; min-height: 540px;">
    
    <div class="relative w-full h-full">
        @forelse($sliders as $index => $slide)
            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}" data-index="{{ $index }}">
                
                <div class="absolute inset-0 z-0">
                    <img src="{{ $slide->image }}" alt="{{ $slide->title }}" class="w-full h-full object-cover object-center transform scale-105 transition-transform duration-10000">
                    <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(0,0,0,{{ $overlayOpacity }}), rgba(0,0,0,{{ $overlayOpacity * 0.55 }}), transparent);"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
                </div>

                <div class="container mx-auto px-6 sm:px-10 lg:px-16 relative z-10 h-full flex items-center">
                    <div class="max-w-3xl pt-10 sm:pt-0">
                        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white uppercase tracking-tight leading-[1.1] mb-5 sm:mb-6 drop-shadow-md">
                            {{ $slide->title }}
                        </h1>
                        <p class="text-sm sm:text-base lg:text-lg text-white/95 font-light leading-relaxed mb-8 max-w-2xl drop-shadow">
                            {{ $slide->subtitle }}
                        </p>
                        <div>
                            <a href="{{ $slide->button_url ? (str_starts_with($slide->button_url, '#') ? route('public.kontak') : $slide->button_url) : route('public.kontak') }}" class="inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white font-bold text-sm tracking-wide shadow-xl transition-all duration-300 group hover:scale-105 active:scale-95">
                                <span>{{ $slide->button_text ?: (app()->getLocale() === 'en' ? 'Join Now' : 'Bergabung Sekarang') }}</span>
                                <span class="w-7 h-7 rounded-full bg-white text-[#365e3e] flex items-center justify-center transition-transform group-hover:translate-x-1 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="hero-slide absolute inset-0 opacity-100 z-10" data-index="0">
                <div class="absolute inset-0 z-0">
                    <img src="{{ $setting('default_hero_bg', asset('images/gambar1.png')) }}" alt="WAnA Konservasi" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(0,0,0,{{ $overlayOpacity }}), rgba(0,0,0,{{ $overlayOpacity * 0.55 }}), transparent);"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
                </div>

                <div class="container mx-auto px-6 sm:px-10 lg:px-16 relative z-10 h-full flex items-center">
                    <div class="max-w-3xl pt-10 sm:pt-0">
                        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white uppercase tracking-tight leading-[1.1] mb-5 sm:mb-6 drop-shadow-md">
                            GOTONG ROYONG UNTUK INOVASI BASIS ALAM
                        </h1>
                        <p class="text-sm sm:text-base lg:text-lg text-white/95 font-light leading-relaxed mb-8 max-w-2xl drop-shadow">
                            Kami percaya pertumbuhan dan pembangunan yang lestari dapat tercipta dengan menempatkan alam sebagai pusat pergerakan. Bersama pemuda dan komunitas lokal, masa depan yang berkelanjutan dapat terwujud.
                        </p>
                        <div>
                            <a href="{{ route('public.kontak') }}" class="inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white font-bold text-sm tracking-wide shadow-xl transition-all duration-300 group hover:scale-105 active:scale-95">
                                <span>Bergabung Sekarang</span>
                                <span class="w-7 h-7 rounded-full bg-white text-[#365e3e] flex items-center justify-center transition-transform group-hover:translate-x-1 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Edge Navigation Arrows -->
    <button id="slider-prev" type="button" class="absolute left-4 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-[#365e3e]/80 hover:bg-[#365e3e] text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all duration-300 hover:scale-110 active:scale-95 shadow-xl" aria-label="Slide Sebelumnya">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <button id="slider-next" type="button" class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-[#365e3e]/80 hover:bg-[#365e3e] text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all duration-300 hover:scale-110 active:scale-95 shadow-xl" aria-label="Slide Selanjutnya">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
    </button>

    <!-- Bottom-Left Pagination Dashes -->
    <div class="absolute bottom-8 left-6 sm:left-10 lg:left-16 z-20 flex items-center gap-2.5">
        @php $slideCount = count($sliders) > 0 ? count($sliders) : 1; @endphp
        @for($i = 0; $i < $slideCount; $i++)
            <button type="button" class="dash-indicator transition-all duration-300 rounded-full cursor-pointer {{ $i === 0 ? 'w-14 h-1.5 bg-[#d97d25]' : 'w-7 h-1.5 bg-white/50 hover:bg-white' }}" onclick="jumpToSlide({{ $i }})" aria-label="Slide {{ $i + 1 }}"></button>
        @endfor
    </div>

</section>


<!-- =========================================================================
     SECTION 2: MEMBANGUN GERAKAN BERBASIS ALAM (Dynamic Content & Photos)
========================================================================= -->
@if($setting('home_about_show', '1') === '1')
<section class="py-20 sm:py-28 bg-white overflow-hidden border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <!-- Left Column: Dynamic 3-Photo Collage -->
            <div class="lg:col-span-6 relative">
                <div class="absolute -top-6 -left-6 w-64 h-64 bg-[#365e3e]/5 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-6 -right-6 w-64 h-64 bg-[#d97d25]/5 rounded-full blur-3xl pointer-events-none"></div>

                <div class="grid grid-cols-12 gap-3.5 sm:gap-4 relative items-stretch">
                    
                    <div class="col-span-7 relative group">
                        <a href="{{ route('public.galeri.index') }}" class="block h-[340px] sm:h-[480px] rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl bg-gray-100 border border-gray-100 relative">
                            <img src="{{ $setting('home_about_img_1', '/images/gambar1.png') }}" 
                                 alt="{{ $setting('home_about_img_1_title', 'Konservasi WAnA') }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-0 inset-x-0 p-4 sm:p-5 pb-5 sm:pb-6 text-white">
                                <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-[9px] sm:text-[10px] font-bold tracking-wider uppercase mb-1.5 sm:mb-2 border border-white/25 text-[#f8d57e]">
                                    {{ $setting('home_about_img_1_tag', 'Lanskap Alami') }}
                                </span>
                                <h3 class="text-xs sm:text-base font-bold leading-snug">{{ $setting('home_about_img_1_title', 'Perlindungan Satwa Liar & Hutan Tropis') }}</h3>
                            </div>
                        </a>
                    </div>

                    <div class="col-span-5 flex flex-col justify-between gap-3 sm:gap-4 pt-3 sm:pt-8">
                        <div class="h-[160px] sm:h-[225px] rounded-2xl sm:rounded-3xl overflow-hidden shadow-lg bg-gray-100 border border-gray-100 relative group">
                            <a href="{{ route('public.galeri.index') }}" class="block w-full h-full">
                                <img src="{{ $setting('home_about_img_2', '/storage/uploads/KJ4XwDVW8QspRidUTQIim8rChQgcSkyftRwhbHqc.jpg') }}" 
                                     alt="{{ $setting('home_about_img_2_title', 'Restorasi Pesisir') }}" 
                                     class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                                <div class="absolute bottom-0 inset-x-0 p-3 sm:p-3.5 text-white">
                                    <span class="text-[9px] sm:text-[10px] font-bold text-[#f8d57e] uppercase tracking-wider block">{{ $setting('home_about_img_2_tag', 'Restorasi Pesisir') }}</span>
                                    <p class="text-[11px] sm:text-xs font-bold leading-tight line-clamp-1">{{ $setting('home_about_img_2_title', 'Mangrove Climate Action') }}</p>
                                </div>
                            </a>
                        </div>

                        <div class="h-[155px] sm:h-[210px] rounded-2xl sm:rounded-3xl overflow-hidden shadow-lg bg-gray-100 border border-gray-100 relative group">
                            <a href="{{ route('public.galeri.index') }}" class="block w-full h-full">
                                <img src="{{ $setting('home_about_img_3', '/storage/uploads/fcd2cHeQbLOUSrxhzGgKfzxipeo7oRR8W30XxwQc.jpg') }}" 
                                     alt="{{ $setting('home_about_img_3_title', 'Riset Konservasi') }}" 
                                     class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                                <div class="absolute bottom-0 inset-x-0 p-3 sm:p-3.5 text-white">
                                    <span class="text-[9px] sm:text-[10px] font-bold text-[#f8d57e] uppercase tracking-wider block">{{ $setting('home_about_img_3_tag', 'Riset Konservasi') }}</span>
                                    <p class="text-[11px] sm:text-xs font-bold leading-tight line-clamp-1">{{ $setting('home_about_img_3_title', 'Pemantauan Lanskap') }}</p>
                                </div>
                            </a>
                        </div>
                    </div>

                </div>

                <div class="hidden sm:inline-flex items-center gap-2.5 absolute -bottom-5 right-6 z-10 px-4 py-2.5 rounded-2xl bg-white/95 backdrop-blur-md shadow-xl border border-gray-100/90">
                    <div class="w-7 h-7 rounded-lg bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest leading-none">Prinsip Aksi</p>
                        <p class="text-xs font-extrabold text-[#365e3e] leading-tight mt-0.5">Solusi Berbasis Alam</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Dynamic Narrative & 3 Impact Items -->
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">{{ $setting('home_about_badge', 'GERAKAN BERBASIS ALAM') }}</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#365e3e] tracking-tight leading-tight">
                        {{ $setting('home_about_title', 'Membangun Gerakan Konservasi Berbasis Alam') }}
                    </h2>
                </div>

                <p class="text-sm sm:text-base text-gray-600 font-light leading-relaxed">
                    {{ $setting('home_about_desc') }}
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center shrink-0 border border-[#365e3e]/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-[#d97d25] tracking-tight">{{ $setting('home_about_stat_1_title', '200+ Pemuda Bergerak') }}</h4>
                            <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">{{ $setting('home_about_stat_1_desc') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center shrink-0 border border-[#365e3e]/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-[#d97d25] tracking-tight">{{ $setting('home_about_stat_2_title', '9 Proyek Konservasi') }}</h4>
                            <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">{{ $setting('home_about_stat_2_desc') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center shrink-0 border border-[#365e3e]/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13"/></svg>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-[#d97d25] tracking-tight">{{ $setting('home_about_stat_3_title', '600+ Pohon Dipulihkan') }}</h4>
                            <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">{{ $setting('home_about_stat_3_desc') }}</p>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('public.tentang') }}" class="inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white font-bold text-xs tracking-wider uppercase shadow-md transition-all duration-300 group hover:scale-105 active:scale-95">
                        <span>{{ app()->getLocale() === 'en' ? 'Learn More About Us' : 'Kenali Kami Lebih Dekat' }}</span>
                        <span class="w-6 h-6 rounded-full bg-white text-[#365e3e] flex items-center justify-center transition-transform group-hover:translate-x-1 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
@endif


<!-- =========================================================================
     SECTION 3: KOMITMEN DARI BERAGAM AKTOR (Dynamic)
========================================================================= -->
@if($setting('home_partners_show', '1') === '1')
<section class="py-20 sm:py-28 bg-[#fafbfa] relative overflow-hidden border-b border-gray-100">
    <div class="absolute inset-0 pointer-events-none opacity-[0.03]" style="background-image: url('{{ $setting('default_hero_bg', asset('images/gambar1.png')) }}'); background-size: cover; background-position: center;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <div class="lg:col-span-5 space-y-5">
                <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block">{{ $setting('home_partners_badge', 'JEJARING KOLABORASI') }}</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#365e3e] tracking-tight leading-tight">
                    {{ $setting('home_partners_title', 'Komitmen dari Beragam Aktor') }}
                </h2>
                <p class="text-sm sm:text-base text-gray-600 font-light leading-relaxed">
                    {{ $setting('home_partners_desc') }}
                </p>
                <div class="pt-2">
                    <a href="{{ route('public.mitra') }}" class="inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white font-bold text-xs tracking-wider uppercase shadow-md transition-all duration-300 group hover:scale-105 active:scale-95">
                        <span>{{ app()->getLocale() === 'en' ? 'View All Partners' : 'Lihat Semua Mitra' }}</span>
                        <span class="w-6 h-6 rounded-full bg-white text-[#365e3e] flex items-center justify-center transition-transform group-hover:translate-x-1 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @forelse($collaborators as $collab)
                        <div class="bg-white rounded-xl p-4 sm:p-5 flex flex-col items-center justify-center text-center border border-gray-100 shadow-sm hover:shadow-md hover:border-[#365e3e]/40 transition-all duration-300 group h-28">
                            @if($collab->logo)
                                <img src="{{ $collab->logo }}" alt="{{ $collab->name }}" class="max-h-12 w-auto max-w-[85%] object-contain filter grayscale group-hover:grayscale-0 transition-all duration-300">
                            @else
                                <span class="text-xs font-bold text-[#365e3e] group-hover:text-[#d97d25] transition line-clamp-2">{{ $collab->name }}</span>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-4 p-8 text-center bg-white rounded-xl border border-gray-100 text-gray-400 text-xs">
                            Belum ada mitra yang ditambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- CUSTOM DYNAMIC CONTENT BLOCKS ADDED VIA MENU 2 (KONTEN WEB) -->
@include('public.partials.dynamic-sections', ['pageKey' => 'home'])

<!-- =========================================================================
     SECTION 4: MARI BERKOLABORASI (Dynamic Banner CTA)
========================================================================= -->
@if($setting('home_cta_show', '1') === '1')
<section class="relative py-24 sm:py-32 overflow-hidden select-none bg-[#365e3e]">
    <div class="absolute inset-0 z-0">
        <img src="{{ $setting('home_cta_bg', asset('images/gambar1.png')) }}" alt="WAnA Kolaborasi" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-[#365e3e]/85 backdrop-blur-[1px]"></div>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 relative z-10 text-center text-white space-y-6">
        <h2 class="text-3xl sm:text-5xl font-black uppercase tracking-tight drop-shadow-md">
            {{ $setting('home_cta_title', 'Mari Berkolaborasi') }}
        </h2>
        <p class="text-base sm:text-lg text-white/95 font-light leading-relaxed max-w-2xl mx-auto drop-shadow">
            {{ $setting('home_cta_desc') }}
        </p>
        <div class="pt-4">
            <a href="{{ $setting('home_cta_button_url', route('public.kontak')) }}" class="inline-flex items-center gap-3 px-8 py-4 rounded-full bg-[#365e3e] hover:bg-[#28462e] border-2 border-white/20 text-white font-bold text-sm tracking-wide shadow-2xl transition-all duration-300 group hover:scale-105 active:scale-95">
                <span>{{ $setting('home_cta_button_text', app()->getLocale() === 'en' ? 'Join Now' : 'Bergabung Sekarang') }}</span>
                <span class="w-7 h-7 rounded-full bg-white text-[#365e3e] flex items-center justify-center transition-transform group-hover:translate-x-1 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </span>
            </a>
        </div>
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dashes = document.querySelectorAll('.dash-indicator');
    const totalSlides = slides.length;
    let sliderTimer = null;

    function showSlide(index) {
        if (totalSlides <= 0) return;
        if (index >= totalSlides) currentSlide = 0;
        else if (index < 0) currentSlide = totalSlides - 1;
        else currentSlide = index;

        slides.forEach((slide, idx) => {
            if (idx === currentSlide) {
                slide.classList.remove('opacity-0', 'z-0', 'pointer-events-none');
                slide.classList.add('opacity-100', 'z-10');
            } else {
                slide.classList.remove('opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'z-0', 'pointer-events-none');
            }
        });

        dashes.forEach((dash, idx) => {
            if (idx === currentSlide) {
                dash.className = 'dash-indicator transition-all duration-300 rounded-full cursor-pointer w-14 h-1.5 bg-[#d97d25]';
            } else {
                dash.className = 'dash-indicator transition-all duration-300 rounded-full cursor-pointer w-7 h-1.5 bg-white/50 hover:bg-white';
            }
        });
    }

    function nextSlide() { showSlide(currentSlide + 1); }
    function prevSlide() { showSlide(currentSlide - 1); }
    function jumpToSlide(index) { showSlide(index); resetTimer(); }
    function startAutoPlay() { if (totalSlides > 1) sliderTimer = setInterval(nextSlide, 7000); }
    function resetTimer() { if (sliderTimer) clearInterval(sliderTimer); startAutoPlay(); }

    document.addEventListener('DOMContentLoaded', () => {
        showSlide(0);
        startAutoPlay();
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');
        const sliderContainer = document.getElementById('hero-slider');
        if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); resetTimer(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); resetTimer(); });
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', () => { if (sliderTimer) clearInterval(sliderTimer); });
            sliderContainer.addEventListener('mouseleave', () => { startAutoPlay(); });
        }
    });
</script>
@endpush
