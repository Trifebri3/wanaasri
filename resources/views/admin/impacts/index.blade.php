@extends('admin.layout')

@section('page_title', 'Kelola Dampak dalam Angka')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Table List -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Daftar Angka Dampak</h2>
            <span class="text-xs font-light text-gray-500">Menampilkan {{ $impacts->count() }} item</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ikon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Label (ID/EN)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sublabel</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($impacts as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-orange_wana font-bold">
                                <span class="capitalize px-2 py-1 bg-orange_wana/10 rounded border border-orange_wana/20 text-xs">{{ $item->icon }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-gray-800 text-lg">
                                {{ $item->value }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-800 font-semibold">{{ $item->label_id }}</div>
                                <div class="text-xs text-gray-400 font-light italic mt-0.5">{{ $item->label_en }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500 font-light">
                                {{ $item->sublabel_id ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-light">
                                {{ $item->order }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button type="button" 
                                        class="text-orange_wana hover:text-orange_wana/80 transition edit-btn"
                                        data-id="{{ $item->id }}"
                                        data-value="{{ $item->value }}"
                                        data-label-id="{{ $item->label_id }}"
                                        data-label-en="{{ $item->label_en }}"
                                        data-sublabel-id="{{ $item->sublabel_id }}"
                                        data-sublabel-en="{{ $item->sublabel_en }}"
                                        data-icon="{{ $item->icon }}"
                                        data-order="{{ $item->order }}"
                                        data-action="{{ route('admin.impacts.update', $item->id) }}">
                                    Ubah
                                </button>
                                <a href="{{ route('admin.impacts.delete', $item->id) }}" 
                                   class="text-red-600 hover:text-red-800 transition" 
                                   onclick="return confirm('Apakah Anda yakin?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-400 font-light">
                                Belum ada dampak terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
        <h3 class="text-base font-bold text-gray-800 mb-6" id="form-title">Tambah Dampak</h3>
        
        <form action="{{ route('admin.impacts.store') }}" method="POST" id="impacts-form" class="space-y-5">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <!-- Value -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nilai Dampak (e.g. "7.311", "200+", "106K")</label>
                <input type="text" name="value" id="value" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Label ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Label (Bahasa Indonesia)</label>
                <input type="text" name="label_id" id="label_id" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Label EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Label (English)</label>
                <input type="text" name="label_en" id="label_en" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
            </div>

            <!-- Sublabel ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Sublabel / Keterangan Tambahan (Bahasa Indonesia)</label>
                <input type="text" name="sublabel_id" id="sublabel_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" placeholder="Opsional (e.g. Pemerintah, NGO...)">
            </div>

            <!-- Sublabel EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Sublabel / Keterangan Tambahan (English)</label>
                <input type="text" name="sublabel_en" id="sublabel_en" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" placeholder="Opsional (e.g. Government, NGOs...)">
            </div>

            <!-- Icon -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tipe Ikon</label>
                <select name="icon" id="icon" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition">
                    <option value="money">Money (Dana/Keuangan)</option>
                    <option value="briefcase">Briefcase (Proyek/Pekerjaan)</option>
                    <option value="users">Users (Masyarakat/Relawan)</option>
                    <option value="globe">Globe (Mitra/Global)</option>
                    <option value="tree">Tree (Pohon/Alam)</option>
                    <option value="play">Play (Penonton/Video)</option>
                </select>
            </div>

            <!-- Order -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Urutan Tampilan</label>
                <input type="number" name="order" id="order" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" value="0">
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-3 pt-2">
                <button type="submit" class="flex-grow py-3 px-4 bg-orange_wana text-white text-xs font-bold rounded-lg hover:bg-orange_wana/90 transition shadow" id="submit-btn">
                    Simpan Dampak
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
        const form = document.getElementById('impacts-form');
        const formMethod = document.getElementById('form-method');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        
        const valueInput = document.getElementById('value');
        const labelIdInput = document.getElementById('label_id');
        const labelEnInput = document.getElementById('label_en');
        const sublabelIdInput = document.getElementById('sublabel_id');
        const sublabelEnInput = document.getElementById('sublabel_en');
        const iconInput = document.getElementById('icon');
        const orderInput = document.getElementById('order');

        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                
                form.setAttribute('action', action);
                formMethod.value = 'POST';
                formTitle.textContent = 'Edit Dampak';
                submitBtn.textContent = 'Perbarui Dampak';
                cancelBtn.classList.remove('hidden');
                
                valueInput.value = btn.getAttribute('data-value');
                labelIdInput.value = btn.getAttribute('data-label-id');
                labelEnInput.value = btn.getAttribute('data-label-en');
                sublabelIdInput.value = btn.getAttribute('data-sublabel-id') || '';
                sublabelEnInput.value = btn.getAttribute('data-sublabel-en') || '';
                iconInput.value = btn.getAttribute('data-icon');
                orderInput.value = btn.getAttribute('data-order') || 0;
                
                form.scrollIntoView({ behavior: 'smooth' });
            });
        });

        cancelBtn.addEventListener('click', () => {
            form.setAttribute('action', "{{ route('admin.impacts.store') }}");
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah Dampak';
            submitBtn.textContent = 'Simpan Dampak';
            cancelBtn.classList.add('hidden');
            
            form.reset();
        });
    });
</script>
@endsection
