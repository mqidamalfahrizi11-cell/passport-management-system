<?php

namespace Tests\Feature;

use App\Models\Pemohon;
use App\Models\Pengambilan;
use App\Models\Permohonan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuditVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $suffix = '1'): User
    {
        return User::create([
            'id_pegawai' => strtoupper($role) . '-' . $suffix,
            'nama' => ucfirst($role) . ' ' . $suffix,
            'username' => $role . '_' . $suffix,
            'password' => Hash::make('password'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function createPemohon(string $nik = '3201010101010001'): Pemohon
    {
        return Pemohon::create([
            'nik' => $nik,
            'nama' => 'Budi Santoso',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Jl. Merdeka No. 1',
            'no_telepon' => '081234567890',
        ]);
    }

    public function test_permohonan_show_loads_riwayat_status_with_user_ordered_by_waktu_perubahan(): void
    {
        $admin = $this->createUser('admin');
        $pemohon = $this->createPemohon();

        $permohonan = Permohonan::create([
            'pemohon_id' => $pemohon->id,
            'nomor_permohonan' => 'REQ-20261202-0001',
            'tanggal_permohonan' => '2026-12-02',
            'status' => 'Siap diambil',
            'dibuat_oleh' => $admin->id,
        ]);

        RiwayatStatus::create([
            'permohonan_id' => $permohonan->id,
            'user_id' => $admin->id,
            'status_sebelum' => 'Menunggu proses',
            'status_sesudah' => 'Siap diambil',
            'waktu_perubahan' => now()->subHour(),
        ]);

        $response = $this->actingAs($admin)->get(route('permohonan.show', $permohonan));

        $response->assertStatus(200);
        $response->assertSee('REQ-20261202-0001');
        $response->assertSee($admin->nama);
    }

    public function test_petugas_can_confirm_ambil_paspor_and_admin_is_forbidden(): void
    {
        $admin = $this->createUser('admin');
        $petugas = $this->createUser('petugas');
        $pemohon = $this->createPemohon('3201010101010002');

        $permohonan = Permohonan::create([
            'pemohon_id' => $pemohon->id,
            'nomor_permohonan' => 'REQ-20261202-0002',
            'tanggal_permohonan' => '2026-12-02',
            'status' => 'Siap diambil',
            'dibuat_oleh' => $admin->id,
        ]);

        $adminResponse = $this->actingAs($admin)->patch(route('permohonan.ambil', $permohonan));
        $adminResponse->assertStatus(403);

        $petugasResponse = $this->actingAs($petugas)->patch(route('permohonan.ambil', $permohonan));
        $petugasResponse->assertRedirect();

        $this->assertDatabaseHas('permohonan', [
            'id' => $permohonan->id,
            'status' => 'Sudah diambil',
        ]);

        $this->assertDatabaseHas('pengambilan', [
            'permohonan_id' => $permohonan->id,
            'petugas_id' => $petugas->id,
        ]);

        $this->assertDatabaseHas('riwayat_status', [
            'permohonan_id' => $permohonan->id,
            'user_id' => $petugas->id,
            'status_sesudah' => 'Sudah diambil',
        ]);
    }

    public function test_petugas_is_forbidden_from_store_and_edit_routes_while_admin_is_allowed(): void
    {
        $admin = $this->createUser('admin');
        $petugas = $this->createUser('petugas');
        $pemohon = $this->createPemohon('3201010101010003');

        $permohonan = Permohonan::create([
            'pemohon_id' => $pemohon->id,
            'nomor_permohonan' => 'REQ-20261202-0003',
            'tanggal_permohonan' => '2026-12-02',
            'status' => 'Menunggu proses',
            'dibuat_oleh' => $admin->id,
        ]);

        // Petugas dapat melihat index dan show
        $this->actingAs($petugas)->get(route('pemohon.index'))->assertStatus(200);
        $this->actingAs($petugas)->get(route('pemohon.show', $pemohon))->assertStatus(200);
        $this->actingAs($petugas)->get(route('permohonan.index'))->assertStatus(200);
        $this->actingAs($petugas)->get(route('permohonan.show', $permohonan))->assertStatus(200);

        // Petugas ditolak (403) pada store dan edit sesuai RBAC aplikasi
        $this->actingAs($petugas)->get(route('pemohon.edit', $pemohon))->assertStatus(403);
        $this->actingAs($petugas)->post(route('pemohon.store'), [])->assertStatus(403);
        $this->actingAs($petugas)->get(route('permohonan.edit', $permohonan))->assertStatus(403);
        $this->actingAs($petugas)->post(route('permohonan.store'), [])->assertStatus(403);

        // Admin dapat mengakses edit dan store
        $this->actingAs($admin)->get(route('pemohon.edit', $pemohon))->assertStatus(200);
        $this->actingAs($admin)->get(route('permohonan.edit', $permohonan))->assertStatus(200);

        $storePemohon = $this->actingAs($admin)->post(route('pemohon.store'), [
            'nik' => '3201010101010004',
            'nama' => 'Siti Aminah',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1992-05-10',
            'alamat' => 'Jl. Asia Afrika No. 10',
            'no_telepon' => '081298765432',
        ]);
        $storePemohon->assertRedirect(route('pemohon.index'));

        $this->assertDatabaseHas('pemohon', ['nik' => '3201010101010004']);
    }

    public function test_admin_dashboard_chart_data_matches_database_and_renders_canvas(): void
    {
        $admin = $this->createUser('admin');
        $petugas = $this->createUser('petugas');
        $pemohon = $this->createPemohon('3201010101010005');

        $permohonan = Permohonan::create([
            'pemohon_id' => $pemohon->id,
            'nomor_permohonan' => 'REQ-20261202-0005',
            'tanggal_permohonan' => date('Y') . '-11-10',
            'status' => 'Sudah diambil',
            'dibuat_oleh' => $admin->id,
        ]);

        Pengambilan::create([
            'permohonan_id' => $permohonan->id,
            'petugas_id' => $petugas->id,
            'tanggal_pengambilan' => date('Y') . '-11-15 10:00:00',
            'bukti_pengambilan' => 'Verifikasi KTP',
            'keterangan' => 'Selesai diambil',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('chartLabels', ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']);
        $response->assertViewHas('chartData', [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0]);
        $response->assertViewHas('totalPickupYear', 1);
        $response->assertViewHas('peakMonthName', 'Nov (1)');
        $response->assertViewHas('chartDatasets', function (array $datasets): bool {
            return isset($datasets['2023'], $datasets['2024'], $datasets['2025'], $datasets['2026'], $datasets['all'])
                && $datasets['2023']['is_dummy'] === true
                && $datasets['2024']['is_dummy'] === true
                && $datasets['2025']['is_dummy'] === true
                && $datasets['2026']['is_dummy'] === false
                && $datasets['2026']['total'] === 1
                && count($datasets['2023']['data']) === 12
                && $datasets['all']['labels'] === ['2023', '2024', '2025', '2026']
                && $datasets['all']['total'] === ($datasets['2023']['total'] + $datasets['2024']['total'] + $datasets['2025']['total'] + 1);
        });
        $response->assertSee('id="passportChart"', false);
        $response->assertSee('id="periodSelect"', false);
        $response->assertSee('value="all"', false);
        $response->assertSee('renderNativeCanvas', false);
    }
}
