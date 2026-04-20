<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Batch;
use App\Models\Intern;
use App\Models\AttendanceRule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Initial Admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@dagangcreative.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Initial Petugas/Officer
        User::create([
            'name' => 'Officer One',
            'email' => 'petugas@dagangcreative.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
        ]);

        // 3. Initial Batch
        $batch = Batch::create([
            'name' => 'Batch 01 - Galactic Dawn',
            'year' => date('Y'),
            'is_active' => true,
        ]);

        // 4. Initial Intern
        $userIntern = User::create([
            'name' => 'Intern Alex',
            'email' => 'intern@dagangcreative.com',
            'password' => bcrypt('password'),
            'role' => 'intern',
        ]);

        // 5. Initial user
        User::create([
            'name' => 'mister',
            'email' => '1@gmail.com',
            'password' => bcrypt('123456'),
            'role' => 'admin',
        ]);

        $intern = Intern::create([
            'user_id' => $userIntern->id,
            'batch_id' => $batch->id,
            'intern_code' => 'DC-INT-001',
            'qr_code' => 'QR-001-' . uniqid(),
            'school_name' => 'Polindra State University',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        // Generate Wallets for Intern
        $intern->wallets()->create(['type' => 'personal', 'balance' => 0]);
        $intern->wallets()->create(['type' => 'farewell', 'balance' => 0]);

        // 5. Initial Attendance Rules
        AttendanceRule::create([
            'work_start_time' => '08:00',
            'work_end_time' => '17:00',
            'min_work_minutes' => 480,
            'late_tolerance_minutes' => 15,
            'early_leave_tolerance_minutes' => 15,
        ]);
    }
}
