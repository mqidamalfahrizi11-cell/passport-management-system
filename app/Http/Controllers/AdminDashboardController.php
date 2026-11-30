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

        // Data statistik permohonan/pengambilan per bulan tahun berjalan
        $currentYear = (int) date('Y');
        $monthlyPickups = Pengambilan::select(
            DB::raw('MONTH(tanggal_pengambilan) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('tanggal_pengambilan', $currentYear)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartData = [];
        $totalPickupYear = 0;
        $maxPickup = 0;
        $peakMonthName = '-';

        for ($m = 1; $m <= 12; $m++) {
            $val = $monthlyPickups[$m] ?? 0;
            $chartData[] = $val;
            $totalPickupYear += $val;
            if ($val > $maxPickup) {
                $maxPickup = $val;
                $peakMonthName = $chartLabels[$m - 1] . ' (' . $val . ')';
            }
        }

        $avgPickup = $totalPickupYear > 0 ? round($totalPickupYear / 12, 1) : 0;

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
            'totalPickupYear',
            'avgPickup',
            'peakMonthName',
            'currentYear'
        ));
    }
}
