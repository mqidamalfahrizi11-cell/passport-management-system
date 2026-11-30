@extends('layouts.app')

@section('title', 'Edit Data Pemohon - Passport Management System')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <!-- Breadcrumb Navigasi -->
    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem; font-size: 0.82rem; color: var(--color-text-muted);">
        <a href="{{ route('pemohon.index') }}" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">Data Pemohon</a>
        <span>/</span>
        <a href="{{ route('pemohon.show', $pemohon->id) }}" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">{{ $pemohon->nama }}</a>
        <span>/</span>
        <span style="color: var(--color-secondary); font-weight: 600;">Edit Data</span>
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
                    Silakan periksa kembali isian formulir di bawah ini.
                </div>
            </div>
        </div>
    @endif

    <!-- Formulir Edit Pemohon -->
    <div class="card" style="padding: 1.75rem 2rem;">
        <div class="card-header" style="margin-bottom: 1.5rem; padding-bottom: 1rem;">
            <div>
                <h2 class="card-title" style="font-size: 1.15rem;">Edit Data Pemohon: {{ $pemohon->nama }}</h2>
                <p style="font-size: 0.8rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                    Perbarui identitas pemohon. Pastikan NIK tetap sesuai dengan identitas resmi.
                </p>
            </div>
            <span class="code-badge" style="font-size: 0.8rem;">
                ID: #{{ $pemohon->id }}
            </span>
        </div>

        <form action="{{ route('pemohon.update', $pemohon->id) }}" method="POST">
            @csrf
            @method('PUT')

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
                        value="{{ old('nik', $pemohon->nik) }}" 
                        class="form-control @error('nik') is-invalid @enderror" 
                        maxlength="20"
                        required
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
                        <span class="form-helper">NIK tidak boleh digunakan oleh pemohon lain.</span>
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
                        value="{{ old('nama', $pemohon->nama) }}" 
                        class="form-control @error('nama') is-invalid @enderror" 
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
                        value="{{ old('tempat_lahir', $pemohon->tempat_lahir) }}" 
                        class="form-control @error('tempat_lahir') is-invalid @enderror" 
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
                        value="{{ old('tanggal_lahir', $pemohon->tanggal_lahir ? $pemohon->tanggal_lahir->format('Y-m-d') : '') }}" 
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

                <!-- Nomor Telepon -->
                <div class="form-group">
                    <label for="no_telepon" class="form-label">
                        <span>Nomor Telepon / WhatsApp</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="no_telepon" 
                        name="no_telepon" 
                        value="{{ old('no_telepon', $pemohon->no_telepon) }}" 
                        class="form-control @error('no_telepon') is-invalid @enderror" 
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
                    @enderror
                </div>

                <!-- Alamat Lengkap -->
                <div class="form-group form-grid-full">
                    <label for="alamat" class="form-label">
                        <span>Alamat Lengkap</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <textarea 
                        id="alamat" 
                        name="alamat" 
                        rows="3" 
                        class="form-control @error('alamat') is-invalid @enderror" 
                        required
                    >{{ old('alamat', $pemohon->alamat) }}</textarea>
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
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
