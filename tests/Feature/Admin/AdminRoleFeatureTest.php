<?php

namespace Tests\Feature\Admin;

use App\Models\Batch;
use App\Models\Intern;
use App\Models\Mission;
use App\Models\User;
use App\Models\WeeklyReport;
use App\Notifications\LogbookApprovedNotification;
use App\Notifications\MissionAssigned;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminRoleFeatureTest extends TestCase
{
    use DatabaseTransactions;

    private function adminUser(): User
    {
        return User::firstOrCreate(
            ['email' => 'admin_test@example.com'],
            [
                'name' => 'Admin Test',
                'password' => 'password123',
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }

    public function test_admin_can_open_core_admin_pages(): void
    {
        $admin = $this->adminUser();

        $pages = [
            '/admin/dashboard',
            '/admin/attendance',
            '/admin/audit',
            '/admin/batches',
            '/admin/finance/ledger',
            '/admin/finance/savings',
            '/admin/gallery',
            '/admin/gamification/leaderboard',
            '/admin/interns',
            '/admin/leave',
            '/admin/logbooks',
            '/admin/missions',
            '/admin/rank-rewards',
            '/admin/security',
            '/admin/settings',
            '/admin/settings/mainframe',
            '/admin/universities',
            '/admin/users',
            '/admin/alumni',
        ];

        foreach ($pages as $page) {
            $response = $this->actingAs($admin)->get($page);
            $this->assertTrue(
                in_array($response->getStatusCode(), [200, 302], true),
                "Unexpected status {$response->getStatusCode()} on {$page}"
            );
        }
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $internUser = User::firstOrCreate(
            ['email' => 'intern_guard_test@example.com'],
            [
                'name' => 'Intern Guard Test',
                'password' => 'password123',
                'role' => 'intern',
                'is_active' => true,
            ]
        );

        $response = $this->actingAs($internUser)->get('/admin/dashboard');

        $this->assertTrue(in_array($response->getStatusCode(), [302, 403], true));
    }

    public function test_admin_can_trigger_mission_assignment_notification(): void
    {
        Notification::fake();

        $admin = $this->adminUser();
        $intern = Intern::with('user')->first();

        if (!$intern || !$intern->user) {
            $this->markTestSkipped('Tidak ada data intern + user untuk pengujian notifikasi mission.');
        }

        $response = $this->actingAs($admin)->post('/admin/missions', [
            'title' => 'Mission Test Notification',
            'description' => 'Pengujian notifikasi assignment mission',
            'rank' => 'E',
            'priority' => 'low',
            'status' => 'open',
            'reward_type' => 'xp',
            'xp_reward' => 10,
            'total_reward' => 0,
            'farewell_percentage' => 0,
            'visibility' => 'private',
            'assign_intern_ids' => [$intern->id],
        ]);

        $response->assertRedirect('/admin/missions');

        Notification::assertSentTo($intern->user, MissionAssigned::class);
    }

    public function test_admin_approving_weekly_report_sends_notification_to_dosen(): void
    {
        Notification::fake();

        $admin = $this->adminUser();
        $intern = Intern::first();

        if (!$intern) {
            $this->markTestSkipped('Tidak ada data intern untuk pengujian notifikasi logbook.');
        }

        $batchId = $intern->batch_id;
        if (!$batchId) {
            $batch = Batch::first();
            if (!$batch) {
                $this->markTestSkipped('Tidak ada batch untuk menguji notifikasi logbook.');
            }
            $batchId = $batch->id;
            $intern->update(['batch_id' => $batchId]);
        }

        $dosen = User::create([
            'name' => 'Dosen Notif Test',
            'email' => 'dosen.notif.' . uniqid() . '@example.com',
            'password' => 'password123',
            'role' => 'dosen',
            'is_active' => true,
            'batch_id' => $batchId,
        ]);

        $weeklyReport = WeeklyReport::create([
            'intern_id' => $intern->id,
            'week_number' => 99,
            'start_date' => now()->startOfWeek()->toDateString(),
            'end_date' => now()->startOfWeek()->addDays(4)->toDateString(),
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($admin)->post("/admin/logbooks/{$weeklyReport->id}/review", [
            'status' => 'approved',
            'review_notes' => 'Approved for notification test',
        ]);

        $response->assertRedirect('/admin/logbooks?status=submitted');

        Notification::assertSentTo($dosen, LogbookApprovedNotification::class);
    }

    public function test_admin_mission_validation_works(): void
    {
        $admin = $this->adminUser();

        $response = $this->actingAs($admin)->post('/admin/missions', []);

        $response->assertSessionHasErrors([
            'title',
            'description',
            'rank',
            'priority',
            'status',
            'reward_type',
            'xp_reward',
            'total_reward',
            'farewell_percentage',
            'visibility',
        ]);
    }
}
