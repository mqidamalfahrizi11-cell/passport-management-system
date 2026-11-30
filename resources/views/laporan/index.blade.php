@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi Pengambilan Paspor - Passport Management System')

@section('content')
<div class="pemohon-container">
    <!-- Header Halaman -->
    <div class="card" style="margin-bottom: 1.5rem; padding: 1.25rem 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Laporan Rekapitulasi Pengambilan Paspor
                </h1>
                <p style="font-size: 0.82rem; color: var(--color-text-muted);">
                    Laporan resmi transaksi penyerahan fisik paspor kepada pemohon yang telah berstatus <strong>Sudah diambil</strong>.
                </p>
            </div>
            <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                <!-- Tombol Cetak Dokumen -->
                <a href="{{ route('laporan.cetak', request()->all()) }}" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 1rem; font-size: 0.82rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span>Cetak Laporan</span>
                </a>

                <!-- Tombol Download / Cetak PDF Langsung -->
                <a href="{{ route('laporan.cetak', array_merge(request()->all(), ['autoprint' => 1])) }}" target="_blank" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 1rem; font-size: 0.82rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>Download PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Periode Laporan -->
    <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
        <form action="{{ route('laporan.index') }}" method="GET" id="filterLaporanForm">
            <!-- Pilihan Jenis Periode (Tabs / Radio Pill) -->
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.5rem;">
                    Pilih Jenis Periode Laporan:
                </label>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <label style="cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.9rem; border-radius: 8px; font-size: 0.82rem; font-weight: 500; border: 1px solid {{ $jenisPeriode === 'harian' ? 'var(--color-primary)' : '#CBD5E1' }}; background-color: {{ $jenisPeriode === 'harian' ? 'var(--color-primary)' : '#FFFFFF' }}; color: {{ $jenisPeriode === 'harian' ? '#FFFFFF' : 'var(--color-primary)' }};">
                        <input type="radio" name="jenis_periode" value="harian" {{ $jenisPeriode === 'harian' ? 'checked' : '' }} onchange="onPeriodeChange('harian')" style="display: none;">
                        <span>Laporan Harian</span>
                    </label>

                    <label style="cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.9rem; border-radius: 8px; font-size: 0.82rem; font-weight: 500; border: 1px solid {{ $jenisPeriode === 'bulanan' ? 'var(--color-primary)' : '#CBD5E1' }}; background-color: {{ $jenisPeriode === 'bulanan' ? 'var(--color-primary)' : '#FFFFFF' }}; color: {{ $jenisPeriode === 'bulanan' ? '#FFFFFF' : 'var(--color-primary)' }};">
                        <input type="radio" name="jenis_periode" value="bulanan" {{ $jenisPeriode === 'bulanan' ? 'checked' : '' }} onchange="onPeriodeChange('bulanan')" style="display: none;">
                        <span>Laporan Bulanan</span>
                    </label>

                    <label style="cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.9rem; border-radius: 8px; font-size: 0.82rem; font-weight: 500; border: 1px solid {{ $jenisPeriode === 'tahunan' ? 'var(--color-primary)' : '#CBD5E1' }}; background-color: {{ $jenisPeriode === 'tahunan' ? 'var(--color-primary)' : '#FFFFFF' }}; color: {{ $jenisPeriode === 'tahunan' ? '#FFFFFF' : 'var(--color-primary)' }};">
                        <input type="radio" name="jenis_periode" value="tahunan" {{ $jenisPeriode === 'tahunan' ? 'checked' : '' }} onchange="onPeriodeChange('tahunan')" style="display: none;">
                        <span>Laporan Tahunan</span>
                    </label>

                    <label style="cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.9rem; border-radius: 8px; font-size: 0.82rem; font-weight: 500; border: 1px solid {{ $jenisPeriode === 'rentang' ? 'var(--color-primary)' : '#CBD5E1' }}; background-color: {{ $jenisPeriode === 'rentang' ? 'var(--color-primary)' : '#FFFFFF' }}; color: {{ $jenisPeriode === 'rentang' ? '#FFFFFF' : 'var(--color-primary)' }};">
                        <input type="radio" name="jenis_periode" value="rentang" {{ $jenisPeriode === 'rentang' ? 'checked' : '' }} onchange="onPeriodeChange('rentang')" style="display: none;">
                        <span>Rentang Tanggal</span>
                    </label>
                </div>
            </div>

            <!-- Kontrol Parameter Tanggal Dinamis -->
            <div style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
                <!-- 1. Parameter Harian -->
                <div id="fieldHarian" style="display: {{ $jenisPeriode === 'harian' ? 'block' : 'none' }}; min-width: 220px;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.35rem;">
                        Pilih Tanggal Pengambilan
                    </label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;">
                </div>

                <!-- 2. Parameter Bulanan -->
                <div id="fieldBulananBulan" style="display: {{ $jenisPeriode === 'bulanan' ? 'block' : 'none' }}; min-width: 180px;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.35rem;">
                        Pilih Bulan
                    </label>
                    <select name="bulan" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;">
                        @php
                            $daftarBulan = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                        @endphp
                        @foreach($daftarBulan as $num => $namaBulan)
                            <option value="{{ $num }}" {{ (int)$bulan === $num ? 'selected' : '' }}>{{ $namaBulan }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Parameter Tahun (Digunakan Bulanan & Tahunan) -->
                <div id="fieldTahun" style="display: {{ in_array($jenisPeriode, ['bulanan', 'tahunan']) ? 'block' : 'none' }}; min-width: 140px;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.35rem;">
                        Tahun
                    </label>
                    <select name="tahun" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;">
                        @for($y = date('Y') + 1; $y >= 2024; $y--)
                            <option value="{{ $y }}" {{ (int)$tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <!-- 3. Parameter Rentang Tanggal -->
                <div id="fieldRentangAwal" style="display: {{ $jenisPeriode === 'rentang' ? 'block' : 'none' }}; min-width: 180px;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.35rem;">
                        Tanggal Awal
                    </label>
                    <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;">
                </div>

                <div id="fieldRentangAkhir" style="display: {{ $jenisPeriode === 'rentang' ? 'block' : 'none' }}; min-width: 180px;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.35rem;">
                        Tanggal Akhir
                    </label>
                    <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;">
                </div>

                <!-- Pencarian Opsional -->
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.35rem;">
                        Pencarian Kata Kunci
                    </label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama pemohon, NIK, paspor..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 0.5rem 0.75rem; font-size: 0.82rem;">
                </div>

                <!-- Tombol Submit -->
                <div>
                    <button type="submit" class="btn btn-primary" style="padding: 0.52rem 1.25rem; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 0.35rem;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                        <span>Tampilkan Laporan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Ringkasan Statistik Laporan -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
        <div class="stat-card" style="border-left: 4px solid var(--color-primary);">
            <div class="stat-info">
                <span class="stat-label">Total Paspor Diambil</span>
                <span class="stat-value" style="color: var(--color-primary);">{{ number_format($totalDiambil, 0, ',', '.') }}</span>
                <div class="stat-meta"><span>Transaksi selesai diserahkan kepada pemohon</span></div>
            </div>
            <div class="stat-icon icon-success">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
        </div>

        <div class="stat-card" style="border-left: 4px solid var(--color-accent);">
            <div class="stat-info">
                <span class="stat-label">Periode Terpilih</span>
                <span class="stat-value" style="font-size: 1.15rem; font-weight: 700; color: var(--color-secondary);">{{ $periodeLabel }}</span>
                <div class="stat-meta"><span>Status: <strong>Sudah diambil</strong> (Valid Imigrasi)</span></div>
            </div>
            <div class="stat-icon icon-primary">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
            </div>
        </div>
    </div>

    <!-- Tabel Data Rekapitulasi Laporan -->
    <div class="card" style="padding: 1.5rem;">
        <div style="margin-bottom: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h3 style="font-size: 1rem; font-weight: 700; color: var(--color-primary); margin-bottom: 0.15rem;">
                    Daftar Transaksi Paspor Diserahkan
                </h3>
                <p style="font-size: 0.78rem; color: var(--color-text-muted);">
                    Data berdasarkan buku paspor yang berhasil diambil pemohon pada {{ $periodeLabel }}
                </p>
            </div>
            <span class="code-badge" style="background-color: var(--color-bg); font-size: 0.78rem;">
                Menampilkan {{ $dataLaporan->total() }} Data
            </span>
        </div>

        @if($dataLaporan->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">No</th>
                            <th>Nomor Permohonan</th>
                            <th>Nama Pemohon</th>
                            <th>NIK</th>
                            <th>Nomor Paspor</th>
                            <th>Tanggal Pengambilan</th>
                            <th>Petugas yang Menyerahkan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataLaporan as $idx => $row)
                            <tr>
                                <td style="text-align: center; color: var(--color-text-muted); font-size: 0.8rem;">
                                    {{ $dataLaporan->firstItem() + $idx }}
                                </td>
                                <td>
                                    <span class="code-badge">{{ $row->permohonan?->nomor_permohonan ?? '-' }}</span>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: var(--color-primary);">
                                        {{ $row->permohonan?->pemohon?->nama ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <span style="font-size: 0.82rem; color: var(--color-secondary);">
                                        {{ $row->permohonan?->pemohon?->nik ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-family: monospace; font-weight: 600; color: var(--color-primary);">
                                        {{ $row->permohonan?->paspor?->nomor_paspor ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="font-weight: 500; color: var(--color-secondary);">
                                        {{ $row->tanggal_pengambilan ? $row->tanggal_pengambilan->translatedFormat('d M Y, H:i') : '-' }} WIB
                                    </div>
                                </td>
                                <td>
                                    <div class="officer-badge">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        <span>{{ $row->petugas?->nama ?? 'Petugas Loket' }}</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginasi -->
            <div class="pagination-wrapper" style="margin-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; font-size: 0.8rem; color: var(--color-text-muted);">
                <div>
                    Menampilkan <strong>{{ $dataLaporan->firstItem() }}</strong> sampai <strong>{{ $dataLaporan->lastItem() }}</strong> dari <strong>{{ $dataLaporan->total() }}</strong> transaksi
                </div>
                <div>
                    {{ $dataLaporan->links() }}
                </div>
            </div>
        @else
            <div class="empty-state" style="text-align: center; padding: 3.5rem 1.5rem; color: var(--color-text-muted);">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: #94A3B8; margin-bottom: 0.75rem;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div style="font-size: 0.95rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.25rem;">
                    Tidak Ada Transaksi Pengambilan Paspor
                </div>
                <div style="font-size: 0.8rem;">
                    Tidak ditemukan data paspor yang berstatus <strong>Sudah diambil</strong> pada periode {{ $periodeLabel }}.
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    function onPeriodeChange(jenis) {
        document.getElementById('fieldHarian').style.display = (jenis === 'harian') ? 'block' : 'none';
        document.getElementById('fieldBulananBulan').style.display = (jenis === 'bulanan') ? 'block' : 'none';
        document.getElementById('fieldTahun').style.display = (jenis === 'bulanan' || jenis === 'tahunan') ? 'block' : 'none';
        document.getElementById('fieldRentangAwal').style.display = (jenis === 'rentang') ? 'block' : 'none';
        document.getElementById('fieldRentangAkhir').style.display = (jenis === 'rentang') ? 'block' : 'none';

        // Update styling active buttons
        const labels = document.querySelectorAll('#filterLaporanForm label[style*="cursor: pointer"]');
        labels.forEach(lbl => {
            const input = lbl.querySelector('input[type="radio"]');
            if (input && input.value === jenis) {
                lbl.style.backgroundColor = 'var(--color-primary)';
                lbl.style.borderColor = 'var(--color-primary)';
                lbl.style.color = '#FFFFFF';
                input.checked = true;
            } else if (input) {
                lbl.style.backgroundColor = '#FFFFFF';
                lbl.style.borderColor = '#CBD5E1';
                lbl.style.color = 'var(--color-primary)';
                input.checked = false;
            }
        });
    }
</script>
@endsection
