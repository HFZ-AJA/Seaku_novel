@extends('layouts.portal')

@section('title', 'Perpustakaan Saya | SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Perpustakaan Saya</h1>
    <a href="{{ route('studio.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change">
      <span class="whitespace-nowrap">+ Tulis Novel Baru</span>
    </a>
  </div>

  <!-- Segmented Tabs + 2-Column Reading Progress Cards -->
  <section aria-label="Koleksi Perpustakaan" class="flex flex-col gap-gutter-lg" x-data="{ tab: 'semua', tabs: ['semua','sedang','selesai'], focusTab(id){ this.tab = id; this.$nextTick(() => this.$refs['tab-'+id]?.focus()); } }">
    <div class="inline-flex flex-wrap items-center gap-gutter-xs p-1 rounded-md border border-portal-outline bg-portal-card self-start" role="tablist" aria-label="Filter perpustakaan" @keydown.arrow-right.prevent="let i=tabs.indexOf(tab); focusTab(tabs[(i+1)%tabs.length])" @keydown.arrow-left.prevent="let i=tabs.indexOf(tab); focusTab(tabs[(i-1+tabs.length)%tabs.length])">
      <button type="button" role="tab" id="tab-semua" x-ref="tab-semua" aria-controls="panel-perpustakaan" :tabindex="tab === 'semua' ? 0 : -1" @click="tab = 'semua'" :aria-selected="tab === 'semua' ? 'true' : 'false'" :class="tab === 'semua' ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface'" class="px-gutter-md py-gutter-xs min-h-10 rounded-sm font-label text-label-lg tabular-nums transition-colors duration-state-change">Semua Simpanan ({{ $savedNovels->count() }})</button>
      <button type="button" role="tab" id="tab-sedang" x-ref="tab-sedang" aria-controls="panel-perpustakaan" :tabindex="tab === 'sedang' ? 0 : -1" @click="tab = 'sedang'" :aria-selected="tab === 'sedang' ? 'true' : 'false'" :class="tab === 'sedang' ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface'" class="px-gutter-md py-gutter-xs min-h-10 rounded-sm font-label text-label-lg tabular-nums transition-colors duration-state-change">Sedang Dibaca ({{ $savedNovels->where('pivot.progress_percent', '<', 100)->count() }})</button>
      <button type="button" role="tab" id="tab-selesai" x-ref="tab-selesai" aria-controls="panel-perpustakaan" :tabindex="tab === 'selesai' ? 0 : -1" @click="tab = 'selesai'" :aria-selected="tab === 'selesai' ? 'true' : 'false'" :class="tab === 'selesai' ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface'" class="px-gutter-md py-gutter-xs min-h-10 rounded-sm font-label text-label-lg tabular-nums transition-colors duration-state-change">Selesai Dibaca ({{ $savedNovels->where('pivot.progress_percent', '>=', 100)->count() }})</button>
    </div>

    <div id="panel-perpustakaan" role="tabpanel" :aria-labelledby="'tab-' + tab" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md">
      @forelse($savedNovels as $novel)
        @php $progress = (int) ($novel->pivot->progress_percent ?? 0); @endphp
        <article class="p-gutter-md rounded-lg border border-portal-outline bg-portal-card flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-gutter-md"
                 x-show="tab === 'semua' || (tab === 'selesai' ? {{ $progress }} >= 100 : {{ $progress }} < 100)">
          <div class="flex items-center gap-gutter-md min-w-0 flex-1">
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
              <h2 class="font-title text-title-md text-on-portal-surface truncate" title="{{ $novel->title }}">
                <a href="{{ route('novels.show', $novel->slug) }}" class="hover:text-primary-rich">{{ $novel->title }}</a>
              </h2>
              <p class="font-body text-body-sm text-portal-muted truncate" title="{{ $novel->last_chapter_label }} dari {{ $novel->chapters->count() }} ? {{ $novel->author->name }}">{{ $novel->last_chapter_label }} dari {{ $novel->chapters->count() }} ? {{ $novel->author->name }}</p>
              <div class="flex items-center gap-gutter-sm mt-gutter-xs">
                <div class="flex-1 h-2 rounded-full bg-portal-surface border border-portal-outline overflow-hidden" role="progressbar" aria-label="Progres membaca {{ $novel->title }}" aria-valuenow="{{ min(100, max(0, $progress)) }}" aria-valuemin="0" aria-valuemax="100">
                  <div class="h-2 rounded-full bg-portal-blue" style="width: {{ min(100, max(0, $progress)) }}%"></div>
                </div>
                <span class="font-label text-label-sm text-portal-secondary tabular-nums">{{ $progress }}%</span>
              </div>
            </div>
          </div>
          <div class="flex sm:flex-col items-stretch gap-gutter-xs shrink-0" x-data="{ confirming: false }">
            <a href="{{ route('novels.read', [$novel->slug, $novel->last_chapter_number]) }}" class="flex-1 sm:flex-none px-gutter-md py-gutter-xs min-h-10 inline-flex items-center justify-center rounded bg-portal-tint text-on-portal-tint font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change whitespace-nowrap">
              Lanjut Baca
            </a>
            <div x-show="!confirming">
              <button type="button" @click="confirming = true" class="w-full px-gutter-md py-gutter-xs min-h-10 inline-flex items-center justify-center gap-gutter-xs rounded border border-portal-outline bg-portal-card text-danger font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">
                <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                <span>Hapus</span>
              </button>
            </div>
            <div x-show="confirming" x-cloak class="flex items-center gap-gutter-xs">
              <form action="{{ route('library.toggle', $novel->id) }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full px-gutter-md py-gutter-xs min-h-10 inline-flex items-center justify-center rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90 transition-colors duration-state-change">Ya, hapus</button>
              </form>
              <button type="button" @click="confirming = false" class="px-gutter-md py-gutter-xs min-h-10 inline-flex items-center justify-center rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</button>
            </div>
          </div>
        </article>
      @empty
        <div class="col-span-full rounded-lg border border-portal-outline bg-portal-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">bookmarks</span>
          <h3 class="font-title text-title-lg text-on-portal-surface">Perpustakaan masih kosong</h3>
          <p class="font-body text-body-sm text-portal-muted">Simpan novel dari Beranda untuk melanjutkan bacaan dari sini.</p>
          <a href="{{ route('explore') }}" class="mt-gutter-sm inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change">Jelajah Novel</a>
        </div>
      @endforelse

      <div x-show="tab === 'sedang' && {{ $savedNovels->count() }} > 0 && {{ $savedNovels->where('pivot.progress_percent', '<', 100)->count() }} === 0" x-cloak class="col-span-full rounded-lg border border-portal-outline bg-portal-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">auto_stories</span>
        <h3 class="font-title text-title-lg text-on-portal-surface">Belum ada novel yang sedang dibaca</h3>
        <p class="font-body text-body-sm text-portal-muted">Novel yang belum selesai dibaca akan muncul di tab ini.</p>
      </div>

      <div x-show="tab === 'selesai' && {{ $savedNovels->count() }} > 0 && {{ $savedNovels->where('pivot.progress_percent', '>=', 100)->count() }} === 0" x-cloak class="col-span-full rounded-lg border border-portal-outline bg-portal-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">emoji_events</span>
        <h3 class="font-title text-title-lg text-on-portal-surface">Belum ada novel yang selesai dibaca</h3>
        <p class="font-body text-body-sm text-portal-muted">Novel dengan progres 100% akan muncul di tab ini.</p>
      </div>
    </div>
  </section>
@endsection
