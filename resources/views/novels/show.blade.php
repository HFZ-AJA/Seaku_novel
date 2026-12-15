@extends('layouts.portal')

@section('title', 'Detail Novel ? ' . $novel->title . ' | SeakuNovel')

@section('content')
  @php
    $startChapter = $lastReadChapterNumber ?? 1;
    $startLabel = $lastReadChapterNumber ? 'Lanjutkan Bab ' . $lastReadChapterNumber : 'Mulai Baca Bab 1';
  @endphp
  <!-- Breadcrumb -->
  <nav aria-label="Breadcrumb" class="font-label text-label-sm text-portal-muted flex items-center gap-gutter-xs flex-wrap">
    <a href="{{ route('explore') }}" class="hover:text-primary-rich min-h-10 inline-flex items-center">Beranda</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('explore', ['genre' => $novel->genre]) }}" class="hover:text-primary-rich min-h-10 inline-flex items-center">{{ $novel->genre }}</a>
    <span aria-hidden="true">/</span>
    <span class="text-on-portal-surface min-h-10 inline-flex items-center">{{ $novel->title }}</span>
  </nav>

  <!-- Hero Detail Card -->
  <section aria-label="Informasi Novel" class="rounded-lg border border-portal-outline bg-portal-card p-gutter-xl flex flex-col md:flex-row gap-gutter-xl">
    <!-- 3D Book Cover -->
    <div class="w-48 sm:w-56 shrink-0 mx-auto md:mx-0">
      <div class="book-cover w-full aspect-[3/4] rounded overflow-hidden bg-gradient-to-br {{ $novel->cover_gradient }} p-4 flex flex-col justify-between text-white book-spine" role="img" aria-label="Sampul {{ $novel->title }}">
        @if($novel->cover_url)
          <img src="{{ $novel->cover_url }}" alt="{{ $novel->title }}" loading="eager" class="absolute inset-0 w-full h-full object-cover {{ $novel->genre === 'Misteri' ? 'object-[30%_center]' : '' }}">
          <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/15 to-black/60" aria-hidden="true"></div>
          <div class="absolute inset-0 bg-gradient-to-br {{ $novel->cover_gradient }} opacity-25" aria-hidden="true"></div>
        @endif
        <span class="relative z-10 font-label text-label-sm opacity-80">SeakuNovel</span>
        <span class="relative z-10">
          <span class="font-headline text-title-md font-bold leading-snug line-clamp-4 block">{{ $novel->title }}</span>
          <span class="font-body text-body-sm opacity-80 truncate block mt-2" title="{{ $novel->author->name }}">{{ $novel->author->name }}</span>
        </span>
      </div>
    </div>

    <!-- Novel Metadata & Actions -->
    <div class="flex-1 flex flex-col justify-between gap-gutter-md min-w-0">
      <div class="flex flex-col gap-gutter-md">
        <!-- Badges -->
        <div class="flex flex-wrap items-center gap-gutter-sm">
          <span class="px-gutter-md py-1 rounded-full bg-portal-tint text-on-portal-tint font-label text-label-sm">{{ $novel->genre }}</span>
        </div>

        <!-- Title -->
        <h1 class="font-title text-headline-xl text-on-portal-surface text-balance">
          {{ $novel->title }}
        </h1>

        <!-- Author Row + Follow Button -->
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-portal-tint text-on-portal-tint border border-portal-outline inline-flex items-center justify-center font-title text-title-md shrink-0" aria-hidden="true">{{ $novel->author->initials }}</span>
            <div class="flex flex-col">
              <span class="font-title text-title-md text-on-portal-surface leading-tight">{{ $novel->author->name }}</span>
              <span class="font-body text-body-sm text-portal-muted leading-tight">Penulis SeakuNovel</span>
            </div>
          </div>
          <form action="{{ route('authors.follow', $novel->author_id ?? $novel->author->id ?? 0) }}" method="POST">
            @csrf
            <button type="submit" aria-pressed="{{ $isFollowingAuthor ? 'true' : 'false' }}" class="px-gutter-md py-gutter-xs min-h-10 rounded-full border border-portal-blue text-portal-blue font-label text-label-lg hover:bg-portal-tint transition-colors duration-state-change {{ $isFollowingAuthor ? 'bg-portal-tint' : '' }}">
              @if($isFollowingAuthor)
                Mengikuti ? <span class="tabular-nums">{{ number_format($followersCount) }}</span> pengikut
              @else
                Ikuti Penulis
              @endif
            </button>
          </form>
        </div>

        <!-- 3 Stat Boxes -->
        <div class="grid grid-cols-3 gap-gutter-sm sm:gap-gutter-md">
          <div class="p-gutter-sm sm:p-gutter-md rounded bg-portal-surface border border-portal-outline flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-sm text-portal-muted">Rating</span>
            <div class="flex items-center gap-gutter-xs font-title text-title-md sm:text-title-lg text-on-portal-surface tabular-nums">
              <span class="material-symbols-outlined text-[20px] text-streak-amber" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">star</span>
              <span>{{ $novel->rating }}</span>
            </div>
          </div>
          <div class="p-gutter-sm sm:p-gutter-md rounded bg-portal-surface border border-portal-outline flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-sm text-portal-muted">Dibaca</span>
            <span class="font-title text-title-md sm:text-title-lg text-on-portal-surface tabular-nums truncate">{{ $novel->formatted_views }}</span>
          </div>
          <div class="p-gutter-sm sm:p-gutter-md rounded bg-portal-surface border border-portal-outline flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-sm text-portal-muted">Total Bab</span>
            <span class="font-title text-title-md sm:text-title-lg text-on-portal-surface tabular-nums truncate">{{ $novel->chapters->count() }} Bab</span>
          </div>
        </div>

        <!-- Synopsis -->
        <p class="font-body text-body-md text-portal-secondary text-pretty">
          {{ $novel->synopsis }}
        </p>
      </div>

      <!-- Dual Action Buttons -->
      <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-md pt-gutter-sm">
        <a href="{{ route('novels.read', [$novel->slug, $startChapter]) }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>
          <span class="whitespace-nowrap">{{ $startLabel }}</span>
        </a>

        <form action="{{ route('library.toggle', $novel->id) }}" method="POST" class="w-full sm:w-auto">
          @csrf
          <button type="submit" aria-pressed="{{ $isSaved ? 'true' : 'false' }}" aria-label="{{ $isSaved ? 'Hapus dari perpustakaan' : 'Simpan ke perpustakaan' }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded border font-label text-label-lg transition-colors duration-state-change {{ $isSaved ? 'bg-success/15 border-success/30 text-on-portal-surface hover:bg-success/20' : 'border-portal-outline bg-portal-card text-on-portal-surface hover:bg-portal-surface' }}">
            <i data-lucide="{{ $isSaved ? 'check' : 'bookmark-plus' }}" class="w-4 h-4" aria-hidden="true"></i>
            <span class="whitespace-nowrap">{{ $isSaved ? 'Tersimpan di Perpustakaan' : '+ Simpan ke Perpustakaan' }}</span>
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- Chapter List Card -->
  <section aria-label="Daftar Bab" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
    <div class="px-gutter-lg py-gutter-md border-b border-portal-outline flex items-center justify-between gap-gutter-md flex-wrap">
      <h2 class="font-title text-title-lg text-on-portal-surface tabular-nums">Daftar Bab ({{ $novel->chapters->count() }})</h2>
      <span class="font-label text-label-sm text-portal-muted">Diurutkan dari terbaru</span>
    </div>

    <div class="divide-y divide-portal-outline">
      @forelse($novel->chapters->sortByDesc('chapter_number') as $chapter)
        @php
          $isRead = !is_null($lastReadChapterNumber) && $chapter->chapter_number < $lastReadChapterNumber;
          $isCurrent = !is_null($lastReadChapterNumber) && $chapter->chapter_number === $lastReadChapterNumber;
          $bytes = (int) ($chapter->content_length ?? strlen((string) $chapter->content));
          $minutes = max(1, (int) round(max(1, (int) ceil($bytes / 6)) / 180));
          $statusLabel = $isCurrent ? 'Sedang dibaca' : ($isRead ? 'Sudah dibaca' : 'Belum dibaca');
        @endphp
        <a href="{{ route('novels.read', [$novel->slug, $chapter->chapter_number]) }}" class="px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md hover:bg-portal-surface transition-colors duration-state-change min-h-[56px]">
          <div class="flex items-center gap-gutter-md min-w-0">
            <span class="material-symbols-outlined text-[20px] shrink-0 {{ $isRead ? 'text-success' : ($isCurrent ? 'text-primary' : 'text-portal-muted') }}" aria-hidden="true" @if($isRead || $isCurrent) style="font-variation-settings: 'FILL' 1;" @endif>
              {{ $isRead ? 'check_circle' : ($isCurrent ? 'play_circle' : 'radio_button_unchecked') }}
            </span>
            <div class="flex flex-col min-w-0">
              <span class="font-title text-title-md text-on-portal-surface truncate" title="{{ $chapter->title }}">{{ $chapter->title }}</span>
              <span class="font-body text-body-sm text-portal-muted">
                {{ $chapter->created_at->format('d M Y') }}
                <span class="sr-only">. Status: {{ $statusLabel }}</span>
                @if($isCurrent)
                  <span class="ml-2 font-label text-label-sm text-primary">Sedang dibaca</span>
                @endif
              </span>
            </div>
          </div>
          <span class="font-label text-label-sm text-portal-muted tabular-nums whitespace-nowrap">?{{ $minutes }} mnt baca</span>
        </a>
      @empty
        <div class="px-gutter-lg py-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-[36px] text-portal-muted" aria-hidden="true">menu_book</span>
          <p class="font-title text-title-md text-on-portal-surface">Belum ada bab</p>
          <p class="font-body text-body-sm text-portal-muted">Penulis belum menerbitkan bab untuk novel ini.</p>
        </div>
      @endforelse
    </div>
  </section>

  <!-- Related Novels -->
  <section aria-label="Novel Terkait" class="flex flex-col gap-gutter-lg">
    <h2 class="font-title text-headline-md text-on-portal-surface">Novel Terkait</h2>
    @if($relatedNovels->isNotEmpty())
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter-lg">
        @foreach($relatedNovels as $related)
          <article class="group h-full rounded-lg border border-portal-outline bg-portal-card p-gutter-md flex flex-col justify-between gap-gutter-md hover:border-portal-blue transition-colors duration-state-change">
            <div class="flex flex-col gap-gutter-sm">
              <a href="{{ route('novels.show', $related->slug) }}" class="book-cover relative aspect-[3/4] rounded overflow-hidden book-spine bg-gradient-to-br {{ $related->cover_gradient }} p-3 flex flex-col justify-between text-white block" aria-label="{{ $related->title }}">
                @if($related->cover_url)
                  <img src="{{ $related->cover_url }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 w-full h-full object-cover {{ $related->genre === 'Misteri' ? 'object-[30%_center]' : '' }}">
                  <div class="absolute inset-0 bg-gradient-to-br {{ $related->cover_gradient }} opacity-70" aria-hidden="true"></div>
                @endif
                <span class="relative z-10 font-label text-label-sm opacity-80">SeakuNovel</span>
                <span class="relative z-10">
                  <span class="font-headline text-body-sm font-bold leading-snug line-clamp-3 block">{{ $related->title }}</span>
                  <span class="font-body text-body-sm opacity-80 truncate block mt-1">{{ $related->author->name }}</span>
                </span>
                <span class="absolute z-10 top-gutter-sm left-gutter-sm px-gutter-sm py-0.5 rounded-full bg-portal-card/95 text-on-portal-tint font-label text-label-sm">{{ $related->genre }}</span>
              </a>
              <a href="{{ route('novels.show', $related->slug) }}" class="font-title text-title-md text-on-portal-surface line-clamp-2 hover:text-primary-rich" title="{{ $related->title }}">{{ $related->title }}</a>
              <p class="font-body text-body-sm text-portal-muted" title="{{ $related->author->name }}">{{ $related->author->name }}</p>
            </div>
            <div class="pt-gutter-sm border-t border-portal-outline flex items-center justify-between font-label text-label-sm text-portal-secondary tabular-nums">
              <span class="inline-flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-[16px] text-streak-amber" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">star</span>
                {{ $related->rating }}
              </span>
              <span>{{ $related->formatted_views }}</span>
              <span>{{ $related->chapters_count }} Bab</span>
            </div>
          </article>
        @endforeach
      </div>
    @else
      <div class="rounded-lg border border-portal-outline bg-portal-card p-gutter-lg flex items-center gap-gutter-md">
        <span class="material-symbols-outlined text-[28px] text-portal-muted shrink-0" aria-hidden="true">library_books</span>
        <div class="flex flex-col gap-0.5">
          <p class="font-title text-title-md text-on-portal-surface">Belum ada novel terkait</p>
          <p class="font-body text-body-sm text-portal-muted">Novel lain dengan genre serupa akan muncul di sini.</p>
        </div>
      </div>
    @endif
  </section>
@endsection
