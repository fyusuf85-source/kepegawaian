<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\ScheduleAssignment;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class HrCalendarController extends Controller
{
    public function __invoke(Request $request): View
    {
        $data = $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $month = isset($data['month'])
            ? Carbon::createFromFormat('!Y-m', $data['month'], 'Asia/Jakarta')->startOfMonth()
            : now('Asia/Jakarta')->startOfMonth();
        $end = $month->copy()->endOfMonth();
        $startGrid = $month->copy()->startOfWeek(Carbon::MONDAY);
        $endGrid = $end->copy()->endOfWeek(Carbon::SUNDAY);
        $holidays = Holiday::query()->whereBetween('date', [$startGrid->toDateString(), $endGrid->toDateString()])
            ->get()->groupBy(fn ($holiday) => $holiday->date->toDateString());
        $user = $request->user();
        $leaves = collect();
        if ($user->hasAnyPermission(['leave.view.all', 'leave.view.unit', 'leave.view.self'])) {
            $query = LeaveRequest::query()->with(['employee:id,full_name', 'leaveType:id,name'])
                ->where('status', 'disetujui')
                ->whereDate('start_date', '<=', $endGrid->toDateString())
                ->whereDate('end_date', '>=', $startGrid->toDateString());
            if (! $user->hasPermission('leave.view.all')) {
                if ($user->hasPermission('leave.view.unit')) {
                    $query->whereIn('employee_id', Employee::query()->visibleTo($user)->select('id'));
                } else {
                    $query->where('employee_id', $user->employee_id ?? 0);
                }
            }
            $leaves = $query->get();
        }
        $employee = $user->employee;
        $assignments = collect();
        $schedules = collect();
        if ($employee && $user->hasPermission('attendance.self')) {
            $assignments = ScheduleAssignment::query()->with('workSchedule.days.shift')
                ->where('employee_id', $employee->id)
                ->whereDate('effective_from', '<=', $endGrid->toDateString())
                ->where(fn ($q) => $q->whereNull('effective_to')->orWhereDate('effective_to', '>=', $startGrid->toDateString()))
                ->orderByDesc('effective_from')->get();
            $schedules = WorkSchedule::query()->with('days.shift')->where('is_active', true)
                ->whereDate('effective_from', '<=', $endGrid->toDateString())
                ->where(fn ($q) => $q->whereNull('effective_to')->orWhereDate('effective_to', '>=', $startGrid->toDateString()))
                ->where(fn ($q) => $q->where('org_unit_id', $employee->org_unit_id)->orWhereNull('org_unit_id'))
                ->orderByRaw('org_unit_id IS NULL')->get();
        }
        $days = collect();
        for ($date = $startGrid->copy(); $date->lte($endGrid); $date->addDay()) {
            $key = $date->toDateString();
            $assignment = $assignments->first(fn ($a) => $a->effective_from->toDateString() <= $key
                && (! $a->effective_to || $a->effective_to->toDateString() >= $key));
            $schedule = $assignment?->workSchedule ?? $schedules->first(fn ($s) => $s->effective_from->toDateString() <= $key
                && (! $s->effective_to || $s->effective_to->toDateString() >= $key));
            $workday = $schedule?->days->firstWhere('day_of_week', $date->dayOfWeekIso);
            $days->push([
                'date' => $date->copy(),
                'holidays' => $holidays->get($key, collect()),
                'leaves' => $leaves->filter(fn ($leave) => $leave->start_date->toDateString() <= $key && $leave->end_date->toDateString() >= $key),
                'shift' => ! $holidays->has($key) && $workday?->is_workday ? $workday->shift?->name : null,
            ]);
        }
        return view('calendar.index', compact('month', 'days'));
    }
}
