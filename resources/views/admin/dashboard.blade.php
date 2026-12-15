@extends('layouts.portal')

@section('title', 'Panel Admin | SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-title text-headline-xl text-on-portal-surface">Panel Admin</h1>
      <p class="font-body text-body-md text-portal-muted">Ringkasan aktivitas pengguna, katalog novel, dan komentar terbaru di SeakuNovel.</p>
    </div>
    <span class="px-gutter-md py-gutter-xs min-h-10 inline-flex items-center gap-gutter-xs rounded border border-portal-outline bg-portal-card font-label text-label-lg text-portal-secondary tabular-nums">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_today</span>
      {{ now()->format('d M Y') }}
    </span>
  </div>

  @if(($pendingWriterRequests ?? 0) > 0)
    <div class="rounded-lg border border-amber-200 bg-amber-50 px-gutter-lg py-gutter-md flex flex-wrap items-center gap-gutter-md" role="status">
      <span class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 inline-flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="user-plus" class="w-5 h-5"></i>
      </span>
      <p class="flex-1 min-w-[200px] font-body text-body-md text-amber-900">
        <strong class="font-label">{{ $pendingWriterRequests }}</strong> pengajuan penulis menunggu persetujuan.
      </p>
      <a href="{{ route('admin.writer-requests') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded bg-amber-600 text-white font-label text-label-lg hover:bg-amber-700 transition-colors duration-state-change shrink-0">
        <span>Tinjau Pengajuan</span>
        <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
      </a>
    </div>
  @endif

  <!-- KPI Cards -->
  <section aria-label="Indikator Utama" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-gutter-md">
    @php
      $kpis = [
        ['label' => 'Total Pengguna', 'value' => $stats['users'] ?? 0, 'icon' => 'group'],
        ['label' => 'Total Novel', 'value' => $stats['novels'] ?? 0, 'icon' => 'menu_book'],
        ['label' => 'Total Bab', 'value' => $stats['chapters'] ?? 0, 'icon' => 'auto_stories'],
        ['label' => 'Total Komentar', 'value' => $stats['comments'] ?? 0, 'icon' => 'mode_comment'],
        ['label' => 'Total Pembaca', 'value' => $stats['views'] ?? 0, 'icon' => 'visibility'],
      ];
    @endphp
    @foreach($kpis as $kpi)
      <article class="p-gutter-lg rounded-lg border border-portal-outline bg-portal-card flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between">
          <span class="font-label text-label-sm text-portal-muted uppercase">{{ $kpi['label'] }}</span>
          <span class="w-9 h-9 rounded bg-portal-tint text-portal-blue flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $kpi['icon'] }}</span>
          </span>
        </div>
        <span class="font-title text-headline-xl text-on-portal-surface tabular-nums">{{ number_format($kpi['value']) }}</span>
      </article>
    @endforeach
  </section>

  <!-- Top Novels + Recent Users -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md items-start">

    <!-- Novel Terpopuler -->
    <section aria-label="Novel Terpopuler" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
      <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
        <h2 class="font-title text-title-lg text-on-portal-surface">Novel Terpopuler</h2>
        <a href="{{ route('admin.novels') }}" class="inline-flex items-center justify-center min-h-10 font-label text-label-lg text-portal-blue hover:underline">Lihat semua</a>
      </div>
      <ol class="divide-y divide-portal-outline">
        @forelse($topNovels as $index => $novel)
          <li class="px-gutter-lg py-gutter-md flex items-center gap-gutter-md">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-label text-label-lg tabular-nums shrink-0 {{ $index === 0 ? 'bg-streak-amber text-on-streak-amber' : ($index < 3 ? 'bg-portal-tint text-on-portal-tint' : 'bg-portal-surface text-portal-secondary border border-portal-outline') }}">{{ $index + 1 }}</span>
            <div class="flex flex-col gap-0.5 min-w-0 flex-1">
              <a href="{{ route('novels.show', $novel->slug) }}" class="font-title text-title-md text-on-portal-surface truncate hover:text-primary-rich" title="{{ $novel->title }}">{{ $novel->title }}</a>
              <span class="font-body text-body-sm text-portal-muted truncate" title="{{ $novel->author?->name }}">{{ $novel->author?->name }}</span>
            </div>
            <div class="flex flex-col items-end gap-0.5 shrink-0 font-body text-body-sm text-portal-secondary tabular-nums whitespace-nowrap">
              <span class="inline-flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-[16px] text-streak-amber" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">star</span>
                {{ number_format($novel->rating ?? 0, 1) }}
              </span>
              <span>{{ $novel->chapters_count ?? 0 }} bab &middot; {{ $novel->formatted_views ?? number_format($novel->views_count ?? 0) }} pembaca</span>
            </div>
          </li>
        @empty
          <li class="px-gutter-lg py-gutter-xl text-center">
            <p class="font-body text-body-sm text-portal-muted">Belum ada novel. Novel terpopuler akan muncul di sini.</p>
          </li>
        @endforelse
      </ol>
    </section>

    <!-- Pengguna Terbaru -->
    <section aria-label="Pengguna Terbaru" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
      <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
        <h2 class="font-title text-title-lg text-on-portal-surface">Pengguna Terbaru</h2>
        <a href="{{ route('admin.users') }}" class="inline-flex items-center justify-center min-h-10 font-label text-label-lg text-portal-blue hover:underline">Lihat semua</a>
      </div>
      <ul class="divide-y divide-portal-outline">
        @forelse($recentUsers as $recentUser)
          @php $isAdminUser = strtolower((string) ($recentUser->role ?? '')) === 'admin'; @endphp
          <li class="px-gutter-lg py-gutter-md flex items-center gap-gutter-md">
            <span class="w-9 h-9 rounded-full bg-portal-tint text-on-portal-tint border border-portal-outline inline-flex items-center justify-center font-title text-title-md shrink-0" aria-hidden="true">{{ $recentUser->initials }}</span>
            <div class="flex flex-col gap-0.5 min-w-0 flex-1">
              <span class="font-title text-title-md text-on-portal-surface truncate" title="{{ $recentUser->name }}">{{ $recentUser->name }}</span>
              <span class="font-body text-body-sm text-portal-muted truncate" title="{{ $recentUser->email }}">{{ $recentUser->email }}</span>
            </div>
            <span class="px-gutter-sm py-0.5 rounded-full font-label text-label-sm border shrink-0 {{ $isAdminUser ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">{{ $isAdminUser ? 'Admin' : 'User' }}</span>
          </li>
        @empty
          <li class="px-gutter-lg py-gutter-xl text-center">
            <p class="font-body text-body-sm text-portal-muted">Belum ada pengguna baru.</p>
          </li>
        @endforelse
      </ul>
    </section>
  </div>

  <!-- Komentar Terbaru -->
  <section aria-label="Komentar Terbaru" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
    <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
      <h2 class="font-title text-title-lg text-on-portal-surface">Komentar Terbaru</h2>
      <a href="{{ route('admin.comments') }}" class="inline-flex items-center justify-center min-h-10 font-label text-label-lg text-portal-blue hover:underline">Lihat semua</a>
    </div>
    <ul class="divide-y divide-portal-outline">
      @forelse($recentComments as $comment)
        <li class="px-gutter-lg py-gutter-md flex flex-col gap-gutter-xs">
          <div class="flex flex-wrap items-baseline justify-between gap-gutter-sm">
            <span class="font-title text-title-md text-on-portal-surface">{{ $comment->user?->name ?? 'Pengguna' }}</span>
            <span class="font-body text-body-sm text-portal-muted">{{ $comment->created_at?->locale('id')->diffForHumans() }}</span>
          </div>
          <p class="font-body text-body-md text-portal-secondary line-clamp-2">{{ \Illuminate\Support\Str::limit($comment->body ?? '', 160) }}</p>
          <p class="font-body text-body-sm text-portal-muted">
            @if($comment->novel)
              <a href="{{ route('novels.show', $comment->novel->slug) }}" class="text-portal-blue hover:underline">{{ $comment->novel->title }}</a>
              @if($comment->chapter)
                <span aria-hidden="true">&middot;</span> {{ $comment->chapter->title }}
              @endif
            @else
              &mdash;
            @endif
          </p>
        </li>
      @empty
        <li class="px-gutter-lg py-gutter-xl text-center">
          <p class="font-body text-body-sm text-portal-muted">Belum ada komentar terbaru.</p>
        </li>
      @endforelse
    </ul>
  </section>
@endsection
