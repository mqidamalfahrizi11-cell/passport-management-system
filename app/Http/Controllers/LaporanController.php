<?php

namespace App\Http\Controllers;

use App\Models\Pengambilan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman filter dan rekapitulasi laporan paspor.
     * Hanya memuat transaksi paspor yang berstatus 'Sudah diambil'.
     */
    public function index(Request $request): View
    {
        Carbon::setLocale('id');

        [$query, $periodeLabel, $filters] = $this->buildPengambilanQuery($request);

        // Ringkasan Total Paspor Diambil dalam Periode
        $totalDiambil = (clone $query)->count();

        // Paginate data untuk tampilan web
        $dataLaporan = $query->latest('tanggal_pengambilan')
            ->paginate(15)
            ->withQueryString();

        return view('laporan.index', array_merge($filters, [
            'periodeLabel' => $periodeLabel,
            'totalDiambil' => $totalDiambil,
            'dataLaporan' => $dataLaporan,
        ]));
    }

    /**
     * Menampilkan dokumen cetak resmi / export PDF untuk laporan paspor.
     * Hanya memuat transaksi paspor yang berstatus 'Sudah diambil'.
     */
    public function cetak(Request $request): View
    {
        Carbon::setLocale('id');

        [$query, $periodeLabel, $filters] = $this->buildPengambilanQuery($request);

        // Ambil seluruh data tanpa paginasi untuk kebutuhan cetak/PDF
        $items = $query->oldest('tanggal_pengambilan')->get();
        $totalDiambil = $items->count();

        return view('laporan.cetak', array_merge($filters, [
            'items' => $items,
            'periodeLabel' => $periodeLabel,
            'totalDiambil' => $totalDiambil,
        ]));
    }

    /**
     * Membangun query data transaksi pengambilan paspor berdasarkan jenis periode terpilih.
     *
     * @return array{0: \Illuminate\Database\Eloquent\Builder, 1: string, 2: array<string, mixed>}
     */
    private function buildPengambilanQuery(Request $request): array
    {
        // Penyesuaian parameter jenis periode (dengan backward-compatibility)
        $jenisPeriode = $request->query('jenis_periode');
        if (!$jenisPeriode && $request->has('periode')) {
            $legacy = $request->query('periode');
            $jenisPeriode = match ($legacy) {
                'hari_ini' => 'harian',
                'tahun_ini' => 'tahunan',
                'custom' => 'rentang',
                default => 'bulanan',
            };
        }

        if (!in_array($jenisPeriode, ['harian', 'bulanan', 'tahunan', 'rentang'])) {
            $jenisPeriode = 'bulanan';
        }

        $now = Carbon::now();
        $tanggal = $request->query('tanggal', $now->toDateString());
        $bulan = (int) $request->query('bulan', $now->month);
        $tahun = (int) $request->query('tahun', $now->year);
        $tanggalAwal = $request->query('tanggal_awal', $request->query('tanggal_mulai', $now->copy()->startOfMonth()->toDateString()));
        $tanggalAkhir = $request->query('tanggal_akhir', $request->query('tanggal_selesai', $now->copy()->endOfMonth()->toDateString()));
        $search = $request->query('search');

        // Query dasar: Hanya transaksi paspor yang sudah diambil (selesai)
        $query = Pengambilan::with(['permohonan.pemohon', 'permohonan.paspor', 'petugas'])
            ->whereHas('permohonan', function ($q) {
                $q->where('status', 'Sudah diambil');
            });

        // Filter berdasarkan jenis periode
        if ($jenisPeriode === 'harian') {
            $parsedTanggal = Carbon::parse($tanggal);
            $query->whereDate('tanggal_pengambilan', $parsedTanggal->toDateString());
            $periodeLabel = 'Harian (' . $parsedTanggal->translatedFormat('d F Y') . ')';
        } elseif ($jenisPeriode === 'bulanan') {
            $query->whereYear('tanggal_pengambilan', $tahun)
                ->whereMonth('tanggal_pengambilan', $bulan);
            $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');
            $periodeLabel = 'Bulan ' . $namaBulan . ' ' . $tahun;
        } elseif ($jenisPeriode === 'tahunan') {
            $query->whereYear('tanggal_pengambilan', $tahun);
            $periodeLabel = 'Tahun ' . $tahun;
        } else {
            // Rentang tanggal
            $start = Carbon::parse($tanggalAwal)->startOfDay();
            $end = Carbon::parse($tanggalAkhir)->endOfDay();
            $query->whereBetween('tanggal_pengambilan', [$start, $end]);
            $periodeLabel = Carbon::parse($tanggalAwal)->translatedFormat('d M Y') . ' s/d ' . Carbon::parse($tanggalAkhir)->translatedFormat('d M Y');
        }

        // Pencarian opsional
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('permohonan', function ($qp) use ($search) {
                    $qp->where('nomor_permohonan', 'like', "%{$search}%")
                        ->orWhereHas('pemohon', function ($qpm) use ($search) {
                            $qpm->where('nama', 'like', "%{$search}%")
                                ->orWhere('nik', 'like', "%{$search}%");
                        })
                        ->orWhereHas('paspor', function ($qpass) use ($search) {
                            $qpass->where('nomor_paspor', 'like', "%{$search}%");
                        });
                })->orWhereHas('petugas', function ($qpt) use ($search) {
                    $qpt->where('nama', 'like', "%{$search}%")
                        ->orWhere('id_pegawai', 'like', "%{$search}%");
                });
            });
        }

        $filters = [
            'jenisPeriode' => $jenisPeriode,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'search' => $search,
        ];

        return [$query, $periodeLabel, $filters];
    }
}
