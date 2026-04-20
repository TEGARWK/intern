<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    use RecordsActivity;

    public function index()
    {
        $settings = SystemSetting::pluck('value', 'key');
        
        // Ensure defaults if not seeded
        $defaults = [
            'institution_name' => 'INTERN_INSTITUTE',
            'system_maintenance' => '0',
            'smtp_status' => 'ONLINE',
            'telegram_bot_status' => 'ONLINE',
            'security_level' => 'ALPHA',
            'rank_threshold_a' => '2500',
            'rank_threshold_b' => '1000',
            'rank_threshold_c' => '500',
            'rank_threshold_d' => '100',
            'gemini_api_key' => '',
            'gemini_model' => 'gemini-2.5-flash',
            'vending_api_key' => '',
        ];

        foreach($defaults as $key => $val) {
            if (!isset($settings[$key])) {
                $settings[$key] = $val;
            }
        }

        // Load attendance rules and holidays
        $rule = \App\Models\AttendanceRule::first();
        $holidays = \App\Models\Holiday::orderBy('date')->get();

        return view('admin.settings.mainframe', compact('settings', 'rule', 'holidays'));
    }

    public function update(Request $request)
    {
        try {
            // DEBUG LOGGING
            \Illuminate\Support\Facades\Log::info('Settings Update Payload:', $request->all());
            
            $data = $request->except('_token');

            // Separate attendance rules from system settings
            // Fields for AttendanceRule
            $attendanceFields = [
                'work_start_time', 'work_end_time', 'min_work_minutes', 
                'late_tolerance_minutes', 'early_leave_tolerance_minutes',
                'break_start_time', 'break_end_time', 'max_overtime_minutes',
                'checkin_xp', 'checkout_xp', 'checkout_xp_multiplier', 'overtime_xp', 'penalty_xp'
            ];

            // Check if we are potentially updating attendance rules (at least one attendance field present or work_days key)
            $hasAttendanceData = !empty(array_intersect_key($data, array_flip($attendanceFields))) || isset($request->work_days);
            
            if ($hasAttendanceData) {
                $rule = \App\Models\AttendanceRule::first() ?? new \App\Models\AttendanceRule();
                
                // Handle attendance fields
                $attendanceData = $request->only($attendanceFields);
                $attendanceData['work_days'] = $request->input('work_days', []); // Default to empty array if none checked

                // Force type casting to prevent SQL strict mode errors
                $attendanceData['min_work_minutes'] = (int) $request->input('min_work_minutes', 0);
                $attendanceData['late_tolerance_minutes'] = (int) $request->input('late_tolerance_minutes', 0);
                $attendanceData['early_leave_tolerance_minutes'] = (int) $request->input('early_leave_tolerance_minutes', 0);
                
                $attendanceData['checkin_xp'] = (int) $request->input('checkin_xp', 0);
                $attendanceData['checkout_xp'] = (int) $request->input('checkout_xp', 0);
                $attendanceData['penalty_xp'] = (int) $request->input('penalty_xp', 0);
                $attendanceData['overtime_xp'] = (int) $request->input('overtime_xp', 0);
                
                $attendanceData['checkout_xp_multiplier'] = (float) $request->input('checkout_xp_multiplier', 0);

                // Handle Time Fields (Set default if empty)
                if (empty($attendanceData['work_start_time'])) $attendanceData['work_start_time'] = '08:00';
                if (empty($attendanceData['work_end_time'])) $attendanceData['work_end_time'] = '17:00';
                if (empty($attendanceData['break_start_time'])) $attendanceData['break_start_time'] = '12:00';
                if (empty($attendanceData['break_end_time'])) $attendanceData['break_end_time'] = '13:00';
                
                $rule->fill($attendanceData);

                // FORCE SAVE: Explicitly set attributes to bypass any potential mass-assignment or casting issues
                $rule->checkout_xp = (int) $request->input('checkout_xp', 0);
                $rule->checkout_xp_multiplier = (float) $request->input('checkout_xp_multiplier', 2.0);
                
                $rule->save();
                
                $this->audit('ATTENDANCE_RULES_UPDATED', $rule);
            }

            // Update system settings (everything else)
            $systemData = array_diff_key($data, array_flip(array_merge($attendanceFields, ['work_days', '_method', '_token'])));
            
            foreach($systemData as $key => $value) {
                // Skip if value is array or object (file upload) to prevent crash
                if (is_array($value) || is_object($value)) {
                    continue;
                }

                // Ensure value is string (handle nulls)
                $value = is_null($value) ? '' : (string) $value;

                SystemSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            if (!empty($systemData)) {
                $this->audit('MAINFRAME_OVERRIDE', 'system_settings', ['updates' => array_keys($systemData)]);
            }

            $redirect = back()->with('success', 'Mainframe protocols updated. Changes applied system-wide.');
            
            if ($request->filled('active_tab')) {
                return $redirect->withFragment($request->active_tab);
            }

            return $redirect;

        } catch (\Exception $e) {
            return back()->with('error', 'SYSTEM FAILURE: ' . $e->getMessage())->withInput();
        }
    }
}
