@extends('layouts.app')

@section('title', 'Detail Paspor - Passport Management System')

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding-bottom: 2rem;">
    <!-- Breadcrumb & Navigasi -->
    <div style="margin-bottom: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
        <a href="{{ route('paspor.index') }}" class="btn-detail-action" style="display: inline-flex; align-items: center; gap: 0.35rem; text-decoration: none;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Daftar Paspor
        </a>

        @if(auth()->user()->isAdmin())
            <div style="display: flex; gap: 0.5rem;">
                <a href="{{ route('paspor.edit', $paspor->id) }}" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.45rem 0.85rem;">
                    Edit Paspor
                </a>
                @if($paspor->permohonan?->status !== 'Sudah diambil')
                    <form action="{{ route('paspor.destroy', $paspor->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paspor ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.45rem 0.85rem; color: #DC2626; border-color: #FCA5A5;">
                            Hapus Paspor
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    <!-- Kartu Informasi Paspor Utama -->
    <div class="card" style="padding: 1.75rem; margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; border-bottom: 1px solid #E2E8F0; padding-bottom: 1.25rem; margin-bottom: 1.5rem;">
            <div>
                <span style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-accent);">
                    Dokumen Paspor Resmi Republik Indonesia
                </span>
                <h1 style="font-size: 1.6rem; font-weight: 700; color: var(--color-primary); font-family: monospace; letter-spacing: 1px; margin: 0.25rem 0 0.5rem 0;">
                    {{ $paspor->nomor_paspor }}
                </h1>
                <div style="font-size: 0.82rem; color: var(--color-text-muted);">
                    ID Dokumen: #{{ $paspor->id }} &bull; Didaftarkan: {{ $paspor->created_at->translatedFormat('d M Y, H:i') }} WIB
                </div>
            </div>

            @php
                $st = $paspor->permohonan?->status ?? '-';
                $cls = match($st) {
                    'Siap diambil' => 'status-ready',
                    'Sudah diambil' => 'status-completed',
                    default => 'status-pending'
                };
            @endphp
            <div style="text-align: right;">
                <span class="status-badge {{ $cls }}" style="font-size: 0.85rem; padding: 0.4rem 0.85rem;">
                    Status: {{ $st }}
                </span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem;">
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 1rem;">
                <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-bottom: 0.25rem;">Tanggal Terbit</div>
                <div style="font-size: 1rem; font-weight: 600; color: var(--color-primary);">
                    {{ $paspor->tanggal_terbit ? $paspor->tanggal_terbit->translatedFormat('d F Y') : '-' }}
                </div>
            </div>

            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 1rem;">
                <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-bottom: 0.25rem;">Masa Berlaku Hingga</div>
                <div style="font-size: 1rem; font-weight: 600; color: var(--color-primary);">
                    {{ $paspor->tanggal_berlaku ? $paspor->tanggal_berlaku->translatedFormat('d F Y') : '-' }}
                </div>
            </div>

            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 1rem;">
                <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-bottom: 0.25rem;">Masa Aktif Dokumen</div>
                <div style="font-size: 1rem; font-weight: 600; color: #059669;">
                    {{ $paspor->tanggal_berlaku && $paspor->tanggal_berlaku->isPast() ? 'Sudah Kedaluwarsa' : ($paspor->tanggal_berlaku ? $paspor->tanggal_berlaku->diffForHumans(['parts' => 2]) : '-') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Pemilik Paspor & Permohonan -->
    <div class="card" style="padding: 1.75rem; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.05rem; font-weight: 600; color: var(--color-primary); margin: 0 0 1rem 0; border-bottom: 1px solid #E2E8F0; padding-bottom: 0.75rem;">
            Informasi Pemilik Paspor & Permohonan
        </h2>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.85rem;">
            <div>
                <span style="color: var(--color-text-muted);">Nama Lengkap:</span>
                <div style="font-weight: 600; color: var(--color-primary); font-size: 0.95rem; margin-top: 0.15rem;">
                    {{ $paspor->permohonan?->pemohon?->nama ?? '-' }}
                </div>
            </div>
            <div>
                <span style="color: var(--color-text-muted);">Nomor Induk Kependudukan (NIK):</span>
                <div style="font-weight: 600; margin-top: 0.15rem;">
                    {{ $paspor->permohonan?->pemohon?->nik ?? '-' }}
                </div>
            </div>
            <div>
                <span style="color: var(--color-text-muted);">Tempat, Tanggal Lahir:</span>
                <div style="font-weight: 500; margin-top: 0.15rem;">
                    {{ $paspor->permohonan?->pemohon?->tempat_lahir ?? '-' }}, 
                    {{ $paspor->permohonan?->pemohon?->tanggal_lahir ? $paspor->permohonan->pemohon->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                </div>
            </div>
            <div>
                <span style="color: var(--color-text-muted);">Nomor Telepon:</span>
                <div style="font-weight: 500; margin-top: 0.15rem;">
                    {{ $paspor->permohonan?->pemohon?->no_telepon ?? '-' }}
                </div>
            </div>
            <div style="grid-column: span 2;">
                <span style="color: var(--color-text-muted);">Alamat Tempat Tinggal:</span>
                <div style="font-weight: 500; margin-top: 0.15rem;">
                    {{ $paspor->permohonan?->pemohon?->alamat ?? '-' }}
                </div>
            </div>
            <div>
                <span style="color: var(--color-text-muted);">Nomor Registrasi Permohonan:</span>
                <div style="margin-top: 0.25rem;">
                    <a href="{{ route('permohonan.show', $paspor->permohonan_id) }}" class="code-badge" style="text-decoration: none; font-size: 0.8rem;">
                        {{ $paspor->permohonan?->nomor_permohonan ?? '-' }} &rarr;
                    </a>
                </div>
            </div>
            <div>
                <span style="color: var(--color-text-muted);">Tanggal Permohonan:</span>
                <div style="font-weight: 500; margin-top: 0.15rem;">
                    {{ $paspor->permohonan?->tanggal_permohonan ? $paspor->permohonan->tanggal_permohonan->translatedFormat('d F Y') : '-' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Status Pengambilan Fisik Paspor -->
    <div class="card" style="padding: 1.75rem;">
        <h2 style="font-size: 1.05rem; font-weight: 600; color: var(--color-primary); margin: 0 0 1rem 0; border-bottom: 1px solid #E2E8F0; padding-bottom: 0.75rem;">
            Informasi Penyerahan / Pengambilan Paspor
        </h2>

        @if($paspor->permohonan?->pengambilan)
            @php $pg = $paspor->permohonan->pengambilan; @endphp
            <div style="background: rgba(5, 150, 105, 0.05); border: 1px solid #A7F3D0; border-radius: 8px; padding: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <div style="color: #059669; font-weight: 600; font-size: 0.95rem; margin-bottom: 0.25rem;">
                        Paspor Telah Diserahkan Kepada Pemohon
                    </div>
                    <div style="font-size: 0.82rem; color: var(--color-text-muted);">
                        Waktu Penyerahan: <strong>{{ \Carbon\Carbon::parse($pg->tanggal_ambil)->translatedFormat('d F Y, H:i') }} WIB</strong><br>
                        Petugas Loket: <strong>{{ $pg->petugas?->nama ?? '-' }} (ID: {{ $pg->petugas?->id_pegawai ?? '-' }})</strong>
                    </div>
                </div>

                <a href="{{ route('pengambilan.cetak', $pg->id) }}" target="_blank" class="btn btn-primary" style="background: #059669; border-color: #059669; font-size: 0.85rem; padding: 0.5rem 1rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span>Cetak Resi Bukti Pengambilan</span>
                </a>
            </div>
        @else
            <div style="background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 8px; padding: 1.5rem; text-align: center; color: var(--color-text-muted); font-size: 0.85rem;">
                Paspor fisik belum diambil di loket pelayanan.
                @if(auth()->user()->isPetugas() && $paspor->permohonan?->status === 'Siap diambil')
                    <div style="margin-top: 1rem;">
                        <form action="{{ route('permohonan.ambil', $paspor->permohonan_id) }}" method="POST" onsubmit="return confirm('Konfirmasi penyerahan paspor ini?');" style="display: inline-block;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary" style="background: #059669; border-color: #059669; font-size: 0.85rem;">
                                Proses Serah Terima Paspor
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
