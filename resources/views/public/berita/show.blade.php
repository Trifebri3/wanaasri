@extends('layouts.app')

@section('title', $article->title . ' - WAnA')

@section('content')

<article class="bg-gray-50/50 min-h-screen pt-32 pb-24 relative overflow-hidden">
    <div class="absolute -top-10 -left-10 w-64 h-64 bg-forest/5 rounded-full blur-3xl opacity-35 pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Back Button -->
        <div class="mb-8">
            <a href="{{ route('public.berita.index') }}" class="inline-flex items-center space-x-2 text-sm text-gray-500 hover:text-orange_wana transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>{{ app()->getLocale() === 'en' ? 'Back to News' : 'Kembali ke Berita' }}</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Main Content Area (2/3 width) -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-10">
                
                <!-- Category and Date -->
                <div class="flex items-center space-x-3 text-xs font-semibold text-orange_wana uppercase tracking-wider mb-4">
                    <span>WAnA Media</span>
                    <span>•</span>
                    <span class="text-gray-400 font-light">{{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}</span>
                </div>

                <!-- Title -->
                <h1 class="text-3xl sm:text-4xl font-extrabold text-forest leading-tight mb-8">
                    {{ $article->title }}
                </h1>

                <!-- Hero Image -->
                <div class="aspect-video w-full rounded-xl overflow-hidden mb-10 border border-gray-100 shadow-sm bg-gray-50">
                    <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>

                <!-- Text Content -->
                <div class="prose max-w-none text-gray-700 leading-relaxed font-light text-base space-y-6">
                    {!! nl2br(e($article->content)) !!}
                </div>

            </div>

            <!-- Side Pane / Related News (1/3 width) -->
            <div class="space-y-8">
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-bold text-forest uppercase tracking-wider border-b border-gray-100 pb-4 mb-6">
                        {{ app()->getLocale() === 'en' ? 'Recent Posts' : 'Berita Terkini' }}
                    </h3>

                    <div class="space-y-6">
                        @forelse($recentNews as $item)
                            <div class="flex space-x-4 group">
                                <a href="{{ route('public.berita.show', $item->slug) }}" class="w-20 h-16 flex-shrink-0 bg-gray-100 rounded overflow-hidden border border-gray-100 block">
                                    <img src="{{ $item->image }}" alt="Thumbnail" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>
                                <div class="flex-grow">
                                    <span class="text-[10px] text-gray-400 font-light block mb-1">
                                        {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                                    </span>
                                    <h4 class="text-sm font-bold text-forest leading-snug line-clamp-2 hover:text-orange_wana transition-colors">
                                        <a href="{{ route('public.berita.show', $item->slug) }}">{{ $item->title }}</a>
                                    </h4>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 font-light">Tidak ada berita lain.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Instagram CTA -->
                <div class="bg-forest text-white rounded-xl shadow-sm border border-white/5 p-8 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-no-repeat bg-cover opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at center, #d97d25 0%, transparent 60%);"></div>
                    <div class="relative z-10">
                        <span class="text-[10px] text-orange_wana font-bold tracking-widest uppercase block mb-1">Follow Us</span>
                        <h4 class="text-lg font-bold mb-3">Instagram @wanaasri.id</h4>
                        <p class="text-gray-300 font-light text-xs leading-relaxed mb-6">
                            {{ app()->getLocale() === 'en' ? 'Get daily updates about animal and nature conservation campaigns in Aceh.' : 'Dapatkan update harian tentang kampanye pelestarian satwa liar dan alam di Aceh secara real-time.' }}
                        </p>
                        <a href="https://instagram.com/wanaasri.id" target="_blank" class="w-full text-center block py-2.5 px-4 bg-orange_wana hover:bg-orange_wana/90 text-white font-bold rounded-lg text-xs transition">
                            {{ app()->getLocale() === 'en' ? 'Open Instagram' : 'Buka Instagram' }}
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</article>

@endsection
