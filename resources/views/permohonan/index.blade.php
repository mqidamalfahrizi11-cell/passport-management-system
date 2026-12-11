@extends('layouts.app')

@section('title', 'Data Permohonan Paspor - Passport Management System')

@section('content')
<div class="permohonan-container">
    <!-- Header Halaman Minimalis -->
    <div class="card" style="margin-bottom: 1.25rem; padding: 1.25rem 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin-bottom: 0.2rem;">
                    Data Permohonan Paspor
                </h1>
                <p style="font-size: 0.8rem; color: var(--color-text-muted);">
                    Pengelolaan berkas dan status penyerahan paspor pemohon.
                </p>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('permohonan.create') }}" class="btn btn-primary btn-sm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>Tambah Permohonan</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Notifikasi Flash Message -->
    @if(session('success'))
        <div class="alert-banner alert-success" role="alert">
            <div class="alert-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div class="alert-body">
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-banner alert-danger" role="alert">
            <div class="alert-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            <div class="alert-body">
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    @endif

    <!-- Tab Filter Status Cepat -->
    <div class="status-tabs">
        <a href="{{ route('permohonan.index') }}" class="status-tab-item {{ empty(request('status')) ? 'active' : '' }}">
            <span>Semua</span>
            <span class="status-tab-badge">{{ $statusCounts['semua'] ?? 0 }}</span>
        </a>
        <a href="{{ route('permohonan.index', ['status' => 'Menunggu proses']) }}" class="status-tab-item {{ request('status') === 'Menunggu proses' ? 'active' : '' }}">
            <span>Menunggu Proses</span>
            <span class="status-tab-badge">{{ $statusCounts['menunggu'] ?? 0 }}</span>
        </a>
        <a href="{{ route('permohonan.index', ['status' => 'Siap diambil']) }}" class="status-tab-item {{ request('status') === 'Siap diambil' ? 'active' : '' }}">
            <span>Siap Diambil</span>
            <span class="status-tab-badge">{{ $statusCounts['siap'] ?? 0 }}</span>
        </a>
        <a href="{{ route('permohonan.index', ['status' => 'Sudah diambil']) }}" class="status-tab-item {{ request('status') === 'Sudah diambil' ? 'active' : '' }}">
            <span>Sudah Diambil</span>
            <span class="status-tab-badge">{{ $statusCounts['sudah'] ?? 0 }}</span>
        </a>
    </div>

    <!-- Kartu Filter & Tabel Permohonan -->
    <div class="card" style="padding: 1.25rem 1.5rem;">
        <!-- Toolbar & Filter -->
        <form action="{{ route('permohonan.index') }}" method="GET" style="margin-bottom: 1.25rem;">
            <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
                <!-- Pencarian Text -->
                <div style="position: relative; flex: 1; min-width: 240px; display: flex; align-items: center;">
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
                        class="form-control" 
                        style="padding-left: 2.5rem; font-size: 0.82rem; height: 38px;" 
                        placeholder="Cari nomor permohonan, nama, atau NIK..."
                        autocomplete="off"
                    >
                </div>

                <!-- Filter Tanggal -->
                <div style="min-width: 160px;">
                    <input 
                        type="date" 
                        name="tanggal" 
                        value="{{ request('tanggal') }}" 
                        class="form-control" 
                        style="font-size: 0.82rem; height: 38px;"
                        title="Filter tanggal pengajuan"
                    >
                </div>

                <!-- Tombol Filter -->
                <button type="submit" class="btn btn-primary btn-sm" style="height: 38px; padding: 0 1rem;">
                    <span>Filter</span>
                </button>

                @if(request('search') || request('status') || request('tanggal'))
                    <a href="{{ route('permohonan.index') }}" class="btn btn-secondary btn-sm" style="height: 38px; padding: 0 0.85rem;" title="Reset Filter">
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>

        <!-- Tabel Data Permohonan -->
        @if($permohonans->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">No</th>
                            <th>No. Permohonan</th>
                            <th>Data Pemohon</th>
                            <th>Tgl Pengajuan</th>
                            <th>Status Paspor</th>
                            <th style="text-align: center; width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permohonans as $index => $permohonan)
                            <tr>
                                <td style="text-align: center; color: var(--color-text-muted); font-size: 0.8rem;">
                                    {{ ($permohonans->currentPage() - 1) * $permohonans->perPage() + $loop->iteration }}
                                </td>
                                <td>
                                    <span class="code-badge" style="font-weight: 600; color: var(--color-primary);">
                                        {{ $permohonan->nomor_permohonan }}
                                    </span>
                                </td>
                                <td>
                                    @if($permohonan->pemohon)
                                        <div class="applicant-profile">
                                            <div class="applicant-avatar">
                                                {{ strtoupper(substr($permohonan->pemohon->nama, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="applicant-name">
                                                    {{ $permohonan->pemohon->nama }}
                                                </div>
                                                <div class="applicant-id">
                                                    NIK: {{ $permohonan->pemohon->nik }}
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span style="color: var(--color-text-muted); font-size: 0.78rem;">- Pemohon Dihapus -</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight: 500; color: var(--color-secondary);">
                                        {{ \Carbon\Carbon::parse($permohonan->tanggal_permohonan)->translatedFormat('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match($permohonan->status) {
                                            'Sudah diambil' => 'status-completed',
                                            'Siap diambil' => 'status-ready',
                                            default => 'status-process',
                                        };
                                    @endphp

                                    <div style="display: flex; flex-direction: column; gap: 0.35rem; align-items: flex-start;">
                                        <!-- Badge Sederhana -->
                                        <span class="status-badge {{ $badgeClass }}">
                                            {{ $permohonan->status }}
                                        </span>

                                        <!-- Untuk Admin: Tombol / Dropdown untuk Mengubah Status Menunggu Proses menjadi Siap Diambil -->
                                        @if(auth()->user()->isAdmin())
                                            @if($permohonan->status === 'Menunggu proses')
                                                <form action="{{ route('permohonan.status.update', $permohonan->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="Siap diambil">
                                                    <button type="submit" class="btn btn-sm btn-primary" style="padding: 0.25rem 0.6rem; font-size: 0.72rem; display: inline-flex; align-items: center; gap: 0.3rem;" onclick="return confirm('Ubah status permohonan {{ $permohonan->nomor_permohonan }} menjadi \'Siap diambil\'?');">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <circle cx="12" cy="12" r="10"></circle>
                                                            <polyline points="12 6 12 12 16 14"></polyline>
                                                        </svg>
                                                        <span>Tandai Siap Diambil</span>
                                                    </button>
                                                </form>
                                            @elseif($permohonan->status === 'Siap diambil')
                                                <span style="font-size: 0.72rem; color: #059669; font-weight: 500;">
                                                    Menunggu penyerahan di loket
                                                </span>
                                            @else
                                                <span style="font-size: 0.72rem; color: var(--color-text-muted);">
                                                    Selesai diserahkan
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <div class="table-actions" style="justify-content: center;">
                                        <!-- Untuk Petugas: Tombol 'Konfirmasi Pengambilan' HANYA jika status Siap Diambil -->
                                        @if(auth()->user()->isPetugas() && $permohonan->status === 'Siap diambil')
                                            <form action="{{ route('permohonan.ambil', $permohonan->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Konfirmasi penyerahan paspor untuk {{ $permohonan->pemohon->nama ?? 'pemohon' }} ({{ $permohonan->nomor_permohonan }})?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success" style="padding: 0.35rem 0.65rem; font-size: 0.74rem;" title="Konfirmasi penyerahan paspor">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                    <span>Konfirmasi Pengambilan</span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Tombol Detail (Semua Role) -->
                                        <a href="{{ route('permohonan.show', $permohonan->id) }}" class="btn-action btn-action-view" title="Lihat Rincian Detail">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        @if(auth()->user()->isAdmin())
                                            <!-- Tombol Edit (Hanya Admin) -->
                                            <a href="{{ route('permohonan.edit', $permohonan->id) }}" class="btn-action btn-action-edit" title="Edit Permohonan">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </a>

                                            <!-- Tombol Hapus (Hanya Admin) -->
                                            <form action="{{ route('permohonan.destroy', $permohonan->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Hapus permohonan {{ $permohonan->nomor_permohonan }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-action-delete" title="Hapus Permohonan">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    </svg>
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
            <div class="pagination-wrapper">
                <div>
                    Total: <strong>{{ $permohonans->total() }}</strong> Berkas Permohonan
                </div>
                <div>
                    {{ $permohonans->links() }}
                </div>
            </div>
        @else
            <!-- Tampilan Kosong -->
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                </div>
                <h3 class="empty-state-title">Tidak Ada Data Permohonan</h3>
                <p class="empty-state-desc">
                    Silakan sesuaikan kata kunci pencarian atau filter status untuk menemukan berkas.
                </p>
                <div>
                    @if(request('search') || request('status') || request('tanggal'))
                        <a href="{{ route('permohonan.index') }}" class="btn btn-secondary btn-sm">
                            Bersihkan Filter
                        </a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('permohonan.create') }}" class="btn btn-primary btn-sm">
                            <span>Tambah Permohonan</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
