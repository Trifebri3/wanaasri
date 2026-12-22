@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Our Team - WAnA' : 'Tim Penggerak - WAnA')

@section('content')

<!-- Hero Header (Silhouette Photo Background) -->
<div class="relative pt-32 pb-20 overflow-hidden border-b border-white/5 bg-[#365e3e]">
    <div class="absolute inset-0 z-0">
        <img src="{{ $setting('tim_hero_bg', asset('images/gambar1.png')) }}" alt="WAnA Silhouette" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-[#365e3e]/90 backdrop-blur-[1px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-[#d97d25] mb-4">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>{{ $setting('tim_hero_badge', 'Penggerak di Balik Layar') }}</span>
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
            {{ $setting('tim_hero_title', 'Tim & Penggerak Muda WAnA') }}
        </h1>
        <p class="max-w-2xl mx-auto text-base text-gray-200 font-light leading-relaxed drop-shadow">
            {{ $setting('tim_hero_subtitle') }}
        </p>
    </div>
</div>

@php
    $founders = $teams->where('type', 'founder_supervisor')->sortBy('order');
    $chairs = $teams->where('type', 'chair_vice_chair')->sortBy('order');
    $coreTeam = $teams->where('type', 'core_team')->sortBy('order');
    $customGroups = $teams->whereNotIn('type', ['founder_supervisor', 'chair_vice_chair', 'core_team'])->groupBy('type');
@endphp

<!-- 1. PENDIRI & PENGAWAS (Circular Portrait Cards - 3 Columns Centered) -->
@if($founders->count() > 0)
<section class="py-20 bg-white border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-6 sm:px-10">
        <div class="text-center mb-14">
            <h2 class="text-xs sm:text-sm font-extrabold tracking-[0.35em] text-gray-400 uppercase">
                {{ app()->getLocale() === 'en' ? 'FOUNDERS & SUPERVISORY BOARD' : 'PENDIRI & PENGAWAS' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 justify-items-center">
            @foreach($founders as $member)
                <div class="w-full max-w-sm bg-white rounded-2xl border border-gray-100 hover:border-[#d97d25]/40 p-8 text-center shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col items-center justify-between">
                    <div class="flex flex-col items-center">
                        <div class="w-44 h-44 rounded-full overflow-hidden mb-6 border-4 border-gray-50 shadow-md bg-gray-100">
                            <img src="{{ $member->photo }}" alt="{{ $member->name }}"
                                 onerror="this.onerror=null;this.src='/images/logo1.png';"
                                 class="w-full h-full object-cover object-top transform group-hover:scale-105 transition duration-500">
                        </div>
                        <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-[#365e3e] transition mb-1">
                            {{ $member->name }}
                        </h3>
                        <p class="text-xs sm:text-sm font-semibold text-[#d97d25] leading-snug mb-4">
                            {{ $member->role }}
                        </p>
                    </div>

                    @if(($member->linkedin && $member->linkedin !== '#') || ($member->instagram && $member->instagram !== '#'))
                        <div class="flex items-center justify-center gap-3 pt-2">
                            @if($member->linkedin && $member->linkedin !== '#')
                                <a href="{{ $member->linkedin }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-[#0A66C2] transition" title="LinkedIn">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                </a>
                            @endif
                            @if($member->instagram && $member->instagram !== '#')
                                <a href="{{ $member->instagram }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-[#E1306C] transition" title="Instagram">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.919-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 2. KETUA & CO-FOUNDER (Tall Portrait Cards - 3 Columns Centered) -->
@if($chairs->count() > 0)
<section class="py-20 bg-[#fafbfa] border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-6 sm:px-10">
        <div class="text-center mb-14">
            <h2 class="text-xs sm:text-sm font-extrabold tracking-[0.35em] text-gray-400 uppercase">
                {{ app()->getLocale() === 'en' ? 'CHAIR & EXECUTIVE BOARD' : 'KETUA & CO-FOUNDER' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 justify-items-center">
            @foreach($chairs as $member)
                <div class="w-full max-w-sm group text-center">
                    <div class="rounded-2xl overflow-hidden bg-gray-200 aspect-[4/4.6] mb-5 shadow-md border border-gray-100">
                        <img src="{{ $member->photo }}" alt="{{ $member->name }}"
                             onerror="this.onerror=null;this.src='/images/logo1.png';"
                             class="w-full h-full object-cover object-top transform group-hover:scale-105 transition duration-500">
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-[#365e3e] transition mb-1">
                        {{ $member->name }}
                    </h3>
                    <p class="text-xs sm:text-sm font-semibold text-[#d97d25] mb-3">
                        {{ $member->role }}
                    </p>
                    @if(($member->linkedin && $member->linkedin !== '#') || ($member->instagram && $member->instagram !== '#'))
                        <div class="flex items-center justify-center gap-3">
                            @if($member->linkedin && $member->linkedin !== '#')
                                <a href="{{ $member->linkedin }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-[#0A66C2] transition" title="LinkedIn">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                </a>
                            @endif
                            @if($member->instagram && $member->instagram !== '#')
                                <a href="{{ $member->instagram }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-[#E1306C] transition" title="Instagram">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.919-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 3. TIM INTI (Compact Circular Cards - 5 Columns Desktop) -->
@if($coreTeam->count() > 0)
<section class="py-20 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 sm:px-10">
        <div class="text-center mb-14">
            <h2 class="text-xs sm:text-sm font-extrabold tracking-[0.35em] text-gray-400 uppercase">
                {{ app()->getLocale() === 'en' ? 'CORE TEAM' : 'TIM INTI' }}
            </h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
            @foreach($coreTeam as $member)
                <div class="bg-white rounded-2xl border border-gray-100 hover:border-[#d97d25]/40 p-6 text-center shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col items-center justify-between">
                    <div class="flex flex-col items-center">
                        <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-gray-100 bg-gray-100 shadow-sm">
                            <img src="{{ $member->photo }}" alt="{{ $member->name }}"
                                 onerror="this.onerror=null;this.src='/images/logo1.png';"
                                 class="w-full h-full object-cover object-top transform group-hover:scale-105 transition duration-500">
                        </div>
                        <h3 class="text-sm font-extrabold text-gray-900 group-hover:text-[#365e3e] transition leading-snug mb-1">
                            {{ $member->name }}
                        </h3>
                        <p class="text-[11px] text-gray-500 font-light leading-snug">
                            {{ $member->role }}
                        </p>
                    </div>

                    @if(($member->linkedin && $member->linkedin !== '#') || ($member->instagram && $member->instagram !== '#'))
                        <div class="flex items-center justify-center gap-2.5 pt-3 mt-2">
                            @if($member->linkedin && $member->linkedin !== '#')
                                <a href="{{ $member->linkedin }}" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-[#0A66C2] transition" title="LinkedIn">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                </a>
                            @endif
                            @if($member->instagram && $member->instagram !== '#')
                                <a href="{{ $member->instagram }}" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-[#E1306C] transition" title="Instagram">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.919-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 4. KATEGORI KELOMPOK KUSTOM TAMBAHAN (Dinamis dari Admin) -->
@foreach($customGroups as $groupName => $members)
<section class="py-20 {{ $loop->odd ? 'bg-[#fafbfa]' : 'bg-white' }} border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 sm:px-10">
        <div class="text-center mb-14">
            <h2 class="text-xs sm:text-sm font-extrabold tracking-[0.35em] text-gray-400 uppercase">
                {{ $groupName }}
            </h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 justify-items-center">
            @foreach($members->sortBy('order') as $member)
                <div class="w-full bg-white rounded-2xl border border-gray-100 hover:border-[#d97d25]/40 p-6 text-center shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col items-center justify-between">
                    <div class="flex flex-col items-center">
                        <div class="w-28 h-28 rounded-full overflow-hidden mb-4 border-2 border-gray-100 bg-gray-100 shadow-sm">
                            <img src="{{ $member->photo }}" alt="{{ $member->name }}"
                                 onerror="this.onerror=null;this.src='/images/logo1.png';"
                                 class="w-full h-full object-cover object-top transform group-hover:scale-105 transition duration-500">
                        </div>
                        <h3 class="text-sm font-extrabold text-gray-900 group-hover:text-[#365e3e] transition leading-snug mb-1">
                            {{ $member->name }}
                        </h3>
                        <p class="text-[11px] text-[#d97d25] font-semibold leading-snug">
                            {{ $member->role }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endforeach

@if($teams->count() === 0)
<section class="py-20 bg-white text-center text-gray-400 font-light">
    Belum ada anggota tim terdaftar.
</section>
@endif

@include('public.partials.dynamic-sections', ['pageKey' => 'tim'])

@endsection
