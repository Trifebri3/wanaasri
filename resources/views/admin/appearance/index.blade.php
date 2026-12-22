@extends('admin.layout')

@section('page_title', '1. Set Tampilan Web — Warna, Background, Font & Judul')

@section('content')
@php
    $activeTab = request('tab', 'theme');
    $val = fn($key, $default = '') => $settings[$key]->value_id ?? $default;
    $valEn = fn($key, $default = '') => $settings[$key]->value_en ?? $default;
@endphp

<div class="space-y-6">

    <!-- Top Info & Tabs -->
    <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-gray-100">
            <div>
                <span class="text-[11px] font-extrabold text-[#d97d25] uppercase tracking-widest block">MENU 1 — SET TAMPILAN WEB</span>
                <h2 class="text-xl font-black text-[#365e3e] mt-0.5">Kustomisasi Tampilan Dinamis (Selain Header & Footer)</h2>
                <p class="text-xs text-gray-500 font-light mt-1">Ubah skema warna, font, background hero, judul halaman, dan visibilitas section secara langsung.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.sliders.index') }}" class="px-4 py-2 rounded-xl bg-[#365e3e]/10 text-[#365e3e] hover:bg-[#365e3e] hover:text-white text-xs font-bold transition">
                    Kelola Slider Beranda →
                </a>
                <form action="{{ route('admin.appearance.reset') }}" method="POST" onsubmit="return confirm('Kembalikan warna & font ke pengaturan default WAnA?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-rose-50 hover:text-rose-600 text-gray-600 text-xs font-bold transition">
                        Reset Default
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2 pt-4">
            <a href="{{ route('admin.appearance.index', ['tab' => 'theme']) }}"
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ $activeTab === 'theme' ? 'bg-[#365e3e] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Warna, Font & Tema Global
            </a>
            <a href="{{ route('admin.appearance.index', ['tab' => 'headers']) }}"
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ $activeTab === 'headers' ? 'bg-[#365e3e] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Background & Judul Tiap Halaman
            </a>
            <a href="{{ route('admin.appearance.index', ['tab' => 'sections']) }}"
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition {{ $activeTab === 'sections' ? 'bg-[#365e3e] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Tampilkan / Sembunyikan Section Beranda
            </a>
        </div>
    </div>

    <!-- TAB 1: THEME, COLORS & FONTS -->
    @if($activeTab === 'theme')
    <form action="{{ route('admin.appearance.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="tab" value="theme">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left: Color & Font Controls -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- Identity & SEO Title -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider border-b border-gray-100 pb-3">Identitas & Judul Website</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Judul Website (ID)</label>
                            <input type="text" name="settings[site_title]" value="{{ $val('site_title', 'WAnA - Warna Asri Untuk Alam') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#365e3e] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Website Title (EN)</label>
                            <input type="text" name="settings_en[site_title]" value="{{ $valEn('site_title', 'WAnA - Warna Asri Untuk Alam') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#365e3e] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Meta Deskripsi SEO</label>
                        <textarea name="settings[meta_description]" rows="2" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#365e3e] focus:outline-none">{{ $val('meta_description') }}</textarea>
                    </div>
                </div>

                <!-- Color Palette -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider">Palet Warna Konten Web</h3>
                        <span class="text-[11px] text-gray-400">Otomatis diterapkan ke seluruh isi halaman</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        @php
                            $colorFields = [
                                'primary_color' => ['label' => 'Warna Utama (Tombol & Banner)', 'def' => '#365e3e'],
                                'primary_dark_color' => ['label' => 'Warna Utama Gelap (Hover)', 'def' => '#28462e'],
                                'accent_color' => ['label' => 'Warna Aksen / Badge', 'def' => '#d97d25'],
                                'heading_color' => ['label' => 'Warna Judul (Heading)', 'def' => '#365e3e'],
                                'body_bg_color' => ['label' => 'Background Utama Halaman', 'def' => '#ffffff'],
                                'section_alt_bg_color' => ['label' => 'Background Section Alternatif', 'def' => '#fafbfa'],
                                'text_color' => ['label' => 'Warna Teks Paragraf', 'def' => '#4b5563'],
                            ];
                        @endphp

                        @foreach($colorFields as $cKey => $cInfo)
                            <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200">
                                <label class="block text-[11px] font-bold text-gray-700 mb-2">{{ $cInfo['label'] }}</label>
                                <div class="flex items-center gap-2.5">
                                    <input type="color"
                                           id="picker_{{ $cKey }}"
                                           value="{{ $val($cKey, $cInfo['def']) }}"
                                           oninput="syncColor('{{ $cKey }}', this.value)"
                                           class="w-10 h-10 rounded-lg border border-gray-300 cursor-pointer p-0.5 bg-white">
                                    <input type="text"
                                           id="text_{{ $cKey }}"
                                           name="settings[{{ $cKey }}]"
                                           value="{{ $val($cKey, $cInfo['def']) }}"
                                           oninput="syncColorFromText('{{ $cKey }}', this.value)"
                                           class="w-full rounded-lg border border-gray-200 px-2.5 py-2 text-xs font-mono uppercase bg-white focus:border-[#365e3e] focus:outline-none">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Typography & Hero Layout -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider border-b border-gray-100 pb-3">Tipografi, Hero & Background Default</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Jenis Huruf (Google Font)</label>
                            <select name="settings[font_family]" class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm bg-white focus:border-[#365e3e] focus:outline-none">
                                @foreach($fonts as $fontKey => $fontLabel)
                                    <option value="{{ $fontKey }}" {{ $val('font_family', 'Plus Jakarta Sans') === $fontKey ? 'selected' : '' }}>{{ $fontLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Tinggi Hero Slider Beranda</label>
                            <select name="settings[hero_height]" class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm bg-white focus:border-[#365e3e] focus:outline-none">
                                @foreach(['580px' => 'Ringkas (580px)', '680px' => 'Sedang (680px)', '720px' => 'Standar (720px)', '820px' => 'Tinggi Penuh (820px)'] as $hKey => $hLabel)
                                    <option value="{{ $hKey }}" {{ $val('hero_height', '720px') === $hKey ? 'selected' : '' }}>{{ $hLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Kegelapan Overlay Hero (%)</label>
                            <input type="number" min="20" max="95" name="settings[hero_overlay_opacity]" value="{{ $val('hero_overlay_opacity', '80') }}" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-sm focus:border-[#365e3e] focus:outline-none">
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Gambar Background Hero Default</label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <img src="{{ $val('default_hero_bg', '/images/gambar1.png') }}" alt="Default Hero" class="w-32 h-20 object-cover rounded-xl border border-gray-200 bg-gray-100">
                            <input type="file" name="images[default_hero_bg]" accept="image/*" class="text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#365e3e]/10 file:text-[#365e3e] hover:file:bg-[#365e3e]/20">
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">CSS Kustom Tambahan (Opsional / Lanjutan)</label>
                        <textarea name="settings[custom_css]" rows="3" placeholder="Contoh: main h1 { letter-spacing: -0.02em; }" class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs font-mono bg-gray-50 focus:border-[#365e3e] focus:outline-none">{{ $val('custom_css') }}</textarea>
                    </div>
                </div>

            </div>

            <!-- Right: Live Preview Card -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm sticky top-24 space-y-4">
                    <h3 class="text-xs font-extrabold text-[#365e3e] uppercase tracking-wider">Pratinjau Langsung (Live Preview)</h3>
                    <div id="live-preview-box" class="rounded-2xl overflow-hidden border border-gray-200 shadow-inner" style="background-color: {{ $val('body_bg_color', '#ffffff') }};">
                        <!-- Mini Hero -->
                        <div id="prev-hero" class="p-5 text-white" style="background-color: {{ $val('primary_color', '#365e3e') }};">
                            <span id="prev-badge" class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase mb-2" style="background-color: {{ $val('accent_color', '#d97d25') }};">Badge Aksen</span>
                            <h4 class="text-base font-black leading-tight">Contoh Judul Hero</h4>
                            <p class="text-[11px] opacity-85 mt-1">Tampilan warna utama & aksen pada banner halaman.</p>
                        </div>
                        <!-- Mini Body -->
                        <div class="p-5 space-y-3">
                            <h5 id="prev-heading" class="text-sm font-extrabold" style="color: {{ $val('heading_color', '#365e3e') }};">Contoh Heading Konten</h5>
                            <p id="prev-text" class="text-xs leading-relaxed" style="color: {{ $val('text_color', '#4b5563') }};">
                                Warna teks paragraf dan latar belakang akan berubah otomatis mengikuti pilihan warna Anda.
                            </p>
                            <div id="prev-alt" class="p-3 rounded-xl text-[11px] border border-gray-200/70" style="background-color: {{ $val('section_alt_bg_color', '#fafbfa') }};">
                                Contoh kartu / section alternatif
                            </div>
                            <button type="button" id="prev-btn" class="px-4 py-2 rounded-full text-white text-xs font-bold shadow" style="background-color: {{ $val('primary_color', '#365e3e') }};">
                                Tombol Aksi Utama
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-[#365e3e] hover:bg-[#28462e] text-white font-extrabold text-sm shadow-lg transition">
                        Simpan Perubahan Tampilan
                    </button>
                </div>
            </div>
        </div>
    </form>
    @endif

    <!-- TAB 2: PAGE HEADERS (JUDUL & BACKGROUND TIAP HALAMAN) -->
    @if($activeTab === 'headers')
    <form action="{{ route('admin.appearance.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="tab" value="headers">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($pages as $pKey => $pInfo)
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <h3 class="text-sm font-extrabold text-[#365e3e]">{{ $pInfo['label'] }}</h3>
                        <span class="text-[10px] font-mono bg-gray-100 text-gray-500 px-2 py-0.5 rounded">/{{ $pKey }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 mb-1">Badge (ID)</label>
                            <input type="text" name="settings[{{ $pKey }}_hero_badge]" value="{{ $val($pKey.'_hero_badge') }}" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 mb-1">Badge (EN)</label>
                            <input type="text" name="settings_en[{{ $pKey }}_hero_badge]" value="{{ $valEn($pKey.'_hero_badge') }}" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 mb-1">Judul Utama (ID)</label>
                            <input type="text" name="settings[{{ $pKey }}_hero_title]" value="{{ $val($pKey.'_hero_title') }}" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs font-semibold focus:border-[#365e3e] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-600 mb-1">Main Title (EN)</label>
                            <input type="text" name="settings_en[{{ $pKey }}_hero_title]" value="{{ $valEn($pKey.'_hero_title') }}" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-600 mb-1">Subjudul / Deskripsi Singkat (ID)</label>
                        <textarea name="settings[{{ $pKey }}_hero_subtitle]" rows="2" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-[#365e3e] focus:outline-none">{{ $val($pKey.'_hero_subtitle') }}</textarea>
                    </div>

                    @if($pInfo['has_bg'])
                        <div class="pt-2 border-t border-gray-100">
                            <label class="block text-[11px] font-bold text-gray-600 mb-1.5">Foto Background Hero</label>
                            <div class="flex items-center gap-3">
                                <img src="{{ $val($pKey.'_hero_bg', '/images/gambar1.png') }}" alt="{{ $pKey }}" class="w-20 h-14 object-cover rounded-lg border border-gray-200 shrink-0">
                                <input type="file" name="images[{{ $pKey }}_hero_bg]" accept="image/*" class="text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[#365e3e]/10 file:text-[#365e3e]">
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-[#365e3e] hover:bg-[#28462e] text-white font-extrabold text-sm shadow-lg transition">
                Simpan Semua Judul & Background Halaman
            </button>
        </div>
    </form>
    @endif

    <!-- TAB 3: SECTION VISIBILITY -->
    @if($activeTab === 'sections')
    <form action="{{ route('admin.appearance.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-6">
        @csrf
        <input type="hidden" name="tab" value="sections">

        <div>
            <h3 class="text-sm font-extrabold text-[#365e3e] uppercase tracking-wider">Kontrol Section Halaman Beranda</h3>
            <p class="text-xs text-gray-500 font-light mt-1">Aktifkan atau sembunyikan section bawaan di Beranda. Anda juga bisa menambah section kustom baru di menu <strong>2. Konten Web</strong>.</p>
        </div>

        <div class="space-y-4">
            <label class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 border border-gray-200 cursor-pointer">
                <div>
                    <span class="text-sm font-bold text-[#365e3e] block">Section 2: Membangun Gerakan Berbasis Alam (Kolase 3 Foto + 3 Poin)</span>
                    <span class="text-xs text-gray-500">Menampilkan kolase foto aksi lapangan, narasi WAnA, dan 3 poin capaian utama.</span>
                </div>
                <input type="checkbox" name="toggles[home_about_show]" value="1" {{ $val('home_about_show', '1') === '1' ? 'checked' : '' }} class="w-5 h-5 accent-[#365e3e] rounded">
            </label>

            <label class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 border border-gray-200 cursor-pointer">
                <div>
                    <span class="text-sm font-bold text-[#365e3e] block">Section 3: Komitmen dari Beragam Aktor (Logo Mitra)</span>
                    <span class="text-xs text-gray-500">Menampilkan narasi jejaring kolaborasi dan grid logo mitra/kolaborator.</span>
                </div>
                <input type="checkbox" name="toggles[home_partners_show]" value="1" {{ $val('home_partners_show', '1') === '1' ? 'checked' : '' }} class="w-5 h-5 accent-[#365e3e] rounded">
            </label>

            <label class="flex items-center justify-between p-4 rounded-2xl bg-gray-50 border border-gray-200 cursor-pointer">
                <div>
                    <span class="text-sm font-bold text-[#365e3e] block">Section 4: Banner CTA "Mari Berkolaborasi"</span>
                    <span class="text-xs text-gray-500">Banner ajakan kolaborasi full-width di atas footer.</span>
                </div>
                <input type="checkbox" name="toggles[home_cta_show]" value="1" {{ $val('home_cta_show', '1') === '1' ? 'checked' : '' }} class="w-5 h-5 accent-[#365e3e] rounded">
            </label>
        </div>

        <div class="pt-4 border-t border-gray-100">
            <label class="block text-xs font-bold text-gray-700 mb-2">Foto Background Banner CTA "Mari Berkolaborasi"</label>
            <div class="flex items-center gap-4">
                <img src="{{ $val('home_cta_bg', '/images/gambar1.png') }}" alt="CTA BG" class="w-32 h-20 object-cover rounded-xl border border-gray-200">
                <input type="file" name="images[home_cta_bg]" accept="image/*" class="text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#365e3e]/10 file:text-[#365e3e]">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-[#365e3e] hover:bg-[#28462e] text-white font-extrabold text-sm shadow-lg transition">
                Simpan Pengaturan Section
            </button>
        </div>
    </form>
    @endif

</div>
@endsection

@push('scripts')
<script>
    function syncColor(key, val) {
        const textEl = document.getElementById('text_' + key);
        if (textEl) textEl.value = val;
        updateLivePreview(key, val);
    }
    function syncColorFromText(key, val) {
        if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
            const picker = document.getElementById('picker_' + key);
            if (picker) picker.value = val;
            updateLivePreview(key, val);
        }
    }
    function updateLivePreview(key, val) {
        if (key === 'primary_color') {
            document.getElementById('prev-hero').style.backgroundColor = val;
            document.getElementById('prev-btn').style.backgroundColor = val;
        } else if (key === 'accent_color') {
            document.getElementById('prev-badge').style.backgroundColor = val;
        } else if (key === 'heading_color') {
            document.getElementById('prev-heading').style.color = val;
        } else if (key === 'text_color') {
            document.getElementById('prev-text').style.color = val;
        } else if (key === 'body_bg_color') {
            document.getElementById('live-preview-box').style.backgroundColor = val;
        } else if (key === 'section_alt_bg_color') {
            document.getElementById('prev-alt').style.backgroundColor = val;
        }
    }
</script>
@endpush
