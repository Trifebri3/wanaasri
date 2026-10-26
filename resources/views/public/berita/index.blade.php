@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'News & Updates - WAnA' : 'Berita & Informasi - WAnA')

@section('content')

<!-- Page Hero Header (Silhouette Photo Background) -->
<div class="relative pt-32 pb-20 overflow-hidden border-b border-white/5 bg-[#365e3e]">
    <!-- Silhouette Photo Background -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/gambar1.png') }}" alt="WAnA Silhouette" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-[#365e3e]/90 backdrop-blur-[1px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-[#d97d25] mb-4">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>{{ app()->getLocale() === 'en' ? 'News & Editorial' : 'Pusat Informasi & Opini' }}</span>
        </div>
        <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
            {{ app()->getLocale() === 'en' ? 'News & Media Center' : 'Pusat Berita & Informasi' }}
        </h1>
        <p class="max-w-2xl mx-auto text-base text-gray-200 font-light leading-relaxed drop-shadow">
            {{ app()->getLocale() === 'en' ? 'Read articles, reports, and coverage about our environmental movements and projects.' : 'Kumpulan artikel, rilis media, dan laporan terkini dari lapangan mengenai aksi pelestarian hutan WAnA.' }}
        </p>
    </div>
</div>

<!-- News Grid Section -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @forelse($news as $item)
                <article class="group bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-500 overflow-hidden flex flex-col h-full">
                    <a href="{{ route('public.berita.show', $item->slug) }}" class="relative h-48 overflow-hidden bg-gray-100 block">
                        <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                    </a>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center space-x-2 text-xs text-gray-400 mb-3 font-light">
                            <span>WAnA Media</span>
                            <span>•</span>
                            <span>{{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-forest mb-3 line-clamp-2 hover:text-orange_wana transition-colors">
                            <a href="{{ route('public.berita.show', $item->slug) }}">{{ $item->title }}</a>
                        </h3>
                        <p class="text-gray-600 font-light text-sm line-clamp-3 mb-6 flex-grow leading-relaxed">
                            {{ Str::limit(strip_tags($item->content), 140) }}
                        </p>
                        <a href="{{ route('public.berita.show', $item->slug) }}" class="inline-flex items-center space-x-1 text-xs font-semibold text-orange_wana hover:text-orange_wana/80 transition">
                            <span>{{ app()->getLocale() === 'en' ? 'Read More' : 'Selengkapnya' }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-20 text-gray-400 font-light">
                    {{ app()->getLocale() === 'en' ? 'No articles found.' : 'Belum ada berita terbit.' }}
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-16 flex justify-center">
            {{ $news->links() }}
        </div>

    </div>
</section>

@endsection
