@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Our Team - WAnA' : 'Tim Penggerak - WAnA')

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
            <span>{{ app()->getLocale() === 'en' ? 'Meet the Team' : 'Penggerak di Balik Layar' }}</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
            {{ app()->getLocale() === 'en' ? 'The People Behind WAnA' : 'Tim & Penggerak Muda WAnA' }}
        </h1>
        <p class="max-w-2xl mx-auto text-base text-gray-200 font-light leading-relaxed drop-shadow">
            {{ app()->getLocale() === 'en'
                ? 'Dedicated conservationists, educators, field researchers, and community champions working tirelessly on the frontlines.'
                : 'Para pegiat konservasi, pendidik alam, peneliti lapangan, dan pemuda penggerak yang mendedikasikan energi demi kelestarian bumi.' }}
        </p>
    </div>
</div>

<!-- Team Members Grid (Clean White Dominance) -->
<section class="py-20 sm:py-28 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 md:px-16">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse($teams as $member)
                <div class="group rounded-2xl overflow-hidden bg-white border border-gray-100 hover:border-[#d97d25]/50 transition-all duration-300 flex flex-col hover:shadow-xl hover:scale-[1.02]">
                    
                    <div class="relative h-72 overflow-hidden bg-gray-100">
                        @if($member->photo)
                            <img src="{{ $member->photo }}" alt="{{ $member->name }}" class="w-full h-full object-cover object-top transform group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-[#365e3e]/5 text-[#365e3e] font-bold text-4xl">
                                {{ substr($member->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    </div>

                    <div class="p-6 flex-grow flex flex-col justify-between relative z-10 bg-white">
                        <div>
                            <span class="text-xs font-bold text-[#d97d25] uppercase tracking-wider block mb-1">
                                {{ $member->role }}
                            </span>
                            <h3 class="text-base font-bold text-[#365e3e] group-hover:text-[#d97d25] transition mb-2">
                                {{ $member->name }}
                            </h3>
                            @if($member->bio)
                                <p class="text-xs text-gray-600 font-light leading-relaxed line-clamp-3">
                                    {{ $member->bio }}
                                </p>
                            @endif
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-full py-16 text-center text-gray-400 font-light">
                    Belum ada anggota tim terdaftar.
                </div>
            @endforelse
        </div>

    </div>
</section>

@endsection

