@extends('admin.layout')

@section('page_title', '4. Analisis — Metadata Kunjungan & Pengambilan Keputusan')

@section('content')
<div class="space-y-6">

    <!-- Header & Range Filter -->
    <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-extrabold text-[#d97d25] uppercase tracking-widest block">MENU 4 — ANALISIS & DECISION SUPPORT</span>
            <h2 class="text-xl font-black text-[#365e3e] mt-0.5">Metadata Kunjungan, Perilaku Pengunjung & Rekomendasi</h2>
            <p class="text-xs text-gray-500 font-light mt-1">Data trafik otomatis untuk mendukung keputusan konten, kampanye, dan kemitraan WAnA.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @foreach(['7' => '7 Hari', '30' => '30 Hari', '90' => '90 Hari', 'all' => 'Semua'] as $rKey => $rLabel)
                <a href="{{ route('admin.analytics.index', ['range' => $rKey]) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $range === $rKey ? 'bg-[#365e3e] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ $rLabel }}
                </a>
            @endforeach
            <a href="{{ route('admin.analytics.export') }}"
               class="px-4 py-2 rounded-xl bg-[#d97d25] hover:bg-[#b86518] text-white text-xs font-bold shadow transition inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Total Kunjungan</span>
            <span class="text-2xl font-black text-[#365e3e] mt-1 block">{{ number_format($totalVisits) }}</span>
            <span class="text-[11px] text-emerald-600 font-semibold mt-1 block">+{{ $todayVisits }} hari ini</span>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Pengunjung Unik</span>
            <span class="text-2xl font-black text-indigo-700 mt-1 block">{{ number_format($uniqueVisitors) }}</span>
            <span class="text-[11px] text-gray-400 mt-1 block">Berdasarkan sesi</span>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Pembaca Artikel</span>
            <span class="text-2xl font-black text-[#d97d25] mt-1 block">{{ number_format($totalArticleViews) }}</span>
            <span class="text-[11px] text-gray-400 mt-1 block">Total views berita</span>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Unduhan Dokumen</span>
            <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ number_format($totalDownloads) }}</span>
            <a href="{{ route('admin.documents.downloads') }}" class="text-[11px] text-[#d97d25] font-bold hover:underline mt-1 block">Lihat leads →</a>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Pesan Kontak</span>
            <span class="text-2xl font-black text-rose-600 mt-1 block">{{ number_format($totalMessages) }}</span>
            <a href="{{ route('admin.messages.index') }}" class="text-[11px] text-[#365e3e] font-bold hover:underline mt-1 block">{{ $unreadMessages }} belum dibaca →</a>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Bahasa (ID / EN)</span>
            <span class="text-lg font-black text-[#365e3e] mt-1 block">{{ $locales['id'] ?? 0 }} / {{ $locales['en'] ?? 0 }}</span>
            <span class="text-[11px] text-gray-400 mt-1 block">Preferensi pengunjung</span>
        </div>
    </div>

    <!-- Auto-Generated Decision Insights -->
    <div class="bg-gradient-to-r from-[#365e3e] to-[#28462e] rounded-3xl p-6 text-white shadow-lg">
        <div class="flex items-center gap-2 mb-4">
            <span class="px-2.5 py-1 rounded-full bg-[#d97d25] text-white text-[10px] font-extrabold uppercase tracking-wider">Decision Insights</span>
            <h3 class="text-sm font-extrabold">Rekomendasi Pengambilan Keputusan Otomatis</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($insights as $ins)
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-sm">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="w-2 h-2 rounded-full {{ $ins['type'] === 'warning' ? 'bg-amber-400' : ($ins['type'] === 'success' ? 'bg-emerald-400' : 'bg-sky-300') }}"></span>
                        <h4 class="text-xs font-extrabold text-white">{{ $ins['title'] }}</h4>
                    </div>
                    <p class="text-[11px] text-white/80 font-light leading-relaxed">{{ $ins['detail'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Daily Trend Chart -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-[#365e3e]">Tren Kunjungan Harian</h3>
                    <p class="text-xs text-gray-400">Perbandingan total kunjungan (Pageviews) vs pengunjung unik</p>
                </div>
            </div>
            <div class="h-64">
                <canvas id="trafficTrendChart"></canvas>
            </div>
        </div>

        <!-- Device Breakdown Chart -->
        <div class="lg:col-span-4 bg-white rounded-3xl border border-gray-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-extrabold text-[#365e3e]">Perangkat Pengunjung</h3>
                <p class="text-xs text-gray-400 mb-4">Desktop, Mobile & Tablet</p>
            </div>
            <div class="h-52 flex items-center justify-center">
                <canvas id="deviceChart"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-2 pt-4 border-t border-gray-100 text-center text-xs">
                <div>
                    <span class="text-[10px] text-gray-400 block">Desktop</span>
                    <span class="font-extrabold text-[#365e3e]">{{ $deviceData['desktop'] }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-gray-400 block">Mobile</span>
                    <span class="font-extrabold text-[#d97d25]">{{ $deviceData['mobile'] }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-gray-400 block">Tablet</span>
                    <span class="font-extrabold text-indigo-600">{{ $deviceData['tablet'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Pages & Traffic Sources -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Top Pages -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-sm font-extrabold text-[#365e3e] mb-4">Halaman Paling Sering Dikunjungi</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-100 text-gray-400 uppercase text-[10px]">
                            <th class="pb-2">Path Halaman</th>
                            <th class="pb-2 text-right">Kunjungan</th>
                            <th class="pb-2 text-right">Unik</th>
                            <th class="pb-2 text-right">Porsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($topPages as $tp)
                            @php $pct = $totalVisits > 0 ? round(($tp->visits / $totalVisits) * 100, 1) : 0; @endphp
                            <tr>
                                <td class="py-2.5 font-mono font-bold text-[#365e3e]">{{ $tp->path }}</td>
                                <td class="py-2.5 text-right font-bold">{{ $tp->visits }}</td>
                                <td class="py-2.5 text-right text-gray-500">{{ $tp->uniques }}</td>
                                <td class="py-2.5 text-right">
                                    <span class="px-2 py-0.5 rounded-full bg-[#365e3e]/10 text-[#365e3e] font-bold">{{ $pct }}%</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-gray-400">Belum ada data kunjungan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Traffic Sources & Tech -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-sm font-extrabold text-[#365e3e] mb-3">Sumber Trafik (Referrer / UTM)</h3>
                <div class="space-y-2.5">
                    @forelse($referrers as $ref)
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-700 font-medium truncate pr-3">{{ $ref->source }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-gray-100 font-bold text-[#365e3e]">{{ $ref->total }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">Belum ada data sumber trafik.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm grid grid-cols-2 gap-4">
                <div>
                    <h4 class="text-xs font-extrabold text-[#365e3e] uppercase mb-2">Browser</h4>
                    <div class="space-y-1.5 text-xs">
                        @forelse($browsers as $b)
                            <div class="flex justify-between"><span class="text-gray-600">{{ $b->browser }}</span><span class="font-bold">{{ $b->total }}</span></div>
                        @empty
                            <span class="text-gray-400">-</span>
                        @endforelse
                    </div>
                </div>
                <div>
                    <h4 class="text-xs font-extrabold text-[#365e3e] uppercase mb-2">Sistem Operasi</h4>
                    <div class="space-y-1.5 text-xs">
                        @forelse($operatingSystems as $os)
                            <div class="flex justify-between"><span class="text-gray-600">{{ $os->os }}</span><span class="font-bold">{{ $os->total }}</span></div>
                        @empty
                            <span class="text-gray-400">-</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Top Articles & Top Documents -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-sm font-extrabold text-[#365e3e] mb-4">Berita / Artikel Terpopuler</h3>
            <div class="space-y-3">
                @forelse($topArticles as $art)
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xs font-bold text-gray-800 line-clamp-1">{{ $art->title_id }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-[#d97d25]/15 text-[#d97d25] text-[11px] font-extrabold shrink-0">{{ $art->views ?? 0 }} views</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-400">Belum ada artikel.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-sm font-extrabold text-[#365e3e] mb-4">Dokumen Pustaka Paling Banyak Diunduh</h3>
            <div class="space-y-3">
                @forelse($topDocuments as $doc)
                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xs font-bold text-gray-800 line-clamp-1">{{ $doc->title_id }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-extrabold shrink-0">{{ $doc->download_count ?? 0 }} unduhan</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-400">Belum ada dokumen.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Visits Metadata Log -->
    <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
        <h3 class="text-sm font-extrabold text-[#365e3e] mb-4">Log Metadata Kunjungan Terbaru (Real-Time)</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-gray-100 text-gray-400 uppercase text-[10px]">
                        <th class="pb-2">Waktu</th>
                        <th class="pb-2">Halaman</th>
                        <th class="pb-2">Device / OS</th>
                        <th class="pb-2">Browser</th>
                        <th class="pb-2">Bahasa</th>
                        <th class="pb-2">Sumber</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentVisits as $v)
                        <tr>
                            <td class="py-2 text-gray-500 whitespace-nowrap">{{ $v->visited_at?->format('d M H:i:s') }}</td>
                            <td class="py-2 font-mono font-bold text-[#365e3e]">{{ $v->path }}</td>
                            <td class="py-2 capitalize">{{ $v->device_type }} • {{ $v->os }}</td>
                            <td class="py-2">{{ $v->browser }}</td>
                            <td class="py-2 uppercase font-bold">{{ $v->locale }}</td>
                            <td class="py-2 text-gray-500">{{ $v->utm_source ?: ($v->referrer_domain ?: 'Direct') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada riwayat kunjungan terekam.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const trendCtx = document.getElementById('trafficTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($dailyLabels),
                datasets: [
                    {
                        label: 'Total Kunjungan',
                        data: @json($dailyVisits),
                        borderColor: '#365e3e',
                        backgroundColor: 'rgba(54, 94, 62, 0.12)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                    },
                    {
                        label: 'Pengunjung Unik',
                        data: @json($dailyUniques),
                        borderColor: '#d97d25',
                        backgroundColor: 'rgba(217, 125, 37, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { boxWidth: 10, font: { size: 11 } } } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }

    const devCtx = document.getElementById('deviceChart');
    if (devCtx) {
        new Chart(devCtx, {
            type: 'doughnut',
            data: {
                labels: ['Desktop', 'Mobile', 'Tablet'],
                datasets: [{
                    data: [{{ $deviceData['desktop'] }}, {{ $deviceData['mobile'] }}, {{ $deviceData['tablet'] }}],
                    backgroundColor: ['#365e3e', '#d97d25', '#4f46e5'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: { legend: { display: false } }
            }
        });
    }
</script>
@endpush
