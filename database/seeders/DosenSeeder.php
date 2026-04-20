<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Intern;
use App\Models\Batch;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat User Dosen
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@example.com'],
            [
                'name' => 'Dr. Budi Santoso, S.Kom., M.T.',
                'password' => Hash::make('password123'),
                'role' => 'dosen',
                'is_active' => true,
            ]
        );

        $dosen2 = User::updateOrCreate(
            ['email' => 'dosen2@example.com'],
            [
                'name' => 'Siti Aminah, M.Pd.',
                'password' => Hash::make('password123'),
                'role' => 'dosen',
                'is_active' => true,
            ]
        );

        // 2. Hubungkan Beberapa Intern ke Dosen ini (Jika tabel interns dan batch sudah ada datanya)
        // Disini kita asumsikan sudah ada data intern, kita akan assign dosen_id via Eloquent Update Query 
        // untuk menghindari lint unknown method on stdClass saat loop collection
        Intern::orderBy('id')->take(3)->update(['dosen_id' => $dosen->id]);
        Intern::orderBy('id')->skip(3)->take(2)->update(['dosen_id' => $dosen2->id]);

        $this->command->info('DosenSeeder: Berhasil menambahkan akun dosen dan mengaitkannya dengan beberapa mahasiswa magang.');
    }
}
