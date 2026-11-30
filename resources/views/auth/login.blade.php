<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - Passport Management System</title>

    <!-- Google Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/app-layout.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Brand & Welcome Header -->
            <div class="auth-header">
                <div class="auth-brand-badge">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                        <path d="M7 15h.01"></path>
                        <path d="M11 15h2"></path>
                    </svg>
                </div>
                <h1 class="auth-title">Passport MS</h1>
                <p class="auth-subtitle">Sistem Manajemen & Pelayanan Paspor Terpadu</p>
            </div>

            <!-- Flash Status Message (e.g. after Logout) -->
            @if(session('status'))
                <div class="auth-alert auth-alert-success">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- General Error Banner -->
            @if($errors->any() && !$errors->has('id_pegawai') && !$errors->has('password'))
                <div class="auth-alert auth-alert-danger">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login') }}" method="POST" class="auth-form" autocomplete="off">
                @csrf

                <!-- Input ID Pegawai -->
                <div class="form-group">
                    <label for="id_pegawai" class="form-label">ID Pegawai</label>
                    <div class="input-container">
                        <span class="input-icon-left">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                <circle cx="9" cy="10" r="2"></circle>
                                <line x1="15" y1="8" x2="17" y2="8"></line>
                                <line x1="15" y1="12" x2="17" y2="12"></line>
                                <line x1="7" y1="16" x2="17" y2="16"></line>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="id_pegawai"
                            name="id_pegawai"
                            value="{{ old('id_pegawai') }}"
                            class="form-control-auth @error('id_pegawai') is-invalid @enderror"
                            placeholder="Contoh: ADM001"
                            autocomplete="off"
                            spellcheck="false"
                            required
                            autofocus
                        >
                    </div>
                    @error('id_pegawai')
                        <span class="form-error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Input Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-container">
                        <span class="input-icon-left">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            class="form-control-auth @error('password') is-invalid @enderror"
                            placeholder="Masukkan password Anda"
                            required
                        >
                        <button type="button" class="btn-toggle-visibility" id="btnTogglePassword" aria-label="Lihat password">
                            <svg id="eyeIconOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg id="eyeIconClosed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="form-error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Opsi: Ingat Saya -->
                <div class="auth-options">
                    <label class="custom-checkbox">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn-auth-submit">
                    <span>Masuk ke Sistem</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <!-- Informasi Akun Demo -->
            <div class="auth-hint-box">
                <div class="auth-hint-title">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>Informasi Akun Demo:</span>
                </div>
                <div class="auth-hint-item">
                    <strong>Admin:</strong> ID <code>ADM001</code> | Password <code>Admin12345!</code>
                </div>
                <div class="auth-hint-item">
                    <strong>Petugas:</strong> ID <code>PET001</code> | Password <code>Petugas123!</code>
                </div>
                <div class="auth-hint-role">
                    Role: Administrator dan Petugas Pelayanan.
                </div>
            </div>
        </div>

        <div class="auth-footer">
            &copy; {{ date('Y') }} Passport Management System. Seluruh hak cipta dilindungi.
        </div>
    </div>

    <!-- Toggle Show/Hide Password Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnToggle = document.getElementById('btnTogglePassword');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeIconOpen');
            const eyeClosed = document.getElementById('eyeIconClosed');

            if (btnToggle && passwordInput) {
                btnToggle.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeOpen.style.display = isPassword ? 'none' : 'block';
                    eyeClosed.style.display = isPassword ? 'block' : 'none';
                });
            }
        });
    </script>
</body>
</html>
