@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Photo Albums Gallery - WAnA' : 'Galeri Album Foto - WAnA')

@section('content')

<!-- 1. Header Banner -->
<div class="relative pt-20 pb-12 overflow-hidden bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#365e3e]/10 border border-[#365e3e]/20 text-xs font-semibold text-[#365e3e] mb-4">
            <span class="w-2 h-2 rounded-full bg-[#365e3e] animate-pulse"></span>
            <span>{{ app()->getLocale() === 'en' ? 'WAnA Visual Albums' : 'Dokumentasi Aksi Nyata' }}</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-[#365e3e] tracking-tight mb-4">
            {{ app()->getLocale() === 'en' ? 'Photo Albums & Field Actions' : 'Galeri Album Foto Kegiatan' }}
        </h1>
        <p class="max-w-2xl mx-auto text-base text-gray-600 font-light leading-relaxed">
            {{ app()->getLocale() === 'en'
                ? 'Explore captured visual moments from every conservation initiative, mangrove planting, youth education, and wildlife campaign in the field.'
                : 'Jelajahi rangkuman visual dari setiap aksi restorasi, penanaman mangrove, edukasi sekolah alam, dan kampanye satwa liar oleh anak muda.' }}
        </p>
    </div>
</div>

<!-- 2. Interactive Walking Featured Carousel ("Bisa Berjalan") -->
@if($albums->count() > 0)
@php $heroAlbum = $albums->first(); @endphp
<section class="py-12 bg-[#fafbfa] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="text-[11px] font-bold text-[#d97d25] uppercase tracking-widest block">SOROTAN AKSI BERJALAN</span>
                <h2 class="text-xl md:text-2xl font-bold text-[#365e3e] mt-0.5">{{ $heroAlbum->title }}</h2>
            </div>
            <a href="{{ route('public.galeri.show', $heroAlbum->slug ?: $heroAlbum->id) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#d97d25] hover:text-[#365e3e] transition">
                <span>Buka Detail Album</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <!-- Autoplay walking slider container -->
        <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/10 group bg-[#365e3e]" id="walkingHeroSlider" style="height: 480px;">
            @php $heroPhotos = $heroAlbum->photos_list; @endphp
            
            @foreach($heroPhotos as $idx => $photoUrl)
                <div class="hero-walk-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" data-index="{{ $idx }}">
                    <img src="{{ $photoUrl }}" alt="{{ $heroAlbum->title }} - Foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#365e3e]/90 via-[#365e3e]/30 to-transparent"></div>
                </div>
            @endforeach

            <!-- Controls overlay -->
            <div class="absolute bottom-6 left-6 right-6 z-20 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="max-w-xl text-white">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-[#d97d25] text-white text-[10px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider">
                            {{ $heroAlbum->category }}
                        </span>
                        <span class="text-xs text-gray-300 font-light flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            {{ $heroAlbum->location ?: 'Aceh' }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-200 font-light line-clamp-2 leading-relaxed">
                        {{ $heroAlbum->description }}
                    </p>
                </div>

                <!-- Slide counter & navigation buttons -->
                <div class="flex items-center gap-3">
                    <div class="bg-[#365e3e]/70 backdrop-blur-md px-3 py-1.5 rounded-full text-xs font-mono text-white/90 border border-white/10" id="walkCounter">
                        1 / {{ count($heroPhotos) }}
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="prevWalkSlide()" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#d97d25] text-white flex items-center justify-center transition border border-white/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" onclick="nextWalkSlide()" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#d97d25] text-white flex items-center justify-center transition border border-white/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Dot Indicators -->
            <div class="absolute top-6 right-6 z-20 flex items-center gap-1.5" id="walkDots">
                @foreach($heroPhotos as $idx => $photoUrl)
                    <button type="button" onclick="goToWalkSlide({{ $idx }})" class="w-2.5 h-1.5 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-6 bg-[#d97d25]' : 'bg-white/40 hover:bg-white' }}"></button>
                @endforeach
            </div>
        </div>

    </div>
</section>
@endif

<!-- 3. All Albums Grid Section (Clean White Dominance like haka.or.id/galeri-haka/) -->
<section class="py-20 sm:py-28 bg-[#fafbfa] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 md:px-16">

        <!-- Category Filters -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-12">
            <div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-[#365e3e]">Daftar Seluruh Album</h3>
                <p class="text-xs sm:text-sm text-gray-500 font-light mt-1">Pilih album untuk melihat rangkaian foto dokumentasi lengkap yang bisa berjalan</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('public.galeri.index') }}" class="px-4 py-2 rounded-full text-xs font-bold transition {{ !request()->filled('category') ? 'bg-[#d97d25] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                    Semua Album
                </a>
                @foreach($categories as $cat)
                    @php $catVal = app()->getLocale() === 'en' ? ($cat->category_en ?: $cat->category_id) : $cat->category_id; @endphp
                    @if(!empty($catVal))
                        <a href="{{ route('public.galeri.index', ['category' => $cat->category_id]) }}" class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('category') === $cat->category_id ? 'bg-[#d97d25] text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                            {{ $catVal }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Album Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($albums as $album)
                <div class="group rounded-2xl overflow-hidden border border-gray-100 hover:border-[#d97d25]/50 transition-all duration-300 flex flex-col bg-white hover:shadow-xl">
                    
                    <!-- Cover with photo count and badges -->
                    <div class="relative h-60 overflow-hidden bg-gray-100">
                        <img src="{{ $album->image }}" alt="{{ $album->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#365e3e]/60 via-transparent to-[#365e3e]/20"></div>

                        <!-- Top Badges -->
                        <div class="absolute top-4 left-4 right-4 flex items-center justify-between z-10">
                            <span class="bg-[#d97d25] text-white text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider shadow">
                                {{ $album->category }}
                            </span>

                            <span class="bg-[#365e3e]/80 backdrop-blur-md text-white text-xs font-medium px-2.5 py-1 rounded-md shadow flex items-center gap-1.5 border border-white/10 font-mono">
                                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>{{ $album->photo_count }} Foto</span>
                            </span>
                        </div>

                        <!-- Mini indicator: clickable hint -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-[#365e3e]/40 backdrop-blur-[2px]">
                            <span class="px-4 py-2 rounded-full bg-[#d97d25] text-white text-xs font-bold tracking-wider uppercase shadow-xl flex items-center gap-2 transform translate-y-2 group-hover:translate-y-0 transition-transform">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Putar & Lihat Foto
                            </span>
                        </div>
                    </div>

                    <!-- Album Info Body -->
                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 text-xs text-gray-500 font-light mb-2">
                                <svg class="w-3.5 h-3.5 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <span>{{ $album->location ?: 'Aceh' }}</span>
                                <span>•</span>
                                <span>{{ $album->event_date ? $album->event_date->translatedFormat('d M Y') : $album->created_at->format('Y') }}</span>
                            </div>

                            <h3 class="text-base sm:text-lg font-bold text-[#365e3e] group-hover:text-[#d97d25] transition line-clamp-1 mb-2">
                                <a href="{{ route('public.galeri.show', $album->slug ?: $album->id) }}">
                                    {{ $album->title }}
                                </a>
                            </h3>

                            <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed line-clamp-2">
                                {{ $album->description }}
                            </p>
                        </div>

                        <!-- Card Footer Action -->
                        <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-[11px] text-gray-400 font-light">Koleksi Album WAnA</span>
                            <a href="{{ route('public.galeri.show', $album->slug ?: $album->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#d97d25] group-hover:translate-x-1 transition-transform">
                                <span>Buka Album</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-3 py-20 text-center text-gray-400 font-light">
                    Belum ada album foto dalam kategori ini.
                </div>
            @endforelse
        </div>

    </div>
</section>

<!-- Walking Hero Slider Logic -->
<script>
    let currentWalkIdx = 0;
    const walkSlides = document.querySelectorAll('.hero-walk-slide');
    const totalWalkSlides = walkSlides.length;
    const walkCounter = document.getElementById('walkCounter');
    const walkDots = document.getElementById('walkDots')?.children;
    let walkTimer = null;

    function showWalkSlide(index) {
        if (!totalWalkSlides) return;
        currentWalkIdx = (index + totalWalkSlides) % totalWalkSlides;

        walkSlides.forEach((slide, idx) => {
            if (idx === currentWalkIdx) {
                slide.classList.remove('opacity-0', 'z-0');
                slide.classList.add('opacity-100', 'z-10');
            } else {
                slide.classList.remove('opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'z-0');
            }
        });

        if (walkCounter) {
            walkCounter.textContent = `${currentWalkIdx + 1} / ${totalWalkSlides}`;
        }

        if (walkDots) {
            Array.from(walkDots).forEach((dot, idx) => {
                if (idx === currentWalkIdx) {
                    dot.className = "w-6 h-1.5 rounded-full transition-all duration-300 bg-[#d97d25]";
                } else {
                    dot.className = "w-2.5 h-1.5 rounded-full transition-all duration-300 bg-white/40 hover:bg-white";
                }
            });
        }
    }

    function nextWalkSlide() {
        showWalkSlide(currentWalkIdx + 1);
        resetWalkAutoPlay();
    }

    function prevWalkSlide() {
        showWalkSlide(currentWalkIdx - 1);
        resetWalkAutoPlay();
    }

    function goToWalkSlide(idx) {
        showWalkSlide(idx);
        resetWalkAutoPlay();
    }

    function startWalkAutoPlay() {
        if (totalWalkSlides > 1) {
            walkTimer = setInterval(() => {
                showWalkSlide(currentWalkIdx + 1);
            }, 4500);
        }
    }

    function resetWalkAutoPlay() {
        if (walkTimer) clearInterval(walkTimer);
        startWalkAutoPlay();
    }

    document.addEventListener('DOMContentLoaded', () => {
        startWalkAutoPlay();

        const sliderElem = document.getElementById('walkingHeroSlider');
        if (sliderElem) {
            sliderElem.addEventListener('mouseenter', () => {
                if (walkTimer) clearInterval(walkTimer);
            });
            sliderElem.addEventListener('mouseleave', () => {
                startWalkAutoPlay();
            });
        }
    });
</script>

@endsection

