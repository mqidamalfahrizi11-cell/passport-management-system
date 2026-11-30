<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Pengambilan Paspor - {{ $periodeLabel }}</title>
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
            background-color: #F8FAFC;
            color: #1E293B;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .action-bar {
            width: 100%;
            max-width: 960px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .action-buttons-group {
            display: flex;
            gap: 0.75rem;
        }

        .btn-print {
            background-color: #172B4D;
            color: #FFFFFF;
            border: none;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background-color 0.2s;
        }

        .btn-print:hover {
            background-color: #0E1A2F;
        }

        .btn-pdf {
            background-color: #059669;
            color: #FFFFFF;
            border: none;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background-color 0.2s;
        }

        .btn-pdf:hover {
            background-color: #047857;
        }

        .btn-close {
            background-color: #FFFFFF;
            color: #64748B;
            border: 1px solid #CBD5E1;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-size: 0.85rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-close:hover {
            background-color: #F1F5F9;
            color: #1E293B;
        }

        .report-page {
            background: #FFFFFF;
            width: 100%;
            max-width: 960px;
            padding: 2.75rem 3rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
        }

        /* KOP SURAT RESMI */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            border-bottom: 3px double #172B4D;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .kop-logo {
            width: 65px;
            height: 65px;
            background: #172B4D;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        .kop-text {
            flex: 1;
        }

        .kop-instansi {
            font-size: 0.82rem;
            font-weight: 600;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-text h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #172B4D;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.3;
        }

        .kop-text p {
            font-size: 0.78rem;
            color: #475569;
            margin-top: 0.2rem;
        }

        /* JUDUL LAPORAN */
        .report-title-area {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .report-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #172B4D;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .report-subtitle {
            font-size: 0.85rem;
            color: #475569;
            margin-top: 0.25rem;
        }

        /* RINGKASAN STATISTIK */
        .stat-summary-box {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 1rem 1.5rem;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
        }

        .stat-item .lbl {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-item .num {
            font-size: 1.3rem;
            font-weight: 700;
            color: #172B4D;
            margin-top: 0.2rem;
        }

        /* TABEL LAPORAN */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.78rem;
            margin-bottom: 2rem;
        }

        th {
            background-color: #172B4D;
            color: #FFFFFF;
            text-align: left;
            padding: 0.65rem 0.6rem;
            font-weight: 600;
            border: 1px solid #172B4D;
            font-size: 0.76rem;
        }

        td {
            padding: 0.55rem 0.6rem;
            border: 1px solid #CBD5E1;
            color: #1E293B;
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        .code-cell {
            font-family: monospace;
            font-weight: 600;
            color: #172B4D;
        }

        /* TANDA TANGAN / PENGESAHAN */
        .sig-container {
            display: flex;
            justify-content: space-between;
            margin-top: 2.5rem;
            page-break-inside: avoid;
        }

        .sig-col {
            text-align: center;
            width: 260px;
        }

        .sig-date {
            font-size: 0.78rem;
            color: #475569;
            margin-bottom: 0.25rem;
        }

        .sig-role {
            font-size: 0.82rem;
            font-weight: 600;
            color: #172B4D;
            margin-bottom: 4.5rem;
        }

        .sig-officer-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #172B4D;
            border-bottom: 1px solid #1E293B;
            padding-bottom: 0.2rem;
            display: inline-block;
            min-width: 200px;
        }

        .sig-officer-id {
            font-size: 0.72rem;
            color: #64748B;
            margin-top: 0.25rem;
        }

        @media print {
            body {
                background: #FFFFFF;
                padding: 0;
            }
            .action-bar {
                display: none !important;
            }
            .report-page {
                box-shadow: none;
                max-width: 100%;
                padding: 0;
                border-radius: 0;
            }
            @page {
                size: A4 portrait;
                margin: 1.5cm 1cm 1.5cm 1cm;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            thead {
                display: table-header-group;
            }
            .sig-container {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Aksi Layar (Disembunyikan saat dicetak) -->
    <div class="action-bar">
        <button type="button" class="btn-close" onclick="window.close()">
            &larr; Tutup Jendela
        </button>
        <div class="action-buttons-group">
            <button type="button" class="btn-print" onclick="window.print()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                <span>Cetak Laporan</span>
            </button>
            <button type="button" class="btn-pdf" onclick="window.print()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span>Download PDF</span>
            </button>
        </div>
    </div>

    <!-- Lembar Dokumen Laporan Resmi -->
    <div class="report-page">
        <!-- KOP SURAT RESMI KANTOR IMIGRASI -->
        <div class="kop-surat">
            <div class="kop-logo">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                    <circle cx="12" cy="11" r="3"></circle>
                    <line x1="7" y1="17" x2="17" y2="17"></line>
                </svg>
            </div>
            <div class="kop-text">
                <div class="kop-instansi">KEMENTERIAN HUKUM DAN HAM REPUBLIK INDONESIA</div>
                <h2>KANTOR IMIGRASI KELAS I</h2>
                <p>Seksi Pelayanan Dokumen Perjalanan &bull; Passport Management System</p>
            </div>
        </div>

        <!-- JUDUL LAPORAN DAN PERIODE -->
        <div class="report-title-area">
            <div class="report-title">LAPORAN REKAPITULASI PENGAMBILAN PASPOR</div>
            <div class="report-subtitle">
                Periode: <strong>{{ $periodeLabel }}</strong> &bull; Status: <strong>Sudah Diambil</strong>
            </div>
        </div>

        <!-- RINGKASAN STATISTIK -->
        <div class="stat-summary-box">
            <div class="stat-item">
                <span class="lbl">Total Paspor Diambil (Diserahkan)</span>
                <span class="num">{{ number_format($totalDiambil, 0, ',', '.') }} Dokumen</span>
            </div>
            <div class="stat-item">
                <span class="lbl">Klasifikasi Pelayanan</span>
                <span class="num" style="font-size: 1.05rem; font-weight: 600; color: #059669;">
                    100% Selesai Verifikasi Loket
                </span>
            </div>
        </div>

        <!-- TABEL DATA LAPORAN -->
        <table>
            <thead>
                <tr>
                    <th style="width: 35px; text-align: center;">No</th>
                    <th>Nomor Permohonan</th>
                    <th>Nama Pemohon</th>
                    <th>NIK</th>
                    <th>Nomor Paspor</th>
                    <th>Tanggal Pengambilan</th>
                    <th>Petugas yang Menyerahkan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $idx => $row)
                    <tr>
                        <td style="text-align: center; color: #64748B;">{{ $idx + 1 }}</td>
                        <td class="code-cell">{{ $row->permohonan?->nomor_permohonan ?? '-' }}</td>
                        <td style="font-weight: 600;">{{ $row->permohonan?->pemohon?->nama ?? '-' }}</td>
                        <td>{{ $row->permohonan?->pemohon?->nik ?? '-' }}</td>
                        <td class="code-cell">{{ $row->permohonan?->paspor?->nomor_paspor ?? '-' }}</td>
                        <td>{{ $row->tanggal_pengambilan ? $row->tanggal_pengambilan->translatedFormat('d/m/Y H:i') : '-' }} WIB</td>
                        <td>{{ $row->petugas?->nama ?? 'Petugas Loket' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2.5rem 1rem; color: #64748B;">
                            Tidak ada transaksi pengambilan paspor yang tercatat pada periode {{ $periodeLabel }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- PENGESAHAN / TANDA TANGAN DUA PIHAK -->
        <div class="sig-container">
            <div class="sig-col">
                <div class="sig-date">&nbsp;</div>
                <div class="sig-role">Petugas Penyusun Laporan</div>
                <div class="sig-officer-name">{{ auth()->user()->nama ?? 'Petugas Pelayanan' }}</div>
                <div class="sig-officer-id">ID Pegawai: {{ auth()->user()->id_pegawai ?? '-' }}</div>
            </div>

            <div class="sig-col">
                <div class="sig-date">Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}</div>
                <div class="sig-role">Kepala Seksi Pelayanan Dokumen</div>
                <div class="sig-officer-name">Administrator Sistem</div>
                <div class="sig-officer-id">NIP: 198501152010121001</div>
            </div>
        </div>
    </div>

    @if(request()->has('autoprint') && request('autoprint') == 1)
        <script>
            window.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    window.print();
                }, 300);
            });
        </script>
    @endif

</body>
</html>
