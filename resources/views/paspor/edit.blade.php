@extends('layouts.app')

@section('title', 'Edit Data Paspor - Passport Management System')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding-bottom: 2rem;">
    <div style="margin-bottom: 1.25rem;">
        <a href="{{ route('paspor.index') }}" class="btn-detail-action" style="display: inline-flex; align-items: center; gap: 0.35rem; text-decoration: none;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Daftar Paspor
        </a>
    </div>

    <div class="card" style="padding: 1.75rem;">
        <div style="border-bottom: 1px solid #E2E8F0; padding-bottom: 1rem; margin-bottom: 1.5rem;">
            <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin: 0 0 0.25rem 0;">
                Edit Informasi Paspor #{{ $paspor->nomor_paspor }}
            </h1>
            <p style="font-size: 0.82rem; color: var(--color-text-muted); margin: 0;">
                Perbarui nomor register atau masa berlaku buku paspor pemohon.
            </p>
        </div>

        @if($errors->any())
            <div class="alert-banner alert-danger" style="margin-bottom: 1.5rem;">
                <div class="alert-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </div>
                <div class="alert-body">
                    <div class="alert-title">Terdapat Kesalahan Pengisian Form:</div>
                    <ul style="margin: 0.25rem 0 0 1.25rem; padding: 0; font-size: 0.82rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('paspor.update', $paspor->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Informasi Pemohon (Readonly) -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
                <div style="font-size: 0.8rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.5rem;">
                    Identitas Terkait
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; font-size: 0.82rem;">
                    <div>
                        <span style="color: var(--color-text-muted);">Nama Pemohon:</span>
                        <div style="font-weight: 600; color: var(--color-primary);">{{ $paspor->permohonan?->pemohon?->nama ?? '-' }}</div>
                    </div>
                    <div>
                        <span style="color: var(--color-text-muted);">NIK:</span>
                        <div style="font-weight: 600;">{{ $paspor->permohonan?->pemohon?->nik ?? '-' }}</div>
                    </div>
                    <div>
                        <span style="color: var(--color-text-muted);">No. Permohonan:</span>
                        <div><span class="code-badge">{{ $paspor->permohonan?->nomor_permohonan ?? '-' }}</span></div>
                    </div>
                    <div>
                        <span style="color: var(--color-text-muted);">Status Saat Ini:</span>
                        <div><strong style="color: var(--color-accent);">{{ $paspor->permohonan?->status ?? '-' }}</strong></div>
                    </div>
                </div>
            </div>

            <!-- Nomor Paspor -->
            <div style="margin-bottom: 1.25rem;">
                <label for="nomor_paspor" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                    Nomor Buku Paspor <span style="color: #DC2626;">*</span>
                </label>
                <input 
                    type="text" 
                    id="nomor_paspor" 
                    name="nomor_paspor" 
                    value="{{ old('nomor_paspor', $paspor->nomor_paspor) }}" 
                    required 
                    style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem; font-family: monospace; font-weight: 600; letter-spacing: 0.5px;"
                >
            </div>

            <!-- Tanggal Terbit & Masa Berlaku -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.75rem;">
                <div>
                    <label for="tanggal_terbit" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                        Tanggal Terbit <span style="color: #DC2626;">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="tanggal_terbit" 
                        name="tanggal_terbit" 
                        value="{{ old('tanggal_terbit', $paspor->tanggal_terbit?->toDateString()) }}" 
                        required 
                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem;"
                    >
                </div>
                <div>
                    <label for="tanggal_berlaku" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                        Tanggal Berlaku (Hingga) <span style="color: #DC2626;">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="tanggal_berlaku" 
                        name="tanggal_berlaku" 
                        value="{{ old('tanggal_berlaku', $paspor->tanggal_berlaku?->toDateString()) }}" 
                        required 
                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem;"
                    >
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; border-top: 1px solid #E2E8F0; padding-top: 1.25rem;">
                <a href="{{ route('paspor.index') }}" class="btn btn-secondary" style="padding: 0.55rem 1.25rem; font-size: 0.85rem;">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary" style="padding: 0.55rem 1.5rem; font-size: 0.85rem;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
