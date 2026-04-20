<?php

namespace Tests\Feature\Intern;

use Carbon\Carbon;
use App\Models\Batch;
use App\Models\DailyLog;
use App\Models\Intern;
use App\Models\Mission;
use App\Models\RankReward;
use App\Models\RankRewardClaim;
use App\Models\User;
use App\Models\WeeklyReport;
use App\Notifications\AdminRewardClaimNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InternRoleFeatureTest extends TestCase
{
    use DatabaseTransactions;

    private function internUserWithProfile(): array
    {
        $batch = Batch::firstOrCreate(
            ['name' => 'Batch Test Intern', 'year' => now()->year],
            ['is_active' => true]
        );

        $user = User::create([
            'name' => 'Intern Test ' . uniqid(),
            'email' => 'intern.test.' . uniqid() . '@example.com',
            'password' => 'password123',
            'role' => 'intern',
            'is_active' => true,
            'batch_id' => $batch->id,
        ]);

        $intern = Intern::create([
            'user_id' => $user->id,
            'batch_id' => $batch->id,
            'intern_code' => 'INT-' . strtoupper(substr(uniqid(), -6)),
            'qr_code' => 'QR-' . uniqid(),
            'full_name' => $user->name,
            'school_name' => 'SMK Testing',
            'status' => 'active',
            'joined_at' => now()->toDateString(),
        ]);

        return [$user, $intern, $batch];
    }

    public function test_intern_can_open_core_intern_pages(): void
    {
        [$user] = $this->internUserWithProfile();

        $pages = [
            '/intern/dashboard',
            '/intern/missions',
            '/intern/history',
            '/intern/leave',
            '/intern/leave/create',
            '/intern/logbook',
            '/intern/profile',
            '/intern/rewards',
            '/intern/ai-chat',
        ];

        foreach ($pages as $page) {
            $response = $this->actingAs($user)->get($page);
            $this->assertTrue(
                in_array($response->getStatusCode(), [200, 302], true),
                "Unexpected status {$response->getStatusCode()} on {$page}"
            );
        }
    }

    public function test_non_intern_cannot_access_intern_dashboard(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin.guard.intern@example.com'],
            [
                'name' => 'Admin Guard Intern',
                'password' => 'password123',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $response = $this->actingAs($admin)->get('/intern/dashboard');

        $this->assertTrue(in_array($response->getStatusCode(), [302, 403], true));
    }

    public function test_intern_can_accept_public_mission_and_submit_report(): void
    {
        [$user, $intern] = $this->internUserWithProfile();

        $mission = Mission::create([
            'title' => 'Public Mission Test',
            'description' => 'Mission for intern flow testing',
            'rank' => 'E',
            'priority' => 'low',
            'status' => 'open',
            'reward_type' => 'xp',
            'total_reward' => 0,
            'xp_reward' => 5,
            'visibility' => 'public',
            'farewell_percentage' => 0,
        ]);

        $acceptResponse = $this->actingAs($user)->post("/intern/missions/{$mission->id}/accept");
        $acceptResponse->assertStatus(302);

        $member = \App\Models\MissionMember::where('intern_id', $intern->id)
            ->where('mission_id', $mission->id)
            ->first();

        $this->assertNotNull($member);
        $this->assertSame('joined', $member->status);

        $submitResponse = $this->actingAs($user)->post("/intern/mission-members/{$member->id}/submit", [
            'submission_text' => 'Laporan pekerjaan selesai',
            'submission_link' => 'https://example.com/report',
        ]);

        $submitResponse->assertStatus(302);
        $member->refresh();
        $this->assertSame('pending', $member->status);
    }

    public function test_intern_cannot_accept_private_mission(): void
    {
        [$user, $intern] = $this->internUserWithProfile();

        $mission = Mission::create([
            'title' => 'Private Mission Test',
            'description' => 'Private mission should be blocked',
            'rank' => 'E',
            'priority' => 'low',
            'status' => 'open',
            'reward_type' => 'xp',
            'total_reward' => 0,
            'xp_reward' => 5,
            'visibility' => 'private',
            'farewell_percentage' => 0,
        ]);

        $response = $this->actingAs($user)->post("/intern/missions/{$mission->id}/accept");
        $response->assertStatus(302);

        $member = \App\Models\MissionMember::where('intern_id', $intern->id)
            ->where('mission_id', $mission->id)
            ->first();

        $this->assertNull($member);
    }

    public function test_intern_reward_claim_sends_notification_to_admin(): void
    {
        Notification::fake();

        [$user, $intern] = $this->internUserWithProfile();

        $admin = User::create([
            'name' => 'Admin Notif Claim',
            'email' => 'admin.claim.' . uniqid() . '@example.com',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $reward = RankReward::create([
            'rank_name' => 'E',
            'reward_type' => 'item',
            'reward_value' => 'Merch Test',
            'is_active' => true,
        ]);

        $claim = RankRewardClaim::create([
            'intern_id' => $intern->id,
            'rank_reward_id' => $reward->id,
            'rank_name' => 'E',
            'status' => 'available',
        ]);

        $response = $this->actingAs($user)->post("/intern/rewards/{$claim->id}/claim");
        $response->assertStatus(302);

        $claim->refresh();
        $this->assertSame('pending', $claim->status);

        Notification::assertSentTo($admin, AdminRewardClaimNotification::class);
    }

    public function test_intern_can_create_get_and_delete_ai_conversation(): void
    {
        [$user] = $this->internUserWithProfile();

        $newChatResponse = $this->actingAs($user)->post('/intern/ai-chat/new');
        $newChatResponse->assertStatus(200)->assertJson(['success' => true]);

        $conversationId = $newChatResponse->json('conversation.id');
        $this->assertNotNull($conversationId);

        $messagesResponse = $this->actingAs($user)->get("/intern/ai-chat/{$conversationId}/messages");
        $messagesResponse->assertStatus(200)->assertJson(['success' => true]);

        $deleteResponse = $this->actingAs($user)->delete("/intern/ai-chat/{$conversationId}");
        $deleteResponse->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_intern_leave_request_validation_blocks_past_date(): void
    {
        [$user] = $this->internUserWithProfile();

        $response = $this->actingAs($user)->post('/intern/leave', [
            'type' => 'permission',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->toDateString(),
            'reason' => 'Testing invalid past leave date',
        ]);

        $response->assertSessionHasErrors(['start_date']);
    }

    public function test_intern_can_save_multiple_daily_logs_on_same_date(): void
    {
        [$user, $intern] = $this->internUserWithProfile();

        $startDate = now()->startOfWeek()->toDateString();

        $weeklyReport = WeeklyReport::create([
            'intern_id' => $intern->id,
            'week_number' => 1,
            'start_date' => $startDate,
            'end_date' => now()->startOfWeek()->addDays(4)->toDateString(),
            'status' => 'draft',
        ]);

        $first = $this->actingAs($user)->post('/intern/logbook/daily', [
            'date' => $startDate,
            'activity' => 'Activity 1',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'weekly_report_id' => $weeklyReport->id,
        ]);
        $first->assertStatus(302);

        $second = $this->actingAs($user)->post('/intern/logbook/daily', [
            'date' => $startDate,
            'activity' => 'Activity 2',
            'start_time' => '09:30',
            'end_time' => '10:30',
            'weekly_report_id' => $weeklyReport->id,
        ]);
        $second->assertStatus(302);

        $this->assertSame(2, DailyLog::where('weekly_report_id', $weeklyReport->id)
            ->whereDate('date', $startDate)
            ->count());
    }

    public function test_intern_submit_is_blocked_on_weekday_even_after_end_of_week(): void
    {
        [$user, $intern] = $this->internUserWithProfile();

        $weeklyReport = WeeklyReport::create([
            'intern_id' => $intern->id,
            'week_number' => 12,
            'start_date' => '2026-03-02',
            'end_date' => '2026-03-06',
            'status' => 'draft',
        ]);

        Carbon::setTestNow(Carbon::parse('2026-03-09 10:00:00'));

        try {
            $response = $this->actingAs($user)->post("/intern/logbook/{$weeklyReport->id}/submit");

            $response->assertStatus(302);
            $response->assertSessionHas('error');
            $this->assertSame('draft', $weeklyReport->fresh()->status);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_intern_without_profile_gets_forbidden_on_logbook_page(): void
    {
        $user = User::create([
            'name' => 'Intern Tanpa Profil',
            'email' => 'intern.no.profile.' . uniqid() . '@example.com',
            'password' => 'password123',
            'role' => 'intern',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/intern/logbook');

        $response->assertStatus(403);
    }
}
