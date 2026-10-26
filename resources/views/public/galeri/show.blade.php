@extends('layouts.app')

@section('title', $album->title . ' - Galeri Album WAnA')

@section('content')

<!-- 1. Breadcrumb -->
<div class="pt-8 pb-4 border-b border-gray-100 bg-[#fafbfa]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-xs font-light text-gray-500 space-x-2 items-center">
            <a href="{{ route('home') }}" class="hover:text-[#d97d25] transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('public.galeri.index') }}" class="hover:text-[#d97d25] transition">Galeri Album</a>
            <span>/</span>
            <span class="text-[#365e3e] font-medium truncate max-w-xs">{{ $album->title }}</span>
        </nav>
    </div>
</div>

<!-- 2. Hero Action Slider (Bisa Berjalan seperti HAkA Festival Bunin) -->
<section class="relative bg-[#365e3e] overflow-hidden select-none" id="actionHeroSlider" style="height: 580px;">
    @php $photos = $album->photos_list; @endphp

    <!-- Slides -->
    @foreach($photos as $idx => $photoUrl)
        <div class="album-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" data-index="{{ $idx }}">
            <img src="{{ $photoUrl }}" alt="{{ $album->title }} - Slide {{ $idx + 1 }}" class="w-full h-full object-cover">
            <!-- Vignette overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#365e3e] via-[#365e3e]/25 to-[#365e3e]/40"></div>
        </div>
    @endforeach

    <!-- Content overlay at bottom (Identik dengan format HAkA Bunin) -->
    <div class="absolute bottom-0 left-0 right-0 z-20 p-6 sm:p-10 lg:p-12">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-end justify-between gap-6">
            
            <div class="max-w-3xl text-white">
                <div class="inline-flex items-center gap-2 mb-3">
                    <span class="bg-[#d97d25] text-white text-[10px] font-bold px-3 py-1 rounded uppercase tracking-widest shadow">
                        {{ $album->category }}
                    </span>
                    <span class="text-xs text-gray-300 font-light flex items-center gap-1.5 bg-[#365e3e]/70 backdrop-blur-md px-3 py-1 rounded border border-white/10">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        {{ $album->location ?: 'Aceh' }} • {{ $album->event_date ? $album->event_date->translatedFormat('d F Y') : '' }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-3 tracking-tight drop-shadow-md">
                    {{ $album->title }}
                </h1>

                <p class="text-sm sm:text-base text-gray-200 font-light leading-relaxed max-w-2xl drop-shadow">
                    {{ $album->description }}
                </p>
            </div>

            <!-- Slide navigation controls (Berjalan controls) -->
            <div class="flex items-center gap-4 bg-[#365e3e]/80 backdrop-blur-md p-2 rounded-2xl border border-white/15 self-start md:self-end">
                <div class="text-xs font-mono font-bold text-white px-2" id="slideCounter">
                    1 / {{ count($photos) }}
                </div>

                <div class="flex items-center gap-1">
                    <button type="button" onclick="prevSlide()" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-[#d97d25] text-white flex items-center justify-center transition" title="Foto Sebelumnya">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" onclick="nextSlide()" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-[#d97d25] text-white flex items-center justify-center transition" title="Foto Selanjutnya">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Slide progress line -->
    <div class="absolute top-0 left-0 h-1 bg-[#d97d25] z-30 transition-all duration-300" id="slideProgressBar" style="width: {{ count($photos) > 0 ? (100 / count($photos)) : 100 }}%;"></div>
</section>

<!-- 3. Photo Strip / Thumbnail Gallery Grid (Dominasi Putih Bersih) -->
<section class="py-16 sm:py-20 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4 border-b border-gray-100 pb-4">
            <div>
                <span class="text-[11px] font-bold text-[#d97d25] uppercase tracking-widest block">SEMUA FOTO DALAM ALBUM INI</span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-[#365e3e] mt-1">Dokumentasi Visual ({{ count($photos) }} Foto)</h3>
            </div>
            <p class="text-xs text-gray-500 font-light">Klik foto mana saja untuk memperbesar (Lightbox Mode)</p>
        </div>

        <!-- Thumbnails Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($photos as $idx => $photoUrl)
                <div class="group relative rounded-xl overflow-hidden aspect-video bg-gray-100 border border-gray-100 cursor-pointer hover:border-[#d97d25] transition-all duration-300 hover:scale-[1.03] shadow-sm hover:shadow-md" onclick="openLightbox({{ $idx }})">
                    <img src="{{ $photoUrl }}" alt="Foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-[#365e3e]/10 group-hover:bg-[#365e3e]/0 transition-colors"></div>
                    
                    <div class="absolute bottom-2 right-2 bg-[#365e3e]/80 backdrop-blur-sm text-[10px] text-white px-2 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity font-mono">
                        #{{ $idx + 1 }}
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

<!-- 4. "Kegiatan Kami Lainnya :" (Clean Off-White Dominance) -->
@if($otherAlbums->count() > 0)
<section class="py-20 sm:py-28 bg-[#fafbfa] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12 max-w-2xl mx-auto">
            <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">REKOMENDASI ALBUM</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#365e3e]">Kegiatan Kami Lainnya :</h2>
            <div class="w-12 h-1 bg-[#d97d25] mx-auto mt-3 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($otherAlbums as $item)
                <div class="group rounded-2xl overflow-hidden border border-gray-100 hover:border-[#d97d25]/50 transition-all duration-300 bg-white flex flex-col hover:shadow-xl">
                    
                    <div class="relative h-56 overflow-hidden bg-gray-100">
                        <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#365e3e]/70 via-transparent to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-[#d97d25] text-white text-[10px] font-bold px-2.5 py-0.5 rounded uppercase tracking-wider shadow">
                            {{ $item->category }}
                        </span>
                        <span class="absolute top-4 right-4 bg-[#365e3e]/80 backdrop-blur-md text-white text-[10px] px-2 py-0.5 rounded border border-white/10 font-mono">
                            {{ $item->photo_count }} Foto
                        </span>
                    </div>

                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <span class="text-xs text-[#d97d25] font-semibold block mb-1">
                                {{ $item->category }}
                            </span>
                            <h3 class="text-base sm:text-lg font-bold text-[#365e3e] group-hover:text-[#d97d25] transition line-clamp-2 leading-snug">
                                {{ $item->title }}
                            </h3>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-500 font-light truncate max-w-[180px]">{{ $item->location ?: 'Aceh' }}</span>
                            <a href="{{ route('public.galeri.show', $item->slug ?: $item->id) }}" class="w-9 h-9 rounded-full bg-[#365e3e] group-hover:bg-[#d97d25] text-white flex items-center justify-center transition transform group-hover:translate-x-1 shadow">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('public.galeri.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#365e3e] hover:bg-[#d97d25] text-white text-xs font-bold tracking-wider uppercase transition shadow-md">
                <span>Lihat Seluruh Album Foto WAnA</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

    </div>
</section>
@endif

<!-- 5. Fullscreen Lightbox Modal -->
<div id="photoLightbox" class="fixed inset-0 z-50 bg-[#365e3e]/95 hidden flex flex-col items-center justify-center p-4">
    <button type="button" onclick="closeLightbox()" class="absolute top-6 right-6 text-white/70 hover:text-white p-2 rounded-full bg-white/10 hover:bg-white/20 transition z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>

    <div class="relative max-w-5xl max-h-[85vh] w-full flex items-center justify-center">
        <img id="lightboxImg" src="" alt="Zoom Foto" class="max-w-full max-h-[80vh] object-contain rounded-lg shadow-2xl">
        
        <button type="button" onclick="prevLightbox()" class="absolute left-2 sm:-left-12 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/15 hover:bg-[#d97d25] text-white flex items-center justify-center transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" onclick="nextLightbox()" class="absolute right-2 sm:-right-12 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/15 hover:bg-[#d97d25] text-white flex items-center justify-center transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>

    <div class="mt-4 text-xs font-mono text-gray-300" id="lightboxCounter">1 / 1</div>
</div>

<!-- JavaScript for Walking Slideshow & Lightbox -->
<script>
    const photoList = @json($photos);
    const totalSlides = photoList.length;
    let currentSlideIdx = 0;
    const slides = document.querySelectorAll('.album-slide');
    const slideCounter = document.getElementById('slideCounter');
    const progressBar = document.getElementById('slideProgressBar');
    let autoPlayTimer = null;

    function showSlide(index) {
        if (!totalSlides) return;
        currentSlideIdx = (index + totalSlides) % totalSlides;

        slides.forEach((slide, idx) => {
            if (idx === currentSlideIdx) {
                slide.classList.remove('opacity-0', 'z-0');
                slide.classList.add('opacity-100', 'z-10');
            } else {
                slide.classList.remove('opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'z-0');
            }
        });

        if (slideCounter) {
            slideCounter.textContent = `${currentSlideIdx + 1} / ${totalSlides}`;
        }

        if (progressBar) {
            const percent = ((currentSlideIdx + 1) / totalSlides) * 100;
            progressBar.style.width = percent + '%';
        }
    }

    function nextSlide() {
        showSlide(currentSlideIdx + 1);
        resetAutoPlay();
    }

    function prevSlide() {
        showSlide(currentSlideIdx - 1);
        resetAutoPlay();
    }

    function startAutoPlay() {
        if (totalSlides > 1) {
            autoPlayTimer = setInterval(() => {
                showSlide(currentSlideIdx + 1);
            }, 5000); // Jalan setiap 5 detik
        }
    }

    function resetAutoPlay() {
        if (autoPlayTimer) clearInterval(autoPlayTimer);
        startAutoPlay();
    }

    // Lightbox Controls
    let currentLightboxIdx = 0;
    const lightboxModal = document.getElementById('photoLightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxCounter = document.getElementById('lightboxCounter');

    function openLightbox(idx) {
        currentLightboxIdx = idx;
        updateLightbox();
        lightboxModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightboxModal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    function updateLightbox() {
        if (currentLightboxIdx >= 0 && currentLightboxIdx < photoList.length) {
            lightboxImg.src = photoList[currentLightboxIdx];
            lightboxCounter.textContent = `${currentLightboxIdx + 1} / ${photoList.length}`;
        }
    }

    function nextLightbox() {
        currentLightboxIdx = (currentLightboxIdx + 1) % photoList.length;
        updateLightbox();
    }

    function prevLightbox() {
        currentLightboxIdx = (currentLightboxIdx - 1 + photoList.length) % photoList.length;
        updateLightbox();
    }

    document.addEventListener('keydown', (e) => {
        if (!lightboxModal.classList.contains('hidden')) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') nextLightbox();
            if (e.key === 'ArrowLeft') prevLightbox();
        } else {
            if (e.key === 'ArrowRight') nextSlide();
            if (e.key === 'ArrowLeft') prevSlide();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        startAutoPlay();

        const hero = document.getElementById('actionHeroSlider');
        if (hero) {
            hero.addEventListener('mouseenter', () => {
                if (autoPlayTimer) clearInterval(autoPlayTimer);
            });
            hero.addEventListener('mouseleave', () => {
                startAutoPlay();
            });
        }
    });
</script>

@endsection

