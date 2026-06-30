@extends('admin.layout')

@section('page_title', 'Kelola Mitra & Kolaborator')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Table List -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Daftar Kolaborator</h2>
            <span class="text-xs font-light text-gray-500">Menampilkan {{ $collaborators->count() }} item</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Logo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mitra</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori (ID/EN)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($collaborators as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="{{ $item->logo }}" alt="Logo" class="w-16 h-8 object-contain rounded border border-gray-200 bg-gray-50">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">
                                {{ $item->name }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <div class="text-gray-700">{{ $item->category_id }}</div>
                                <div class="text-gray-400 font-light italic mt-0.5">{{ $item->category_en }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-light">
                                {{ $item->order }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button type="button" 
                                        class="text-orange_wana hover:text-orange_wana/80 transition edit-btn"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-category-id="{{ $item->category_id }}"
                                        data-category-en="{{ $item->category_en }}"
                                        data-description-id="{{ $item->description_id }}"
                                        data-description-en="{{ $item->description_en }}"
                                        data-logo="{{ $item->logo }}"
                                        data-order="{{ $item->order }}"
                                        data-action="{{ route('admin.collaborators.update', $item->id) }}">
                                    Ubah
                                </button>
                                <a href="{{ route('admin.collaborators.delete', $item->id) }}" 
                                   class="text-red-600 hover:text-red-800 transition" 
                                   onclick="return confirm('Apakah Anda yakin?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-400 font-light">
                                Belum ada kolaborator.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
        <h3 class="text-base font-bold text-gray-800 mb-6" id="form-title">Tambah Mitra</h3>
        
        <form action="{{ route('admin.collaborators.store') }}" method="POST" enctype="multipart/form-data" id="collaborators-form" class="space-y-5">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <!-- Name -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Kolaborator</label>
                <input type="text" name="name" id="name" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Category ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Kategori (Bahasa Indonesia - e.g. "Seni dan Kampanye")</label>
                <input type="text" name="category_id" id="category_id" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Category EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Kategori (English - e.g. "Art and Campaign")</label>
                <input type="text" name="category_en" id="category_en" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Description ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Keterangan / Deskripsi (Bahasa Indonesia)</label>
                <textarea name="description_id" id="description_id" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition"></textarea>
            </div>

            <!-- Description EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Keterangan / Deskripsi (English)</label>
                <textarea name="description_en" id="description_en" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition"></textarea>
            </div>

            <!-- Order -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Urutan Tampilan</label>
                <input type="number" name="order" id="order" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" value="0">
            </div>

            <!-- Logo Upload -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Logo Mitra (Maksimal 2MB)</label>
                
                <div class="mb-3 hidden" id="current-logo-container">
                    <span class="text-[10px] text-gray-400 block mb-1">Logo saat ini:</span>
                    <img src="" id="current-logo-preview" class="w-24 h-12 object-contain bg-gray-50 rounded border border-gray-200">
                </div>

                <input type="file" name="logo" id="logo-input" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-orange_wana/10 file:text-orange_wana hover:file:bg-orange_wana/20 transition cursor-pointer">
                <span class="text-[10px] text-gray-400 font-light block mt-1">Hanya file gambar. Maksimal 2MB.</span>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-3 pt-2">
                <button type="submit" class="flex-grow py-3 px-4 bg-orange_wana text-white text-xs font-bold rounded-lg hover:bg-orange_wana/90 transition shadow" id="submit-btn">
                    Simpan Mitra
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
        const form = document.getElementById('collaborators-form');
        const formMethod = document.getElementById('form-method');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        
        const nameInput = document.getElementById('name');
        const categoryIdInput = document.getElementById('category_id');
        const categoryEnInput = document.getElementById('category_en');
        const descriptionIdInput = document.getElementById('description_id');
        const descriptionEnInput = document.getElementById('description_en');
        const orderInput = document.getElementById('order');
        const logoInput = document.getElementById('logo-input');
        
        const currentLogoContainer = document.getElementById('current-logo-container');
        const currentLogoPreview = document.getElementById('current-logo-preview');

        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                
                form.setAttribute('action', action);
                formMethod.value = 'POST';
                formTitle.textContent = 'Edit Mitra';
                submitBtn.textContent = 'Perbarui Mitra';
                cancelBtn.classList.remove('hidden');
                
                nameInput.value = btn.getAttribute('data-name');
                categoryIdInput.value = btn.getAttribute('data-category-id');
                categoryEnInput.value = btn.getAttribute('data-category-en');
                descriptionIdInput.value = btn.getAttribute('data-description-id') || '';
                descriptionEnInput.value = btn.getAttribute('data-description-en') || '';
                orderInput.value = btn.getAttribute('data-order') || 0;
                
                const logoSrc = btn.getAttribute('data-logo');
                currentLogoPreview.src = logoSrc;
                currentLogoContainer.classList.remove('hidden');
                
                logoInput.removeAttribute('required');
                form.scrollIntoView({ behavior: 'smooth' });
            });
        });

        cancelBtn.addEventListener('click', () => {
            form.setAttribute('action', "{{ route('admin.collaborators.store') }}");
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah Mitra';
            submitBtn.textContent = 'Simpan Mitra';
            cancelBtn.classList.add('hidden');
            
            form.reset();
            currentLogoContainer.classList.add('hidden');
            currentLogoPreview.src = '';
            
            logoInput.setAttribute('required', 'required');
        });
    });
</script>
@endsection
