@extends('layouts.portal')

@section('title', $chapter->title . ' ? ' . $novel->title . ' | SeakuNovel')

@section('fullbleed')
<div x-data="{
        fontSize: 18,
        lineHeight: 1.85,
        theme: 'sepia',
        panelOpen: false,
        chapterOpen: false,
        init() {
          try {
            const t = localStorage.getItem('seaku_reader_theme');
            const fs = localStorage.getItem('seaku_reader_font');
            const lh = localStorage.getItem('seaku_reader_lh');
            if (['sepia','light','dark'].includes(t)) this.theme = t;
            if (fs) { const n = Number(fs); if (n >= 14 && n <= 24) this.fontSize = n; }
            if (lh) { const n = Number(lh); if ([1.6,1.85,2.1].includes(n)) this.lineHeight = n; }
          } catch (_) {}
          this.$watch('theme', v => { try { localStorage.setItem('seaku_reader_theme', v); } catch(_){} });
          this.$watch('fontSize', v => { try { localStorage.setItem('seaku_reader_font', String(v)); } catch(_){} });
          this.$watch('lineHeight', v => { try { localStorage.setItem('seaku_reader_lh', String(v)); } catch(_){} });
          this.panelOpen = window.matchMedia('(min-width: 640px)').matches;
        },
        themes: {
          sepia: { shell: 'bg-sepia-surface text-on-sepia-surface', bar: 'bg-sepia-surface/95 border-sepia-outline', panel: 'bg-sepia-container-low border-sepia-outline', card: 'bg-sepia-container-low border-sepia-outline', input: 'bg-sepia-surface border-sepia-outline text-on-sepia-surface', muted: 'text-sepia-muted', active: 'bg-sepia-container text-on-sepia-container font-semibold' },
          light: { shell: 'bg-light-reader-surface text-on-light-reader-surface', bar: 'bg-light-reader-surface/95 border-light-reader-outline', panel: 'bg-light-reader-container border-light-reader-outline', card: 'bg-light-reader-container border-light-reader-outline', input: 'bg-white border-light-reader-outline text-on-light-reader-surface', muted: 'text-portal-muted', active: 'bg-primary-container text-on-primary-container font-semibold' },
          dark:  { shell: 'bg-dark-reader-surface text-on-dark-reader-surface', bar: 'bg-dark-reader-surface/95 border-dark-reader-outline', panel: 'bg-dark-reader-container border-dark-reader-outline', card: 'bg-dark-reader-container border-dark-reader-outline', input: 'bg-dark-reader-surface border-dark-reader-outline text-on-dark-reader-surface', muted: 'text-dark-reader-muted', active: 'bg-primary-rich text-white font-semibold' }
        }
      }"
      @keydown.escape.window="panelOpen = false; chapterOpen = false">

  <div id="reader-shell" class="min-h-screen flex flex-col transition-colors duration-theme-switch ease-theme-switch" :class="themes[theme].shell">

    <!-- Minimal Sticky Top Reader Bar -->
    <header id="sticky-reader-bar" class="sticky top-16 z-30 border-b transition-colors duration-theme-switch ease-theme-switch" :class="themes[theme].bar">
      <div class="max-w-5xl mx-auto px-gutter-md sm:px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">

        <!-- Left: Back to Novel Detail + Novel Title -->
        <div class="flex items-center gap-gutter-sm min-w-0">
          <a href="{{ route('novels.show', $novel->slug) }}" aria-label="Kembali ke detail novel" class="inline-flex items-center justify-center w-10 h-10 rounded border transition-colors duration-state-change shrink-0 hover:opacity-80" :class="themes[theme].panel">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
          </a>

          <div class="hidden sm:flex flex-col min-w-0">
            <span class="font-title text-title-md truncate">{{ $novel->title }}</span>
            <span class="font-label text-label-sm opacity-70 truncate">oleh {{ $novel->author->name }}</span>
          </div>
        </div>

        <!-- Center: Chapter Selector -->
        <div class="flex flex-1 justify-center items-center gap-gutter-sm min-w-0">
          <div class="relative hidden md:block">
            <button type="button" @click="chapterOpen = !chapterOpen" :aria-expanded="chapterOpen ? 'true' : 'false'" aria-haspopup="true" aria-controls="chapter-dropdown-menu" class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-xs min-h-10 rounded border font-label text-label-lg transition-colors duration-state-change hover:opacity-80" :class="themes[theme].panel">
              <span class="tabular-nums whitespace-nowrap">Bab {{ $chapter->chapter_number }} dari {{ $novel->chapters->count() }}</span>
              <span class="material-symbols-outlined text-[18px] opacity-70" aria-hidden="true">expand_more</span>
            </button>
            <ul x-show="chapterOpen" @click.outside="chapterOpen = false" @keydown.escape.stop="chapterOpen = false" x-cloak role="menu" id="chapter-dropdown-menu" class="absolute left-1/2 -translate-x-1/2 mt-gutter-xs w-72 max-h-80 overflow-y-auto rounded-md border shadow-lg z-40 p-gutter-xs" :class="themes[theme].panel">
              @foreach($novel->chapters as $ch)
                <li role="none">
                  <a role="menuitem" href="{{ route('novels.read', [$novel->slug, $ch->chapter_number]) }}"
                     class="flex items-center justify-between px-gutter-sm py-gutter-sm rounded-sm min-h-10 hover:opacity-80 {{ $ch->id === $chapter->id ? '' : '' }}"
                     :class="{{ $ch->id === $chapter->id ? 'true' : 'false' }} ? themes[theme].active : ''">
                    <span class="font-title text-body-md truncate" title="{{ $ch->title }}">{{ $ch->title }}</span>
                    @if($ch->id === $chapter->id)
                      <span class="font-label text-label-sm shrink-0 ml-2" aria-hidden="true">Aktif</span>
                    @endif
                  </a>
                </li>
              @endforeach
            </ul>
          </div>

          <select onchange="window.location.href = this.value" aria-label="Pilih bab" class="md:hidden w-full min-w-0 px-gutter-sm py-gutter-xs min-h-10 rounded border font-label text-label-lg max-w-[150px] truncate" :class="themes[theme].input">
            @foreach($novel->chapters as $ch)
              <option value="{{ route('novels.read', [$novel->slug, $ch->chapter_number]) }}" {{ $ch->id === $chapter->id ? 'selected' : '' }}>{{ $ch->title }}</option>
            @endforeach
          </select>
        </div>

        <!-- Right: Save/Bookmark Heart + Tampilan Baca Toggle -->
        <div class="flex items-center gap-gutter-sm shrink-0">
          <form action="{{ route('library.toggle', $novel->id) }}" method="POST">
            @csrf
            <button type="submit" aria-label="{{ $isSaved ? 'Hapus dari perpustakaan' : 'Simpan ke perpustakaan' }}" aria-pressed="{{ $isSaved ? 'true' : 'false' }}"
                    class="inline-flex items-center justify-center w-10 h-10 rounded border transition-colors duration-state-change ease-state-change hover:opacity-80 {{ $isSaved ? 'text-danger' : '' }}"
                    :class="themes[theme].panel">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true" @if($isSaved) style="font-variation-settings: 'FILL' 1;" @endif>favorite</span>
            </button>
          </form>

          <button type="button" @click="panelOpen = !panelOpen" :aria-expanded="panelOpen ? 'true' : 'false'" aria-controls="reader-settings-panel" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md min-h-10 rounded border font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-80" :class="themes[theme].panel">
            <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">tune</span>
            <span class="hidden md:inline whitespace-nowrap">Tampilan Baca</span>
          </button>
        </div>

      </div>

      <!-- Thin Reading Progress Hairline -->
      <div class="w-full h-0.5 opacity-30">
        <div class="h-0.5 bg-primary" style="width: {{ $novel->chapters->count() > 0 ? round(($chapter->chapter_number / $novel->chapters->count()) * 100) : 0 }}%"></div>
      </div>
    </header>

    <!-- Floating Reader Settings Control Panel ("Tampilan Baca") -->
    <aside id="reader-settings-panel" aria-label="Tampilan Baca" x-show="panelOpen" x-transition x-cloak
           @keydown.escape.stop="panelOpen = false"
           class="fixed top-36 right-4 sm:right-6 z-20 w-60 max-w-[calc(100vw-2rem)] max-h-[calc(100vh-10rem)] overflow-y-auto rounded-lg border p-gutter-md shadow-lg transition-colors duration-theme-switch ease-theme-switch"
           :class="themes[theme].panel">
      <div class="flex items-center justify-between pb-gutter-sm mb-gutter-sm border-b" :class="theme === 'dark' ? 'border-dark-reader-outline' : (theme === 'sepia' ? 'border-sepia-outline' : 'border-light-reader-outline')">
        <span class="font-label text-label-lg">Tampilan Baca</span>
        <button type="button" @click="panelOpen = false" aria-label="Tutup tampilan baca" class="inline-flex items-center justify-center min-w-10 min-h-10 rounded-sm opacity-70 hover:opacity-100">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
      </div>

      <div class="flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm opacity-70 uppercase">Ukuran Huruf</span>
            <span class="font-label text-label-sm tabular-nums" x-text="fontSize + 'px'">18px</span>
          </div>
          <div class="grid grid-cols-2 gap-gutter-sm">
            <button type="button" @click="fontSize = Math.max(14, fontSize - 1)" aria-label="Perkecil ukuran huruf" class="min-h-10 rounded border font-label text-label-lg transition-colors duration-state-change hover:opacity-80" :class="themes[theme].input">A-</button>
            <button type="button" @click="fontSize = Math.min(24, fontSize + 1)" aria-label="Perbesar ukuran huruf" class="min-h-10 rounded border font-label text-label-lg transition-colors duration-state-change hover:opacity-80" :class="themes[theme].input">A+</button>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm opacity-70 uppercase">Jarak Baris</span>
          <div class="grid grid-cols-3 gap-gutter-xs p-gutter-xs rounded border" :class="themes[theme].input">
            <button type="button" @click="lineHeight = 1.6" :class="lineHeight === 1.6 ? 'bg-primary text-on-primary' : 'opacity-70 hover:opacity-100'" class="min-h-10 inline-flex items-center justify-center rounded-sm font-label text-label-sm transition-colors duration-state-change">Rapat</button>
            <button type="button" @click="lineHeight = 1.85" :class="lineHeight === 1.85 ? 'bg-primary text-on-primary' : 'opacity-70 hover:opacity-100'" class="min-h-10 inline-flex items-center justify-center rounded-sm font-label text-label-sm transition-colors duration-state-change">Nyaman</button>
            <button type="button" @click="lineHeight = 2.1" :class="lineHeight === 2.1 ? 'bg-primary text-on-primary' : 'opacity-70 hover:opacity-100'" class="min-h-10 inline-flex items-center justify-center rounded-sm font-label text-label-sm transition-colors duration-state-change">Lega</button>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm opacity-70 uppercase">Tema Layar</span>
          <div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs">
            <button type="button" @click="theme = 'light'" aria-label="Tema Terang" :aria-pressed="theme === 'light' ? 'true' : 'false'" class="flex flex-col items-center gap-gutter-xs group min-h-10">
              <span class="w-10 h-10 rounded-full bg-light-reader-surface border-2 transition-transform duration-state-change group-hover:scale-105" :class="theme === 'light' ? 'border-primary ring-2 ring-primary/30' : 'border-light-reader-outline'"></span>
              <span class="font-label text-label-sm" :class="theme === 'light' ? '' : 'opacity-70'">Terang</span>
            </button>
            <button type="button" @click="theme = 'sepia'" aria-label="Tema Sepia" :aria-pressed="theme === 'sepia' ? 'true' : 'false'" class="flex flex-col items-center gap-gutter-xs group min-h-10">
              <span class="w-10 h-10 rounded-full bg-sepia-surface border-2 transition-transform duration-state-change group-hover:scale-105" :class="theme === 'sepia' ? 'border-primary ring-2 ring-primary/30' : 'border-sepia-outline'"></span>
              <span class="font-label text-label-sm" :class="theme === 'sepia' ? '' : 'opacity-70'">Sepia</span>
            </button>
            <button type="button" @click="theme = 'dark'" aria-label="Tema Gelap" :aria-pressed="theme === 'dark' ? 'true' : 'false'" class="flex flex-col items-center gap-gutter-xs group min-h-10">
              <span class="w-10 h-10 rounded-full bg-dark-reader-surface border-2 transition-transform duration-state-change group-hover:scale-105" :class="theme === 'dark' ? 'border-primary ring-2 ring-primary/30' : 'border-dark-reader-outline'"></span>
              <span class="font-label text-label-sm" :class="theme === 'dark' ? '' : 'opacity-70'">Gelap</span>
            </button>
          </div>
        </div>
      </div>
    </aside>

    <!-- Centered Reading Canvas (max-width 720px) -->
    <main class="flex-1 w-full">
      <article class="max-w-[720px] mx-auto px-gutter-lg sm:px-gutter-xl pt-section pb-section">

        <!-- Chapter Header -->
        <header class="mb-gutter-xl pb-gutter-lg border-b" :class="theme === 'dark' ? 'border-dark-reader-outline' : (theme === 'sepia' ? 'border-sepia-outline' : 'border-light-reader-outline')">
          <p class="font-label text-label-sm opacity-70 uppercase tracking-widest mb-gutter-sm">
            BAB {{ $chapter->chapter_number }} DARI {{ $novel->chapters->count() }}
          </p>
          <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-balance mb-gutter-md">
            {{ $chapter->title }}
          </h1>
          <div class="flex flex-wrap items-center gap-gutter-md font-label text-label-sm opacity-70 tabular-nums">
            <span class="inline-flex items-center gap-gutter-xs">
              <span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span>
              {{ max(1, (int) round(str_word_count(strip_tags($chapter->content)) / 200)) }} menit baca
            </span>
            <span aria-hidden="true">?</span>
            <span>{{ number_format(str_word_count(strip_tags($chapter->content))) }} kata</span>
            <span aria-hidden="true">?</span>
            <span>Diperbarui {{ $chapter->updated_at->format('d M Y') }}</span>
          </div>
        </header>

        <!-- Literary Story Content (escaped, then safe mini-markup) -->
        <div id="story-prose" class="prose-dynamic font-headline flex flex-col gap-gutter-lg" :style="`--reader-font-size: ${fontSize}px; --reader-line-height: ${lineHeight}`">
          @foreach(preg_split('/\r\n|\r|\n/', trim((string) $chapter->content)) as $paragraph)
            @if(trim($paragraph) !== '')
              @php
                $safe = e($paragraph);
                $isQuote = str_starts_with($safe, '&gt; ');
                if ($isQuote) {
                  $safe = substr($safe, 5);
                }
                $safe = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $safe);
                $safe = preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $safe);
              @endphp
              @if($isQuote)
                <blockquote class="border-l-4 pl-gutter-md italic opacity-90" :class="theme === 'dark' ? 'border-dark-reader-outline' : (theme === 'sepia' ? 'border-sepia-outline' : 'border-light-reader-outline')">{!! $safe !!}</blockquote>
              @else
                <p class="text-pretty">{!! $safe !!}</p>
              @endif
            @endif
          @endforeach
        </div>

        <!-- Bottom Chapter Navigation & Appreciation -->
        <section aria-label="Navigasi Bab dan Apresiasi" class="mt-section pt-gutter-xl border-t flex flex-col gap-gutter-lg" :class="theme === 'dark' ? 'border-dark-reader-outline' : (theme === 'sepia' ? 'border-sepia-outline' : 'border-light-reader-outline')">
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-gutter-md">
            @if($prevChapter)
              <a href="{{ route('novels.read', [$novel->slug, $prevChapter->chapter_number]) }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-[44px] rounded border font-label text-label-lg transition-colors duration-state-change hover:opacity-80" :class="themes[theme].panel">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span class="whitespace-nowrap">Bab Sebelumnya</span>
              </a>
            @else
              <span class="hidden sm:block"></span>
            @endif

            <form action="{{ route('chapters.appreciate', $chapter->id) }}" method="POST">
              @csrf
              <button type="submit" aria-pressed="{{ $hasAppreciated ? 'true' : 'false' }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-[44px] rounded border font-label text-label-lg transition-colors duration-state-change hover:opacity-80 w-full sm:w-auto" :class="themes[theme].panel">
                <span class="material-symbols-outlined text-[20px] text-amber-accent" aria-hidden="true" style="font-variation-settings: 'FILL' {{ $hasAppreciated ? 1 : 0 }};">star</span>
                <span class="whitespace-nowrap">{{ $hasAppreciated ? 'Diapresiasi' : 'Beri Apresiasi' }}</span>
                <span class="px-gutter-sm py-0.5 rounded-full font-label text-label-sm tabular-nums" :class="themes[theme].input">{{ number_format($appreciationsCount) }}</span>
              </button>
            </form>

            @if($nextChapter)
              <a href="{{ route('novels.read', [$novel->slug, $nextChapter->chapter_number]) }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-[44px] rounded bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-rich">
                <span class="whitespace-nowrap">Bab Selanjutnya</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
              </a>
            @endif
          </div>
        </section>

        <!-- Structured "Diskusi Pembaca" (Reader Comments) -->
        <section aria-label="Diskusi Pembaca" class="mt-section pt-gutter-xl border-t" :class="theme === 'dark' ? 'border-dark-reader-outline' : (theme === 'sepia' ? 'border-sepia-outline' : 'border-light-reader-outline')">
          <div class="flex items-center justify-between mb-gutter-lg gap-gutter-md flex-wrap">
            <h2 class="font-title text-headline-md">Diskusi Pembaca</h2>
            <span class="px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm tabular-nums border" :class="themes[theme].input">{{ $comments->total() }} Komentar</span>
          </div>

          <!-- Comment Input Box -->
          <form action="{{ route('chapters.comments.store', [$novel->slug, $chapter->id]) }}" method="POST" class="mb-gutter-xl p-gutter-md rounded-lg border flex flex-col gap-gutter-md" :class="themes[theme].card" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg">Tulis komentar pembaca</span>
              <textarea id="comment-input" name="body" rows="3" required placeholder="Bagikan pendapatmu tentang Bab {{ $chapter->chapter_number }} ini..." aria-describedby="comment-input-hint" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border placeholder:opacity-60 font-title text-body-md focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none" :class="themes[theme].input">{{ old('body') }}</textarea>
              <span id="comment-input-hint" class="font-label text-label-sm opacity-70">Gunakan bahasa yang santun.</span>
            </label>
            @error('body')
              <p class="font-label text-label-sm text-danger">{{ $message }}</p>
            @enderror
            <div class="flex justify-end">
              <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[40px] rounded bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-rich disabled:opacity-60 disabled:cursor-not-allowed">
                <span x-text="submitting ? 'Mengirim?' : 'Kirim Komentar'">Kirim Komentar</span>
              </button>
            </div>
          </form>

          <!-- Reader Comments List -->
          <div class="flex flex-col gap-gutter-md">
            @forelse($comments as $comment)
              <article class="p-gutter-md rounded-lg border flex items-start gap-gutter-md" :class="themes[theme].card">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full border shrink-0 font-label text-label-lg" :class="themes[theme].input" role="img" aria-label="Avatar {{ $comment->user->name }}">{{ $comment->user->initials }}</span>
                <div class="flex-1 min-w-0 flex flex-col gap-gutter-xs">
                  <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm flex-wrap">
                      <span class="font-title text-title-md">{{ $comment->user->name }}</span>
                    </div>
                    <span class="font-label text-label-sm opacity-70 tabular-nums">{{ $comment->created_at->diffForHumans() }}</span>
                  </div>
                  <p class="font-title text-body-md text-pretty">{{ $comment->body }}</p>
                </div>
              </article>
            @empty
              <div class="py-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-[36px] opacity-50" aria-hidden="true">chat_bubble</span>
                <p class="font-title text-title-md">Belum ada komentar</p>
                <p class="font-body text-body-sm opacity-70">Jadilah pembaca pertama yang berdiskusi tentang bab ini.</p>
              </div>
            @endforelse
          </div>

          <div class="mt-gutter-lg">
            {{ $comments->links() }}
          </div>
        </section>

      </article>
    </main>

  </div>
</div>
@endsection
