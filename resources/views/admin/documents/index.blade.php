@extends('admin.layout')

@section('page_title', 'Kelola Dokumen & Perpustakaan Digital')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
    <div>
        <h2 class="text-base font-bold text-[#365e3e]">Perpustakaan & Dokumen Publik</h2>
        <p class="text-xs text-gray-500 font-light mt-0.5">
            Kelola publikasi resmi, laporan dampak, buku panduan, dan tautan unduhan untuk pengunjung.
        </p>
    </div>
    <a href="{{ route('admin.documents.downloads') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#365e3e] hover:bg-[#28462e] text-white text-xs font-semibold shadow-sm transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span>Lihat Tracking Unduhan (Log)</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Table List -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Daftar Dokumen Pustaka</h3>
                <p class="text-xs text-gray-500 font-light mt-0.5">Dokumen yang tampil di halaman <a href="{{ route('public.perpustakaan') }}" target="_blank" class="text-[#365e3e] underline font-medium">/perpustakaan</a>.</p>
            </div>
            <span class="text-xs font-light text-gray-500">Total {{ $documents->count() }} dokumen</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sampul</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul & Kategori</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tautan Dokumen</th>
                        <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Unduhan</th>
                        <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($documents as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <!-- Cover -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <img src="{{ $item->cover }}" alt="{{ $item->title_id }}" class="w-14 h-18 object-cover rounded-lg border border-gray-200 shadow-sm bg-gray-100">
                            </td>

                            <!-- Title & Category -->
                            <td class="px-5 py-4 max-w-xs">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#d97d25]/10 text-[#d97d25] mb-1">
                                    {{ $item->category }}
                                </span>
                                <div class="text-sm text-gray-900 font-bold leading-snug">{{ $item->title_id }}</div>
                                @if($item->title_en)
                                    <div class="text-xs text-gray-500 italic mt-0.5 font-light">{{ $item->title_en }}</div>
                                @endif
                                <div class="flex items-center gap-2 text-[11px] text-gray-400 mt-1.5 font-light">
                                    <span>{{ $item->year ?: '-' }}</span>
                                    <span>•</span>
                                    <span>{{ $item->file_type ?: 'PDF' }} ({{ $item->file_size ?: '-' }})</span>
                                </div>
                            </td>

                            <!-- File URL -->
                            <td class="px-5 py-4 max-w-[200px] text-xs">
                                <a href="{{ $item->file_url }}" target="_blank" class="text-[#365e3e] hover:underline font-mono truncate block flex items-center gap-1" title="{{ $item->file_url }}">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <span class="truncate">{{ $item->file_url }}</span>
                                </a>
                            </td>

                            <!-- Downloads Count -->
                            <td class="px-5 py-4 whitespace-nowrap text-center">
                                <a href="{{ route('admin.documents.downloads', ['document_id' => $item->id]) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs border border-emerald-200 transition" title="Lihat siapa saja yang mengunduh dokumen ini">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>{{ $item->download_count }}x</span>
                                </a>
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4 whitespace-nowrap text-center text-xs">
                                @if($item->is_active)
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-medium">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-medium">Nonaktif</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 whitespace-nowrap text-right text-xs font-medium space-x-2">
                                <button type="button" 
                                        class="text-orange_wana hover:text-orange_wana/80 transition edit-btn font-semibold"
                                        data-id="{{ $item->id }}"
                                        data-title-id="{{ $item->title_id }}"
                                        data-title-en="{{ $item->title_en }}"
                                        data-category="{{ $item->category }}"
                                        data-file-url="{{ $item->file_url }}"
                                        data-description-id="{{ $item->description_id }}"
                                        data-description-en="{{ $item->description_en }}"
                                        data-file-size="{{ $item->file_size }}"
                                        data-file-type="{{ $item->file_type }}"
                                        data-year="{{ $item->year }}"
                                        data-order="{{ $item->order }}"
                                        data-is-active="{{ $item->is_active ? 1 : 0 }}"
                                        data-cover="{{ $item->cover }}"
                                        data-action="{{ route('admin.documents.update', $item->id) }}">
                                    Ubah
                                </button>
                                <a href="{{ route('admin.documents.delete', $item->id) }}" 
                                   class="text-red-600 hover:text-red-800 transition font-semibold" 
                                   onclick="return confirm('Hapus dokumen ini beserta riwayat tracking unduhannya?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400 font-light">
                                Belum ada dokumen pustaka. Silakan tambahkan melalui formulir di samping.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
        <div class="flex items-center justify-between mb-6 pb-3 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800" id="form-title">Tambah Dokumen Baru</h3>
            <button type="button" id="reset-btn" class="hidden text-xs text-gray-500 hover:text-gray-700 underline">Batal Ubah</button>
        </div>
        
        <form action="{{ route('admin.documents.store') }}" method="POST" id="document-form" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <!-- Title ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Judul Dokumen (ID) *</label>
                <input type="text" name="title_id" id="title_id" required placeholder="Contoh: WAnA Annual Impact Report 2026" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition">
            </div>

            <!-- Title EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Judul Dokumen (EN)</label>
                <input type="text" name="title_en" id="title_en" placeholder="Example: WAnA Annual Impact Report 2026" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- Category -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Kategori *</label>
                    <select name="category" id="category" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition">
                        <option value="Laporan Resmi">Laporan Resmi</option>
                        <option value="Panduan Teknis">Panduan Teknis</option>
                        <option value="Kajian & Lembar Fakta">Kajian & Lembar Fakta</option>
                        <option value="Katalog Bibit & Satwa">Katalog Bibit & Satwa</option>
                        <option value="Publikasi Riset">Publikasi Riset</option>
                        <option value="Materi Edukasi">Materi Edukasi</option>
                    </select>
                </div>

                <!-- Year -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Tahun Terbit</label>
                    <input type="text" name="year" id="year" value="{{ date('Y') }}" placeholder="2026" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition">
                </div>
            </div>

            <!-- Cover Image Upload -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Sampul / Cover Dokumen (Rasio 3:4 atau A4)</label>
                <input type="file" name="cover_image" id="cover_image" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#365e3e]/10 file:text-[#365e3e] hover:file:bg-[#365e3e]/20">
                <div id="cover-preview" class="hidden mt-2 flex items-center gap-3">
                    <img id="current-cover" src="" alt="Preview" class="h-16 w-12 object-cover rounded border border-gray-200">
                    <span class="text-[11px] text-gray-500">Sampul saat ini</span>
                </div>
            </div>

            <!-- Download Link / Tautan -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Tautan Unduhan (Google Drive / Cloud Link)</label>
                <input type="url" name="file_url" id="file_url" placeholder="https://drive.google.com/file/d/..." class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition">
                <p class="text-[11px] text-gray-400 mt-1 font-light">Masukkan link Google Drive, Dropbox, atau link download PDF dokumen Anda.</p>
            </div>

            <!-- OR Upload File Directly -->
            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Atau Unggah Berkas Langsung (Maks 50MB):</label>
                <input type="file" name="file_upload" id="file_upload" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- File Size -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Ukuran File</label>
                    <input type="text" name="file_size" id="file_size" placeholder="e.g. 4.2 MB" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition">
                </div>

                <!-- File Type -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Format File</label>
                    <input type="text" name="file_type" id="file_type" value="PDF" placeholder="PDF" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition">
                </div>
            </div>

            <!-- Description ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Deskripsi Singkat (ID)</label>
                <textarea name="description_id" id="description_id" rows="3" placeholder="Ringkasan isi dokumen untuk pembaca..." class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition"></textarea>
            </div>

            <!-- Description EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Deskripsi Singkat (EN)</label>
                <textarea name="description_en" id="description_en" rows="2" placeholder="Brief document summary for English readers..." class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 items-center pt-2">
                <!-- Order -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Urutan Tampil</label>
                    <input type="number" name="order" id="order" value="0" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#365e3e] transition">
                </div>

                <!-- Is Active -->
                <div class="pt-5 flex items-center">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#365e3e]"></div>
                        <span class="ml-2 text-xs font-semibold text-gray-700">Tampilkan ke Publik</span>
                    </label>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" id="submit-btn" class="w-full py-2.5 px-4 bg-[#365e3e] hover:bg-[#28462e] text-white font-semibold text-sm rounded-lg shadow-md transition duration-150">
                    Simpan Dokumen
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.edit-btn');
        const form = document.getElementById('document-form');
        const formTitle = document.getElementById('form-title');
        const formMethod = document.getElementById('form-method');
        const resetBtn = document.getElementById('reset-btn');
        const submitBtn = document.getElementById('submit-btn');

        const titleIdInput = document.getElementById('title_id');
        const titleEnInput = document.getElementById('title_en');
        const categoryInput = document.getElementById('category');
        const fileUrlInput = document.getElementById('file_url');
        const descriptionIdInput = document.getElementById('description_id');
        const descriptionEnInput = document.getElementById('description_en');
        const fileSizeInput = document.getElementById('file_size');
        const fileTypeInput = document.getElementById('file_type');
        const yearInput = document.getElementById('year');
        const orderInput = document.getElementById('order');
        const isActiveInput = document.getElementById('is_active');

        const coverPreview = document.getElementById('cover-preview');
        const currentCover = document.getElementById('current-cover');

        editButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const action = this.dataset.action;
                form.action = action;
                formMethod.value = 'POST';

                titleIdInput.value = this.dataset.titleId || '';
                titleEnInput.value = this.dataset.titleEn || '';
                categoryInput.value = this.dataset.category || 'Laporan Resmi';
                fileUrlInput.value = this.dataset.fileUrl || '';
                descriptionIdInput.value = this.dataset.descriptionId || '';
                descriptionEnInput.value = this.dataset.descriptionEn || '';
                fileSizeInput.value = this.dataset.fileSize || '';
                fileTypeInput.value = this.dataset.fileType || 'PDF';
                yearInput.value = this.dataset.year || '{{ date('Y') }}';
                orderInput.value = this.dataset.order || 0;
                isActiveInput.checked = this.dataset.isActive === '1';

                if (this.dataset.cover) {
                    currentCover.src = this.dataset.cover;
                    coverPreview.classList.remove('hidden');
                } else {
                    coverPreview.classList.add('hidden');
                }

                formTitle.textContent = 'Ubah Dokumen';
                submitBtn.textContent = 'Perbarui Dokumen';
                resetBtn.classList.remove('hidden');

                window.scrollTo({ top: form.offsetTop - 50, behavior: 'smooth' });
            });
        });

        resetBtn.addEventListener('click', function () {
            form.action = "{{ route('admin.documents.store') }}";
            formMethod.value = 'POST';
            form.reset();

            coverPreview.classList.add('hidden');
            formTitle.textContent = 'Tambah Dokumen Baru';
            submitBtn.textContent = 'Simpan Dokumen';
            resetBtn.classList.add('hidden');
        });
    });
</script>
@endsection
