@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'About WAnA - Vision & Movement' : 'Tentang WAnA - Visi & Pergerakan')

@section('content')

<!-- 1. Hero Header (Atmospheric Nature Silhouette Photo Background with Deep Forest Green Tint) -->
<div class="relative pt-32 pb-20 overflow-hidden border-b border-white/5 bg-[#365e3e]">
    <!-- Silhouette Photo Background -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/gambar1.png') }}" alt="WAnA Silhouette" class="w-full h-full object-cover object-center">
        <!-- Rich Sage Green Tint Overlay -->
        <div class="absolute inset-0 bg-[#365e3e]/90 backdrop-blur-[1px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-[#d97d25] mb-4">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>{{ app()->getLocale() === 'en' ? 'About WAnA' : 'Apa Itu WAnA' }}</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
            {{ app()->getLocale() === 'en' ? 'Standing for Environmental Action' : 'Warna Asri Untuk Alam' }}
        </h1>
        <p class="max-w-2xl mx-auto text-base text-gray-200 font-light leading-relaxed drop-shadow">
            {{ app()->getLocale() === 'en'
                ? 'A collaborative movement uniting young leaders and local communities to protect biodiversity and build sustainable harmony with nature.'
                : 'Gerakan kolaboratif pemuda dan masyarakat lokal untuk melindungi keanekaragaman hayati serta menciptakan keharmonisan berkelanjutan bersama alam.' }}
        </p>
    </div>
</div>

<!-- 2. Narasi Arah Gerak WAnA (Quote - Dominasi Putih Bersih) -->
<section class="py-20 sm:py-24 bg-white border-b border-gray-100">
    <div class="max-w-4xl mx-auto px-6 sm:px-8 text-center">
        <span class="text-xs font-bold text-[#d97d25] uppercase tracking-[0.25em] block mb-4">ARAH GERAK WANA</span>
        <blockquote class="text-2xl sm:text-3xl md:text-4xl font-serif italic text-[#365e3e] leading-relaxed mb-6">
            &ldquo;Memperkuat keterlibatan orang muda dalam aksi konservasi.&rdquo;
        </blockquote>
        <p class="text-sm sm:text-base text-gray-600 font-light leading-relaxed max-w-2xl mx-auto">
            Warna Asri Untuk Alam (WAnA) percaya bahwa masa depan kelestarian bumi berada di tangan generasi yang berani mengambil tindakan nyata hari ini. Melalui perpaduan riset lapangan, kepemimpinan pemuda, dan kolaborasi akar rumput, kami bergerak untuk memulihkan ekosistem dari hulu hingga hilir.
        </p>
    </div>
</section>

