<?php

namespace App\Services;

use App\Models\AttendanceOvertime;
use App\Models\Employee;
use App\Models\PayrollComponent;
use App\Models\PayrollParameter;
use App\Models\PayrollPeriod;
use Illuminate\Support\Collection;

class OvertimeCalculator
{
    public function calculate(Employee $employee, PayrollPeriod $period, Collection $components, float $monthlyWage): ?array
    {
        $component = $components->get('lembur'); if (! $component) return null;
        $hours = (float) AttendanceOvertime::query()->where('employee_id', $employee->id)->where('status', 'disetujui')->whereNull('payroll_run_id')->whereBetween('work_date', [$period->start_date, $period->end_date])->sum('hours');
        if ($hours <= 0) return null;
        $divisor = (float) (PayrollParameter::query()->where('parameter_key', 'overtime_divisor')->value('value') ?: 173);
        $first = min(1, $hours); $rest = max(0, $hours - 1); $amount = (($first * 1.5) + ($rest * 2)) * ($monthlyWage / $divisor);
        return ['component_id' => $component->id, 'type' => 'penghasilan', 'quantity' => $hours, 'unit_rate' => $monthlyWage / $divisor, 'basis_amount' => $monthlyWage, 'amount' => ceil($amount), 'formula_note' => 'Lembur '.$hours.' jam, jam pertama 1,5x dan jam berikutnya 2x upah/173.', 'source_type' => 'overtime_calculator', 'source_id' => null, 'sort_order' => $component->sort_order];
    }
}
