<?php

namespace App\Http\Controllers;

use App\Models\Pemohon;
use App\Models\Pengambilan;
use App\Models\Permohonan;
use App\Models\RiwayatStatus;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PetugasDashboardController extends Controller
{
    /**
     * Menampilkan dashboard operasional untuk Petugas Pelayanan dengan statistik riil.
     */
    public function index(): View
    {
        $today = Carbon::today();

        $siapDiambil = Permohonan::where('status', 'Siap diambil')->count();
        $menungguProses = Permohonan::where('status', 'Menunggu proses')->count();
        $selesaiHariIni = Pengambilan::whereDate('tanggal_pengambilan', $today)->count();
        $totalPermohonanHariIni = Permohonan::whereDate('tanggal_permohonan', $today)->count();

        // Antrean siap diambil
        $antreanSiapDiambil = Permohonan::with(['pemohon', 'paspor'])
            ->where('status', 'Siap diambil')
            ->latest('id')
            ->take(8)
            ->get();

        // Transaksi pengambilan yang diserahkan hari ini
        $pengambilanHariIni = Pengambilan::with(['permohonan.pemohon', 'permohonan.paspor', 'petugas'])
            ->latest('tanggal_pengambilan')
            ->take(6)
            ->get();

        return view('petugas.dashboard', compact(
            'siapDiambil',
            'menungguProses',
            'selesaiHariIni',
            'totalPermohonanHariIni',
            'antreanSiapDiambil',
            'pengambilanHariIni'
        ));
    }
}
