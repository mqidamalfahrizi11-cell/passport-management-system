<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasporController;
use App\Http\Controllers\PemohonController;
use App\Http\Controllers\PengambilanController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Rute Autentikasi (Hanya untuk pengguna yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rute Terproteksi (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pengalihan cerdas rute root '/' berdasarkan role
    Route::get('/', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('petugas.dashboard');
    })->name('dashboard');

    // Area Khusus Administrator (Role: admin)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    });

    // Area Khusus Petugas Pelayanan (Role: petugas)
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    });

    // =========================================================================
    // Modul Data Pemohon (Role-Based Access Control)
    // =========================================================================
    Route::middleware('role:admin')->group(function () {
        Route::get('/pemohon/template', [PemohonController::class, 'downloadTemplate'])->name('pemohon.template');
        Route::post('/pemohon/import', [PemohonController::class, 'import'])->name('pemohon.import');
        Route::get('/pemohon/create', [PemohonController::class, 'create'])->name('pemohon.create');
        Route::post('/pemohon', [PemohonController::class, 'store'])->name('pemohon.store');
        Route::get('/pemohon/{pemohon}/edit', [PemohonController::class, 'edit'])->whereNumber('pemohon')->name('pemohon.edit');
        Route::put('/pemohon/{pemohon}', [PemohonController::class, 'update'])->whereNumber('pemohon')->name('pemohon.update');
        Route::delete('/pemohon/{pemohon}', [PemohonController::class, 'destroy'])->whereNumber('pemohon')->name('pemohon.destroy');
    });

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/pemohon', [PemohonController::class, 'index'])->name('pemohon.index');
        Route::get('/pemohon/{pemohon}', [PemohonController::class, 'show'])->whereNumber('pemohon')->name('pemohon.show');
    });

    // =========================================================================
    // Modul Data Permohonan Paspor (Role-Based Access Control)
    // =========================================================================
    Route::middleware('role:admin')->group(function () {
        Route::get('/permohonan/create', [PermohonanController::class, 'create'])->name('permohonan.create');
        Route::post('/permohonan', [PermohonanController::class, 'store'])->name('permohonan.store');
        Route::get('/permohonan/{permohonan}/edit', [PermohonanController::class, 'edit'])->whereNumber('permohonan')->name('permohonan.edit');
        Route::put('/permohonan/{permohonan}', [PermohonanController::class, 'update'])->whereNumber('permohonan')->name('permohonan.update');
        Route::patch('/permohonan/{permohonan}/status', [PermohonanController::class, 'updateStatus'])->whereNumber('permohonan')->name('permohonan.status.update');
        Route::delete('/permohonan/{permohonan}', [PermohonanController::class, 'destroy'])->whereNumber('permohonan')->name('permohonan.destroy');
    });

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/permohonan', [PermohonanController::class, 'index'])->name('permohonan.index');
        Route::get('/permohonan/{permohonan}', [PermohonanController::class, 'show'])->whereNumber('permohonan')->name('permohonan.show');
    });

    // Rute Konfirmasi Pengambilan Paspor di Loket - Khusus Role: petugas
    Route::middleware('role:petugas')->group(function () {
        Route::patch('/permohonan/{permohonan}/ambil', [PermohonanController::class, 'ambilPaspor'])->whereNumber('permohonan')->name('permohonan.ambil');
    });

    // =========================================================================
    // Modul Data Paspor (Role-Based Access Control)
    // =========================================================================
    Route::middleware('role:admin')->group(function () {
        Route::get('/paspor/create', [PasporController::class, 'create'])->name('paspor.create');
        Route::post('/paspor', [PasporController::class, 'store'])->name('paspor.store');
        Route::get('/paspor/{paspor}/edit', [PasporController::class, 'edit'])->whereNumber('paspor')->name('paspor.edit');
        Route::put('/paspor/{paspor}', [PasporController::class, 'update'])->whereNumber('paspor')->name('paspor.update');
        Route::delete('/paspor/{paspor}', [PasporController::class, 'destroy'])->whereNumber('paspor')->name('paspor.destroy');
    });

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/paspor', [PasporController::class, 'index'])->name('paspor.index');
        Route::get('/paspor/{paspor}', [PasporController::class, 'show'])->whereNumber('paspor')->name('paspor.show');
    });

    // =========================================================================
    // Resi Bukti Pengambilan (Print / PDF)
    // =========================================================================
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/pengambilan/{pengambilan}/cetak', [PengambilanController::class, 'cetakBukti'])->whereNumber('pengambilan')->name('pengambilan.cetak');
    });

    // =========================================================================
    // Modul Riwayat Status & Pengambilan
    // =========================================================================
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    });

    // =========================================================================
    // Modul Laporan Rekapitulasi & Cetak PDF
    // =========================================================================
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    });

    // =========================================================================
    // Modul Manajemen Akun Pengguna (Khusus Admin)
    // =========================================================================
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
