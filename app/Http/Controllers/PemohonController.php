<?php

namespace App\Http\Controllers;

use App\Models\Pemohon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PemohonController extends Controller
{
    /**
     * Menampilkan daftar data pemohon dengan fitur pencarian dan paginasi.
     * Dapat diakses oleh Administrator dan Petugas.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $pemohons = Pemohon::query()
            ->withCount('permohonan')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%")
                      ->orWhere('no_telepon', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pemohon.index', [
            'pemohons' => $pemohons,
            'search' => $search,
        ]);
    }

    /**
     * Menampilkan formulir penambahan data pemohon baru.
     * Hanya dapat diakses oleh Administrator.
     */
    public function create(): View
    {
        return view('pemohon.create');
    }

    /**
     * Menyimpan data pemohon baru ke database.
     * Hanya dapat diakses oleh Administrator.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'max:20', 'unique:pemohon,nik'],
            'nama' => ['required', 'string', 'max:150'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'no_telepon' => ['required', 'string', 'max:25'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK ini sudah terdaftar dalam sistem.',
            'nik.max' => 'NIK tidak boleh lebih dari 20 karakter.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap tidak boleh lebih dari 150 karakter.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 100 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'no_telepon.max' => 'Nomor telepon tidak boleh lebih dari 25 karakter.',
        ]);

        Pemohon::create($validated);

        return redirect()
            ->route('pemohon.index')
            ->with('success', 'Data pemohon berhasil ditambahkan ke dalam sistem.');
    }

    /**
     * Menampilkan rincian detail data pemohon.
     * Dapat diakses oleh Administrator dan Petugas.
     */
    public function show(Pemohon $pemohon): View
    {
        $pemohon->load(['permohonan.paspor', 'permohonan.dibuatOleh']);

        return view('pemohon.show', [
            'pemohon' => $pemohon,
        ]);
    }

    /**
     * Menampilkan formulir edit data pemohon.
     * Hanya dapat diakses oleh Administrator.
     */
    public function edit(Pemohon $pemohon): View
    {
        return view('pemohon.edit', [
            'pemohon' => $pemohon,
        ]);
    }

    /**
     * Memperbarui data pemohon di database.
     * Hanya dapat diakses oleh Administrator.
     */
    public function update(Request $request, Pemohon $pemohon): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:20',
                Rule::unique('pemohon', 'nik')->ignore($pemohon->id),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'no_telepon' => ['required', 'string', 'max:25'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK ini sudah digunakan oleh pemohon lain.',
            'nik.max' => 'NIK tidak boleh lebih dari 20 karakter.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap tidak boleh lebih dari 150 karakter.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 100 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'no_telepon.max' => 'Nomor telepon tidak boleh lebih dari 25 karakter.',
        ]);

        $pemohon->update($validated);

        return redirect()
            ->route('pemohon.index')
            ->with('success', 'Data pemohon berhasil diperbarui.');
    }

    /**
     * Menghapus data pemohon dari database dengan proteksi integritas relasi.
     * Pemohon yang telah memiliki data permohonan tidak boleh dihapus.
     * Hanya dapat diakses oleh Administrator.
     */
    public function destroy(Pemohon $pemohon): RedirectResponse
    {
        if ($pemohon->permohonan()->exists()) {
            return redirect()
                ->route('pemohon.index')
                ->with('error', 'Gagal menghapus! Data pemohon ini tidak dapat dihapus karena sudah memiliki data permohonan terkait.');
        }

        $pemohon->delete();

        return redirect()
            ->route('pemohon.index')
            ->with('success', 'Data pemohon berhasil dihapus dari sistem.');
    }

    /**
     * Mengunduh template CSV untuk import data pemohon.
     */
    public function downloadTemplate(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_pemohon.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            // Menulis header CSV
            fputcsv($handle, ['nik', 'nama', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_telepon']);
            // Menulis contoh baris
            fputcsv($handle, ['3273012304900001', 'Ahmad Pratama', 'Bandung', '1990-04-23', 'Jl. Sukajadi No. 12, Bandung', '081234567890']);
            fputcsv($handle, ['3171051508880002', 'Dewi Lestari', 'Jakarta', '1988-08-15', 'Jl. Sudirman No. 45, Jakarta', '085678901234']);
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Mengimpor data pemohon dari file CSV / Excel (CSV formatted).
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file_csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'file_csv.required' => 'Pilih file CSV yang akan diimpor.',
            'file_csv.mimes' => 'File harus berformat CSV (.csv).',
            'file_csv.max' => 'Ukuran file tidak boleh lebih dari 5MB.',
        ]);

        $file = $request->file('file_csv');
        $path = $file->getRealPath();

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->with('error', 'Gagal membuka file CSV.');
        }

        // Baca baris header
        $header = fgetcsv($handle, 1000, ',');
        if (!$header) {
            fclose($handle);
            return back()->with('error', 'File CSV kosong.');
        }

        // Normalisasi header (buang BOM dan huruf kecil)
        $cleanHeader = array_map(function ($col) {
            return strtolower(trim(preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $col)));
        }, $header);

        $expectedColumns = ['nik', 'nama', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_telepon'];
        foreach ($expectedColumns as $col) {
            if (!in_array($col, $cleanHeader, true)) {
                fclose($handle);
                return back()->with('error', 'Format header CSV tidak valid. Wajib memuat kolom: ' . implode(', ', $expectedColumns));
            }
        }

        $colIndexes = array_flip($cleanHeader);
        $inserted = 0;
        $skipped = 0;
        $errors = [];
        $rowNumber = 1;

        \Illuminate\Support\Facades\DB::beginTransaction();

        try {
            while (($row = fgetcsv($handle, 2000, ',')) !== false) {
                $rowNumber++;

                // Skip baris kosong
                if (empty(array_filter($row))) {
                    continue;
                }

                $nik = trim($row[$colIndexes['nik']] ?? '');
                $nama = trim($row[$colIndexes['nama']] ?? '');
                $tempatLahir = trim($row[$colIndexes['tempat_lahir']] ?? '');
                $tanggalLahir = trim($row[$colIndexes['tanggal_lahir']] ?? '');
                $alamat = trim($row[$colIndexes['alamat']] ?? '');
                $noTelepon = trim($row[$colIndexes['no_telepon']] ?? '');

                if (empty($nik) || empty($nama)) {
                    $skipped++;
                    $errors[] = "Baris #$rowNumber: NIK dan Nama wajib diisi.";
                    continue;
                }

                // Cek duplikasi NIK di DB atau baris sebelumnya
                if (Pemohon::where('nik', $nik)->exists()) {
                    $skipped++;
                    $errors[] = "Baris #$rowNumber: NIK $nik sudah ada di sistem.";
                    continue;
                }

                // Validasi tanggal lahir
                $parsedDate = date('Y-m-d', strtotime($tanggalLahir));
                if (!$parsedDate || $parsedDate === '1970-01-01') {
                    $parsedDate = now()->toDateString();
                }

                Pemohon::create([
                    'nik' => $nik,
                    'nama' => $nama,
                    'tempat_lahir' => $tempatLahir ?: 'Tidak Diketahui',
                    'tanggal_lahir' => $parsedDate,
                    'alamat' => $alamat ?: '-',
                    'no_telepon' => $noTelepon ?: '-',
                ]);

                $inserted++;
            }

            fclose($handle);
            \Illuminate\Support\Facades\DB::commit();

            $msg = "Proses import selesai. Berhasil menambahkan $inserted data pemohon.";
            if ($skipped > 0) {
                $msg .= " Sebanyak $skipped baris dilewati (duplikat atau data tidak lengkap).";
            }

            return redirect()->route('pemohon.index')->with('success', $msg);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            fclose($handle);
            return back()->with('error', 'Terjadi kesalahan saat memproses file: ' . $e->getMessage());
        }
    }
}
