@extends('admin.layout')

@section('page_title', 'Kelola Slider Banner Beranda')

@section('content')
<div class="space-y-8">
    
    <!-- =========================================================================
         PAGE HEADER & STATS
    ========================================================================= -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#365e3e]/10 text-[#365e3e] text-xs font-bold uppercase tracking-wider mb-2">
                <svg class="w-3.5 h-3.5 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Hero Section Beranda</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-[#365e3e] tracking-tight">
                Atur Foto, Teks & Tombol Slider Banner
            </h2>
            <p class="text-xs sm:text-sm text-gray-500 font-light mt-1 max-w-2xl leading-relaxed">
                Kelola slide visual yang tampil di bagian paling atas website WAnA. Pengelola dapat bebas mengganti foto, mengubah narasi judul, teks tombol ajakan, dan urutan tampil.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <div class="px-4 py-2.5 rounded-2xl bg-gray-50 border border-gray-200 text-center">
                <span class="text-[10px] uppercase font-bold text-gray-400 block tracking-wider">Total Slide</span>
                <span class="text-base font-extrabold text-[#365e3e]">{{ $sliders->count() }}</span>
            </div>
            <div class="px-4 py-2.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-center">
                <span class="text-[10px] uppercase font-bold text-emerald-600 block tracking-wider">Aktif Tayang</span>
                <span class="text-base font-extrabold text-emerald-700">{{ $sliders->where('is_active', true)->count() }}</span>
            </div>
            <a href="#form-section" onclick="resetSliderForm()" class="px-5 py-3 rounded-2xl bg-[#365e3e] text-white hover:bg-[#28462e] transition text-xs font-bold shadow-md shadow-[#365e3e]/20 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Slide</span>
            </a>
        </div>
    </div>


    <!-- =========================================================================
         MAIN GRID: DAFTAR SLIDE (VISUAL CARDS) + FORM EDITOR
    ========================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Visual Slide Cards List (7 Cols) -->
        <div class="lg:col-span-7 space-y-5">
            <div class="flex items-center justify-between px-2">
                <h3 class="text-xs font-bold text-[#365e3e] uppercase tracking-wider flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Daftar Slide Banner Aktif & Urutan</span>
                </h3>
                <span class="text-xs text-gray-400 font-light">Urutan 1 tampil paling awal</span>
            </div>

            @forelse($sliders as $item)
                <div class="bg-white rounded-3xl border {{ $item->is_active ? 'border-gray-200' : 'border-gray-200/60 opacity-75' }} overflow-hidden shadow-sm hover:shadow-md transition duration-200 group">
                    
                    <!-- 16:9 Banner Image Preview with Live Text Simulation -->
                    <div class="relative w-full aspect-[16/8] sm:aspect-[16/7] overflow-hidden bg-gray-900">
                        <img src="{{ $item->image }}" alt="{{ $item->title_id }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90">
                        
                        <!-- Gradient Overlay (Simulation of Real Site) -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-black/20 flex flex-col justify-between p-5 sm:p-6 text-white pointer-events-none">
                            
                            <!-- Top Badge in Preview -->
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/20 backdrop-blur-md text-white border border-white/20">
                                    Urutan ke-{{ $item->order }}
                                </span>
                                
                                @if($item->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/90 text-white backdrop-blur-md flex items-center gap-1.5 shadow">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                        <span>Aktif Tayang</span>
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-gray-600/90 text-white backdrop-blur-md shadow">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                            <!-- Bottom Content in Preview -->
                            <div class="max-w-xl">
                                <h4 class="text-sm sm:text-base font-black leading-tight text-white mb-1.5 drop-shadow">
                                    {{ $item->title_id }}
                                </h4>
                                @if($item->subtitle_id)
                                    <p class="text-xs text-white/85 line-clamp-2 font-light leading-relaxed drop-shadow mb-3">
                                        {{ $item->subtitle_id }}
                                    </p>
                                @endif
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#d97d25] text-white text-[11px] font-bold shadow-sm">
                                    <span>{{ $item->button_text_id ?: 'Aksi WAnA' }}</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Slide Details & Action Toolbar -->
                    <div class="p-5 bg-white border-t border-gray-100 flex flex-wrap items-center justify-between gap-4">
                        
                        <!-- Metadata details -->
                        <div class="space-y-1">
                            @if($item->title_en)
                                <div class="text-xs text-gray-500 italic font-light flex items-center gap-1.5">
                                    <span class="text-[9px] uppercase px-1.5 py-0.5 rounded bg-gray-100 font-bold not-italic">EN</span>
                                    <span>{{ $item->title_en }}</span>
                                </div>
                            @endif
                            <div class="text-[11px] text-gray-400 font-mono flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                <span>Target Tombol: <strong class="text-gray-700">{{ $item->button_url ?: '#dukung' }}</strong></span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2">
                            
                            <!-- Toggle Active/Nonactive Button -->
                            <a href="{{ route('admin.sliders.toggle', $item->id) }}" 
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold transition {{ $item->is_active ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}"
                               title="{{ $item->is_active ? 'Sembunyikan dari Beranda' : 'Aktifkan di Beranda' }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                <span>{{ $item->is_active ? 'Sembunyikan' : 'Aktifkan' }}</span>
                            </a>

                            <!-- Edit Button -->
                            <button type="button" 
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#365e3e]/10 text-[#365e3e] hover:bg-[#365e3e] hover:text-white transition edit-btn cursor-pointer"
                                    data-id="{{ $item->id }}"
                                    data-title-id="{{ $item->title_id }}"
                                    data-title-en="{{ $item->title_en }}"
                                    data-subtitle-id="{{ $item->subtitle_id }}"
                                    data-subtitle-en="{{ $item->subtitle_en }}"
                                    data-button-text-id="{{ $item->button_text_id }}"
                                    data-button-text-en="{{ $item->button_text_en }}"
                                    data-button-url="{{ $item->button_url }}"
                                    data-order="{{ $item->order }}"
                                    data-is-active="{{ $item->is_active ? 1 : 0 }}"
                                    data-image="{{ $item->image }}"
                                    data-action="{{ route('admin.sliders.update', $item->id) }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span>Ubah</span>
                            </button>

                            <!-- Delete Button -->
                            <a href="{{ route('admin.sliders.delete', $item->id) }}" 
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold text-red-600 bg-red-50 hover:bg-red-600 hover:text-white transition" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus slide banner ini?')">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Hapus</span>
                            </a>
                        </div>

                    </div>

                </div>
            @empty
                <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center">
                    <div class="w-16 h-16 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-gray-700 mb-1">Belum Ada Slide Banner</h4>
                    <p class="text-xs text-gray-400 font-light max-w-sm mx-auto mb-4">
                        Silakan tambahkan slide banner pertama Anda menggunakan form editor di sebelah kanan.
                    </p>
                </div>
            @endforelse

        </div>


        <!-- Right Column: Interactive Add/Edit Form (5 Cols) -->
        <div class="lg:col-span-5" id="form-section">
            <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm sticky top-24">
                
                <!-- Form Header -->
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-100">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#d97d25] block" id="form-badge">FORM EDITOR</span>
                        <h3 class="text-base font-bold text-[#365e3e]" id="form-title">Tambah Slide Banner Baru</h3>
                    </div>
                    <button type="button" id="reset-btn" onclick="resetSliderForm()" class="hidden px-3 py-1 rounded-full text-xs font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 transition">
                        Batal Ubah
                    </button>
                </div>

                <form action="{{ route('admin.sliders.store') }}" method="POST" id="slider-form" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">

                    <!-- ==============================================
                         BAGIAN 1: FOTO LATAR SLIDER
                    ============================================== -->
                    <div class="p-4 rounded-2xl bg-[#fafbfa] border border-gray-200 space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-[#365e3e] uppercase tracking-wider">
                                Foto Latar Slide <span class="text-red-500">*</span>
                            </label>
                            <span class="text-[10px] text-gray-400 font-light">Rasio 16:9 / Landscape</span>
                        </div>

                        <!-- Live Preview Box -->
                        <div id="image-preview-container" class="relative w-full aspect-[16/9] rounded-xl overflow-hidden border border-gray-200 bg-gray-100 shadow-inner">
                            <img id="image-preview" src="{{ asset('images/gambar1.png') }}" alt="Preview" class="w-full h-full object-cover">
                            <div class="absolute bottom-2 right-2 bg-black/60 backdrop-blur-sm text-white px-2 py-0.5 rounded text-[10px] font-medium" id="preview-tag">
                                Pratinjau Foto
                            </div>
                        </div>

                        <!-- Upload File Input -->
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">
                                Unggah File dari Komputer:
                            </label>
                            <input type="file" 
                                   name="image" 
                                   id="image-file" 
                                   accept="image/*"
                                   onchange="previewUploadedImage(this)"
                                   class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#365e3e]/10 file:text-[#365e3e] hover:file:bg-[#365e3e]/20 transition">
                        </div>

                        <!-- Or Quick Choose from Available Field Photos -->
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-600 mb-1.5">
                                Atau Pilih Foto Lapangan yang Tersedia:
                            </label>
                            <div class="grid grid-cols-4 gap-2">
                                <button type="button" onclick="selectQuickPhoto('/images/gambar1.png')" class="rounded-lg overflow-hidden border-2 border-transparent hover:border-[#365e3e] focus:border-[#365e3e] transition aspect-video bg-gray-200" title="Foto Lanskap Alam WAnA">
                                    <img src="{{ asset('images/gambar1.png') }}" class="w-full h-full object-cover">
                                </button>
                                <button type="button" onclick="selectQuickPhoto('/storage/uploads/agRxC9PGadij7bpr11zYHHnr1uxjgnew26stwZsA.jpg')" class="rounded-lg overflow-hidden border-2 border-transparent hover:border-[#365e3e] focus:border-[#365e3e] transition aspect-video bg-gray-200" title="Aksi Mangrove & Relawan">
                                    <img src="/storage/uploads/agRxC9PGadij7bpr11zYHHnr1uxjgnew26stwZsA.jpg" class="w-full h-full object-cover">
                                </button>
                                <button type="button" onclick="selectQuickPhoto('/storage/uploads/Eu1V0EulxLD1SdRBt8MfIrPvfH6wpa8Maxh7Yuci.jpg')" class="rounded-lg overflow-hidden border-2 border-transparent hover:border-[#365e3e] focus:border-[#365e3e] transition aspect-video bg-gray-200" title="Pemberdayaan Komunitas">
                                    <img src="/storage/uploads/Eu1V0EulxLD1SdRBt8MfIrPvfH6wpa8Maxh7Yuci.jpg" class="w-full h-full object-cover">
                                </button>
                                <button type="button" onclick="selectQuickPhoto('/storage/uploads/fcd2cHeQbLOUSrxhzGgKfzxipeo7oRR8W30XxwQc.jpg')" class="rounded-lg overflow-hidden border-2 border-transparent hover:border-[#365e3e] focus:border-[#365e3e] transition aspect-video bg-gray-200" title="Aksi Pembibitan Lapangan">
                                    <img src="/storage/uploads/fcd2cHeQbLOUSrxhzGgKfzxipeo7oRR8W30XxwQc.jpg" class="w-full h-full object-cover">
                                </button>
                            </div>
                            <input type="hidden" name="image_url" id="image-url" value="">
                        </div>
                    </div>

                    <!-- ==============================================
                         BAGIAN 2: TEKS UTAMA SLIDER
                    ============================================== -->
                    <div class="space-y-4">
                        <!-- Judul Slide ID -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Judul Slide (Bahasa Indonesia) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="title_id" 
                                   id="title_id" 
                                   required 
                                   placeholder="Contoh: GOTONG ROYONG UNTUK INOVASI BASIS ALAM" 
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#365e3e] focus:bg-white transition">
                        </div>

                        <!-- Judul Slide EN -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Judul Slide (English - Opsional)
                            </label>
                            <input type="text" 
                                   name="title_en" 
                                   id="title_en" 
                                   placeholder="Contoh: COLLABORATION FOR NATURE-BASED INNOVATION" 
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#365e3e] focus:bg-white transition">
                        </div>

                        <!-- Subtitle / Deskripsi ID -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Narasi / Deskripsi Singkat (Bahasa Indonesia)
                            </label>
                            <textarea name="subtitle_id" 
                                      id="subtitle_id" 
                                      rows="3" 
                                      placeholder="Tuliskan 1-2 kalimat narasi inspiratif yang menjelaskan aksi ini..." 
                                      class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#365e3e] focus:bg-white transition"></textarea>
                        </div>

                        <!-- Subtitle / Deskripsi EN -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Narasi / Deskripsi Singkat (English - Opsional)
                            </label>
                            <textarea name="subtitle_en" 
                                      id="subtitle_en" 
                                      rows="2" 
                                      placeholder="Short narrative summary in English..." 
                                      class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#365e3e] focus:bg-white transition"></textarea>
                        </div>
                    </div>

                    <!-- ==============================================
                         BAGIAN 3: TOMBOL CALL TO ACTION (CTA)
                    ============================================== -->
                    <div class="p-4 rounded-2xl bg-[#fafbfa] border border-gray-200 space-y-4">
                        <span class="block text-xs font-bold text-[#365e3e] uppercase tracking-wider">
                            Pengaturan Tombol Ajakan (CTA)
                        </span>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Teks Tombol ID -->
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Teks Tombol (ID)</label>
                                <input type="text" 
                                       name="button_text_id" 
                                       id="button_text_id" 
                                       placeholder="Bergabung Sekarang" 
                                       class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-800 focus:outline-none focus:border-[#365e3e] transition">
                            </div>

                            <!-- Teks Tombol EN -->
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Teks Tombol (EN)</label>
                                <input type="text" 
                                       name="button_text_en" 
                                       id="button_text_en" 
                                       placeholder="Join Us Now" 
                                       class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-800 focus:outline-none focus:border-[#365e3e] transition">
                            </div>
                        </div>

                        <!-- URL Tombol with Quick Pickers -->
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">
                                Tautan Tujuan Tombol:
                            </label>
                            <input type="text" 
                                   name="button_url" 
                                   id="button_url" 
                                   placeholder="#dukung atau /program" 
                                   class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs text-gray-800 focus:outline-none focus:border-[#365e3e] transition mb-2">
                            
                            <!-- Quick Link Suggestions -->
                            <div class="flex items-center gap-1.5 flex-wrap text-[10px]">
                                <span class="text-gray-400">Pilihan cepat:</span>
                                <button type="button" onclick="setButtonUrl('#dukung')" class="px-2 py-0.5 rounded bg-gray-200 hover:bg-[#365e3e] hover:text-white transition font-medium">#dukung</button>
                                <button type="button" onclick="setButtonUrl('/program')" class="px-2 py-0.5 rounded bg-gray-200 hover:bg-[#365e3e] hover:text-white transition font-medium">/program</button>
                                <button type="button" onclick="setButtonUrl('/perpustakaan')" class="px-2 py-0.5 rounded bg-gray-200 hover:bg-[#365e3e] hover:text-white transition font-medium">/perpustakaan</button>
                                <button type="button" onclick="setButtonUrl('/tentang')" class="px-2 py-0.5 rounded bg-gray-200 hover:bg-[#365e3e] hover:text-white transition font-medium">/tentang</button>
                                <button type="button" onclick="setButtonUrl('/kontak')" class="px-2 py-0.5 rounded bg-gray-200 hover:bg-[#365e3e] hover:text-white transition font-medium">/kontak</button>
                            </div>
                        </div>
                    </div>

                    <!-- ==============================================
                         BAGIAN 4: URUTAN & STATUS
                    ============================================== -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Order -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Urutan Tampil
                            </label>
                            <input type="number" 
                                   name="order" 
                                   id="order" 
                                   value="1" 
                                   min="0"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold text-gray-800 focus:outline-none focus:border-[#365e3e] focus:bg-white transition">
                        </div>

                        <!-- Status Aktif -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                Status Tayang
                            </label>
                            <select name="is_active" 
                                    id="is_active" 
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm font-bold text-gray-800 focus:outline-none focus:border-[#365e3e] focus:bg-white transition">
                                <option value="1">Aktif (Tampil)</option>
                                <option value="0">Nonaktif (Simpan)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3">
                        <button type="submit" 
                                id="submit-btn" 
                                class="w-full py-3.5 px-6 rounded-2xl bg-[#365e3e] text-white font-extrabold text-sm hover:bg-[#28462e] transition shadow-lg shadow-[#365e3e]/20 flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span id="submit-btn-text">Simpan Slide Banner</span>
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    const form = document.getElementById('slider-form');
    const formTitle = document.getElementById('form-title');
    const formBadge = document.getElementById('form-badge');
    const formMethod = document.getElementById('form-method');
    const resetBtn = document.getElementById('reset-btn');
    const submitBtnText = document.getElementById('submit-btn-text');
    const imagePreview = document.getElementById('image-preview');
    const imageUrlInput = document.getElementById('image-url');
    const imageFileInput = document.getElementById('image-file');

    const originalAction = form.action;

    // Handle Edit Click
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            form.action = this.dataset.action;
            formMethod.value = 'POST';
            
            formTitle.textContent = 'Ubah Slide #' + this.dataset.order;
            formBadge.textContent = 'MODE EDIT KONTEN';
            submitBtnText.textContent = 'Perbarui Slide Banner';
            resetBtn.classList.remove('hidden');

            document.getElementById('title_id').value = this.dataset.titleId;
            document.getElementById('title_en').value = this.dataset.titleEn || '';
            document.getElementById('subtitle_id').value = this.dataset.subtitleId || '';
            document.getElementById('subtitle_en').value = this.dataset.subtitleEn || '';
            document.getElementById('button_text_id').value = this.dataset.buttonTextId || '';
            document.getElementById('button_text_en').value = this.dataset.buttonTextEn || '';
            document.getElementById('button_url').value = this.dataset.buttonUrl || '';
            document.getElementById('order').value = this.dataset.order;
            document.getElementById('is_active').value = this.dataset.isActive;

            if (this.dataset.image) {
                imagePreview.src = this.dataset.image;
                imageUrlInput.value = this.dataset.image;
            }

            document.getElementById('form-section').scrollIntoView({ behavior: 'smooth' });
        });
    });

    // Reset Form
    function resetSliderForm() {
        form.action = originalAction;
        form.reset();
        formMethod.value = 'POST';
        formTitle.textContent = 'Tambah Slide Banner Baru';
        formBadge.textContent = 'FORM EDITOR';
        submitBtnText.textContent = 'Simpan Slide Banner';
        resetBtn.classList.add('hidden');
        imagePreview.src = "{{ asset('images/gambar1.png') }}";
        imageUrlInput.value = '';
    }

    // Quick Photo Select
    function selectQuickPhoto(url) {
        imagePreview.src = url;
        imageUrlInput.value = url;
        imageFileInput.value = ''; // clear file
    }

    // Preview File Uploaded
    function previewUploadedImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imageUrlInput.value = ''; // prioritize uploaded file
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Set Button Link Quick
    function setButtonUrl(url) {
        document.getElementById('button_url').value = url;
    }
</script>
@endpush
@endsection
