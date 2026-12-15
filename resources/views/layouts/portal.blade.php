<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Beranda SeakuNovel — Portal Baca & Tulis Novel Digital')</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'primary': '#1D4ED8',
            'on-primary': '#FFFFFF',
            'portal-blue': '#2563EB',
            'on-portal-blue': '#FFFFFF',
            'primary-deep': '#172554',
            'on-primary-deep': '#FFFFFF',
            'primary-rich': '#1E3A8A',
            'on-primary-rich': '#FFFFFF',
            'primary-container': '#EEF2FF',
            'on-primary-container': '#172554',
            'portal-tint': '#EFF6FF',
            'on-portal-tint': '#1E3A8A',
            'portal-surface': '#F8FAFC',
            'on-portal-surface': '#0F172A',
            'portal-card': '#FFFFFF',
            'on-portal-card': '#0F172A',
            'portal-outline': '#E2E8F0',
            'portal-muted': '#64748B',
            'portal-secondary': '#334155',
            'amber-accent': '#FBBF24',
            'on-amber-accent': '#1D1C13',
            'streak-amber': '#F59E0B',
            'on-streak-amber': '#1D1C13',
            'success': '#059669',
            'on-success': '#1C1C1C',
            'danger': '#E11D48',
            'on-danger': '#FFFFFF',
            'sepia-surface': '#FBF5E6',
            'on-sepia-surface': '#292524',
            'sepia-container-low': '#F6F0E1',
            'on-sepia-container-low': '#292524',
            'sepia-container': '#E8E2D3',
            'on-sepia-container': '#333027',
            'sepia-outline': '#CBC6B8',
            'sepia-muted': '#615E53',
            'light-reader-surface': '#FFFFFF',
            'on-light-reader-surface': '#1E293B',
            'light-reader-container': '#F1F5F9',
            'on-light-reader-container': '#334155',
            'light-reader-outline': '#CBD5E1',
            'dark-reader-surface': '#0F172A',
            'on-dark-reader-surface': '#E2E8F0',
            'dark-reader-container': '#1E293B',
            'on-dark-reader-container': '#E2E8F0',
            'dark-reader-outline': '#334155',
            'dark-reader-muted': '#94A3B8',
            'light-surface': '#FBF5E6',
            'light-on-surface': '#292524',
            'light-surface-variant': '#F6F0E1',
            'light-on-surface-variant': '#615E53',
            'light-outline': '#CBC6B8',
            'light-outline-variant': '#E8E2D3',
            'dark-surface': '#0F172A',
            'on-dark-surface': '#E2E8F0',
            'dark-surface-variant': '#1E293B',
            'on-dark-surface-variant': '#94A3B8',
            'dark-outline': '#334155',
            'dark-outline-variant': '#1E293B',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '10px',
            'md': '12px',
            'lg': '16px',
            'xl': '24px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section': '48px',
            'page-margin': '24px',
          },
          fontFamily: {
            'display': ['"Merriweather"', 'sans-serif'],
            'headline': ['"Merriweather"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          fontSize: {
            'display-lg': ['44px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '700' }],
            'display-lg-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-lg': ['36px', { lineHeight: '46px', letterSpacing: '-0.4px', fontWeight: '700' }],
            'headline-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.2px', fontWeight: '700' }],
            'headline-xl': ['28px', { lineHeight: '36px', letterSpacing: '-0.3px', fontWeight: '700' }],
            'headline-md': ['22px', { lineHeight: '30px', letterSpacing: '-0.2px', fontWeight: '700' }],
            'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '-0.1px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'body-reading': ['18px', { lineHeight: '33px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['15px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.9px', fontWeight: '600' }],
          },
          transitionDuration: {
            'state-change': '120ms',
            'theme-switch': '220ms',
            'panel-toggle': '180ms',
          },
          transitionDelay: {
            'state-change': '0ms',
            'theme-switch': '0ms',
            'panel-toggle': '0ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'theme-switch': 'cubic-bezier(0.2, 0, 0, 1)',
            'panel-toggle': 'cubic-bezier(0.2, 0, 0, 1)',
          },
        },
      },
    };
    if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .material-symbols-outlined {
      display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
      box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle;
    }
    [hidden] { display: none !important; }
    [x-cloak] { display: none !important; }
    :is(a, button, select, input[type="range"], [tabindex]):focus-visible { outline: 2px solid #2563EB; outline-offset: 2px; }
    .book-spine {
      box-shadow: inset 6px 0 12px -4px rgba(15, 23, 42, 0.35), 0 8px 20px -6px rgba(15, 23, 42, 0.18);
    }
    .book-cover { position: relative; box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.25); transition: transform .3s ease; }
    .book-cover::before { content: ''; position: absolute; z-index: 2; inset: 0 auto 0 0; width: 10px; background: linear-gradient(90deg, rgba(255,255,255,.35), rgba(0,0,0,.15), rgba(255,255,255,.1)); border-radius: inherit; }
    .group:hover .book-cover { transform: translateY(-4px) scale(1.02); }
    .prose-dynamic {
      font-size: var(--reader-font-size, 18px);
      line-height: var(--reader-line-height, 1.85);
    }
    @media (prefers-reduced-motion: reduce) {
      .book-cover { transition: none; }
      .group:hover .book-cover { transform: none; }
      #portal-sidebar { transition: none !important; }
    }
  </style>
  @stack('styles')
