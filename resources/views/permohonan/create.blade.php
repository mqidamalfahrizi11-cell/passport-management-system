@extends('layouts.app')

@section('title', 'Tambah Permohonan Paspor - Passport Management System')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <!-- Breadcrumb Navigasi -->
    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem; font-size: 0.82rem; color: var(--color-text-muted);">
        <a href="{{ route('permohonan.index') }}" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">Data Permohonan</a>
        <span>/</span>
        <span style="color: var(--color-secondary); font-weight: 600;">Tambah Permohonan Baru</span>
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
                    Silakan periksa kembali kolom formulir yang bertanda merah di bawah.
                </div>
            </div>
        </div>
    @endif

    <!-- Formulir Tambah Permohonan -->
    <div class="card" style="padding: 1.75rem 2rem;">
        <div class="card-header" style="margin-bottom: 1.5rem; padding-bottom: 1rem;">
            <div>
                <h2 class="card-title" style="font-size: 1.15rem;">Formulir Pengajuan Permohonan Paspor</h2>
                <p style="font-size: 0.8rem; color: var(--color-text-muted); margin-top: 0.2rem;">
                    Pilih pemohon dari data master dan tentukan nomor permohonan paspor yang diajukan.
                </p>
            </div>
            <span class="trend-badge trend-info" style="padding: 0.3rem 0.7rem; font-size: 0.74rem;">
                Role: Administrator
            </span>
        </div>

        <form action="{{ route('permohonan.store') }}" method="POST">
            @csrf

            <!-- 1. Pemilihan Pemohon dengan Dropdown & Live Preview Info NIK + Nama -->
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="pemohon_search_input" class="form-label">
                    <span>Pilih Pemohon (Cari Berdasarkan NIK atau Nama)</span>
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
                        placeholder="Ketik NIK atau nama untuk memfilter daftar di bawah..."
                        autocomplete="off"
                        oninput="filterPemohonOptions(this.value)"
                    >
                </div>

                <select 
                    id="pemohon_id" 
                    name="pemohon_id" 
                    class="form-control @error('pemohon_id') is-invalid @enderror" 
                    required
                    size="5"
                    style="height: auto; max-height: 180px;"
                    onchange="updatePemohonPreview()"
                >
                    <option value="" disabled {{ old('pemohon_id') ? '' : 'selected' }}>-- Klik salah satu pemohon di bawah ini --</option>
                    @foreach($pemohons as $pemohon)
                        <option 
                            value="{{ $pemohon->id }}"
                            data-nik="{{ $pemohon->nik }}"
                            data-nama="{{ $pemohon->nama }}"
                            data-tempat="{{ $pemohon->tempat_lahir }}"
                            data-tanggal="{{ \Carbon\Carbon::parse($pemohon->tanggal_lahir)->translatedFormat('d F Y') }}"
                            data-telepon="{{ $pemohon->no_telepon }}"
                            data-alamat="{{ $pemohon->alamat }}"
                            {{ old('pemohon_id') == $pemohon->id ? 'selected' : '' }}
                        >
                            {{ $pemohon->nik }} — {{ $pemohon->nama }} ({{ $pemohon->no_telepon }})
                        </option>
                    @endforeach
                </select>

                @error('pemohon_id')
                    <div class="form-feedback-error">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                <!-- Kotak Informasi Pemohon Terpilih -->
                <div id="pemohon_preview_box" style="display: none; margin-top: 0.85rem; padding: 1rem 1.25rem; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: var(--radius-md); border-left: 4px solid var(--color-accent);">
                    <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--color-accent); margin-bottom: 0.5rem;">
                        Pemohon Terpilih:
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem; font-size: 0.84rem;">
                        <div>
                            <span style="color: var(--color-text-muted); font-size: 0.74rem; display: block;">NIK Pemohon</span>
                            <strong id="preview_nik" class="code-badge" style="font-size: 0.82rem;">-</strong>
                        </div>
                        <div>
                            <span style="color: var(--color-text-muted); font-size: 0.74rem; display: block;">Nama Lengkap</span>
                            <strong id="preview_nama" style="color: var(--color-primary);">-</strong>
                        </div>
                        <div>
                            <span style="color: var(--color-text-muted); font-size: 0.74rem; display: block;">Tempat & Tanggal Lahir</span>
                            <span id="preview_ttl" style="color: var(--color-secondary); font-weight: 500;">-</span>
                        </div>
                        <div>
                            <span style="color: var(--color-text-muted); font-size: 0.74rem; display: block;">Nomor Telepon</span>
                            <span id="preview_telepon" style="color: var(--color-secondary); font-weight: 500;">-</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-grid">
                <!-- 2. Nomor Permohonan Unik -->
                <div class="form-group">
                    <label for="nomor_permohonan" class="form-label">
                        <span>Nomor Permohonan (Unik)</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nomor_permohonan" 
                        name="nomor_permohonan" 
                        value="{{ old('nomor_permohonan', $suggestedNumber) }}" 
                        class="form-control @error('nomor_permohonan') is-invalid @enderror" 
                        placeholder="Contoh: REQ-20261125-0001" 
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
                    @else
                        <span class="form-helper">Disarankan menggunakan format REQ-YYYYMMDD-XXXX.</span>
                    @enderror
                </div>

                <!-- 3. Tanggal Permohonan -->
                <div class="form-group">
                    <label for="tanggal_permohonan" class="form-label">
                        <span>Tanggal Permohonan</span>
                        <span class="required-indicator">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="tanggal_permohonan" 
                        name="tanggal_permohonan" 
                        value="{{ old('tanggal_permohonan', date('Y-m-d')) }}" 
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

                <!-- 4. Status Awal Otomatis (Readonly Info) -->
                <div class="form-group">
                    <label class="form-label">
                        <span>Status Awal Berkas</span>
                    </label>
                    <div style="padding: 0.65rem 0.95rem; background-color: #FFFBEB; border: 1px solid #FCD34D; border-radius: var(--radius-md); display: flex; align-items: center; gap: 0.5rem;">
                        <span class="status-badge status-process">Menunggu proses</span>
                        <span style="font-size: 0.76rem; color: #92400E;">(Ditetapkan otomatis saat pembuatan)</span>
                    </div>
                </div>

                <!-- 5. Petugas Pendaftar (Readonly Info) -->
                <div class="form-group">
                    <label class="form-label">
                        <span>Petugas Pembuat (dibuat_oleh)</span>
                    </label>
                    <div style="padding: 0.65rem 0.95rem; background-color: #F8FAFC; border: 1px solid var(--color-border); border-radius: var(--radius-md); font-size: 0.84rem; color: var(--color-secondary); display: flex; align-items: center; gap: 0.45rem;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <strong>{{ auth()->user()->nama }}</strong>
                        <span class="code-badge" style="font-size: 0.72rem;">{{ auth()->user()->id_pegawai }}</span>
                    </div>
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
                    <span>Simpan Permohonan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Live Search Filter untuk Dropdown Pemohon
    function filterPemohonOptions(query) {
        const select = document.getElementById('pemohon_id');
        const term = query.toLowerCase();
        const options = select.options;

        for (let i = 1; i < options.length; i++) {
            const text = options[i].text.toLowerCase();
            if (text.includes(term)) {
                options[i].style.display = '';
            } else {
                options[i].style.display = 'none';
            }
        }
    }

    // Tampilkan Informasi NIK dan Nama Pemohon yang Dipilih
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
        } else {
            previewBox.style.display = 'none';
        }
    }

    // Inisialisasi preview saat load (jika ada old value)
    document.addEventListener('DOMContentLoaded', function() {
        updatePemohonPreview();
    });
</script>
@endsection
