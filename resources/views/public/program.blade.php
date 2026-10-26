@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Programs & Strategic Issues - WAnA' : 'Program & Fokus Isu Strategis - WAnA')

@section('content')

<!-- Page Hero Header (Nature Silhouette Photo Background with Deep Forest Green Tint) -->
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
            <span>{{ app()->getLocale() === 'en' ? 'Strategic Direction' : 'Arah & Fokus Intervensi' }}</span>
        </div>

        <h1 class="text-3xl md:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight mb-4 drop-shadow-md">
            {{ app()->getLocale() === 'en' ? 'Programs & Strategic Pillars' : 'Program & 5 Fokus Isu Utama WAnA' }}
        </h1>

        <p class="max-w-2xl mx-auto text-base text-gray-200 font-light leading-relaxed drop-shadow">
            {{ app()->getLocale() === 'en'
                ? 'Addressing critical ecological challenges through youth leadership, science-grounded field interventions, and grassroots community partnerships across Aceh.'
                : 'Menjawab tantangan ekologis kritis melalui kepemimpinan orang muda, intervensi aksi lapangan berbasis sains, serta kemitraan multipihak di bumi Aceh.' }}
        </p>
    </div>
</div>

<!-- =========================================================================
     STATISTIK CAPAIAN PROGRAM & DAMPAK (Added as requested)
     6 Data Real dari Database: Hibah, Proyek, Pemuda, Mitra, Pohon, Edukasi
