<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['id_pegawai' => 'PET001'],
            [
                'nama' => 'Petugas Pelayanan',
                'username' => 'petugas',
                'password' => 'Petugas123!',
                'role' => 'petugas',
            ]
        );
    }
}
