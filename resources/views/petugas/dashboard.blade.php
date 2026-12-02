@extends('layouts.app')

@section('title', 'Dashboard Petugas - Passport Management System')
@section('page_title', 'Dashboard Pelayanan Paspor')
@section('page_subtitle', 'Panel kerja operasional loket permohonan dan pencatatan pengambilan paspor')

@section('content')
    <!-- 1. Empat Kartu Statistik Operasional Petugas -->
    <div class="grid-cards">
        <!-- Kartu 1: Paspor Siap Diambil -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Paspor Siap Diambil</span>
                <span class="stat-value">{{ number_format($siapDiambil, 0, ',', '.') }}</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-ready">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        Tersedia di loket
                    </span>
                </div>
            </div>
            <div class="stat-icon icon-accent" title="Paspor Siap Diambil">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                    <circle cx="12" cy="11" r="3"></circle>
                    <line x1="7" y1="17" x2="17" y2="17"></line>
                </svg>
            </div>
        </div>

        <!-- Kartu 2: Pengambilan Selesai Hari Ini -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Diserahkan Hari Ini</span>
                <span class="stat-value">{{ number_format($selesaiHariIni, 0, ',', '.') }}</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-up">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        Hari Ini
                    </span>
                    <span>Tercatat sistem</span>
                </div>
            </div>
            <div class="stat-icon icon-success" title="Selesai Hari Ini">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
        </div>

        <!-- Kartu 3: Permohonan Menunggu Proses -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Menunggu Proses</span>
                <span class="stat-value">{{ number_format($menungguProses, 0, ',', '.') }}</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-pending">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        Proses Admin
                    </span>
                </div>
            </div>
            <div class="stat-icon icon-primary" title="Dalam Proses">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="12" y1="18" x2="12" y2="12"></line>
                    <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
            </div>
        </div>

        <!-- Kartu 4: Permohonan Masuk Hari Ini -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Permohonan Baru Hari Ini</span>
                <span class="stat-value">{{ number_format($totalPermohonanHariIni, 0, ',', '.') }}</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-info">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        Hari Ini
                    </span>
                </div>
            </div>
            <div class="stat-icon icon-secondary" title="Permohonan Hari Ini">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- 2. Grid Daftar Siap Diambil + Panduan Operasional -->
    <div class="dashboard-split-grid">
        <!-- Antrean Paspor Siap Diambil -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Antrean Siap Diambil di Loket</h2>
                    <p style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                        Pemohon yang dapat mengambil fisik paspor hari ini
                    </p>
                </div>
                <a href="{{ route('permohonan.index', ['status' => 'Siap diambil']) }}" class="btn-detail-action" style="text-decoration: none;">
                    Buka Loket
                </a>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Pemohon</th>
                            <th>No. Permohonan</th>
                            <th>No. Paspor</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($antreanSiapDiambil as $pm)
                            <tr>
                                <td>
                                    <div class="applicant-profile">
                                        <div class="applicant-avatar">{{ strtoupper(substr($pm->pemohon?->nama ?? 'PM', 0, 2)) }}</div>
                                        <div>
                                            <div class="applicant-name">{{ $pm->pemohon?->nama ?? '-' }}</div>
                                            <div class="applicant-id">NIK: {{ $pm->pemohon?->nik ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="code-badge">{{ $pm->nomor_permohonan }}</span></td>
                                <td>
                                    <span style="font-weight: 600; color: var(--color-primary);">
                                        {{ $pm->paspor?->nomor_paspor ?? 'Tersedia' }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('permohonan.ambil', $pm->id) }}" method="POST" onsubmit="return confirm('Konfirmasi penyerahan paspor untuk {{ $pm->pemohon?->nama }} ({{ $pm->nomor_permohonan }})?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-primary" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; background: #059669; border-color: #059669;">
                                            Konfirmasi Pengambilan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 2rem; color: var(--color-text-muted);">
                                    Tidak ada paspor yang menunggu pengambilan di loket.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Panduan Operasional & Status Loket Petugas -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Alur Pelayanan Loket</h2>
                    <p style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                        Standar Operasional Penyerahan Paspor
                    </p>
                </div>
                <span class="nav-badge" style="background-color: #059669;">SOP Loket</span>
            </div>

            <div class="activity-timeline">
                <div class="activity-item">
                    <div class="activity-avatar" style="background: var(--color-primary);">1</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Pemeriksaan Identitas</span>
                        </div>
                        <p class="activity-description">
                            Cocokkan KTP asli pemohon dan bukti pendaftaran nomor permohonan.
                        </p>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-avatar" style="background: var(--color-secondary);">2</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Pengambilan Fisik Paspor</span>
                        </div>
                        <p class="activity-description">
                            Ambil paspor fisik dari loket penyimpanan sesuai nomor register.
                        </p>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-avatar" style="background: var(--color-accent);">3</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Konfirmasi Pengambilan di Sistem</span>
                        </div>
                        <p class="activity-description">
                            Klik tombol <strong>"Ambil Paspor"</strong> pada antrean untuk menandai paspor telah diserahkan.
                        </p>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-avatar" style="background: #059669;">4</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Cetak Resi Bukti Pengambilan</span>
                        </div>
                        <p class="activity-description">
                            Cetak resi resmi serah terima paspor untuk ditandatangani pemohon dan arsip loket.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Tabel Transaksi Pengambilan Paspor Loket Terkini -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Daftar Pengambilan Paspor Terkini</h2>
                <p style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                    Transaksi penyerahan paspor yang ditangani oleh petugas pelayanan
                </p>
            </div>
            <div class="card-actions">
                <a href="{{ route('riwayat.index') }}" class="btn-detail-action" style="text-decoration: none;">
                    Riwayat Pengambilan
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Pemohon</th>
                        <th>Nomor Permohonan</th>
                        <th>Nomor Paspor</th>
                        <th>Waktu Pelayanan</th>
                        <th>Petugas Penanggung Jawab</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengambilanHariIni as $pg)
                        <tr>
                            <td>
                                <div class="applicant-profile">
                                    <div class="applicant-avatar">{{ strtoupper(substr($pg->permohonan?->pemohon?->nama ?? 'PM', 0, 2)) }}</div>
                                    <div>
                                        <div class="applicant-name">{{ $pg->permohonan?->pemohon?->nama ?? '-' }}</div>
                                        <div class="applicant-id">NIK: {{ $pg->permohonan?->pemohon?->nik ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="code-badge">{{ $pg->permohonan?->nomor_permohonan ?? '-' }}</span></td>
                            <td>
                                <span style="font-weight: 600; color: var(--color-primary);">
                                    {{ $pg->permohonan?->paspor?->nomor_paspor ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight: 500; color: var(--color-secondary);">
                                    {{ $pg->tanggal_pengambilan ? \Carbon\Carbon::parse($pg->tanggal_pengambilan)->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                                </div>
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
                                <a href="{{ route('pengambilan.cetak', $pg->id) }}" target="_blank" class="btn-detail-action btn-cetak-bukti" title="Cetak Bukti Pengambilan">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                        <rect x="6" y="14" width="12" height="8"></rect>
                                    </svg>
                                    Cetak Resi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--color-text-muted);">
                                Belum ada pengambilan paspor yang dicatat hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
