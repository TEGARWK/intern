<?php

namespace Tests\Feature\Petugas;

use App\Models\AttendanceRule;
use App\Models\Batch;
use App\Models\Intern;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PetugasRoleFeatureTest extends TestCase
{
    use DatabaseTransactions;

    private function makePetugas(): User
    {
        return User::create([
            'name' => 'Petugas Test ' . uniqid(),
            'email' => 'petugas.test.' . uniqid() . '@example.com',
            'password' => 'password123',
            'role' => 'petugas',
            'is_active' => true,
        ]);
    }

    private function makeIntern(): Intern
    {
        $batch = Batch::firstOrCreate(
            ['name' => 'Batch Petugas Test', 'year' => now()->year],
            ['is_active' => true]
        );

        $user = User::create([
            'name' => 'Intern Scan ' . uniqid(),
            'email' => 'intern.scan.' . uniqid() . '@example.com',
            'password' => 'password123',
            'role' => 'intern',
            'is_active' => true,
            'batch_id' => $batch->id,
        ]);

        return Intern::create([
            'user_id' => $user->id,
            'batch_id' => $batch->id,
            'intern_code' => 'INT-SCAN-' . strtoupper(substr(uniqid(), -5)),
            'qr_code' => 'QR-SCAN-' . uniqid(),
            'full_name' => $user->name,
            'school_name' => 'SMK Scanner',
            'status' => 'active',
            'joined_at' => now()->toDateString(),
        ]);
    }

    private function ensureAttendanceRuleForToday(): void
    {
        $dayName = now()->format('l');

        $rule = AttendanceRule::first();
        if (!$rule) {
            AttendanceRule::create([
                'work_start_time' => now()->addHour()->format('H:i:s'),
                'work_end_time' => now()->subHour()->format('H:i:s'),
                'min_work_minutes' => 1,
                'late_tolerance_minutes' => 0,
                'early_leave_tolerance_minutes' => 0,
                'work_days' => [$dayName],
                'checkin_xp' => 1,
                'checkout_xp' => 1,
                'checkout_xp_multiplier' => 1,
                'overtime_xp' => 1,
                'penalty_xp' => -1,
            ]);
            return;
        }

        $rule->update([
            'work_days' => [$dayName],
        ]);
    }

    public function test_petugas_can_open_scan_page(): void
    {
        $petugas = $this->makePetugas();

        $response = $this->actingAs($petugas)->get('/petugas/scan');

        $response->assertStatus(200);
    }

    public function test_non_petugas_cannot_access_scan_page(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin.guard.petugas@example.com'],
            [
                'name' => 'Admin Guard Petugas',
                'password' => 'password123',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $response = $this->actingAs($admin)->get('/petugas/scan');

        $this->assertTrue(in_array($response->getStatusCode(), [302, 403], true));
    }

    public function test_petugas_can_process_check_in_and_check_out_scan(): void
    {
        $petugas = $this->makePetugas();
        $intern = $this->makeIntern();
        $this->ensureAttendanceRuleForToday();

        $checkInResponse = $this->actingAs($petugas)->post('/petugas/scan/process', [
            'qr_code' => $intern->qr_code,
        ]);

        $checkInResponse
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $checkOutResponse = $this->actingAs($petugas)->post('/petugas/scan/process', [
            'qr_code' => $intern->qr_code,
        ]);

        $checkOutResponse
            ->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_petugas_scan_rejects_unknown_code(): void
    {
        $petugas = $this->makePetugas();
        $this->ensureAttendanceRuleForToday();

        $response = $this->actingAs($petugas)->post('/petugas/scan/process', [
            'qr_code' => 'UNKNOWN-CODE-XYZ',
        ]);

        $response
            ->assertStatus(200)
            ->assertJson([
                'success' => false,
                'type' => 'error',
            ]);
    }
}
