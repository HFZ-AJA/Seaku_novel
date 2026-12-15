@extends('layouts.portal')

@section('title', 'Menjadi Penulis | SeakuNovel')

@section('content')
  @php $writerStatus = $writerRequest->status ?? null; @endphp

  <!-- Header -->
  <div class="rounded-lg border border-portal-outline bg-portal-card p-gutter-xl flex flex-col gap-gutter-sm">
    <div class="flex items-center gap-gutter-md">
      <span class="w-12 h-12 rounded bg-portal-tint text-portal-blue inline-flex items-center justify-center shrink-0" aria-hidden="true">
        <i data-lucide="pen-line" class="w-6 h-6"></i>
      </span>
      <h1 class="font-title text-headline-xl text-on-portal-surface">Menjadi Penulis</h1>
    </div>
    <p class="font-body text-body-md text-portal-muted max-w-2xl">
      Ajukan permohonan untuk membuka akses Studio Penulis. Setelah pengajuan Anda disetujui admin, Anda dapat menerbitkan novel dan bab di SeakuNovel.
    </p>
  </div>

  @if($writerRequest && $writerStatus === 'pending')
    <!-- Menunggu Persetujuan -->
    <section aria-label="Status Pengajuan" class="rounded-lg border border-amber-200 bg-amber-50 p-gutter-xl flex flex-col gap-gutter-md">
      <div class="flex items-center gap-gutter-md">
        <span class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 inline-flex items-center justify-center shrink-0" aria-hidden="true">
          <i data-lucide="clock" class="w-6 h-6"></i>
        </span>
        <h2 class="font-title text-headline-md text-amber-900">Pengajuan Menunggu Persetujuan</h2>
      </div>

      @if($writerRequest->message)
        <p class="font-body text-body-md text-amber-900">Pesan Anda: &ldquo;{{ $writerRequest->message }}&rdquo;</p>
      @endif

      <p class="font-body text-body-sm text-amber-800">
        Diajukan pada {{ $writerRequest->created_at?->format('d M Y') ?? '-' }}.
        Admin akan meninjau pengajuan Anda. Anda dapat memeriksa kembali halaman ini untuk melihat hasilnya.
      </p>
    </section>
  @elseif($writerRequest && $writerStatus === 'approved')
    <!-- Seharusnya sudah diarahkan controller ke Studio -->
    <section aria-label="Pengajuan Disetujui" class="rounded-lg border border-portal-outline bg-portal-card p-gutter-xl flex flex-col items-start gap-gutter-md">
      <div class="flex items-center gap-gutter-md">
        <span class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 inline-flex items-center justify-center shrink-0" aria-hidden="true">
          <i data-lucide="check-circle-2" class="w-6 h-6"></i>
        </span>
        <h2 class="font-title text-headline-md text-on-portal-surface">Pengajuan Anda Telah Disetujui</h2>
      </div>
      <p class="font-body text-body-md text-portal-muted">Selamat, Anda sekarang dapat menggunakan Studio Penulis untuk menerbitkan karya Anda.</p>
      <a href="/studio" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-10 rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change">
        <span>Buka Studio Penulis</span>
        <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
      </a>
    </section>
  @else
    @if($writerStatus === 'rejected')
      <div class="rounded-lg border border-rose-200 bg-rose-50 px-gutter-lg py-gutter-md flex items-center gap-gutter-sm" role="status">
        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0" aria-hidden="true"></i>
        <p class="font-body text-body-sm text-rose-800">Pengajuan sebelumnya ditolak. Anda dapat mengajukan kembali.</p>
      </div>
    @endif

    <!-- Formulir Pengajuan -->
    <section aria-label="Formulir Pengajuan Penulis" class="rounded-lg border border-portal-outline bg-portal-card p-gutter-xl">
      <form action="{{ route('studio.request-writer') }}" method="POST" class="flex flex-col gap-gutter-md" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <label class="flex flex-col gap-gutter-xs" for="writer-message">
          <span class="font-label text-label-lg text-on-portal-surface">Alasan mengajukan (opsional)</span>
          <textarea id="writer-message" name="message" rows="4" maxlength="500" placeholder="Ceritakan secara singkat alasan Anda ingin menjadi penulis di SeakuNovel..." class="px-gutter-md py-gutter-sm rounded border border-portal-outline bg-portal-surface text-on-portal-surface font-body text-body-md placeholder:text-portal-muted focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">{{ old('message') }}</textarea>
          @error('message')
            <span class="font-label text-label-sm text-danger">{{ $message }}</span>
          @enderror
        </label>

        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
          <p class="font-body text-body-sm text-portal-muted">Pengajuan Anda akan ditinjau oleh admin.</p>
          <button type="submit" :disabled="submitting" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-10 rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change disabled:opacity-60 disabled:cursor-not-allowed">
            <i data-lucide="send" class="w-4 h-4" aria-hidden="true"></i>
            <span x-text="submitting ? 'Mengirim…' : 'Ajukan sebagai Penulis'">Ajukan sebagai Penulis</span>
          </button>
        </div>
      </form>
    </section>
  @endif
@endsection
