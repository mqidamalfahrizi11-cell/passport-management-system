@extends('layouts.app')

@section('title', 'Edit Akun Pegawai - Passport Management System')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding-bottom: 2rem;">
    <div style="margin-bottom: 1.25rem;">
        <a href="{{ route('users.index') }}" class="btn-detail-action" style="display: inline-flex; align-items: center; gap: 0.35rem; text-decoration: none;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Daftar Akun
        </a>
    </div>

    <div class="card" style="padding: 1.75rem;">
        <div style="border-bottom: 1px solid #E2E8F0; padding-bottom: 1rem; margin-bottom: 1.5rem;">
            <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary); margin: 0 0 0.25rem 0;">
                Edit Akun Pegawai: {{ $user->nama }}
            </h1>
            <p style="font-size: 0.82rem; color: var(--color-text-muted); margin: 0;">
                Perbarui identitas, role akses, ubah password, atau aktifkan/nonaktifkan akun.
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

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                <div>
                    <label for="id_pegawai" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                        ID Pegawai <span style="color: #DC2626;">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="id_pegawai" 
                        name="id_pegawai" 
                        value="{{ old('id_pegawai', $user->id_pegawai) }}" 
                        required 
                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem;"
                    >
                </div>

                <div>
                    <label for="nama" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                        Nama Lengkap <span style="color: #DC2626;">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        value="{{ old('nama', $user->nama) }}" 
                        required 
                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem;"
                    >
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                <div>
                    <label for="username" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                        Username <span style="color: #DC2626;">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        value="{{ old('username', $user->username) }}" 
                        required 
                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem;"
                    >
                </div>

                <div>
                    <label for="password" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                        Ubah Password <span style="font-weight: 400; color: var(--color-text-muted);">(Kosongkan bila tidak diubah)</span>
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Minimal 6 karakter baru" 
                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem;"
                    >
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.75rem;">
                <div>
                    <label for="role" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                        Hak Akses (Role) <span style="color: #DC2626;">*</span>
                    </label>
                    <select name="role" id="role" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem;">
                        <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas Pelayanan Loket</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <div>
                    <label for="is_active" style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--color-primary); margin-bottom: 0.4rem;">
                        Status Akun <span style="color: #DC2626;">*</span>
                    </label>
                    <select name="is_active" id="is_active" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.85rem;">
                        <option value="1" {{ old('is_active', $user->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif (Dapat Login)</option>
                        <option value="0" {{ old('is_active', $user->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Nonaktif (Diblokir)</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; border-top: 1px solid #E2E8F0; padding-top: 1.25rem;">
                <a href="{{ route('users.index') }}" class="btn btn-secondary" style="padding: 0.55rem 1.25rem; font-size: 0.85rem;">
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
