<?php

namespace Tests\Feature\Dosen;

use App\Models\Batch;
use App\Models\Intern;
use App\Models\User;
use App\Models\WeeklyReport;
use App\Notifications\LogbookApprovedNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DosenRoleFeatureTest extends TestCase
{
    use DatabaseTransactions;

    private function makeDosenWithBatch(): array
    {
        $batch = Batch::firstOrCreate(
            ['name' => 'Batch Dosen Test', 'year' => now()->year],
            ['is_active' => true]
        );

        $dosen = User::create([
            'name' => 'Dosen Test ' . uniqid(),
            'email' => 'dosen.test.' . uniqid() . '@example.com',
            'password' => 'password123',
            'role' => 'dosen',
            'is_active' => true,
            'batch_id' => $batch->id,
        ]);

        return [$dosen, $batch];
    }

    private function makeInternWithWeeklyReport(Batch $batch, string $status = 'approved'): array
    {
        $user = User::create([
            'name' => 'Intern Dosen Scope ' . uniqid(),
            'email' => 'intern.dosen.' . uniqid() . '@example.com',
            'password' => 'password123',
            'role' => 'intern',
            'is_active' => true,
            'batch_id' => $batch->id,
        ]);

        $intern = Intern::create([
            'user_id' => $user->id,
            'batch_id' => $batch->id,
            'intern_code' => 'INT-DSN-' . strtoupper(substr(uniqid(), -5)),
            'qr_code' => 'QR-DSN-' . uniqid(),
            'full_name' => $user->name,
            'school_name' => 'SMK Dosen Scope',
            'status' => 'active',
            'joined_at' => now()->toDateString(),
        ]);

        $weeklyReport = WeeklyReport::create([
            'intern_id' => $intern->id,
            'week_number' => 1,
            'start_date' => now()->startOfWeek()->toDateString(),
            'end_date' => now()->startOfWeek()->addDays(4)->toDateString(),
            'status' => $status,
        ]);

        return [$intern, $weeklyReport];
    }

    public function test_dosen_can_open_core_pages(): void
    {
        [$dosen, $batch] = $this->makeDosenWithBatch();
        [$intern, $weeklyReport] = $this->makeInternWithWeeklyReport($batch, 'approved');

        $pages = [
            '/dosen/profile',
            '/dosen/students',
            '/dosen/reports',
            "/dosen/students/{$intern->id}",
            "/dosen/logbook/{$weeklyReport->id}",
        ];

        foreach ($pages as $page) {
            $response = $this->actingAs($dosen)->get($page);
            $response->assertStatus(200);
        }
    }

    public function test_non_dosen_cannot_access_dosen_students_page(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin.guard.dosen@example.com'],
            [
                'name' => 'Admin Guard Dosen',
                'password' => 'password123',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $response = $this->actingAs($admin)->get('/dosen/students');

        $this->assertTrue(in_array($response->getStatusCode(), [302, 403], true));
    }

    public function test_dosen_cannot_open_student_detail_from_other_batch(): void
    {
        [$dosen] = $this->makeDosenWithBatch();

        $otherBatch = Batch::create([
            'name' => 'Batch Lain Dosen Test ' . uniqid(),
            'year' => now()->year,
            'is_active' => true,
        ]);

        [$otherIntern] = $this->makeInternWithWeeklyReport($otherBatch, 'approved');

        $response = $this->actingAs($dosen)->get("/dosen/students/{$otherIntern->id}");

        $response->assertStatus(404);
    }

    public function test_dosen_cannot_open_logbook_from_other_batch(): void
    {
        [$dosen] = $this->makeDosenWithBatch();

        $otherBatch = Batch::create([
            'name' => 'Batch Lain Logbook ' . uniqid(),
            'year' => now()->year,
            'is_active' => true,
        ]);

        [, $otherWeeklyReport] = $this->makeInternWithWeeklyReport($otherBatch, 'approved');

        $response = $this->actingAs($dosen)->get("/dosen/logbook/{$otherWeeklyReport->id}");

        $response->assertStatus(403);
    }

    public function test_dosen_cannot_open_non_approved_logbook_even_in_own_batch(): void
    {
        [$dosen, $batch] = $this->makeDosenWithBatch();
        [, $weeklyReport] = $this->makeInternWithWeeklyReport($batch, 'submitted');

        $response = $this->actingAs($dosen)->get("/dosen/logbook/{$weeklyReport->id}");

        $response->assertStatus(403);
    }

    public function test_dosen_can_update_profile(): void
    {
        [$dosen] = $this->makeDosenWithBatch();

        $response = $this->actingAs($dosen)->post('/dosen/profile', [
            'name' => 'Dosen Updated Name',
            'email' => 'dosen.updated.' . uniqid() . '@example.com',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect('/dosen/profile');

        $dosen->refresh();
        $this->assertSame('Dosen Updated Name', $dosen->name);
    }

    public function test_dosen_can_download_pdf_for_own_batch_logbook(): void
    {
        [$dosen, $batch] = $this->makeDosenWithBatch();
        [, $weeklyReport] = $this->makeInternWithWeeklyReport($batch, 'approved');

        $response = $this->actingAs($dosen)->get("/dosen/logbook/{$weeklyReport->id}/pdf");

        $response->assertDownload();
    }

    public function test_dosen_reports_page_shows_only_approved_reports_for_own_batch(): void
    {
        [$dosen, $batch] = $this->makeDosenWithBatch();

        [$internApprovedOwnBatch, $approvedOwnBatch] = $this->makeInternWithWeeklyReport($batch, 'approved');
        [$internSubmittedOwnBatch, $submittedOwnBatch] = $this->makeInternWithWeeklyReport($batch, 'submitted');

        $otherBatch = Batch::create([
            'name' => 'Batch Lain Report Filter ' . uniqid(),
            'year' => now()->year,
            'is_active' => true,
        ]);
        [$internApprovedOtherBatch, $approvedOtherBatch] = $this->makeInternWithWeeklyReport($otherBatch, 'approved');

        $response = $this->actingAs($dosen)->get('/dosen/reports');
        $response->assertStatus(200);

        $response->assertSee($internApprovedOwnBatch->full_name);
        $response->assertDontSee($internSubmittedOwnBatch->full_name);
        $response->assertDontSee($internApprovedOtherBatch->full_name);
    }

    public function test_dosen_can_mark_notification_as_read(): void
    {
        [$dosen, $batch] = $this->makeDosenWithBatch();
        [, $weeklyReport] = $this->makeInternWithWeeklyReport($batch, 'approved');

        $dosen->notify(new LogbookApprovedNotification($weeklyReport));
        $notificationId = $dosen->unreadNotifications()->first()->id;

        $response = $this->actingAs($dosen)->post("/notifications/{$notificationId}/read");

        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertDatabaseMissing('notifications', [
            'id' => $notificationId,
            'notifiable_id' => $dosen->id,
            'read_at' => null,
        ]);
    }

    public function test_dosen_can_mark_all_notifications_as_read(): void
    {
        [$dosen, $batch] = $this->makeDosenWithBatch();
        [, $weeklyReport] = $this->makeInternWithWeeklyReport($batch, 'approved');

        $dosen->notify(new LogbookApprovedNotification($weeklyReport));
        $dosen->notify(new LogbookApprovedNotification($weeklyReport));

        $response = $this->actingAs($dosen)->post('/notifications/read-all');
        $response->assertStatus(302);

        $this->assertSame(0, $dosen->fresh()->unreadNotifications()->count());
    }
}
