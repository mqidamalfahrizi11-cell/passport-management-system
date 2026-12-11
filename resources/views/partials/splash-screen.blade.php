{{-- Splash Screen (tampil sekali per sesi browser) --}}
<div id="pmsSplashScreen" class="splash-screen-overlay" role="status" aria-live="polite" aria-label="Memuat Passport Management System">
    <div class="splash-screen-content">
        <div class="splash-logo-wrapper">
            <img
                src="{{ asset('Image/' . rawurlencode('Logo Ditjen Imigrasi.png')) }}"
                alt="Logo Direktorat Jenderal Imigrasi"
                class="splash-logo"
                onerror="this.style.display='none'"
            >
        </div>
        <h1 class="splash-title">PASSPORT MANAGEMENT SYSTEM</h1>
        <p class="splash-subtitle">Sistem Informasi Pengelolaan Pengambilan Paspor</p>
    </div>
</div>

<script>
    (function () {
        var splash = document.getElementById('pmsSplashScreen');
        if (!splash) {
            return;
        }

        var alreadyShown = false;
        try {
            alreadyShown = window.sessionStorage.getItem('pms_splash_shown') === '1';
        } catch (e) {
            alreadyShown = false;
        }

        if (alreadyShown) {
            splash.style.display = 'none';
            return;
        }

        try {
            window.sessionStorage.setItem('pms_splash_shown', '1');
        } catch (e) {
            // Abaikan jika sessionStorage tidak tersedia
        }

        splash.style.display = 'flex';

        var hideSplash = function () {
            if (!splash || splash.dataset.hiding === '1') {
                return;
            }
            splash.dataset.hiding = '1';
            splash.classList.add('is-fading-out');

            window.setTimeout(function () {
                splash.style.display = 'none';
            }, 600);
        };

        window.setTimeout(hideSplash, 2000);
    })();
</script>
