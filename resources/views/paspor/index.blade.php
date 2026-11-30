@extends('layouts.app')

@section('title', 'Data Paspor - Passport Management System')

@section('content')
<div class="pemohon-container">
    <!-- Header Halaman -->
    <div class="card" style="margin-bottom: 1.5rem; padding: 1.25rem 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Buku & Dokumen Paspor
                </h1>
                <p style="font-size: 0.82rem; color: var(--color-text-muted);">
                    Daftar nomor register paspor yang telah diterbitkan dan masa berlaku dokumen.
                </p>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('paspor.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 0.9rem; font-size: 0.85rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>Terbitkan Paspor Baru</span>
                </a>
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

    <!-- Kartu Tabel Paspor -->
    <div class="card" style="padding: 1.5rem;">
        <div class="table-toolbar">
            <form action="{{ route('paspor.index') }}" method="GET" class="search-box-wrapper">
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
                    placeholder="Cari Nomor Paspor, Permohonan, atau Nama..."
                    autocomplete="off"
                >
                @if(request('search'))
                    <a href="{{ route('paspor.index') }}" class="search-clear-btn" title="Reset Pencarian">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </a>
                @endif
            </form>
        </div>

        @if($paspors->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nomor Paspor</th>
                            <th>Nama Pemohon</th>
                            <th>No. Permohonan</th>
                            <th>Tanggal Terbit</th>
                            <th>Masa Berlaku</th>
                            <th>Status Permohonan</th>
                            <th style="text-align: right; width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paspors as $index => $paspor)
                            <tr>
                                <td>{{ $paspors->firstItem() + $index }}</td>
                                <td>
                                    <span style="font-weight: 700; color: var(--color-primary); font-size: 0.9rem; font-family: monospace;">
                                        {{ $paspor->nomor_paspor }}
                                    </span>
                                </td>
                                <td>
                                    <div class="applicant-profile">
                                        <div class="applicant-avatar">{{ strtoupper(substr($paspor->permohonan?->pemohon?->nama ?? 'PM', 0, 2)) }}</div>
                                        <div>
                                            <div class="applicant-name">{{ $paspor->permohonan?->pemohon?->nama ?? '-' }}</div>
                                            <div class="applicant-id">NIK: {{ $paspor->permohonan?->pemohon?->nik ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="code-badge">{{ $paspor->permohonan?->nomor_permohonan ?? '-' }}</span>
                                </td>
                                <td>
                                    <div style="font-weight: 500; color: var(--color-secondary);">
                                        {{ $paspor->tanggal_terbit ? $paspor->tanggal_terbit->translatedFormat('d M Y') : '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 500; color: var(--color-secondary);">
                                        s/d {{ $paspor->tanggal_berlaku ? $paspor->tanggal_berlaku->translatedFormat('d M Y') : '-' }}
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $st = $paspor->permohonan?->status ?? '-';
                                        $cls = match($st) {
                                            'Siap diambil' => 'status-ready',
                                            'Sudah diambil' => 'status-completed',
                                            default => 'status-pending'
                                        };
                                    @endphp
                                    <span class="status-badge {{ $cls }}">{{ $st }}</span>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 0.35rem; align-items: center;">
                                        <a href="{{ route('paspor.show', $paspor->id) }}" class="btn-detail-action" title="Detail Paspor">
                                            Detail
                                        </a>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('paspor.edit', $paspor->id) }}" class="btn-detail-action" title="Edit Paspor">
                                                Edit
                                            </a>
                                            <form action="{{ route('paspor.destroy', $paspor->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paspor {{ $paspor->nomor_paspor }}?');" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-detail-action" style="color: #DC2626; border-color: #FCA5A5;" title="Hapus Paspor">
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
                    Menampilkan <strong>{{ $paspors->firstItem() }}</strong> sampai <strong>{{ $paspors->lastItem() }}</strong> dari <strong>{{ $paspors->total() }}</strong> paspor
                </div>
                <div>
                    {{ $paspors->links() }}
                </div>
            </div>
        @else
            <div class="empty-state" style="text-align: center; padding: 3rem 1.5rem;">
                <h3 style="font-size: 1.1rem; color: var(--color-primary); margin-bottom: 0.5rem;">
                    @if(request('search'))
                        Data Paspor Tidak Ditemukan
                    @else
                        Belum Ada Data Paspor
                    @endif
                </h3>
                <p style="font-size: 0.82rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
                    @if(request('search'))
                        Tidak ada paspor yang cocok dengan kata kunci pencarian "{{ request('search') }}".
                    @else
                        Belum ada nomor paspor yang diterbitkan untuk permohonan yang masuk.
                    @endif
                </p>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('paspor.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 1rem; font-size: 0.85rem;">
                        Terbitkan Paspor
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
