<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intern extends Model
{
    protected $fillable = [
        'user_id',
        'batch_id',
        'intern_code',
        'qr_code',
        'photo_path',
        'full_name',
        'school_name',
        'status',
        'special_rank',
        'joined_at',
        'graduated_at',
        'phone_number',
        'whatsapp_number',
        'instagram_username',
        'date_of_birth',
        'address',
        'rt',
        'rw',
        'major',
        'study_program',
        'university_id',
        'dosen_id',
    ];

    protected $appends = ['rank'];

    public function getRankAttribute()
    {
        // 1. Check for Manual/Special Rank from Admin
        if (!empty($this->special_rank)) {
            return $this->special_rank;
        }

        $points = $this->total_points ?? $this->points_logs_sum_points ?? $this->pointsLogs()->sum('points') ?? 0;

        return self::calculateRank($points);
    }

    public static function calculateRank($points)
    {
        $thresholds = self::getThresholds();

        if ($points >= $thresholds['A']) return 'A';
        if ($points >= $thresholds['B']) return 'B';
        if ($points >= $thresholds['C']) return 'C';
        if ($points >= $thresholds['D']) return 'D';
        
        return 'E';
    }

    public static function getThresholds()
    {
        return [
            'A' => (int) cache()->remember('rank_threshold_a', 3600, fn() => SystemSetting::where('key', 'rank_threshold_a')->first()?->value ?? 2500),
            'B' => (int) cache()->remember('rank_threshold_b', 3600, fn() => SystemSetting::where('key', 'rank_threshold_b')->first()?->value ?? 1000),
            'C' => (int) cache()->remember('rank_threshold_c', 3600, fn() => SystemSetting::where('key', 'rank_threshold_c')->first()?->value ?? 500),
            'D' => (int) cache()->remember('rank_threshold_d', 3600, fn() => SystemSetting::where('key', 'rank_threshold_d')->first()?->value ?? 100),
        ];
    }

    protected $casts = [
        'joined_at' => 'date',
        'graduated_at' => 'date',
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class);
    }

    public function pointsLogs()
    {
        return $this->hasMany(PointsLog::class);
    }

    public function missionMembers()
    {
        return $this->hasMany(MissionMember::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function rankRewardClaims()
    {
        return $this->hasMany(RankRewardClaim::class);
    }
    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id')->where('role', 'dosen');
    }

    public function weeklyReports()
    {
        return $this->hasMany(WeeklyReport::class);
    }

    public function aiConversations()
    {
        return $this->hasMany(AiConversation::class);
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }
}