========================================================================= -->
<section class="py-16 sm:py-20 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12 max-w-xl mx-auto">
            <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-1">STATISTIK & DAMPAK</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#365e3e] tracking-tight">
                Capaian Aksi Konservasi Terukur
            </h2>
            <div class="w-12 h-1 bg-[#d97d25] mx-auto mt-3 rounded-full"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">
            @forelse($impacts as $item)
                <div class="bg-[#fafbfa] p-5 rounded-2xl border border-gray-200 hover:border-[#365e3e]/40 transition-all duration-300 text-center flex flex-col justify-between group hover:shadow-md">
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-[#365e3e]/10 text-[#365e3e] flex items-center justify-center mx-auto mb-3 border border-[#365e3e]/20 group-hover:bg-[#365e3e] group-hover:text-white transition-colors">
                            @if($item->icon === 'money')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($item->icon === 'briefcase')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            @elseif($item->icon === 'users')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            @elseif($item->icon === 'globe')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            @elseif($item->icon === 'tree')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <span class="text-xl sm:text-2xl font-black text-[#d97d25] block tracking-tight">
                            {{ $item->value }}
                        </span>
                        <h4 class="text-xs font-bold text-[#365e3e] mt-1 line-clamp-1">
                            {{ $item->label_id }}
                        </h4>
                    </div>
                    <p class="text-[10px] text-gray-400 font-light mt-2 line-clamp-2">
                        {{ $item->sublabel_id }}
                    </p>
                </div>
            @empty
                <div class="col-span-full text-center text-xs text-gray-400">Statistik sedang dimuat.</div>
            @endforelse
        </div>

    </div>
</section>

<!-- =========================================================================
     SECTION 1: 5 FOKUS ISU UTAMA (Setiap Konten Ada Foto & Super Rapi)
     Tanpa emotikon sama sekali, desain kartu foto elegan
========================================================================= -->
<section class="py-20 sm:py-28 bg-[#fafbfa] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16 max-w-2xl mx-auto">
            <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">PETA STRATEGIS</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#365e3e] tracking-tight">
                5 Pilar Isu Konservasi
            </h2>
            <div class="w-12 h-1 bg-[#d97d25] mx-auto mt-4 rounded-full"></div>
            <p class="text-xs sm:text-sm text-gray-500 font-light mt-3">
                Pendekatan holistik WAnA dalam merespons ancaman lingkungan hidup dari hulu ekosistem hingga pesisir.
            </p>
        </div>

        <!-- 5 Pillars Visual Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Pilar 1: Youth & Community Empowerment -->
            <div class="group bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="relative h-56 w-full overflow-hidden bg-gray-100">
                        <img src="/storage/uploads/Eu1V0EulxLD1SdRBt8MfIrPvfH6wpa8Maxh7Yuci.jpg" 
                             alt="Pemberdayaan Pemuda & Komunitas" 
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-[#365e3e] shadow-sm backdrop-blur-sm">
                            Pilar 01
                        </span>
                        <span class="absolute bottom-3 left-4 text-xs font-bold text-white tracking-wide">
                            Kapasitas & Kepemimpinan
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-bold text-[#365e3e] mb-2.5 group-hover:text-[#d97d25] transition-colors leading-snug">
                            Pemberdayaan Pemuda & Komunitas
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-4">
                            Memperkuat kapasitas pemuda lokal dan masyarakat sekitar kawasan hutan melalui pelatihan pemantauan partisipatif, literasi konservasi, serta pengembangan kemandirian ekonomi hijau yang selaras dengan kearifan lokal.
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-0">
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-400 font-medium text-[11px]">Intervensi Lapangan:</span>
                        <span class="font-bold text-[#d97d25] text-right">Sekolah Alam & Bootcamp</span>
                    </div>
                </div>
            </div>

            <!-- Pilar 2: Deforestasi & Restorasi Rimba -->
            <div class="group bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="relative h-56 w-full overflow-hidden bg-gray-100">
                        <img src="/storage/uploads/fcd2cHeQbLOUSrxhzGgKfzxipeo7oRR8W30XxwQc.jpg" 
                             alt="Restorasi Rimba & Mitigasi Deforestasi" 
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-[#365e3e] shadow-sm backdrop-blur-sm">
                            Pilar 02
                        </span>
                        <span class="absolute bottom-3 left-4 text-xs font-bold text-white tracking-wide">
                            Tutupan Hutan Tropis
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-bold text-[#365e3e] mb-2.5 group-hover:text-[#d97d25] transition-colors leading-snug">
                            Pencegahan Deforestasi & Restorasi
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-4">
                            Mitigasi degradasi tutupan pohon di kawasan bernilai konservasi tinggi melalui penanaman pohon asli endemik, pemulihan koridor ekologis hutan yang terfragmentasi, dan pemantauan berkala bersama polisi hutan dan warga.
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-0">
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-400 font-medium text-[11px]">Intervensi Lapangan:</span>
                        <span class="font-bold text-[#d97d25] text-right">Pembibitan & Reboisasi</span>
                    </div>
                </div>
            </div>

            <!-- Pilar 3: Aksi Iklim & Sabuk Mangrove -->
            <div class="group bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="relative h-56 w-full overflow-hidden bg-gray-100">
                        <img src="/storage/uploads/agRxC9PGadij7bpr11zYHHnr1uxjgnew26stwZsA.jpg" 
                             alt="Aksi Iklim & Sabuk Mangrove" 
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-[#365e3e] shadow-sm backdrop-blur-sm">
                            Pilar 03
                        </span>
                        <span class="absolute bottom-3 left-4 text-xs font-bold text-white tracking-wide">
                            Karbon Biru & Pesisir
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-bold text-[#365e3e] mb-2.5 group-hover:text-[#d97d25] transition-colors leading-snug">
                            Mitigasi Perubahan Iklim & Lahan Basah
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-4">
                            Mendorong aksi adaptasi dan ketahanan iklim tapak melalui perlindungan kawasan lahan basah gambut serta restorasi ekosistem mangrove sebagai benteng alami abrasi pesisir dan penyimpan karbon biru potensial.
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-0">
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-400 font-medium text-[11px]">Intervensi Lapangan:</span>
                        <span class="font-bold text-[#d97d25] text-right">Sabuk Hijau Mangrove</span>
                    </div>
                </div>
            </div>

            <!-- Pilar 4: Perlindungan Satwa Liar Kunci -->
            <div class="group bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="relative h-56 w-full overflow-hidden bg-gray-100">
                        <img src="{{ asset('images/gambar1.png') }}" 
                             alt="Perlindungan Satwa Liar Kunci" 
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-[#365e3e] shadow-sm backdrop-blur-sm">
                            Pilar 04
                        </span>
                        <span class="absolute bottom-3 left-4 text-xs font-bold text-white tracking-wide">
                            Keanekaragaman Hayati
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-bold text-[#365e3e] mb-2.5 group-hover:text-[#d97d25] transition-colors leading-snug">
                            Perlindungan Satwa Liar & Mitigasi Konflik
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-4">
                            Mendukung pelestarian satwa payung seperti Gajah Sumatera, Harimau, Badak, dan Orangutan melalui kampanye anti-perburuan liar, pembersihan jerat, serta edukasi koeksistensi damai satwa dan manusia di wilayah perbatasan kebun.
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-0">
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-400 font-medium text-[11px]">Intervensi Lapangan:</span>
                        <span class="font-bold text-[#d97d25] text-right">Operasi Bebas Jerat & Edukasi</span>
                    </div>
                </div>
            </div>

            <!-- Pilar 5: Pengelolaan Sampah Pesisir -->
            <div class="group bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl hover:border-[#365e3e]/40 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="relative h-56 w-full overflow-hidden bg-gray-100">
                        <img src="/storage/uploads/TrgROIdQxMwvWdZLLSX2VVunnblSxyZL52SZ9pRB.jpg" 
                             alt="Pengelolaan Sampah & Kelautan" 
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-[#365e3e] shadow-sm backdrop-blur-sm">
                            Pilar 05
                        </span>
                        <span class="absolute bottom-3 left-4 text-xs font-bold text-white tracking-wide">
                            Kesehatan Ekosistem Laut
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-bold text-[#365e3e] mb-2.5 group-hover:text-[#d97d25] transition-colors leading-snug">
                            Pengelolaan Sampah & Perlindungan Laut
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-4">
                            Mengurangi polusi sampah plastik laut (marine debris) melalui program bersih pantai rutin, edukasi pemilahan sampah di pemukiman pulau terluar, serta pembentukan bank sampah berbasis komunitas sekolah.
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-0">
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-400 font-medium text-[11px]">Intervensi Lapangan:</span>
                        <span class="font-bold text-[#d97d25] text-right">Green Coastal Expedition</span>
                    </div>
                </div>
            </div>

            <!-- Partnership Callout Card -->
            <div class="rounded-3xl bg-[#365e3e] text-white p-8 flex flex-col justify-between shadow-xl relative overflow-hidden group">
                <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/5 pointer-events-none"></div>
                
                <div class="relative z-10">
                    <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">SINERGI AKSI</span>
                    <h3 class="text-xl sm:text-2xl font-extrabold leading-snug mb-3">
                        Punya Ide Program Konservasi Lapangan?
                    </h3>
                    <p class="text-xs sm:text-sm text-white/85 font-light leading-relaxed mb-6">
                        Kami mengundang para peneliti, akademisi, organisasi lingkungan, dan komunitas lokal untuk merancang inisiatif bersama demi kelestarian alam Nusantara.
                    </p>
                </div>

                <div class="relative z-10 pt-4 border-t border-white/10">
                    <a href="{{ route('public.kontak') }}" class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-white text-[#365e3e] hover:bg-gray-100 font-bold text-xs uppercase tracking-wider transition-transform group-hover:scale-105 active:scale-95 shadow-md">
                        <span>Ajukan Kolaborasi</span>
                        <svg class="w-3.5 h-3.5 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- =========================================================================
     SECTION 2: PROGRAM KERJA NYATA & PROYEK UNGGULAN
     Data asli dari database dengan foto riil, target dampak, dan teks terstruktur
========================================================================= -->
@if($programs->count() > 0)
<section class="py-20 sm:py-28 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16 max-w-2xl mx-auto">
            <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">REKAM INTI</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#365e3e] tracking-tight">
                Program & Proyek Kerja Unggulan
            </h2>
            <div class="w-12 h-1 bg-[#d97d25] mx-auto mt-4 rounded-full"></div>
            <p class="text-xs sm:text-sm text-gray-500 font-light mt-3">
                Inisiatif lapangan terukur yang diinisiasi dan dijalankan bersama jejaring mitra WAnA.
            </p>
        </div>

        <div class="space-y-12">
            @foreach($programs as $index => $prog)
                <div class="bg-[#fafbfa] rounded-3xl overflow-hidden border border-gray-200 hover:border-[#365e3e]/40 transition-all duration-300 shadow-sm hover:shadow-lg grid grid-cols-1 lg:grid-cols-12 items-center">
                    
                    <!-- Program Photo (5 cols) -->
                    <div class="lg:col-span-5 h-64 sm:h-80 lg:h-full relative overflow-hidden bg-gray-100">
                        <img src="{{ $prog->image ?: '/images/gambar1.png' }}" 
                             alt="{{ $prog->title }}" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white text-[#365e3e] shadow-sm">
                                Proyek {{ sprintf('%02d', $index + 1) }}
                            </span>
                        </div>
                    </div>

                    <!-- Program Narrative & Impact (7 cols) -->
                    <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span class="text-[11px] font-bold text-[#d97d25] uppercase tracking-wider">Aksi Lapangan Terverifikasi</span>
                            </div>
                            
                            <h3 class="text-xl sm:text-2xl font-black text-[#365e3e] leading-snug mb-3">
                                {{ $prog->title }}
                            </h3>

                            <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-6 whitespace-pre-line">
                                {{ $prog->description }}
                            </p>
                        </div>

                        <!-- Impact Metric Highlight Box -->
                        @if($prog->impact_value)
                            <div class="pt-5 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-gray-100">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Capaian Terukur</span>
                                    <span class="text-xl sm:text-2xl font-black text-[#d97d25]">{{ $prog->impact_value }}</span>
                                </div>
                                @if($prog->impact_label)
                                    <p class="text-xs text-gray-600 font-light max-w-sm sm:text-right leading-tight">
                                        {{ $prog->impact_label }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>
@endif

<!-- Document Library Cross-link Banner -->
<section class="py-16 bg-[#fafbfa]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-8 sm:p-10 rounded-3xl bg-white border border-gray-200 shadow-md flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-xs font-bold text-[#d97d25] uppercase tracking-wider">DOKUMENTASI & PUSTAKA</span>
                <h4 class="text-xl sm:text-2xl font-black text-[#365e3e]">Ingin Mempelajari Laporan Lengkap Tiap Program?</h4>
                <p class="text-xs sm:text-sm text-gray-500 font-light max-w-xl">
                    Unduh laporan dampak resmi tahunan, buku saku konservasi satwa, serta modul edukasi langsung melalui perpustakaan digital kami.
                </p>
            </div>
            <a href="{{ route('public.perpustakaan') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white text-xs font-bold uppercase tracking-wider transition-all duration-300 shadow-md shrink-0">
                <span>Buka Perpustakaan</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
