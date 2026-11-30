<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['id_pegawai' => 'ADM001'],
            [
                'nama' => 'Administrator',
                'username' => 'admin',
                'password' => 'Admin12345!',
                'role' => 'admin',
            ]
        );
    }
}
