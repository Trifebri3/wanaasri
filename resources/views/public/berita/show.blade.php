@extends('layouts.app')

@section('title', $article->title . ' - WAnA')

@section('content')

@php
    $wordCount = str_word_count(strip_tags($article->content));
    $readingTime = max(1, ceil($wordCount / 180));
    $currentUrl = urlencode(request()->fullUrl());
    $encodedTitle = urlencode($article->title);
@endphp

<!-- Page Header / Breadcrumb (Clean White) -->
<div class="bg-white pt-32 pb-8 border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb & Back -->
        <div class="flex items-center justify-between gap-4 text-xs">
            <a href="{{ route('public.berita.index') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-[#365e3e] font-semibold transition group">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>{{ app()->getLocale() === 'en' ? 'Back to News & Articles' : 'Kembali ke Arsip Berita' }}</span>
            </a>
            
            <div class="flex items-center gap-2 text-gray-400 font-light">
                <span class="text-[#d97d25] font-bold uppercase tracking-wider">Kabar Aksi</span>
                <span>/</span>
                <span>{{ $article->published_at ? $article->published_at->format('d M Y') : $article->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>
</div>

<article class="bg-[#fafbfa] py-12 sm:py-16 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            
            <!-- Main Article Column (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-200 p-6 sm:p-12 shadow-sm">
                
                <!-- Category Badge -->
                <div class="inline-flex items-center gap-2 mb-4">
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#d97d25]/10 text-[#d97d25]">
                        Publikasi Lapangan WAnA
                    </span>
                    <span class="text-xs text-gray-400">•</span>
                    <span class="text-xs text-gray-500 font-medium">Lanskap Konservasi Aceh</span>
                </div>

                <!-- Main Title -->
                <h1 class="text-2xl sm:text-4xl font-black text-[#365e3e] leading-tight mb-6 tracking-tight">
                    {{ $article->title }}
                </h1>

                <!-- =========================================================
                     ARTICLE STATISTICS BAR (Estimasi Baca, Pembaca, Panjang Teks, Verifikasi)
                ========================================================= -->
                <div class="p-4 rounded-2xl bg-[#fafbfa] border border-gray-200 mb-8 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs text-gray-600">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center font-bold shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-400 font-bold uppercase tracking-wider">Estimasi</span>
                            <span class="font-bold text-gray-800">{{ $readingTime }} Menit Baca</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-400 font-bold uppercase tracking-wider">Dibaca</span>
                            <span class="font-bold text-blue-800">{{ number_format($article->views ?? 135) }} Kali</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-[#d97d25]/10 text-[#d97d25] flex items-center justify-center font-bold shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-400 font-bold uppercase tracking-wider">Panjang</span>
                            <span class="font-bold text-gray-800">{{ $wordCount }} Kata</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <span class="block text-[10px] text-gray-400 font-bold uppercase tracking-wider">Redaksi</span>
                            <span class="font-bold text-emerald-700">Terverifikasi</span>
                        </div>
                    </div>
                </div>

                <!-- Featured Hero Image -->
                <div class="w-full rounded-2xl overflow-hidden mb-8 border border-gray-200 shadow-sm bg-gray-100">
                    <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-full h-auto max-h-[460px] object-cover">
                </div>

                <!-- =========================================================
                     SOCIAL SHARE BUTTONS (WhatsApp, X, Facebook, LinkedIn, Copy Link)
                ========================================================= -->
                <div class="py-4 px-5 rounded-2xl bg-[#fafbfa] border border-gray-200 mb-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <span class="text-xs font-bold text-[#365e3e] uppercase tracking-wider flex items-center gap-2 shrink-0">
                        <svg class="w-4 h-4 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        <span>Bagikan Aksi Ini:</span>
                    </span>

                    <div class="flex items-center gap-2 flex-wrap justify-center sm:justify-end">
                        <!-- WhatsApp -->
                        <a href="https://api.whatsapp.com/send?text={{ $encodedTitle }}%20{{ $currentUrl }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white transition font-bold text-xs shadow-sm" 
                           title="Bagikan ke WhatsApp">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <span>WhatsApp</span>
                        </a>

                        <!-- X / Twitter -->
                        <a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $currentUrl }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-100 text-gray-700 hover:bg-black hover:text-white transition font-bold text-xs shadow-sm" 
                           title="Bagikan ke X">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            <span>X / Twitter</span>
                        </a>

                        <!-- Facebook -->
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#1877F2]/10 text-[#1877F2] hover:bg-[#1877F2] hover:text-white transition font-bold text-xs shadow-sm" 
                           title="Bagikan ke Facebook">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            <span>Facebook</span>
                        </a>

                        <!-- LinkedIn -->
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $currentUrl }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#0A66C2]/10 text-[#0A66C2] hover:bg-[#0A66C2] hover:text-white transition font-bold text-xs shadow-sm" 
                           title="Bagikan ke LinkedIn">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            <span>LinkedIn</span>
                        </a>

                        <!-- Copy Link -->
                        <button type="button" 
                                onclick="copyArticleLink()" 
                                id="copy-btn" 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-100 text-gray-700 hover:bg-[#365e3e] hover:text-white transition font-bold text-xs shadow-sm cursor-pointer" 
                                title="Salin Tautan">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span id="copy-text">Salin Tautan</span>
                        </button>
                    </div>
                </div>

                <!-- Text Content (Clean Editorial Formatting) -->
                <div class="prose max-w-none text-gray-700 leading-relaxed font-light text-base space-y-6">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <!-- Article Bottom Metadata & Tag -->
                <div class="mt-12 pt-8 border-t border-gray-100 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Topik:</span>
                        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-medium">Edukasi Iklim</span>
                        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-medium">Pemuda Aceh</span>
                        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-medium">Konservasi Lapangan</span>
                    </div>

                    <a href="{{ route('public.berita.index') }}" class="text-xs font-bold text-[#365e3e] hover:text-[#d97d25] transition flex items-center gap-1">
                        <span>Lihat Semua Berita</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

            </div>

            <!-- Right Sidebar Column (4 cols) -->
            <div class="lg:col-span-4 space-y-8">
                
                <!-- Related Project Impact Card -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#d97d25]"></span>
                        <span class="text-[10px] font-bold text-[#d97d25] uppercase tracking-wider">STATISTIK AKSI TERKAIT</span>
                    </div>
                    <h3 class="text-base font-bold text-[#365e3e] leading-snug mb-4">
                        Capaian Inisiatif Green Expedition
                    </h3>

                    <div class="space-y-3">
                        <div class="p-3.5 rounded-xl bg-[#fafbfa] border border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-600 font-light">Siswa/i Terlibat</span>
                            <span class="text-sm font-black text-[#d97d25]">30+ Murid SD</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#fafbfa] border border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-600 font-light">Sesi Pembelajaran</span>
                            <span class="text-sm font-black text-[#365e3e]">6 Modul Edukasi</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#fafbfa] border border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-600 font-light">Bibit Pohon Tertanam</span>
                            <span class="text-sm font-black text-[#d97d25]">20 Bibit Asli</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#fafbfa] border border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-600 font-light">Wilayah Target</span>
                            <span class="text-sm font-black text-[#365e3e]">Pulau Nasi, Aceh</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Posts Box -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
                    <h3 class="text-xs font-bold text-[#365e3e] uppercase tracking-wider border-b border-gray-100 pb-3 mb-5">
                        {{ app()->getLocale() === 'en' ? 'Recent Posts' : 'Berita & Opini Terkini' }}
                    </h3>

                    <div class="space-y-5">
                        @forelse($recentNews as $item)
                            <div class="flex items-start gap-3.5 group">
                                <a href="{{ route('public.berita.show', $item->slug) }}" class="w-20 h-16 shrink-0 bg-gray-100 rounded-xl overflow-hidden border border-gray-100 block">
                                    <img src="{{ $item->image }}" alt="{{ $item->title }}" onerror="this.onerror=null;this.src='/images/gambar1.png';" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>
                                <div class="min-w-0">
                                    <span class="text-[10px] text-gray-400 font-light block mb-1">
                                        {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                                    </span>
                                    <h4 class="text-xs font-bold text-gray-800 leading-snug line-clamp-2 group-hover:text-[#365e3e] transition-colors">
                                        <a href="{{ route('public.berita.show', $item->slug) }}">{{ $item->title }}</a>
                                    </h4>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 font-light">Tidak ada berita lain.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Official Communication Box -->
                <div class="rounded-3xl bg-[#365e3e] text-white p-7 shadow-lg relative overflow-hidden group">
                    <div class="absolute -right-8 -bottom-8 w-36 h-36 rounded-full bg-white/5 pointer-events-none"></div>
                    <div class="relative z-10">
                        <span class="text-[10px] font-bold text-[#d97d25] uppercase tracking-wider block mb-1">MEDIA & HUBUNGAN LUAR</span>
                        <h4 class="text-lg font-bold mb-2">Liputan Media & Riset</h4>
                        <p class="text-white/80 text-xs font-light leading-relaxed mb-5">
                            Untuk permohonan wawancara, rilis pers resmi, atau dokumentasi visual aksi konservasi WAnA, hubungi surel kami:
                        </p>
                        <a href="mailto:wanaasriofficial@gmail.com" class="inline-block w-full text-center py-2.5 px-4 rounded-xl bg-white text-[#365e3e] font-bold text-xs hover:bg-gray-100 transition shadow">
                            wanaasriofficial@gmail.com
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</article>

@endsection

@push('scripts')
<script>
    function copyArticleLink() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            const copyText = document.getElementById('copy-text');
            const copyBtn = document.getElementById('copy-btn');
            
            copyText.textContent = 'Tersalin!';
            copyBtn.classList.remove('bg-gray-100', 'text-gray-700');
            copyBtn.classList.add('bg-emerald-600', 'text-white');

            setTimeout(() => {
                copyText.textContent = 'Salin Tautan';
                copyBtn.classList.remove('bg-emerald-600', 'text-white');
                copyBtn.classList.add('bg-gray-100', 'text-gray-700');
            }, 2500);
        }).catch(err => {
            console.error('Failed to copy link:', err);
        });
    }
</script>
@endpush
