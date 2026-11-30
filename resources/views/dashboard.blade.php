@extends('layouts.app')

@section('title', 'Dashboard - Passport Management System')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan operasional dan aktivitas pelayanan paspor hari ini')

@section('content')
    <!-- 1. Empat Kartu Statistik -->
    <div class="grid-cards">
        <!-- Kartu 1: Total Pemohon -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Total Pemohon</span>
                <span class="stat-value">1,248</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-up">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>
                        +12.5%
                    </span>
                    <span>vs bulan lalu</span>
                </div>
            </div>
            <div class="stat-icon icon-primary" title="Total Pemohon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
        </div>

        <!-- Kartu 2: Permohonan Baru -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Permohonan Baru</span>
                <span class="stat-value">142</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-up">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>
                        +8.2%
                    </span>
                    <span>minggu ini</span>
                </div>
            </div>
            <div class="stat-icon icon-secondary" title="Permohonan Baru">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="12" y1="18" x2="12" y2="12"></line>
                    <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
            </div>
        </div>

        <!-- Kartu 3: Paspor Siap Diambil -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Paspor Siap Diambil</span>
                <span class="stat-value">86</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-pending">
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

        <!-- Kartu 4: Pengambilan Selesai -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Pengambilan Selesai</span>
                <span class="stat-value">1,020</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-up">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        94.6%
                    </span>
                    <span>tingkat selesai</span>
                </div>
            </div>
            <div class="stat-icon icon-success" title="Pengambilan Selesai">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
        </div>
    </div>

    <!-- 2 & 3. Baris Grafik Pengambilan Paspor + Aktivitas Terbaru Petugas -->
    <div class="dashboard-split-grid">
        <!-- 2. Grafik Statistik Pengambilan Paspor per Bulan -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Statistik Pengambilan Paspor</h2>
                    <p style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                        Grafik volume paspor yang berhasil diserahkan kepada pemohon
                    </p>
                </div>

                <!-- 5. Filter Periode Grafik -->
                <div class="card-actions">
                    <label for="periodSelect" style="font-size: 0.78rem; color: var(--color-text-muted); font-weight: 500;">
                        Periode:
                    </label>
                    <select id="periodSelect" class="filter-select">
                        <option value="2026" selected>Tahun 2026</option>
                        <option value="last6m">6 Bulan Terakhir</option>
                        <option value="2025">Tahun 2025</option>
                    </select>
                </div>
            </div>

            <!-- Canvas Container untuk Chart -->
            <div class="chart-container-wrapper">
                <canvas id="passportChart" height="270"></canvas>
            </div>

            <!-- Ringkasan Periode Grafik -->
            <div class="chart-summary-strip">
                <div class="chart-summary-item">
                    <span class="chart-indicator-dot" style="background-color: var(--color-primary);"></span>
                    <span>Total Pengambilan: <strong class="chart-summary-val" id="chartTotalSummary">1,020</strong> Paspor</span>
                </div>
                <div class="chart-summary-item">
                    <span class="chart-indicator-dot" style="background-color: var(--color-accent);"></span>
                    <span>Rata-rata / Bulan: <strong class="chart-summary-val" id="chartAvgSummary">92.7</strong> Paspor</span>
                </div>
                <div class="chart-summary-item">
                    <span class="chart-indicator-dot" style="background-color: #059669;"></span>
                    <span>Bulan Tertinggi: <strong class="chart-summary-val" id="chartPeakSummary">Okt (124)</strong></span>
                </div>
            </div>
        </div>

        <!-- 3. Aktivitas Terbaru Petugas -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Aktivitas Petugas</h2>
                    <p style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                        Aktivitas operasional petugas terkini
                    </p>
                </div>
                <span class="nav-badge" style="background-color: var(--color-accent);">Live</span>
            </div>

            <div class="activity-timeline">
                <!-- Aktivitas 1 -->
                <div class="activity-item">
                    <div class="activity-avatar" title="Ahmad Fauzi">AF</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Ahmad Fauzi</span>
                            <span class="activity-time">5 mnt lalu</span>
                        </div>
                        <p class="activity-description">
                            Menyerahkan paspor selesai kepada pemohon <span class="activity-highlight">Siti Aminah</span> (<span class="code-badge" style="font-size: 0.68rem; padding: 0.1rem 0.35rem;">REQ-2026-1038</span>)
                        </p>
                        <div style="margin-top: 0.3rem;">
                            <span class="activity-role-pill">Loket 1 - Pengambilan</span>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas 2 -->
                <div class="activity-item">
                    <div class="activity-avatar" style="background: linear-gradient(135deg, #41658A, #243B5A);" title="Dewi Rahmawati">DR</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Dewi Rahmawati</span>
                            <span class="activity-time">18 mnt lalu</span>
                        </div>
                        <p class="activity-description">
                            Memverifikasi berkas dan biometrik pemohon <span class="activity-highlight">Budi Santoso</span> (<span class="code-badge" style="font-size: 0.68rem; padding: 0.1rem 0.35rem;">REQ-2026-1041</span>)
                        </p>
                        <div style="margin-top: 0.3rem;">
                            <span class="activity-role-pill">Verifikator Berkas</span>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas 3 -->
                <div class="activity-item">
                    <div class="activity-avatar" style="background: linear-gradient(135deg, #172B4D, #41658A);" title="Hendra Wijaya">HW</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Hendra Wijaya</span>
                            <span class="activity-time">42 mnt lalu</span>
                        </div>
                        <p class="activity-description">
                            Menyelesaikan cetak paspor elektronik pemohon <span class="activity-highlight">Rizky Pratama</span> (<span class="code-badge" style="font-size: 0.68rem; padding: 0.1rem 0.35rem;">REQ-2026-1039</span>)
                        </p>
                        <div style="margin-top: 0.3rem;">
                            <span class="activity-role-pill">Petugas Pencetakan</span>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas 4 -->
                <div class="activity-item">
                    <div class="activity-avatar" style="background: linear-gradient(135deg, #243B5A, #41658A);" title="Maya Anggraini">MA</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Maya Anggraini</span>
                            <span class="activity-time">1 jam lalu</span>
                        </div>
                        <p class="activity-description">
                            Memperbarui status paspor siap diambil untuk <span class="activity-highlight">Amanda Putri</span> (<span class="code-badge" style="font-size: 0.68rem; padding: 0.1rem 0.35rem;">REQ-2026-1040</span>)
                        </p>
                        <div style="margin-top: 0.3rem;">
                            <span class="activity-role-pill">Loket 2 - Penyerahan</span>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas 5 -->
                <div class="activity-item">
                    <div class="activity-avatar" style="background: linear-gradient(135deg, #172B4D, #243B5A);" title="Rian Hidayat">RH</div>
                    <div class="activity-body">
                        <div class="activity-top">
                            <span class="activity-officer">Rian Hidayat</span>
                            <span class="activity-time">2 jam lalu</span>
                        </div>
                        <p class="activity-description">
                            Mendaftarkan berkas permohonan baru pemohon <span class="activity-highlight">Ratna Sari</span> (<span class="code-badge" style="font-size: 0.68rem; padding: 0.1rem 0.35rem;">REQ-2026-1042</span>)
                        </p>
                        <div style="margin-top: 0.3rem;">
                            <span class="activity-role-pill">Loket Pendaftaran</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Tabel Transaksi Pengambilan Terbaru -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Transaksi Pengambilan Paspor Terbaru</h2>
                <p style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                    Daftar pemohon yang telah dan sedang dalam proses pengambilan paspor
                </p>
            </div>
            <div class="card-actions">
                <span class="code-badge" style="background-color: var(--color-bg); font-weight: 500;">
                    Menampilkan 6 Data Terbaru
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Pemohon</th>
                        <th>Nomor Permohonan</th>
                        <th>Tanggal Pengambilan</th>
                        <th>Nama Petugas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Baris 1 -->
                    <tr>
                        <td>
                            <div class="applicant-profile">
                                <div class="applicant-avatar">SA</div>
                                <div>
                                    <div class="applicant-name">Siti Aminah</div>
                                    <div class="applicant-id">NIK: 3273014502890001</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="code-badge">REQ-2026-1038</span>
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--color-secondary);">24 Nov 2026</div>
                            <div style="font-size: 0.72rem; color: var(--color-text-muted);">14:15 WIB</div>
                        </td>
                        <td>
                            <div class="officer-badge">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Ahmad Fauzi</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-completed">Selesai Diambil</span>
                        </td>
                    </tr>

                    <!-- Baris 2 -->
                    <tr>
                        <td>
                            <div class="applicant-profile">
                                <div class="applicant-avatar">RP</div>
                                <div>
                                    <div class="applicant-name">Rizky Pratama</div>
                                    <div class="applicant-id">NIK: 3171021405920003</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="code-badge">REQ-2026-1039</span>
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--color-secondary);">24 Nov 2026</div>
                            <div style="font-size: 0.72rem; color: var(--color-text-muted);">13:40 WIB</div>
                        </td>
                        <td>
                            <div class="officer-badge">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Maya Anggraini</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-completed">Selesai Diambil</span>
                        </td>
                    </tr>

                    <!-- Baris 3 -->
                    <tr>
                        <td>
                            <div class="applicant-profile">
                                <div class="applicant-avatar">AP</div>
                                <div>
                                    <div class="applicant-name">Amanda Putri</div>
                                    <div class="applicant-id">NIK: 3204125807950002</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="code-badge">REQ-2026-1040</span>
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--color-secondary);">24 Nov 2026</div>
                            <div style="font-size: 0.72rem; color: var(--color-text-muted);">11:20 WIB</div>
                        </td>
                        <td>
                            <div class="officer-badge">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Ahmad Fauzi</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-completed">Selesai Diambil</span>
                        </td>
                    </tr>

                    <!-- Baris 4 -->
                    <tr>
                        <td>
                            <div class="applicant-profile">
                                <div class="applicant-avatar">BS</div>
                                <div>
                                    <div class="applicant-name">Budi Santoso</div>
                                    <div class="applicant-id">NIK: 3374020901880004</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="code-badge">REQ-2026-1041</span>
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--color-secondary);">24 Nov 2026</div>
                            <div style="font-size: 0.72rem; color: var(--color-text-muted);">10:05 WIB</div>
                        </td>
                        <td>
                            <div class="officer-badge">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Dewi Rahmawati</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-ready">Siap Diambil</span>
                        </td>
                    </tr>

                    <!-- Baris 5 -->
                    <tr>
                        <td>
                            <div class="applicant-profile">
                                <div class="applicant-avatar">RS</div>
                                <div>
                                    <div class="applicant-name">Ratna Sari</div>
                                    <div class="applicant-id">NIK: 3578016208940005</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="code-badge">REQ-2026-1042</span>
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--color-secondary);">24 Nov 2026</div>
                            <div style="font-size: 0.72rem; color: var(--color-text-muted);">09:30 WIB</div>
                        </td>
                        <td>
                            <div class="officer-badge">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Rian Hidayat</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-process">Sedang Proses</span>
                        </td>
                    </tr>

                    <!-- Baris 6 -->
                    <tr>
                        <td>
                            <div class="applicant-profile">
                                <div class="applicant-avatar">DK</div>
                                <div>
                                    <div class="applicant-name">Dedi Kurniawan</div>
                                    <div class="applicant-id">NIK: 3175082103850002</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="code-badge">REQ-2026-1043</span>
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--color-secondary);">23 Nov 2026</div>
                            <div style="font-size: 0.72rem; color: var(--color-text-muted);">15:50 WIB</div>
                        </td>
                        <td>
                            <div class="officer-badge">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Maya Anggraini</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-completed">Selesai Diambil</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<!-- Library Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Data Periode Statistik Pengambilan Paspor
        const chartDataSets = {
            '2026': {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                data: [65, 78, 84, 72, 95, 110, 105, 98, 115, 124, 74, 0],
                total: '1,020',
                avg: '92.7',
                peak: 'Okt (124)'
            },
            'last6m': {
                labels: ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov'],
                data: [110, 105, 98, 115, 124, 74],
                total: '626',
                avg: '104.3',
                peak: 'Okt (124)'
            },
            '2025': {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                data: [54, 60, 70, 68, 75, 82, 88, 90, 85, 96, 92, 98],
                total: '968',
                avg: '80.6',
                peak: 'Des (98)'
            }
        };

        const canvas = document.getElementById('passportChart');
        if (!canvas) return;

        let myChart = null;

        // Fungsi inisialisasi / render Chart.js
        function renderChartJs(periodKey) {
            const currentData = chartDataSets[periodKey] || chartDataSets['2026'];
            const ctx = canvas.getContext('2d');

            // Gradient latar batang
            const gradient = ctx.createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, '#172B4D');
            gradient.addColorStop(1, '#41658A');

            if (myChart) {
                myChart.data.labels = currentData.labels;
                myChart.data.datasets[0].data = currentData.data;
                myChart.update();
            } else {
                myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: currentData.labels,
                        datasets: [{
                            label: 'Jumlah Paspor Diambil',
                            data: currentData.data,
                            backgroundColor: gradient,
                            borderRadius: 6,
                            borderSkipped: false,
                            maxBarThickness: 34
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#172B4D',
                                titleFont: { family: 'Poppins', size: 12, weight: '600' },
                                bodyFont: { family: 'Poppins', size: 12 },
                                padding: 10,
                                cornerRadius: 8,
                                displayColors: false,
                                callbacks: {
                                    label: function (context) {
                                        return context.parsed.y + ' Paspor Diambil';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: { family: 'Poppins', size: 11 },
                                    color: '#64748B'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                border: { dash: [4, 4] },
                                grid: {
                                    color: '#E2E8F0'
                                },
                                ticks: {
                                    font: { family: 'Poppins', size: 11 },
                                    color: '#64748B',
                                    stepSize: 25
                                }
                            }
                        }
                    }
                });
            }

            // Update info ringkasan
            document.getElementById('chartTotalSummary').textContent = currentData.total;
            document.getElementById('chartAvgSummary').textContent = currentData.avg;
            document.getElementById('chartPeakSummary').textContent = currentData.peak;
        }

        // Fallback Canvas jika koneksi offline tanpa Chart.js
        function renderNativeCanvas(periodKey) {
            const currentData = chartDataSets[periodKey] || chartDataSets['2026'];
            const ctx = canvas.getContext('2d');
            const width = canvas.parentElement.clientWidth || 600;
            const height = 260;
            canvas.width = width;
            canvas.height = height;

            ctx.clearRect(0, 0, width, height);

            const paddingLeft = 45;
            const paddingBottom = 35;
            const paddingTop = 20;
            const paddingRight = 20;
            const chartWidth = width - paddingLeft - paddingRight;
            const chartHeight = height - paddingTop - paddingBottom;

            const values = currentData.data;
            const maxVal = Math.max(...values, 100);
            const barWidth = Math.min(chartWidth / values.length * 0.55, 30);
            const step = chartWidth / values.length;

            // Garis bantu horizontal
            ctx.strokeStyle = '#E2E8F0';
            ctx.lineWidth = 1;
            ctx.setLineDash([4, 4]);

            for (let i = 0; i <= 4; i++) {
                const y = paddingTop + (chartHeight / 4) * i;
                const val = Math.round(maxVal - (maxVal / 4) * i);
                ctx.beginPath();
                ctx.moveTo(paddingLeft, y);
                ctx.lineTo(width - paddingRight, y);
                ctx.stroke();

                ctx.setLineDash([]);
                ctx.fillStyle = '#64748B';
                ctx.font = '10px Poppins, sans-serif';
                ctx.textAlign = 'right';
                ctx.fillText(val, paddingLeft - 8, y + 3);
                ctx.setLineDash([4, 4]);
            }

            ctx.setLineDash([]);

            // Gambar bar
            values.forEach((val, idx) => {
                const x = paddingLeft + idx * step + (step - barWidth) / 2;
                const bHeight = (val / maxVal) * chartHeight;
                const y = paddingTop + chartHeight - bHeight;

                const grad = ctx.createLinearGradient(0, y, 0, y + bHeight);
                grad.addColorStop(0, '#172B4D');
                grad.addColorStop(1, '#41658A');

                ctx.fillStyle = grad;
                ctx.beginPath();
                ctx.roundRect(x, y, barWidth, bHeight, [4, 4, 0, 0]);
                ctx.fill();

                // Label X
                ctx.fillStyle = '#64748B';
                ctx.font = '11px Poppins, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(currentData.labels[idx], x + barWidth / 2, height - 12);
            });

            // Update info ringkasan
            document.getElementById('chartTotalSummary').textContent = currentData.total;
            document.getElementById('chartAvgSummary').textContent = currentData.avg;
            document.getElementById('chartPeakSummary').textContent = currentData.peak;
        }

        // Pemilih metode render (Chart.js atau fallback)
        function updateChart(periodKey) {
            if (typeof Chart !== 'undefined') {
                renderChartJs(periodKey);
            } else {
                renderNativeCanvas(periodKey);
            }
        }

        // Inisialisasi awal
        updateChart('2026');

        // Listener filter periode
        const periodSelect = document.getElementById('periodSelect');
        if (periodSelect) {
            periodSelect.addEventListener('change', function (e) {
                updateChart(e.target.value);
            });
        }

        // Responsif saat resize jendela jika fallback canvas aktif
        window.addEventListener('resize', function () {
            if (typeof Chart === 'undefined') {
                updateChart(periodSelect ? periodSelect.value : '2026');
            }
        });
    });
</script>
@endpush
