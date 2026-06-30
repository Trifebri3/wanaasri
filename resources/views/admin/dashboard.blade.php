@extends('admin.layout')

@section('page_title', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Card Berita -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center justify-between hover:shadow-md transition">
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Berita</span>
            <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $counts['news'] }}</h3>
            <a href="{{ route('admin.news.index') }}" class="text-xs text-orange_wana hover:underline font-medium block mt-2">Kelola Berita →</a>
        </div>
        <div class="p-3.5 bg-orange_wana/10 rounded-xl text-orange_wana">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2v3m2 3V10" />
            </svg>
        </div>
    </div>

    <!-- Card Anggota Tim -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center justify-between hover:shadow-md transition">
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Anggota Tim</span>
            <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $counts['teams'] }}</h3>
            <a href="{{ route('admin.teams.index') }}" class="text-xs text-orange_wana hover:underline font-medium block mt-2">Kelola Tim →</a>
        </div>
        <div class="p-3.5 bg-emerald-500/10 rounded-xl text-emerald-500">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
    </div>

    <!-- Card Proyek -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center justify-between hover:shadow-md transition">
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Proyek Unggulan</span>
            <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $counts['programs'] }}</h3>
            <a href="{{ route('admin.programs.index') }}" class="text-xs text-orange_wana hover:underline font-medium block mt-2">Kelola Proyek →</a>
        </div>
        <div class="p-3.5 bg-indigo-500/10 rounded-xl text-indigo-500">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>
    </div>

    <!-- Card Kegiatan -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center justify-between hover:shadow-md transition">
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Kegiatan</span>
            <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $counts['activities'] }}</h3>
            <a href="{{ route('admin.activities.index') }}" class="text-xs text-orange_wana hover:underline font-medium block mt-2">Kelola Kegiatan →</a>
        </div>
        <div class="p-3.5 bg-rose-500/10 rounded-xl text-rose-500">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
    </div>

</div>

<!-- Admin Greeting and Info -->
<div class="bg-forest rounded-2xl shadow-lg p-8 text-white relative overflow-hidden mb-8">
    <div class="absolute inset-0 bg-no-repeat bg-cover opacity-15 pointer-events-none" style="background-image: radial-gradient(circle at right center, #d97d25 0%, transparent 60%);"></div>
    <div class="relative z-10 max-w-2xl">
        <h2 class="text-2xl font-bold mb-2">Selamat datang di Panel Manajemen WAnA!</h2>
        <p class="text-gray-300 font-light leading-relaxed mb-6">
            Gunakan panel ini untuk memperbarui data angka dampak, menambahkan berita baru, memperbarui dokumentasi kegiatan dan galeri, serta mengelola data kolaborator dan tim Anda secara langsung.
        </p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ url('/') }}" target="_blank" class="px-5 py-2.5 bg-orange_wana hover:bg-orange_wana/90 rounded-lg text-sm font-semibold tracking-wide shadow transition-colors">
                Pratinjau Situs Utama
            </a>
            <a href="{{ route('admin.news.index') }}" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-semibold tracking-wide border border-white/10 transition-colors">
                Tulis Berita Baru
            </a>
        </div>
    </div>
</div>
@endsection
