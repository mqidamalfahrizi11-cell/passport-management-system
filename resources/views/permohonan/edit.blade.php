@extends('layouts.app')

@section('title', 'Edit Permohonan: ' . $permohonan->nomor_permohonan . ' - Passport Management System')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <!-- Breadcrumb Navigasi -->
    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem; font-size: 0.82rem; color: var(--color-text-muted);">
        <a href="{{ route('permohonan.index') }}" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">Data Permohonan</a>
        <span>/</span>
        <a href="{{ route('permohonan.show', $permohonan->id) }}" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">{{ $permohonan->nomor_permohonan }}</a>
        <span>/</span>
        <span style="color: var(--color-secondary); font-weight: 600;">Edit Permohonan</span>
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

    <!-- Formulir Edit Permohonan -->
    <div class="card" style="padding: 1.75rem 2rem;">
        <div class="card-header" style="margin-bottom: 1.5rem; padding-bottom: 1rem;">
            <div>
                <h2 class="card-title" style="font-size: 1.15rem;">Edit Berkas Permohonan: {{ $permohonan->nomor_permohonan }}</h2>
                <p style="font-size: 0.8rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                    Perbarui data permohonan dan status pengerjaan paspor.
                </p>
            </div>
            <span class="code-badge" style="font-size: 0.8rem;">
                ID: #{{ $permohonan->id }}
            </span>
        </div>

        <form action="{{ route('permohonan.update', $permohonan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Pemilihan Pemohon -->
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="pemohon_search_input" class="form-label">
                    <span>Pemohon Terdaftar (Cari Berdasarkan NIK atau Nama)</span>
                    <span class="required-indicator">*</span>
                </label>
                
                <div style="position: relative; margin-bottom: 0.5rem;">
                    <span class="search-box-icon" style="left: 0.85rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input 
                        type="text" 
                        id="pemohon_search_input" 
                        class="form-control" 
                        style="padding-left: 2.4rem;" 
                        placeholder="Ketik NIK atau nama untuk memfilter daftar..."
                        autocomplete="off"
                        oninput="filterPemohonOptions(this.value)"
                    >
                </div>

                <select 
                    id="pemohon_id" 
                    name="pemohon_id" 
                    class="form-control @error('pemohon_id') is-invalid @enderror" 
                    required
                    size="4"
                    style="height: auto; max-height: 160px;"
                    onchange="updatePemohonPreview()"
                >
                    @foreach($pemohons as $pemohon)
                        <option 
                            value="{{ $pemohon->id }}"
                            data-nik="{{ $pemohon->nik }}"
                            data-nama="{{ $pemohon->nama }}"
                            data-tempat="{{ $pemohon->tempat_lahir }}"
                            data-tanggal="{{ \Carbon\Carbon::parse($pemohon->tanggal_lahir)->translatedFormat('d F Y') }}"
                            data-telepon="{{ $pemohon->no_telepon }}"
                            {{ old('pemohon_id', $permohonan->pemohon_id) == $pemohon->id ? 'selected' : '' }}
                        >
                            {{ $pemohon->nik }} — {{ $pemohon->nama }} ({{ $pemohon->no_telepon }})
                        </option>
                    @endforeach
                </select>

                <!-- Kotak Informasi Pemohon Terpilih -->
                <div id="pemohon_preview_box" style="margin-top: 0.85rem; padding: 1rem 1.25rem; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: var(--radius-md); border-left: 4px solid var(--color-accent);">
                    <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--color-accent); margin-bottom: 0.5rem;">
                        Pemohon Terpilih:
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem; font-size: 0.84rem;">
                        <div>
                            <span style="color: var(--color-text-muted); font-size: 0.74rem; display: block;">NIK Pemohon</span>
                            <strong id="preview_nik" class="code-badge" style="font-size: 0.82rem;">{{ $permohonan->pemohon->nik ?? '-' }}</strong>
                        </div>
                        <div>
                            <span style="color: var(--color-text-muted); font-size: 0.74rem; display: block;">Nama Lengkap</span>
                            <strong id="preview_nama" style="color: var(--color-primary);">{{ $permohonan->pemohon->nama ?? '-' }}</strong>
                        </div>
                        <div>
                            <span style="color: var(--color-text-muted); font-size: 0.74rem; display: block;">Tempat & Tanggal Lahir</span>
                            <span id="preview_ttl" style="color: var(--color-secondary); font-weight: 500;">
                                {{ $permohonan->pemohon ? $permohonan->pemohon->tempat_lahir . ', ' . \Carbon\Carbon::parse($permohonan->pemohon->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                            </span>
                        </div>
                        <div>
                            <span style="color: var(--color-text-muted); font-size: 0.74rem; display: block;">Nomor Telepon</span>
                            <span id="preview_telepon" style="color: var(--color-secondary); font-weight: 500;">{{ $permohonan->pemohon->no_telepon ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-grid">
                <!-- Nomor Permohonan -->
                <div class="form-group">
                    <label for="nomor_permohonan" class="form-label">
                        <span>Nomor Permohonan (Unik)</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nomor_permohonan" 
                        name="nomor_permohonan" 
                        value="{{ old('nomor_permohonan', $permohonan->nomor_permohonan) }}" 
                        class="form-control @error('nomor_permohonan') is-invalid @enderror" 
                        maxlength="50"
                        required
                    >
                    @error('nomor_permohonan')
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

                <!-- Tanggal Permohonan -->
                <div class="form-group">
                    <label for="tanggal_permohonan" class="form-label">
                        <span>Tanggal Permohonan</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="tanggal_permohonan" 
                        name="tanggal_permohonan" 
                        value="{{ old('tanggal_permohonan', $permohonan->tanggal_permohonan ? $permohonan->tanggal_permohonan->format('Y-m-d') : '') }}" 
                        class="form-control @error('tanggal_permohonan') is-invalid @enderror" 
                        required
                    >
                    @error('tanggal_permohonan')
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

                <!-- Status Permohonan -->
                <div class="form-group form-grid-full">
                    <label for="status" class="form-label">
                        <span>Status Permohonan Paspor</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <select 
                        id="status" 
                        name="status" 
                        class="form-control @error('status') is-invalid @enderror" 
                        required
                    >
                        <option value="Menunggu proses" {{ old('status', $permohonan->status) === 'Menunggu proses' ? 'selected' : '' }}>
                            Menunggu proses
                        </option>
                        <option value="Siap diambil" {{ old('status', $permohonan->status) === 'Siap diambil' ? 'selected' : '' }}>
                            Siap diambil
                        </option>
                        <option value="Sudah diambil" {{ old('status', $permohonan->status) === 'Sudah diambil' ? 'selected' : '' }}>
                            Sudah diambil
                        </option>
                    </select>
                    @error('status')
                        <div class="form-feedback-error">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @else
                        <div style="font-size: 0.75rem; color: var(--color-accent); margin-top: 0.35rem; display: flex; align-items: center; gap: 0.35rem;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            <span>Setiap perubahan status akan otomatis dicatat ke riwayat status beserta nama petugas dan waktu perubahan.</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Tombol Aksi Formulir -->
            <div class="form-actions-bar">
                <a href="{{ route('permohonan.index') }}" class="btn btn-secondary">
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

<script>
    function filterPemohonOptions(query) {
        const select = document.getElementById('pemohon_id');
        const term = query.toLowerCase();
        const options = select.options;

        for (let i = 0; i < options.length; i++) {
            const text = options[i].text.toLowerCase();
            if (text.includes(term)) {
                options[i].style.display = '';
            } else {
                options[i].style.display = 'none';
            }
        }
    }

    function updatePemohonPreview() {
        const select = document.getElementById('pemohon_id');
        const selected = select.options[select.selectedIndex];
        const previewBox = document.getElementById('pemohon_preview_box');

        if (selected && selected.value) {
            document.getElementById('preview_nik').textContent = selected.getAttribute('data-nik') || '-';
            document.getElementById('preview_nama').textContent = selected.getAttribute('data-nama') || '-';
            document.getElementById('preview_ttl').textContent = (selected.getAttribute('data-tempat') || '-') + ', ' + (selected.getAttribute('data-tanggal') || '-');
            document.getElementById('preview_telepon').textContent = selected.getAttribute('data-telepon') || '-';
            previewBox.style.display = 'block';
        }
    }
</script>
@endsection
