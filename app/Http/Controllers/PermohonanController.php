<?php

namespace App\Http\Controllers;

use App\Models\Pemohon;
use App\Models\Pengambilan;
use App\Models\Permohonan;
use App\Models\RiwayatStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermohonanController extends Controller
{
    /**
     * Menampilkan daftar permohonan paspor dalam bentuk tabel sederhana & minimalis.
     * Dapat diakses oleh Administrator dan Petugas.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $permohonans = Permohonan::query()
            ->with(['pemohon', 'dibuatOleh'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nomor_permohonan', 'like', "%{$search}%")
                      ->orWhereHas('pemohon', function ($qp) use ($search) {
                          $qp->where('nama', 'like', "%{$search}%")
                             ->orWhere('nik', 'like', "%{$search}%");
                      });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($tanggal, function ($query, $tanggal) {
                $query->whereDate('tanggal_permohonan', $tanggal);
            })
            ->latest('tanggal_permohonan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statusCounts = [
            'semua' => Permohonan::count(),
            'menunggu' => Permohonan::where('status', 'Menunggu proses')->count(),
            'siap' => Permohonan::where('status', 'Siap diambil')->count(),
            'sudah' => Permohonan::where('status', 'Sudah diambil')->count(),
        ];

        return view('permohonan.index', [
            'permohonans' => $permohonans,
            'search' => $search,
            'status' => $status,
            'tanggal' => $tanggal,
            'statusCounts' => $statusCounts,
        ]);
    }

    /**
     * Menampilkan formulir penambahan permohonan paspor baru.
     * Hanya dapat diakses oleh Administrator.
     */
    public function create(): View
    {
        $pemohons = Pemohon::query()
            ->orderBy('nama', 'asc')
            ->get(['id', 'nik', 'nama', 'tempat_lahir', 'tanggal_lahir', 'no_telepon', 'alamat']);

        $todayDate = date('Ymd');
        $countToday = Permohonan::whereDate('created_at', today())->count();
        $suggestedNumber = 'REQ-' . $todayDate . '-' . str_pad($countToday + 1, 4, '0', STR_PAD_LEFT);

        return view('permohonan.create', [
            'pemohons' => $pemohons,
            'suggestedNumber' => $suggestedNumber,
        ]);
    }

    /**
     * Menyimpan data permohonan paspor baru ke database.
     * Status awal otomatis "Menunggu proses".
     * Hanya dapat diakses oleh Administrator.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pemohon_id' => ['required', 'exists:pemohon,id'],
            'nomor_permohonan' => ['required', 'string', 'max:50', 'unique:permohonan,nomor_permohonan'],
            'tanggal_permohonan' => ['required', 'date'],
        ], [
            'pemohon_id.required' => 'Pemohon wajib dipilih dari daftar pemohon.',
            'pemohon_id.exists' => 'Data pemohon yang dipilih tidak valid.',
            'nomor_permohonan.required' => 'Nomor permohonan wajib diisi.',
            'nomor_permohonan.unique' => 'Nomor permohonan ini sudah digunakan dalam sistem.',
            'nomor_permohonan.max' => 'Nomor permohonan tidak boleh lebih dari 50 karakter.',
            'tanggal_permohonan.required' => 'Tanggal permohonan wajib diisi.',
            'tanggal_permohonan.date' => 'Format tanggal permohonan tidak valid.',
        ]);

        $validated['status'] = 'Menunggu proses';
        $validated['dibuat_oleh'] = Auth::id();

        $permohonan = Permohonan::create($validated);

        return redirect()
            ->route('permohonan.index')
            ->with('success', "Permohonan paspor nomor {$permohonan->nomor_permohonan} berhasil dibuat.");
    }

    /**
     * Menampilkan rincian detail permohonan paspor.
     * Dapat diakses oleh Administrator dan Petugas.
     */
    public function show(Permohonan $permohonan): View
    {
        $permohonan->load([
            'pemohon',
            'dibuatOleh',
            'paspor',
            'dokumen',
            'pengambilan.petugas',
            'riwayatStatus' => function ($query) {
                $query->latest('waktu_perubahan')->latest('id')->with('user');
            },
        ]);

        return view('permohonan.show', [
            'permohonan' => $permohonan,
        ]);
    }

    /**
     * Menampilkan formulir edit permohonan paspor.
     * Hanya dapat diakses oleh Administrator.
     */
    public function edit(Permohonan $permohonan): View
    {
        $pemohons = Pemohon::query()
            ->orderBy('nama', 'asc')
            ->get(['id', 'nik', 'nama', 'tempat_lahir', 'tanggal_lahir', 'no_telepon', 'alamat']);

        $permohonan->load('pemohon');

        return view('permohonan.edit', [
            'permohonan' => $permohonan,
            'pemohons' => $pemohons,
        ]);
    }

    /**
     * Memperbarui data permohonan paspor di database.
     * Hanya dapat diakses oleh Administrator.
     */
    public function update(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $validated = $request->validate([
            'pemohon_id' => ['required', 'exists:pemohon,id'],
            'nomor_permohonan' => [
                'required',
                'string',
                'max:50',
                Rule::unique('permohonan', 'nomor_permohonan')->ignore($permohonan->id),
            ],
            'tanggal_permohonan' => ['required', 'date'],
            'status' => ['required', Rule::in(['Menunggu proses', 'Siap diambil', 'Sudah diambil'])],
        ], [
            'pemohon_id.required' => 'Pemohon wajib dipilih.',
            'pemohon_id.exists' => 'Data pemohon tidak valid.',
            'nomor_permohonan.required' => 'Nomor permohonan wajib diisi.',
            'nomor_permohonan.unique' => 'Nomor permohonan ini sudah digunakan pada berkas lain.',
            'nomor_permohonan.max' => 'Nomor permohonan tidak boleh lebih dari 50 karakter.',
            'tanggal_permohonan.required' => 'Tanggal permohonan wajib diisi.',
            'tanggal_permohonan.date' => 'Format tanggal permohonan tidak valid.',
            'status.required' => 'Status permohonan wajib dipilih.',
            'status.in' => 'Pilihan status tidak valid.',
        ]);

        $statusSebelum = $permohonan->status;
        $statusSesudah = $validated['status'];

        $permohonan->update($validated);

        if ($statusSebelum !== $statusSesudah) {
            RiwayatStatus::create([
                'permohonan_id' => $permohonan->id,
                'user_id' => Auth::id(),
                'status_sebelum' => $statusSebelum,
                'status_sesudah' => $statusSesudah,
                'waktu_perubahan' => now(),
            ]);

            if ($statusSesudah === 'Sudah diambil') {
                Pengambilan::updateOrCreate(
                    ['permohonan_id' => $permohonan->id],
                    [
                        'petugas_id' => Auth::id(),
                        'tanggal_pengambilan' => now(),
                        'bukti_pengambilan' => 'Verifikasi KTP NIK: ' . ($permohonan->pemohon->nik ?? '-'),
                        'keterangan' => 'Paspor diserahkan kepada pemohon.',
                    ]
                );
            }
        }

        return redirect()
            ->route('permohonan.index')
            ->with('success', "Data permohonan {$permohonan->nomor_permohonan} berhasil diperbarui.");
    }

    /**
     * Ubah status paspor oleh Admin (Bagian LANTAS).
     * Admin HANYA berwenang mengubah status dari "Menunggu proses" menjadi "Siap diambil".
     * Admin TIDAK bertugas mengonfirmasi penyerahan paspor di loket ("Sudah diambil").
     */
    public function updateStatus(Request $request, Permohonan $permohonan): RedirectResponse
    {
        // Pastikan hanya role Admin yang dapat mengeksekusi method ini
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak. Hanya Administrator (Bagian LANTAS) yang berwenang mengubah status ini.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['Menunggu proses', 'Siap diambil'])],
        ], [
            'status.required' => 'Status permohonan wajib dipilih.',
            'status.in' => 'Pilihan status tidak sah atau di luar wewenang Administrator.',
        ]);

        $statusSebelum = $permohonan->status;
        $statusSesudah = $validated['status'];

        // Jika status permohonan sudah 'Sudah diambil', tidak boleh diubah kembali
        if ($statusSebelum === 'Sudah diambil') {
            return redirect()
                ->back()
                ->with('error', "Gagal! Permohonan {$permohonan->nomor_permohonan} telah selesai diambil di loket dan tidak dapat diubah kembali.");
        }

        if ($statusSebelum === $statusSesudah) {
            return redirect()->back();
        }

        // Validasi alur: Admin LANTAS hanya mengubah Menunggu proses -> Siap diambil
        if ($statusSebelum === 'Menunggu proses' && $statusSesudah !== 'Siap diambil') {
            return redirect()
                ->back()
                ->with('error', 'Alur tidak valid. Status Menunggu proses hanya dapat diubah menjadi Siap diambil.');
        }

        $permohonan->update([
            'status' => $statusSesudah,
        ]);

        // Catat otomatis ke tabel riwayat_status (ID user, nama user, waktu perubahan)
        RiwayatStatus::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => Auth::id(),
            'status_sebelum' => $statusSebelum,
            'status_sesudah' => $statusSesudah,
            'waktu_perubahan' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', "Status permohonan {$permohonan->nomor_permohonan} berhasil diubah menjadi '{$statusSesudah}'.");
    }

    /**
     * Konfirmasi penyerahan paspor oleh Petugas Loket Pelayanan.
     * Petugas loket memverifikasi KTP & nomor permohonan, lalu menyerahkan fisik paspor.
     * Alur: Hanya paspor berstatus 'Siap diambil' yang dapat dikonfirmasi menjadi 'Sudah diambil'.
     * Mencegah pengambilan ganda dengan database transaction & lock.
     * Admin TIDAK dapat melakukan konfirmasi penyerahan paspor di loket.
     */
    public function ambilPaspor(Permohonan $permohonan): RedirectResponse
    {
        // 1. Validasi wewenang: HANYA Petugas Loket yang boleh mengonfirmasi penyerahan
        if (!Auth::user()->isPetugas()) {
            abort(403, 'Akses ditolak. Hanya Petugas Loket Pelayanan yang berwenang mengonfirmasi penyerahan paspor.');
        }

        // 2. Gunakan DB Transaction untuk mencegah race condition atau double pickup
        return \Illuminate\Support\Facades\DB::transaction(function () use ($permohonan) {
            // Lock record permohonan untuk update
            $lockedPermohonan = Permohonan::where('id', $permohonan->id)->lockForUpdate()->first();

            // Cegah jika status bukan 'Siap diambil' (misal masih 'Menunggu proses' atau sudah 'Sudah diambil')
            if (!$lockedPermohonan || $lockedPermohonan->status !== 'Siap diambil') {
                return redirect()
                    ->back()
                    ->with('error', "Gagal! Paspor ini belum berstatus 'Siap diambil' atau sudah diserahkan sebelumnya.");
            }

            // Cegah pengambilan ganda jika data pengambilan sudah tercatat
            if (Pengambilan::where('permohonan_id', $lockedPermohonan->id)->exists()) {
                return redirect()
                    ->back()
                    ->with('error', "Gagal! Paspor ini telah tercatat diambil sebelumnya.");
            }

            $statusSebelum = $lockedPermohonan->status;

            // Update status permohonan menjadi "Sudah diambil"
            $lockedPermohonan->update([
                'status' => 'Sudah diambil',
            ]);

            // Simpan catatan penyerahan paspor ke tabel pengambilan
            $petugas = Auth::user();
            Pengambilan::create([
                'permohonan_id' => $lockedPermohonan->id,
                'petugas_id' => $petugas->id,
                'tanggal_pengambilan' => now(),
                'bukti_pengambilan' => 'Verifikasi KTP NIK: ' . ($lockedPermohonan->pemohon->nik ?? '-'),
                'keterangan' => 'Paspor telah diverifikasi KTP dan diserahkan kepada pemohon oleh petugas loket ' . $petugas->nama . ' (ID: ' . $petugas->id_pegawai . ').',
            ]);

            // Catat audit trail ke tabel riwayat_status
            RiwayatStatus::create([
                'permohonan_id' => $lockedPermohonan->id,
                'user_id' => $petugas->id,
                'status_sebelum' => $statusSebelum,
                'status_sesudah' => 'Sudah diambil',
                'waktu_perubahan' => now(),
            ]);

            return redirect()
                ->back()
                ->with('success', "Konfirmasi berhasil! Paspor {$lockedPermohonan->nomor_permohonan} telah diserahkan dan status berubah menjadi 'Sudah diambil'.");
        });
    }

    /**
     * Menghapus data permohonan paspor.
     * Hanya dapat diakses oleh Administrator.
     */
    public function destroy(Permohonan $permohonan): RedirectResponse
    {
        $hasPaspor = $permohonan->paspor()->exists();
        $hasDokumen = $permohonan->dokumen()->exists();
        $hasPengambilan = $permohonan->pengambilan()->exists();
        $hasRiwayatStatus = $permohonan->riwayatStatus()->exists();

        if ($hasPaspor || $hasDokumen || $hasPengambilan || $hasRiwayatStatus) {
            $alasan = [];
            if ($hasPaspor) {
                $alasan[] = 'data paspor';
            }
            if ($hasDokumen) {
                $alasan[] = 'dokumen persyaratan';
            }
            if ($hasPengambilan) {
                $alasan[] = 'catatan pengambilan';
            }
            if ($hasRiwayatStatus) {
                $alasan[] = 'riwayat perubahan status';
            }

            return redirect()
                ->route('permohonan.index')
                ->with('error', 'Gagal menghapus! Permohonan ini tidak dapat dihapus karena sudah memiliki ' . implode(', ', $alasan) . ' terkait.');
        }

        $nomor = $permohonan->nomor_permohonan;
        $permohonan->delete();

        return redirect()
            ->route('permohonan.index')
            ->with('success', "Permohonan paspor nomor {$nomor} berhasil dihapus dari sistem.");
    }
}
