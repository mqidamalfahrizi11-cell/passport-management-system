<?php

namespace App\Http\Controllers;

use App\Models\Pemohon;
use App\Models\Pengambilan;
use App\Models\Permohonan;
use App\Models\RiwayatStatus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama untuk Administrator dengan statistik riil.
     */
    public function index(): View
    {
        $totalPemohon = Pemohon::count();
        $totalPermohonan = Permohonan::count();
        $menungguProses = Permohonan::where('status', 'Menunggu proses')->count();
        $siapDiambil = Permohonan::where('status', 'Siap diambil')->count();
        $sudahDiambil = Permohonan::where('status', 'Sudah diambil')->count();

        // Riwayat aktivitas terbaru
        $recentActivities = RiwayatStatus::with(['permohonan.pemohon', 'user'])
            ->latest('id')
            ->take(6)
            ->get();

        // Transaksi pengambilan terbaru
        $recentPengambilan = Pengambilan::with(['permohonan.pemohon', 'permohonan.paspor', 'petugas'])
            ->latest('tanggal_pengambilan')
            ->take(5)
            ->get();

        // Data statistik permohonan/pengambilan per bulan (2023–tahun berjalan)
        $currentYear = (int) date('Y');
        $years = range(2023, $currentYear);
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Ambil data pengambilan asli dari database yang dikelompokkan per tahun dan bulan
        $dbPickupsByYear = [];
        foreach ($years as $yr) {
            $dbPickupsByYear[$yr] = array_fill(1, 12, 0);
        }

        Pengambilan::query()
            ->whereHas('permohonan', function ($query): void {
                $query->where('status', 'Sudah diambil');
            })
            ->whereYear('tanggal_pengambilan', '>=', 2023)
            ->whereYear('tanggal_pengambilan', '<=', $currentYear)
            ->get(['tanggal_pengambilan'])
            ->each(function (Pengambilan $pengambilan) use (&$dbPickupsByYear): void {
                $date = Carbon::parse($pengambilan->tanggal_pengambilan);
                $yr = (int) $date->year;
                $month = (int) $date->month;
                if (isset($dbPickupsByYear[$yr]) && $month >= 1 && $month <= 12) {
                    $dbPickupsByYear[$yr][$month]++;
                }
            });

        $dummyByYear = $this->getHistoricalDummyMonthlyData();
        $chartDatasets = [];
        $yearlyTotals = [];

        foreach ($years as $yr) {
            $dbMonthly = $dbPickupsByYear[$yr];
            $hasDbData = array_sum($dbMonthly) > 0;

            // Tahun berjalan (2026) selalu menggunakan data asli database.
            // Tahun sebelumnya (2023-2025) memakai data asli jika tersedia, atau data dummy visualisasi jika kosong.
            $isDummy = ($yr < $currentYear) && !$hasDbData && isset($dummyByYear[$yr]);
            $monthlyValues = $isDummy ? $dummyByYear[$yr] : array_values($dbMonthly);

            $totalYear = array_sum($monthlyValues);
            $maxVal = 0;
            $peakLabel = '-';

            foreach ($monthlyValues as $idx => $val) {
                if ($val > $maxVal) {
                    $maxVal = $val;
                    $peakLabel = $chartLabels[$idx] . ' (' . $val . ')';
                }
            }

            $yearlyTotals[$yr] = $totalYear;
            $chartDatasets[(string) $yr] = [
                'labels' => $chartLabels,
                'data' => $monthlyValues,
                'total' => $totalYear,
                'totalFormatted' => number_format($totalYear, 0, ',', '.'),
                'avg' => $totalYear > 0 ? round($totalYear / 12, 1) : 0,
                'peak' => $peakLabel,
                'is_dummy' => $isDummy,
                'subtitle' => $isDummy
                    ? "Grafik volume paspor yang berhasil diserahkan kepada pemohon (Tahun {$yr} — Data Demo Historis)"
                    : "Grafik volume paspor yang berhasil diserahkan kepada pemohon (Tahun {$yr})",
            ];
        }

        // Dataset gabungan "Semua Tahun" (perkembangan tahun ke tahun)
        $allYearsLabels = array_map('strval', $years);
        $allYearsData = array_values($yearlyTotals);
        $totalAllYears = array_sum($allYearsData);
        $maxYearVal = 0;
        $peakYearLabel = '-';

        foreach ($yearlyTotals as $yr => $yrTotal) {
            if ($yrTotal > $maxYearVal) {
                $maxYearVal = $yrTotal;
                $peakYearLabel = $yr . ' (' . number_format($yrTotal, 0, ',', '.') . ')';
            }
        }

        $chartDatasets['all'] = [
            'labels' => $allYearsLabels,
            'data' => $allYearsData,
            'total' => $totalAllYears,
            'totalFormatted' => number_format($totalAllYears, 0, ',', '.'),
            'avg' => $totalAllYears > 0 ? round($totalAllYears / (count($years) * 12), 1) : 0,
            'peak' => $peakYearLabel,
            'is_dummy' => true,
            'subtitle' => 'Grafik perkembangan pengambilan paspor dari tahun ke tahun (2023–' . $currentYear . ')',
        ];

        $currentYearData = $chartDatasets[(string) $currentYear];
        $chartData = $currentYearData['data'];
        $totalPickupYear = $currentYearData['total'];
        $avgPickup = $currentYearData['avg'];
        $peakMonthName = $currentYearData['peak'];

        return view('admin.dashboard', compact(
            'totalPemohon',
            'totalPermohonan',
            'menungguProses',
            'siapDiambil',
            'sudahDiambil',
            'recentActivities',
            'recentPengambilan',
            'chartLabels',
            'chartData',
            'chartDatasets',
            'totalPickupYear',
            'avgPickup',
            'peakMonthName',
            'currentYear',
            'years'
        ));
    }

    /**
     * Data dummy historis khusus visualisasi grafik tahun sebelumnya (2023–2025).
     * Tidak disimpan ke database dan tidak dicampur dengan laporan/statistik transaksi asli.
     *
     * @return array<int, list<int>>
     */
    private function getHistoricalDummyMonthlyData(): array
    {
        return [
            2023 => [18, 14, 22, 25, 29, 36, 41, 31, 24, 28, 34, 39],
            2024 => [24, 19, 28, 31, 35, 44, 48, 37, 29, 34, 42, 46],
            2025 => [27, 22, 33, 38, 41, 49, 53, 42, 35, 40, 47, 52],
        ];
    }
}
