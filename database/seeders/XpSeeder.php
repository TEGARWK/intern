<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Intern;
use App\Models\PointsLog;
use Carbon\Carbon;

class XpSeeder extends Seeder
{
    public function run(): void
    {
        $interns = Intern::all();
        $sources = ['attendance_regular', 'attendance_overtime', 'mission_reward', 'bonus_xp'];

        foreach ($interns as $intern) {
            // Suntikkan data untuk 7 hari ke belakang
            for ($i = 0; $i < 7; $i++) {
                $date = Carbon::today()->subDays($i);
                
                // 1. Regular Attendance (Pasti ada tiap hari kerja)
                PointsLog::create([
                    'intern_id' => $intern->id,
                    'source' => 'attendance_regular',
                    'points' => 30,
                    'reference_id' => $date->format('Ymd') . '_REGULAR',
                    'created_at' => $date->copy()->setTime(17, 0, 0),
                ]);

                // 2. Overtime (Acak, 40% kemungkinan lembur)
                if (rand(1, 10) > 6) {
                    PointsLog::create([
                        'intern_id' => $intern->id,
                        'source' => 'attendance_overtime',
                        'points' => rand(1, 3) * 10,
                        'reference_id' => $date->format('Ymd') . '_OVERTIME',
                        'created_at' => $date->copy()->setTime(19, 0, 0),
                    ]);
                }

                // 3. Mission Reward (Sesekali saja)
                if (rand(1, 100) > 85) {
                    PointsLog::create([
                        'intern_id' => $intern->id,
                        'source' => 'mission_reward',
                        'points' => rand(5, 20) * 10,
                        'reference_id' => 'MISSION_' . uniqid(),
                        'created_at' => $date->copy()->setTime(14, 0, 0),
                    ]);
                }
            }
        }

        $this->command->info('XpSeeder: Berhasil menyuntikkan data EXP acak untuk 7 hari terakhir.');
    }
}
