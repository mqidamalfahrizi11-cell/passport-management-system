<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Passport Management System')</title>

    <!-- Google Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS Terpisah -->
    <link rel="stylesheet" href="{{ asset('css/app-layout.css') }}">

    @stack('styles')
</head>
<body>
    @include('partials.splash-screen')
    <div class="app-wrapper">
        <!-- Sidebar Navigasi Kiri -->
        @include('layouts.sidebar')

        <!-- Kontainer Konten Utama -->
        <div class="app-main">
            <!-- Header Aplikasi -->
            @include('layouts.header')

            <!-- Area Konten Utama -->
            <main class="app-content">
                @yield('content')
            </main>

            <!-- Footer Aplikasi -->
            <footer class="app-footer">
                <span>&copy; {{ date('Y') }} Passport Management System. Seluruh hak cipta dilindungi.</span>
                <span>Versi 1.0 (Tahap 1)</span>
            </footer>
        </div>
    </div>

    <!-- Script Interaktif Ringan (Responsive Sidebar) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('appSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                sidebar.classList.add('show');
                backdrop.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
                document.body.style.overflow = '';
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (sidebar.classList.contains('show')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', closeSidebar);
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }

            // Close on escape key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                    closeSidebar();
                }
            });

            // Pencegahan klik ganda pada navigasi sidebar dan link penting
            document.querySelectorAll('.sidebar-nav a, .nav-link, .btn-action, .btn').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    if (this.dataset.clicked === 'true') {
                        e.preventDefault();
                        return false;
                    }
                    this.dataset.clicked = 'true';
                    setTimeout(() => { delete this.dataset.clicked; }, 1200);
                });
            });

            // Pencegahan submit ganda pada form transaksi
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (form.dataset.submitting === 'true') {
                    e.preventDefault();
                    return false;
                }
                form.dataset.submitting = 'true';
                const submitBtns = form.querySelectorAll('button[type="submit"], input[type="submit"]');
                setTimeout(function() {
                    submitBtns.forEach(btn => {
                        btn.disabled = true;
                        btn.style.opacity = '0.6';
                        btn.style.cursor = 'not-allowed';
                    });
                }, 50);
            }, true);
        });
    </script>

    @stack('scripts')
</body>
</html>

