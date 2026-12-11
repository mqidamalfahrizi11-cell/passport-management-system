<?php

namespace Tests\Feature;

use App\Models\Paspor;
use App\Models\Pemohon;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasporSearchAndFilterTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'id_pegawai' => 'ADM-001',
            'nama' => 'Admin Uji',
            'username' => 'admin_uji',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function createPassportRecord(array $overrides = []): Paspor
    {
        $suffix = $overrides['suffix'] ?? uniqid();

        $pemohon = Pemohon::create([
            'nik' => $overrides['nik'] ?? '320101010101' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
            'nama' => $overrides['nama'] ?? 'Pemohon ' . $suffix,
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Jl. Contoh No. 1',
            'no_telepon' => '081234567890',
        ]);

        $permohonan = Permohonan::create([
            'pemohon_id' => $pemohon->id,
            'nomor_permohonan' => $overrides['nomor_permohonan'] ?? 'REQ-' . strtoupper((string) $suffix),
            'tanggal_permohonan' => '2026-01-10',
            'status' => $overrides['status'] ?? 'Menunggu proses',
            'dibuat_oleh' => $this->admin->id,
        ]);

        return Paspor::create([
            'permohonan_id' => $permohonan->id,
            'nomor_paspor' => $overrides['nomor_paspor'] ?? 'X' . strtoupper((string) $suffix),
            'tanggal_terbit' => $overrides['tanggal_terbit'] ?? '2026-02-01',
            'tanggal_berlaku' => $overrides['tanggal_berlaku'] ?? '2031-02-01',
        ]);
    }

    public function test_search_finds_records_from_database_across_pagination_by_name_nik_passport_and_request_number(): void
    {
        // Buat 11 data lama agar data pertama tergeser ke halaman 2
        $oldest = $this->createPassportRecord([
            'nama' => 'Andi Wijaya',
            'nik' => '3171000000000099',
            'nomor_permohonan' => 'REQ-OLD-0099',
            'nomor_paspor' => 'P9988776',
            'status' => 'Menunggu proses',
        ]);

        for ($i = 1; $i <= 10; $i++) {
            $this->createPassportRecord([
                'nama' => 'Pemohon Lain ' . $i,
                'nik' => '32000000000000' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'nomor_permohonan' => 'REQ-LAIN-' . $i,
                'nomor_paspor' => 'L00000' . $i,
            ]);
        }

        // Cari berdasarkan nama pemohon (meski ada di halaman 2 tanpa search)
        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['search' => 'Andi Wijaya']))
            ->assertOk()
            ->assertSee($oldest->nomor_paspor)
            ->assertDontSee('L0000010');

        // Cari berdasarkan NIK pemohon
        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['search' => '3171000000000099']))
            ->assertOk()
            ->assertSee($oldest->nomor_paspor)
            ->assertDontSee('L0000010');

        // Cari berdasarkan nomor paspor
        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['search' => 'P9988776']))
            ->assertOk()
            ->assertSee('Andi Wijaya')
            ->assertDontSee('L0000010');

        // Cari berdasarkan nomor permohonan
        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['search' => 'REQ-OLD-0099']))
            ->assertOk()
            ->assertSee($oldest->nomor_paspor)
            ->assertDontSee('L0000010');
    }

    public function test_filter_by_each_status_option(): void
    {
        $menunggu = $this->createPassportRecord([
            'nama' => 'Status Menunggu',
            'nomor_paspor' => 'ST-MENUNGGU',
            'status' => 'Menunggu proses',
        ]);
        $siap = $this->createPassportRecord([
            'nama' => 'Status Siap',
            'nomor_paspor' => 'ST-SIAP',
            'status' => 'Siap diambil',
        ]);
        $sudah = $this->createPassportRecord([
            'nama' => 'Status Sudah',
            'nomor_paspor' => 'ST-SUDAH',
            'status' => 'Sudah diambil',
        ]);

        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['status' => 'Menunggu proses']))
            ->assertOk()
            ->assertSee($menunggu->nomor_paspor)
            ->assertDontSee($siap->nomor_paspor)
            ->assertDontSee($sudah->nomor_paspor);

        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['status' => 'Siap diambil']))
            ->assertOk()
            ->assertSee($siap->nomor_paspor)
            ->assertDontSee($menunggu->nomor_paspor)
            ->assertDontSee($sudah->nomor_paspor);

        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['status' => 'Sudah diambil']))
            ->assertOk()
            ->assertSee($sudah->nomor_paspor)
            ->assertDontSee($menunggu->nomor_paspor)
            ->assertDontSee($siap->nomor_paspor);
    }

    public function test_filter_by_issue_date_expiry_date_and_combined_with_search(): void
    {
        $target = $this->createPassportRecord([
            'nama' => 'Siti Rahma',
            'nomor_paspor' => 'COMB-001',
            'nomor_permohonan' => 'REQ-COMB-001',
            'status' => 'Siap diambil',
            'tanggal_terbit' => '2026-03-15',
            'tanggal_berlaku' => '2031-03-15',
        ]);

        $wrongStatus = $this->createPassportRecord([
            'nama' => 'Siti Rahma',
            'nomor_paspor' => 'COMB-002',
            'nomor_permohonan' => 'REQ-COMB-002',
            'status' => 'Menunggu proses',
            'tanggal_terbit' => '2026-03-15',
            'tanggal_berlaku' => '2031-03-15',
        ]);

        $wrongDate = $this->createPassportRecord([
            'nama' => 'Siti Rahma',
            'nomor_paspor' => 'COMB-003',
            'nomor_permohonan' => 'REQ-COMB-003',
            'status' => 'Siap diambil',
            'tanggal_terbit' => '2026-04-20',
            'tanggal_berlaku' => '2031-04-20',
        ]);

        // Kombinasi pencarian + status + tanggal_terbit + tanggal_berlaku
        $this->actingAs($this->admin)
            ->get(route('paspor.index', [
                'search' => 'Siti Rahma',
                'status' => 'Siap diambil',
                'tanggal_terbit' => '2026-03-15',
                'tanggal_berlaku' => '2031-03-15',
            ]))
            ->assertOk()
            ->assertSee($target->nomor_paspor)
            ->assertDontSee($wrongStatus->nomor_paspor)
            ->assertDontSee($wrongDate->nomor_paspor);
    }

    public function test_shows_data_tidak_ditemukan_when_search_or_filter_has_no_results(): void
    {
        $this->createPassportRecord([
            'nama' => 'Budi Santoso',
            'nomor_paspor' => 'EXIST-001',
        ]);

        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['search' => 'TIDAK-ADA-999']))
            ->assertOk()
            ->assertSee('Data tidak ditemukan');

        $this->actingAs($this->admin)
            ->get(route('paspor.index', ['status' => 'Sudah diambil']))
            ->assertOk()
            ->assertSee('Data tidak ditemukan');
    }

    public function test_detail_edit_and_delete_actions_remain_functional(): void
    {
        $paspor = $this->createPassportRecord([
            'nama' => 'Dewi Lestari',
            'nomor_paspor' => 'ACT-001',
            'status' => 'Siap diambil',
        ]);

        $this->actingAs($this->admin)
            ->get(route('paspor.show', $paspor))
            ->assertOk()
            ->assertSee('ACT-001');

        $this->actingAs($this->admin)
            ->get(route('paspor.edit', $paspor))
            ->assertOk()
            ->assertSee('ACT-001');

        $this->actingAs($this->admin)
            ->delete(route('paspor.destroy', $paspor))
            ->assertRedirect(route('paspor.index'));

        $this->assertDatabaseMissing('paspor', ['id' => $paspor->id]);
    }
}
