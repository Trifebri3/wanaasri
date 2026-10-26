@extends('admin.layout')

@section('page_title', 'Tracking Unduhan Dokumen (Audience Leads)')

@section('content')
<div class="space-y-6">

    <!-- Top Breadcrumb & Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                <a href="{{ route('admin.documents.index') }}" class="hover:text-[#365e3e] transition">Dokumen Pustaka</a>
                <span>/</span>
                <span class="text-[#365e3e] font-semibold">Tracking Unduhan</span>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Riwayat & Tracking Unduhan Pengunjung</h2>
            <p class="text-xs text-gray-500 font-light mt-0.5">
                Pantau setiap pengunjung yang memasukkan email untuk mengakses dokumen dan unduhan resmi WAnA.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.documents.index') }}" class="px-3.5 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition">
                &larr; Kembali ke Dokumen
            </a>
            <a href="{{ route('public.perpustakaan') }}" target="_blank" class="px-3.5 py-2 rounded-lg bg-[#365e3e] hover:bg-[#28462e] text-white text-xs font-semibold shadow-sm transition">
                Lihat Halaman Publik &rarr;
            </a>
        </div>
    </div>

    <!-- Stats Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Total Downloads -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Total Unduhan</span>
                <span class="text-2xl font-black text-gray-800">{{ number_format($stats['total_downloads']) }}</span>
            </div>
        </div>

        <!-- Unique Emails -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-orange_wana/10 text-orange_wana flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Email Terkumpul</span>
                <span class="text-2xl font-black text-gray-800">{{ number_format($stats['unique_emails']) }}</span>
            </div>
        </div>

        <!-- This Month -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Bulan Ini ({{ date('M Y') }})</span>
                <span class="text-2xl font-black text-gray-800">{{ number_format($stats['this_month']) }}</span>
            </div>
        </div>

        <!-- Top Document -->
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Dokumen Favorit</span>
                <span class="text-xs font-bold text-gray-800 truncate block mt-0.5" title="{{ $stats['top_document'] ? $stats['top_document']->title : '-' }}">
                    {{ $stats['top_document'] ? Str::limit($stats['top_document']->title, 24) : 'Belum Ada' }}
                </span>
                <span class="text-[10px] text-gray-400">{{ $stats['top_document'] ? $stats['top_document']->download_count . ' unduhan' : '-' }}</span>
            </div>
        </div>

    </div>

    <!-- Filter and Search Bar -->
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
        <form method="GET" action="{{ route('admin.documents.downloads') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
            
            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <!-- Document Filter -->
                <select name="document_id" onchange="this.form.submit()" class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs font-medium text-gray-700 focus:outline-none focus:border-[#365e3e]">
                    <option value="">Semua Dokumen</option>
                    @foreach($documents as $doc)
                        <option value="{{ $doc->id }}" {{ request('document_id') == $doc->id ? 'selected' : '' }}>
                            {{ Str::limit($doc->title_id, 45) }} ({{ $doc->download_count }}x)
                        </option>
                    @endforeach
                </select>

                @if(request('document_id') || request('search'))
                    <a href="{{ route('admin.documents.downloads') }}" class="text-xs text-red-500 hover:underline font-medium">
                        Reset Filter
                    </a>
                @endif
            </div>

            <!-- Search box -->
            <div class="w-full sm:w-72">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari email, nama, institusi..." class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-9 pr-3.5 py-2 text-xs focus:outline-none focus:border-[#365e3e] transition">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">Log Unduhan Pengunjung</h3>
            <span class="text-xs text-gray-400">{{ $downloads->total() }} entri ditemukan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-xs">
                <thead class="bg-gray-50 text-gray-500 font-semibold uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 text-left">Waktu Unduh</th>
                        <th class="px-5 py-3 text-left">Dokumen</th>
                        <th class="px-5 py-3 text-left">Email Pengunjung</th>
                        <th class="px-5 py-3 text-left">Nama & Institusi</th>
                        <th class="px-5 py-3 text-left">IP & Perangkat</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($downloads as $log)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Timestamp -->
                            <td class="px-5 py-4 whitespace-nowrap text-gray-600 font-mono">
                                <div class="font-bold text-gray-800">{{ $log->downloaded_at ? $log->downloaded_at->format('d M Y, H:i') : '-' }} WIB</div>
                                <div class="text-[10px] text-gray-400 font-light">{{ $log->downloaded_at ? $log->downloaded_at->diffForHumans() : '' }}</div>
                            </td>

                            <!-- Document -->
                            <td class="px-5 py-4 max-w-xs">
                                @if($log->document)
                                    <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-[#d97d25]/10 text-[#d97d25] mb-1">
                                        {{ $log->document->category }}
                                    </span>
                                    <div class="font-bold text-gray-900 leading-snug line-clamp-2" title="{{ $log->document->title_id }}">
                                        {{ $log->document->title_id }}
                                    </div>
                                @else
                                    <span class="text-gray-400 italic">Dokumen telah dihapus</span>
                                @endif
                            </td>

                            <!-- Visitor Email -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-1.5 font-semibold text-[#365e3e]">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                                    <a href="mailto:{{ $log->email }}" class="hover:underline" title="Kirim email ke pengunjung ini">{{ $log->email }}</a>
                                </div>
                            </td>

                            <!-- Name & Institution -->
                            <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                <div class="font-medium text-gray-800">{{ $log->name ?: '-' }}</div>
                                <div class="text-[11px] text-gray-400 font-light">{{ $log->institution ?: '-' }}</div>
                            </td>

                            <!-- IP & Device -->
                            <td class="px-5 py-4 whitespace-nowrap text-gray-500 font-mono text-[11px]">
                                <span class="bg-gray-100 px-2 py-0.5 rounded border border-gray-200">{{ $log->ip_address ?: '127.0.0.1' }}</span>
                                <div class="text-[10px] text-gray-400 font-sans mt-0.5 truncate max-w-[150px]" title="{{ $log->user_agent }}">
                                    {{ Str::limit($log->user_agent, 25) }}
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.documents.downloads.delete', $log->id) }}" 
                                   class="text-red-500 hover:text-red-700 transition font-medium"
                                   onclick="return confirm('Hapus log unduhan ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400 font-light">
                                Belum ada riwayat unduhan tercatat. Pengunjung yang mengisi email di halaman /perpustakaan akan muncul di sini secara otomatis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($downloads->hasPages())
            <div class="p-4 border-t border-gray-200 bg-gray-50">
                {{ $downloads->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
