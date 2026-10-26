@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Partners & Collaborators - WAnA' : 'Mitra & Kolaborasi - WAnA')

@section('content')

<!-- Hero Header (Silhouette Photo Background) -->
<div class="relative pt-32 pb-20 overflow-hidden border-b border-white/5 bg-[#365e3e]">
    <!-- Silhouette Photo Background -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/gambar1.png') }}" alt="WAnA Silhouette" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-[#365e3e]/90 backdrop-blur-[1px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-[#d97d25] mb-4">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>{{ app()->getLocale() === 'en' ? 'Collaborative Network' : 'Jejaring Kolaboratif' }}</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
            {{ app()->getLocale() === 'en' ? 'Our Partners & Allies' : 'Mitra & Kolaborator WAnA' }}
        </h1>
        <p class="max-w-2xl mx-auto text-base text-gray-200 font-light leading-relaxed drop-shadow">
            {{ app()->getLocale() === 'en'
                ? 'Conserving nature is an expansive shared endeavor. We work alongside grassroots communities, research bodies, civil society, and responsible partners.'
                : 'Menjaga kelestarian alam adalah ikhtiar kolektif. Kami berjalan berdampingan bersama komunitas akar rumput, lembaga riset, masyarakat adat, dan mitra strategis.' }}
        </p>
    </div>
</div>

<!-- Partner Grid (Dominasi Putih Bersih - Cukup Logo dan Nama) -->
<section class="py-20 sm:py-28 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 md:px-16">
        
        <div class="text-center mb-16 max-w-2xl mx-auto">
            <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">LEMBAGA & MITRA TERHUBUNG</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#365e3e]">Bersama Mewujudkan Aksi Berkelanjutan</h2>
            <div class="w-12 h-1 bg-[#d97d25] mx-auto mt-3 rounded-full"></div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-6">
            @forelse($collaborators as $partner)
                <div class="p-6 rounded-2xl bg-[#fafbfa] border border-gray-100 hover:border-[#d97d25]/50 transition-all duration-300 flex flex-col items-center justify-center text-center group hover:shadow-lg hover:scale-[1.02]">
                    <div class="w-24 h-24 mb-4 flex items-center justify-center p-3 rounded-xl bg-white border border-gray-100 group-hover:border-[#d97d25]/20 shadow-sm transition">
                        @if($partner->logo)
                            <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" class="max-h-16 max-w-full object-contain filter grayscale group-hover:grayscale-0 transition duration-300">
                        @else
                            <div class="w-10 h-10 rounded-full bg-[#365e3e]/5 text-[#365e3e] flex items-center justify-center font-bold text-sm">
                                {{ substr($partner->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <h3 class="text-sm font-bold text-[#365e3e] group-hover:text-[#d97d25] transition line-clamp-1 mb-1">{{ $partner->name }}</h3>
                    <span class="text-[11px] text-gray-500 font-light">{{ $partner->category ?: 'Mitra Konservasi' }}</span>
                </div>
            @empty
                <div class="col-span-4 text-center py-16 text-gray-400 font-light">
                    Belum ada mitra terdaftar.
                </div>
            @endforelse
        </div>

    </div>
</section>

<!-- Call to Action: Work with WAnA (Inspired by CarbonEthics - Hijau Tua Elegan) -->
<section class="py-20 sm:py-24 bg-[#fafbfa]">
    <div class="max-w-5xl mx-auto px-6 sm:px-8">
        
        <div class="rounded-3xl p-8 sm:p-12 border border-[#d97d25]/30 bg-[#365e3e] text-white shadow-xl relative overflow-hidden">
            <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-[#d97d25]/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-2xl space-y-4">
                <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block">WORK WITH WANA</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                    Ingin Berkolaborasi Bersama Gerakan Konservasi Pemuda WAnA?
                </h3>
                <p class="text-sm text-gray-300 font-light leading-relaxed">
                    Kami membuka pintu kolaborasi bagi korporasi yang berkomitmen pada inisiatif CSR hijau, lembaga riset, universitas, donor, dan komunitas kreatif untuk merancang program berdampak nyata bagi alam.
                </p>
                <div class="pt-4 flex flex-wrap gap-4">
                    <a href="{{ route('public.kontak') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#d97d25] hover:bg-[#b86518] text-white text-xs font-bold uppercase tracking-wider transition shadow-lg">
                        <span>Hubungi Tim Kemitraan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="https://wa.me/6281263388499" target="_blank" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-bold uppercase tracking-wider border border-white/20 transition">
                        <span>WhatsApp Careline</span>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection

