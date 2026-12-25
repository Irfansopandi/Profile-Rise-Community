@extends('admin.adminlayout.admin')

@section('title', 'Edit Berita | Rise Admin')

@section('content')
@php
    $inputClass = 'mt-1 block w-full rounded-xl border border-[#D0D5DD] bg-white px-3 py-2.5 text-sm text-[#101828] shadow-sm placeholder:text-[#98A2B3] focus:border-[#003EC3] focus:outline-none focus:ring-2 focus:ring-[#003EC3]/50';
    $labelClass = 'text-sm font-medium text-[#344054]';

    // Setelah gagal validasi, ikuti pilihan terakhir; kalau tidak, ikuti data di database
    $publishedChecked = old() ? (bool) old('is_published') : (bool) $news->is_published;
@endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
<style>
    #editorWrap .ql-toolbar.ql-snow {
        border: 0;
        border-bottom: 1px solid #E4EAF2;
        background: #F5F8FC;
        padding: 10px 14px;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    #editorWrap .ql-container.ql-snow { border: 0; font-family: inherit; }
    #editorWrap .ql-editor {
        min-height: 420px;
        padding: 20px 24px;
        font-size: 16px;
        line-height: 1.8;
        color: #101828;
    }
    #editorWrap .ql-editor.ql-blank::before {
        left: 24px;
        right: 24px;
        font-style: normal;
        color: #98A2B3;
    }
    #editorWrap .ql-editor h2 { font-size: 1.5rem; font-weight: 800; margin: 1.25em 0 .5em; }
    #editorWrap .ql-editor h3 { font-size: 1.2rem; font-weight: 700; margin: 1.1em 0 .4em; }
    #editorWrap .ql-editor blockquote {
        border-left: 4px solid #003EC3;
        background: #F5F8FC;
        color: #475467;
        margin: 1em 0;
        padding: .6em 1em;
    }
    #editorWrap .ql-editor a { color: #003EC3; }
    #editorWrap .ql-snow .ql-stroke { stroke: #475467; }
    #editorWrap .ql-snow .ql-fill { fill: #475467; }
    #editorWrap .ql-snow.ql-toolbar button:hover .ql-stroke,
    #editorWrap .ql-snow.ql-toolbar button.ql-active .ql-stroke { stroke: #003EC3; }
    #editorWrap .ql-snow.ql-toolbar button:hover .ql-fill,
    #editorWrap .ql-snow.ql-toolbar button.ql-active .ql-fill { fill: #003EC3; }
    #editorWrap .ql-snow.ql-toolbar .ql-picker-label:hover,
    #editorWrap .ql-snow.ql-toolbar .ql-picker-label.ql-active { color: #003EC3; }
</style>

