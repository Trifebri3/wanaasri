@extends('admin.layout')

@section('page_title', 'Kelola Proyek & Program Unggulan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Table List -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Daftar Proyek</h2>
            <span class="text-xs font-light text-gray-500">Menampilkan {{ $programs->count() }} item</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Proyek (ID/EN)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dampak Utama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($programs as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="{{ $item->image }}" alt="Preview" class="w-16 h-10 object-cover rounded border border-gray-200">
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $item->title_id }}</div>
                                <div class="text-xs text-gray-400 font-light italic line-clamp-1 mt-0.5">{{ $item->title_en }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                <span class="font-bold text-orange_wana">{{ $item->impact_value }}</span> - {{ $item->impact_label_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-light">
                                {{ $item->order }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button type="button" 
                                        class="text-orange_wana hover:text-orange_wana/80 transition edit-btn"
                                        data-id="{{ $item->id }}"
                                        data-title-id="{{ $item->title_id }}"
                                        data-title-en="{{ $item->title_en }}"
                                        data-description-id="{{ $item->description_id }}"
                                        data-description-en="{{ $item->description_en }}"
                                        data-impact-value="{{ $item->impact_value }}"
                                        data-impact-label-id="{{ $item->impact_label_id }}"
                                        data-impact-label-en="{{ $item->impact_label_en }}"
                                        data-image="{{ $item->image }}"
                                        data-order="{{ $item->order }}"
                                        data-action="{{ route('admin.programs.update', $item->id) }}">
                                    Ubah
                                </button>
                                <a href="{{ route('admin.programs.delete', $item->id) }}" 
                                   class="text-red-600 hover:text-red-800 transition" 
                                   onclick="return confirm('Apakah Anda yakin?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-400 font-light">
                                Belum ada proyek.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
        <h3 class="text-base font-bold text-gray-800 mb-6" id="form-title">Tambah Proyek</h3>
        
        <form action="{{ route('admin.programs.store') }}" method="POST" enctype="multipart/form-data" id="programs-form" class="space-y-5">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <!-- Title ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Proyek (Bahasa Indonesia)</label>
                <input type="text" name="title_id" id="title_id" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Title EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Proyek (English)</label>
                <input type="text" name="title_en" id="title_en" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Description ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Deskripsi (Bahasa Indonesia)</label>
                <textarea name="description_id" id="description_id" rows="4" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition"></textarea>
            </div>

            <!-- Description EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Deskripsi (English)</label>
                <textarea name="description_en" id="description_en" rows="4" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition"></textarea>
            </div>

            <!-- Impact Value -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nilai Dampak Utama (e.g. "50+ Pemuda")</label>
                <input type="text" name="impact_value" id="impact_value" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" placeholder="e.g. 50+ Pemuda">
            </div>

            <!-- Impact Label ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Keterangan Dampak (Bahasa Indonesia)</label>
                <input type="text" name="impact_label_id" id="impact_label_id" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" placeholder="e.g. Panitia terlibat, 200 bibit dibagikan">
            </div>

            <!-- Impact Label EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Keterangan Dampak (English)</label>
                <input type="text" name="impact_label_en" id="impact_label_en" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" placeholder="e.g. Youth volunteers, 200 seedlings distributed">
            </div>

            <!-- Order -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Urutan Tampilan</label>
                <input type="number" name="order" id="order" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" value="0">
            </div>

            <!-- Image Upload -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Gambar Proyek (Maksimal 2MB)</label>
                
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
                    Simpan Proyek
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
        const form = document.getElementById('programs-form');
        const formMethod = document.getElementById('form-method');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        
        const titleIdInput = document.getElementById('title_id');
        const titleEnInput = document.getElementById('title_en');
        const descriptionIdInput = document.getElementById('description_id');
        const descriptionEnInput = document.getElementById('description_en');
        const impactValueInput = document.getElementById('impact_value');
        const impactLabelIdInput = document.getElementById('impact_label_id');
        const impactLabelEnInput = document.getElementById('impact_label_en');
        const orderInput = document.getElementById('order');
        const imageInput = document.getElementById('image-input');
        
        const currentImgContainer = document.getElementById('current-image-container');
        const currentImgPreview = document.getElementById('current-image-preview');

        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                
                form.setAttribute('action', action);
                formMethod.value = 'POST';
                formTitle.textContent = 'Edit Proyek';
                submitBtn.textContent = 'Perbarui Proyek';
                cancelBtn.classList.remove('hidden');
                
                titleIdInput.value = btn.getAttribute('data-title-id');
                titleEnInput.value = btn.getAttribute('data-title-en');
                descriptionIdInput.value = btn.getAttribute('data-description-id');
                descriptionEnInput.value = btn.getAttribute('data-description-en');
                impactValueInput.value = btn.getAttribute('data-impact-value');
                impactLabelIdInput.value = btn.getAttribute('data-impact-label-id');
                impactLabelEnInput.value = btn.getAttribute('data-impact-label-en');
                orderInput.value = btn.getAttribute('data-order') || 0;
                
                const imageSrc = btn.getAttribute('data-image');
                currentImgPreview.src = imageSrc;
                currentImgContainer.classList.remove('hidden');
                
                imageInput.removeAttribute('required');
                form.scrollIntoView({ behavior: 'smooth' });
            });
        });

        cancelBtn.addEventListener('click', () => {
            form.setAttribute('action', "{{ route('admin.programs.store') }}");
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah Proyek';
            submitBtn.textContent = 'Simpan Proyek';
            cancelBtn.classList.add('hidden');
            
            form.reset();
            currentImgContainer.classList.add('hidden');
            currentImgPreview.src = '';
            
            imageInput.setAttribute('required', 'required');
        });
    });
</script>
@endsection
