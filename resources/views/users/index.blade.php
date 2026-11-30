@extends('layouts.app')

@section('title', 'Manajemen Pengguna & Akun - Passport Management System')

@section('content')
<div class="pemohon-container">
    <!-- Header Halaman -->
    <div class="card" style="margin-bottom: 1.5rem; padding: 1.25rem 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Manajemen Akun Pegawai & Pengguna
                </h1>
                <p style="font-size: 0.82rem; color: var(--color-text-muted);">
                    Kelola akun login Administrator dan Petugas Pelayanan loket paspor.
                </p>
            </div>
            <div>
                <a href="{{ route('users.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 0.95rem; font-size: 0.85rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>Tambah Akun Baru</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="alert-banner alert-success" role="alert">
            <div class="alert-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div class="alert-body">
                <div class="alert-title">Berhasil!</div>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-banner alert-danger" role="alert">
            <div class="alert-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            <div class="alert-body">
                <div class="alert-title">Perhatian!</div>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    @endif

    <!-- Kartu Tabel Akun -->
    <div class="card" style="padding: 1.5rem;">
        <div class="table-toolbar">
            <form action="{{ route('users.index') }}" method="GET" style="display: flex; gap: 0.75rem; flex-wrap: wrap; width: 100%;">
                <div class="search-box-wrapper" style="flex: 1; min-width: 200px;">
                    <span class="search-box-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        class="search-box-input" 
                        placeholder="Cari ID Pegawai, Nama, atau Username..."
                        autocomplete="off"
                    >
                </div>

                <div style="width: 160px;">
                    <select name="role" onchange="this.form.submit()" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ request('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                    </select>
                </div>

                @if(request('search') || request('role'))
                    <a href="{{ route('users.index') }}" class="btn btn-secondary" style="padding: 0.5rem 0.85rem; font-size: 0.82rem;">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>ID Pegawai</th>
                            <th>Nama Pegawai</th>
                            <th>Username</th>
                            <th>Role / Hak Akses</th>
                            <th>Status Akun</th>
                            <th>Aktivitas Transaksi</th>
                            <th style="text-align: right; width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $u)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>
                                <td>
                                    <span class="code-badge" style="font-weight: 700;">{{ $u->id_pegawai }}</span>
                                </td>
                                <td>
                                    <div class="applicant-profile">
                                        <div class="applicant-avatar">{{ strtoupper(substr($u->nama, 0, 2)) }}</div>
                                        <div>
                                            <div class="applicant-name">
                                                {{ $u->nama }}
                                                @if($u->id === auth()->id())
                                                    <span style="font-size: 0.7rem; color: #059669; font-weight: 600;">(Anda)</span>
                                                @endif
                                            </div>
                                            <div class="applicant-id">Dibuat: {{ $u->created_at?->translatedFormat('d M Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-family: monospace; font-size: 0.85rem;">{{ $u->username }}</span>
                                </td>
                                <td>
                                    @if($u->role === 'admin')
                                        <span class="status-badge" style="background: rgba(23, 43, 77, 0.1); color: var(--color-primary); font-weight: 600;">
                                            Administrator
                                        </span>
                                    @else
                                        <span class="status-badge" style="background: rgba(65, 101, 138, 0.12); color: var(--color-secondary); font-weight: 600;">
                                            Petugas Pelayanan
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($u->is_active)
                                        <span class="status-badge status-completed" style="font-size: 0.75rem;">Aktif</span>
                                    @else
                                        <span class="status-badge" style="background: #FEE2E2; color: #DC2626; font-size: 0.75rem;">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-size: 0.75rem; color: var(--color-text-muted);">
                                        {{ $u->permohonan_count }} Permohonan &bull; {{ $u->pengambilan_count }} Pengambilan
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 0.35rem; align-items: center;">
                                        <a href="{{ route('users.edit', $u->id) }}" class="btn-detail-action" title="Edit Akun">
                                            Edit
                                        </a>
                                        @if($u->id !== auth()->id())
                                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $u->nama }}?');" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-detail-action" style="color: #DC2626; border-color: #FCA5A5;" title="Hapus Akun">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Kontrol Paginasi -->
            <div class="pagination-wrapper" style="margin-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; font-size: 0.8rem; color: var(--color-text-muted);">
                <div>
                    Menampilkan <strong>{{ $users->firstItem() }}</strong> sampai <strong>{{ $users->lastItem() }}</strong> dari <strong>{{ $users->total() }}</strong> akun
                </div>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
        @else
            <div class="empty-state" style="text-align: center; padding: 3rem 1.5rem; color: var(--color-text-muted);">
                Tidak ada data akun yang sesuai filter.
            </div>
        @endif
    </div>
</div>
@endsection
