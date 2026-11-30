<?php

namespace App\Http\Controllers;

use App\Models\Pengambilan;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    /**
     * Menampilkan riwayat perubahan status dan transaksi penyerahan paspor.
     */
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'status');
        $search = $request->query('search');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');

        // Query Riwayat Perubahan Status
        $riwayatStatus = RiwayatStatus::with(['permohonan.pemohon', 'user'])
            ->when($search, function ($query, $search) {
                $query->whereHas('permohonan', function ($q) use ($search) {
                    $q->where('nomor_permohonan', 'like', "%{$search}%")
                        ->orWhereHas('pemohon', function ($qp) use ($search) {
                            $qp->where('nama', 'like', "%{$search}%")
                                ->orWhere('nik', 'like', "%{$search}%");
                        });
                })->orWhereHas('user', function ($qu) use ($search) {
                    $qu->where('nama', 'like', "%{$search}%")
                        ->orWhere('id_pegawai', 'like', "%{$search}%");
                });
            })
            ->when($tanggalMulai, function ($query, $tanggalMulai) {
                $query->whereDate('waktu_perubahan', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai, function ($query, $tanggalSelesai) {
                $query->whereDate('waktu_perubahan', '<=', $tanggalSelesai);
            })
            ->latest('id')
            ->paginate(15, ['*'], 'status_page')
            ->withQueryString();

        // Query Riwayat Pengambilan Paspor
        $riwayatPengambilan = Pengambilan::with(['permohonan.pemohon', 'permohonan.paspor', 'petugas'])
            ->when($search, function ($query, $search) {
                $query->whereHas('permohonan', function ($q) use ($search) {
                    $q->where('nomor_permohonan', 'like', "%{$search}%")
                        ->orWhereHas('pemohon', function ($qp) use ($search) {
                            $qp->where('nama', 'like', "%{$search}%")
                                ->orWhere('nik', 'like', "%{$search}%");
                        })
                        ->orWhereHas('paspor', function ($qpass) use ($search) {
                            $qpass->where('nomor_paspor', 'like', "%{$search}%");
                        });
                })->orWhereHas('petugas', function ($qu) use ($search) {
                    $qu->where('nama', 'like', "%{$search}%")
                        ->orWhere('id_pegawai', 'like', "%{$search}%");
                });
            })
            ->when($tanggalMulai, function ($query, $tanggalMulai) {
                $query->whereDate('tanggal_pengambilan', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai, function ($query, $tanggalSelesai) {
                $query->whereDate('tanggal_pengambilan', '<=', $tanggalSelesai);
            })
            ->latest('id')
            ->paginate(15, ['*'], 'pengambilan_page')
            ->withQueryString();

        return view('riwayat.index', compact(
            'tab',
            'search',
            'tanggalMulai',
            'tanggalSelesai',
            'riwayatStatus',
            'riwayatPengambilan'
        ));
    }
}