<!-- 3. 4 Pilar Utama WAnA (Clean White Cards with Elegant Vector Icons - NO EMOJIS) -->
<section class="py-20 sm:py-28 bg-[#fafbfa] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 md:px-16">
        
        <div class="text-center mb-16">
            <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">LANDASAN PERGERAKAN</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#365e3e]">4 Pilar Utama WAnA</h2>
            <div class="w-12 h-1 bg-[#d97d25] mx-auto mt-3 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Pilar 1: Protect Nature -->
            <div class="p-8 rounded-2xl bg-white border border-gray-200 hover:border-[#365e3e]/40 transition-all duration-300 group hover:shadow-xl flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center mb-6 border border-[#365e3e]/20 group-hover:bg-[#365e3e] group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#d97d25] block mb-1">Pilar 01</span>
                    <h3 class="text-lg font-bold text-[#365e3e] mb-3 group-hover:text-[#d97d25] transition-colors">Protect Nature</h3>
                    <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">
                        Mendukung upaya perlindungan lingkungan dan keanekaragaman hayati, mitigasi deforestasi, serta restorasi kawasan mangrove dan hutan kritis.
                    </p>
                </div>
            </div>

            <!-- Pilar 2: Educate People -->
            <div class="p-8 rounded-2xl bg-white border border-gray-200 hover:border-[#365e3e]/40 transition-all duration-300 group hover:shadow-xl flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center mb-6 border border-[#365e3e]/20 group-hover:bg-[#365e3e] group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#d97d25] block mb-1">Pilar 02</span>
                    <h3 class="text-lg font-bold text-[#365e3e] mb-3 group-hover:text-[#d97d25] transition-colors">Educate People</h3>
                    <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">
                        Meningkatkan pengetahuan, kesadaran iklim, dan kepemimpinan generasi muda melalui sekolah alam, bootcamp lingkungan, dan modul interaktif.
                    </p>
                </div>
            </div>

            <!-- Pilar 3: Empower Communities -->
            <div class="p-8 rounded-2xl bg-white border border-gray-200 hover:border-[#365e3e]/40 transition-all duration-300 group hover:shadow-xl flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center mb-6 border border-[#365e3e]/20 group-hover:bg-[#365e3e] group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#d97d25] block mb-1">Pilar 03</span>
                    <h3 class="text-lg font-bold text-[#365e3e] mb-3 group-hover:text-[#d97d25] transition-colors">Empower Communities</h3>
                    <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">
                        Memperkuat kapasitas masyarakat lokal untuk mengelola sumberdaya alam secara berkelanjutan dan mandiri berbasis kearifan lokal.
                    </p>
                </div>
            </div>

            <!-- Pilar 4: Influence Change -->
            <div class="p-8 rounded-2xl bg-white border border-gray-200 hover:border-[#365e3e]/40 transition-all duration-300 group hover:shadow-xl flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center mb-6 border border-[#365e3e]/20 group-hover:bg-[#365e3e] group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-[#d97d25] block mb-1">Pilar 04</span>
                    <h3 class="text-lg font-bold text-[#365e3e] mb-3 group-hover:text-[#d97d25] transition-colors">Influence Change</h3>
                    <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">
                        Mendorong perubahan kebijakan dan perilaku publik melalui kampanye digital kreatif, data riset berbasis bukti, serta advokasi solutif.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- 4. Visi & Misi Detail (Clean White) -->
<section class="py-20 sm:py-28 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 md:px-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            <div class="space-y-6">
                <div>
                    <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">VISI KAMI</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#365e3e]">Terwujudnya Ekosistem yang Lestari dan Berkeadilan</h3>
                </div>
                <p class="text-sm sm:text-base text-gray-600 font-light leading-relaxed">
                    Menjadi garda terdepan gerakan orang muda yang tangguh, inklusif, dan berpengaruh dalam menjaga kedaulatan lingkungan hidup serta mewariskan alam yang lestari bagi generasi masa depan.
                </p>
                <div class="pt-2">
                    <a href="{{ route('public.kontak') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white text-xs font-bold uppercase tracking-wider transition shadow-md">
                        <span>Mari Berkolaborasi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <div class="space-y-4">
                <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-1">MISI STRATEGIS</span>
                <div class="space-y-3">
                    <div class="p-5 rounded-2xl bg-[#fafbfa] border border-gray-100 flex items-start gap-4">
                        <span class="w-7 h-7 rounded-lg bg-[#365e3e] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">1</span>
                        <p class="text-xs sm:text-sm text-gray-700 font-light">Mendorong partisipasi aktif anak muda dalam riset konservasi dan aksi restorasi habitat alam.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-[#fafbfa] border border-gray-100 flex items-start gap-4">
                        <span class="w-7 h-7 rounded-lg bg-[#365e3e] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</span>
                        <p class="text-xs sm:text-sm text-gray-700 font-light">Membangun kemitraan erat dengan masyarakat adat dan komunitas lokal sebagai penjaga garis depan hutan.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-[#fafbfa] border border-gray-100 flex items-start gap-4">
                        <span class="w-7 h-7 rounded-lg bg-[#365e3e] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">3</span>
                        <p class="text-xs sm:text-sm text-gray-700 font-light">Menghasilkan narasi edukasi iklim yang kontekstual, menarik, dan menjangkau lintas generasi.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
