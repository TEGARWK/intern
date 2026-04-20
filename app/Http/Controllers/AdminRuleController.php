<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRule;
use App\Models\Holiday;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;

class AdminRuleController extends Controller
{
    use RecordsActivity;

    public function index()
    {
        $rule = AttendanceRule::first();
        $holidays = Holiday::orderBy('date')->get();
        return view('admin.rules.index', compact('rule', 'holidays'));
    }

    public function updateRule(Request $request)
    {
        $request->validate([
            'work_start_time' => 'required',
            'work_end_time' => 'required',
            'min_work_minutes' => 'required|integer',
            'late_tolerance_minutes' => 'required|integer',
            'early_leave_tolerance_minutes' => 'required|integer',
            // 'latitude' => 'nullable|numeric|between:-90,90',
            // 'longitude' => 'nullable|numeric|between:-180,180',
            // 'radius_meters' => 'required|integer|min:1',
        ]);

        $rule = AttendanceRule::first() ?? new AttendanceRule();
        $rule->fill($request->all());
        $rule->save();

        $this->audit('RULES_UPDATED', $rule);

        return back()->with('success', 'Operational protocols re-calibrated.');
    }

    public function storeHoliday(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'is_recurring' => 'boolean',
        ]);

        $holiday = Holiday::create($request->all());

        $this->audit('HOLIDAY_CREATED', $holiday, ['name' => $holiday->name, 'date' => $holiday->date]);

        return back()->with('success', 'System holiday registered.');
    }

    public function destroyHoliday(Holiday $holiday)
    {
        $this->audit('HOLIDAY_DELETED', null, ['name' => $holiday->name]);
        $holiday->delete();

        return back()->with('success', 'Holiday removed from system.');
    }
}
