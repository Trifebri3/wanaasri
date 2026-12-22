@extends('admin.layout')

@section('page_title', $article ? 'Edit Berita / Artikel — Studio Redaksi' : 'Tulis Berita / Artikel Baru — Studio Redaksi')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
    .ql-toolbar.ql-snow {
        border: 1px solid #e5e7eb !important;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        background: #f9fafb;
        padding: 10px 14px !important;
        position: sticky;
        top: 64px;
        z-index: 15;
    }
    .ql-container.ql-snow {
        border: 1px solid #e5e7eb !important;
        border-top: none !important;
        border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 1rem;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-size: 15px !important;
        min-height: 460px;
        background: #ffffff;
    }
    .ql-editor {
        min-height: 460px;
        padding: 24px 28px !important;
        line-height: 1.8 !important;
        color: #1f2937;
    }
    .ql-editor h1, .ql-editor h2, .ql-editor h3 {
        color: #365e3e;
        font-weight: 800;
        margin-top: 1.25em;
        margin-bottom: 0.5em;
    }
    .ql-editor blockquote {
        border-left: 4px solid #d97d25 !important;
        background: #fafbfa;
        padding: 12px 18px !important;
        border-radius: 0 12px 12px 0;
        font-style: italic;
        color: #374151;
    }
    .ql-editor img {
        border-radius: 12px;
        max-width: 100%;
        margin: 16px auto;
        display: block;
    }
</style>
@endpush

