@extends('admin.layout')

@section('page_title', 'Dashboard Utama — Pusat Kendali Dinamis WAnA')

@section('content')
<div class="space-y-8">

    <!-- Welcome Banner -->
    <div class="rounded-3xl bg-gradient-to-r from-[#365e3e] via-[#28462e] to-[#365e3e] text-white p-6 sm:p-10 shadow-lg relative overflow-hidden border border-white/10">
        <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-white text-xs font-bold uppercase tracking-wider mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Dynamic CMS & Analytics</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-white leading-tight mb-2">
                Kelola Seluruh Tampilan, Konten, Berita & Analisis Web
            </h2>
            <p class="text-xs sm:text-sm text-white/85 font-light leading-relaxed">
                Seluruh konten dan tampilan halaman (selain Header & Footer) kini bersifat dinamis. Gunakan 4 menu utama di bawah ini untuk mengatur tema warna, menambah isi web, mengunggah artikel/kegiatan, dan memantau analisis kunjungan.
            </p>
        </div>
    </div>

    <!-- 4 Menu Utama Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- 1. SET TAMPILAN WEB -->
        <a href="{{ route('admin.appearance.index') }}" class="group bg-white rounded-3xl border border-gray-200 p-6 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex items-start gap-5">
            <div class="w-14 h-14 rounded-2xl bg-[#365e3e] text-white flex flex-col items-center justify-center shrink-0 shadow-md group-hover:scale-105 transition-transform">
                <span class="text-lg font-black leading-none">1</span>
                <span class="text-[9px] uppercase tracking-wider opacity-80">Tema</span>
            </div>
            <div class="flex-grow">
                <h3 class="text-base font-extrabold text-[#365e3e] group-hover:text-[#d97d25] transition">1. Set Tampilan Web</h3>
                <p class="text-xs text-gray-500 font-light mt-1 leading-relaxed">
                    Ubah warna utama, aksen, background, font, tinggi hero, judul tiap halaman, gambar background, dan slider banner beranda.
                </p>
                <div class="mt-3 flex flex-wrap gap-2 text-[11px] font-bold">
                    <span class="px-2.5 py-1 rounded-full bg-[#365e3e]/10 text-[#365e3e]">Warna & Font</span>
                    <span class="px-2.5 py-1 rounded-full bg-[#d97d25]/10 text-[#d97d25]">{{ $counts['sliders'] ?? 0 }} Slider Aktif</span>
                </div>
            </div>
        </a>

        <!-- 2. KONTEN WEB -->
        <a href="{{ route('admin.content.index') }}" class="group bg-white rounded-3xl border border-gray-200 p-6 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex items-start gap-5">
            <div class="w-14 h-14 rounded-2xl bg-[#d97d25] text-white flex flex-col items-center justify-center shrink-0 shadow-md group-hover:scale-105 transition-transform">
                <span class="text-lg font-black leading-none">2</span>
                <span class="text-[9px] uppercase tracking-wider opacity-80">Konten</span>
            </div>
            <div class="flex-grow">
                <h3 class="text-base font-extrabold text-[#365e3e] group-hover:text-[#d97d25] transition">2. Konten Web</h3>
                <p class="text-xs text-gray-500 font-light mt-1 leading-relaxed">
                    Tambah blok isi web baru di halaman mana saja, ganti foto kolase, edit narasi Beranda/Tentang/Kontak, galeri, program, tim & mitra.
                </p>
                <div class="mt-3 flex flex-wrap gap-2 text-[11px] font-bold">
                    <span class="px-2.5 py-1 rounded-full bg-[#365e3e]/10 text-[#365e3e]">{{ $counts['sections'] ?? 0 }} Blok Dinamis</span>
                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">{{ $counts['galleries'] ?? 0 }} Album Galeri</span>
                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700">{{ $counts['programs'] ?? 0 }} Program</span>
                </div>
            </div>
        </a>

        <!-- 3. BERITA / ARTIKEL -->
        <a href="{{ route('admin.news.index') }}" class="group bg-white rounded-3xl border border-gray-200 p-6 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex items-start gap-5">
            <div class="w-14 h-14 rounded-2xl bg-emerald-700 text-white flex flex-col items-center justify-center shrink-0 shadow-md group-hover:scale-105 transition-transform">
                <span class="text-lg font-black leading-none">3</span>
                <span class="text-[9px] uppercase tracking-wider opacity-80">Artikel</span>
            </div>
            <div class="flex-grow">
                <h3 class="text-base font-extrabold text-[#365e3e] group-hover:text-[#d97d25] transition">3. Berita / Artikel & Kegiatan</h3>
                <p class="text-xs text-gray-500 font-light mt-1 leading-relaxed">
                    Upload berita terbaru, artikel opini, publikasi kegiatan lapangan, dan dokumentasi rilis media WAnA.
                </p>
                <div class="mt-3 flex flex-wrap gap-2 text-[11px] font-bold">
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">{{ $counts['news'] ?? 0 }} Berita/Artikel</span>
                    <span class="px-2.5 py-1 rounded-full bg-purple-50 text-purple-700">{{ $counts['activities'] ?? 0 }} Kegiatan</span>
                </div>
            </div>
        </a>

        <!-- 4. ANALISIS -->
        <a href="{{ route('admin.analytics.index') }}" class="group bg-white rounded-3xl border border-gray-200 p-6 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex items-start gap-5">
            <div class="w-14 h-14 rounded-2xl bg-indigo-700 text-white flex flex-col items-center justify-center shrink-0 shadow-md group-hover:scale-105 transition-transform">
                <span class="text-lg font-black leading-none">4</span>
                <span class="text-[9px] uppercase tracking-wider opacity-80">Data</span>
            </div>
            <div class="flex-grow">
                <h3 class="text-base font-extrabold text-[#365e3e] group-hover:text-[#d97d25] transition">4. Analisis Kunjungan & Keputusan</h3>
                <p class="text-xs text-gray-500 font-light mt-1 leading-relaxed">
                    Pantau metadata kunjungan, grafik trafik harian, perangkat pengunjung, sumber trafik, unduhan dokumen, dan rekomendasi keputusan.
                </p>
                <div class="mt-3 flex flex-wrap gap-2 text-[11px] font-bold">
                    <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700">{{ $counts['visits'] ?? 0 }} Total Kunjungan</span>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">{{ $counts['visits_today'] ?? 0 }} Hari Ini</span>
                    <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700">{{ $counts['messages_unread'] ?? 0 }} Pesan Baru</span>
                </div>
            </div>
        </a>

    </div>

    <!-- Compact Quick Stats Row -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Total Kunjungan</span>
            <span class="text-xl font-black text-[#365e3e] mt-1 block">{{ $counts['visits'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Blok Konten</span>
            <span class="text-xl font-black text-[#d97d25] mt-1 block">{{ $counts['sections'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Berita & Artikel</span>
            <span class="text-xl font-black text-[#365e3e] mt-1 block">{{ $counts['news'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Unduhan Pustaka</span>
            <span class="text-xl font-black text-emerald-700 mt-1 block">{{ $counts['downloads'] ?? 0 }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Tim & Mitra</span>
            <span class="text-xl font-black text-[#365e3e] mt-1 block">{{ ($counts['teams'] ?? 0) + ($counts['collaborators'] ?? 0) }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-4 text-center">
            <span class="text-[10px] font-bold text-gray-400 uppercase block">Pesan Belum Dibaca</span>
            <span class="text-xl font-black text-rose-600 mt-1 block">{{ $counts['messages_unread'] ?? 0 }}</span>
        </div>
    </div>

</div>
@endsection
