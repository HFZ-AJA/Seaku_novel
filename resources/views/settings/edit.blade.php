@extends('layouts.portal')

@section('title', 'Pengaturan Akun | SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Pengaturan Akun</h1>
    <p class="font-body text-body-md text-portal-muted">Perbarui nama, email, dan bio yang tampil pada profil portal SeakuNovel Anda.</p>
  </div>

  <!-- Settings Card -->
  <section aria-label="Pengaturan Akun" class="rounded-lg border border-portal-outline bg-portal-card p-gutter-xl flex flex-col gap-gutter-lg max-w-3xl">
    <div class="flex items-center gap-gutter-md pb-gutter-md border-b border-portal-outline">
      <span class="w-14 h-14 rounded-full bg-portal-tint text-on-portal-tint inline-flex items-center justify-center font-title text-title-lg shrink-0">{{ $user->initials }}</span>
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-title text-title-lg text-on-portal-surface">{{ $user->name }}</span>
        <span class="font-body text-body-sm text-portal-muted tabular-nums">ID: {{ $user->member_code }}</span>
      </div>
    </div>

    <form action="{{ route('settings.update') }}" method="POST" class="flex flex-col gap-gutter-md" x-data="{ submitting: false }" @submit="submitting = true">
      @csrf
      @method('PUT')

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-lg text-on-portal-surface">Nama Lengkap / Nama Pena</span>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="Contoh: Raka Pratama" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
        @error('name')
          <span class="font-label text-label-sm text-danger">{{ $message }}</span>
        @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-lg text-on-portal-surface">Alamat Email</span>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="nama@email.com" class="h-11 px-gutter-md rounded border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
        @error('email')
          <span class="font-label text-label-sm text-danger">{{ $message }}</span>
        @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-lg text-on-portal-surface">Bio Singkat</span>
        <textarea name="bio" rows="4" placeholder="Ceritakan minat membaca atau karya Anda..." class="px-gutter-md py-gutter-sm rounded border border-portal-outline bg-portal-surface text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
        @error('bio')
          <span class="font-label text-label-sm text-danger">{{ $message }}</span>
        @enderror
      </label>

      <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-md pt-gutter-xs">
        <a href="{{ route('explore') }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-[44px] w-full sm:w-auto rounded border border-portal-outline bg-portal-card text-on-portal-surface font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</a>
        <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] w-full sm:w-auto rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change disabled:opacity-60 disabled:cursor-not-allowed">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-show="!submitting">save</span>
          <span x-text="submitting ? 'Menyimpan?' : 'Simpan Perubahan'">Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </section>
@endsection
