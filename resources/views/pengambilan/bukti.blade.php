<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resi Bukti Pengambilan Paspor - {{ $pengambilan->permohonan?->nomor_permohonan }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #F1F5F9;
            color: #1E293B;
            padding: 2rem 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .action-bar {
            width: 100%;
            max-width: 720px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .btn-print {
            background-color: #172B4D;
            color: #ffffff;
            border: none;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-print:hover {
            background-color: #243B5A;
        }

        .btn-close {
            background-color: #ffffff;
            color: #64748B;
            border: 1px solid #CBD5E1;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }

        .receipt-card {
            background: #ffffff;
            width: 100%;
            max-width: 720px;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            border-top: 6px solid #172B4D;
        }

        .receipt-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #E2E8F0;
            padding-bottom: 1.25rem;
            margin-bottom: 1.75rem;
        }

        .header-logo-area {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .office-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #172B4D;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .office-subtitle {
            font-size: 0.78rem;
            color: #64748B;
        }

        .receipt-badge {
            text-align: right;
        }

        .receipt-badge-title {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #059669;
            background: #ECFDF5;
            padding: 0.25rem 0.65rem;
            border-radius: 6px;
            display: inline-block;
        }

        .receipt-reg-no {
            font-size: 0.82rem;
            color: #1E293B;
            font-weight: 700;
            margin-top: 0.25rem;
            font-family: monospace;
        }

        .info-section {
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #41658A;
            border-bottom: 1px dashed #CBD5E1;
            padding-bottom: 0.4rem;
            margin-bottom: 0.75rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 180px 1fr;
            row-gap: 0.5rem;
            font-size: 0.85rem;
        }

        .info-label {
            color: #64748B;
        }

        .info-val {
            color: #1E293B;
            font-weight: 600;
        }

        .signatures-area {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #E2E8F0;
        }

        .sig-box {
            text-align: center;
        }

        .sig-title {
            font-size: 0.78rem;
            color: #64748B;
            margin-bottom: 4rem;
        }

        .sig-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #172B4D;
            border-bottom: 1px solid #1E293B;
            display: inline-block;
            min-width: 180px;
            padding-bottom: 0.2rem;
        }

        .sig-sub {
            font-size: 0.72rem;
            color: #64748B;
            margin-top: 0.2rem;
        }

        .receipt-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.72rem;
            color: #94A3B8;
            border-top: 1px dashed #E2E8F0;
            padding-top: 1rem;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .action-bar {
                display: none !important;
            }
            .receipt-card {
                box-shadow: none;
                max-width: 100%;
                border-top: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <div class="action-bar">
        <button type="button" class="btn-close" onclick="window.close()">
            &larr; Tutup Jendela
        </button>
        <button type="button" class="btn-print" onclick="window.print()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            <span>Cetak Resi / Simpan PDF</span>
        </button>
    </div>

    <div class="receipt-card">
        <div class="receipt-header">
            <div class="header-logo-area">
                <div style="width: 48px; height: 48px; background: #172B4D; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #ffffff;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                        <circle cx="12" cy="11" r="3"></circle>
                        <line x1="7" y1="17" x2="17" y2="17"></line>
                    </svg>
                </div>
                <div>
                    <div class="office-title">Kantor Imigrasi</div>
                    <div class="office-subtitle">Passport Management System &bull; Loket Pengambilan Paspor</div>
                </div>
            </div>
            <div class="receipt-badge">
                <div class="receipt-badge-title">Paspor Telah Diserahkan</div>
                <div class="receipt-reg-no">{{ $pengambilan->permohonan?->nomor_permohonan }}</div>
            </div>
        </div>

        <!-- 1. Data Pemohon -->
        <div class="info-section">
            <div class="section-title">I. Identitas Pemohon</div>
            <div class="info-grid">
                <div class="info-label">Nama Lengkap</div>
                <div class="info-val">{{ $pengambilan->permohonan?->pemohon?->nama ?? '-' }}</div>

                <div class="info-label">NIK</div>
                <div class="info-val">{{ $pengambilan->permohonan?->pemohon?->nik ?? '-' }}</div>

                <div class="info-label">Tempat, Tgl Lahir</div>
                <div class="info-val">
                    {{ $pengambilan->permohonan?->pemohon?->tempat_lahir ?? '-' }}, 
                    {{ $pengambilan->permohonan?->pemohon?->tanggal_lahir ? $pengambilan->permohonan->pemohon->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                </div>

                <div class="info-label">Nomor Telepon</div>
                <div class="info-val">{{ $pengambilan->permohonan?->pemohon?->no_telepon ?? '-' }}</div>

                <div class="info-label">Alamat</div>
                <div class="info-val">{{ $pengambilan->permohonan?->pemohon?->alamat ?? '-' }}</div>
            </div>
        </div>

        <!-- 2. Data Dokumen Paspor -->
        <div class="info-section">
            <div class="section-title">II. Informasi Buku Paspor</div>
            <div class="info-grid">
                <div class="info-label">Nomor Paspor</div>
                <div class="info-val" style="font-family: monospace; font-size: 1rem; color: #172B4D;">
                    {{ $pengambilan->permohonan?->paspor?->nomor_paspor ?? 'Belum terdata' }}
                </div>

                <div class="info-label">Tanggal Terbit</div>
                <div class="info-val">
                    {{ $pengambilan->permohonan?->paspor?->tanggal_terbit ? $pengambilan->permohonan->paspor->tanggal_terbit->translatedFormat('d F Y') : '-' }}
                </div>

                <div class="info-label">Masa Berlaku Hingga</div>
                <div class="info-val">
                    {{ $pengambilan->permohonan?->paspor?->tanggal_berlaku ? $pengambilan->permohonan->paspor->tanggal_berlaku->translatedFormat('d F Y') : '-' }}
                </div>

                <div class="info-label">Nomor Permohonan</div>
                <div class="info-val">{{ $pengambilan->permohonan?->nomor_permohonan }}</div>
            </div>
        </div>

        <!-- 3. Rincian Penyerahan -->
        <div class="info-section">
            <div class="section-title">III. Rincian Serah Terima Loket</div>
            <div class="info-grid">
                <div class="info-label">Waktu Pengambilan</div>
                <div class="info-val">
                    {{ $pengambilan->tanggal_pengambilan ? $pengambilan->tanggal_pengambilan->translatedFormat('l, d F Y - H:i') . ' WIB' : '-' }}
                </div>

                <div class="info-label">Petugas Penyerah</div>
                <div class="info-val">
                    {{ $pengambilan->petugas?->nama ?? '-' }} (ID: {{ $pengambilan->petugas?->id_pegawai ?? '-' }})
                </div>

                <div class="info-label">Metode Verifikasi</div>
                <div class="info-val">{{ $pengambilan->bukti_pengambilan ?? 'KTP Asli & Kartu Permohonan' }}</div>

                <div class="info-label">Catatan Loket</div>
                <div class="info-val">{{ $pengambilan->keterangan ?? 'Fisik buku paspor telah diperiksa dan diterima dalam keadaan baik.' }}</div>
            </div>
        </div>

        <!-- Tanda Tangan -->
        <div class="signatures-area">
            <div class="sig-box">
                <div class="sig-title">Yang Menerima (Pemohon)</div>
                <div class="sig-name">{{ $pengambilan->permohonan?->pemohon?->nama ?? 'Pemohon' }}</div>
                <div class="sig-sub">NIK: {{ $pengambilan->permohonan?->pemohon?->nik ?? '-' }}</div>
            </div>

            <div class="sig-box">
                <div class="sig-title">Petugas Pelayanan Loket</div>
                <div class="sig-name">{{ $pengambilan->petugas?->nama ?? 'Petugas Loket' }}</div>
                <div class="sig-sub">ID Pegawai: {{ $pengambilan->petugas?->id_pegawai ?? '-' }}</div>
            </div>
        </div>

        <div class="receipt-footer">
            Dokumen tanda terima ini dicetak secara sah melalui sistem terintegrasi Passport Management System.<br>
            Dicetak pada: {{ now()->translatedFormat('d F Y, H:i:s') }} WIB
        </div>
    </div>

</body>
</html>
