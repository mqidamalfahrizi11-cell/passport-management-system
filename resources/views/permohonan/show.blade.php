@extends('layouts.app')

@section('title', 'Detail Permohonan: ' . $permohonan->nomor_permohonan . ' - Passport Management System')

@section('content')
<div style="max-width: 1000px; margin: 0 auto;">
    <!-- Breadcrumb Navigasi & Aksi -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.82rem; color: var(--color-text-muted);">
            <a href="{{ route('permohonan.index') }}" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">Data Permohonan</a>
            <span>/</span>
            <span style="color: var(--color-secondary); font-weight: 600;">{{ $permohonan->nomor_permohonan }}</span>
        </div>

        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <!-- Tombol Tandai Siap Diambil untuk Admin jika status Menunggu proses -->
            @if(auth()->user()->isAdmin() && $permohonan->status === 'Menunggu proses')
                <form action="{{ route('permohonan.status.update', $permohonan->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Ubah status permohonan {{ $permohonan->nomor_permohonan }} menjadi \'Siap diambil\'?');">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Siap diambil">
                    <button type="submit" class="btn btn-primary btn-sm" title="Tandai paspor siap diambil">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Tandai Siap Diambil</span>
                    </button>
                </form>
            @endif

            <!-- Tombol Konfirmasi Pengambilan untuk Petugas jika status Siap Diambil -->
            @if(auth()->user()->isPetugas() && $permohonan->status === 'Siap diambil')
                <form action="{{ route('permohonan.ambil', $permohonan->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Konfirmasi penyerahan fisik paspor untuk {{ $permohonan->pemohon->nama ?? 'pemohon' }} ({{ $permohonan->nomor_permohonan }})?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success btn-sm" title="Konfirmasi penyerahan paspor">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Konfirmasi Pengambilan</span>
                    </button>
                </form>
            @endif

            @if($permohonan->pengambilan)
                <a href="{{ route('pengambilan.cetak', $permohonan->pengambilan->id) }}" target="_blank" class="btn btn-primary btn-sm" style="background: #059669; border-color: #059669;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span>Cetak Bukti Resi</span>
                </a>
            @endif

            <a href="{{ route('permohonan.index') }}" class="btn btn-secondary btn-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali</span>
            </a>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('permohonan.edit', $permohonan->id) }}" class="btn btn-primary btn-sm">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    <span>Edit</span>
                </a>

                <form action="{{ route('permohonan.destroy', $permohonan->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus permohonan {{ $permohonan->nomor_permohonan }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                        <span>Hapus</span>
                    </button>
                </form>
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

    <!-- Header Profil Permohonan -->
    <div class="card" style="padding: 0; overflow: hidden; margin-bottom: 1.5rem;">
        <div class="detail-card-header">
            <div class="detail-user-profile">
                <div class="detail-avatar-large">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                </div>
                <div class="detail-profile-info">
                    <h1 class="detail-name">{{ $permohonan->nomor_permohonan }}</h1>
                    <div class="detail-subtitle">
                        <span>Pengajuan: <strong>{{ \Carbon\Carbon::parse($permohonan->tanggal_permohonan)->translatedFormat('d F Y') }}</strong></span>
                        <span>&bull;</span>
                        <span>Dibuat oleh: {{ $permohonan->dibuatOleh->nama ?? 'Sistem' }}</span>
                    </div>
                </div>
            </div>

            @php
                $badgeBg = match($permohonan->status) {
                    'Sudah diambil' => '#10B981',
                    'Siap diambil' => 'var(--color-accent)',
                    default => '#F59E0B',
                };
            @endphp
            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <span class="status-badge" style="background-color: {{ $badgeBg }}; color: #FFFFFF; font-size: 0.82rem; padding: 0.4rem 0.95rem;">
                    {{ $permohonan->status }}
                </span>

                @if(auth()->user()->isAdmin())
                    @if($permohonan->status === 'Menunggu proses')
                        <form action="{{ route('permohonan.status.update', $permohonan->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="Siap diambil">
                            <button type="submit" class="btn btn-sm btn-primary" style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.85rem; font-size: 0.78rem;" onclick="return confirm('Ubah status permohonan {{ $permohonan->nomor_permohonan }} menjadi \'Siap diambil\'?');">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                <span>Tandai Siap Diambil</span>
                            </button>
                        </form>
                    @endif
                @elseif(auth()->user()->isPetugas())
                    @if($permohonan->status === 'Siap diambil')
                        <form action="{{ route('permohonan.ambil', $permohonan->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Konfirmasi penyerahan paspor untuk {{ $permohonan->pemohon->nama ?? 'pemohon' }} ({{ $permohonan->nomor_permohonan }})?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success" style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.85rem; font-size: 0.78rem;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Konfirmasi Pengambilan</span>
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>

        <div class="detail-grid-container">
            <!-- Informasi Berkas Permohonan -->
            <div class="detail-group">
                <div class="detail-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                        <line x1="7" y1="8" x2="17" y2="8"></line>
                        <line x1="7" y1="12" x2="17" y2="12"></line>
                    </svg>
                    <span>Informasi Berkas</span>
                </div>
                <div class="detail-field-list">
                    <div class="detail-field">
                        <span class="detail-field-label">Nomor Permohonan</span>
                        <span class="detail-field-value">
                            <span class="code-badge" style="font-size: 0.85rem;">{{ $permohonan->nomor_permohonan }}</span>
                        </span>
                    </div>
                    <div class="detail-field">
                        <span class="detail-field-label">Tanggal Pengajuan</span>
                        <span class="detail-field-value">
                            {{ \Carbon\Carbon::parse($permohonan->tanggal_permohonan)->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                    <div class="detail-field">
                        <span class="detail-field-label">Status Terkini</span>
                        <span class="detail-field-value" style="color: var(--color-primary); font-weight: 700;">
                            {{ $permohonan->status }}
                        </span>
                    </div>
                    @if($permohonan->pengambilan)
                        <div class="detail-field" style="padding-top: 0.4rem; border-top: 1px dashed var(--color-border);">
                            <span class="detail-field-label" style="color: #059669; font-weight: 600;">Diserahkan Oleh Petugas</span>
                            <span class="detail-field-value" style="color: #065F46; font-size: 0.84rem;">
                                {{ $permohonan->pengambilan->petugas->nama ?? 'Petugas Pelayanan' }} ({{ \Carbon\Carbon::parse($permohonan->pengambilan->tanggal_pengambilan)->translatedFormat('d M Y - H:i') }} WIB)
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Data Pemohon Terkait -->
            <div class="detail-group">
                <div class="detail-group-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Data Pemohon Terkait</span>
                </div>
                @if($permohonan->pemohon)
                    <div class="detail-field-list">
                        <div class="detail-field">
                            <span class="detail-field-label">NIK Pemohon</span>
                            <span class="detail-field-value">
                                <span class="code-badge">{{ $permohonan->pemohon->nik }}</span>
                            </span>
                        </div>
                        <div class="detail-field">
                            <span class="detail-field-label">Nama Pemohon</span>
                            <span class="detail-field-value">
                                <a href="{{ route('pemohon.show', $permohonan->pemohon->id) }}" style="color: var(--color-primary); text-decoration: none; font-weight: 600;" title="Buka Detail Pemohon">
                                    {{ $permohonan->pemohon->nama }} &rarr;
                                </a>
                            </span>
                        </div>
                        <div class="detail-field">
                            <span class="detail-field-label">Kontak / Telepon</span>
                            <span class="detail-field-value">{{ $permohonan->pemohon->no_telepon }}</span>
                        </div>
                        <div class="detail-field">
                            <span class="detail-field-label">Alamat</span>
                            <span class="detail-field-value" style="font-weight: normal; font-size: 0.82rem; color: var(--color-text-muted);">
                                {{ $permohonan->pemohon->alamat }}
                            </span>
                        </div>
                    </div>
                @else
                    <div style="color: var(--color-text-muted); font-size: 0.82rem;">Data pemohon tidak ditemukan.</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Riwayat Perubahan Status Sederhana (Tabel riwayat_status) -->
    <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
        <div class="card-header" style="margin-bottom: 1.25rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-accent);">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <h2 class="card-title" style="font-size: 1.05rem;">Riwayat Perubahan Status</h2>
            </div>
        </div>

        @if($permohonan->riwayatStatus->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">No</th>
                            <th>Status Sebelum</th>
                            <th>Status Sesudah</th>
                            <th>Diubah Oleh</th>
                            <th>Waktu Perubahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permohonan->riwayatStatus as $index => $riwayat)
                            <tr>
                                <td style="text-align: center; color: var(--color-text-muted); font-size: 0.8rem;">
                                    {{ $loop->iteration }}
                                </td>
                                <td>
                                    @if($riwayat->status_sebelum)
                                        @php
                                            $classSeb = match($riwayat->status_sebelum) {
                                                'Sudah diambil' => 'status-completed',
                                                'Siap diambil' => 'status-ready',
                                                default => 'status-process',
                                            };
                                        @endphp
                                        <span class="status-badge {{ $classSeb }}">
                                            {{ $riwayat->status_sebelum }}
                                        </span>
                                    @else
                                        <span style="color: var(--color-text-muted); font-size: 0.76rem;">(Pendaftaran Awal)</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badgeClassSesudah = match($riwayat->status_sesudah) {
                                            'Sudah diambil' => 'status-completed',
                                            'Siap diambil' => 'status-ready',
                                            default => 'status-process',
                                        };
                                    @endphp
                                    <span class="status-badge {{ $badgeClassSesudah }}">
                                        {{ $riwayat->status_sesudah }}
                                    </span>
                                </td>
                                <td>
                                    <span class="officer-badge">
                                        <span>{{ $riwayat->user->nama ?? 'Sistem' }}</span>
                                        @if($riwayat->user)
                                            <span class="code-badge" style="font-size: 0.7rem;">{{ $riwayat->user->id_pegawai }}</span>
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <div style="font-weight: 500; color: var(--color-secondary);">
                                        {{ \Carbon\Carbon::parse($riwayat->waktu_perubahan)->translatedFormat('d F Y - H:i') }} WIB
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 2rem 1rem; color: var(--color-text-muted); font-size: 0.84rem; background-color: #F8FAFC; border-radius: var(--radius-md); border: 1px dashed var(--color-border);">
                Belum ada riwayat perubahan status lanjutan. Status saat ini masih <strong>"Menunggu proses"</strong>.
            </div>
        @endif
    </div>
</div>
@endsection
