@extends('layouts.app')

@section('title', 'Riwayat Sistem & Pengambilan - Passport Management System')

@section('content')
<div class="pemohon-container">
    <!-- Header Halaman -->
    <div class="card" style="margin-bottom: 1.5rem; padding: 1.25rem 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Riwayat Aktivitas & Serah Terima Paspor
                </h1>
                <p style="font-size: 0.82rem; color: var(--color-text-muted);">
                    Jejak audit seluruh perubahan tahapan status permohonan dan log transaksi penyerahan buku paspor.
                </p>
            </div>
        </div>
    </div>

    <!-- Filter Tab & Pencarian -->
    <div class="card" style="padding: 1.25rem 1.5rem; margin-bottom: 1.5rem;">
        <!-- Tab Navigasi -->
        <div style="display: flex; border-bottom: 1px solid #E2E8F0; margin-bottom: 1.25rem; gap: 1.5rem;">
            <a href="{{ route('riwayat.index', ['tab' => 'status', 'search' => request('search'), 'tanggal_mulai' => request('tanggal_mulai'), 'tanggal_selesai' => request('tanggal_selesai')]) }}" 
               style="text-decoration: none; padding-bottom: 0.75rem; font-size: 0.88rem; font-weight: 600; color: {{ $tab === 'status' ? 'var(--color-primary)' : 'var(--color-text-muted)' }}; border-bottom: 2px solid {{ $tab === 'status' ? 'var(--color-primary)' : 'transparent' }}; display: flex; align-items: center; gap: 0.4rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span>Riwayat Perubahan Status ({{ $riwayatStatus->total() }})</span>
            </a>

            <a href="{{ route('riwayat.index', ['tab' => 'pengambilan', 'search' => request('search'), 'tanggal_mulai' => request('tanggal_mulai'), 'tanggal_selesai' => request('tanggal_selesai')]) }}" 
               style="text-decoration: none; padding-bottom: 0.75rem; font-size: 0.88rem; font-weight: 600; color: {{ $tab === 'pengambilan' ? 'var(--color-primary)' : 'var(--color-text-muted)' }}; border-bottom: 2px solid {{ $tab === 'pengambilan' ? 'var(--color-primary)' : 'transparent' }}; display: flex; align-items: center; gap: 0.4rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>Riwayat Penyerahan Paspor ({{ $riwayatPengambilan->total() }})</span>
            </a>
        </div>

        <!-- Form Filter -->
        <form action="{{ route('riwayat.index') }}" method="GET" style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: flex-end;">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div style="flex: 1; min-width: 220px;">
                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Pencarian
                </label>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari Pemohon, NIK, No. Permohonan, atau Petugas..."
                    class="search-box-input"
                    style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;"
                >
            </div>

            <div>
                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Dari Tanggal
                </label>
                <input 
                    type="date" 
                    name="tanggal_mulai" 
                    value="{{ request('tanggal_mulai') }}" 
                    style="border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;"
                >
            </div>

            <div>
                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Sampai Tanggal
                </label>
                <input 
                    type="date" 
                    name="tanggal_selesai" 
                    value="{{ request('tanggal_selesai') }}" 
                    style="border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;"
                >
            </div>

            <div>
                <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.82rem;">
                    Terapkan Filter
                </button>
                @if(request('search') || request('tanggal_mulai') || request('tanggal_selesai'))
                    <a href="{{ route('riwayat.index', ['tab' => $tab]) }}" class="btn btn-secondary" style="padding: 0.5rem 0.75rem; font-size: 0.82rem;">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tampilan Tab 1: Riwayat Perubahan Status -->
    @if($tab === 'status')
        <div class="card" style="padding: 1.5rem;">
            @if($riwayatStatus->count() > 0)
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">Nomor</th>
                                <th>Nomor Permohonan</th>
                                <th>Nama Pemohon</th>
                                <th>Status Sebelumnya</th>
                                <th>Status Baru</th>
                                <th>Petugas</th>
                                <th>Waktu Perubahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayatStatus as $idx => $r)
                                <tr>
                                    <td>{{ $riwayatStatus->firstItem() + $idx }}</td>
                                    <td>
                                        <a href="{{ route('permohonan.show', $r->permohonan_id) }}" class="code-badge" style="text-decoration: none;">
                                            {{ $r->permohonan?->nomor_permohonan ?? '-' }}
                                        </a>
                                    </td>
                                    <td>
                                        <div style="font-weight: 500;">{{ $r->permohonan?->pemohon?->nama ?? '-' }}</div>
                                        <div style="font-size: 0.72rem; color: var(--color-text-muted);">NIK: {{ $r->permohonan?->pemohon?->nik ?? '-' }}</div>
                                    </td>
                                    <td>
                                        @if($r->status_sebelum)
                                            <span class="status-badge" style="background-color: #F1F5F9; color: #475569;">{{ $r->status_sebelum }}</span>
                                        @else
                                            <span style="color: var(--color-text-muted); font-size: 0.78rem;">Pendaftaran Awal</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $cls = match($r->status_sesudah) {
                                                'Siap diambil' => 'status-ready',
                                                'Sudah diambil' => 'status-completed',
                                                default => 'status-pending'
                                            };
                                        @endphp
                                        <span class="status-badge {{ $cls }}">{{ $r->status_sesudah }}</span>
                                    </td>
                                    <td>
                                        <div class="officer-badge">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                            <span>{{ $r->user?->nama ?? 'Sistem' }} ({{ $r->user?->role ?? '-' }})</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--color-primary);">
                                            {{ $r->waktu_perubahan ? $r->waktu_perubahan->translatedFormat('d M Y, H:i') : '-' }} WIB
                                        </div>
                                        <div style="font-size: 0.72rem; color: var(--color-text-muted);">
                                            {{ $r->waktu_perubahan ? $r->waktu_perubahan->diffForHumans() : '' }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrapper" style="margin-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; font-size: 0.8rem; color: var(--color-text-muted);">
                    <div>
                        Menampilkan <strong>{{ $riwayatStatus->firstItem() }}</strong> sampai <strong>{{ $riwayatStatus->lastItem() }}</strong> dari <strong>{{ $riwayatStatus->total() }}</strong> riwayat
                    </div>
                    <div>
                        {{ $riwayatStatus->links() }}
                    </div>
                </div>
            @else
                <div class="empty-state" style="text-align: center; padding: 3rem 1.5rem; color: var(--color-text-muted);">
                    Belum ada riwayat perubahan status yang sesuai kriteria pencarian.
                </div>
            @endif
        </div>
    @endif

    <!-- Tampilan Tab 2: Riwayat Penyerahan Paspor -->
    @if($tab === 'pengambilan')
        <div class="card" style="padding: 1.5rem;">
            @if($riwayatPengambilan->count() > 0)
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Waktu Serah Terima</th>
                                <th>Nama Pemohon</th>
                                <th>No. Permohonan</th>
                                <th>Nomor Paspor</th>
                                <th>Petugas Penyerah</th>
                                <th>Metode Verifikasi</th>
                                <th style="text-align: right;">Bukti Cetak</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayatPengambilan as $idx => $pg)
                                <tr>
                                    <td>{{ $riwayatPengambilan->firstItem() + $idx }}</td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--color-primary);">
                                            {{ $pg->tanggal_pengambilan ? $pg->tanggal_pengambilan->translatedFormat('d M Y, H:i') : '-' }} WIB
                                        </div>
                                    </td>
                                    <td>
                                        <div class="applicant-profile">
                                            <div class="applicant-avatar">{{ strtoupper(substr($pg->permohonan?->pemohon?->nama ?? 'PM', 0, 2)) }}</div>
                                            <div>
                                                <div class="applicant-name">{{ $pg->permohonan?->pemohon?->nama ?? '-' }}</div>
                                                <div class="applicant-id">NIK: {{ $pg->permohonan?->pemohon?->nik ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="code-badge">{{ $pg->permohonan?->nomor_permohonan ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: var(--color-primary);">
                                            {{ $pg->permohonan?->paspor?->nomor_paspor ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="officer-badge">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                            <span>{{ $pg->petugas?->nama ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-size: 0.78rem; color: var(--color-text-muted);">
                                            {{ $pg->bukti_pengambilan ?? 'KTP Asli' }}
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('pengambilan.cetak', $pg->id) }}" target="_blank" class="btn-detail-action btn-cetak-bukti" title="Cetak Bukti Resi">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                                <rect x="6" y="14" width="12" height="8"></rect>
                                            </svg>
                                            Cetak Bukti
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrapper" style="margin-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; font-size: 0.8rem; color: var(--color-text-muted);">
                    <div>
                        Menampilkan <strong>{{ $riwayatPengambilan->firstItem() }}</strong> sampai <strong>{{ $riwayatPengambilan->lastItem() }}</strong> dari <strong>{{ $riwayatPengambilan->total() }}</strong> transaksi
                    </div>
                    <div>
                        {{ $riwayatPengambilan->links() }}
                    </div>
                </div>
            @else
                <div class="empty-state" style="text-align: center; padding: 3rem 1.5rem; color: var(--color-text-muted);">
                    Belum ada riwayat penyerahan paspor yang sesuai kriteria pencarian.
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
