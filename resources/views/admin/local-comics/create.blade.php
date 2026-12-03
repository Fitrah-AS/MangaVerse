@extends('layouts.admin')

@section('title', 'Tambah Komik Lokal')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.local-comics.index') }}" class="text-xs text-mv-primary hover:underline">← Kembali ke Daftar Komik Lokal</a>
        <h1 class="text-2xl font-bold text-white mt-2">Tambah Komik Lokal Baru</h1>
        <p class="text-sm text-mv-muted mt-1">Isi detail komik dan unggah gambar cover. Setelah disimpan, Anda dapat mengunggah chapter-nya.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-xs text-rose-300 space-y-1">
            @foreach($errors->all() as $err)
                <p>• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <div class="max-w-3xl bg-mv-card border border-mv-border rounded-2xl p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.local-comics.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs text-mv-muted mb-1.5">Judul Komik *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Legenda Pendekar Nusantara"
                           class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs text-mv-muted mb-1.5">Tipe Komik *</label>
                    <select name="comic_type" required class="w-full h-11 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                        <option value="manga" @selected(old('comic_type') === 'manga')>Manga (Jepang)</option>
                        <option value="manhwa" @selected(old('comic_type') === 'manhwa')>Manhwa (Korea)</option>
                        <option value="manhua" @selected(old('comic_type') === 'manhua')>Manhua (Tiongkok)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-mv-muted mb-1.5">Status *</label>
                    <select name="status" required class="w-full h-11 px-3 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                        <option value="ongoing" @selected(old('status') === 'ongoing')>Ongoing</option>
                        <option value="completed" @selected(old('status') === 'completed')>Completed</option>
                        <option value="hiatus" @selected(old('status') === 'hiatus')>Hiatus</option>
                        <option value="cancelled" @selected(old('status') === 'cancelled')>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-mv-muted mb-1.5">Tahun Rilis</label>
                    <input type="number" name="release_year" value="{{ old('release_year', date('Y')) }}" min="1950" max="{{ date('Y') + 1 }}"
                           class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs text-mv-muted mb-1.5">Rating (0 – 10)</label>
                    <input type="number" step="0.1" name="rating" value="{{ old('rating', '8.5') }}" min="0" max="10"
                           class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs text-mv-muted mb-1.5">Author (pisahkan koma)</label>
                    <input type="text" name="authors" value="{{ old('authors') }}" placeholder="Contoh: Raka Pratama"
                           class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs text-mv-muted mb-1.5">Artist (pisahkan koma)</label>
                    <input type="text" name="artists" value="{{ old('artists') }}" placeholder="Contoh: Studio Nusantara"
                           class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs text-mv-muted mb-1.5">Genre (pisahkan koma)</label>
                    <input type="text" name="genres" value="{{ old('genres', 'Action, Adventure, Fantasy') }}"
                           placeholder="Contoh: Action, Fantasy, Mystery"
                           class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                    @if($genres->isNotEmpty())
                        <p class="text-[11px] text-mv-muted mt-1">
                            Saran genre aktif: {{ $genres->pluck('name')->take(8)->implode(', ') }}
                        </p>
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs text-mv-muted mb-1.5">Judul Alternatif (pisahkan koma, opsional)</label>
                    <input type="text" name="alt_titles" value="{{ old('alt_titles') }}" placeholder="Contoh: Nusantara Blade"
                           class="w-full h-11 px-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs text-mv-muted mb-1.5">Sinopsis</label>
                    <textarea name="synopsis" rows="4" placeholder="Ceritakan ringkasan cerita komik ini..."
                              class="w-full p-3.5 rounded-xl bg-mv-bg border border-mv-border text-sm text-white">{{ old('synopsis') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-mv-muted mb-1.5">Gambar Cover (JPG / PNG / WebP, maks. 4 MB • Rasio ideal 2:3)</label>
                    <div class="rounded-2xl border-2 border-dashed border-mv-primary/50 hover:border-mv-primary bg-mv-bg/80 p-4 transition-colors"
                         style="border: 2px dashed rgba(182, 255, 0, 0.55); border-radius: 16px; padding: 16px;">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                            <img id="cover-preview-thumb" src="" alt="Preview Cover"
                                 class="hidden w-20 h-30 rounded-xl object-cover border border-mv-border shrink-0"
                                 style="width: 80px; height: 120px; object-fit: cover; flex-shrink: 0;">
                            <div class="flex-1 min-w-0">
                                <input type="file" name="cover" id="local-cover-input" accept="image/jpeg,image/png,image/webp"
                                       onchange="const f=this.files?.[0]; const lbl=document.getElementById('cover-file-label'); const img=document.getElementById('cover-preview-thumb'); if(f){lbl.textContent='File dipilih: '+f.name; const r=new FileReader(); r.onload=e=>{img.src=e.target.result; img.classList.remove('hidden');}; r.readAsDataURL(f);} else {lbl.textContent='Belum ada gambar dipilih.'; img.classList.add('hidden');}"
                                       class="w-full text-xs text-white file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border file:border-mv-primary file:text-xs file:font-bold file:bg-mv-primary file:text-[#0B0C0F] hover:file:bg-mv-primary-hover file:shadow-md file:cursor-pointer cursor-pointer">
                                <p id="cover-file-label" class="text-[11px] text-mv-muted mt-2">
                                    Klik tombol <strong>Choose File</strong> di atas untuk memilih gambar cover komik.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 text-sm text-white cursor-pointer">
                <input type="checkbox" name="is_published" value="1" checked class="rounded bg-mv-bg border-mv-border text-mv-primary">
                <span>Publikasikan langsung di Katalog &amp; Beranda</span>
            </label>

            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-sm font-extrabold text-[#0B0C0F] transition-colors">
                    Simpan Komik &amp; Lanjut Upload Chapter
                </button>
            </div>
        </form>
    </div>
@endsection
