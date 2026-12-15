@extends('layouts.portal')

@section('title', 'Peringkat Populer ? SeakuNovel Portal')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-title text-headline-xl text-on-portal-surface">Peringkat Populer SeakuNovel</h1>
      <p class="font-body text-body-md text-portal-muted">Novel dengan pembacaan tertinggi dari seluruh katalog SeakuNovel, diurutkan berdasarkan jumlah pembaca.</p>
    </div>
    <span class="px-gutter-md py-gutter-xs min-h-10 inline-flex items-center gap-gutter-xs rounded border border-portal-outline bg-portal-card font-label text-label-lg text-portal-secondary tabular-nums">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_today</span>
      {{ now()->format('d M Y') }}
    </span>
  </div>

  <!-- 4 KPI Metric Cards (derived from ranked list) -->
  @php
    $topNovel = $rankedNovels->first();
    $totalViews = $rankedNovels->sum('views_count');
    $totalChapters = $rankedNovels->sum('chapters_count');
  @endphp
  <section aria-label="Metrik Utama" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
    <article class="p-gutter-lg rounded-lg border border-portal-outline bg-portal-card flex flex-col gap-gutter-sm">
      <div class="flex items-center justify-between">
        <span class="font-label text-label-sm text-portal-muted uppercase">Novel Teratas</span>
        <span class="w-9 h-9 rounded bg-portal-tint text-portal-blue flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">emoji_events</span>
        </span>
      </div>
      <span class="font-title text-headline-xl text-on-portal-surface tabular-nums">{{ $rankedNovels->count() }}</span>
      <span class="font-label text-label-sm text-portal-secondary tabular-nums truncate" title="{{ $topNovel ? $topNovel->title : '' }}">{{ $topNovel ? $topNovel->title : 'Belum ada data' }}</span>
    </article>
    <article class="p-gutter-lg rounded-lg border border-portal-outline bg-portal-card flex flex-col gap-gutter-sm">
      <div class="flex items-center justify-between">
        <span class="font-label text-label-sm text-portal-muted uppercase">Total Pembacaan Teratas</span>
        <span class="w-9 h-9 rounded bg-portal-tint text-portal-blue flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
        </span>
      </div>
      <span class="font-title text-headline-xl text-on-portal-surface tabular-nums">{{ number_format($totalViews) }}</span>
      <span class="font-label text-label-sm text-portal-secondary tabular-nums">Dari {{ $rankedNovels->count() }} novel berperingkat</span>
    </article>
    <article class="p-gutter-lg rounded-lg border border-portal-outline bg-portal-card flex flex-col gap-gutter-sm">
      <div class="flex items-center justify-between">
        <span class="font-label text-label-sm text-portal-muted uppercase">Total Bab</span>
        <span class="w-9 h-9 rounded bg-portal-tint text-portal-blue flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">auto_stories</span>
        </span>
      </div>
      <span class="font-title text-headline-xl text-on-portal-surface tabular-nums">{{ number_format($totalChapters) }}</span>
      <span class="font-label text-label-sm text-portal-secondary tabular-nums">Bab dari novel berperingkat</span>
    </article>
    <article class="p-gutter-lg rounded-lg border border-portal-outline bg-portal-card flex flex-col gap-gutter-sm">
      <div class="flex items-center justify-between">
        <span class="font-label text-label-sm text-portal-muted uppercase">Rating Tertinggi</span>
        <span class="w-9 h-9 rounded bg-streak-amber/15 text-streak-amber flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">star</span>
        </span>
      </div>
      <span class="font-title text-headline-xl text-on-portal-surface tabular-nums">{{ $rankedNovels->max('rating') ?? '?' }}</span>
      <span class="font-label text-label-sm text-portal-secondary tabular-nums">Skor apresiasi pembaca</span>
    </article>
  </section>

  <!-- Bottom Full-Width Catalog Management Table (adapted to ranking) -->
  <section aria-label="Peringkat Novel" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
    <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
      <h2 class="font-title text-title-lg text-on-portal-surface">Peringkat Berdasarkan Pembaca</h2>
      <span class="font-label text-label-sm text-portal-muted">Diurutkan dari pembaca terbanyak</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[720px] text-left border-collapse">
        <thead>
          <tr class="border-b border-portal-outline bg-portal-surface font-label text-label-sm text-portal-muted uppercase">
            <th class="py-gutter-sm px-gutter-lg">Peringkat</th>
            <th class="py-gutter-sm px-gutter-lg">Judul Novel</th>
            <th class="py-gutter-sm px-gutter-md">Penulis</th>
            <th class="py-gutter-sm px-gutter-md">Genre</th>
            <th class="py-gutter-sm px-gutter-md">Bab</th>
            <th class="py-gutter-sm px-gutter-md">Pembaca</th>
            <th class="py-gutter-sm px-gutter-md">Rating</th>
            <th class="py-gutter-sm px-gutter-lg text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-portal-outline font-body text-body-md">
          @forelse($rankedNovels as $index => $novel)
            <tr class="catalog-row hover:bg-portal-surface/70 {{ $index < 3 ? 'bg-portal-tint/40 font-semibold' : '' }}">
              <td class="py-gutter-md px-gutter-lg tabular-nums">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-label text-label-lg {{ $index === 0 ? 'bg-streak-amber text-on-streak-amber' : ($index < 3 ? 'bg-portal-tint text-on-portal-tint' : 'bg-portal-surface text-portal-secondary border border-portal-outline') }}">{{ $index + 1 }}</span>
              </td>
              <td class="py-gutter-md px-gutter-lg">
                <a href="{{ route('novels.show', $novel->slug) }}" class="flex items-center gap-gutter-sm" aria-label="Lihat {{ $novel->title }}">
                  <span class="relative w-9 h-12 rounded overflow-hidden shrink-0 bg-gradient-to-br {{ $novel->cover_gradient }} flex items-center justify-center text-white book-spine" aria-hidden="true">
                    @if($novel->cover_url)
                      <img src="{{ $novel->cover_url }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 w-full h-full object-cover {{ $novel->genre === 'Misteri' ? 'object-[30%_center]' : '' }}">
                      <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent" aria-hidden="true"></div>
                    @else
                      <span class="material-symbols-outlined text-[18px]">menu_book</span>
                    @endif
                  </span>
                  <span class="font-title text-title-md text-on-portal-surface hover:text-primary-rich" title="{{ $novel->title }}">{{ $novel->title }}</span>
                </a>
              </td>
              <td class="py-gutter-md px-gutter-md text-portal-secondary" title="{{ $novel->author->name }}">{{ $novel->author->name }}</td>
              <td class="py-gutter-md px-gutter-md"><span class="px-gutter-sm py-0.5 rounded-full bg-portal-tint text-on-portal-tint font-label text-label-sm">{{ $novel->genre }}</span></td>
              <td class="py-gutter-md px-gutter-md tabular-nums">{{ $novel->chapters_count }}</td>
              <td class="py-gutter-md px-gutter-md tabular-nums">{{ $novel->formatted_views }}</td>
              <td class="py-gutter-md px-gutter-md tabular-nums whitespace-nowrap">
                <span class="inline-flex items-center gap-gutter-xs">
                  <span class="material-symbols-outlined text-[16px] text-streak-amber" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">star</span>
                  {{ $novel->rating }}
                </span>
              </td>
              <td class="py-gutter-md px-gutter-lg text-right whitespace-nowrap">
                <a href="{{ route('novels.show', $novel->slug) }}" class="inline-flex items-center justify-center min-h-10 px-2 font-label text-label-lg text-portal-blue hover:underline">Lihat</a>
                <span aria-hidden="true" class="text-portal-muted">?</span>
                <a href="{{ route('novels.read', [$novel->slug, 1]) }}" class="inline-flex items-center justify-center min-h-10 px-2 font-label text-label-lg text-portal-blue hover:underline">Baca</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="py-gutter-xl px-gutter-lg">
                <div class="text-center flex flex-col items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">menu_book</span>
                  <p class="font-title text-title-md text-on-portal-surface">Belum ada novel berperingkat</p>
                  <p class="font-body text-body-sm text-portal-muted">Novel yang diterbitkan akan muncul di peringkat berdasarkan jumlah pembaca.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
