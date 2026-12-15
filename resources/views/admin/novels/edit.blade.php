@extends('layouts.portal')

@section('title', 'Edit Novel | Panel Admin SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Edit Novel</h1>
    <p class="font-body text-body-md text-portal-muted">
      {{ $novel->title }} &middot; oleh {{ $novel->author?->name }}
    </p>
  </div>

  <!-- Edit Form -->
  <section aria-label="Formulir Edit Novel" class="rounded-lg border border-portal-outline bg-portal-card p-gutter-xl">
    <form action="{{ route('admin.novels.update', $novel) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
      @csrf
      @method('PUT')

      <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-lg text-on-portal-surface">Sampul Novel</span>
        <div class="flex flex-wrap items-start gap-gutter-md">
          @if($novel->cover_url)
            <img src="{{ $novel->cover_url }}" alt="{{ $novel->title }}" class="h-40 w-auto max-w-full object-cover rounded border border-portal-outline">
          @else
            <div class="h-40 aspect-[3/4] rounded border border-portal-outline bg-gradient-to-br {{ $novel->cover_gradient ?? 'from-blue-700 to-indigo-900' }} flex items-center justify-center text-white" aria-hidden="true">
              <span class="material-symbols-outlined text-[32px]">menu_book</span>
            </div>
          @endif
          <label class="flex flex-col gap-gutter-xs flex-1 min-w-[220px]">
            <span class="font-label text-label-sm text-portal-muted">Ganti Sampul</span>
            <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" class="min-h-10 px-gutter-sm py-gutter-xs rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-sm focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
            <span class="font-body text-body-sm text-portal-muted">JPG/PNG/WebP, maks 2 MB.</span>
            @error('cover_image')
              <span class="font-label text-label-sm text-danger">{{ $message }}</span>
            @enderror
          </label>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-portal-surface">Judul Novel</span>
          <input type="text" name="title" value="{{ old('title', $novel->title) }}" required placeholder="Judul novel" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
          @error('title')
            <span class="font-label text-label-sm text-danger">{{ $message }}</span>
          @enderror
        </label>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-portal-surface">Genre</span>
          <select name="genre" required class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
            @foreach($genres as $g)
              <option value="{{ $g }}" {{ old('genre', $novel->genre) === $g ? 'selected' : '' }}>{{ $g }}</option>
            @endforeach
          </select>
          @error('genre')
            <span class="font-label text-label-sm text-danger">{{ $message }}</span>
          @enderror
        </label>
      </div>

      <p class="font-body text-body-sm text-portal-muted">Slug permanen tidak berubah.</p>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-lg text-on-portal-surface">Sinopsis</span>
        <textarea name="synopsis" rows="5" placeholder="Sinopsis novel..." class="px-gutter-md py-gutter-sm rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">{{ old('synopsis', $novel->synopsis) }}</textarea>
        @error('synopsis')
          <span class="font-label text-label-sm text-danger">{{ $message }}</span>
        @enderror
      </label>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-portal-surface">Jumlah Pembaca</span>
          <input type="number" name="views_count" value="{{ old('views_count', $novel->views_count ?? 0) }}" min="0" step="1" required class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md tabular-nums focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
          @error('views_count')
            <span class="font-label text-label-sm text-danger">{{ $message }}</span>
          @enderror
        </label>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-portal-surface">Rating</span>
          <input type="number" name="rating" value="{{ old('rating', $novel->rating) }}" min="0" max="5" step="0.1" required class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md tabular-nums focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
          @error('rating')
            <span class="font-label text-label-sm text-danger">{{ $message }}</span>
          @enderror
        </label>
      </div>

      <div class="flex justify-end gap-gutter-md pt-gutter-xs flex-wrap">
        <a href="{{ route('admin.novels') }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-[44px] rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change">
          <i data-lucide="save" class="w-4 h-4" aria-hidden="true"></i>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </section>

  <!-- Chapter List -->
  <section aria-label="Daftar Bab" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
    <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
      <h2 class="font-title text-title-lg text-on-portal-surface tabular-nums">Daftar Bab ({{ $novel->chapters->count() }})</h2>
      <span class="font-label text-label-sm text-portal-muted">Kelola bab dari daftar ini</span>
    </div>
    <div class="divide-y divide-portal-outline">
      @forelse($novel->chapters as $chapter)
        <div class="px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md flex-wrap">
          <div class="flex flex-col gap-0.5 min-w-0">
            <span class="font-title text-title-md text-on-portal-surface truncate" title="{{ $chapter->title }}">Bab {{ $chapter->chapter_number }}: {{ $chapter->title }}</span>
            <span class="font-body text-body-sm text-portal-muted tabular-nums">{{ $chapter->created_at?->format('d M Y') ?? '—' }}</span>
          </div>
          <div class="flex flex-wrap items-start justify-end gap-gutter-xs" x-data="{ confirming: false }">
            <a href="{{ route('admin.chapters.edit', $chapter) }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded bg-portal-tint text-on-portal-tint font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change whitespace-nowrap">
              <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
              <span>Edit</span>
            </a>
            <div class="flex flex-col items-end gap-gutter-xs">
              <div x-show="!confirming">
                <button type="button" @click="confirming = true" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-danger font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change whitespace-nowrap">
                  <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                  <span>Hapus</span>
                </button>
              </div>
              <div x-show="confirming" x-cloak class="flex flex-col items-end gap-gutter-xs">
                <span class="font-label text-label-sm text-on-portal-surface whitespace-nowrap">Hapus bab ini?</span>
                <div class="flex items-center gap-gutter-xs">
                  <form action="{{ route('admin.chapters.destroy', $chapter) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90 transition-colors duration-state-change">Ya, hapus</button>
                  </form>
                  <button type="button" @click="confirming = false" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="px-gutter-lg py-gutter-xl text-center">
          <p class="font-body text-body-sm text-portal-muted">Novel ini belum memiliki bab.</p>
        </div>
      @endforelse
    </div>
  </section>
@endsection
