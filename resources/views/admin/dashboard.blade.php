@extends('admin.layout')

@section('page_title', 'Dashboard Overview')

@section('content')
<div class="space-y-8">
    
    <!-- =========================================================================
         WELCOME HERO BANNER FOR MANAGER (PENGELOLA)
    ========================================================================= -->
    <div class="rounded-3xl bg-gradient-to-r from-[#365e3e] via-[#28462e] to-[#365e3e] text-white p-6 sm:p-10 shadow-lg relative overflow-hidden border border-white/10">
        <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute right-32 -top-12 w-48 h-48 rounded-full bg-[#d97d25]/10 pointer-events-none"></div>
        
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-white text-xs font-bold uppercase tracking-wider mb-3 backdrop-blur-sm border border-white/15">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Pusat Kendali WAnA</span>
            </div>
            
            <h2 class="text-2xl sm:text-3xl font-black text-white leading-tight mb-2 tracking-tight">
                Selamat Datang di Panel Manajemen WAnA
            </h2>
            <p class="text-xs sm:text-sm text-white/85 font-light leading-relaxed mb-6">
                Kelola seluruh konten website dengan mudah, cepat, dan teratur. Anda memiliki kendali penuh atas foto slider banner beranda, publikasi berita, portofolio program, dokumen perpustakaan, hingga tracking unduhan pengunjung.
            </p>

            <!-- Quick Action Shortcut Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.sliders.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#365e3e] font-extrabold text-xs hover:bg-gray-100 transition shadow">
                    <svg class="w-4 h-4 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Atur Slider Beranda</span>
                </a>

                <a href="{{ route('admin.news.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs backdrop-blur-sm border border-white/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Tulis Berita Baru</span>
                </a>

                <a href="{{ route('admin.documents.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs backdrop-blur-sm border border-white/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                    <span>Kelola Dokumen</span>
                </a>

                <a href="{{ route('admin.documents.downloads') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#d97d25] hover:bg-[#b86419] text-white font-bold text-xs shadow transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Tracking Unduhan Email</span>
                </a>
            </div>
        </div>
    </div>


    <!-- =========================================================================
         STAT CARDS (RINGKASAN SELURUH DATA WEBSITE)
    ========================================================================= -->
    <div>
        <div class="flex items-center justify-between mb-4 px-1">
            <h3 class="text-xs font-bold text-[#365e3e] uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Statistik & Ringkasan Konten Aktif</span>
            </h3>
            <span class="text-xs text-gray-400 font-light">Real-time database</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            
            <!-- Card 1: Slider Banner -->
            <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">SLIDER BERANDA</span>
                    <div class="w-9 h-9 rounded-2xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center font-bold group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-[#365e3e]">{{ $counts['sliders'] ?? 0 }}</div>
                <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-light">Hero Utama</span>
                    <a href="{{ route('admin.sliders.index') }}" class="font-bold text-[#d97d25] hover:underline">Kelola Banner →</a>
                </div>
            </div>

            <!-- Card 2: Berita & Opini -->
            <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">BERITA & PUBLIKASI</span>
                    <div class="w-9 h-9 rounded-2xl bg-[#d97d25]/10 text-[#d97d25] flex items-center justify-center font-bold group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2v3m2 3V10"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-[#365e3e]">{{ $counts['news'] ?? 0 }}</div>
                <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-light">Artikel Lapangan</span>
                    <a href="{{ route('admin.news.index') }}" class="font-bold text-[#d97d25] hover:underline">Kelola Berita →</a>
                </div>
            </div>

            <!-- Card 3: Dokumen Pustaka -->
            <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">DOKUMEN PUSTAKA</span>
                    <div class="w-9 h-9 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-[#365e3e]">{{ $counts['documents'] ?? 0 }}</div>
                <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-light">Laporan & Panduan</span>
                    <a href="{{ route('admin.documents.index') }}" class="font-bold text-[#d97d25] hover:underline">Kelola Dokumen →</a>
                </div>
            </div>

            <!-- Card 4: Total Unduhan (Leads) -->
            <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">TRACKING UNDUHAN</span>
                    <div class="w-9 h-9 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-emerald-700">{{ $counts['downloads'] ?? 0 }}</div>
                <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-light">Email Pengunjung</span>
                    <a href="{{ route('admin.documents.downloads') }}" class="font-bold text-[#d97d25] hover:underline">Lihat Log →</a>
                </div>
            </div>

            <!-- Card 5: Proyek & Fokus Isu -->
            <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">PROYEK & FOKUS ISU</span>
                    <div class="w-9 h-9 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-[#365e3e]">{{ $counts['programs'] ?? 0 }}</div>
                <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-light">Pilar Konservasi</span>
                    <a href="{{ route('admin.programs.index') }}" class="font-bold text-[#d97d25] hover:underline">Kelola Proyek →</a>
                </div>
            </div>

            <!-- Card 6: Galeri Foto -->
            <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">ALBUM GALERI</span>
                    <div class="w-9 h-9 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-[#365e3e]">{{ $counts['galleries'] ?? 0 }}</div>
                <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-light">Dokumentasi Aksi</span>
                    <a href="{{ route('admin.galleries.index') }}" class="font-bold text-[#d97d25] hover:underline">Kelola Galeri →</a>
                </div>
            </div>

            <!-- Card 7: Anggota Tim -->
            <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">TIM & DEWAN</span>
                    <div class="w-9 h-9 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-[#365e3e]">{{ $counts['teams'] ?? 0 }}</div>
                <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-light">Personil WAnA</span>
                    <a href="{{ route('admin.teams.index') }}" class="font-bold text-[#d97d25] hover:underline">Kelola Tim →</a>
                </div>
            </div>

            <!-- Card 8: Mitra & Kolaborator -->
            <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">MITRA & KOLABORATOR</span>
                    <div class="w-9 h-9 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-[#365e3e]">{{ $counts['collaborators'] ?? 0 }}</div>
                <div class="mt-2 pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-light">Jejaring Gerakan</span>
                    <a href="{{ route('admin.collaborators.index') }}" class="font-bold text-[#d97d25] hover:underline">Kelola Mitra →</a>
                </div>
            </div>

        </div>
    </div>


    <!-- =========================================================================
         PANDUAN RINGKAS PENGELOLA (TIPS & BEST PRACTICES)
    ========================================================================= -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="p-6 rounded-3xl bg-white border border-gray-200 shadow-sm">
            <div class="w-10 h-10 rounded-2xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h4 class="text-sm font-bold text-[#365e3e] mb-1.5">Tips Foto Slider Banner</h4>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
                Gunakan foto orientasi landscape (16:9 atau 1920x1080 piksel) dengan subjek jelas di area tengah/kanan agar teks judul di sebelah kiri terbaca kontras dan tajam.
            </p>
        </div>

        <div class="p-6 rounded-3xl bg-white border border-gray-200 shadow-sm">
            <div class="w-10 h-10 rounded-2xl bg-[#d97d25]/10 text-[#d97d25] flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h4 class="text-sm font-bold text-[#365e3e] mb-1.5">Pilihan Tombol Aksi</h4>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
                Setiap tombol banner bisa diarahkan ke tautan internal seperti <code class="text-[#d97d25] bg-gray-100 px-1 py-0.5 rounded font-mono">#dukung</code>, <code class="text-[#d97d25] bg-gray-100 px-1 py-0.5 rounded font-mono">/program</code>, atau tautan form pendaftaran eksternal.
            </p>
        </div>

        <div class="p-6 rounded-3xl bg-white border border-gray-200 shadow-sm">
            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h4 class="text-sm font-bold text-[#365e3e] mb-1.5">Tracking Leads Otomatis</h4>
            <p class="text-xs text-gray-500 font-light leading-relaxed">
                Setiap pengunjung yang mengunduh laporan perpustakaan otomatis tercatat email, instansi, dan waktunya di menu Tracking Unduhan untuk follow-up riset atau kolaborasi.
            </p>
        </div>

    </div>

</div>
@endsection
