@extends('admin.layout')

@section('page_title', '2. Konten Web — Kelola Isi, Foto & Tambah Blok Halaman')

@section('content')
@php
    $activeTab = request('tab', 'sections');
    $val = fn($key, $default = '') => $settings[$key]->value_id ?? $default;
    $valEn = fn($key, $default = '') => $settings[$key]->value_en ?? $default;
@endphp

<div class="space-y-6">

    <!-- Header & Quick Shortcuts -->
    <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-gray-100">
            <div>
                <span class="text-[11px] font-extrabold text-[#d97d25] uppercase tracking-widest block">MENU 2 — KONTEN WEB</span>
                <h2 class="text-xl font-black text-[#365e3e] mt-0.5">Kelola Isi Halaman, Foto & Tambah Blok Konten Dinamis</h2>
                <p class="text-xs text-gray-500 font-light mt-1">Tambahkan bagian/konten baru pada halaman mana pun, atau edit teks & foto bawaan di Beranda, Tentang, dan Kontak.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.galleries.index') }}" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-[#365e3e] hover:text-white text-xs font-bold text-gray-700 transition">Galeri Foto</a>
                <a href="{{ route('admin.programs.index') }}" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-[#365e3e] hover:text-white text-xs font-bold text-gray-700 transition">Program</a>
                <a href="{{ route('admin.teams.index') }}" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-[#365e3e] hover:text-white text-xs font-bold text-gray-700 transition">Tim</a>
                <a href="{{ route('admin.collaborators.index') }}" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-[#365e3e] hover:text-white text-xs font-bold text-gray-700 transition">Mitra</a>
                <a href="{{ route('admin.documents.index') }}" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-[#365e3e] hover:text-white text-xs font-bold text-gray-700 transition">Dokumen</a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2 pt-4">
            <a href="{{ route('admin.content.index', ['tab' => 'sections']) }}"
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ $activeTab === 'sections' ? 'bg-[#365e3e] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                + Tambah & Kelola Blok Konten ({{ $sections->count() }})
            </a>
            <a href="{{ route('admin.content.index', ['tab' => 'home_content']) }}"
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ $activeTab === 'home_content' ? 'bg-[#365e3e] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Edit Isi & Foto Beranda
            </a>
            <a href="{{ route('admin.content.index', ['tab' => 'tentang_content']) }}"
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ $activeTab === 'tentang_content' ? 'bg-[#365e3e] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Edit Isi Halaman Tentang
            </a>
            <a href="{{ route('admin.content.index', ['tab' => 'kontak_content']) }}"
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ $activeTab === 'kontak_content' ? 'bg-[#365e3e] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Edit Info Halaman Kontak
            </a>
        </div>
    </div>

    <!-- =========================================================================
         TAB 1: DYNAMIC PAGE SECTIONS BUILDER ("TAMBAH ISI WEB DLL")
    ========================================================================= -->
    @if($activeTab === 'sections')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left: Add New Section Form -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm sticky top-24">
                <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider mb-1">Tambah Blok Konten Baru</h3>
                <p class="text-xs text-gray-500 font-light mb-4">Blok yang ditambahkan akan langsung muncul di halaman target.</p>

                <form action="{{ route('admin.sections.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Tampil di Halaman *</label>
                            <select name="page" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs bg-white focus:border-[#365e3e] focus:outline-none">
                                @foreach($pages as $pKey => $pLabel)
                                    <option value="{{ $pKey }}" {{ $selectedPage === $pKey ? 'selected' : '' }}>{{ $pLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Model Tata Letak *</label>
                            <select name="layout_type" required class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs bg-white focus:border-[#365e3e] focus:outline-none">
                                @foreach($layouts as $lKey => $lLabel)
                                    <option value="{{ $lKey }}">{{ $lLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Label/Badge Kecil</label>
                            <input type="text" name="badge_id" placeholder="Mis: PROGRAM BARU" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Urutan Tampil</label>
                            <input type="number" name="order" value="0" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">Judul Blok (Indonesia) *</label>
                        <input type="text" name="title_id" required placeholder="Judul konten menarik..." class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs font-semibold focus:border-[#365e3e] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">Judul Blok (Inggris - Opsional)</label>
                        <input type="text" name="title_en" placeholder="English title..." class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">Isi / Deskripsi Konten</label>
                        <textarea name="content_id" rows="4" placeholder="Tulis narasi atau informasi lengkap di sini..." class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">Upload Foto / Gambar Pendukung</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[#365e3e]/10 file:text-[#365e3e]">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Warna Background</label>
                            <input type="color" name="bg_color" value="#ffffff" class="w-full h-9 rounded-lg border border-gray-200 p-0.5 cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Warna Teks</label>
                            <input type="color" name="text_color" value="#1f2937" class="w-full h-9 rounded-lg border border-gray-200 p-0.5 cursor-pointer">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Teks Tombol (Opsional)</label>
                            <input type="text" name="button_text_id" placeholder="Pelajari Selengkapnya" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 mb-1">Link Tombol (URL)</label>
                            <input type="text" name="button_url" placeholder="/kontak atau https://..." class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">
                        </div>
                    </div>

                    <label class="flex items-center gap-2 pt-1 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-[#365e3e] rounded">
                        <span class="text-xs font-bold text-gray-700">Langsung Tampilkan (Aktif)</span>
                    </label>

                    <button type="submit" class="w-full py-3 rounded-2xl bg-[#365e3e] hover:bg-[#28462e] text-white font-extrabold text-xs uppercase tracking-wider shadow-md transition">
                        + Tambahkan Blok ke Website
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Existing Sections List -->
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white rounded-2xl border border-gray-200 p-4 flex flex-wrap items-center justify-between gap-3">
                <span class="text-xs font-extrabold text-[#365e3e]">Filter Halaman:</span>
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('admin.content.index', ['tab' => 'sections', 'page' => 'all']) }}" class="px-3 py-1 rounded-full text-[11px] font-bold {{ $selectedPage === 'all' ? 'bg-[#365e3e] text-white' : 'bg-gray-100 text-gray-600' }}">Semua</a>
                    @foreach($pages as $pKey => $pLabel)
                        <a href="{{ route('admin.content.index', ['tab' => 'sections', 'page' => $pKey]) }}" class="px-3 py-1 rounded-full text-[11px] font-bold {{ $selectedPage === $pKey ? 'bg-[#365e3e] text-white' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($pKey) }}</a>
                    @endforeach
                </div>
            </div>

            @forelse($sections as $sec)
                <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm space-y-3">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            @if($sec->image)
                                <img src="{{ $sec->image }}" alt="{{ $sec->title_id }}" class="w-16 h-16 object-cover rounded-xl border border-gray-200 shrink-0">
                            @else
                                <div class="w-16 h-16 rounded-xl border border-gray-200 flex items-center justify-center shrink-0 text-[10px] font-bold" style="background-color: {{ $sec->bg_color }}; color: {{ $sec->text_color }};">
                                    Blok
                                </div>
                            @endif
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                    <span class="px-2 py-0.5 rounded bg-[#365e3e]/10 text-[#365e3e] text-[10px] font-extrabold uppercase">{{ $pages[$sec->page] ?? $sec->page }}</span>
                                    <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-600 text-[10px] font-bold">{{ $layouts[$sec->layout_type] ?? $sec->layout_type }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $sec->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">{{ $sec->is_active ? 'Aktif' : 'Disembunyikan' }}</span>
                                </div>
                                <h4 class="text-sm font-extrabold text-[#365e3e]">{{ $sec->title_id }}</h4>
                                <p class="text-xs text-gray-500 font-light line-clamp-2 mt-0.5">{{ $sec->content_id }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" onclick="document.getElementById('edit-sec-{{ $sec->id }}').classList.toggle('hidden')" class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 text-[11px] font-bold">Edit</button>
                            <a href="{{ route('admin.sections.toggle', $sec->id) }}" class="px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 text-[11px] font-bold">{{ $sec->is_active ? 'Sembunyikan' : 'Tampilkan' }}</a>
                            <a href="{{ route('admin.sections.delete', $sec->id) }}" onclick="return confirm('Hapus blok konten ini?')" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-[11px] font-bold">Hapus</a>
                        </div>
                    </div>

                    <!-- Inline Edit Form -->
                    <form id="edit-sec-{{ $sec->id }}" action="{{ route('admin.sections.update', $sec->id) }}" method="POST" enctype="multipart/form-data" class="hidden pt-4 mt-3 border-t border-gray-100 space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Halaman</label>
                                <select name="page" class="w-full rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs bg-white">
                                    @foreach($pages as $pKey => $pLabel)
                                        <option value="{{ $pKey }}" {{ $sec->page === $pKey ? 'selected' : '' }}>{{ $pLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Layout</label>
                                <select name="layout_type" class="w-full rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs bg-white">
                                    @foreach($layouts as $lKey => $lLabel)
                                        <option value="{{ $lKey }}" {{ $sec->layout_type === $lKey ? 'selected' : '' }}>{{ $lLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Urutan</label>
                                <input type="number" name="order" value="{{ $sec->order }}" class="w-full rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="badge_id" value="{{ $sec->badge_id }}" placeholder="Badge (ID)" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs">
                            <input type="text" name="title_id" value="{{ $sec->title_id }}" required placeholder="Judul (ID)" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold">
                        </div>
                        <textarea name="content_id" rows="3" class="w-full rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs">{{ $sec->content_id }}</textarea>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 items-center">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">BG Color</label>
                                <input type="color" name="bg_color" value="{{ $sec->bg_color ?: '#ffffff' }}" class="w-full h-8 rounded border border-gray-200">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 mb-1">Text Color</label>
                                <input type="color" name="text_color" value="{{ $sec->text_color ?: '#1f2937' }}" class="w-full h-8 rounded border border-gray-200">
                            </div>
                            <input type="text" name="button_text_id" value="{{ $sec->button_text_id }}" placeholder="Teks Tombol" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs">
                            <input type="text" name="button_url" value="{{ $sec->button_url }}" placeholder="URL Tombol" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs">
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <input type="file" name="image" accept="image/*" class="text-xs text-gray-500">
                            <div class="flex items-center gap-3">
                                <label class="flex items-center gap-1.5 text-xs font-bold text-gray-700">
                                    <input type="checkbox" name="is_active" value="1" {{ $sec->is_active ? 'checked' : '' }} class="accent-[#365e3e]"> Aktif
                                </label>
                                <button type="submit" class="px-4 py-2 rounded-xl bg-[#365e3e] text-white text-xs font-bold">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-dashed border-gray-300 p-12 text-center">
                    <p class="text-sm font-bold text-gray-600">Belum ada blok konten tambahan.</p>
                    <p class="text-xs text-gray-400 mt-1">Gunakan formulir di sebelah kiri untuk menambahkan blok teks, foto, kutipan, atau banner ke halaman mana pun.</p>
                </div>
            @endforelse
        </div>
    </div>
    @endif

    <!-- =========================================================================
         TAB 2: EDIT ISI & FOTO BERANDA
    ========================================================================= -->
    @if($activeTab === 'home_content')
    <form action="{{ route('admin.content.static.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="tab" value="home_content">

        <!-- Section 2: Gerakan Berbasis Alam -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-5">
            <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider border-b border-gray-100 pb-3">Section 2 Beranda — Narasi & Kolase 3 Foto</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Badge Kecil</label>
                    <input type="text" name="settings[home_about_badge]" value="{{ $val('home_about_badge') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Judul Section</label>
                    <input type="text" name="settings[home_about_title]" value="{{ $val('home_about_title') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Narasi / Paragraf Utama</label>
                <textarea name="settings[home_about_desc]" rows="3" class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm">{{ $val('home_about_desc') }}</textarea>
            </div>

            <!-- 3 Collage Photos -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                @foreach([1 => 'Foto Kolase 1 (Utama Kiri)', 2 => 'Foto Kolase 2 (Kanan Atas)', 3 => 'Foto Kolase 3 (Kanan Bawah)'] as $idx => $label)
                    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 space-y-2.5">
                        <span class="text-xs font-bold text-[#365e3e] block">{{ $label }}</span>
                        <img src="{{ $val('home_about_img_'.$idx, '/images/gambar1.png') }}" alt="Foto {{ $idx }}" class="w-full h-32 object-cover rounded-xl border border-gray-200 bg-white">
                        <input type="file" name="images[home_about_img_{{ $idx }}]" accept="image/*" class="w-full text-[11px] text-gray-500">
                        <input type="text" name="settings[home_about_img_{{ $idx }}_tag]" value="{{ $val('home_about_img_'.$idx.'_tag') }}" placeholder="Tag kecil" class="w-full rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs bg-white">
                        <input type="text" name="settings[home_about_img_{{ $idx }}_title]" value="{{ $val('home_about_img_'.$idx.'_title') }}" placeholder="Judul foto" class="w-full rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs bg-white">
                    </div>
                @endforeach
            </div>

            <!-- 3 Highlight Points -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                @foreach([1, 2, 3] as $n)
                    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 space-y-2">
                        <span class="text-[11px] font-bold text-[#d97d25] uppercase">Poin Dampak {{ $n }}</span>
                        <input type="text" name="settings[home_about_stat_{{ $n }}_title]" value="{{ $val('home_about_stat_'.$n.'_title') }}" class="w-full rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-bold bg-white">
                        <textarea name="settings[home_about_stat_{{ $n }}_desc]" rows="2" class="w-full rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs bg-white">{{ $val('home_about_stat_'.$n.'_desc') }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Section 3 & 4 Beranda -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-3">
                <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider border-b border-gray-100 pb-2">Section 3 Beranda — Mitra</h3>
                <input type="text" name="settings[home_partners_badge]" value="{{ $val('home_partners_badge') }}" placeholder="Badge" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs">
                <input type="text" name="settings[home_partners_title]" value="{{ $val('home_partners_title') }}" placeholder="Judul" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm font-semibold">
                <textarea name="settings[home_partners_desc]" rows="3" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs">{{ $val('home_partners_desc') }}</textarea>
            </div>

            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-3">
                <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider border-b border-gray-100 pb-2">Section 4 Beranda — Banner CTA</h3>
                <input type="text" name="settings[home_cta_title]" value="{{ $val('home_cta_title') }}" placeholder="Judul CTA" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm font-semibold">
                <textarea name="settings[home_cta_desc]" rows="2" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs">{{ $val('home_cta_desc') }}</textarea>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="settings[home_cta_button_text]" value="{{ $val('home_cta_button_text') }}" placeholder="Teks Tombol" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs">
                    <input type="text" name="settings[home_cta_button_url]" value="{{ $val('home_cta_button_url') }}" placeholder="Link Tombol" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-[#365e3e] hover:bg-[#28462e] text-white font-extrabold text-sm shadow-lg transition">
                Simpan Konten Beranda
            </button>
        </div>
    </form>
    @endif

    <!-- =========================================================================
         TAB 3: EDIT ISI HALAMAN TENTANG
    ========================================================================= -->
    @if($activeTab === 'tentang_content')
    <form action="{{ route('admin.content.static.update') }}" method="POST" class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-5">
        @csrf
        <input type="hidden" name="tab" value="tentang_content">
        <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider border-b border-gray-100 pb-3">Konten Halaman Tentang WAnA</h3>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Kutipan Arah Gerak</label>
            <input type="text" name="settings[tentang_quote]" value="{{ $val('tentang_quote') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm font-semibold">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Narasi Pengantar</label>
            <textarea name="settings[tentang_intro]" rows="3" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">{{ $val('tentang_intro') }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Judul Visi</label>
                <input type="text" name="settings[tentang_visi_title]" value="{{ $val('tentang_visi_title') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Visi</label>
                <textarea name="settings[tentang_visi_desc]" rows="2" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">{{ $val('tentang_visi_desc') }}</textarea>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach([1, 2, 3] as $m)
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Misi Strategis {{ $m }}</label>
                    <textarea name="settings[tentang_misi_{{ $m }}]" rows="3" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs">{{ $val('tentang_misi_'.$m) }}</textarea>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-[#365e3e] hover:bg-[#28462e] text-white font-extrabold text-sm shadow-lg transition">
                Simpan Konten Tentang WAnA
            </button>
        </div>
    </form>
    @endif

    <!-- =========================================================================
         TAB 4: EDIT INFO HALAMAN KONTAK
    ========================================================================= -->
    @if($activeTab === 'kontak_content')
    <form action="{{ route('admin.content.static.update') }}" method="POST" class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-5">
        @csrf
        <input type="hidden" name="tab" value="kontak_content">
        <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider border-b border-gray-100 pb-3">Informasi Kontak & Sekretariat</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Email Resmi</label>
                <input type="email" name="settings[kontak_email]" value="{{ $val('kontak_email') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp (Format 62...)</label>
                <input type="text" name="settings[kontak_whatsapp]" value="{{ $val('kontak_whatsapp') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Lokasi Sekretariat</label>
                <input type="text" name="settings[kontak_location]" value="{{ $val('kontak_location') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Keterangan Wilayah Kerja</label>
                <input type="text" name="settings[kontak_location_desc]" value="{{ $val('kontak_location_desc') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Username Instagram</label>
                <input type="text" name="settings[kontak_instagram]" value="{{ $val('kontak_instagram') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">URL Instagram</label>
                <input type="url" name="settings[kontak_instagram_url]" value="{{ $val('kontak_instagram_url') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-[#365e3e] hover:bg-[#28462e] text-white font-extrabold text-sm shadow-lg transition">
                Simpan Info Kontak
            </button>
        </div>
    </form>
    @endif

</div>
@endsection