<form id="newsForm" action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="min-h-screen bg-[#F5F8FC] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- Header --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-extrabold text-[#101828]">Edit Berita</h1>
                        @if ($news->is_published)
                            <span class="rounded-full bg-[#003EC3] px-3 py-1 text-xs font-bold text-white">Terbit</span>
                        @else
                            <span class="rounded-full bg-[#EAF0F8] px-3 py-1 text-xs font-bold text-[#475467]">Draft</span>
                        @endif
                    </div>
                    <p class="text-sm text-[#667085]">
                        Terakhir diperbarui {{ $news->updated_at?->diffForHumans() ?? '-' }}.
                    </p>
                </div>
                <a href="{{ auth()->user()?->role === 'admin' ? route('admin.news.index') : route('admin.news.mine') }}"
                   class="inline-flex w-fit items-center rounded-full border border-[#D0D5DD] bg-white px-4 py-2 text-sm font-semibold text-[#344054] transition hover:bg-[#F5F8FC]">
                    &larr; Kembali ke daftar
                </a>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col gap-6 lg:flex-row lg:items-start">

                {{-- KOLOM TULIS --}}
                <div class="min-w-0 flex-1 space-y-5">

                    {{-- Judul --}}
                    <div class="rounded-2xl border border-[#E4EAF2] bg-white px-5 py-4 shadow-sm">
                        <label for="title" class="sr-only">Judul Berita</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $news->title) }}" required
                               placeholder="Tulis judul berita di sini..."
                               class="block w-full border-0 bg-transparent p-0 text-2xl font-extrabold leading-snug text-[#101828] placeholder:text-[#98A2B3] focus:outline-none focus:ring-0 sm:text-3xl">
                    </div>

                    {{-- Ringkasan --}}
                    <div class="rounded-2xl border border-[#E4EAF2] bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <label for="excerpt" class="{{ $labelClass }}">Ringkasan (Excerpt)</label>
                            <button type="button" id="autoExcerpt"
                                    class="rounded-full px-3 py-1 text-xs font-semibold text-[#003EC3] transition hover:bg-[#003EC3]/10">
                                Buat dari isi
                            </button>
                        </div>
                        <textarea name="excerpt" id="excerpt" rows="3" required
                                  placeholder="Satu atau dua kalimat yang menggambarkan isi berita..."
                                  class="{{ $inputClass }}">{{ old('excerpt', $news->excerpt) }}</textarea>
                        <p class="mt-1 text-right text-xs text-[#667085]"><span id="excerptCount">0</span> karakter</p>
                    </div>

                    {{-- Editor isi berita --}}
                    <div>
                        <div id="editorWrap" class="overflow-hidden rounded-2xl border border-[#E4EAF2] bg-white shadow-sm focus-within:border-[#003EC3] focus-within:ring-2 focus-within:ring-[#003EC3]/30">
                            <div id="toolbar">
                                <span class="ql-formats">
                                    <select class="ql-header">
                                        <option value="2">Subjudul</option>
                                        <option value="3">Subjudul kecil</option>
                                        <option selected>Paragraf</option>
                                    </select>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-bold" type="button"></button>
                                    <button class="ql-italic" type="button"></button>
                                    <button class="ql-underline" type="button"></button>
                                    <button class="ql-strike" type="button"></button>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-list" value="ordered" type="button"></button>
                                    <button class="ql-list" value="bullet" type="button"></button>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-blockquote" type="button"></button>
                                    <button class="ql-link" type="button"></button>
                                </span>
                                <span class="ql-formats">
                                    <select class="ql-align"></select>
                                </span>
                                <span class="ql-formats">
                                    <button class="ql-clean" type="button"></button>
                                </span>
                            </div>
                            <div id="editor"></div>
                        </div>

                        <input type="hidden" name="content" id="contentInput">

                        <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs text-[#667085]">
                            <p id="contentError" class="hidden font-semibold text-red-600">Isi berita belum diisi.</p>
                            @error('content')
                                <p class="font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="ml-auto"><span id="wordCount">0</span> kata &middot; sekitar <span id="readTime">1</span> menit baca</p>
                        </div>
                    </div>
                </div>

                {{-- KOLOM PENGATURAN --}}
                <aside class="w-full shrink-0 space-y-5 lg:sticky lg:top-6 lg:w-80">

                    {{-- Publikasi --}}
                    <div class="space-y-4 rounded-2xl border border-[#E4EAF2] bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-[#101828]">Publikasi</h2>

                        @if(auth()->user()?->role === 'admin')
                            <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-[#E4EAF2] bg-[#F5F8FC] px-4 py-3">
                                <span>
                                    <span class="block text-sm font-semibold text-[#101828]">Publikasikan</span>
                                    <span class="block text-xs text-[#667085]">Matikan untuk menyimpan sebagai draft.</span>
                                </span>
                                <input type="checkbox" name="is_published" value="1" class="peer sr-only" @checked($publishedChecked)>
                                <span class="relative h-6 w-11 shrink-0 rounded-full bg-[#D0D5DD] transition after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:bg-[#003EC3] peer-checked:after:translate-x-5"></span>
                            </label>
                        @else
                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
                                <p class="text-sm font-bold text-amber-800">
                                    {{ ($news->moderation_status ?? 'published') === 'deletion_pending'
                                        ? 'Penghapusan menunggu persetujuan admin'
                                        : 'Perubahan menunggu persetujuan admin' }}
                                </p>
                            </div>
                        @endif

                        <div>
                            <label for="published_at" class="{{ $labelClass }}">Tanggal Publikasi</label>
                            <input type="date" name="published_at" id="published_at"
                                   value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}"
                                   class="{{ $inputClass }}">
                        </div>

                        <button type="submit" id="submitBtn"
                                class="w-full cursor-pointer rounded-full bg-[#003EC3] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0034A3] disabled:cursor-not-allowed disabled:opacity-60">
                            Perbarui Berita
                        </button>
                        <a href="{{ auth()->user()?->role === 'admin' ? route('admin.news.index') : route('admin.news.mine') }}"
                           class="block text-center text-sm font-medium text-[#667085] hover:underline">Batal</a>
                    </div>

                    {{-- Thumbnail --}}
                    <div class="space-y-3 rounded-2xl border border-[#E4EAF2] bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-[#101828]">Thumbnail</h2>

                        @if ($news->image)
                            <div id="currentThumb">
                                <p class="mb-1 text-xs font-semibold text-[#667085]">Gambar saat ini</p>
                                <div class="overflow-hidden rounded-xl border border-[#E4EAF2]">
                                    <img src="{{ Storage::url($news->image) }}" alt="{{ $news->title }}"
                                         class="aspect-video w-full object-cover">
                                </div>
                            </div>
                        @endif

                        <div id="thumbBox" class="hidden">
                            <p class="mb-1 text-xs font-semibold text-[#003EC3]">Gambar baru (belum disimpan)</p>
                            <div class="overflow-hidden rounded-xl border border-[#003EC3]">
                                <img id="thumbPreview" src="" alt="Pratinjau thumbnail baru" class="aspect-video w-full object-cover">
                            </div>
                        </div>

                        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="block w-full text-sm text-[#475467] file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-[#003EC3] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white">
                        <p class="text-xs text-[#667085]">Pilih file hanya jika ingin mengganti. JPEG, PNG, atau WebP, maksimal 2 MB.</p>
                        <p id="thumbError" class="hidden text-xs font-semibold text-red-600"></p>
                        <button type="button" id="thumbRemove"
                                class="hidden rounded-full px-3 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                            Batalkan gambar baru
                        </button>
                    </div>

                    {{-- Detail --}}
                    <div class="space-y-4 rounded-2xl border border-[#E4EAF2] bg-white p-5 shadow-sm">
                        <h2 class="font-bold text-[#101828]">Detail</h2>

                        <div>
                            <label for="category" class="{{ $labelClass }}">Kategori</label>
                            <input type="text" name="category" id="category" value="{{ old('category', $news->category) }}" required
                                   list="categoryList" placeholder="Event, Update, Activity" class="{{ $inputClass }}">
                            <datalist id="categoryList">
                                <option value="Event">
                                <option value="Update">
                                <option value="Activity">
                            </datalist>
                        </div>

                        <div>
                            <label for="author_name" class="{{ $labelClass }}">Pembuat / Penulis</label>
                            <input type="text" name="author_name" id="author_name"
                                   value="{{ old('author_name', $news->author_name) }}"
                                   placeholder="Tim Redaksi RISE" class="{{ $inputClass }}">
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    (function () {
        const form         = document.getElementById('newsForm');
        const contentInput = document.getElementById('contentInput');
        const contentError = document.getElementById('contentError');
        const submitBtn    = document.getElementById('submitBtn');
        const wordCountEl  = document.getElementById('wordCount');
        const readTimeEl   = document.getElementById('readTime');
        const excerpt      = document.getElementById('excerpt');
        const excerptCount = document.getElementById('excerptCount');
        const imageInput   = document.getElementById('image');
        const currentThumb = document.getElementById('currentThumb'); // bisa null
        const thumbBox     = document.getElementById('thumbBox');
        const thumbPreview = document.getElementById('thumbPreview');
        const thumbError   = document.getElementById('thumbError');
        const thumbRemove  = document.getElementById('thumbRemove');

        let dirty = false;
        let submitting = false;

        // ---------- Editor ----------
        const quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Mulai menulis berita di sini...',
            modules: { toolbar: '#toolbar' },
        });

        // Berita lama yang berupa teks biasa diubah jadi paragraf
        function toEditorHtml(raw) {
            if (!raw) return '';
            if (/<\/?[a-z][\s\S]*>/i.test(raw)) return raw;
            const esc = raw.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            return esc.split(/\n{2,}/).map(function (p) {
                return '<p>' + p.replace(/\n/g, '<br>') + '</p>';
            }).join('');
        }

        const initial = toEditorHtml(@json(old('content', $news->content)));
        if (initial) {
            quill.clipboard.dangerouslyPasteHTML(initial);
        }

        function updateWordCount() {
            const text  = quill.getText().trim();
            const words = text ? text.split(/\s+/).filter(Boolean).length : 0;
            wordCountEl.textContent = words;
            readTimeEl.textContent  = Math.max(1, Math.ceil(words / 200));
        }
        updateWordCount();

        // Didaftarkan setelah isi awal dimuat, supaya tidak dianggap "sudah diubah"
        quill.on('text-change', function () {
            updateWordCount();
            contentError.classList.add('hidden');
            dirty = true;
        });

        // ---------- Ringkasan ----------
        function updateExcerptCount() {
            excerptCount.textContent = excerpt.value.length;
        }
        updateExcerptCount();
        excerpt.addEventListener('input', updateExcerptCount);

        document.getElementById('autoExcerpt').addEventListener('click', function () {
            const text = quill.getText().replace(/\s+/g, ' ').trim();
            if (!text) return;
            if (excerpt.value.trim() && !confirm('Ganti ringkasan dengan yang dibuat otomatis dari isi berita?')) return;
            excerpt.value = text.length > 160 ? text.slice(0, 160).replace(/\s+\S*$/, '') + '...' : text;
            updateExcerptCount();
            dirty = true;
        });

        // ---------- Thumbnail ----------
        function resetThumb() {
            imageInput.value = '';
            thumbPreview.src = '';
            thumbBox.classList.add('hidden');
            thumbRemove.classList.add('hidden');
            if (currentThumb) currentThumb.classList.remove('hidden');
        }

        imageInput.addEventListener('change', function () {
            thumbError.classList.add('hidden');
            const file = imageInput.files[0];
            if (!file) { resetThumb(); return; }

            if (file.size > 2 * 1024 * 1024) {
                resetThumb();
                thumbError.textContent = 'Ukuran gambar melebihi 2 MB.';
                thumbError.classList.remove('hidden');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                thumbPreview.src = e.target.result;
                thumbBox.classList.remove('hidden');
                thumbRemove.classList.remove('hidden');
                if (currentThumb) currentThumb.classList.add('hidden');
            };
            reader.readAsDataURL(file);
            dirty = true;
        });

        thumbRemove.addEventListener('click', resetThumb);

        // ---------- Submit ----------
        form.addEventListener('submit', function (e) {
            if (quill.getText().trim().length === 0) {
                e.preventDefault();
                contentError.classList.remove('hidden');
                quill.focus();
                return;
            }
            contentInput.value = quill.getSemanticHTML();
            submitting = true;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        });

        // ---------- Peringatan keluar halaman ----------
        form.addEventListener('input', function () { dirty = true; });
        window.addEventListener('beforeunload', function (e) {
            if (dirty && !submitting) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    })();
</script>
@endsection