<?php

namespace Database\Seeders;

use App\Models\Pemohon;
use App\Models\Permohonan;
use App\Models\Paspor;
use App\Models\Pengambilan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Membuat tepat 90 data dummy:
     * - 30 data 'Menunggu proses'
     * - 30 data 'Siap diambil'
     * - 30 data 'Sudah diambil'
     * Seeder ini aman dijalankan berulang tanpa duplikasi (menggunakan updateOrCreate).
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $petugas = User::where('role', 'petugas')->first() ?? $admin;

        $firstNames = [
            'Budi', 'Siti', 'Ahmad', 'Dewi', 'Rian', 'Eka', 'Hendra', 'Maya', 'Rizky', 'Putri',
            'Agus', 'Tri', 'Wahyu', 'Anisa', 'Fajar', 'Ratna', 'Dimas', 'Lestari', 'Bambang', 'Wulandari',
            'Bayu', 'Mega', 'Surya', 'Indah', 'Danang', 'Fitri', 'Doni', 'Kartika', 'Ilham', 'Nurul',
            'Aditya', 'Aulia', 'Reza', 'Tiara', 'Dodi', 'Novita', 'Farhan', 'Rina', 'Gilang', 'Yulia',
            'Hadi', 'Widya', 'Lukman', 'Ayu', 'Yoga', 'Nadia', 'Bagus', 'Desi', 'Galih', 'Tari'
        ];

        $lastNames = [
            'Santoso', 'Aminah', 'Pratama', 'Lestari', 'Wijaya', 'Kusuma', 'Saputra', 'Anggraini', 'Hidayat', 'Rahayu',
            'Nugroho', 'Handayani', 'Setiawan', 'Permata', 'Utomo', 'Maharani', 'Kurniawan', 'Puspasari', 'Wibowo', 'Safitri',
            'Gunawan', 'Sari', 'Firmansyah', 'Damayanti', 'Pranata', 'Astuti', 'Suhendra', 'Susanti', 'Mahendra', 'Pertiwi'
        ];

        $cities = ['Jakarta', 'Bandung', 'Surabaya', 'Semarang', 'Yogyakarta', 'Medan', 'Makassar', 'Palembang', 'Denpasar', 'Malang'];

        $streets = [
            'Jl. Merdeka No. ', 'Jl. Sudirman No. ', 'Jl. Thamrin No. ', 'Jl. Gatot Subroto No. ', 'Jl. Diponegoro No. ',
            'Jl. Asia Afrika No. ', 'Jl. Dago No. ', 'Jl. Malioboro No. ', 'Jl. Pahlawan No. ', 'Jl. Pemuda No. '
        ];

        // 90 Data dengan indeks 1 s/d 90
        for ($i = 1; $i <= 90; $i++) {
            $formattedIndex = str_pad((string)$i, 4, '0', STR_PAD_LEFT);
            $paddedTwo = str_pad((string)$i, 2, '0', STR_PAD_LEFT);

            // NIK Fiktif khusus pengujian: 320099000000XXXX
            $nik = '3200990000' . $formattedIndex;

            // Nama & data identitas fiktif
            $firstName = $firstNames[($i - 1) % count($firstNames)];
            $lastName = $lastNames[($i - 1) % count($lastNames)];
            $fullName = $firstName . ' ' . $lastName . ' (Fiktif ' . $i . ')';
            $city = $cities[($i - 1) % count($cities)];
            $birthYear = 1975 + ($i % 25);
            $birthMonth = str_pad((string)(($i % 12) + 1), 2, '0', STR_PAD_LEFT);
            $birthDay = str_pad((string)(($i % 28) + 1), 2, '0', STR_PAD_LEFT);
            $birthDate = "{$birthYear}-{$birthMonth}-{$birthDay}";
            $address = $streets[($i - 1) % count($streets)] . ($i * 3) . ', ' . $city;
            $phone = '08129999' . $formattedIndex;

            // 1. Buat atau perbarui Pemohon
            $pemohon = Pemohon::updateOrCreate(
                ['nik' => $nik],
                [
                    'nama' => $fullName,
                    'tempat_lahir' => $city,
                    'tanggal_lahir' => $birthDate,
                    'alamat' => $address,
                    'no_telepon' => $phone,
                ]
            );

            // 2. Tentukan status berdasarkan pembagian 30:30:30
            // 1-30: Menunggu proses
            // 31-60: Siap diambil
            // 61-90: Sudah diambil
            if ($i <= 30) {
                $status = 'Menunggu proses';
            } elseif ($i <= 60) {
                $status = 'Siap diambil';
            } else {
                $status = 'Sudah diambil';
            }

            // Variasi tanggal permohonan disebarkan (Oktober, November, dan sebagian hari ini 2026)
            // Untuk variasi laporan harian, bulanan, dan tahunan
            $daysAgo = ($i % 60); // 0 s/d 59 hari lalu
            $tglPermohonan = Carbon::now()->subDays($daysAgo)->setTime(9 + ($i % 6), ($i * 7) % 60);

            $nomorPermohonan = 'DUMMY-REQ-2026-' . $formattedIndex;

            // Buat atau perbarui Permohonan
            $permohonan = Permohonan::updateOrCreate(
                ['nomor_permohonan' => $nomorPermohonan],
                [
                    'pemohon_id' => $pemohon->id,
                    'tanggal_permohonan' => $tglPermohonan->toDateString(),
                    'status' => $status,
                    'dibuat_oleh' => $admin->id,
                ]
            );

            // 3. Buat Buku Paspor unik untuk setiap permohonan pengujian
            $nomorPaspor = 'DUMMY-X' . $formattedIndex;
            $tglTerbit = $tglPermohonan->copy()->addDays(2);
            $tglBerlaku = $tglTerbit->copy()->addYears(10);

            Paspor::updateOrCreate(
                ['permohonan_id' => $permohonan->id],
                [
                    'nomor_paspor' => $nomorPaspor,
                    'tanggal_terbit' => $tglTerbit->toDateString(),
                    'tanggal_berlaku' => $tglBerlaku->toDateString(),
                ]
            );

            // 4. Riwayat Status sesuai alur
            // Langkah 1: Pendaftaran awal (Menunggu proses)
            RiwayatStatus::updateOrCreate(
                [
                    'permohonan_id' => $permohonan->id,
                    'status_sebelum' => null,
                    'status_sesudah' => 'Menunggu proses',
                ],
                [
                    'user_id' => $admin->id,
                    'waktu_perubahan' => $tglPermohonan,
                ]
            );

            // Langkah 2: Jika status 'Siap diambil' atau 'Sudah diambil', catat perubahan status oleh Admin LANTAS
            if ($status === 'Siap diambil' || $status === 'Sudah diambil') {
                $waktuSiap = $tglTerbit->copy()->setTime(11, 15);
                RiwayatStatus::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'status_sebelum' => 'Menunggu proses',
                        'status_sesudah' => 'Siap diambil',
                    ],
                    [
                        'user_id' => $admin->id,
                        'waktu_perubahan' => $waktuSiap,
                    ]
                );
            }

            // Langkah 3: Jika status 'Sudah diambil', catat pengambilan oleh Petugas loket
            if ($status === 'Sudah diambil') {
                // Sebarkan 30 data dummy (indeks 61..90) ke seluruh bulan Jan–Des tahun berjalan
                $monthDistribution = [
                    1, 2, 2, 3, 3, 4, 4, 4, 5, 5,
                    6, 6, 6, 6, 7, 7, 7, 7, 7, 8,
                    8, 8, 9, 9, 10, 10, 10, 11, 11, 12,
                ];
                $dummyOffset = $i - 61;
                $targetMonth = $monthDistribution[$dummyOffset] ?? 11;
                $targetDay = min(25, 5 + (($dummyOffset * 5) % 21));
                $waktuAmbil = Carbon::create((int) date('Y'), $targetMonth, $targetDay, 13 + ($i % 3), ($i * 11) % 60, 0);

                Pengambilan::updateOrCreate(
                    ['permohonan_id' => $permohonan->id],
                    [
                        'petugas_id' => $petugas->id,
                        'tanggal_pengambilan' => $waktuAmbil,
                        'bukti_pengambilan' => 'Verifikasi KTP NIK: ' . $nik,
                        'keterangan' => 'Paspor fiktif pengujian telah diserahkan dan diverifikasi KTP pemohon.',
                    ]
                );

                RiwayatStatus::updateOrCreate(
                    [
                        'permohonan_id' => $permohonan->id,
                        'status_sebelum' => 'Siap diambil',
                        'status_sesudah' => 'Sudah diambil',
                    ],
                    [
                        'user_id' => $petugas->id,
                        'waktu_perubahan' => $waktuAmbil,
                    ]
                );
            } else {
                // Untuk status Menunggu proses dan Siap diambil, pastikan tidak ada data pengambilan
                Pengambilan::where('permohonan_id', $permohonan->id)->delete();
                RiwayatStatus::where('permohonan_id', $permohonan->id)
                    ->where('status_sesudah', 'Sudah diambil')
                    ->delete();
            }
        }
    }
}
