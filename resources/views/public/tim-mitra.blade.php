@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Our Team & Partners - WAnA' : 'Tim & Mitra Kolaborasi - WAnA')

@section('content')

<!-- Page Hero Header -->
<div class="relative bg-forest pt-32 pb-20 overflow-hidden border-b border-white/5">
    <div class="absolute inset-0 bg-no-repeat bg-cover opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at center, #d97d25 0%, transparent 60%);"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight mb-4">
            {{ app()->getLocale() === 'en' ? 'Our Team & Partners' : 'Tim & Mitra Kolaborasi' }}
        </h1>
        <p class="max-w-2xl mx-auto text-lg text-gray-300 font-light leading-relaxed">
            {{ app()->getLocale() === 'en' ? 'Meet the driving forces behind the Warna Asri Untuk Alam (WAnA) movement and the strategic collaborators supporting us.' : 'Kenali kekuatan pendorong di balik gerakan Warna Asri Untuk Alam (WAnA) serta para mitra strategis yang berjalan bersama kami.' }}
        </p>
    </div>
</div>

<!-- Team Section -->
<section id="tim" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute -top-10 -left-10 w-64 h-64 bg-forest/5 rounded-full blur-3xl opacity-50"></div>
    <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-orange_wana/5 rounded-full blur-3xl opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Pendiri & Pengawas -->
        @php
            $founders = $teams->where('type', 'founder_supervisor');
            $chairs = $teams->where('type', 'chair_vice_chair');
            $core = $teams->where('type', 'core_team');
        @endphp

        @if($founders->count() > 0)
            <div class="mb-24">
                <h3 class="text-center text-xs uppercase tracking-[0.3em] font-bold text-gray-400 mb-12">
                    {{ app()->getLocale() === 'en' ? 'Founders & Supervisors' : 'Pendiri & Pengawas' }}
                </h3>
                <div class="flex flex-wrap justify-center gap-8">
                    @foreach($founders as $item)
                        <div class="w-full sm:w-64 bg-white p-6 rounded-lg border border-gray-100 shadow-sm group hover:border-orange_wana/30 hover:shadow-lg transition-all duration-300">
                            <div class="aspect-square rounded-full overflow-hidden mb-5 border-2 border-gray-100 group-hover:border-orange_wana/50 transition-colors">
                                <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="text-center">
                                <h4 class="text-lg font-bold text-forest">{{ $item->name }}</h4>
                                <p class="text-sm font-semibold text-orange_wana mb-4">{{ $item->role }}</p>
                                <div class="flex justify-center space-x-3 text-gray-400">
                                    @if($item->linkedin)
                                        <a href="{{ $item->linkedin }}" class="hover:text-forest transition-colors">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Ketua & Wakil -->
        @if($chairs->count() > 0)
            <div class="mb-24">
                <h3 class="text-center text-xs uppercase tracking-[0.3em] font-bold text-gray-400 mb-12">
                    {{ app()->getLocale() === 'en' ? 'Chairs & Leadership' : 'Ketua & Co-founder' }}
                </h3>
                <div class="flex flex-wrap justify-center gap-8 gap-y-12">
                    @foreach($chairs as $item)
                        <div class="w-full sm:w-72 bg-white group transition-all duration-300">
                            <div class="aspect-[5/6] rounded-lg overflow-hidden mb-5 border border-gray-100 shadow-sm group-hover:shadow-xl group-hover:border-orange_wana/30 transition-all duration-500 relative">
                                <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                                <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-forest to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex justify-center space-x-3 text-white">
                                    @if($item->linkedin)
                                        <a href="{{ $item->linkedin }}" class="hover:text-orange_wana"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
                                    @endif
                                </div>
                            </div>
                            <div class="text-center px-4">
                                <h4 class="text-lg font-bold text-forest">{{ $item->name }}</h4>
                                <p class="text-sm font-semibold text-orange_wana">{{ $item->role }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Tim Inti -->
        @if($core->count() > 0)
            <div>
                <h3 class="text-center text-xs uppercase tracking-[0.3em] font-bold text-gray-400 mb-12">
                    {{ app()->getLocale() === 'en' ? 'Core Team' : 'Tim Inti' }}
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 lg:gap-8">
                    @foreach($core as $item)
                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-100 text-center group hover:bg-white hover:shadow-lg hover:border-orange_wana/30 transition-all duration-300 relative overflow-hidden">
                            <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 border border-gray-200 group-hover:border-orange_wana/50 transition-colors">
                                <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </div>
                            <h4 class="font-bold text-forest text-sm sm:text-base">{{ $item->name }}</h4>
                            <p class="text-xs text-gray-500 font-semibold group-hover:text-orange_wana transition-colors mt-1">{{ $item->role }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>

<!-- Collaborators Section -->
<section id="kolaborasi" class="py-24 bg-gray-50 relative overflow-hidden border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center mb-16 max-w-2xl mx-auto">
            <div class="inline-flex items-center space-x-3 mb-4">
                <span class="h-[1px] w-8 bg-orange_wana"></span>
                <span class="text-orange_wana tracking-[0.2em] text-xs font-semibold uppercase">
                    {{ app()->getLocale() === 'en' ? 'Stronger Together' : 'Kolaborasi Pihak' }}
                </span>
                <span class="h-[1px] w-8 bg-orange_wana"></span>
            </div>
            <h2 class="text-3xl md:text-5xl font-bold text-forest leading-tight mb-4">
                {{ app()->getLocale() === 'en' ? 'Partners & Collaborators' : 'Kolaborasi Lokal & Nasional' }}
            </h2>
            <p class="text-lg text-gray-600 font-light leading-relaxed">
                {{ app()->getLocale() === 'en' ? 'Big changes cannot be done alone. We are proud to walk together with community groups, NGOs, and partners who share our green vision.' : 'Perubahan besar tidak bisa dilakukan sendirian. Kami bangga dapat berjalan bersama berbagai pihak yang memiliki satu visi untuk kelestarian alam.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            @foreach($collaborators as $item)
                <div class="group bg-white border border-gray-100 rounded-xl py-8 px-6 hover:shadow-lg transition-all duration-300 relative">
                    <div class="absolute top-0 left-0 w-full h-[2px] bg-orange_wana scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-t"></div>

                    <!-- Logo display -->
                    <div class="mb-6 flex items-center justify-between">
                        <img src="{{ $item->logo }}" alt="{{ $item->name }}" class="h-10 w-auto object-contain filter grayscale group-hover:grayscale-0 transition duration-300">
                        <span class="text-[10px] bg-orange_wana/10 text-orange_wana font-bold px-2 py-0.5 rounded tracking-wide uppercase">
                            {{ $item->category }}
                        </span>
                    </div>

                    <h3 class="text-xl font-bold text-forest mb-2">{{ $item->name }}</h3>
                    
                    @if($item->description)
                        <p class="text-gray-600 font-light leading-relaxed text-sm">
                            {{ $item->description }}
                        </p>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Partnership call to action -->
        <div class="bg-forest rounded-xl shadow-xl p-10 md:p-14 relative overflow-hidden group border border-white/5">
            <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmYjg1MDAiLz48L3N2Zz4=')]"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between">
                <div class="text-center md:text-left mb-6 md:mb-0">
                    <h3 class="text-3xl font-black text-white mb-2">
                        {{ app()->getLocale() === 'en' ? 'Want to partner with us?' : 'Tertarik Berkolaborasi?' }}
                    </h3>
                    <p class="text-gray-300 font-light text-base max-w-xl">
                        {{ app()->getLocale() === 'en' ? 'We are always looking for organizations and individuals to join hands with us to drive environmental impact in Aceh.' : 'Kami selalu terbuka untuk bekerja sama dengan berbagai organisasi dan individu guna memperluas dampak lingkungan di Aceh.' }}
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <a href="#kontak" class="inline-flex items-center space-x-2 px-8 py-3 bg-orange_wana hover:bg-orange_wana/90 text-white font-bold rounded-full transition shadow-lg shadow-orange_wana/20">
                        <span>{{ app()->getLocale() === 'en' ? 'Get In Touch' : 'Hubungi Kami' }}</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
