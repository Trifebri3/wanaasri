@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'WAnA Field Activities & Timeline' : 'Kegiatan & Rekam Jejak Aksi - WAnA')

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
            <span>{{ app()->getLocale() === 'en' ? 'Field Timeline' : 'Rekam Jejak Operasional' }}</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
            {{ app()->getLocale() === 'en' ? 'Milestones & Field Actions' : 'Kegiatan & Aksi Nyata Lapangan' }}
        </h1>
        <p class="max-w-2xl mx-auto text-base text-gray-200 font-light leading-relaxed drop-shadow">
            {{ app()->getLocale() === 'en'
                ? 'A chronological record of ground-level conservation efforts, community dialogues, and environmental actions led by WAnA.'
                : 'Catatan kronologis rangkaian aksi konservasi lapangan, dialog masyarakat, dan inisiatif nyata yang dijalankan oleh WAnA bersama para pemuda.' }}
        </p>
    </div>
</div>

<!-- Timeline Section (Dominasi Putih Bersih) -->
<section class="py-20 sm:py-28 bg-[#fafbfa] border-b border-gray-100">
    <div class="max-w-5xl mx-auto px-6 sm:px-8">
        
        <div class="relative">
            <!-- Central Line Desktop -->
            <div class="hidden md:block absolute left-1/4 top-0 bottom-0 w-[2px] bg-gray-200 transform -translate-x-1/2"></div>

            <div class="space-y-12">
                @forelse($activities as $act)
                    <div class="relative flex flex-col md:flex-row group">
                        
                        <!-- Date Column -->
                        <div class="md:w-1/4 flex-shrink-0 md:pr-10 md:text-right mb-3 md:mb-0">
                            <span class="text-[#d97d25] font-black text-2xl block tracking-tight">
                                {{ $act->date ? $act->date->translatedFormat('d F') : '' }}
                            </span>
                            <span class="text-gray-500 font-bold text-xs uppercase tracking-wider">
                                {{ $act->date ? $act->date->format('Y') : '' }}
                            </span>
                        </div>

                        <!-- Dot Node on Timeline -->
                        <div class="hidden md:flex absolute left-1/4 transform -translate-x-1/2 mt-2 w-4 h-4 rounded-full bg-white border-2 border-[#d97d25] items-center justify-center z-10 group-hover:scale-150 transition-transform duration-300 shadow-sm">
                            <div class="w-1.5 h-1.5 bg-[#d97d25] rounded-full"></div>
                        </div>

                        <!-- Card Content -->
                        <div class="md:w-3/4 md:pl-10">
                            <div class="bg-white border border-gray-100 rounded-2xl p-6 sm:p-8 hover:border-[#d97d25]/50 transition-all duration-300 flex flex-col sm:flex-row gap-6 shadow-sm hover:shadow-lg">
                                
                                @if($act->image)
                                    <div class="w-full sm:w-48 h-36 flex-shrink-0 rounded-xl overflow-hidden bg-gray-100 border border-gray-100">
                                        <img src="{{ $act->image }}" alt="{{ $act->title }}" class="w-full h-full object-cover">
                                    </div>
                                @endif

                                <div class="flex-grow flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="text-[10px] font-bold text-[#d97d25] uppercase tracking-wider bg-[#d97d25]/10 px-2 py-0.5 rounded">
                                                {{ $act->location ?: 'Aceh' }}
                                            </span>
                                        </div>
                                        <h3 class="text-lg font-bold text-[#365e3e] mb-2 leading-snug">
                                            {{ $act->title }}
                                        </h3>
                                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed">
                                            {{ $act->description }}
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                @empty
                    <div class="text-center py-16 text-gray-400 font-light text-sm">
                        Belum ada kegiatan yang dipublikasikan.
                    </div>
                @endforelse
            </div>

        </div>

    </div>
</section>

@endsection

