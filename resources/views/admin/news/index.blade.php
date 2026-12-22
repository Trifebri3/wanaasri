@extends('admin.layout')

@section('page_title', '3. Berita / Artikel — Ruang Redaksi WAnA')

@section('content')
@php
    $totalArticles = $news->count();
    $totalViews = (int) $news->sum('views');
    $avgViews = $totalArticles > 0 ? round($totalViews / $totalArticles) : 0;
    $topArticle = $news->sortByDesc('views')->first();
    $thisMonthCount = $news->filter(fn($n) => ($n->published_at ?? $n->created_at)?->isCurrentMonth())->count();
    $maxViews = max(1, (int) ($topArticle->views ?? 1));
@endphp

<div class="space-y-6">

    <!-- Top Editorial Header -->
    <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-extrabold text-[#d97d25] uppercase tracking-widest block">MENU 3 — RUANG REDAKSI</span>
            <h2 class="text-xl font-black text-[#365e3e] mt-0.5">Kelola Berita, Artikel & Opini</h2>
            <p class="text-xs text-gray-500 font-light mt-1">
                Pantau performa pembaca, kelola arsip publikasi, dan tulis berita dengan editor standar media.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.analytics.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-3 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs transition">
                <svg class="w-4 h-4 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Analisis Lengkap</span>
            </a>
            <a href="{{ route('admin.news.create') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-[#365e3e] hover:bg-[#28462e] text-white font-extrabold text-xs uppercase tracking-wider shadow-lg transition hover:scale-[1.02] active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tulis Berita / Artikel Baru</span>
            </a>
        </div>
    </div>

    <!-- Editorial Statistics Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Total Artikel Terbit</span>
                <span class="w-8 h-8 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2v3m2 3V10"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-[#365e3e]">{{ number_format($totalArticles) }}</div>
            <span class="text-[11px] text-emerald-600 font-semibold mt-1 block">+{{ $thisMonthCount }} terbit bulan ini</span>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Total Pembaca (Views)</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-blue-700">{{ number_format($totalViews) }}</div>
            <span class="text-[11px] text-gray-400 mt-1 block">Akumulasi seluruh artikel</span>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Rata-Rata Pembaca</span>
                <span class="w-8 h-8 rounded-xl bg-[#d97d25]/10 text-[#d97d25] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-[#d97d25]">{{ number_format($avgViews) }}</div>
            <span class="text-[11px] text-gray-400 mt-1 block">Views per artikel</span>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Artikel Terpopuler</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </span>
            </div>
            @if($topArticle)
                <div class="text-xs font-extrabold text-[#365e3e] line-clamp-2 leading-snug">{{ $topArticle->title_id }}</div>
                <span class="text-[11px] text-[#d97d25] font-bold mt-1 block">{{ number_format($topArticle->views ?? 0) }} kali dibaca</span>
            @else
                <div class="text-xs text-gray-400">Belum ada data</div>
            @endif
        </div>
    </div>

    <!-- Full-Width Articles Table -->
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#fafbfa]">
            <h3 class="text-xs font-extrabold text-[#365e3e] uppercase tracking-wider">Daftar Artikel & Performa</h3>
            <input type="text" id="news-search" oninput="filterNewsTable(this.value)" placeholder="Cari judul artikel..."
                   class="w-full sm:w-64 rounded-xl border border-gray-200 px-3.5 py-2 text-xs bg-white focus:border-[#365e3e] focus:outline-none">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[10px] font-extrabold uppercase tracking-wider text-gray-400 bg-gray-50/50">
                        <th class="py-3.5 px-6 w-24">Cover</th>
                        <th class="py-3.5 px-4">Judul & Metadata Baca</th>
                        <th class="py-3.5 px-4 w-44">Statistik Pembaca</th>
                        <th class="py-3.5 px-4 w-32">Tanggal Rilis</th>
                        <th class="py-3.5 px-6 text-right w-52">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm" id="news-tbody">
                    @forelse($news as $item)
                        @php
                            $words = str_word_count(strip_tags($item->content_id ?? ''));
                            $mins = max(1, (int) ceil($words / 180));
                            $views = (int) ($item->views ?? 0);
                            $barPct = min(100, round(($views / $maxViews) * 100));
                        @endphp
                        <tr class="hover:bg-[#fafbfa] transition news-row">
                            <td class="py-4 px-6">
                                <div class="w-20 h-14 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
                                    <img src="{{ $item->image }}" alt="{{ $item->title_id }}"
                                         onerror="this.onerror=null;this.src='/images/gambar1.png';"
                                         class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-extrabold text-[#365e3e] text-sm leading-snug line-clamp-1 news-title">{{ $item->title_id }}</div>
                                @if($item->title_en && $item->title_en !== $item->title_id)
                                    <div class="text-[11px] text-gray-400 italic line-clamp-1 mt-0.5">{{ $item->title_en }}</div>
                                @endif
                                <div class="flex items-center gap-2 text-[11px] text-gray-400 mt-1.5">
                                    <span>{{ $words }} kata</span>
                                    <span>•</span>
                                    <span>{{ $mins }} menit baca</span>
                                    @if($item->title_en && $item->title_en !== $item->title_id)
                                        <span>•</span>
                                        <span class="text-emerald-600 font-bold">ID + EN</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-extrabold text-blue-700">{{ number_format($views) }} views</span>
                                    <span class="text-[10px] text-gray-400">{{ $totalViews > 0 ? round(($views / $totalViews) * 100) : 0 }}%</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#365e3e]" style="width: {{ $barPct }}%"></div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-xs text-gray-500 whitespace-nowrap font-medium">
                                {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('public.berita.show', $item->slug) }}" target="_blank"
                                       class="px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-[#365e3e] hover:text-white text-gray-600 text-xs font-bold transition" title="Lihat di Situs Publik">
                                        Lihat
                                    </a>
                                    <a href="{{ route('admin.news.edit', $item->id) }}"
                                       class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-[#d97d25] hover:text-white text-amber-700 text-xs font-bold transition">
                                        Edit
                                    </a>
                                    <a href="{{ route('admin.news.delete', $item->id) }}"
                                       onclick="return confirm('Yakin ingin menghapus artikel ini?')"
                                       class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 text-xs font-bold transition">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center">
                                <p class="text-sm font-bold text-gray-500 mb-2">Belum ada berita atau artikel.</p>
                                <a href="{{ route('admin.news.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#365e3e] text-white text-xs font-bold">
                                    + Tulis Artikel Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function filterNewsTable(q) {
        const term = q.toLowerCase();
        document.querySelectorAll('.news-row').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    }
</script>
@endpush
