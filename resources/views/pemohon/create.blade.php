@extends('layouts.app')

@section('title', 'Tambah Data Pemohon - Passport Management System')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <!-- Breadcrumb Navigasi -->
    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem; font-size: 0.82rem; color: var(--color-text-muted);">
        <a href="{{ route('pemohon.index') }}" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">Data Pemohon</a>
        <span>/</span>
        <span style="color: var(--color-secondary); font-weight: 600;">Tambah Pemohon Baru</span>
    </div>

    <!-- Alert Kesalahan Validasi Umum -->
    @if ($errors->any())
        <div class="alert-banner alert-danger" role="alert">
            <div class="alert-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <div class="alert-body">
                <div class="alert-title">Terdapat kesalahan pengisian formulir!</div>
                <div style="font-size: 0.8rem; margin-top: 0.25rem;">
                    Silakan periksa kembali kolom isian yang bertanda merah di bawah.
                </div>
            </div>
        </div>
    @endif

    <!-- Formulir Tambah Pemohon -->
    <div class="card" style="padding: 1.75rem 2rem;">
        <div class="card-header" style="margin-bottom: 1.5rem; padding-bottom: 1rem;">
            <div>
                <h2 class="card-title" style="font-size: 1.15rem;">Formulir Tambah Data Pemohon</h2>
                <p style="font-size: 0.8rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                    Masukkan data lengkap pemohon paspor sesuai dengan kartu identitas KTP yang sah.
                </p>
            </div>
            <span class="trend-badge trend-info" style="padding: 0.3rem 0.7rem; font-size: 0.74rem;">
                Role: Administrator
            </span>
        </div>

        <form action="{{ route('pemohon.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <!-- NIK (Nomor Induk Kependudukan) -->
                <div class="form-group">
                    <label for="nik" class="form-label">
                        <span>Nomor Induk Kependudukan (NIK)</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nik" 
                        name="nik" 
                        value="{{ old('nik') }}" 
                        class="form-control @error('nik') is-invalid @enderror" 
                        placeholder="Contoh: 3171012304950001" 
                        maxlength="20"
                        required
                        autofocus
                    >
                    @error('nik')
                        <div class="form-feedback-error">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @else
                        <span class="form-helper">Wajib 16 digit angka, bersifat unik dan tidak boleh duplikat.</span>
                    @enderror
                </div>

                <!-- Nama Lengkap Sesuai KTP -->
                <div class="form-group">
                    <label for="nama" class="form-label">
                        <span>Nama Lengkap Pemohon</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        value="{{ old('nama') }}" 
                        class="form-control @error('nama') is-invalid @enderror" 
                        placeholder="Nama lengkap sesuai KTP / Akta Kelahiran" 
                        maxlength="150"
                        required
                    >
                    @error('nama')
                        <div class="form-feedback-error">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Tempat Lahir -->
                <div class="form-group">
                    <label for="tempat_lahir" class="form-label">
                        <span>Tempat Lahir</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="tempat_lahir" 
                        name="tempat_lahir" 
                        value="{{ old('tempat_lahir') }}" 
                        class="form-control @error('tempat_lahir') is-invalid @enderror" 
                        placeholder="Kota / Kabupaten tempat lahir" 
                        maxlength="100"
                        required
                    >
                    @error('tempat_lahir')
                        <div class="form-feedback-error">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Tanggal Lahir -->
                <div class="form-group">
                    <label for="tanggal_lahir" class="form-label">
                        <span>Tanggal Lahir</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="tanggal_lahir" 
                        name="tanggal_lahir" 
                        value="{{ old('tanggal_lahir') }}" 
                        class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                        required
                    >
                    @error('tanggal_lahir')
                        <div class="form-feedback-error">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Nomor Telepon / HP -->
                <div class="form-group">
                    <label for="no_telepon" class="form-label">
                        <span>Nomor Telepon / WhatsApp</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="no_telepon" 
                        name="no_telepon" 
                        value="{{ old('no_telepon') }}" 
                        class="form-control @error('no_telepon') is-invalid @enderror" 
                        placeholder="Contoh: 081234567890" 
                        maxlength="25"
                        required
                    >
                    @error('no_telepon')
                        <div class="form-feedback-error">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @else
                        <span class="form-helper">Digunakan untuk notifikasi status paspor via SMS/WA.</span>
                    @enderror
                </div>

                <!-- Alamat Lengkap Sesuai Domisili -->
                <div class="form-group form-grid-full">
                    <label for="alamat" class="form-label">
                        <span>Alamat Lengkap (KTP / Domisili)</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <textarea 
                        id="alamat" 
                        name="alamat" 
                        rows="3" 
                        class="form-control @error('alamat') is-invalid @enderror" 
                        placeholder="Tuliskan nama jalan, RT/RW, kelurahan, kecamatan, kota/kabupaten, dan kode pos..."
                        required
                    >{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="form-feedback-error">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Tombol Aksi Formulir -->
            <div class="form-actions-bar">
                <a href="{{ route('pemohon.index') }}" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    <span>Simpan Data Pemohon</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
