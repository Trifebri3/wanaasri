@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Activities & Gallery - WAnA' : 'Kegiatan & Galeri - WAnA')

@section('content')

<!-- Page Hero Header -->
<div class="relative bg-forest pt-32 pb-20 overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 bg-no-repeat bg-cover opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at center, #d97d25 0%, transparent 60%);"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight mb-4">
            {{ app()->getLocale() === 'en' ? 'Activities & Visual Gallery' : 'Kegiatan & Galeri Visual' }}
        </h1>
        <p class="max-w-2xl mx-auto text-lg text-gray-300 font-light leading-relaxed">
            {{ app()->getLocale() === 'en' ? 'A timeline of WAnA operations and captured moments proving the action of youths in saving nature.' : 'Rekam jejak rangkaian aksi nyata Warna Asri Untuk Alam (WAnA) serta momen visual yang membuktikan aksi pemuda.' }}
        </p>
    </div>
</div>

<!-- Activities Section -->
<section id="kegiatan" class="py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center mb-20 max-w-3xl mx-auto">
            <div class="inline-flex items-center space-x-3 mb-4">
                <span class="h-[1px] w-8 bg-orange_wana"></span>
                <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                    {{ app()->getLocale() === 'en' ? 'Timeline' : 'Rekam Jejak' }}
                </span>
                <span class="h-[1px] w-8 bg-orange_wana"></span>
            </div>
            <h2 class="text-3xl md:text-5xl font-bold text-forest leading-tight mb-6">
                {{ app()->getLocale() === 'en' ? 'Our Milestones & Actions' : 'Aksi Nyata Lapangan' }}
            </h2>
        </div>

        <div class="relative max-w-5xl mx-auto">
            <!-- Timeline bar on desktop -->
            <div class="hidden md:block absolute left-1/4 top-0 bottom-0 w-[1px] bg-gray-200 transform -translate-x-1/2"></div>

            <div class="space-y-12 md:space-y-16">
                @foreach($activities as $item)
                    <div class="relative flex flex-col md:flex-row group">
                        <div class="md:w-1/4 flex-shrink-0 md:pr-12 md:text-right mb-4 md:mb-0">
                            <span class="text-orange_wana font-bold text-xl md:text-2xl block">
                                {{ $item->date ? $item->date->translatedFormat('d F') : '' }}
                            </span>
                            <span class="text-gray-400 font-light text-sm uppercase tracking-widest">
                                {{ $item->date ? $item->date->format('Y') : '' }}
                            </span>
                        </div>

                        <!-- Dot on timeline -->
                        <div class="hidden md:flex absolute left-1/4 transform -translate-x-1/2 mt-1.5 w-4 h-4 rounded-full bg-white border-2 border-orange_wana items-center justify-center z-10 group-hover:scale-150 transition-transform duration-500">
                            <div class="w-1.5 h-1.5 bg-orange_wana rounded-full scale-0 group-hover:scale-100 transition-transform duration-300"></div>
                        </div>

                        <!-- Card -->
                        <div class="md:w-3/4 md:pl-12">
                            <div class="bg-gray-50 border border-gray-100 p-8 rounded-lg shadow-sm group-hover:shadow-xl group-hover:bg-white group-hover:border-orange_wana/30 transition-all duration-500 relative overflow-hidden flex flex-col sm:flex-row gap-6">
                                <div class="absolute left-0 top-0 w-1 h-full bg-orange_wana opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-l"></div>
                                
                                @if($item->image)
                                    <div class="w-full sm:w-48 h-32 flex-shrink-0 bg-gray-100 rounded overflow-hidden">
                                        <img src="{{ $item->image }}" alt="Activity Image" class="w-full h-full object-cover">
                                    </div>
                                @endif

                                <div class="flex-grow">
                                    <h3 class="text-2xl font-bold text-forest mb-3">{{ $item->title }}</h3>

                                    <div class="flex items-center space-x-2 text-gray-500 mb-4">
                                        <svg class="w-4 h-4 text-orange_wana" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                        </svg>
                                        <span class="text-sm font-medium tracking-wide">{{ $item->location }}</span>
                                    </div>

                                    <p class="text-gray-600 font-light leading-relaxed text-sm">
                                        {{ $item->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section id="galeri" class="py-24 bg-forest relative overflow-hidden border-t border-white/5">
    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: repeating-linear-gradient(45deg, #d97d25 0, #d97d25 1px, transparent 0, transparent 50%); background-size: 60px 60px;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center space-x-3 mb-4">
                    <span class="h-[1px] w-8 bg-orange_wana"></span>
                    <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                        {{ app()->getLocale() === 'en' ? 'Captured Moments' : 'Galeri Foto' }}
                    </span>
                </div>
                <h2 class="text-3xl md:text-5xl font-bold text-white leading-tight">
                    {{ app()->getLocale() === 'en' ? 'Visual Evidence of Actions' : 'Merekam Jejak Aksi' }}
                </h2>
            </div>
            <div class="md:text-right max-w-sm">
                <p class="text-gray-400 font-light text-base leading-relaxed">
                    {{ app()->getLocale() === 'en' ? 'Every photo is proof that youths in Aceh are standing up and taking steps for their environment.' : 'Setiap foto adalah bukti nyata bahwa anak muda Aceh berdiri tegak dan bertindak demi kelestarian lingkungannya.' }}
                </p>
            </div>
        </div>

        <!-- Dynamic Responsive grid for Gallery -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($galleries as $item)
                <div class="group relative rounded-lg overflow-hidden border border-white/5 shadow-xl h-80">
                    <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-forest via-forest/40 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-300"></div>
                    <div class="absolute inset-4 border border-orange_wana/0 group-hover:border-orange_wana/30 transition-colors duration-500 z-10 pointer-events-none rounded"></div>
                    
                    <div class="absolute top-4 left-4 z-20">
                        <span class="bg-orange_wana/90 text-white text-[9px] font-bold px-2 py-0.5 rounded tracking-widest uppercase">
                            {{ $item->category }}
                        </span>
                    </div>

                    <div class="absolute bottom-0 left-0 p-6 w-full transform translate-y-3 group-hover:translate-y-0 transition-transform duration-300 z-20">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $item->title }}</h3>
                        @if($item->description)
                            <p class="text-gray-300 font-light text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100 leading-relaxed">
                                {{ $item->description }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
    </div>
</section>

@endsection
