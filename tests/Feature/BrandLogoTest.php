<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BrandLogoTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $idPegawai): User
    {
        return User::create([
            'id_pegawai' => $idPegawai,
            'nama' => ucfirst($role) . ' Logo',
            'username' => $role . '_logo',
            'password' => Hash::make('password'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_login_page_uses_ditjen_imigrasi_logo_and_has_no_corner_ornament(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('class="auth-brand-logo-img"', false)
            ->assertSee('Logo%20Ditjen%20Imigrasi.png', false)
            ->assertDontSee('page-logo-ornament', false);
    }

    public function test_admin_sidebar_uses_ditjen_imigrasi_logo_and_has_no_corner_ornament(): void
    {
        $admin = $this->createUser('admin', 'ADM-LOGO-1');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('class="brand-logo-img"', false)
            ->assertSee('Logo%20Ditjen%20Imigrasi.png', false)
            ->assertDontSee('page-logo-ornament', false);
    }

    public function test_petugas_sidebar_uses_ditjen_imigrasi_logo_and_has_no_corner_ornament(): void
    {
        $petugas = $this->createUser('petugas', 'PET-LOGO-1');

        $this->actingAs($petugas)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('class="brand-logo-img"', false)
            ->assertSee('Logo%20Ditjen%20Imigrasi.png', false)
            ->assertDontSee('page-logo-ornament', false);
    }
}
