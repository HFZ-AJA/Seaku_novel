@extends('layouts.portal')

@section('title', 'Komentar | Panel Admin SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Komentar</h1>
    <p class="font-body text-body-md text-portal-muted">Tinjau komentar pembaca dari seluruh novel dan bab di SeakuNovel.</p>
  </div>

  <!-- Comments Table -->
  <section aria-label="Daftar Komentar" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
    <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
      <h2 class="font-title text-title-lg text-on-portal-surface">Semua Komentar</h2>
      <span class="font-label text-label-sm text-portal-muted tabular-nums">{{ $comments->total() }} komentar</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[760px] text-left border-collapse">
        <thead>
          <tr class="border-b border-portal-outline bg-portal-surface font-label text-label-sm text-portal-muted uppercase">
            <th class="py-gutter-sm px-gutter-lg">Komentar</th>
            <th class="py-gutter-sm px-gutter-md">Sumber</th>
            <th class="py-gutter-sm px-gutter-lg text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-portal-outline font-body text-body-md">
          @forelse($comments as $comment)
            <tr class="align-top hover:bg-portal-surface/70">
              <td class="py-gutter-md px-gutter-lg">
                <div class="flex flex-col gap-gutter-xs min-w-0">
                  <p class="text-portal-secondary line-clamp-3 max-w-xl">{{ \Illuminate\Support\Str::limit($comment->body ?? '', 200) }}</p>
                  <span class="font-body text-body-sm text-portal-muted">
                    <span class="font-label text-label-sm text-on-portal-surface">{{ $comment->user?->name ?? 'Pengguna' }}</span>
                    <span aria-hidden="true">&middot;</span>
                    {{ $comment->created_at?->locale('id')->diffForHumans() }}
                  </span>
                </div>
              </td>
              <td class="py-gutter-md px-gutter-md min-w-[220px]">
                <div class="flex flex-col gap-0.5">
                  @if($comment->novel)
                    <a href="{{ route('novels.show', $comment->novel->slug) }}" class="font-title text-title-md text-on-portal-surface hover:text-primary-rich" title="{{ $comment->novel->title }}">{{ $comment->novel->title }}</a>
                  @else
                    <span class="text-portal-muted">—</span>
                  @endif
                  @if($comment->chapter)
                    <span class="font-body text-body-sm text-portal-muted">Bab {{ $comment->chapter->chapter_number }}: {{ $comment->chapter->title }}</span>
                  @endif
                </div>
              </td>
              <td class="py-gutter-md px-gutter-lg text-right whitespace-nowrap">
                <div class="inline-flex flex-col items-end gap-gutter-xs" x-data="{ confirming: false }">
                  <div x-show="!confirming">
                    <button type="button" @click="confirming = true" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-danger font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change whitespace-nowrap">
                      <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                      <span>Hapus</span>
                    </button>
                  </div>
                  <div x-show="confirming" x-cloak class="flex flex-col items-end gap-gutter-xs">
                    <span class="font-label text-label-sm text-on-portal-surface whitespace-nowrap">Hapus komentar ini?</span>
                    <div class="flex items-center gap-gutter-xs">
                      <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90 transition-colors duration-state-change">Ya, hapus</button>
                      </form>
                      <button type="button" @click="confirming = false" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</button>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="py-gutter-xl px-gutter-lg">
                <div class="text-center flex flex-col items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">mode_comment</span>
                  <p class="font-title text-title-md text-on-portal-surface">Belum ada komentar</p>
                  <p class="font-body text-body-sm text-portal-muted">Komentar pembaca akan muncul di sini.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <div>{{ $comments->links() }}</div>
@endsection
