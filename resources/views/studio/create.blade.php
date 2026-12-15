@extends('layouts.portal')

@section('title', 'Studio Penulis | SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Studio Penulis</h1>
    <a href="{{ route('library') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded border border-portal-outline bg-portal-card text-on-portal-surface font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">
      <span class="whitespace-nowrap">Perpustakaan Saya</span>
    </a>
  </div>

  <!-- Studio Penulis ? Terbitkan Bab Baru -->
  <section aria-label="Studio Penulis" class="rounded-lg border border-portal-outline bg-portal-card p-gutter-xl flex flex-col gap-gutter-lg">
    <div class="flex items-center justify-between border-b border-portal-outline pb-gutter-md gap-gutter-md flex-wrap">
      <div class="flex flex-col gap-gutter-xs">
        <h2 class="font-title text-headline-md text-on-portal-surface">Studio Penulis ? Terbitkan Bab Baru</h2>
        <p class="font-body text-body-sm text-portal-muted">Publikasikan bab lanjutan atau draf novel terbaru langsung ke katalog SeakuNovel.</p>
      </div>
      <span id="draft-badge" class="hidden px-gutter-md py-1 rounded-full bg-portal-tint text-on-portal-tint font-label text-label-sm"></span>
    </div>

    <form action="{{ route('studio.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl" x-data="{ submitting: false }" @submit="submitting = true">
      @csrf
      <!-- Left: Book Cover Info -->
      <div class="lg:col-span-4 flex flex-col gap-gutter-sm">
        <span id="cover-label" class="font-label text-label-lg text-on-portal-surface">Sampul Novel</span>
        <label for="cover_image" x-data="{ coverName: '' }" @change="coverName = $event.target.files[0]?.name || ''" class="aspect-[3/4] rounded-lg border-2 border-dashed border-portal-outline bg-portal-surface flex flex-col items-center justify-center gap-gutter-sm p-gutter-lg text-center cursor-pointer hover:border-portal-blue transition-colors duration-state-change">
          <input id="cover_image" type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" class="hidden" aria-describedby="cover-help">
          <span class="w-12 h-12 rounded-full bg-portal-tint text-portal-blue flex items-center justify-center" aria-hidden="true">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">image</span>
          </span>
          <span class="font-label text-label-lg text-on-portal-surface">Unggah Sampul</span>
          <span class="font-body text-body-sm text-portal-muted">Pilih gambar sampul, atau biarkan kosong agar dibuat otomatis dari genre.</span>
          <span x-show="coverName" x-cloak x-text="coverName" class="font-body text-body-sm text-on-portal-surface truncate max-w-full"></span>
          <span id="cover-help" class="font-body text-body-sm text-portal-muted">JPG/PNG/WebP, maks 2 MB. Kosongkan untuk sampul genre otomatis.</span>
        </label>
        @error('cover_image')
          <span class="font-label text-label-sm text-danger">{{ $message }}</span>
        @enderror
      </div>

      <!-- Right: Structured Inputs & Rich-Text Editor -->
      <div class="lg:col-span-8 flex flex-col gap-gutter-md">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-portal-surface">Judul Novel</span>
            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Catatan Penjaga Mercusuar" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
            @error('title')
              <span class="font-label text-label-sm text-danger">{{ $message }}</span>
            @enderror
          </label>

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-portal-surface">Genre</span>
            <select name="genre" required class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
              @foreach(['Fantasi', 'Romansa', 'Sci-Fi', 'Misteri', 'Slice of Life'] as $genre)
                <option value="{{ $genre }}" {{ old('genre') === $genre ? 'selected' : '' }}>{{ $genre }}</option>
              @endforeach
            </select>
            @error('genre')
              <span class="font-label text-label-sm text-danger">{{ $message }}</span>
            @enderror
          </label>
        </div>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-portal-surface">Sinopsis Singkat</span>
          <textarea id="studio-synopsis" name="synopsis" rows="2" required placeholder="Ceritakan premis singkat novel Anda..." class="px-gutter-md py-gutter-sm rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">{{ old('synopsis') }}</textarea>
          @error('synopsis')
            <span class="font-label text-label-sm text-danger">{{ $message }}</span>
          @enderror
        </label>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-portal-surface">Judul Bab</span>
          <input id="studio-chapter-title" type="text" name="chapter_title" value="{{ old('chapter_title') }}" required placeholder="Contoh: Bab 1: Lentera di Puncak Menara" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
          @error('chapter_title')
            <span class="font-label text-label-sm text-danger">{{ $message }}</span>
          @enderror
        </label>

        <div class="flex flex-col gap-gutter-xs" x-data="{
                count: 0,
                initEditor(el) {
                  const update = () => { this.count = el.value.trim() === '' ? 0 : el.value.trim().split(/\s+/).filter(Boolean).length; };
                  el.addEventListener('input', update);
                  update();
                }
              }">
          <div class="flex items-center justify-between gap-gutter-sm">
            <label for="studio-editor" class="font-label text-label-lg text-on-portal-surface">Isi Cerita</label>
            <span class="font-label text-label-sm text-portal-muted tabular-nums" x-text="count + ' kata'">0 kata</span>
          </div>
          <div class="rounded border border-portal-outline bg-portal-surface overflow-hidden">
            <div class="px-gutter-md py-gutter-xs border-b border-portal-outline bg-portal-card flex items-center gap-gutter-sm text-portal-secondary">
              <button type="button" aria-label="Tebal" title="Tebal" class="p-2 min-w-10 min-h-10 inline-flex items-center justify-center rounded hover:bg-portal-surface" onclick="wrapSelection('studio-editor','**','**')"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">format_bold</span></button>
              <button type="button" aria-label="Miring" title="Miring" class="p-2 min-w-10 min-h-10 inline-flex items-center justify-center rounded hover:bg-portal-surface" onclick="wrapSelection('studio-editor','*','*')"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">format_italic</span></button>
              <button type="button" aria-label="Kutipan" title="Kutipan" class="p-2 min-w-10 min-h-10 inline-flex items-center justify-center rounded hover:bg-portal-surface" onclick="prefixSelection('studio-editor','> ')"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">format_quote</span></button>
            </div>
            <textarea name="chapter_content" id="studio-editor" rows="8" required placeholder="Tulis isi bab pertama Anda di sini..." class="w-full px-gutter-md py-gutter-sm border-0 bg-portal-surface text-on-portal-surface font-body text-body-md focus:ring-0 focus:outline-none" x-init="initEditor($el)">{{ old('chapter_content') }}</textarea>
          </div>
          @error('chapter_content')
            <span class="font-label text-label-sm text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="flex justify-end gap-gutter-md pt-gutter-xs flex-wrap">
          <button type="submit" :disabled="submitting" class="px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change disabled:opacity-60 disabled:cursor-not-allowed">
            <span x-text="submitting ? 'Memproses?' : 'Terbitkan Bab'">Terbitkan Bab</span>
          </button>
        </div>
      </div>
    </form>
  </section>

  <!-- Karya Saya + Tambah Bab -->
  <section aria-label="Karya Saya" class="flex flex-col gap-gutter-lg">
    <div class="flex flex-col gap-gutter-xs">
      <h2 class="font-title text-headline-md text-on-portal-surface">Karya Saya ({{ $myNovels->count() }})</h2>
      <p class="font-body text-body-sm text-portal-muted">Tambahkan bab lanjutan untuk setiap novel yang sudah terbit.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md">
      @forelse($myNovels as $novel)
        <article class="p-gutter-md rounded-lg border border-portal-outline bg-portal-card flex flex-col gap-gutter-md">
          <div class="flex items-center gap-gutter-md">
            <a href="{{ route('novels.show', $novel->slug) }}" class="relative w-16 h-24 rounded overflow-hidden book-spine bg-gradient-to-br {{ $novel->cover_gradient }} p-1.5 flex flex-col justify-between text-white shrink-0" aria-label="{{ $novel->title }}">
              @if($novel->cover_url)
                <img src="{{ $novel->cover_url }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 w-full h-full object-cover {{ $novel->genre === 'Misteri' ? 'object-[30%_center]' : '' }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-black/10" aria-hidden="true"></div>
              @endif
              <span class="relative z-10 font-label text-label-sm">SeakuNovel</span>
              <span class="relative z-10 font-headline text-body-sm font-bold leading-snug line-clamp-2">{{ $novel->title }}</span>
            </a>
            <div class="flex flex-col gap-gutter-xs min-w-0 flex-1">
              <span class="font-label text-label-sm text-on-portal-tint">{{ $novel->genre }}</span>
              <h3 class="font-title text-title-md text-on-portal-surface truncate" title="{{ $novel->title }}">
                <a href="{{ route('novels.show', $novel->slug) }}" class="hover:text-primary-rich">{{ $novel->title }}</a>
              </h3>
              <p class="font-body text-body-sm text-portal-muted">{{ $novel->chapters_count }} Bab ? {{ $novel->formatted_views }} dibaca</p>
            </div>
            <a href="{{ route('novels.read', [$novel->slug, 1]) }}" class="px-gutter-md py-gutter-xs min-h-10 inline-flex items-center justify-center rounded bg-portal-tint text-on-portal-tint font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change shrink-0 whitespace-nowrap">Baca</a>
          </div>

          <form action="{{ route('studio.novels.cover', $novel->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-gutter-xs border-t border-portal-outline pt-gutter-md">
            @csrf
            <label class="flex flex-wrap items-center gap-gutter-sm">
              <span class="font-label text-label-sm text-portal-muted">Ganti Sampul</span>
              <input type="file" name="cover_{{ $novel->id }}" accept="image/jpeg,image/png,image/webp" class="flex-1 min-w-[160px] min-h-10 px-gutter-sm py-gutter-xs rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-sm focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
              <button type="submit" class="px-gutter-md py-gutter-xs min-h-10 inline-flex items-center justify-center rounded bg-portal-tint text-on-portal-tint font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change whitespace-nowrap">Unggah</button>
            </label>
            @error('cover_'.$novel->id)
              <span class="font-label text-label-sm text-danger">{{ $message }}</span>
            @enderror
          </form>

          <form action="{{ route('studio.chapters.store', $novel->id) }}" method="POST" class="flex flex-col gap-gutter-sm border-t border-portal-outline pt-gutter-md" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <span class="font-label text-label-lg text-on-portal-surface">Tambah Bab Baru</span>
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-portal-muted">Judul Bab</span>
              <input type="text" name="title_{{ $novel->id }}" value="{{ old('title_'.$novel->id) }}" required placeholder="Contoh: Lentera di Puncak Menara" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
              @error('title_'.$novel->id)
                <span class="font-label text-label-sm text-danger">{{ $message }}</span>
              @enderror
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-sm text-portal-muted">Isi Cerita</span>
                <span class="inline-flex items-center gap-1">
                  <button type="button" aria-label="Tebal" class="px-2 min-h-10 inline-flex items-center rounded border border-portal-outline bg-portal-card text-portal-secondary hover:bg-portal-surface" onclick="wrapSelection('chapter-content-{{ $novel->id }}','**','**')"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">format_bold</span></button>
                  <button type="button" aria-label="Miring" class="px-2 min-h-10 inline-flex items-center rounded border border-portal-outline bg-portal-card text-portal-secondary hover:bg-portal-surface" onclick="wrapSelection('chapter-content-{{ $novel->id }}','*','*')"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">format_italic</span></button>
                  <button type="button" aria-label="Kutipan" class="px-2 min-h-10 inline-flex items-center rounded border border-portal-outline bg-portal-card text-portal-secondary hover:bg-portal-surface" onclick="prefixSelection('chapter-content-{{ $novel->id }}','> ')"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">format_quote</span></button>
                </span>
              </div>
              <textarea id="chapter-content-{{ $novel->id }}" name="content_{{ $novel->id }}" rows="4" required placeholder="Tulis isi bab lanjutan Anda di sini..." class="px-gutter-md py-gutter-sm rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">{{ old('content_'.$novel->id) }}</textarea>
              @error('content_'.$novel->id)
                <span class="font-label text-label-sm text-danger">{{ $message }}</span>
              @enderror
            </label>
            <div class="flex justify-end">
              <button type="submit" :disabled="submitting" class="px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change disabled:opacity-60 disabled:cursor-not-allowed">
                <span x-text="submitting ? 'Memproses?' : 'Terbitkan Bab'">Terbitkan Bab</span>
              </button>
            </div>
          </form>
        </article>
      @empty
        <div class="lg:col-span-2 rounded-lg border border-portal-outline bg-portal-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">edit_note</span>
          <h3 class="font-title text-title-lg text-on-portal-surface">Belum ada karya terbit</h3>
          <p class="font-body text-body-sm text-portal-muted">Gunakan form di atas untuk menerbitkan novel dan bab pertama Anda.</p>
        </div>
      @endforelse
    </div>
  </section>

  <script>
    function wrapSelection(textareaId, before, after) {
      const el = document.getElementById(textareaId);
      if (!el) return;
      const start = el.selectionStart ?? 0;
      const end = el.selectionEnd ?? 0;
      const value = el.value ?? '';
      const selected = value.slice(start, end) || 'teks';
      el.value = value.slice(0, start) + before + selected + after + value.slice(end);
      const cursorStart = start + before.length;
      const cursorEnd = cursorStart + selected.length;
      el.focus();
      el.setSelectionRange(cursorStart, cursorEnd);
      el.dispatchEvent(new Event('input', { bubbles: true }));
    }
    function prefixSelection(textareaId, prefix) {
      const el = document.getElementById(textareaId);
      if (!el) return;
      const start = el.selectionStart ?? 0;
      const end = el.selectionEnd ?? 0;
      const value = el.value ?? '';
      const selected = value.slice(start, end) || 'kutipan';
      const lines = selected.split(/\r\n|\r|\n/).map(line => line.startsWith(prefix) ? line : prefix + line);
      const replacement = lines.join('\n');
      el.value = value.slice(0, start) + replacement + value.slice(end);
      el.focus();
      el.setSelectionRange(start, start + replacement.length);
      el.dispatchEvent(new Event('input', { bubbles: true }));
    }
    (function () {
      const key = 'seaku_studio_draft_v1';
      const fields = {
        synopsis: document.getElementById('studio-synopsis'),
        chapter_title: document.getElementById('studio-chapter-title'),
        chapter_content: document.getElementById('studio-editor'),
      };
      const badge = document.getElementById('draft-badge');
      function showBadge(text) {
        if (!badge) return;
        badge.textContent = text;
        badge.classList.remove('hidden');
      }
      function save() {
        const payload = {
          synopsis: fields.synopsis?.value || '',
          chapter_title: fields.chapter_title?.value || '',
          chapter_content: fields.chapter_content?.value || '',
          saved_at: new Date().toISOString(),
        };
        const hasContent = payload.synopsis.trim() || payload.chapter_title.trim() || payload.chapter_content.trim();
        try {
          if (hasContent) {
            localStorage.setItem(key, JSON.stringify(payload));
            const t = new Date(payload.saved_at);
            showBadge('Draf tersimpan otomatis ' + t.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }));
          } else {
            localStorage.removeItem(key);
            badge?.classList.add('hidden');
          }
        } catch (_) {}
      }
      function restore() {
        try {
          const raw = localStorage.getItem(key);
          if (!raw) return;
          const data = JSON.parse(raw);
          if (!data || typeof data !== 'object') return;
          // Hanya pulihkan bila field kosong (jangan timpa old() dari server).
          if (fields.synopsis && !fields.synopsis.value && data.synopsis) fields.synopsis.value = data.synopsis;
          if (fields.chapter_title && !fields.chapter_title.value && data.chapter_title) fields.chapter_title.value = data.chapter_title;
          if (fields.chapter_content && !fields.chapter_content.value && data.chapter_content) {
            fields.chapter_content.value = data.chapter_content;
            fields.chapter_content.dispatchEvent(new Event('input', { bubbles: true }));
          }
          if (data.saved_at) {
            const t = new Date(data.saved_at);
            if (!isNaN(t.getTime())) showBadge('Draf tersimpan otomatis ' + t.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }));
          }
        } catch (_) {}
      }
      restore();
      Object.values(fields).forEach((el) => {
        if (!el) return;
        el.addEventListener('input', save);
      });
    })();
  </script>
@endsection
