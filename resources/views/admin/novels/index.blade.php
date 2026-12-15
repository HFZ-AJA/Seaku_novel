@extends('layouts.portal')

@section('title', 'Kelola Novel | Panel Admin SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Kelola Novel</h1>
    <p class="font-body text-body-md text-portal-muted">Tinjau katalog novel, ubah metadata, dan hapus novel dari SeakuNovel.</p>
  </div>

  <!-- Filter -->
  <form action="{{ route('admin.novels') }}" method="GET" class="flex flex-col sm:flex-row gap-gutter-sm" role="search">
    <label class="sr-only" for="admin-novels-q">Cari judul novel</label>
    <input id="admin-novels-q" type="search" name="q" value="{{ $q ?? '' }}" placeholder="Cari judul novel..." class="flex-1 min-h-11 h-11 px-gutter-md rounded border border-portal-outline bg-portal-card text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
    <label class="sr-only" for="admin-novels-genre">Filter genre</label>
    <select id="admin-novels-genre" name="genre" class="min-h-11 h-11 px-gutter-md rounded border border-portal-outline bg-portal-card text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none sm:w-52">
      <option value="">Semua Genre</option>
      @foreach($genres as $g)
        <option value="{{ $g }}" {{ ($genre ?? '') === $g ? 'selected' : '' }}>{{ $g }}</option>
      @endforeach
    </select>
    <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-11 rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change shrink-0">
      <i data-lucide="sliders-horizontal" class="w-4 h-4" aria-hidden="true"></i>
      <span>Filter</span>
    </button>
  </form>

  <!-- Novels Table -->
  <section aria-label="Daftar Novel" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
    <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
      <h2 class="font-title text-title-lg text-on-portal-surface">Semua Novel</h2>
      <span class="font-label text-label-sm text-portal-muted tabular-nums">{{ $novels->total() }} novel</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[880px] text-left border-collapse">
        <thead>
          <tr class="border-b border-portal-outline bg-portal-surface font-label text-label-sm text-portal-muted uppercase">
            <th class="py-gutter-sm px-gutter-lg">Novel</th>
            <th class="py-gutter-sm px-gutter-md">Genre</th>
            <th class="py-gutter-sm px-gutter-md">Bab</th>
            <th class="py-gutter-sm px-gutter-md">Komentar</th>
            <th class="py-gutter-sm px-gutter-md">Pembaca</th>
            <th class="py-gutter-sm px-gutter-md">Rating</th>
            <th class="py-gutter-sm px-gutter-lg text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-portal-outline font-body text-body-md">
          @forelse($novels as $novel)
            <tr class="hover:bg-portal-surface/70">
              <td class="py-gutter-md px-gutter-lg">
                <div class="flex items-center gap-gutter-sm min-w-0">
                  <span class="relative w-9 h-12 rounded overflow-hidden shrink-0 bg-gradient-to-br {{ $novel->cover_gradient ?? 'from-blue-700 to-indigo-900' }} flex items-center justify-center text-white book-spine" aria-hidden="true">
                    @if($novel->cover_url)
                      <img src="{{ $novel->cover_url }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 w-full h-full object-cover {{ $novel->genre === 'Misteri' ? 'object-[30%_center]' : '' }}">
                      <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent" aria-hidden="true"></div>
                    @else
                      <span class="material-symbols-outlined text-[18px]">menu_book</span>
                    @endif
                  </span>
                  <span class="flex flex-col min-w-0">
                    <a href="{{ route('novels.show', $novel->slug) }}" class="font-title text-title-md text-on-portal-surface truncate hover:text-primary-rich" title="{{ $novel->title }}">{{ $novel->title }}</a>
                    <span class="font-body text-body-sm text-portal-muted truncate" title="{{ $novel->author?->name }}">{{ $novel->author?->name }}</span>
                  </span>
                </div>
              </td>
              <td class="py-gutter-md px-gutter-md whitespace-nowrap"><span class="px-gutter-sm py-0.5 rounded-full bg-portal-tint text-on-portal-tint font-label text-label-sm">{{ $novel->genre }}</span></td>
              <td class="py-gutter-md px-gutter-md tabular-nums">{{ $novel->chapters_count ?? 0 }}</td>
              <td class="py-gutter-md px-gutter-md tabular-nums">{{ $novel->comments_count ?? 0 }}</td>
              <td class="py-gutter-md px-gutter-md tabular-nums">{{ $novel->formatted_views ?? number_format($novel->views_count ?? 0) }}</td>
              <td class="py-gutter-md px-gutter-md tabular-nums whitespace-nowrap">
                <span class="inline-flex items-center gap-gutter-xs">
                  <span class="material-symbols-outlined text-[16px] text-streak-amber" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">star</span>
                  {{ number_format($novel->rating ?? 0, 1) }}
                </span>
              </td>
              <td class="py-gutter-md px-gutter-lg">
                <div class="flex flex-wrap items-start justify-end gap-gutter-xs" x-data="{ confirming: false }">
                  <a href="{{ route('admin.novels.edit', $novel) }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded bg-portal-tint text-on-portal-tint font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change whitespace-nowrap">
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
                      <span class="font-label text-label-sm text-on-portal-surface whitespace-nowrap">Hapus novel ini?</span>
                      <div class="flex items-center gap-gutter-xs">
                        <form action="{{ route('admin.novels.destroy', $novel) }}" method="POST">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90 transition-colors duration-state-change">Ya, hapus</button>
                        </form>
                        <button type="button" @click="confirming = false" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</button>
                      </div>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-gutter-xl px-gutter-lg">
                <div class="text-center flex flex-col items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">menu_book</span>
                  <p class="font-title text-title-md text-on-portal-surface">Tidak ada novel ditemukan</p>
                  <p class="font-body text-body-sm text-portal-muted">Coba ubah kata kunci atau filter genre.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <div>{{ $novels->links() }}</div>
@endsection
