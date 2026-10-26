@extends('layouts.app')

@section('title', app()->getLocale() === 'en' ? 'Library & Publications - WAnA' : 'Perpustakaan & Dokumen - WAnA')

@section('content')

<!-- Page Hero Header (Clean WAnA aesthetic with white dominance & green #365e3e) -->
<div class="relative bg-white pt-32 pb-16 sm:pb-20 border-b border-gray-100 overflow-hidden">
    <!-- Subtle nature ambient background -->
    <div class="absolute inset-0 pointer-events-none opacity-[0.03]" style="background-image: url('{{ asset('images/gambar1.png') }}'); background-size: cover; background-position: center;"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center space-x-3 mb-4">
            <span class="h-[1.5px] w-8 bg-[#d97d25]"></span>
            <span class="text-[#d97d25] tracking-[0.25em] text-xs font-bold uppercase">
                {{ app()->getLocale() === 'en' ? 'Knowledge & Publications' : 'Pusat Publikasi & Pengetahuan' }}
            </span>
            <span class="h-[1.5px] w-8 bg-[#d97d25]"></span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-[#365e3e] tracking-tight leading-tight mb-4">
            {{ app()->getLocale() === 'en' ? 'WAnA Digital Library' : 'Perpustakaan & Dokumen WAnA' }}
        </h1>

        <p class="max-w-2xl mx-auto text-sm sm:text-base text-gray-600 font-light leading-relaxed">
            {{ app()->getLocale() === 'en'
                ? 'Official reports, conservation guides, scientific factsheets, and educational publications released by Warna Asri Untuk Alam.'
                : 'Arsip laporan tahunan, panduan konservasi lapangan, kajian ilmiah, dan dokumen resmi yang dirilis oleh gerakan Warna Asri Untuk Alam.' }}
        </p>

        <!-- Search input box in hero -->
        <div class="mt-8 max-w-xl mx-auto">
            <form method="GET" action="{{ route('public.perpustakaan') }}" class="relative flex items-center">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" 
                       name="q" 
                       value="{{ $search }}" 
                       placeholder="{{ app()->getLocale() === 'en' ? 'Search reports, guides, or keywords...' : 'Cari judul dokumen, panduan, atau kata kunci...' }}" 
                       class="w-full bg-white border-2 border-gray-200 rounded-full pl-12 pr-28 py-3.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#365e3e] shadow-md transition">
                <div class="absolute left-4 text-[#365e3e]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="absolute right-2 px-5 py-2 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white font-bold text-xs tracking-wider uppercase transition shadow">
                    {{ app()->getLocale() === 'en' ? 'Search' : 'Cari' }}
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Library Content Section -->
<section class="py-16 sm:py-20 bg-[#fafbfa] relative min-h-[600px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Category Filter & Counter Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10 pb-5 border-b border-gray-200">
            <!-- Filter Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('public.perpustakaan', array_filter(['q' => $search])) }}" 
                   class="px-4 py-2 rounded-full text-xs font-bold transition {{ empty($activeCategory) || $activeCategory === 'all' ? 'bg-[#365e3e] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                    {{ app()->getLocale() === 'en' ? 'All Publications' : 'Semua Dokumen' }}
                </a>

                @foreach($categories as $cat)
                    <a href="{{ route('public.perpustakaan', array_filter(['category' => $cat, 'q' => $search])) }}" 
                       class="px-4 py-2 rounded-full text-xs font-bold transition {{ $activeCategory === $cat ? 'bg-[#365e3e] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <!-- Total Results Counter -->
            <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                @if($search)
                    <span>Hasil pencarian: "<strong>{{ $search }}</strong>" • </span>
                @endif
                <span>{{ $documents->count() }} dokumen terverifikasi</span>
            </div>
        </div>

        <!-- Document Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            
            @forelse($documents as $doc)
                <div class="group bg-white border border-gray-200 rounded-2xl overflow-hidden flex flex-col justify-between hover:border-[#365e3e]/40 hover:shadow-xl transition-all duration-300">
                    
                    <div>
                        <!-- Cover Image with Aspect Ratio 3:4 -->
                        <div class="relative w-full h-56 bg-gray-100 overflow-hidden cursor-pointer" onclick="openDownloadModal({{ json_encode($doc) }})">
                            <img src="{{ $doc->cover }}" 
                                 alt="{{ $doc->title }}" 
                                 class="w-full h-full object-cover object-top transform group-hover:scale-105 transition-transform duration-500">
                            
                            <!-- Category Badge -->
                            <div class="absolute top-3 left-3 z-10">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-white/95 text-[#365e3e] shadow-sm backdrop-blur-sm border border-gray-100">
                                    {{ $doc->category }}
                                </span>
                            </div>

                            <!-- Year Badge -->
                            @if($doc->year)
                                <div class="absolute top-3 right-3 z-10">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#365e3e] text-white shadow-sm">
                                        {{ $doc->year }}
                                    </span>
                                </div>
                            @endif

                            <!-- Hover Overlay with Download Icon -->
                            <div class="absolute inset-0 bg-[#365e3e]/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <span class="w-12 h-12 rounded-full bg-white text-[#365e3e] flex items-center justify-center shadow-lg transform scale-75 group-hover:scale-100 transition-transform">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                </span>
                            </div>
                        </div>

                        <!-- Content Details -->
                        <div class="p-6">
                            <!-- Document Title -->
                            <h3 class="font-bold text-gray-900 text-base leading-snug mb-2 group-hover:text-[#365e3e] transition-colors cursor-pointer" onclick="openDownloadModal({{ json_encode($doc) }})">
                                {{ $doc->title }}
                            </h3>

                            <!-- Description -->
                            <p class="text-xs text-gray-500 font-light leading-relaxed mb-4 line-clamp-3">
                                {{ $doc->description ?: 'Dokumen publik resmi dirilis oleh gerakan Warna Asri Untuk Alam untuk mendukung konservasi berkelanjutan.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Card Footer: Metadata & Download Trigger -->
                    <div class="px-6 pb-6 pt-0">
                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-1.5 text-gray-400 font-mono text-[11px]">
                                <span class="font-bold text-[#d97d25]">{{ $doc->file_type ?: 'PDF' }}</span>
                                @if($doc->file_size)
                                    <span>•</span>
                                    <span>{{ $doc->file_size }}</span>
                                @endif
                            </div>

                            <!-- Trigger Download Modal -->
                            <button type="button" 
                                    onclick="openDownloadModal({{ json_encode($doc) }})" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#365e3e]/10 hover:bg-[#365e3e] text-[#365e3e] hover:text-white font-bold text-xs transition duration-200">
                                <span>Unduh</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </button>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-gray-200">
                    <div class="w-16 h-16 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-gray-800 mb-1">Tidak Ada Dokumen Ditemukan</h3>
                    <p class="text-xs text-gray-500 font-light max-w-sm mx-auto mb-4">
                        Tidak ada publikasi yang cocok dengan kriteria filter atau pencarian Anda.
                    </p>
                    <a href="{{ route('public.perpustakaan') }}" class="inline-block px-4 py-2 rounded-full bg-[#365e3e] text-white text-xs font-semibold hover:bg-[#28462e] transition">
                        Reset Pencarian
                    </a>
                </div>
            @endforelse

        </div>

        <!-- Research Collaboration Banner -->
        <div class="mt-20 p-8 sm:p-12 rounded-3xl bg-[#365e3e] text-white flex flex-col md:flex-row items-center justify-between gap-8 shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-white/5 pointer-events-none"></div>
            
            <div class="relative z-10 max-w-xl">
                <span class="text-xs font-bold text-[#d97d25] uppercase tracking-widest block mb-2">KOLABORASI PENGETAHUAN</span>
                <h4 class="text-2xl sm:text-3xl font-extrabold mb-3 leading-tight">Membutuhkan Data Riset Khusus atau Akses Arsip Penuh?</h4>
                <p class="text-white/85 text-sm font-light leading-relaxed">
                    WAnA terbuka untuk kolaborasi penelitian, penyediaan data lapangan, dan studi literatur bersama institusi akademis, peneliti independen, maupun organisasi konservasi.
                </p>
            </div>
            
            <div class="relative z-10 shrink-0">
                <a href="{{ route('public.kontak') }}" class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-white text-[#365e3e] hover:bg-gray-100 font-bold text-sm tracking-wide shadow-lg transition-transform hover:scale-105 active:scale-95">
                    <span>Hubungi Tim Riset WAnA</span>
                    <svg class="w-4 h-4 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

    </div>
</section>


<!-- =========================================================================
     DOWNLOAD MODAL: Input Email & Instan Access Tracking
     Pop-up elegan saat pengunjung klik unduh
========================================================================= -->
<div id="download-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden border border-gray-100 transform scale-95 transition-transform duration-300" id="modal-box">
        
        <!-- Modal Header -->
        <div class="p-6 bg-gradient-to-r from-[#365e3e] to-[#28462e] text-white relative">
            <button type="button" onclick="closeDownloadModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition" aria-label="Tutup Modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                    <svg class="w-5 h-5 text-[#d97d25]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-white/70 block">Akses Unduhan Dokumen</span>
                    <h3 class="text-base font-bold text-white line-clamp-1" id="modal-doc-title">Unduh Dokumen</h3>
                </div>
            </div>
        </div>

        <!-- Document Preview Snippet -->
        <div class="p-5 bg-[#fafbfa] border-b border-gray-100 flex items-center gap-4">
            <img id="modal-doc-cover" src="{{ asset('images/logo1.png') }}" alt="Cover" class="w-12 h-16 object-cover rounded shadow-sm border border-gray-200 shrink-0 bg-white">
            <div class="min-w-0 flex-grow">
                <span id="modal-doc-category" class="text-[10px] font-bold text-[#d97d25] uppercase tracking-wider block mb-0.5">Kategori</span>
                <p id="modal-doc-full-title" class="text-xs font-bold text-gray-800 line-clamp-2 leading-tight">Judul Dokumen Lengkap</p>
                <div class="text-[11px] text-gray-400 mt-1 flex items-center gap-2">
                    <span id="modal-doc-meta">PDF • 4.2 MB</span>
                </div>
            </div>
        </div>

        <!-- Form Step (Default) -->
        <div id="modal-form-step" class="p-6">
            <p class="text-xs text-gray-600 font-light leading-relaxed mb-5">
                Silakan masukkan alamat email Anda untuk menerima akses dokumen dan tautan unduhan resmi dari WAnA:
            </p>

            <form id="download-form" onsubmit="handleDownloadSubmit(event)" class="space-y-4">
                @csrf
                <input type="hidden" id="modal-doc-id" name="document_id" value="">

                <!-- Email Input (Required) -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Alamat Email Anda <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="email" 
                               id="modal-email" 
                               name="email" 
                               required 
                               placeholder="nama@email.com" 
                               class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#365e3e] focus:bg-white transition">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                    </div>
                </div>

                <!-- Name Input (Optional) -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap <span class="text-gray-400 font-light text-[10px]">(Opsional)</span>
                    </label>
                    <input type="text" 
                           id="modal-name" 
                           name="name" 
                           placeholder="Nama Anda" 
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#365e3e] focus:bg-white transition">
                </div>

                <!-- Institution Input (Optional) -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Institusi / Komunitas <span class="text-gray-400 font-light text-[10px]">(Opsional)</span>
                    </label>
                    <input type="text" 
                           id="modal-institution" 
                           name="institution" 
                           placeholder="Universitas, LSM, Komunitas, dll." 
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#365e3e] focus:bg-white transition">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            id="modal-submit-btn" 
                            class="w-full py-3 px-6 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white font-bold text-sm tracking-wide shadow-lg transition-all duration-200 flex items-center justify-center gap-2 group">
                        <span id="submit-text">Dapatkan Tautan Unduhan</span>
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        <span id="submit-spinner" class="hidden">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        </span>
                    </button>
                </div>

                <p class="text-[11px] text-gray-400 text-center font-light leading-tight pt-1">
                    WAnA menjaga privasi Anda. Data Anda tersimpan secara aman untuk verifikasi dan pembaruan berkala publikasi kami.
                </p>
            </form>
        </div>

        <!-- Success Step (Displayed after email submitted) -->
        <div id="modal-success-step" class="p-6 text-center space-y-4 hidden">
            <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto border-2 border-emerald-200">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>

            <div>
                <h4 class="text-lg font-extrabold text-[#365e3e] mb-1">Tautan Unduhan Siap!</h4>
                <p class="text-xs text-gray-600 font-light leading-relaxed max-w-xs mx-auto">
                    Terima kasih telah bergabung dalam gerakan pengetahuan WAnA. Dokumen sedang dibuka, atau Anda dapat mengunduhnya langsung melalui tombol di bawah:
                </p>
            </div>

            <div class="pt-2">
                <a id="modal-direct-download-btn" 
                   href="#" 
                   target="_blank" 
                   class="inline-flex items-center justify-center gap-2 w-full py-3.5 px-6 rounded-full bg-[#365e3e] hover:bg-[#28462e] text-white font-bold text-sm tracking-wide shadow-xl transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Buka / Unduh Dokumen Sekarang</span>
                </a>
            </div>

            <div class="pt-2 border-t border-gray-100">
                <button type="button" onclick="closeDownloadModal()" class="text-xs text-gray-400 hover:text-gray-600 underline">
                    Tutup Jendela Ini
                </button>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    let activeDocument = null;

    function openDownloadModal(doc) {
        activeDocument = doc;
        
        document.getElementById('modal-doc-id').value = doc.id;
        document.getElementById('modal-doc-title').textContent = doc.title_id;
        document.getElementById('modal-doc-full-title').textContent = doc.title_id;
        document.getElementById('modal-doc-category').textContent = doc.category || 'Publikasi Resmi';
        document.getElementById('modal-doc-meta').textContent = (doc.file_type || 'PDF') + ' • ' + (doc.file_size || 'Dokumen Digital');
        
        const coverEl = document.getElementById('modal-doc-cover');
        if (doc.cover_image) {
            coverEl.src = doc.cover_image.startsWith('http') ? doc.cover_image : (doc.cover_image.startsWith('/') ? doc.cover_image : '/' + doc.cover_image);
        } else {
            coverEl.src = '{{ asset("images/logo1.png") }}';
        }

        // Reset steps
        document.getElementById('modal-form-step').classList.remove('hidden');
        document.getElementById('modal-success-step').classList.add('hidden');
        document.getElementById('modal-email').value = '';
        
        // Show modal
        const modal = document.getElementById('download-modal');
        const box = document.getElementById('modal-box');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            box.classList.remove('scale-95');
            box.classList.add('scale-100');
            document.getElementById('modal-email').focus();
        }, 10);
    }

    function closeDownloadModal() {
        const modal = document.getElementById('download-modal');
        const box = document.getElementById('modal-box');
        modal.classList.add('opacity-0');
        box.classList.remove('scale-100');
        box.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // Close on backdrop click or ESC
    document.getElementById('download-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDownloadModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDownloadModal();
        }
    });

    // Handle AJAX Email Submission
    function handleDownloadSubmit(e) {
        e.preventDefault();
        if (!activeDocument) return;

        const email = document.getElementById('modal-email').value;
        const name = document.getElementById('modal-name').value;
        const institution = document.getElementById('modal-institution').value;
        const token = document.querySelector('input[name="_token"]').value;

        const submitBtn = document.getElementById('modal-submit-btn');
        const submitText = document.getElementById('submit-text');
        const submitSpinner = document.getElementById('submit-spinner');

        submitBtn.disabled = true;
        submitText.textContent = 'Memproses Tautan...';
        submitSpinner.classList.remove('hidden');

        fetch(`/perpustakaan/download/${activeDocument.id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                email: email,
                name: name,
                institution: institution
            })
        })
        .then(response => response.json())
        .then(data => {
            submitBtn.disabled = false;
            submitText.textContent = 'Dapatkan Tautan Unduhan';
            submitSpinner.classList.add('hidden');

            if (data.success) {
                // Switch to success step
                document.getElementById('modal-form-step').classList.add('hidden');
                document.getElementById('modal-success-step').classList.remove('hidden');

                const directBtn = document.getElementById('modal-direct-download-btn');
                directBtn.href = data.download_url;

                // Auto open in new tab
                try {
                    window.open(data.download_url, '_blank');
                } catch(err) {
                    console.log('Popup blocked, click manual button instead');
                }
            } else {
                alert(data.message || 'Terjadi kesalahan saat memproses tautan unduhan.');
            }
        })
        .catch(error => {
            submitBtn.disabled = false;
            submitText.textContent = 'Dapatkan Tautan Unduhan';
            submitSpinner.classList.add('hidden');
            console.error('Error:', error);
            alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
        });
    }
</script>
@endpush
