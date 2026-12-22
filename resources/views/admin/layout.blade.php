<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Admin Panel') - WAnA CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#365e3e',
                        forest_dark: '#28462e',
                        forest_light: '#426f4c',
                        orange_wana: '#d97d25',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
@php
    $isMenu1Active = request()->routeIs('admin.appearance.*') || request()->routeIs('admin.sliders.*');
    $isMenu2Active = request()->routeIs('admin.content.*') || request()->routeIs('admin.sections.*')
        || request()->routeIs('admin.galleries.*') || request()->routeIs('admin.programs.*')
        || request()->routeIs('admin.impacts.*') || request()->routeIs('admin.teams.*')
        || request()->routeIs('admin.collaborators.*') || request()->routeIs('admin.documents.index');
    $isMenu3Active = request()->routeIs('admin.news.*') || request()->routeIs('admin.activities.*');
    $isMenu4Active = request()->routeIs('admin.analytics.*') || request()->routeIs('admin.documents.downloads') || request()->routeIs('admin.messages.*');
@endphp
<body class="bg-[#f4f6f4] min-h-screen flex text-gray-800 antialiased">

    <!-- DESKTOP SIDEBAR -->
    <aside class="w-72 bg-[#365e3e] text-white flex-shrink-0 hidden md:flex flex-col border-r border-white/10 shadow-xl z-30">
        
        <!-- Brand Header -->
        <div class="p-5 border-b border-white/10 flex items-center justify-between bg-[#28462e]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-white p-1 flex items-center justify-center shadow-md">
                    <img src="{{ asset('images/logo1.png') }}" alt="WAnA" class="max-h-full max-w-full object-contain">
                </div>
                <div>
                    <span class="text-base font-black tracking-wider text-white block leading-tight">WAnA PANEL</span>
                    <span class="text-[11px] text-[#d97d25] font-semibold tracking-wide">Dynamic CMS & Analisis</span>
                </div>
            </a>
        </div>

        <!-- Navigation Menu (Accordion Buka-Tutup Per Kategori) -->
        <nav class="flex-grow p-4 space-y-2.5 overflow-y-auto">
            
            <!-- Dashboard -->
            <div class="pb-1">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard Utama</span>
                </a>
            </div>

            <!-- MENU 1: SET TAMPILAN WEB -->
            <div class="rounded-2xl bg-black/10 border border-white/10 overflow-hidden">
                <button type="button" onclick="toggleAdminGroup('menu-1')"
                        class="w-full px-3.5 py-3 flex items-center justify-between text-left hover:bg-white/5 transition focus:outline-none">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-md bg-[#d97d25] text-white text-[10px] font-black flex items-center justify-center shrink-0">1</span>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-white">Set Tampilan Web</span>
                    </div>
                    <svg id="chev-menu-1" class="w-4 h-4 text-white/70 transition-transform duration-200 {{ $isMenu1Active ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="group-menu-1" class="{{ $isMenu1Active ? '' : 'hidden' }} px-2 pb-2.5 pt-1 space-y-1 border-t border-white/10">
                    <a href="{{ route('admin.appearance.index') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.appearance.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.appearance.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                            <span>Warna, Background & Judul</span>
                        </div>
                        <span class="text-[9px] px-1.5 py-0.5 rounded-full {{ request()->routeIs('admin.appearance.*') ? 'bg-[#365e3e]/10 text-[#365e3e]' : 'bg-[#d97d25] text-white' }} font-bold">Tema</span>
                    </a>
                    <a href="{{ route('admin.sliders.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.sliders.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.sliders.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Slider Banner Beranda</span>
                    </a>
                </div>
            </div>

            <!-- MENU 2: KONTEN WEB -->
            <div class="rounded-2xl bg-black/10 border border-white/10 overflow-hidden">
                <button type="button" onclick="toggleAdminGroup('menu-2')"
                        class="w-full px-3.5 py-3 flex items-center justify-between text-left hover:bg-white/5 transition focus:outline-none">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-md bg-[#d97d25] text-white text-[10px] font-black flex items-center justify-center shrink-0">2</span>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-white">Konten Web</span>
                    </div>
                    <svg id="chev-menu-2" class="w-4 h-4 text-white/70 transition-transform duration-200 {{ $isMenu2Active ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="group-menu-2" class="{{ $isMenu2Active ? '' : 'hidden' }} px-2 pb-2.5 pt-1 space-y-1 border-t border-white/10">
                    <a href="{{ route('admin.content.index') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.content.*') || request()->routeIs('admin.sections.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.content.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                            <span>Isi & Blok Konten Web</span>
                        </div>
                        <span class="text-[9px] px-1.5 py-0.5 rounded-full {{ request()->routeIs('admin.content.*') ? 'bg-[#365e3e]/10 text-[#365e3e]' : 'bg-white/20 text-white' }} font-bold">+Blok</span>
                    </a>
                    <a href="{{ route('admin.galleries.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.galleries.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.galleries.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <span>Galeri Foto & Album</span>
                    </a>
                    <a href="{{ route('admin.programs.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.programs.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.programs.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Program & Fokus Isu</span>
                    </a>
                    <a href="{{ route('admin.impacts.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.impacts.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.impacts.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        <span>Statistik Dampak</span>
                    </a>
                    <a href="{{ route('admin.teams.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.teams.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.teams.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span>Tim Pengurus & Dewan</span>
                    </a>
                    <a href="{{ route('admin.collaborators.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.collaborators.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.collaborators.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Mitra & Kolaborator</span>
                    </a>
                    <a href="{{ route('admin.documents.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.documents.index') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.documents.index') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                        <span>Dokumen & Pustaka</span>
                    </a>
                </div>
            </div>

            <!-- MENU 3: BERITA / ARTIKEL -->
            <div class="rounded-2xl bg-black/10 border border-white/10 overflow-hidden">
                <button type="button" onclick="toggleAdminGroup('menu-3')"
                        class="w-full px-3.5 py-3 flex items-center justify-between text-left hover:bg-white/5 transition focus:outline-none">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-md bg-[#d97d25] text-white text-[10px] font-black flex items-center justify-center shrink-0">3</span>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-white">Berita / Artikel</span>
                    </div>
                    <svg id="chev-menu-3" class="w-4 h-4 text-white/70 transition-transform duration-200 {{ $isMenu3Active ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="group-menu-3" class="{{ $isMenu3Active ? '' : 'hidden' }} px-2 pb-2.5 pt-1 space-y-1 border-t border-white/10">
                    <a href="{{ route('admin.news.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.news.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.news.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2v3m2 3V10"/></svg>
                        <span>Upload Berita & Artikel</span>
                    </a>
                    <a href="{{ route('admin.activities.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.activities.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.activities.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Laporan & Agenda Kegiatan</span>
                    </a>
                </div>
            </div>

            <!-- MENU 4: ANALISIS -->
            <div class="rounded-2xl bg-black/10 border border-white/10 overflow-hidden">
                <button type="button" onclick="toggleAdminGroup('menu-4')"
                        class="w-full px-3.5 py-3 flex items-center justify-between text-left hover:bg-white/5 transition focus:outline-none">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-md bg-[#d97d25] text-white text-[10px] font-black flex items-center justify-center shrink-0">4</span>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-white">Analisis</span>
                    </div>
                    <svg id="chev-menu-4" class="w-4 h-4 text-white/70 transition-transform duration-200 {{ $isMenu4Active ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="group-menu-4" class="{{ $isMenu4Active ? '' : 'hidden' }} px-2 pb-2.5 pt-1 space-y-1 border-t border-white/10">
                    <a href="{{ route('admin.analytics.index') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.analytics.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.analytics.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span>Metadata Kunjungan</span>
                        </div>
                        <span class="text-[9px] px-1.5 py-0.5 rounded-full {{ request()->routeIs('admin.analytics.*') ? 'bg-[#365e3e]/10 text-[#365e3e]' : 'bg-emerald-500/80 text-white' }} font-bold">Live</span>
                    </a>
                    <a href="{{ route('admin.documents.downloads') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.documents.downloads') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.documents.downloads') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Tracking Unduhan & Leads</span>
                    </a>
                    <a href="{{ route('admin.messages.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.messages.*') ? 'bg-white text-[#365e3e] shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.messages.*') ? 'text-[#365e3e]' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Pesan Masuk Kontak</span>
                    </a>
                </div>
            </div>

        </nav>

        <!-- Footer Sidebar (User & Logout) -->
        <div class="p-4 border-t border-white/10 bg-[#28462e]">
            <div class="flex items-center justify-between mb-3 px-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center font-bold text-xs text-white">
                        WA
                    </div>
                    <div>
                        <span class="text-xs font-bold text-white block leading-tight">Admin WAnA</span>
                        <span class="text-[10px] text-white/60">admin@wana.or.id</span>
                    </div>
                </div>
                <span class="w-2 h-2 rounded-full bg-emerald-400" title="Online"></span>
            </div>
            <a href="{{ route('admin.logout') }}" 
               class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-lg text-xs font-bold text-red-200 bg-red-500/10 hover:bg-red-500/20 hover:text-red-100 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>Keluar dari Panel</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-grow flex flex-col min-w-0 min-h-screen">
        
        <!-- Header Topbar -->
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 z-20 sticky top-0 shadow-sm">
            <div class="flex items-center gap-4">
                <button class="md:hidden p-2 text-gray-500 hover:text-gray-700 rounded-lg hover:bg-gray-100 focus:outline-none" id="mobile-menu-btn">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-base font-extrabold text-[#365e3e]">@yield('page_title', 'Dashboard')</h1>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" target="_blank" 
                   class="inline-flex items-center gap-1.5 text-xs text-[#365e3e] font-bold border border-[#365e3e]/30 hover:bg-[#365e3e] hover:text-white px-3.5 py-2 rounded-xl transition shadow-sm">
                    <span>Lihat Situs Publik</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </header>

        <!-- Mobile Navigation Drawer (Accordion Buka-Tutup Per Kategori) -->
        <div id="mobile-nav" class="fixed inset-0 z-50 md:hidden hidden">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" id="mobile-backdrop"></div>
            <div class="fixed inset-y-0 left-0 w-72 bg-[#365e3e] text-white flex flex-col z-50 shadow-2xl">
                <div class="p-5 border-b border-white/10 flex items-center justify-between bg-[#28462e]">
                    <span class="text-base font-bold text-white">WAnA Admin</span>
                    <button class="text-gray-300 hover:text-white" id="close-mobile-btn">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <nav class="flex-grow p-4 space-y-2 overflow-y-auto text-xs font-bold">
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#365e3e]' : 'text-white/85 hover:bg-white/10' }}">Dashboard Utama</a>

                    <!-- Mobile Group 1 -->
                    <div class="rounded-xl bg-black/10 border border-white/10 overflow-hidden">
                        <button type="button" onclick="toggleAdminGroup('mob-1')" class="w-full px-3 py-2.5 flex items-center justify-between text-left">
                            <span class="text-[11px] uppercase tracking-wider text-[#f8d57e]">1. Set Tampilan Web</span>
                            <svg id="chev-mob-1" class="w-4 h-4 text-white/70 transition-transform {{ $isMenu1Active ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="group-mob-1" class="{{ $isMenu1Active ? '' : 'hidden' }} px-2 pb-2 space-y-1 border-t border-white/10 pt-1">
                            <a href="{{ route('admin.appearance.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.appearance.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Warna, Background & Judul</a>
                            <a href="{{ route('admin.sliders.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.sliders.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Slider Banner Beranda</a>
                        </div>
                    </div>

                    <!-- Mobile Group 2 -->
                    <div class="rounded-xl bg-black/10 border border-white/10 overflow-hidden">
                        <button type="button" onclick="toggleAdminGroup('mob-2')" class="w-full px-3 py-2.5 flex items-center justify-between text-left">
                            <span class="text-[11px] uppercase tracking-wider text-[#f8d57e]">2. Konten Web</span>
                            <svg id="chev-mob-2" class="w-4 h-4 text-white/70 transition-transform {{ $isMenu2Active ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="group-mob-2" class="{{ $isMenu2Active ? '' : 'hidden' }} px-2 pb-2 space-y-1 border-t border-white/10 pt-1">
                            <a href="{{ route('admin.content.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.content.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Isi & Blok Konten Web</a>
                            <a href="{{ route('admin.galleries.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.galleries.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Galeri Foto & Album</a>
                            <a href="{{ route('admin.programs.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.programs.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Program & Fokus Isu</a>
                            <a href="{{ route('admin.impacts.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.impacts.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Statistik Dampak</a>
                            <a href="{{ route('admin.teams.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.teams.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Tim Pengurus</a>
                            <a href="{{ route('admin.collaborators.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.collaborators.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Mitra & Kolaborator</a>
                            <a href="{{ route('admin.documents.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.documents.index') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Dokumen & Pustaka</a>
                        </div>
                    </div>

                    <!-- Mobile Group 3 -->
                    <div class="rounded-xl bg-black/10 border border-white/10 overflow-hidden">
                        <button type="button" onclick="toggleAdminGroup('mob-3')" class="w-full px-3 py-2.5 flex items-center justify-between text-left">
                            <span class="text-[11px] uppercase tracking-wider text-[#f8d57e]">3. Berita / Artikel</span>
                            <svg id="chev-mob-3" class="w-4 h-4 text-white/70 transition-transform {{ $isMenu3Active ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="group-mob-3" class="{{ $isMenu3Active ? '' : 'hidden' }} px-2 pb-2 space-y-1 border-t border-white/10 pt-1">
                            <a href="{{ route('admin.news.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.news.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Upload Berita & Artikel</a>
                            <a href="{{ route('admin.activities.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.activities.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Laporan & Agenda Kegiatan</a>
                        </div>
                    </div>

                    <!-- Mobile Group 4 -->
                    <div class="rounded-xl bg-black/10 border border-white/10 overflow-hidden">
                        <button type="button" onclick="toggleAdminGroup('mob-4')" class="w-full px-3 py-2.5 flex items-center justify-between text-left">
                            <span class="text-[11px] uppercase tracking-wider text-[#f8d57e]">4. Analisis</span>
                            <svg id="chev-mob-4" class="w-4 h-4 text-white/70 transition-transform {{ $isMenu4Active ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="group-mob-4" class="{{ $isMenu4Active ? '' : 'hidden' }} px-2 pb-2 space-y-1 border-t border-white/10 pt-1">
                            <a href="{{ route('admin.analytics.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.analytics.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Metadata Kunjungan</a>
                            <a href="{{ route('admin.documents.downloads') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.documents.downloads') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Tracking Unduhan</a>
                            <a href="{{ route('admin.messages.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.messages.*') ? 'bg-white text-[#365e3e]' : 'text-white/80' }}">Pesan Masuk Kontak</a>
                        </div>
                    </div>
                </nav>
                <div class="p-4 border-t border-white/10 bg-[#28462e]">
                    <a href="{{ route('admin.logout') }}" class="block text-center py-2 px-4 rounded-lg bg-red-600 text-white font-bold text-xs">Keluar</a>
                </div>
            </div>
        </div>

        <!-- Main Body -->
        <main class="flex-grow p-6 lg:p-8 max-w-7xl w-full mx-auto">
            
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl flex items-center justify-between shadow-sm" id="success-alert">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="document.getElementById('success-alert').remove()" class="text-emerald-500 hover:text-emerald-700 p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl shadow-sm">
                    <div class="flex items-center gap-2 mb-2 font-bold text-xs uppercase tracking-wider text-rose-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Mohon Periksa Input Berikut:</span>
                    </div>
                    <ul class="list-disc pl-5 space-y-1 text-xs text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
        
    </div>

    @stack('scripts')

    <script>
        function toggleAdminGroup(id) {
            const group = document.getElementById('group-' + id);
            const chev = document.getElementById('chev-' + id);
            if (!group) return;

            const isOpening = group.classList.contains('hidden');

            // Tutup kategori lain pada prefix yang sama (menu-* atau mob-*) agar rapi
            const prefix = id.startsWith('mob-') ? 'mob-' : 'menu-';
            for (let i = 1; i <= 4; i++) {
                const otherGroup = document.getElementById('group-' + prefix + i);
                const otherChev = document.getElementById('chev-' + prefix + i);
                if (otherGroup && (prefix + i) !== id) {
                    otherGroup.classList.add('hidden');
                    if (otherChev) otherChev.classList.remove('rotate-180');
                }
            }

            if (isOpening) {
                group.classList.remove('hidden');
                if (chev) chev.classList.add('rotate-180');
            } else {
                group.classList.add('hidden');
                if (chev) chev.classList.remove('rotate-180');
            }
        }

        const mobileBtn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('close-mobile-btn');
        const mobileNav = document.getElementById('mobile-nav');
        const backdrop = document.getElementById('mobile-backdrop');
        const alertBox = document.getElementById('success-alert');

        if(mobileBtn && closeBtn && mobileNav && backdrop) {
            mobileBtn.addEventListener('click', () => mobileNav.classList.remove('hidden'));
            closeBtn.addEventListener('click', () => mobileNav.classList.add('hidden'));
            backdrop.addEventListener('click', () => mobileNav.classList.add('hidden'));
        }

        if(alertBox) {
            setTimeout(() => {
                alertBox.style.opacity = '0';
                alertBox.style.transition = 'opacity 0.5s ease-out';
                setTimeout(() => alertBox.remove(), 500);
            }, 5000);
        }
    </script>
</body>
</html>
