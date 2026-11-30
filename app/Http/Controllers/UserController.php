<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar akun pegawai / pengguna sistem.
     * Hanya dapat diakses oleh Administrator.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $role = $request->query('role');

        $users = User::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('id_pegawai', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        })
            ->when($role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->withCount(['permohonan', 'pengambilan', 'riwayatStatus'])
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'search', 'role'));
    }

    /**
     * Menampilkan form tambah akun pegawai baru.
     */
    public function create(): View
    {
        return view('users.create');
    }

    /**
     * Menyimpan data pengguna baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_pegawai' => ['required', 'string', 'max:50', 'unique:users,id_pegawai'],
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', Password::min(6)],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
            'is_active' => ['required', 'boolean'],
        ], [
            'id_pegawai.required' => 'ID Pegawai wajib diisi.',
            'id_pegawai.unique' => 'ID Pegawai ini sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'role.required' => 'Role akun wajib dipilih.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pegawai baru berhasil dibuat.');
    }

    /**
     * Menampilkan form edit data akun pegawai.
     */
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui informasi akun pengguna.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'id_pegawai' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'id_pegawai')->ignore($user->id),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', Password::min(6)],
            'role' => ['required', Rule::in(['admin', 'petugas'])],
            'is_active' => ['required', 'boolean'],
        ], [
            'id_pegawai.required' => 'ID Pegawai wajib diisi.',
            'id_pegawai.unique' => 'ID Pegawai sudah terdaftar.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Hindari Admin menonaktifkan atau mengubah role dirinya sendiri jika akun aktif tunggal
        if ($user->id === Auth::id() && (!$validated['is_active'] || $validated['role'] !== 'admin')) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan atau mencabut hak Admin dari akun yang sedang Anda gunakan.');
        }

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', "Data akun {$user->nama} berhasil diperbarui.");
    }

    /**
     * Menghapus akun pengguna dari database.
     * Dilindungi: Akun dengan riwayat transaksi permohonan, pengambilan, atau audit status tidak dapat dihapus.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Gagal! Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Cek riwayat transaksi
        $hasPermohonan = $user->permohonan()->exists();
        $hasPengambilan = $user->pengambilan()->exists();
        $hasRiwayat = $user->riwayatStatus()->exists();

        if ($hasPermohonan || $hasPengambilan || $hasRiwayat) {
            return redirect()
                ->route('users.index')
                ->with('error', "Gagal menghapus! Akun '{$user->nama}' memiliki riwayat transaksi/aktivitas operasional di sistem. Untuk keamanan audit, Anda dapat menonaktifkan status akun (nonaktif) daripada menghapusnya.");
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "Akun '{$user->nama}' berhasil dihapus dari sistem.");
    }
}
