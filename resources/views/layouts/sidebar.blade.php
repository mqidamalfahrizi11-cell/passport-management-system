@php
    $currentRole = auth()->check() ? auth()->user()->role : null;
    $dashboardUrl = $currentRole === 'admin' 
        ? route('admin.dashboard') 
        : ($currentRole === 'petugas' ? route('petugas.dashboard') : url('/'));
    
    // Logika penentuan status aktif menu yang presisi
    $isDashboardActive = request()->routeIs('admin.dashboard') || request()->routeIs('petugas.dashboard') || request()->routeIs('dashboard');
    $isPemohonActive = request()->routeIs('pemohon.*') || request()->is('pemohon*');
    
    // Loket Pengambilan aktif khusus jika membuka rute permohonan dengan filter status 'Siap diambil'
    $isPengambilanActive = (request()->routeIs('permohonan.*') || request()->is('permohonan*')) && request('status') === 'Siap diambil';
    
    // Data Permohonan aktif jika membuka rute permohonan TETAPI BUKAN filter Loket Pengambilan ('Siap diambil')
    $isPermohonanActive = (request()->routeIs('permohonan.*') || request()->is('permohonan*')) && !$isPengambilanActive;

    $isPasporActive = request()->routeIs('paspor.*') || request()->is('paspor*');
    $isRiwayatActive = request()->routeIs('riwayat.*') || request()->is('riwayat*');
    $isLaporanActive = request()->routeIs('laporan.*') || request()->is('laporan*');
    $isUsersActive = request()->routeIs('users.*') || request()->is('users*');
@endphp
<aside class="app-sidebar" id="appSidebar">
    <!-- Brand / Logo Header -->
    <div class="sidebar-header">
        <a href="{{ $dashboardUrl }}" class="brand-link">
            <div class="brand-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                    <path d="M7 15h.01"></path>
                    <path d="M11 15h2"></path>
                </svg>
            </div>
            <div class="brand-text">
                <span class="brand-title">PASSPORT MS</span>
                <span class="brand-subtitle">Sistem Paspor Modern</span>
            </div>
        </a>
        <button type="button" class="btn-sidebar-close" id="sidebarCloseBtn" aria-label="Tutup Menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <div class="nav-section-title">Menu Utama</div>
        <ul class="nav-list">
            <!-- 1. Dashboard -->
            <li class="nav-item">
                <a href="{{ $dashboardUrl }}" class="nav-link {{ $isDashboardActive ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                    </span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <div class="nav-section-title">Pelayanan Paspor</div>

            <!-- 2. Data Pemohon -->
            <li class="nav-item">
                <a href="{{ route('pemohon.index') }}" class="nav-link {{ $isPemohonActive ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                    <span class="nav-text">Data Pemohon</span>
                </a>
            </li>

            <!-- 3. Data Permohonan -->
            <li class="nav-item">
                <a href="{{ route('permohonan.index') }}" class="nav-link {{ $isPermohonanActive ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </span>
                    <span class="nav-text">Data Permohonan</span>
                </a>
            </li>

            <!-- 4. Data Paspor -->
            <li class="nav-item">
                <a href="{{ route('paspor.index') }}" class="nav-link {{ $isPasporActive ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <circle cx="12" cy="11" r="3"></circle>
                            <line x1="7" y1="17" x2="17" y2="17"></line>
                        </svg>
                    </span>
                    <span class="nav-text">Data Paspor</span>
                </a>
            </li>

            <!-- 5. Loket Pengambilan Paspor -->
            <li class="nav-item">
                <a href="{{ route('permohonan.index', ['status' => 'Siap diambil']) }}" class="nav-link {{ $isPengambilanActive ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </span>
                    <span class="nav-text">Loket Pengambilan</span>
                </a>
            </li>

            <!-- 6. Riwayat Status & Pengambilan -->
            <li class="nav-item">
                <a href="{{ route('riwayat.index') }}" class="nav-link {{ $isRiwayatActive ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </span>
                    <span class="nav-text">Riwayat Aktivitas</span>
                </a>
            </li>

            <!-- 7. Laporan Rekapitulasi -->
            <li class="nav-item">
                <a href="{{ route('laporan.index') }}" class="nav-link {{ $isLaporanActive ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                    </span>
                    <span class="nav-text">Laporan Paspor</span>
                </a>
            </li>

            <!-- Menu Khusus Administrator -->
            @if(auth()->check() && auth()->user()->isAdmin())
            <div class="nav-section-title">Administrasi</div>

            <!-- 8. Manajemen Akun Pegawai -->
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ $isUsersActive ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <span class="nav-text">Manajemen Akun</span>
                </a>
            </li>
            @endif
        </ul>
    </nav>

    <!-- 9. Keluar (Sidebar Footer) -->
    <div class="sidebar-footer">
        <ul class="nav-list">
            <li class="nav-item">
                <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" class="nav-link nav-link-logout" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </span>
                    <span class="nav-text">Keluar</span>
                </a>
            </li>
        </ul>
    </div>
</aside>

<!-- Mobile Overlay Backdrop -->
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
