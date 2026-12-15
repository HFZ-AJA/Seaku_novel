@if ($paginator->hasPages())
  <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-center gap-gutter-xs">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
      <span aria-disabled="true" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md min-h-10 rounded border border-portal-outline bg-portal-card text-portal-muted font-label text-label-lg opacity-60 cursor-not-allowed">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
        <span class="whitespace-nowrap">Sebelumnya</span>
      </span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-tint transition-colors duration-state-change">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
        <span class="whitespace-nowrap">Sebelumnya</span>
      </a>
    @endif

    {{-- Pagination Elements --}}
    @foreach ($elements as $element)
      @if (is_string($element))
        <span aria-hidden="true" class="px-gutter-xs font-label text-label-lg text-portal-muted">&hellip;</span>
      @endif

      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span aria-current="page" class="inline-flex items-center justify-center min-w-10 px-gutter-sm min-h-10 rounded border border-portal-blue bg-portal-blue text-on-portal-blue font-label text-label-lg tabular-nums">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="inline-flex items-center justify-center min-w-10 px-gutter-sm min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg tabular-nums hover:bg-portal-tint transition-colors duration-state-change">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-tint transition-colors duration-state-change">
        <span class="whitespace-nowrap">Berikutnya</span>
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
      </a>
    @else
      <span aria-disabled="true" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md min-h-10 rounded border border-portal-outline bg-portal-card text-portal-muted font-label text-label-lg opacity-60 cursor-not-allowed">
        <span class="whitespace-nowrap">Berikutnya</span>
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
      </span>
    @endif
  </nav>
@endif
