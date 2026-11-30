<header class="app-header">
    <div class="header-left">
        <!-- Mobile Sidebar Toggle -->
        <button type="button" class="btn-sidebar-toggle" id="sidebarToggleBtn" aria-label="Buka Menu Navigasi">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>

        @php
            $headerDashboardUrl = auth()->check() && auth()->user()->role === 'admin'
                ? route('admin.dashboard')
                : (auth()->check() && auth()->user()->role === 'petugas' ? route('petugas.dashboard') : url('/'));
        @endphp

        <!-- Header Brand Logo (Tampil proporsional di area mobile / responsif) -->
        <a href="{{ $headerDashboardUrl }}" class="header-brand-logo">
            <div class="header-brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                    <path d="M7 15h.01"></path>
                    <path d="M11 15h2"></path>
                </svg>
            </div>
            <span class="header-brand-title">PASSPORT MS</span>
        </a>

        <!-- Header Page Titles (Desktop View) -->
        <div class="header-titles">
            <h1 class="header-page-title">@yield('page_title', 'Dashboard')</h1>
            <span class="header-page-subtitle">@yield('page_subtitle', 'Sistem Pengelolaan Paspor Terpadu')</span>
        </div>
    </div>

    <div class="header-right">
        <!-- Tanggal Hari Ini -->
        <div class="header-badge-date">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <span>{{ date('d M Y') }}</span>
        </div>

        <!-- Profil Pengguna -->
        <div class="header-user">
            <div class="user-avatar" title="{{ auth()->user()->nama ?? 'Administrator' }}">
                {{ strtoupper(substr(auth()->user()->nama ?? 'AD', 0, 2)) }}
            </div>
            <div class="user-info">
                <span class="user-name">{{ auth()->user()->nama ?? 'Administrator' }}</span>
                <span class="user-role">{{ (auth()->user()->role ?? 'admin') === 'admin' ? 'Administrator' : 'Petugas Pelayanan' }}</span>
            </div>
        </div>
    </div>
</header>
