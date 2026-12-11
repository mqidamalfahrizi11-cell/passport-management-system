<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SplashScreenTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_contains_splash_screen_with_expected_logo_and_text(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('id="pmsSplashScreen"', false)
            ->assertSee('Logo%20Ditjen%20Imigrasi.png', false)
            ->assertSee('PASSPORT MANAGEMENT SYSTEM')
            ->assertSee('Sistem Informasi Pengelolaan Pengambilan Paspor')
            ->assertSee('pms_splash_shown', false);
    }

    public function test_admin_login_navigation_and_logout_work_without_interference(): void
    {
        $admin = User::create([
            'id_pegawai' => 'ADM001',
            'nama' => 'Administrator',
            'username' => 'admin_test',
            'password' => Hash::make('Admin12345!'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Login sebagai Admin
        $this->post('/login', [
            'id_pegawai' => $admin->id_pegawai,
            'password' => 'Admin12345!',
        ])->assertRedirect(route('admin.dashboard'));

        // Buka Dashboard Admin & berpindah halaman ke Data Paspor dan Data Permohonan
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="pmsSplashScreen"', false);

        $this->get(route('paspor.index'))->assertOk();
        $this->get(route('permohonan.index'))->assertOk();

        // Logout
        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_petugas_login_navigation_and_logout_work_without_interference(): void
    {
        $petugas = User::create([
            'id_pegawai' => 'PET001',
            'nama' => 'Petugas Pelayanan',
            'username' => 'petugas_test',
            'password' => Hash::make('Petugas123!'),
            'role' => 'petugas',
            'is_active' => true,
        ]);

        // Login sebagai Petugas
        $this->post('/login', [
            'id_pegawai' => $petugas->id_pegawai,
            'password' => 'Petugas123!',
        ])->assertRedirect(route('petugas.dashboard'));

        // Buka Dashboard Petugas & berpindah halaman
        $this->get(route('petugas.dashboard'))->assertOk();
        $this->get(route('permohonan.index', ['status' => 'Siap diambil']))->assertOk();
        $this->get(route('paspor.index'))->assertOk();

        // Pastikan hak akses petugas ke halaman khusus admin tetap terproteksi
        $this->get(route('paspor.create'))->assertForbidden();

        // Logout
        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