@section('content')
<form id="editorial-form"
      action="{{ $article ? route('admin.news.update', $article->id) : route('admin.news.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf

    <!-- Top Action Bar -->
    <div class="bg-white rounded-3xl border border-gray-200 px-6 py-4 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.news.index') }}" class="w-9 h-9 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition" title="Kembali ke Daftar Berita">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <span class="text-[10px] font-extrabold text-[#d97d25] uppercase tracking-widest block">STUDIO REDAKSI WANA</span>
                <h2 class="text-base font-black text-[#365e3e]">
                    {{ $article ? 'Sunting Artikel' : 'Buat Artikel & Berita Baru' }}
                </h2>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-3 px-3.5 py-2 rounded-xl bg-gray-50 border border-gray-200 text-xs text-gray-500">
                <span><strong id="word-count" class="text-[#365e3e]">0</strong> kata</span>
                <span>•</span>
                <span><strong id="read-time" class="text-[#d97d25]">1</strong> menit baca</span>
            </div>
            <a href="{{ route('admin.news.index') }}" class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#365e3e] hover:bg-[#28462e] text-white text-xs font-extrabold uppercase tracking-wider shadow-lg transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>{{ $article ? 'Simpan Perubahan' : 'Publikasikan Artikel' }}</span>
            </button>
        </div>
    </div>

    <!-- Main 2-Column Editorial Studio -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- LEFT 8 COLS: FULL RICH-TEXT EDITOR CANVAS -->
        <div class="lg:col-span-8 space-y-5">
            
            <!-- Language Switcher Tabs -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                    <div class="flex items-center gap-2">
                        <button type="button" id="tab-btn-id" onclick="switchLangTab('id')"
                                class="px-4 py-2 rounded-xl text-xs font-extrabold transition bg-[#365e3e] text-white shadow-sm">
                            Bahasa Indonesia (Utama)
                        </button>
                        <button type="button" id="tab-btn-en" onclick="switchLangTab('en')"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition bg-gray-100 text-gray-600 hover:bg-gray-200">
                            English (Opsional)
                        </button>
                    </div>
                    <span class="text-[11px] text-gray-400 hidden sm:inline">Upload gambar dalam artikel otomatis dikompres</span>
                </div>

                <!-- INDONESIAN PANEL -->
                <div id="panel-id" class="space-y-5">
                    <div>
                        <label class="block text-[11px] font-extrabold text-gray-400 uppercase tracking-wider mb-1.5">Judul Utama Artikel (ID) *</label>
                        <input type="text"
                               name="title_id"
                               id="title_id"
                               required
                               value="{{ old('title_id', $article->title_id ?? '') }}"
                               oninput="updateSlugPreview(this.value)"
                               placeholder="Tulis judul berita yang kuat, jelas, dan informatif..."
                               class="w-full text-xl sm:text-2xl font-black text-[#365e3e] placeholder-gray-300 border-0 border-b-2 border-gray-200 focus:border-[#365e3e] focus:outline-none pb-3 bg-transparent">
                        <p class="text-[11px] text-gray-400 mt-1.5 font-mono">
                            URL: {{ url('/berita') }}/<span id="slug-preview" class="text-[#d97d25]">{{ $article->slug ?? 'judul-artikel-anda' }}</span>
                        </p>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold text-gray-400 uppercase tracking-wider mb-2">Isi Artikel Lengkap (ID) *</label>
                        <div id="editor-id">{!! old('content_id', $article->content_id ?? '') !!}</div>
                        <textarea name="content_id" id="input-content-id" class="hidden">{{ old('content_id', $article->content_id ?? '') }}</textarea>
                    </div>
                </div>

                <!-- ENGLISH PANEL -->
                <div id="panel-en" class="space-y-5 hidden">
                    <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                        Versi Bahasa Inggris bersifat <strong>opsional</strong>. Jika dikosongkan, sistem otomatis menampilkan versi Bahasa Indonesia.
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-gray-400 uppercase tracking-wider mb-1.5">Article Title (English)</label>
                        <input type="text"
                               name="title_en"
                               value="{{ old('title_en', $article->title_en ?? '') }}"
                               placeholder="Write English headline (optional)..."
                               class="w-full text-xl sm:text-2xl font-black text-[#365e3e] placeholder-gray-300 border-0 border-b-2 border-gray-200 focus:border-[#365e3e] focus:outline-none pb-3 bg-transparent">
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold text-gray-400 uppercase tracking-wider mb-2">Article Body (English)</label>
                        <div id="editor-en">{!! old('content_en', $article->content_en ?? '') !!}</div>
                        <textarea name="content_en" id="input-content-en" class="hidden">{{ old('content_en', $article->content_en ?? '') }}</textarea>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT 4 COLS: PUBLISHING & MEDIA SIDEBAR -->
        <div class="lg:col-span-4 space-y-5 sticky top-24">
            
            <!-- Featured Cover Image -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                <div>
                    <h3 class="text-xs font-extrabold text-[#365e3e] uppercase tracking-wider">Foto Utama (Cover Artikel)</h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">Otomatis dikompres ke WebP agar ringan dimuat.</p>
                </div>

                <div class="relative rounded-2xl overflow-hidden border-2 border-dashed border-gray-200 bg-gray-50 aspect-[16/10] flex items-center justify-center group cursor-pointer"
                     onclick="document.getElementById('cover-input').click()">
                    <img id="cover-preview"
                         src="{{ $article && $article->image ? $article->image : '' }}"
                         alt="Preview Cover"
                         class="w-full h-full object-cover {{ $article && $article->image ? '' : 'hidden' }}">
                    <div id="cover-placeholder" class="text-center p-4 {{ $article && $article->image ? 'hidden' : '' }}">
                        <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-xs font-bold text-[#365e3e] block">Klik untuk Pilih Foto Cover</span>
                        <span class="text-[10px] text-gray-400">JPG, PNG, WEBP (Maks 10MB)</span>
                    </div>
                </div>

                <input type="file"
                       id="cover-input"
                       name="image"
                       accept="image/*"
                       {{ $article ? '' : 'required' }}
                       onchange="previewCoverImage(this)"
                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#365e3e]/10 file:text-[#365e3e] hover:file:bg-[#365e3e]/20">
            </div>

            <!-- Publishing Metadata -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                <h3 class="text-xs font-extrabold text-[#365e3e] uppercase tracking-wider">Pengaturan Publikasi</h3>
                
                <div>
                    <label class="block text-[11px] font-bold text-gray-600 mb-1.5">Tanggal Rilis</label>
                    <input type="datetime-local"
                           name="published_at"
                           value="{{ old('published_at', $article && $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs bg-gray-50 focus:bg-white focus:border-[#365e3e] focus:outline-none">
                </div>

                <div class="p-3.5 rounded-2xl bg-[#365e3e]/5 border border-[#365e3e]/15 text-[11px] text-gray-600 space-y-1.5">
                    <div class="font-bold text-[#365e3e]">Tips Penulisan Standar Media:</div>
                    <ul class="list-disc pl-4 space-y-1 font-light">
                        <li>Gunakan <strong>Heading 2 / 3</strong> untuk sub-bab artikel panjang.</li>
                        <li>Gunakan ikon <strong>Kutipan (")</strong> untuk pernyataan narasumber.</li>
                        <li>Klik ikon <strong>Gambar</strong> pada toolbar untuk menyisipkan foto lapangan di tengah artikel.</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    const toolbarOptions = [
        [{ 'header': [1, 2, 3, 4, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'align': [] }],
        ['blockquote', 'code-block'],
        ['link', 'image', 'video'],
        ['clean']
    ];

    function createImageHandler(quillInstance) {
        return function() {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
            input.click();

            input.onchange = async () => {
                const file = input.files[0];
                if (!file) return;

                const formData = new FormData();
                formData.append('image', file);
                formData.append('_token', '{{ csrf_token() }}');

                try {
                    const res = await fetch('{{ route("admin.news.upload-image") }}', {
                        method: 'POST',
                        body: formData,
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (data.url) {
                        const range = quillInstance.getSelection(true);
                        quillInstance.insertEmbed(range.index, 'image', data.url);
                        quillInstance.setSelection(range.index + 1);
                    } else {
                        alert('Gagal mengunggah gambar.');
                    }
                } catch (err) {
                    console.error(err);
                    alert('Terjadi kesalahan saat mengunggah gambar.');
                }
            };
        };
    }

    const quillId = new Quill('#editor-id', {
        theme: 'snow',
        placeholder: 'Mulai tulis berita, laporan lapangan, atau artikel opini Anda di sini...',
        modules: {
            toolbar: {
                container: toolbarOptions,
                handlers: {
                    image: function() { createImageHandler(quillId)(); }
                }
            }
        }
    });

    const quillEn = new Quill('#editor-en', {
        theme: 'snow',
        placeholder: 'Write English version here (optional)...',
        modules: {
            toolbar: {
                container: toolbarOptions,
                handlers: {
                    image: function() { createImageHandler(quillEn)(); }
                }
            }
        }
    });

    function updateStats() {
        const text = quillId.getText().trim();
        const words = text ? text.split(/\s+/).length : 0;
        document.getElementById('word-count').textContent = words;
        document.getElementById('read-time').textContent = Math.max(1, Math.ceil(words / 180));
    }
    quillId.on('text-change', updateStats);
    updateStats();

    document.getElementById('editorial-form').addEventListener('submit', function(e) {
        const htmlId = quillId.root.innerHTML;
        const plainId = quillId.getText().trim();
        if (!plainId) {
            e.preventDefault();
            alert('Isi artikel (Bahasa Indonesia) tidak boleh kosong.');
            return;
        }
        document.getElementById('input-content-id').value = htmlId;

        const plainEn = quillEn.getText().trim();
        document.getElementById('input-content-en').value = plainEn ? quillEn.root.innerHTML : '';
    });

    function switchLangTab(lang) {
        const panelId = document.getElementById('panel-id');
        const panelEn = document.getElementById('panel-en');
        const btnId = document.getElementById('tab-btn-id');
        const btnEn = document.getElementById('tab-btn-en');

        if (lang === 'id') {
            panelId.classList.remove('hidden');
            panelEn.classList.add('hidden');
            btnId.className = 'px-4 py-2 rounded-xl text-xs font-extrabold transition bg-[#365e3e] text-white shadow-sm';
            btnEn.className = 'px-4 py-2 rounded-xl text-xs font-bold transition bg-gray-100 text-gray-600 hover:bg-gray-200';
        } else {
            panelEn.classList.remove('hidden');
            panelId.classList.add('hidden');
            btnEn.className = 'px-4 py-2 rounded-xl text-xs font-extrabold transition bg-[#365e3e] text-white shadow-sm';
            btnId.className = 'px-4 py-2 rounded-xl text-xs font-bold transition bg-gray-100 text-gray-600 hover:bg-gray-200';
        }
    }

    function updateSlugPreview(val) {
        const slug = val.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        document.getElementById('slug-preview').textContent = slug || 'judul-artikel-anda';
    }

    function previewCoverImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('cover-preview');
                const placeholder = document.getElementById('cover-placeholder');
                img.src = e.target.result;
                img.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
