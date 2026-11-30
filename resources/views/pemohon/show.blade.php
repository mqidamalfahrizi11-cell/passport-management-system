@extends('layouts.app')

@section('title', 'Detail Pemohon: ' . $pemohon->nama . ' - Passport Management System')

@section('content')
<div style="max-width: 1000px; margin: 0 auto;">
    <!-- Breadcrumb Navigasi -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.82rem; color: var(--color-text-muted);">
            <a href="{{ route('pemohon.index') }}" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">Data Pemohon</a>
            <span>/</span>
            <span style="color: var(--color-secondary); font-weight: 600;">Rincian Detail</span>
        </div>

        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <a href="{{ route('pemohon.index') }}" class="btn btn-secondary btn-sm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali ke Daftar</span>
            </a>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('pemohon.edit', $pemohon->id) }}" class="btn btn-primary btn-sm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    <span>Edit Data</span>
                </a>

                <form action="{{ route('pemohon.destroy', $pemohon->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pemohon {{ $pemohon->nama }}?\n\nPerhatian: Data yang memiliki berkas permohonan tidak dapat dihapus.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                        <span>Hapus</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Kartu Informasi Detail Profil Pemohon -->
    <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 1.5rem;">
        <div class="detail-card-header">
            <div class="detail-user-profile">
                <div class="detail-avatar-large">
                    {{ strtoupper(substr($pemohon->nama, 0, 2)) }}
                </div>
                <div class="detail-profile-info">
                    <h1 class="detail-name">{{ $pemohon->nama }}</h1>
                    <div class="detail-subtitle">
                        <span>NIK: <strong>{{ $pemohon->nik }}</strong></span>
                        <span>&bull;</span>
                        <span>Terdaftar: {{ $pemohon->created_at ? $pemohon->created_at->translatedFormat('d F Y') : '-' }}</span>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <span class="status-badge {{ $pemohon->permohonan->count() > 0 ? 'status-ready' : 'status-completed' }}" style="background-color: rgba(255, 255, 255, 0.2); color: #FFFFFF;">
                    {{ $pemohon->permohonan->count() }} Riwayat Permohonan
                </span>
            </div>
        </div>

        <div class="detail-grid-container">
            <!-- Grup 1: Informasi Kependudukan -->
            <div class="detail-group">
                <div class="detail-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                        <line x1="7" y1="8" x2="17" y2="8"></line>
                        <line x1="7" y1="12" x2="17" y2="12"></line>
                        <line x1="7" y1="16" x2="12" y2="16"></line>
                    </svg>
                    <span>Identitas Kependudukan</span>
                </div>
                <div class="detail-field-list">
                    <div class="detail-field">
                        <span class="detail-field-label">Nomor Induk Kependudukan (NIK)</span>
                        <span class="detail-field-value">
                            <span class="code-badge" style="font-size: 0.85rem;">{{ $pemohon->nik }}</span>
                        </span>
                    </div>
                    <div class="detail-field">
                        <span class="detail-field-label">Nama Lengkap</span>
                        <span class="detail-field-value">{{ $pemohon->nama }}</span>
                    </div>
                    <div class="detail-field">
                        <span class="detail-field-label">Tempat, Tanggal Lahir</span>
                        <span class="detail-field-value">
                            {{ $pemohon->tempat_lahir }}, 
                            {{ \Carbon\Carbon::parse($pemohon->tanggal_lahir)->translatedFormat('d F Y') }}
                            <span style="font-size: 0.74rem; font-weight: normal; color: var(--color-text-muted);">
                                ({{ \Carbon\Carbon::parse($pemohon->tanggal_lahir)->age }} Tahun)
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Grup 2: Kontak & Domisili -->
            <div class="detail-group">
                <div class="detail-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span>Kontak & Domisili</span>
                </div>
                <div class="detail-field-list">
                    <div class="detail-field">
                        <span class="detail-field-label">Nomor Telepon / WhatsApp</span>
                        <span class="detail-field-value" style="display: flex; align-items: center; gap: 0.4rem;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #059669;">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>{{ $pemohon->no_telepon }}</span>
                        </span>
                    </div>
                    <div class="detail-field">
                        <span class="detail-field-label">Alamat Lengkap</span>
                        <span class="detail-field-value" style="font-weight: 500; line-height: 1.45;">
                            {{ $pemohon->alamat }}
                        </span>
                    </div>
                    <div class="detail-field">
                        <span class="detail-field-label">Terakhir Diperbarui</span>
                        <span class="detail-field-value" style="font-size: 0.8rem; font-weight: normal; color: var(--color-text-muted);">
                            {{ $pemohon->updated_at ? $pemohon->updated_at->translatedFormat('d F Y - H:i') : '-' }} WIB
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Permohonan Terkait -->
    <div class="card" style="padding: 1.5rem;">
        <div class="card-header" style="margin-bottom: 1.25rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-accent);">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
                <h2 class="card-title" style="font-size: 1.05rem;">Riwayat Berkas Permohonan Paspor</h2>
            </div>
            <span style="font-size: 0.78rem; color: var(--color-text-muted);">
                Total: {{ $pemohon->permohonan->count() }} Berkas
            </span>
        </div>

        @if($pemohon->permohonan->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No. Permohonan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>No. Paspor</th>
                            <th>Status Proses</th>
                            <th>Petugas Pendaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pemohon->permohonan as $permohonan)
                            <tr>
                                <td>
                                    <span class="code-badge">{{ $permohonan->nomor_permohonan }}</span>
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($permohonan->tanggal_permohonan)->translatedFormat('d F Y') }}
                                </td>
                                <td>
                                    @if($permohonan->paspor)
                                        <span class="code-badge" style="background-color: #ECFDF5; border-color: #A7F3D0; color: #065F46;">
                                            {{ $permohonan->paspor->nomor_paspor }}
                                        </span>
                                    @else
                                        <span style="color: var(--color-text-muted); font-size: 0.78rem;">Belum Terbit</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match($permohonan->status) {
                                            'selesai' => 'status-completed',
                                            'siap_ambil' => 'status-ready',
                                            default => 'status-process',
                                        };
                                        $statusLabel = match($permohonan->status) {
                                            'permohonan_baru' => 'Permohonan Baru',
                                            'verifikasi_berkas' => 'Verifikasi Berkas',
                                            'pembayaran' => 'Pembayaran',
                                            'foto_wawancara' => 'Foto & Wawancara',
                                            'pencetakan' => 'Pencetakan Paspor',
                                            'siap_ambil' => 'Siap Diambil',
                                            'selesai' => 'Selesai',
                                            'ditolak' => 'Ditolak',
                                            default => ucfirst(str_replace('_', ' ', $permohonan->status)),
                                        };
                                    @endphp
                                    <span class="status-badge {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>
                                    <span class="officer-badge">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        <span>{{ $permohonan->dibuatOleh->nama ?? 'Sistem' }}</span>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 2rem 1rem; color: var(--color-text-muted); font-size: 0.84rem;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 0.6rem; color: #CBD5E1;">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
                <div>Pemohon ini belum memiliki riwayat pengajuan permohonan paspor.</div>
            </div>
        @endif
    </div>
</div>
@endsection