</head>
<body class="bg-portal-surface text-on-portal-surface antialiased font-body" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

  @if(session('success') || $errors->any())
    @php $isSuccess = session()->has('success'); @endphp
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, {{ $isSuccess ? 3500 : 6000 }})" x-show="show" x-transition
         class="fixed top-5 right-5 z-50 flex items-start gap-3 px-4 py-3 rounded-2xl shadow-xl text-white text-sm font-semibold max-w-[calc(100vw-2.5rem)] {{ $isSuccess ? 'bg-success' : 'bg-danger' }}"
         role="{{ $isSuccess ? 'status' : 'alert' }}" @if(!$isSuccess) aria-live="assertive" @endif>
      <i data-lucide="{{ $isSuccess ? 'check-circle-2' : 'alert-circle' }}" class="w-5 h-5 shrink-0 mt-0.5" aria-hidden="true"></i>
      <div class="flex-1 min-w-0">
        @if($isSuccess)
          <span>{{ session('success') }}</span>
        @else
          <ul class="flex flex-col gap-1">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        @endif
      </div>
      <button type="button" @click="show = false" class="shrink-0 inline-flex items-center justify-center w-8 h-8 -mr-1 -mt-0.5 rounded hover:bg-white/15" aria-label="Tutup pesan">
        <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
      </button>
    </div>
  @endif

  <div class="min-h-screen flex bg-portal-surface text-on-portal-surface">

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 bg-slate-900/50 z-30 lg:hidden"></div>

    <!-- Left Fixed Sidebar (240px) -->
    <aside id="portal-sidebar" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="w-60 shrink-0 bg-portal-card border-r border-portal-outline flex flex-col justify-between fixed inset-y-0 left-0 h-screen overflow-y-auto z-40 lg:sticky lg:top-0 transition-transform duration-300 lg:translate-x-0">
      <div class="p-gutter-lg flex flex-col gap-gutter-xl">
        <!-- Brand Logo -->
        <div class="flex items-center gap-gutter-sm">
          <div class="w-9 h-9 rounded bg-primary-rich text-on-primary-rich flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">auto_stories</span>
          </div>
          <div class="flex flex-col">
            <span class="font-title text-title-md text-primary-rich leading-tight">SeakuNovel</span>
            <span class="font-label text-label-sm text-portal-muted">Portal Literasi</span>
          </div>
          <button type="button" @click="sidebarOpen = false" class="ml-auto lg:hidden w-10 h-10 inline-flex items-center justify-center rounded text-portal-muted hover:bg-portal-surface shrink-0" aria-label="Tutup sidebar">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>

        <!-- Navigation Menu -->
        <nav aria-label="Navigasi Utama" class="flex flex-col gap-gutter-xs">
          <a href="{{ route('explore') }}" @if(request()->routeIs('explore')) aria-current="page" @endif class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-10 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('explore') ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface' }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true" @if(request()->routeIs('explore')) style="font-variation-settings: 'FILL' 1;" @endif>home</span>
            <span class="whitespace-nowrap">Beranda</span>
          </a>
          <a href="{{ route('library') }}" @if(request()->routeIs('library')) aria-current="page" @endif class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-10 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('library') ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface' }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true" @if(request()->routeIs('library')) style="font-variation-settings: 'FILL' 1;" @endif>bookmarks</span>
            <span class="whitespace-nowrap">Perpustakaan Saya</span>
          </a>
          <a href="{{ route('studio.create') }}" @if(request()->routeIs('studio.*')) aria-current="page" @endif class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-10 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('studio.*') ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface' }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true" @if(request()->routeIs('studio.*')) style="font-variation-settings: 'FILL' 1;" @endif>edit_note</span>
            <span class="whitespace-nowrap">Studio Penulis</span>
          </a>
          <a href="{{ route('ranking') }}" @if(request()->routeIs('ranking')) aria-current="page" @endif class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-10 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('ranking') ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface' }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true" @if(request()->routeIs('ranking')) style="font-variation-settings: 'FILL' 1;" @endif>emoji_events</span>
            <span class="whitespace-nowrap">Peringkat Populer</span>
          </a>
          <a href="{{ route('settings') }}" @if(request()->routeIs('settings')) aria-current="page" @endif class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-10 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('settings') ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface' }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true" @if(request()->routeIs('settings')) style="font-variation-settings: 'FILL' 1;" @endif>settings</span>
            <span class="whitespace-nowrap">Pengaturan Akun</span>
          </a>
        </nav>

        @if(Auth::user() && Auth::user()->isAdmin())
          @php
            $adminLinks = [
              ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'patterns' => ['admin.dashboard']],
              ['route' => 'admin.users', 'label' => 'Pengguna', 'icon' => 'users', 'patterns' => ['admin.users', 'admin.users.*']],
              ['route' => 'admin.novels', 'label' => 'Novel', 'icon' => 'book-open', 'patterns' => ['admin.novels', 'admin.novels.*', 'admin.chapters.*']],
              ['route' => 'admin.comments', 'label' => 'Komentar', 'icon' => 'message-square', 'patterns' => ['admin.comments', 'admin.comments.*']],
              ['route' => 'admin.writer-requests', 'label' => 'Pengajuan Penulis', 'icon' => 'user-plus', 'patterns' => ['admin.writer-requests*']],
            ];
          @endphp
          <div class="flex flex-col gap-gutter-xs pt-gutter-md border-t border-portal-outline">
            <span class="px-gutter-md font-label text-label-sm text-portal-muted uppercase tracking-wider">Panel Admin</span>
            <nav aria-label="Panel Admin" class="flex flex-col gap-gutter-xs">
              @foreach($adminLinks as $link)
                @php $isActive = request()->routeIs($link['patterns']); @endphp
                <a href="{{ route($link['route']) }}" @if($isActive) aria-current="page" @endif class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-10 rounded font-label text-label-lg transition-colors duration-state-change {{ $isActive ? 'bg-portal-tint text-on-portal-tint' : 'text-portal-secondary hover:bg-portal-surface' }}">
                  <i data-lucide="{{ $link['icon'] }}" class="w-5 h-5 shrink-0" aria-hidden="true"></i>
                  <span class="whitespace-nowrap">{{ $link['label'] }}</span>
                  @if($link['route'] === 'admin.writer-requests' && ($pendingWriterRequests ?? 0) > 0)
                    <span class="ml-auto min-w-6 h-6 px-1 rounded-full bg-danger text-on-danger inline-flex items-center justify-center font-label text-label-sm tabular-nums shrink-0" aria-label="{{ $pendingWriterRequests }} pengajuan menunggu">{{ $pendingWriterRequests }}</span>
                  @endif
                </a>
              @endforeach
            </nav>
          </div>
        @endif
      </div>

      <!-- Compact "Target Baca Harian" Streak Card -->
      @php $streakPct = min(100, (int) round((($streakDays ?? 0) / 30) * 100)); @endphp
      <div class="p-gutter-md m-gutter-md rounded-md bg-portal-surface border border-portal-outline flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-xs">
          <div class="flex items-center gap-gutter-xs">
            <span class="material-symbols-outlined text-[18px] text-streak-amber" aria-hidden="true" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
            <span class="font-label text-label-sm text-on-portal-surface">Kebiasaan Membaca</span>
          </div>
          <span class="font-label text-label-sm text-primary-rich tabular-nums">{{ $streakDays ?? 0 }} hari beruntun</span>
        </div>
        <div class="w-full h-2 rounded-full bg-portal-outline overflow-hidden" role="progressbar" aria-label="Progres target baca 30 hari" aria-valuenow="{{ $streakDays ?? 0 }}" aria-valuemin="0" aria-valuemax="30">
          <div class="h-2 rounded-full bg-streak-amber" style="width: {{ $streakPct }}%"></div>
        </div>
        <span class="font-body text-body-sm text-portal-muted tabular-nums">{{ $libraryCount ?? 0 }} novel di perpustakaan</span>

        <form action="{{ route('logout') }}" method="POST" class="pt-gutter-xs">
          @csrf
          <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded border border-portal-outline bg-portal-card text-danger font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change" aria-label="Keluar portal">
            <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i>
            <span>Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content Column -->
    <div class="flex-1 min-w-0 flex flex-col">

      <!-- Top Sticky Header -->
      <header class="sticky top-0 z-20 h-16 bg-portal-card border-b border-portal-outline px-gutter-md sm:px-gutter-xl flex items-center justify-between gap-gutter-md lg:gap-gutter-lg">
        <button type="button" @click="sidebarOpen = !sidebarOpen" :aria-expanded="sidebarOpen ? 'true' : 'false'" aria-controls="portal-sidebar" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary shrink-0" aria-label="Buka sidebar">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <!-- Pill Search Bar -->
        <form action="{{ route('explore') }}" method="GET" class="relative flex-1 min-w-0 max-w-xl">
          <span class="material-symbols-outlined text-[18px] text-portal-muted absolute left-gutter-md top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul novel, penulis, atau tag..." aria-label="Cari judul novel, penulis, atau tag" class="w-full h-10 pl-10 pr-gutter-md rounded-full border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-sm focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
          @if(request('genre'))
            <input type="hidden" name="genre" value="{{ request('genre') }}">
          @endif
        </form>

        <!-- Right: User Profile Pill -->
        <div class="flex items-center gap-gutter-md shrink-0">
          <a href="{{ route('settings') }}" class="inline-flex items-center gap-gutter-sm pl-1.5 pr-1.5 min-[420px]:pr-gutter-md py-1 rounded-full border border-portal-outline bg-portal-card shrink-0">
            <span class="w-8 h-8 rounded-full bg-portal-tint text-on-portal-tint inline-flex items-center justify-center font-title text-title-md shrink-0">{{ Auth::user()->initials }}</span>
            <span class="hidden min-[420px]:flex flex-col text-left">
              <span class="font-label text-label-sm text-on-portal-surface leading-tight whitespace-nowrap">{{ Auth::user()->name }}</span>
              <span class="font-body text-body-sm text-portal-muted leading-tight tabular-nums whitespace-nowrap">{{ Auth::user()->member_code }}</span>
            </span>
          </a>

          <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
            @csrf
            <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded border border-portal-outline bg-portal-card text-danger font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change" aria-label="Keluar portal">
              <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i>
              <span>Keluar</span>
            </button>
          </form>
        </div>
      </header>

      <!-- Main Dashboard Body -->
      @hasSection('fullbleed')
        <main class="flex-1 w-full min-w-0 flex flex-col">
          @yield('fullbleed')
        </main>
      @else
        <main class="flex-1 p-gutter-xl flex flex-col gap-gutter-xl max-w-6xl w-full mx-auto">
          @yield('content')
        </main>
      @endif

    </div>

  </div>

  <script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
  @stack('scripts')
</body>
</html>
