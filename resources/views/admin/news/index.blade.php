@extends('admin.layout')

@section('page_title', 'Kelola Berita (News)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Table List (2/3 width on large screens) -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Daftar Berita</h2>
            <span class="text-xs font-light text-gray-500">Menampilkan {{ $news->count() }} item</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul (ID/EN)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Rilis</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($news as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="{{ $item->image }}" alt="Preview" class="w-16 h-10 object-cover rounded border border-gray-200">
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $item->title_id }}</div>
                                <div class="text-xs text-gray-400 font-light italic line-clamp-1 mt-0.5">{{ $item->title_en }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-light">
                                {{ $item->published_at ? $item->published_at->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button type="button" 
                                        class="text-orange_wana hover:text-orange_wana/80 transition edit-btn"
                                        data-id="{{ $item->id }}"
                                        data-title-id="{{ $item->title_id }}"
                                        data-title-en="{{ $item->title_en }}"
                                        data-content-id="{{ $item->content_id }}"
                                        data-content-en="{{ $item->content_en }}"
                                        data-image="{{ $item->image }}"
                                        data-action="{{ route('admin.news.update', $item->id) }}">
                                    Ubah (Edit)
                                </button>
                                <a href="{{ route('admin.news.delete', $item->id) }}" 
                                   class="text-red-600 hover:text-red-800 transition" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-400 font-light">
                                Belum ada berita. Silakan tambahkan melalui form di samping.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form Panel (1/3 width) -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
        <h3 class="text-base font-bold text-gray-800 mb-6" id="form-title">Tambah Berita</h3>
        
        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" id="news-form" class="space-y-5">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <!-- Title ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Judul (Bahasa Indonesia)</label>
                <input type="text" name="title_id" id="title_id" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Title EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Judul (English)</label>
                <input type="text" name="title_en" id="title_en" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Content ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Konten (Bahasa Indonesia)</label>
                <textarea name="content_id" id="content_id" rows="5" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition"></textarea>
            </div>

            <!-- Content EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Konten (English)</label>
                <textarea name="content_en" id="content_en" rows="5" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition"></textarea>
            </div>

            <!-- Image Upload -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Gambar Berita (Maksimal 2MB)</label>
                
                <div class="mb-3 hidden" id="current-image-container">
                    <span class="text-[10px] text-gray-400 block mb-1">Gambar saat ini:</span>
                    <img src="" id="current-image-preview" class="w-full h-32 object-cover rounded border border-gray-200">
                </div>

                <input type="file" name="image" id="image-input" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-orange_wana/10 file:text-orange_wana hover:file:bg-orange_wana/20 transition cursor-pointer">
                <span class="text-[10px] text-gray-400 font-light block mt-1">Hanya file JPG, JPEG, PNG, GIF, SVG. Maksimal 2MB.</span>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-3 pt-2">
                <button type="submit" class="flex-grow py-3 px-4 bg-orange_wana text-white text-xs font-bold rounded-lg hover:bg-orange_wana/90 transition shadow shadow-orange_wana/10 text-center" id="submit-btn">
                    Simpan Berita
                </button>
                <button type="button" class="hidden py-3 px-4 bg-gray-100 text-gray-600 text-xs font-bold rounded-lg hover:bg-gray-200 transition text-center" id="cancel-btn">
                    Batal
                </button>
            </div>

        </form>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const editButtons = document.querySelectorAll('.edit-btn');
        const form = document.getElementById('news-form');
        const formMethod = document.getElementById('form-method');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        
        const titleId = document.getElementById('title_id');
        const titleEn = document.getElementById('title_en');
        const contentId = document.getElementById('content_id');
        const contentEn = document.getElementById('content_en');
        const imageInput = document.getElementById('image-input');
        
        const currentImgContainer = document.getElementById('current-image-container');
        const currentImgPreview = document.getElementById('current-image-preview');

        // Edit mode trigger
        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                
                // Change form attributes
                form.setAttribute('action', action);
                formMethod.value = 'POST'; // We route via POST route with method manipulation if needed, but in Laravel we can use POST for update if upload image
                formTitle.textContent = 'Edit Berita';
                submitBtn.textContent = 'Perbarui Berita';
                cancelBtn.classList.remove('hidden');
                
                // Fill inputs
                titleId.value = btn.getAttribute('data-title-id');
                titleEn.value = btn.getAttribute('data-title-en');
                contentId.value = btn.getAttribute('data-content-id');
                contentEn.value = btn.getAttribute('data-content-en');
                
                // Show current image
                const imageSrc = btn.getAttribute('data-image');
                currentImgPreview.src = imageSrc;
                currentImgContainer.classList.remove('hidden');
                
                // Image input is no longer strictly required on edit
                imageInput.removeAttribute('required');

                // Scroll form to view on mobile
                form.scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Cancel edit mode
        cancelBtn.addEventListener('click', () => {
            // Reset action and title
            form.setAttribute('action', "{{ route('admin.news.store') }}");
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah Berita';
            submitBtn.textContent = 'Simpan Berita';
            cancelBtn.classList.add('hidden');
            
            // Clear inputs
            form.reset();
            currentImgContainer.classList.add('hidden');
            currentImgPreview.src = '';
            
            // Image input is required on create
            imageInput.setAttribute('required', 'required');
        });
    });
</script>
@endsection
