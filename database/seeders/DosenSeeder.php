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
        $batch = Batch::first();

        // 1. Buat User Dosen
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@example.com'],
            [
                'name' => 'Dr. Budi Santoso, S.Kom., M.T.',
                'password' => Hash::make('password123'),
                'role' => 'dosen',
                'is_active' => true,
                'batch_id' => $batch->id, // Berikan Batch agar sinkron
            ]
        );

        $dosen2 = User::updateOrCreate(
            ['email' => 'dosen2@example.com'],
            [
                'name' => 'Siti Aminah, M.Pd.',
                'password' => Hash::make('password123'),
                'role' => 'dosen',
                'is_active' => true,
                'batch_id' => $batch->id, // Berikan Batch agar sinkron
            ]
        );

        // 2. Buat Pasukan Mahasiswa Magang Tambahan (10 Orang)
        $names = [
            'Rizky Pratama', 'Siti Nurhaliza', 'Budi Setiawan', 'Dewi Anggraeni', 
            'Ahmad Fauzi', 'Larasati Putri', 'Fajar Ramadhan', 'Indah Permata', 
            'Kevin Sanjaya', 'Anisa Bahar'
        ];
        
        $schools = [
            'Politeknik Negeri Indramayu', 'Universitas Indonesia', 'ITB Bandung', 
            'Universitas Gadjah Mada', 'Telkom University'
        ];
        
        $majors = [
            'Teknik Informatika', 'Sistem Informasi', 'Manajemen Informatika', 
            'Rekayasa Perangkat Lunak', 'Desain Komunikasi Visual'
        ];

        $batch = Batch::first();

        foreach ($names as $index => $name) {
            $email = strtolower(str_replace(' ', '.', $name)) . '@example.com';
            
            // Create User
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role' => 'intern',
                    'is_active' => true,
                ]
            );

            // Create Intern Profile
            $intern = Intern::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'batch_id' => $batch->id,
                    'full_name' => $name,
                    'intern_code' => 'DC-INT-' . str_pad($index + 2, 3, '0', STR_PAD_LEFT),
                    'qr_code' => 'QR-' . str_pad($index + 2, 3, '0', STR_PAD_LEFT) . '-' . uniqid(),
                    'school_name' => $schools[array_rand($schools)],
                    'study_program' => $majors[array_rand($majors)],
                    'status' => 'active',
                    'joined_at' => now(),
                    // Bergantian masuk ke Dosen 1 atau Dosen 2 (Proporsi 6:4)
                    'dosen_id' => ($index < 6) ? $dosen->id : $dosen2->id
                ]
            );

            // Ensure Wallets
            $intern->wallets()->firstOrCreate(['type' => 'personal'], ['balance' => rand(1000, 50000)]);
            $intern->wallets()->firstOrCreate(['type' => 'farewell'], ['balance' => rand(500, 10000)]);
        }

        // 3. Pastikan Intern Alex (ID 1) juga terhubung ke Dosen 1
        $alex = Intern::first();
        if ($alex) {
            $alex->update(['dosen_id' => $dosen->id]);
        }

        $this->command->info('DosenSeeder: Berhasil menambahkan 10 mahasiswa baru dan pembimbingnya.');
    }
}
