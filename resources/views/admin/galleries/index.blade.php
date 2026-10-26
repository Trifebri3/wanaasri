@extends('admin.layout')

@section('page_title', 'Kelola Album & Galeri Foto Kegiatan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Grid List Albums -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gray-50/50">
            <div>
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Daftar Album Foto Kegiatan</h2>
                <p class="text-xs text-gray-500 font-light mt-0.5">Setiap album berisi rangkaian foto dokumentasi aksi ("bisa berjalan" sebagai slider/carousel)</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                {{ $galleries->count() }} Album Terdaftar
            </span>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            @forelse($galleries as $item)
                <div class="border border-gray-200 rounded-xl overflow-hidden flex flex-col group hover:shadow-lg transition duration-300">
                    <div class="relative h-44 bg-gray-900 overflow-hidden">
                        <img src="{{ $item->image }}" alt="Cover Album" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        
                        <!-- Badges -->
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
                            <span class="bg-[#d97d25] text-white px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider shadow">
                                {{ $item->category_id }}
                            </span>
                            <span class="bg-black/60 backdrop-blur-md text-white px-2 py-0.5 rounded text-[10px] font-medium shadow flex items-center gap-1">
                                <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $item->photo_count }} Foto
                            </span>
                        </div>

                        <!-- Date & Location overlay -->
                        <div class="absolute bottom-2.5 left-3 right-3 text-xs text-white/90 truncate font-light flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-[#d97d25] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $item->location_id ?: 'Aceh' }} • {{ $item->event_date ? $item->event_date->format('d M Y') : $item->created_at->format('Y') }}</span>
                        </div>
                    </div>

                    <div class="p-4 flex-grow flex flex-col justify-between bg-white">
                        <div>
                            <h4 class="font-bold text-sm text-gray-900 group-hover:text-[#d97d25] transition line-clamp-1">{{ $item->title_id }}</h4>
                            <p class="text-[11px] text-gray-500 font-light italic mt-0.5 line-clamp-1">{{ $item->title_en }}</p>
                            <p class="text-xs text-gray-600 font-light mt-2 line-clamp-2 leading-relaxed">{{ $item->description_id }}</p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                            <a href="{{ route('public.galeri.show', $item->slug ?: $item->id) }}" target="_blank" class="font-semibold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                                <span>Lihat Slider</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>

                            <div class="flex items-center space-x-3">
                                <button type="button" 
                                        class="font-semibold text-[#d97d25] hover:text-[#d97d25]/80 transition edit-btn"
                                        data-id="{{ $item->id }}"
                                        data-slug="{{ $item->slug }}"
                                        data-title-id="{{ $item->title_id }}"
                                        data-title-en="{{ $item->title_en }}"
                                        data-category-id="{{ $item->category_id }}"
                                        data-category-en="{{ $item->category_en }}"
                                        data-location-id="{{ $item->location_id }}"
                                        data-location-en="{{ $item->location_en }}"
                                        data-event-date="{{ $item->event_date ? $item->event_date->format('Y-m-d') : '' }}"
                                        data-description-id="{{ $item->description_id }}"
                                        data-description-en="{{ $item->description_en }}"
                                        data-image="{{ $item->image }}"
                                        data-photos="{{ json_encode($item->photos) }}"
                                        data-is-featured="{{ $item->is_featured ? '1' : '0' }}"
                                        data-action="{{ route('admin.galleries.update', $item->id) }}">
                                    Edit
                                </button>
                                <a href="{{ route('admin.galleries.delete', $item->id) }}" 
                                   class="font-semibold text-red-600 hover:text-red-800 transition" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus album ini?')">
                                    Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 py-16 text-center text-sm text-gray-400 font-light">
                    Belum ada album foto terdaftar.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Form Panel Album -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
        <h3 class="text-base font-bold text-gray-800 mb-6" id="form-title">Tambah Album Foto Baru</h3>
        
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" id="galleries-form" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <!-- Title ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Nama Album (ID) *</label>
                <input type="text" name="title_id" id="title_id" required placeholder="Contoh: Festival Bunin 2025" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#d97d25] transition">
            </div>

            <!-- Title EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Nama Album (EN)</label>
                <input type="text" name="title_en" id="title_en" placeholder="Example: Bunin Festival 2025" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#d97d25] transition">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- Category ID -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Kategori (ID) *</label>
                    <input type="text" name="category_id" id="category_id" required placeholder="Restorasi / Kampanye" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#d97d25] transition">
                </div>
                <!-- Category EN -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Kategori (EN)</label>
                    <input type="text" name="category_en" id="category_en" placeholder="Restoration / Campaign" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#d97d25] transition">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- Location -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Lokasi Aksi</label>
                    <input type="text" name="location_id" id="location_id" placeholder="Lamnga, Aceh Besar" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#d97d25] transition">
                </div>
                <!-- Event Date -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Tanggal Aksi</label>
                    <input type="date" name="event_date" id="event_date" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#d97d25] transition">
                </div>
            </div>

            <!-- Description ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Deskripsi Singkat (ID)</label>
                <textarea name="description_id" id="description_id" rows="2" placeholder="Ceritakan tujuan dan kegiatan pada album ini..." class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#d97d25] transition"></textarea>
            </div>

            <!-- Description EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Deskripsi Singkat (EN)</label>
                <textarea name="description_en" id="description_en" rows="2" placeholder="Story behind this photo album..." class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-[#d97d25] transition"></textarea>
            </div>

            <!-- Cover Image Upload -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Foto Sampul Utama (Cover)</label>
                <div class="mb-2 hidden" id="current-image-container">
                    <img src="" id="current-image-preview" class="w-full h-28 object-cover rounded-lg border border-gray-200 shadow-sm">
                </div>
                <input type="file" name="image" id="image-input" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#d97d25]/10 file:text-[#d97d25] hover:file:bg-[#d97d25]/20 transition cursor-pointer">
            </div>

            <!-- Multiple Photos Upload for Album (Bisa Berjalan) -->
            <div class="p-3 bg-emerald-50/60 rounded-xl border border-emerald-100">
                <label class="block text-xs font-bold text-emerald-900 uppercase tracking-wider mb-1">Upload Banyak Foto Album (Slider Berjalan)</label>
                <p class="text-[11px] text-emerald-700 font-light mb-2">Pilih beberapa foto sekaligus dari perangkat Anda untuk dimasukkan ke dalam slider album ini.</p>
                <input type="file" name="photos[]" multiple id="photos-input" class="w-full text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 transition cursor-pointer">
            </div>

            <!-- Photo URLs Alternative -->
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">Atau Masukkan URL Foto Eksternal</label>
                <textarea name="photo_urls" id="photo_urls" rows="2" placeholder="Satu URL per baris (opsional)" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 text-xs focus:outline-none focus:border-[#d97d25] transition font-mono"></textarea>
            </div>

            <!-- Featured Checkbox -->
            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" checked class="w-4 h-4 text-[#d97d25] border-gray-300 rounded focus:ring-[#d97d25]">
                <label for="is_featured" class="text-xs font-medium text-gray-700">Tampilkan sebagai Album Unggulan</label>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-3 pt-3">
                <button type="submit" class="flex-grow py-2.5 px-4 bg-[#d97d25] text-white text-xs font-bold rounded-lg hover:bg-[#c46f1f] transition shadow" id="submit-btn">
                    Simpan Album Foto
                </button>
                <button type="button" class="hidden py-2.5 px-4 bg-gray-100 text-gray-600 text-xs font-bold rounded-lg hover:bg-gray-200 transition" id="cancel-btn">
                    Batal
                </button>
            </div>

        </form>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const editButtons = document.querySelectorAll('.edit-btn');
        const form = document.getElementById('galleries-form');
        const formMethod = document.getElementById('form-method');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        
        const titleIdInput = document.getElementById('title_id');
        const titleEnInput = document.getElementById('title_en');
        const categoryIdInput = document.getElementById('category_id');
        const categoryEnInput = document.getElementById('category_en');
        const locationIdInput = document.getElementById('location_id');
        const eventDateInput = document.getElementById('event_date');
        const descriptionIdInput = document.getElementById('description_id');
        const descriptionEnInput = document.getElementById('description_en');
        const photoUrlsInput = document.getElementById('photo_urls');
        const isFeaturedInput = document.getElementById('is_featured');
        const imageInput = document.getElementById('image-input');
        
        const currentImgContainer = document.getElementById('current-image-container');
        const currentImgPreview = document.getElementById('current-image-preview');

        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                
                form.setAttribute('action', action);
                formMethod.value = 'POST';
                formTitle.textContent = 'Edit Album Foto';
                submitBtn.textContent = 'Perbarui Album';
                cancelBtn.classList.remove('hidden');
                
                titleIdInput.value = btn.getAttribute('data-title-id') || '';
                titleEnInput.value = btn.getAttribute('data-title-en') || '';
                categoryIdInput.value = btn.getAttribute('data-category-id') || '';
                categoryEnInput.value = btn.getAttribute('data-category-en') || '';
                locationIdInput.value = btn.getAttribute('data-location-id') || '';
                eventDateInput.value = btn.getAttribute('data-event-date') || '';
                descriptionIdInput.value = btn.getAttribute('data-description-id') || '';
                descriptionEnInput.value = btn.getAttribute('data-description-en') || '';
                
                try {
                    const photos = JSON.parse(btn.getAttribute('data-photos') || '[]');
                    if (Array.isArray(photos)) {
                        photoUrlsInput.value = photos.join('\n');
                    }
                } catch(e) {
                    photoUrlsInput.value = '';
                }

                isFeaturedInput.checked = btn.getAttribute('data-is-featured') === '1';
                
                const imageSrc = btn.getAttribute('data-image');
                if (imageSrc) {
                    currentImgPreview.src = imageSrc;
                    currentImgContainer.classList.remove('hidden');
                } else {
                    currentImgContainer.classList.add('hidden');
                }
                
                form.scrollIntoView({ behavior: 'smooth' });
            });
        });

        cancelBtn.addEventListener('click', () => {
            form.setAttribute('action', "{{ route('admin.galleries.store') }}");
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah Album Foto Baru';
            submitBtn.textContent = 'Simpan Album Foto';
            cancelBtn.classList.add('hidden');
            
            form.reset();
            currentImgContainer.classList.add('hidden');
            currentImgPreview.src = '';
            photoUrlsInput.value = '';
        });
    });
</script>
@endsection
