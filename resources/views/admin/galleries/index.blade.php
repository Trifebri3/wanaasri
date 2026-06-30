@extends('admin.layout')

@section('page_title', 'Kelola Galeri Visual')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Grid List -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Item Galeri</h2>
            <span class="text-xs font-light text-gray-500">Menampilkan {{ $galleries->count() }} item</span>
        </div>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            @forelse($galleries as $item)
                <div class="border border-gray-200 rounded-lg overflow-hidden flex flex-col group hover:shadow-md transition">
                    <div class="relative h-40 bg-gray-100 overflow-hidden">
                        <img src="{{ $item->image }}" alt="Gallery Image" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm border border-gray-100 px-2 py-0.5 rounded text-[10px] font-bold text-orange_wana uppercase tracking-wide">
                            {{ $item->category_id }} / {{ $item->category_en }}
                        </span>
                    </div>
                    <div class="p-4 flex-grow flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-sm text-gray-800 line-clamp-1">{{ $item->title_id }}</h4>
                            <p class="text-[11px] text-gray-400 font-light italic mt-0.5 line-clamp-1">{{ $item->title_en }}</p>
                        </div>
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                            <button type="button" 
                                    class="text-xs font-semibold text-orange_wana hover:text-orange_wana/80 transition edit-btn"
                                    data-id="{{ $item->id }}"
                                    data-title-id="{{ $item->title_id }}"
                                    data-title-en="{{ $item->title_en }}"
                                    data-category-id="{{ $item->category_id }}"
                                    data-category-en="{{ $item->category_en }}"
                                    data-description-id="{{ $item->description_id }}"
                                    data-description-en="{{ $item->description_en }}"
                                    data-image="{{ $item->image }}"
                                    data-action="{{ route('admin.galleries.update', $item->id) }}">
                                Ubah (Edit)
                            </button>
                            <a href="{{ route('admin.galleries.delete', $item->id) }}" 
                               class="text-xs font-semibold text-red-600 hover:text-red-800 transition" 
                               onclick="return confirm('Apakah Anda yakin?')">
                                Hapus
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 py-12 text-center text-sm text-gray-400 font-light">
                    Belum ada foto galeri terdaftar.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Form Panel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
        <h3 class="text-base font-bold text-gray-800 mb-6" id="form-title">Tambah Item Galeri</h3>
        
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" id="galleries-form" class="space-y-5">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <!-- Title ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Judul Foto (Bahasa Indonesia)</label>
                <input type="text" name="title_id" id="title_id" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Title EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Judul Foto (English)</label>
                <input type="text" name="title_en" id="title_en" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Category ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Kategori (Bahasa Indonesia - e.g. "Restorasi")</label>
                <input type="text" name="category_id" id="category_id" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Category EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Kategori (English - e.g. "Restoration")</label>
                <input type="text" name="category_en" id="category_en" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Description ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Keterangan Singkat (Bahasa Indonesia)</label>
                <textarea name="description_id" id="description_id" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition"></textarea>
            </div>

            <!-- Description EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Keterangan Singkat (English)</label>
                <textarea name="description_en" id="description_en" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition"></textarea>
            </div>

            <!-- Image Upload -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Gambar Galeri (Maksimal 2MB)</label>
                
                <div class="mb-3 hidden" id="current-image-container">
                    <span class="text-[10px] text-gray-400 block mb-1">Gambar saat ini:</span>
                    <img src="" id="current-image-preview" class="w-full h-32 object-cover rounded border border-gray-200">
                </div>

                <input type="file" name="image" id="image-input" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-orange_wana/10 file:text-orange_wana hover:file:bg-orange_wana/20 transition cursor-pointer">
                <span class="text-[10px] text-gray-400 font-light block mt-1">Hanya file gambar. Maksimal 2MB.</span>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-3 pt-2">
                <button type="submit" class="flex-grow py-3 px-4 bg-orange_wana text-white text-xs font-bold rounded-lg hover:bg-orange_wana/90 transition shadow" id="submit-btn">
                    Simpan Foto
                </button>
                <button type="button" class="hidden py-3 px-4 bg-gray-100 text-gray-600 text-xs font-bold rounded-lg hover:bg-gray-200 transition" id="cancel-btn">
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
        const descriptionIdInput = document.getElementById('description_id');
        const descriptionEnInput = document.getElementById('description_en');
        const imageInput = document.getElementById('image-input');
        
        const currentImgContainer = document.getElementById('current-image-container');
        const currentImgPreview = document.getElementById('current-image-preview');

        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                
                form.setAttribute('action', action);
                formMethod.value = 'POST';
                formTitle.textContent = 'Edit Item Galeri';
                submitBtn.textContent = 'Perbarui Foto';
                cancelBtn.classList.remove('hidden');
                
                titleIdInput.value = btn.getAttribute('data-title-id');
                titleEnInput.value = btn.getAttribute('data-title-en');
                categoryIdInput.value = btn.getAttribute('data-category-id');
                categoryEnInput.value = btn.getAttribute('data-category-en');
                descriptionIdInput.value = btn.getAttribute('data-description-id') || '';
                descriptionEnInput.value = btn.getAttribute('data-description-en') || '';
                
                const imageSrc = btn.getAttribute('data-image');
                currentImgPreview.src = imageSrc;
                currentImgContainer.classList.remove('hidden');
                
                imageInput.removeAttribute('required');
                form.scrollIntoView({ behavior: 'smooth' });
            });
        });

        cancelBtn.addEventListener('click', () => {
            form.setAttribute('action', "{{ route('admin.galleries.store') }}");
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah Item Galeri';
            submitBtn.textContent = 'Simpan Foto';
            cancelBtn.classList.add('hidden');
            
            form.reset();
            currentImgContainer.classList.add('hidden');
            currentImgPreview.src = '';
            
            imageInput.setAttribute('required', 'required');
        });
    });
</script>
@endsection
