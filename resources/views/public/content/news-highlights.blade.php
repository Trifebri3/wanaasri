<section id="berita" class="py-24 bg-white relative overflow-hidden border-t border-gray-100">
    <div class="absolute -top-10 -right-10 w-64 h-64 bg-orange_wana/5 rounded-full blur-3xl opacity-50"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center space-x-3 mb-4">
                    <span class="h-[1px] w-8 bg-orange_wana"></span>
                    <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                        {{ app()->getLocale() === 'en' ? 'News & Updates' : 'Kabar Terbaru' }}
                    </span>
                </div>
                <h2 class="text-3xl md:text-5xl font-bold text-forest leading-tight">
                    {{ app()->getLocale() === 'en' ? 'Latest from WAnA' : 'Berita Terkini' }}
                </h2>
            </div>
            <div>
                <a href="{{ route('public.berita.index') }}" class="inline-flex items-center space-x-2 text-sm font-semibold text-orange_wana hover:text-orange_wana/80 transition group">
                    <span>{{ app()->getLocale() === 'en' ? 'View All News' : 'Lihat Semua Berita' }}</span>
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($latestNews as $item)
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
                            {{ Str::limit(strip_tags($item->content), 120) }}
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
                <div class="col-span-3 text-center py-12 text-gray-400 font-light">
                    {{ app()->getLocale() === 'en' ? 'No recent news available.' : 'Belum ada berita terbaru.' }}
                </div>
            @endforelse
        </div>

    </div>
</section>
