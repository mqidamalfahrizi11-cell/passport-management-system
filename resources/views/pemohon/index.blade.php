@extends('layouts.app')

@section('title', 'Data Pemohon - Passport Management System')

@section('content')
<div class="pemohon-container">
    <!-- Header Halaman -->
    <div class="card" style="margin-bottom: 1.5rem; padding: 1.25rem 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Data Pemohon Paspor
                </h1>
                <p style="font-size: 0.82rem; color: var(--color-text-muted);">
                    Kelola data identitas dan informasi pemohon pembuatan paspor baru maupun penggantian.
                </p>
            </div>
            @if(auth()->user()->isAdmin())
                <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalImportCsv').style.display = 'flex'" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 0.9rem; font-size: 0.85rem;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        <span>Import CSV/Excel</span>
                    </button>
                    <a href="{{ route('pemohon.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 0.9rem; font-size: 0.85rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>Tambah Pemohon Baru</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Notifikasi Flash Message -->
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

    <!-- Kartu Tabel Pemohon -->
    <div class="card" style="padding: 1.5rem;">
        <!-- Toolbar & Filter Pencarian -->
        <div class="table-toolbar">
            <form action="{{ route('pemohon.index') }}" method="GET" class="search-box-wrapper">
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
                    placeholder="Cari NIK, Nama, atau Telepon..."
                    autocomplete="off"
                >
                @if(request('search'))
                    <a href="{{ route('pemohon.index') }}" class="search-clear-btn" title="Reset Pencarian">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </a>
                @endif
            </form>

            <div style="font-size: 0.82rem; color: var(--color-text-muted);">
                Total Data: <strong style="color: var(--color-primary);">{{ $pemohons->total() }}</strong> Pemohon
            </div>
        </div>

        <!-- Tabel Data -->
        @if($pemohons->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">No</th>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>Tempat, Tgl Lahir</th>
                            <th>No. Telepon</th>
                            <th>Alamat Domisili</th>
                            <th style="text-align: center;">Permohonan</th>
                            <th style="text-align: center; width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pemohons as $index => $pemohon)
                            <tr>
                                <td style="text-align: center; color: var(--color-text-muted); font-size: 0.8rem;">
                                    {{ ($pemohons->currentPage() - 1) * $pemohons->perPage() + $loop->iteration }}
                                </td>
                                <td>
                                    <span class="code-badge" style="font-weight: 600; letter-spacing: 0.5px;">
                                        {{ $pemohon->nik }}
                                    </span>
                                </td>
                                <td>
                                    <div class="applicant-profile">
                                        <div class="applicant-avatar">
                                            {{ strtoupper(substr($pemohon->nama, 0, 2)) }}
                                        </div>
                                        <div class="applicant-name">
                                            {{ $pemohon->nama }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 500; color: var(--color-secondary);">{{ $pemohon->tempat_lahir }}</div>
                                    <div style="font-size: 0.74rem; color: var(--color-text-muted);">
                                        {{ \Carbon\Carbon::parse($pemohon->tanggal_lahir)->translatedFormat('d F Y') }}
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.4rem; color: var(--color-secondary);">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-accent); flex-shrink: 0;">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                        </svg>
                                        <span>{{ $pemohon->no_telepon }}</span>
                                    </div>
                                </td>
                                <td style="max-width: 200px;">
                                    <span style="font-size: 0.8rem; color: var(--color-text-muted); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.35;" title="{{ $pemohon->alamat }}">
                                        {{ $pemohon->alamat }}
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <span class="status-badge {{ $pemohon->permohonan_count > 0 ? 'status-ready' : 'status-completed' }}">
                                        {{ $pemohon->permohonan_count }} Berkas
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <div class="table-actions" style="justify-content: center;">
                                        <!-- Tombol Detail (Semua Role) -->
                                        <a href="{{ route('pemohon.show', $pemohon->id) }}" class="btn-action btn-action-view" title="Lihat Rincian Detail">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        @if(auth()->user()->isAdmin())
                                            <!-- Tombol Edit (Hanya Admin) -->
                                            <a href="{{ route('pemohon.edit', $pemohon->id) }}" class="btn-action btn-action-edit" title="Ubah Data Pemohon">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </a>

                                            <!-- Tombol Hapus (Hanya Admin) -->
                                            <form action="{{ route('pemohon.destroy', $pemohon->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pemohon {{ $pemohon->nama }} (NIK: {{ $pemohon->nik }})?\n\nPerhatian: Data yang sudah memiliki permohonan tidak dapat dihapus.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-action-delete" title="Hapus Data Pemohon">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                                        <line x1="14" y1="11" x2="14" y2="17"></line>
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
                    Menampilkan data ke <strong>{{ $pemohons->firstItem() }}</strong> sampai <strong>{{ $pemohons->lastItem() }}</strong> dari total <strong>{{ $pemohons->total() }}</strong> hasil
                </div>
                <div>
                    {{ $pemohons->links() }}
                </div>
            </div>
        @else
            <!-- Tampilan Kosong -->
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <line x1="17" y1="8" x2="23" y2="8"></line>
                    </svg>
                </div>
                <h3 class="empty-state-title">
                    @if(request('search'))
                        Data Pemohon Tidak Ditemukan
                    @else
                        Belum Ada Data Pemohon
                    @endif
                </h3>
                <p class="empty-state-desc">
                    @if(request('search'))
                        Tidak ada data pemohon yang cocok dengan kata kunci pencarian "{{ request('search') }}". Silakan coba kata kunci lain atau bersihkan pencarian.
                    @else
                        Saat ini belum ada data pemohon yang terdaftar dalam sistem Passport Management.
                    @endif
                </p>
                <div>
                    @if(request('search'))
                        <a href="{{ route('pemohon.index') }}" class="btn btn-secondary">
                            Bersihkan Pencarian
                        </a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('pemohon.create') }}" class="btn btn-primary">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            <span>Tambah Pemohon Pertama</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>

    @if(auth()->user()->isAdmin())
        <!-- Modal Import CSV -->
        <div id="modalImportCsv" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; padding: 1rem; backdrop-filter: blur(2px);">
            <div style="background: #ffffff; border-radius: 12px; width: 100%; max-width: 480px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); overflow: hidden;">
                <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.6rem;">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(23, 43, 77, 0.08); display: flex; align-items: center; justify-content: center; color: var(--color-primary);">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                        </div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--color-primary); margin: 0;">
                            Import Data Pemohon
                        </h3>
                    </div>
                    <button type="button" onclick="document.getElementById('modalImportCsv').style.display = 'none'" style="background: transparent; border: none; cursor: pointer; color: var(--color-text-muted);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form action="{{ route('pemohon.import') }}" method="POST" enctype="multipart/form-data" style="padding: 1.5rem;">
                    @csrf
                    <p style="font-size: 0.82rem; color: var(--color-text-muted); line-height: 1.5; margin-bottom: 1.25rem;">
                        Unggah file CSV (.csv) berisi daftar pemohon paspor. Kolom yang wajib: <code>nik</code>, <code>nama</code>, <code>tempat_lahir</code>, <code>tanggal_lahir</code>, <code>alamat</code>, <code>no_telepon</code>.
                    </p>

                    <div style="margin-bottom: 1.25rem;">
                        <label style="display: block; font-size: 0.8rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                            Pilih File CSV
                        </label>
                        <input type="file" name="file_csv" accept=".csv" required style="width: 100%; font-size: 0.82rem; padding: 0.5rem; border: 1px solid #CBD5E1; border-radius: 8px;">
                    </div>

                    <div style="background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 8px; padding: 0.85rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                        <div style="font-size: 0.78rem; color: var(--color-text-muted);">
                            Belum punya template CSV?
                        </div>
                        <a href="{{ route('pemohon.template') }}" class="btn-detail-action" style="text-decoration: none; font-size: 0.75rem; padding: 0.3rem 0.6rem;">
                            Unduh Template
                        </a>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalImportCsv').style.display = 'none'" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.85rem;">
                            Mulai Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
