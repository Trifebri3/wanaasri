@extends('admin.layout')

@section('page_title', 'Kelola Anggota Tim')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Table List -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gray-50/50">
            <div>
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Daftar Anggota Tim</h2>
                <span class="text-xs font-light text-gray-500">Menampilkan {{ $teams->count() }} item</span>
            </div>
            <div class="flex flex-wrap gap-1.5" id="team-filter-pills">
                <button type="button" onclick="filterTeams('all', this)" class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#365e3e] text-white transition">Semua</button>
                <button type="button" onclick="filterTeams('founder_supervisor', this)" class="px-3 py-1 rounded-full text-[11px] font-bold bg-gray-100 text-gray-600 hover:bg-gray-200 transition">Pendiri & Pengawas</button>
                <button type="button" onclick="filterTeams('chair_vice_chair', this)" class="px-3 py-1 rounded-full text-[11px] font-bold bg-gray-100 text-gray-600 hover:bg-gray-200 transition">Ketua & Wakil</button>
                <button type="button" onclick="filterTeams('core_team', this)" class="px-3 py-1 rounded-full text-[11px] font-bold bg-gray-100 text-gray-600 hover:bg-gray-200 transition">Tim Inti</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan (ID/EN)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($teams as $item)
                        <tr class="hover:bg-gray-50 transition duration-150 team-row" data-type="{{ $item->type }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="{{ $item->photo }}" alt="Photo" class="w-10 h-10 object-cover rounded-full border border-gray-200">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-sm text-gray-800">
                                {{ $item->name }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-800">{{ $item->role_id }}</div>
                                <div class="text-xs text-gray-400 font-light italic mt-0.5">{{ $item->role_en }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-[10px] font-semibold rounded-full 
                                    @if($item->type === 'founder_supervisor') bg-orange-50 text-orange-700 border border-orange-100
                                    @elseif($item->type === 'chair_vice_chair') bg-emerald-50 text-emerald-700 border border-emerald-100
                                    @else bg-blue-50 text-blue-700 border border-blue-100 @endif uppercase">
                                    @if($item->type === 'founder_supervisor') Pendiri & Pengawas
                                    @elseif($item->type === 'chair_vice_chair') Ketua & Wakil
                                    @elseif($item->type === 'core_team') Tim Inti
                                    @else {{ $item->type }} @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-light">
                                {{ $item->order }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button type="button" 
                                        class="text-orange_wana hover:text-orange_wana/80 transition edit-btn"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-role-id="{{ $item->role_id }}"
                                        data-role-en="{{ $item->role_en }}"
                                        data-type="{{ $item->type }}"
                                        data-linkedin="{{ $item->linkedin }}"
                                        data-instagram="{{ $item->instagram }}"
                                        data-photo="{{ $item->photo }}"
                                        data-order="{{ $item->order }}"
                                        data-action="{{ route('admin.teams.update', $item->id) }}">
                                    Ubah
                                </button>
                                <a href="{{ route('admin.teams.delete', $item->id) }}" 
                                   class="text-red-600 hover:text-red-800 transition" 
                                   onclick="return confirm('Apakah Anda yakin?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-400 font-light">
                                Belum ada anggota tim.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
        <h3 class="text-base font-bold text-gray-800 mb-6" id="form-title">Tambah Anggota Tim</h3>
        
        <form action="{{ route('admin.teams.store') }}" method="POST" enctype="multipart/form-data" id="teams-form" class="space-y-5">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <!-- Name -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Role ID -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jabatan (Bahasa Indonesia)</label>
                <input type="text" name="role_id" id="role_id" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Role EN -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jabatan (English)</label>
                <input type="text" name="role_en" id="role_en" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Type / Kategori Kelompok -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Kategori Kelompok / Jabatan</label>
                <select name="type" id="type" required onchange="toggleCustomTeamType(this.value)" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition">
                    <option value="founder_supervisor">Pendiri & Pengawas</option>
                    <option value="chair_vice_chair">Ketua & Wakil Ketua (Co-Founder)</option>
                    <option value="core_team">Tim Inti</option>
                    <option value="__custom__">+ Buat Kategori Kelompok Baru...</option>
                </select>
                <input type="text" name="custom_type" id="custom_type" placeholder="Contoh: Dewan Penasihat / Relawan / Alumni"
                       class="hidden mt-2 w-full bg-white border border-orange_wana rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-orange_wana transition">
            </div>

            <!-- Social Links -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">LinkedIn URL</label>
                    <input type="text" name="linkedin" id="linkedin" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" placeholder="#">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Instagram URL</label>
                    <input type="text" name="instagram" id="instagram" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" placeholder="#">
                </div>
            </div>

            <!-- Order -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Urutan Tampilan (Order)</label>
                <input type="number" name="order" id="order" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-orange_wana transition" value="0">
            </div>

            <!-- Photo Upload -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Foto Anggota (Maksimal 2MB)</label>
                
                <div class="mb-3 hidden" id="current-photo-container">
                    <span class="text-[10px] text-gray-400 block mb-1">Foto saat ini:</span>
                    <img src="" id="current-photo-preview" class="w-24 h-24 object-cover rounded-full border border-gray-200">
                </div>

                <input type="file" name="photo" id="photo-input" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-orange_wana/10 file:text-orange_wana hover:file:bg-orange_wana/20 transition cursor-pointer">
                <span class="text-[10px] text-gray-400 font-light block mt-1">Hanya file gambar. Maksimal 2MB.</span>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-3 pt-2">
                <button type="submit" class="flex-grow py-3 px-4 bg-orange_wana text-white text-xs font-bold rounded-lg hover:bg-orange_wana/90 transition shadow" id="submit-btn">
                    Simpan Anggota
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
        const form = document.getElementById('teams-form');
        const formMethod = document.getElementById('form-method');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        
        const nameInput = document.getElementById('name');
        const roleIdInput = document.getElementById('role_id');
        const roleEnInput = document.getElementById('role_en');
        const typeInput = document.getElementById('type');
        const linkedinInput = document.getElementById('linkedin');
        const instagramInput = document.getElementById('instagram');
        const orderInput = document.getElementById('order');
        const photoInput = document.getElementById('photo-input');
        
        const currentPhotoContainer = document.getElementById('current-photo-container');
        const currentPhotoPreview = document.getElementById('current-photo-preview');

        editButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                
                form.setAttribute('action', action);
                formMethod.value = 'POST';
                formTitle.textContent = 'Edit Anggota Tim';
                submitBtn.textContent = 'Perbarui Anggota';
                cancelBtn.classList.remove('hidden');
                
                nameInput.value = btn.getAttribute('data-name');
                roleIdInput.value = btn.getAttribute('data-role-id');
                roleEnInput.value = btn.getAttribute('data-role-en');
                const tVal = btn.getAttribute('data-type');
                if (['founder_supervisor', 'chair_vice_chair', 'core_team'].includes(tVal)) {
                    typeInput.value = tVal;
                    toggleCustomTeamType(tVal);
                } else {
                    typeInput.value = '__custom__';
                    toggleCustomTeamType('__custom__');
                    document.getElementById('custom_type').value = tVal;
                }
                linkedinInput.value = btn.getAttribute('data-linkedin') || '';
                instagramInput.value = btn.getAttribute('data-instagram') || '';
                orderInput.value = btn.getAttribute('data-order') || 0;
                
                const photoSrc = btn.getAttribute('data-photo');
                currentPhotoPreview.src = photoSrc;
                currentPhotoContainer.classList.remove('hidden');
                
                photoInput.removeAttribute('required');
                form.scrollIntoView({ behavior: 'smooth' });
            });
        });

        cancelBtn.addEventListener('click', () => {
            form.setAttribute('action', "{{ route('admin.teams.store') }}");
            formMethod.value = 'POST';
            formTitle.textContent = 'Tambah Anggota Tim';
            submitBtn.textContent = 'Simpan Anggota';
            cancelBtn.classList.add('hidden');
            
            form.reset();
            currentPhotoContainer.classList.add('hidden');
            currentPhotoPreview.src = '';
            
            photoInput.setAttribute('required', 'required');
            toggleCustomTeamType('founder_supervisor');
        });
    });

    function toggleCustomTeamType(val) {
        const customInput = document.getElementById('custom_type');
        if (!customInput) return;
        if (val === '__custom__') {
            customInput.classList.remove('hidden');
            customInput.setAttribute('required', 'required');
        } else {
            customInput.classList.add('hidden');
            customInput.removeAttribute('required');
            customInput.value = '';
        }
    }

    function filterTeams(type, btn) {
        document.querySelectorAll('#team-filter-pills button').forEach(b => {
            b.className = 'px-3 py-1 rounded-full text-[11px] font-bold bg-gray-100 text-gray-600 hover:bg-gray-200 transition';
        });
        btn.className = 'px-3 py-1 rounded-full text-[11px] font-bold bg-[#365e3e] text-white transition';
        document.querySelectorAll('.team-row').forEach(row => {
            row.style.display = (type === 'all' || row.dataset.type === type) ? '' : 'none';
        });
    }
</script>
@endsection
