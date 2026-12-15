@extends('layouts.portal')

@section('title', 'Pengguna | Panel Admin SeakuNovel')

@section('content')
  <!-- Page Header -->
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-title text-headline-xl text-on-portal-surface">Pengguna</h1>
    <p class="font-body text-body-md text-portal-muted">Kelola akun pembaca dan penulis SeakuNovel, termasuk perubahan peran pengguna.</p>
  </div>

  <!-- Search -->
  <form action="{{ route('admin.users') }}" method="GET" class="flex flex-col sm:flex-row gap-gutter-sm" role="search">
    <label class="sr-only" for="admin-users-q">Cari pengguna</label>
    <input id="admin-users-q" type="search" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama atau email pengguna..." class="flex-1 min-h-11 h-11 px-gutter-md rounded border border-portal-outline bg-portal-card text-on-portal-surface placeholder:text-portal-muted font-body text-body-md focus:border-portal-blue focus:ring-2 focus:ring-portal-blue/20 focus:outline-none">
    <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-11 rounded bg-portal-blue text-on-portal-blue font-label text-label-lg hover:bg-primary-rich transition-colors duration-state-change shrink-0">
      <i data-lucide="search" class="w-4 h-4" aria-hidden="true"></i>
      <span>Cari</span>
    </button>
  </form>

  <!-- Users Table -->
  <section aria-label="Daftar Pengguna" class="rounded-lg border border-portal-outline bg-portal-card overflow-hidden">
    <div class="p-gutter-lg border-b border-portal-outline flex flex-wrap items-center justify-between gap-gutter-md">
      <h2 class="font-title text-title-lg text-on-portal-surface">Semua Pengguna</h2>
      <span class="font-label text-label-sm text-portal-muted tabular-nums">{{ $users->total() }} akun</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[820px] text-left border-collapse">
        <thead>
          <tr class="border-b border-portal-outline bg-portal-surface font-label text-label-sm text-portal-muted uppercase">
            <th class="py-gutter-sm px-gutter-lg">Pengguna</th>
            <th class="py-gutter-sm px-gutter-md">ID Anggota</th>
            <th class="py-gutter-sm px-gutter-md">Role</th>
            <th class="py-gutter-sm px-gutter-md">Novel</th>
            <th class="py-gutter-sm px-gutter-md">Bergabung</th>
            <th class="py-gutter-sm px-gutter-lg text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-portal-outline font-body text-body-md">
          @forelse($users as $user)
            @php $isAdminUser = strtolower((string) ($user->role ?? '')) === 'admin'; @endphp
            <tr class="hover:bg-portal-surface/70">
              <td class="py-gutter-md px-gutter-lg">
                <div class="flex items-center gap-gutter-sm min-w-0">
                  <span class="w-9 h-9 rounded-full bg-portal-tint text-on-portal-tint border border-portal-outline inline-flex items-center justify-center font-title text-title-md shrink-0" aria-hidden="true">{{ $user->initials }}</span>
                  <span class="flex flex-col min-w-0">
                    <span class="font-title text-title-md text-on-portal-surface truncate" title="{{ $user->name }}">{{ $user->name }}</span>
                    <span class="font-body text-body-sm text-portal-muted truncate" title="{{ $user->email }}">{{ $user->email }}</span>
                  </span>
                </div>
              </td>
              <td class="py-gutter-md px-gutter-md tabular-nums text-portal-secondary whitespace-nowrap">{{ $user->member_code ?? '—' }}</td>
              <td class="py-gutter-md px-gutter-md whitespace-nowrap">
                <span class="px-gutter-sm py-0.5 rounded-full font-label text-label-sm border {{ $isAdminUser ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">{{ $isAdminUser ? 'Admin' : 'User' }}</span>
              </td>
              <td class="py-gutter-md px-gutter-md tabular-nums">{{ $user->novels_count ?? 0 }}</td>
              <td class="py-gutter-md px-gutter-md tabular-nums text-portal-secondary whitespace-nowrap">{{ $user->created_at?->format('d M Y') ?? '—' }}</td>
              <td class="py-gutter-md px-gutter-lg">
                @if(Auth::id() === $user->id)
                  <span class="block text-right font-label text-label-lg text-portal-muted whitespace-nowrap">Akun Anda</span>
                @else
                  <div class="flex flex-wrap items-start justify-end gap-gutter-xs" x-data="{ confirming: false }">
                    <form action="{{ route('admin.users.role', $user) }}" method="POST">
                      @csrf
                      <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-tint transition-colors duration-state-change whitespace-nowrap">
                        <i data-lucide="{{ $isAdminUser ? 'user' : 'shield' }}" class="w-4 h-4" aria-hidden="true"></i>
                        <span>{{ $isAdminUser ? 'Jadikan User' : 'Jadikan Admin' }}</span>
                      </button>
                    </form>
                    <div class="flex flex-col items-end gap-gutter-xs">
                      <div x-show="!confirming">
                        <button type="button" @click="confirming = true" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-danger font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change whitespace-nowrap">
                          <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                          <span>Hapus</span>
                        </button>
                      </div>
                      <div x-show="confirming" x-cloak class="flex flex-col items-end gap-gutter-xs">
                        <span class="font-label text-label-sm text-on-portal-surface whitespace-nowrap">Hapus pengguna ini?</span>
                        <div class="flex items-center gap-gutter-xs">
                          <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90 transition-colors duration-state-change">Ya, hapus</button>
                          </form>
                          <button type="button" @click="confirming = false" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded border border-portal-outline bg-portal-card text-portal-secondary font-label text-label-lg hover:bg-portal-surface transition-colors duration-state-change">Batal</button>
                        </div>
                      </div>
                    </div>
                  </div>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-gutter-xl px-gutter-lg">
                <div class="text-center flex flex-col items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-[40px] text-portal-muted" aria-hidden="true">group</span>
                  <p class="font-title text-title-md text-on-portal-surface">Tidak ada pengguna ditemukan</p>
                  <p class="font-body text-body-sm text-portal-muted">Coba ubah kata kunci pencarian.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <div>{{ $users->links() }}</div>
@endsection
