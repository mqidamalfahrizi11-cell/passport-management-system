@extends('layouts.app')

@section('title', 'Dashboard Administrator - Passport Management System')
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Ringkasan pengelolaan sistem, operasional paspor, dan pemantauan aktivitas petugas')

@section('content')
    <!-- 1. Empat Kartu Statistik Global (Admin) -->
    <div class="grid-cards">
        <!-- Kartu 1: Total Pemohon -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Total Pemohon Terdaftar</span>
                <span class="stat-value">{{ number_format($totalPemohon, 0, ',', '.') }}</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-up">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        Aktif
                    </span>
                    <span>Database Pemohon</span>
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

        <!-- Kartu 2: Permohonan Masuk / Menunggu Proses -->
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
                        Perlu diproses
                    </span>
                    <span>Total: {{ number_format($totalPermohonan, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="stat-icon icon-secondary" title="Menunggu Proses">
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

        <!-- Kartu 4: Pengambilan Selesai -->
        <div class="stat-card">
            <div class="stat-info">
                <span class="stat-label">Pengambilan Selesai</span>
                <span class="stat-value">{{ number_format($sudahDiambil, 0, ',', '.') }}</span>
                <div class="stat-meta">
                    <span class="trend-badge trend-up">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        {{ $totalPermohonan > 0 ? round(($sudahDiambil / $totalPermohonan) * 100, 1) : 0 }}%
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

    <!-- 2 & 3. Baris Grafik Pengambilan Paspor + Aktivitas Petugas -->
    <div class="dashboard-split-grid">
        <!-- Grafik Statistik Pengambilan Paspor per Bulan -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Statistik Pengambilan Paspor</h2>
                    <p id="chartSubtitle" style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                        Grafik volume paspor yang berhasil diserahkan kepada pemohon (Tahun {{ $currentYear }})
                    </p>
                </div>
                <div class="card-actions">
                    <label for="periodSelect" style="font-size: 0.78rem; color: var(--color-text-muted); font-weight: 500;">
                        Tahun:
                    </label>
                    <select id="periodSelect" class="filter-select">
                        @foreach(array_reverse($years) as $yr)
                            <option value="{{ $yr }}" @selected($yr === $currentYear)>
                                Tahun {{ $yr }}{{ ($chartDatasets[(string) $yr]['is_dummy'] ?? false) ? ' (Demo)' : '' }}
                            </option>
                        @endforeach
                        <option value="all">Semua Tahun (2023–{{ $currentYear }})</option>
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
                    <span>Total Selesai: <strong class="chart-summary-val" id="chartTotalSummary">{{ number_format($totalPickupYear, 0, ',', '.') }}</strong> Paspor</span>
                </div>
                <div class="chart-summary-item">
                    <span class="chart-indicator-dot" style="background-color: var(--color-accent);"></span>
                    <span>Rata-rata / Bulan: <strong class="chart-summary-val" id="chartAvgSummary">{{ $avgPickup }}</strong> Paspor</span>
                </div>
                <div class="chart-summary-item">
                    <span class="chart-indicator-dot" style="background-color: #059669;"></span>
                    <span><span id="chartPeakLabel">Bulan Tertinggi</span>: <strong class="chart-summary-val" id="chartPeakSummary">{{ $peakMonthName }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Aktivitas Petugas Terkini -->
        <div class="card" style="margin-bottom: 0;">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Aktivitas Sistem Terkini</h2>
                    <p style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                        Riwayat perubahan status dan pemrosesan permohonan
                    </p>
                </div>
                <a href="{{ route('riwayat.index') }}" class="btn-header-link">Lihat Semua</a>
            </div>

            <div class="activity-timeline">
                @forelse($recentActivities as $act)
                    <div class="activity-item">
                        <div class="activity-avatar" title="{{ $act->user?->nama ?? 'Sistem' }}">
                            {{ strtoupper(substr($act->user?->nama ?? 'ST', 0, 2)) }}
                        </div>
                        <div class="activity-body">
                            <div class="activity-top">
                                <span class="activity-officer">{{ $act->user?->nama ?? 'Sistem' }}</span>
                                <span class="activity-time">{{ $act->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="activity-description">
                                Status diubah menjadi <strong style="color: var(--color-primary);">{{ $act->status_baru }}</strong>
                                @if($act->permohonan?->pemohon)
                                    untuk <span class="activity-highlight">{{ $act->permohonan->pemohon->nama }}</span>
                                @endif
                                (<span class="code-badge" style="font-size: 0.68rem; padding: 0.1rem 0.35rem;">{{ $act->permohonan?->nomor_permohonan }}</span>)
                            </p>
                            @if($act->keterangan)
                                <div style="font-size: 0.72rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                                    Catatan: {{ $act->keterangan }}
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="padding: 2rem; text-align: center; color: var(--color-text-muted); font-size: 0.85rem;">
                        Belum ada aktivitas tercatat di sistem.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 4. Tabel Transaksi Pengambilan Terbaru -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Transaksi Pengambilan Paspor Terbaru</h2>
                <p style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                    Daftar pemohon yang telah mengambil paspor di loket pelayanan
                </p>
            </div>
            <div class="card-actions">
                <a href="{{ route('riwayat.index') }}" class="btn-detail-action" style="text-decoration: none;">
                    Semua Transaksi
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
                        <th>Waktu Pengambilan</th>
                        <th>Petugas Penyerah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPengambilan as $p)
                        <tr>
                            <td>
                                <div class="applicant-profile">
                                    <div class="applicant-avatar">{{ strtoupper(substr($p->permohonan?->pemohon?->nama ?? 'PM', 0, 2)) }}</div>
                                    <div>
                                        <div class="applicant-name">{{ $p->permohonan?->pemohon?->nama ?? '-' }}</div>
                                        <div class="applicant-id">NIK: {{ $p->permohonan?->pemohon?->nik ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="code-badge">{{ $p->permohonan?->nomor_permohonan ?? '-' }}</span></td>
                            <td>
                                <span style="font-weight: 600; color: var(--color-primary);">
                                    {{ $p->permohonan?->paspor?->nomor_paspor ?? 'Belum diterbitkan' }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight: 500; color: var(--color-secondary);">
                                    {{ $p->tanggal_pengambilan ? \Carbon\Carbon::parse($p->tanggal_pengambilan)->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="officer-badge">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span>{{ $p->petugas?->nama ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('pengambilan.cetak', $p->id) }}" target="_blank" class="btn-detail-action btn-cetak-bukti" title="Cetak Bukti Pengambilan">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                        <rect x="6" y="14" width="12" height="8"></rect>
                                    </svg>
                                    Cetak Bukti
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--color-text-muted);">
                                Belum ada transaksi pengambilan paspor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chartDatasets = @json($chartDatasets);
        const defaultPeriod = @json((string) $currentYear);

        const canvas = document.getElementById('passportChart');
        if (!canvas) return;

        const periodSelect = document.getElementById('periodSelect');
        let myChart = null;

        function getDataset(periodKey) {
            return chartDatasets[periodKey] || chartDatasets[defaultPeriod];
        }

        function updateSummary(periodKey, currentData) {
            const subtitleEl = document.getElementById('chartSubtitle');
            const totalEl = document.getElementById('chartTotalSummary');
            const avgEl = document.getElementById('chartAvgSummary');
            const peakEl = document.getElementById('chartPeakSummary');
            const peakLabelEl = document.getElementById('chartPeakLabel');

            if (subtitleEl && currentData.subtitle) subtitleEl.textContent = currentData.subtitle;
            if (totalEl) totalEl.textContent = currentData.totalFormatted;
            if (avgEl) avgEl.textContent = currentData.avg;
            if (peakEl) peakEl.textContent = currentData.peak;
            if (peakLabelEl) peakLabelEl.textContent = periodKey === 'all' ? 'Tahun Tertinggi' : 'Bulan Tertinggi';
        }

        function renderChartJs(periodKey) {
            const currentData = getDataset(periodKey);
            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, '#172B4D');
            gradient.addColorStop(1, '#41658A');

            if (myChart) {
                myChart.data.labels = currentData.labels;
                myChart.data.datasets[0].data = currentData.data;
                myChart.data.datasets[0].backgroundColor = gradient;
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
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#172B4D',
                                titleFont: { family: 'Poppins', size: 12, weight: '600' },
                                bodyFont: { family: 'Poppins', size: 12 },
                                padding: 10,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: { beginAtZero: true, grid: { color: '#E2E8F0' }, ticks: { stepSize: 1 } }
                        }
                    }
                });
            }

            updateSummary(periodKey, currentData);
        }

        function renderNativeCanvas(periodKey) {
            const currentData = getDataset(periodKey);
            const ctx = canvas.getContext('2d');
            const width = canvas.parentElement.clientWidth || 600;
            const height = canvas.parentElement.clientHeight || 290;
            canvas.width = width;
            canvas.height = height;

            ctx.clearRect(0, 0, width, height);

            const paddingLeft = 42;
            const paddingBottom = 34;
            const paddingTop = 18;
            const paddingRight = 18;
            const chartWidth = width - paddingLeft - paddingRight;
            const chartHeight = height - paddingTop - paddingBottom;

            const numericData = currentData.data.map(v => Number(v) || 0);
            const rawMax = Math.max(...numericData, 4);
            const maxVal = Math.ceil(rawMax / 4) * 4;
            const step = chartWidth / currentData.labels.length;
            const barWidth = Math.min(step * 0.55, 34);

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
                ctx.font = '11px Poppins, sans-serif';
                ctx.textAlign = 'right';
                ctx.fillText(val, paddingLeft - 8, y + 4);
                ctx.setLineDash([4, 4]);
            }

            ctx.setLineDash([]);

            numericData.forEach((val, idx) => {
                const x = paddingLeft + idx * step + (step - barWidth) / 2;
                const bHeight = maxVal > 0 ? (val / maxVal) * chartHeight : 0;
                const y = paddingTop + chartHeight - bHeight;

                if (bHeight > 0) {
                    const grad = ctx.createLinearGradient(0, y, 0, y + bHeight);
                    grad.addColorStop(0, '#172B4D');
                    grad.addColorStop(1, '#41658A');

                    ctx.fillStyle = grad;
                    ctx.beginPath();
                    if (typeof ctx.roundRect === 'function') {
                        ctx.roundRect(x, y, barWidth, bHeight, [6, 6, 0, 0]);
                    } else {
                        ctx.rect(x, y, barWidth, bHeight);
                    }
                    ctx.fill();
                }

                ctx.fillStyle = '#64748B';
                ctx.font = '11px Poppins, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(currentData.labels[idx], x + barWidth / 2, height - 12);
            });

            updateSummary(periodKey, currentData);
        }

        function updateChart(periodKey) {
            if (typeof Chart !== 'undefined') {
                renderChartJs(periodKey);
            } else {
                renderNativeCanvas(periodKey);
            }
        }

        updateChart(periodSelect ? periodSelect.value : defaultPeriod);

        if (periodSelect) {
            periodSelect.addEventListener('change', function (e) {
                updateChart(e.target.value);
            });
        }

        window.addEventListener('resize', function () {
            if (typeof Chart === 'undefined') {
                updateChart(periodSelect ? periodSelect.value : defaultPeriod);
            }
        });
    });
</script>
@endpush
