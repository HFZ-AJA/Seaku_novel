@extends('layouts.portal')

@section('title', 'Beranda SeakuNovel ? Portal Baca & Tulis Novel Digital')

@section('content')
  <!-- Hero Retention Banner ("Lanjutkan Membaca") -->
  @if($featuredNovel)
    @php
      $featuredProgress = $progressMap[$featuredNovel->id] ?? null;
      $featuredContinue = $continueMap[$featuredNovel->id] ?? 1;
    @endphp
    <section aria-label="Lanjutkan Membaca" class="rounded-lg bg-portal-tint border border-primary-container p-gutter-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
      <div class="flex items-center gap-gutter-lg">
        <a href="{{ route('novels.show', $featuredNovel->slug) }}" class="group relative w-20 h-28 shrink-0 rounded overflow-hidden book-spine bg-gradient-to-br {{ $featuredNovel->cover_gradient }} flex flex-col justify-between p-2 text-on-primary" aria-label="{{ $featuredNovel->title }}">
          @if($featuredNovel->cover_url)
            <img src="{{ $featuredNovel->cover_url }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 w-full h-full object-cover {{ $featuredNovel->genre === 'Misteri' ? 'object-[30%_center]' : '' }}">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-black/30" aria-hidden="true"></div>
          @endif
          <span class="relative z-10 font-label text-label-sm opacity-90">SeakuNovel</span>
          <span class="relative z-10">
            <span class="font-headline text-body-sm font-bold leading-snug line-clamp-3 block">{{ $featuredNovel->title }}</span>
            <span class="font-body text-body-sm opacity-90 truncate block mt-1">{{ $featuredNovel->author->name }}</span>
          </span>
        </a>
        <div class="flex flex-col gap-gutter-xs min-w-0">
          <span class="font-label text-label-sm text-on-portal-tint uppercase tracking-wider">Rekomendasi Kurator Minggu Ini</span>
          <h1 class="font-title text-headline-md text-on-portal-surface">{{ $featuredNovel->title }}</h1>
          <p class="font-body text-body-md text-portal-secondary">oleh {{ $featuredNovel->author->name }} ? {{ $featuredNovel->chapters_count }} Bab</p>
          <p class="font-body text-body-sm text-portal-secondary line-clamp-2 max-w-xl">{{ $featuredNovel->synopsis }}</p>
          <div class="flex flex-wrap items-center gap-gutter-md mt-gutter-xs">
            @if(!is_null($featuredProgress))
              <div class="w-32 sm:w-48 max-w-full h-2 rounded-full bg-portal-card overflow-hidden border border-portal-outline" role="progressbar" aria-label="Progres membaca" aria-valuenow="{{ (int) $featuredProgress }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-2 rounded-full bg-portal-blue" style="width: {{ min(100, max(0, (int) $featuredProgress)) }}%"></div>
              </div>
              <span class="font-label text-label-sm text-on-portal-tint tabular-nums whitespace-nowrap">{{ (int) $featuredProgress }}% selesai dibaca</span>
            @else
              <span class="font-label text-label-sm text-on-portal-tint tabular-nums whitespace-nowrap inline-flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-[16px] text-streak-amber" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">star</span>
                {{ $featuredNovel->rating }} / 5.0 ? {{ $featuredNovel->chapters_count }} bab
              </span>
            @endif
          </div>
        </div>
      </div>

      <a href="{{ route('novels.read', [$featuredNovel->slug, $featuredContinue]) }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change shrink-0">
        <span class="whitespace-nowrap">{{ isset($continueMap[$featuredNovel->id]) ? 'Lanjut Baca' : 'Baca Sekarang' }}</span>
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
      </a>
    </section>
  @endif

  <!-- Genre Filter Pills + Discovery Grid -->
  <section aria-label="Jelajah Novel" class="flex flex-col gap-gutter-lg">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
      <h2 class="font-title text-headline-md text-on-portal-surface">Pilihan Editor & Populer</h2>

      <!-- Horizontal Genre Filter Pills -->
      <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter Genre">
        @foreach($genres as $g)
          <a href="{{ route('explore', ['genre' => $g, 'q' => request('q')]) }}"
             class="px-gutter-md py-gutter-xs min-h-10 inline-flex items-center rounded-full font-label text-label-lg transition-colors duration-state-change {{ $selectedGenre === $g ? 'bg-primary-rich text-on-primary-rich' : 'border border-portal-outline bg-portal-card text-portal-secondary hover:bg-portal-tint' }}">
            {{ $g }}
          </a>
        @endforeach
      </div>
    </div>

    <!-- 4-Column Grid of 3D-Styled Novel Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter-lg">
      @forelse($novels as $novel)
        @php
          $isSaved = in_array($novel->id, $savedIds);
          $continueChapter = $continueMap[$novel->id] ?? 1;
        @endphp
        <article class="group novel-card h-full rounded-lg border border-portal-outline bg-portal-card p-gutter-md flex flex-col justify-between gap-gutter-md hover:border-portal-blue transition-colors duration-state-change" data-genre="{{ $novel->genre }}">
          <div class="flex flex-col gap-gutter-sm">
            <a href="{{ route('novels.show', $novel->slug) }}" class="book-cover relative aspect-[3/4] rounded overflow-hidden book-spine bg-gradient-to-br {{ $novel->cover_gradient }} p-3 flex flex-col justify-between text-white block" aria-label="{{ $novel->title }}">
              @if($novel->cover_url)
                <img src="{{ $novel->cover_url }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 w-full h-full object-cover {{ $novel->genre === 'Misteri' ? 'object-[30%_center]' : '' }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-black/10" aria-hidden="true"></div>
              @endif
              <span class="relative z-10 font-label text-label-sm opacity-90">SeakuNovel</span>
              <span class="relative z-10">
                <span class="font-headline text-body-sm font-bold leading-snug line-clamp-3 block">{{ $novel->title }}</span>
                <span class="font-body text-body-sm opacity-90 truncate block mt-1">{{ $novel->author->name }}</span>
              </span>
              <span class="absolute z-10 top-gutter-sm left-gutter-sm px-gutter-sm py-0.5 rounded-full bg-portal-card/95 text-on-portal-tint font-label text-label-sm">{{ $novel->genre }}</span>
            </a>
            <a href="{{ route('novels.show', $novel->slug) }}" class="font-title text-title-md text-on-portal-surface line-clamp-2 hover:text-primary-rich" title="{{ $novel->title }}">{{ $novel->title }}</a>
            <p class="font-body text-body-sm text-portal-muted" title="{{ $novel->author->name }}">{{ $novel->author->name }}</p>
            <p class="font-body text-body-sm text-portal-secondary line-clamp-2">{{ $novel->synopsis }}</p>
          </div>
          <div class="mt-auto flex flex-col gap-gutter-sm">
            <div class="pt-gutter-sm border-t border-portal-outline flex items-center justify-between font-label text-label-sm text-portal-secondary tabular-nums">
              <span class="inline-flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-[16px] text-streak-amber" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">star</span>
                {{ $novel->rating }}
              </span>
              <span>{{ $novel->formatted_views }}</span>
              <span>{{ $novel->chapters_count }} Bab</span>
            </div>
            <div class="flex flex-col gap-gutter-sm">
              <a href="{{ route('novels.read', [$novel->slug, $continueChapter]) }}" class="w-full inline-flex items-center justify-center text-center gap-gutter-xs px-gutter-sm py-gutter-xs min-h-10 rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change">
                {{ isset($continueMap[$novel->id]) ? 'Lanjut Baca' : 'Baca Sekarang' }}
              </a>
              <form action="{{ route('library.toggle', $novel->id) }}" method="POST" class="w-full">
                @csrf
                <button type="submit" aria-pressed="{{ $isSaved ? 'true' : 'false' }}" aria-label="{{ $isSaved ? 'Hapus dari perpustakaan' : 'Simpan ke perpustakaan' }}" class="w-full inline-flex items-center justify-center text-center gap-gutter-xs px-gutter-sm py-gutter-xs min-h-10 rounded border font-label text-label-lg transition-colors duration-state-change {{ $isSaved ? 'bg-success/15 border-success/30 text-on-portal-surface hover:bg-success/20' : 'border-portal-outline bg-portal-card text-portal-secondary hover:bg-portal-tint' }}">
                  <i data-lucide="{{ $isSaved ? 'check' : 'bookmark-plus' }}" class="w-4 h-4" aria-hidden="true"></i>
                  <span>{{ $isSaved ? 'Tersimpan' : 'Perpustakaan' }}</span>
                </button>
              </form>
            </div>
          </div>
        </article>
      @empty
        <div class="col-span-full rounded-lg border border-portal-outline bg-portal-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">menu_book</span>
          <h3 class="font-title text-title-lg text-on-portal-surface">Novel tidak ditemukan</h3>
          <p class="font-body text-body-sm text-portal-muted">Coba ubah kata kunci pencarian atau pilih genre lain.</p>
        </div>
      @endforelse
    </div>
  </section>

  <div>{{ $novels->links() }}</div>
@endsection
