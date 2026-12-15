<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Masuk & Daftar Portal ? SeakuNovel</title>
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
          },
          borderRadius: { 'sm': '6px', 'DEFAULT': '10px', 'md': '12px', 'lg': '16px', 'xl': '24px', 'full': '9999px' },
          spacing: { 'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px', 'gutter-lg': '24px', 'gutter-xl': '32px', 'section': '48px', 'page-margin': '24px' },
          fontFamily: { 'display': ['"Merriweather"', 'sans-serif'], 'headline': ['"Merriweather"', 'sans-serif'], 'title': ['"Plus Jakarta Sans"', 'sans-serif'], 'body': ['"Plus Jakarta Sans"', 'sans-serif'], 'label': ['"Plus Jakarta Sans"', 'sans-serif'] },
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
          transitionDuration: { 'state-change': '120ms', 'theme-switch': '220ms', 'panel-toggle': '180ms' },
          transitionDelay: { 'state-change': '0ms', 'theme-switch': '0ms', 'panel-toggle': '0ms' },
          transitionTimingFunction: { 'state-change': 'ease-out', 'theme-switch': 'cubic-bezier(0.2, 0, 0, 1)', 'panel-toggle': 'cubic-bezier(0.2, 0, 0, 1)' },
        },
      },
    };
    if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
    [x-cloak] { display: none !important; }
    :is(a, button, select, input[type="range"], [tabindex]):focus-visible { outline: 2px solid #2563EB; outline-offset: 2px; }
  </style>
</head>
<body class="bg-portal-surface text-on-portal-surface antialiased font-body"
      x-data="portalAuth({{ ($errors->has('name') || $errors->has('password') && old('name')) || old('name') ? "'register'" : "'login'" }})">

  <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

    <!-- Left Panel: Royal Blue & Indigo Portal Branding -->
    <aside class="order-2 lg:order-1 lg:col-span-6 bg-primary-deep text-on-primary-deep p-gutter-xl flex flex-col justify-between gap-gutter-xl">
      <div class="flex items-center gap-gutter-sm">
        <div class="w-10 h-10 rounded bg-portal-blue text-on-portal-blue flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">auto_stories</span>
        </div>
        <div class="flex flex-col">
          <span class="font-title text-title-lg text-on-primary-deep leading-tight">SeakuNovel</span>
          <span class="font-label text-label-sm text-primary-container">Lautan Cerita Tanpa Batas</span>
        </div>
      </div>

      <div class="flex flex-col gap-gutter-lg max-w-lg mx-auto w-full">
        <div class="rounded-lg overflow-hidden border border-primary-rich bg-primary-rich">
          <img src="{{ asset('images/login-hero.jpg') }}" alt="Ilustrasi literasi SeakuNovel" loading="lazy" class="w-full aspect-video object-cover">
        </div>
        <div class="flex flex-col gap-gutter-sm">
          <h1 class="font-title text-headline-xl text-on-primary-deep text-balance">Gerbang Literasi Digital untuk Pembaca & Penulis</h1>
          <p class="font-body text-body-md text-primary-container text-pretty">Jelajahi ribuan bab cerita kurasi, lanjutkan bacaan terakhir dengan nyaman, dan terbitkan karya orisinal Anda dalam satu portal terpadu.</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md max-w-2xl mx-auto w-full">
        <div class="p-gutter-md rounded-md bg-primary-rich border border-portal-blue/30 flex flex-col gap-gutter-xs">
          <span class="material-symbols-outlined text-[20px] text-amber-accent" aria-hidden="true">library_books</span>
          <span class="font-title text-title-md text-on-primary-deep">Katalog Terkurasi</span>
          <span class="font-body text-body-sm text-primary-container">Progres baca tersimpan otomatis di setiap perangkat.</span>
        </div>
        <div class="p-gutter-md rounded-md bg-primary-rich border border-portal-blue/30 flex flex-col gap-gutter-xs">
          <span class="material-symbols-outlined text-[20px] text-amber-accent" aria-hidden="true">contrast</span>
          <span class="font-title text-title-md text-on-primary-deep">Mode Baca Nyaman</span>
          <span class="font-body text-body-sm text-primary-container">Tema Sepia, Terang, dan Gelap dengan font serif.</span>
        </div>
        <div class="p-gutter-md rounded-md bg-primary-rich border border-portal-blue/30 flex flex-col gap-gutter-xs">
          <span class="material-symbols-outlined text-[20px] text-amber-accent" aria-hidden="true">edit_document</span>
          <span class="font-title text-title-md text-on-primary-deep">Studio Penulis</span>
          <span class="font-body text-body-sm text-primary-container">Terbitkan bab baru dan pantau apresiasi pembaca.</span>
        </div>
      </div>
    </aside>

    <!-- Right Panel: Login & Register Card -->
    <main class="order-1 lg:order-2 lg:col-span-6 bg-portal-surface text-on-portal-surface flex items-center justify-center p-gutter-xl">
      <div class="w-full max-w-md rounded-lg border border-portal-outline bg-portal-card p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">

        @if($errors->any() && !($errors->has('name') || old('name')))
          <div class="p-3.5 rounded border border-danger/30 bg-danger/10 text-danger text-body-sm font-label" role="alert">
            <ul class="flex flex-col gap-1">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        @if(session('success'))
          <div class="p-3.5 rounded border border-success/30 bg-success/10 text-success text-body-sm font-label" role="status">
            {{ session('success') }}
          </div>
        @endif

        <!-- Auth Tabs -->
        <div class="grid grid-cols-2 gap-gutter-xs p-1 rounded-md border border-portal-outline bg-portal-surface" role="tablist" aria-label="Autentikasi Portal">
          <button id="tab-login" type="button" role="tab" @click="mode = 'login'" :aria-selected="mode === 'login' ? 'true' : 'false'" aria-controls="panel-login"
                  :class="mode === 'login' ? 'bg-portal-card text-on-portal-tint shadow-sm' : 'text-portal-secondary hover:text-on-portal-surface'"
                  class="min-h-10 rounded-sm font-label text-label-lg transition-colors duration-state-change">Masuk Portal</button>
          <button id="tab-register" type="button" role="tab" @click="mode = 'register'" :aria-selected="mode === 'register' ? 'true' : 'false'" aria-controls="panel-register"
                  :class="mode === 'register' ? 'bg-portal-card text-on-portal-tint shadow-sm' : 'text-portal-secondary hover:text-on-portal-surface'"
                  class="min-h-10 rounded-sm font-label text-label-lg transition-colors duration-state-change">Daftar Akun Baru</button>
        </div>

        <!-- Login Form Panel -->
        <form id="panel-login" role="tabpanel" aria-labelledby="tab-login" x-show="mode === 'login'" x-cloak
              action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-gutter-md"
              @submit="submitting = true">
          @csrf

          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-headline-md text-on-portal-surface">Selamat Datang Kembali</h2>
            <p class="font-body text-body-sm text-portal-muted">Masuk menggunakan email terdaftar atau akun portal Anda.</p>
          </div>

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-portal-surface">Email</span>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@contoh.com" required autocomplete="email" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
            @error('email')
              @if(!old('name'))
                <span class="font-label text-label-sm text-danger">{{ $message }}</span>
              @endif
            @enderror
          </label>

          <div class="flex flex-col gap-gutter-xs">
            <label for="login-password" class="font-label text-label-lg text-on-portal-surface">Kata Sandi</label>
            <div class="relative">
              <input id="login-password" :type="showPass ? 'text' : 'password'" name="password" value="" placeholder="Masukkan kata sandi" required autocomplete="current-password" class="w-full h-11 pl-gutter-md pr-28 rounded border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
              <button id="toggle-login-pw" type="button" @click="showPass = !showPass" :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :aria-pressed="showPass ? 'true' : 'false'" class="absolute right-2 top-1/2 -translate-y-1/2 h-10 px-2 rounded flex items-center justify-center text-portal-muted hover:text-on-portal-surface font-label text-label-sm">
                <span x-text="showPass ? 'Sembunyikan' : 'Tampilkan'"></span>
              </button>
            </div>
          </div>

          <label class="inline-flex items-center gap-gutter-sm text-portal-secondary font-body text-body-sm">
            <input type="checkbox" name="remember" value="1" class="rounded border-portal-outline text-portal-blue">
            <span>Ingat saya</span>
          </label>

          <button data-component-id="button-portal-primary" data-component-type="button" data-component-variant="primary" type="submit" :disabled="submitting" class="w-full min-h-11 px-gutter-lg py-gutter-sm rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change flex items-center justify-center gap-gutter-sm disabled:opacity-60 disabled:cursor-not-allowed">
            <span data-design-text-token="label-lg" x-text="submitting ? 'Memproses?' : 'Masuk ke Portal'">Masuk ke Portal</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-show="!submitting">login</span>
          </button>

        </form>

        <!-- Demo Login Form (Separate) -->
        <div x-show="mode === 'login'" x-cloak class="flex flex-col gap-gutter-md">
          <div class="flex items-center gap-gutter-sm">
            <div class="flex-1 h-px bg-portal-outline"></div>
            <span class="font-label text-label-sm text-portal-muted">atau</span>
            <div class="flex-1 h-px bg-portal-outline"></div>
          </div>
          <form method="POST" action="{{ route('login.demo') }}" @submit="demoSubmitting = true">
            @csrf
            <button data-component-id="button-portal-secondary" data-component-type="button" data-component-variant="secondary" type="submit" :disabled="demoSubmitting" class="w-full min-h-11 px-gutter-lg py-gutter-sm rounded border border-portal-outline bg-portal-card text-on-portal-surface font-label text-label-lg hover:bg-portal-tint transition-colors duration-state-change flex items-center justify-center gap-gutter-sm disabled:opacity-60 disabled:cursor-not-allowed">
              <span class="material-symbols-outlined text-[18px] text-portal-blue" aria-hidden="true">bolt</span>
              <span data-design-text-token="label-lg" x-text="demoSubmitting ? 'Memproses?' : 'Masuk Cepat (Akun Demo)'">Masuk Cepat (Akun Demo)</span>
            </button>
          </form>
        </div>

        <!-- Register Form Panel -->
        <form id="panel-register" role="tabpanel" aria-labelledby="tab-register" x-show="mode === 'register'" x-cloak
              action="{{ route('register.submit') }}" method="POST" class="flex flex-col gap-gutter-md"
              @submit="regSubmitting = true">
          @csrf

          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-headline-md text-on-portal-surface">Buat Akun SeakuNovel</h2>
            <p class="font-body text-body-sm text-portal-muted">Satu akun untuk membaca koleksi lengkap dan menerbitkan karya di Studio Penulis.</p>
          </div>

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-portal-surface">Nama Lengkap / Nama Pena</span>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Aruna Larasati" required autocomplete="name" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
            @error('name')
              <span class="font-label text-label-sm text-danger">{{ $message }}</span>
            @enderror
          </label>

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-portal-surface">Alamat Email</span>
            <input type="email" name="email" value="{{ old('name') ? old('email') : '' }}" placeholder="nama@email.com" required autocomplete="email" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
            @error('email')
              @if(old('name'))
                <span class="font-label text-label-sm text-danger">{{ $message }}</span>
              @endif
            @enderror
          </label>

          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-on-portal-surface">Kata Sandi</span>
            <div class="relative">
              <input :type="showPassReg ? 'text' : 'password'" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password" class="w-full h-11 pl-gutter-md pr-28 rounded border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
              <button type="button" @click="showPassReg = !showPassReg" :aria-label="showPassReg ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :aria-pressed="showPassReg ? 'true' : 'false'" class="absolute right-2 top-1/2 -translate-y-1/2 h-10 px-2 rounded flex items-center justify-center text-portal-muted hover:text-on-portal-surface font-label text-label-sm">
                <span x-text="showPassReg ? 'Sembunyikan' : 'Tampilkan'"></span>
              </button>
            </div>
            <span class="font-body text-body-sm text-portal-muted">Minimal 8 karakter.</span>
            @error('password')
              <span class="font-label text-label-sm text-danger">{{ $message }}</span>
            @enderror
          </div>

          <button data-component-id="button-portal-primary" data-component-type="button" data-component-variant="primary" type="submit" :disabled="regSubmitting" class="w-full min-h-11 px-gutter-lg py-gutter-sm rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change flex items-center justify-center gap-gutter-sm disabled:opacity-60 disabled:cursor-not-allowed">
            <span data-design-text-token="label-lg" x-text="regSubmitting ? 'Memproses?' : 'Daftar & Masuk Portal'">Daftar & Masuk Portal</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-show="!regSubmitting">person_add</span>
          </button>
        </form>

      </div>
    </main>

  </div>

  <script>
    function portalAuth(initialMode) {
      return {
        mode: initialMode || 'login',
        showPass: false,
        showPassReg: false,
        submitting: false,
        regSubmitting: false,
        demoSubmitting: false
      }
    }
    document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
  </script>

</body>
</html>
