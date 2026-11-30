<?php

namespace App\Http\Controllers;

use App\Models\Pengambilan;
use App\Models\Permohonan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengambilanController extends Controller
{
    /**
     * Menampilkan tanda terima / resi bukti pengambilan paspor yang siap cetak (PDF / Print).
     */
    public function cetakBukti(Pengambilan $pengambilan): View
    {
        $pengambilan->load(['permohonan.pemohon', 'permohonan.paspor', 'petugas']);

        return view('pengambilan.bukti', compact('pengambilan'));
    }
}
