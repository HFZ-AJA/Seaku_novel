@extends('layouts.portal')

@section('title', 'Pengajuan Penulis | Panel Admin SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Pengajuan Penulis</h1>
    <p class="font-body text-body-md text-portal-muted">Tinjau permohonan pengguna untuk menjadi penulis. Setujui pengajuan agar akses Studio Penulis terbuka bagi mereka.</p>
  </div>

  <!-- Filter Status -->
  <form action="{{ route('admin.writer-requests') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-gutter-sm" role="search">
    <label class="flex flex-col gap-gutter-xs flex-1 sm:max-w-xs" for="writer-request-status">
      <span class="font-label text-label-lg text-on-portal-surface">Status</span>
      <select id="writer-request-status" name="status" class="h-11 min-h-10 px-gutter-md rounded border border-portal-outline bg-portal-card text-on-portal-surface font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
        <option value="" {{ ($status ?? '') === '' ? 'selected' : '' }}>Semua Status</option>
        <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Menunggu</option>
        <option value="approved" {{ ($status ?? '') === 'approved' ? 'selected' : '' }}>Disetujui</option>
        <option value="rejected" {{ ($status ?? '') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
      </select>
    </label>
    <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-10 rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change shrink-0">
      <i data-lucide="filter" class="w-4 h-4" aria-hidden="true"></i>
      <span>Filter</span>
    </button>
  </form>

  <!-- Tabel Pengajuan -->
  <section aria-label="Daftar Pengajuan Penulis" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
    <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
      <h2 class="font-title text-title-lg text-on-portal-surface">Semua Pengajuan</h2>
      <span class="font-label text-label-sm text-portal-muted tabular-nums">{{ $requests->total() }} pengajuan</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[860px] text-left border-collapse">
        <thead>
          <tr class="border-b border-portal-outline bg-portal-surface font-label text-label-sm text-portal-muted uppercase">
            <th class="py-gutter-sm px-gutter-lg">Pengguna</th>
            <th class="py-gutter-sm px-gutter-md">Alasan</th>
            <th class="py-gutter-sm px-gutter-md">Status</th>
            <th class="py-gutter-sm px-gutter-md">Diajukan</th>
            <th class="py-gutter-sm px-gutter-md">Diproses</th>
            <th class="py-gutter-sm px-gutter-lg text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-portal-outline font-body text-body-md">
          @forelse($requests as $req)
            <tr class="hover:bg-portal-surface/70 align-top">
              <td class="py-gutter-md px-gutter-lg">
                <div class="flex items-center gap-gutter-sm min-w-0">
                  <span class="w-9 h-9 rounded-full bg-portal-tint text-on-portal-tint border border-portal-outline inline-flex items-center justify-center font-title text-title-md shrink-0" aria-hidden="true">{{ $req->user->initials ?? strtoupper(substr($req->user->name ?? '?', 0, 1)) }}</span>
                  <span class="flex flex-col min-w-0">
                    <span class="font-title text-title-md text-on-portal-surface truncate" title="{{ $req->user->name ?? '-' }}">{{ $req->user->name ?? '-' }}</span>
                    <span class="font-body text-body-sm text-portal-muted truncate" title="{{ $req->user->email ?? '' }}">{{ $req->user->email ?? '-' }}</span>
                    <span class="font-body text-body-sm text-portal-muted tabular-nums">{{ $req->user->member_code ?? '-' }}</span>
                  </span>
                </div>
              </td>
              <td class="py-gutter-md px-gutter-md max-w-[260px]">
                <p class="font-body text-body-sm text-portal-secondary line-clamp-3 whitespace-pre-line" title="{{ $req->message ?? '' }}">{{ $req->message ?? '—' }}</p>
              </td>
              <td class="py-gutter-md px-gutter-md whitespace-nowrap">
                @if($req->status === 'pending')
                  <span class="px-gutter-sm py-0.5 rounded-full font-label text-label-sm border bg-amber-100 text-amber-800 border-amber-200">Menunggu</span>
                @elseif($req->status === 'approved')
                  <span class="px-gutter-sm py-0.5 rounded-full font-label text-label-sm border bg-emerald-100 text-emerald-800 border-emerald-200">Disetujui</span>
                @elseif($req->status === 'rejected')
                  <span class="px-gutter-sm py-0.5 rounded-full font-label text-label-sm border bg-rose-100 text-rose-800 border-rose-200">Ditolak</span>
                @else
                  <span class="px-gutter-sm py-0.5 rounded-full font-label text-label-sm border bg-slate-100 text-slate-600 border-slate-200">{{ $req->status }}</span>
                @endif
              </td>
              <td class="py-gutter-md px-gutter-md tabular-nums text-portal-secondary whitespace-nowrap">{{ $req->created_at?->format('d M Y') ?? '—' }}</td>
              <td class="py-gutter-md px-gutter-md whitespace-nowrap">
                <span class="flex flex-col gap-0.5">
                  <span class="text-portal-secondary">{{ $req->reviewer?->name ?? '—' }}</span>
                  @if($req->reviewed_at)
                    <span class="font-body text-body-sm text-portal-muted tabular-nums">{{ $req->reviewed_at->format('d M Y') }}</span>
                  @endif
                </span>
              </td>
              <td class="py-gutter-md px-gutter-lg">
                <div class="flex flex-wrap items-start justify-end gap-gutter-xs">
                  @if($req->status === 'pending')
                    <form action="{{ route('admin.writer-requests.approve', $req->id) }}" method="POST">
                      @csrf
                      <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded bg-emerald-600 text-white font-label text-label-lg hover:bg-emerald-700 transition-colors duration-state-change whitespace-nowrap">
                        <i data-lucide="check" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Setujui</span>
                      </button>
                    </form>
                    <div class="flex flex-col items-end gap-gutter-xs" x-data="{ confirming: false }">
                      <div x-show="!confirming">
                        <button type="button" @click="confirming = true" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded border border-rose-200 bg-portal-card text-rose-600 font-label text-label-lg hover:bg-rose-50 transition-colors duration-state-change whitespace-nowrap">
                          <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
                          <span>Tolak</span>
                        </button>
                      </div>
                      <div x-show="confirming" x-cloak class="flex flex-col items-end gap-gutter-xs">
                        <span class="font-label text-label-sm text-on-portal-surface whitespace-nowrap">Tolak pengajuan ini?</span>
                        <div class="flex items-center gap-gutter-xs">
                          <form action="{{ route('admin.writer-requests.reject', $req->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded bg-rose-600 text-white font-label text-label-lg hover:bg-rose-700 transition-colors duration-state-change">Ya</button>
                          </form>
                          <button type="button" @click="confirming = false" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</button>
                        </div>
                      </div>
                    </div>
                  @elseif($req->status === 'approved')
                    <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-emerald-700 whitespace-nowrap">
                      <i data-lucide="check-circle-2" class="w-4 h-4" aria-hidden="true"></i>
                      <span>Sudah disetujui</span>
                    </span>
                  @elseif($req->status === 'rejected')
                    <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-rose-600 whitespace-nowrap">
                      <i data-lucide="x-circle" class="w-4 h-4" aria-hidden="true"></i>
                      <span>Sudah ditolak</span>
                    </span>
                  @else
                    <span class="font-label text-label-lg text-portal-muted whitespace-nowrap">—</span>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-gutter-xl px-gutter-lg">
                <div class="text-center flex flex-col items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">person_add</span>
                  <p class="font-title text-title-md text-on-portal-surface">Belum ada pengajuan penulis</p>
                  <p class="font-body text-body-sm text-portal-muted">Pengajuan yang masuk akan tampil di sini.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <div>{{ $requests->withQueryString()->links() }}</div>
@endsection
