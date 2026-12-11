<?php

namespace App\Http\Controllers;

use App\Models\Paspor;
use App\Models\Permohonan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PasporController extends Controller
{
    /**
     * Menampilkan daftar buku paspor yang terdaftar.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $tanggalTerbit = trim((string) $request->query('tanggal_terbit', ''));
        $tanggalBerlaku = trim((string) $request->query('tanggal_berlaku', ''));

        $paspors = Paspor::query()
            ->with(['permohonan.pemohon'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nomor_paspor', 'like', "%{$search}%")
                        ->orWhereHas('permohonan', function ($qp) use ($search) {
                            $qp->where('nomor_permohonan', 'like', "%{$search}%")
                                ->orWhereHas('pemohon', function ($qpm) use ($search) {
                                    $qpm->where('nama', 'like', "%{$search}%")
                                        ->orWhere('nik', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->whereHas('permohonan', function ($q) use ($status) {
                    $q->where('status', $status);
                });
            })
            ->when($tanggalTerbit !== '', function ($query) use ($tanggalTerbit) {
                $query->whereDate('tanggal_terbit', $tanggalTerbit);
            })
            ->when($tanggalBerlaku !== '', function ($query) use ($tanggalBerlaku) {
                $query->whereDate('tanggal_berlaku', $tanggalBerlaku);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('paspor.index', compact(
            'paspors',
            'search',
            'status',
            'tanggalTerbit',
            'tanggalBerlaku'
        ));
    }

    /**
     * Menampilkan formulir penerbitan paspor baru.
     * Hanya untuk permohonan yang belum memiliki paspor.
     */
    public function create(Request $request): View
    {
        $selectedPermohonanId = $request->query('permohonan_id');

        // Ambil permohonan yang belum memiliki paspor
        $availablePermohonans = Permohonan::with('pemohon')
            ->doesntHave('paspor')
            ->latest('id')
            ->get();

        return view('paspor.create', compact('availablePermohonans', 'selectedPermohonanId'));
    }

    /**
     * Menyimpan data paspor baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'permohonan_id' => [
                'required',
                'exists:permohonan,id',
                'unique:paspor,permohonan_id',
            ],
            'nomor_paspor' => [
                'required',
                'string',
                'max:50',
                'unique:paspor,nomor_paspor',
            ],
            'tanggal_terbit' => ['required', 'date'],
            'tanggal_berlaku' => ['required', 'date', 'after:tanggal_terbit'],
        ], [
            'permohonan_id.required' => 'Permohonan wajib dipilih.',
            'permohonan_id.unique' => 'Permohonan ini sudah memiliki nomor paspor.',
            'nomor_paspor.required' => 'Nomor paspor wajib diisi.',
            'nomor_paspor.unique' => 'Nomor paspor ini sudah terdaftar.',
            'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tanggal_berlaku.required' => 'Tanggal berlaku wajib diisi.',
            'tanggal_berlaku.after' => 'Tanggal berlaku harus setelah tanggal terbit.',
        ]);

        Paspor::create($validated);

        return redirect()
            ->route('paspor.index')
            ->with('success', 'Data paspor berhasil diterbitkan dan disimpan.');
    }

    /**
     * Menampilkan detail informasi paspor.
     */
    public function show(Paspor $paspor): View
    {
        $paspor->load(['permohonan.pemohon', 'permohonan.pengambilan.petugas', 'permohonan.riwayatStatus.user']);

        return view('paspor.show', compact('paspor'));
    }

    /**
     * Menampilkan formulir edit data paspor.
     */
    public function edit(Paspor $paspor): View
    {
        $paspor->load(['permohonan.pemohon']);

        return view('paspor.edit', compact('paspor'));
    }

    /**
     * Memperbarui data paspor di database.
     */
    public function update(Request $request, Paspor $paspor): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_paspor' => [
                'required',
                'string',
                'max:50',
                Rule::unique('paspor', 'nomor_paspor')->ignore($paspor->id),
            ],
            'tanggal_terbit' => ['required', 'date'],
            'tanggal_berlaku' => ['required', 'date', 'after:tanggal_terbit'],
        ], [
            'nomor_paspor.required' => 'Nomor paspor wajib diisi.',
            'nomor_paspor.unique' => 'Nomor paspor ini sudah terdaftar untuk paspor lain.',
            'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tanggal_berlaku.required' => 'Tanggal berlaku wajib diisi.',
            'tanggal_berlaku.after' => 'Tanggal berlaku harus setelah tanggal terbit.',
        ]);

        $paspor->update($validated);

        return redirect()
            ->route('paspor.index')
            ->with('success', 'Data paspor berhasil diperbarui.');
    }

    /**
     * Menghapus data paspor (hanya jika belum diambil).
     */
    public function destroy(Paspor $paspor): RedirectResponse
    {
        if ($paspor->permohonan && $paspor->permohonan->status === 'Sudah diambil') {
            return redirect()
                ->route('paspor.index')
                ->with('error', 'Gagal menghapus! Paspor ini tidak dapat dihapus karena sudah berstatus Sudah diambil oleh pemohon.');
        }

        $paspor->delete();

        return redirect()
            ->route('paspor.index')
            ->with('success', 'Data paspor berhasil dihapus.');
    }
}
