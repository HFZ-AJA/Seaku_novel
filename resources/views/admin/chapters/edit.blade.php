@extends('layouts.portal')

@section('title', 'Edit Bab | Panel Admin SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Edit Bab {{ $chapter->chapter_number }}</h1>
    <p class="font-body text-body-md text-portal-muted">
      dari novel
      <a href="{{ route('novels.show', $chapter->novel->slug) }}" class="text-portal-blue hover:underline">{{ $chapter->novel->title }}</a>
    </p>
  </div>

  <!-- Edit Form -->
  <section aria-label="Formulir Edit Bab" class="rounded-lg border border-portal-outline bg-portal-card p-gutter-xl">
    <form action="{{ route('admin.chapters.update', $chapter) }}" method="POST" class="flex flex-col gap-gutter-md">
      @csrf
      @method('PUT')

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-lg text-on-portal-surface">Judul Bab</span>
        <input type="text" name="title" value="{{ old('title', $chapter->title) }}" required placeholder="Judul bab" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
        @error('title')
          <span class="font-label text-label-sm text-danger">{{ $message }}</span>
        @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-lg text-on-portal-surface">Isi Bab</span>
        <textarea name="content" rows="14" required placeholder="Tulis isi bab di sini..." class="px-gutter-md py-gutter-sm rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md leading-relaxed focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">{{ old('content', $chapter->content) }}</textarea>
        @error('content')
          <span class="font-label text-label-sm text-danger">{{ $message }}</span>
        @enderror
      </label>

      <div class="flex justify-end gap-gutter-md pt-gutter-xs flex-wrap">
        <a href="{{ route('admin.novels.edit', $chapter->novel_id) }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-[44px] rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change">
          <i data-lucide="save" class="w-4 h-4" aria-hidden="true"></i>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </section>
@endsection
