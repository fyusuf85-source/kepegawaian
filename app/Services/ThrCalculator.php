<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\PayrollComponent;
use App\Models\PayrollPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ThrCalculator
{
    public function calculate(Employee $employee, object $profile, PayrollPeriod $period, Collection $components): ?array
    {
        $component = $components->get('thr'); if (! $component || ! $employee->hire_date) return null;
        // Carbon 3 mengembalikan pecahan bulan dari diffInMonths(); THR dihitung
        // per bulan masa kerja penuh (mis. masuk 15 Juli s.d. 31 Desember = 6 bulan).
        $months = (int) floor($employee->hire_date->diffInMonths($period->end_date)) + 1;
        $months = max(0, min(12, $months));
        $base = (float) ($profile->last_salary_amount ?: $profile->salary_basis_override ?: 0);
        $base += (float) ($employee->position?->allowance_amount ?? 0) + (float) $profile->special_allowance_amount;
        if ($base <= 0) return null;
        $amount = $base * ($months / 12);
        return ['component_id' => $component->id, 'type' => 'penghasilan', 'quantity' => $months / 12, 'unit_rate' => $base, 'basis_amount' => $base, 'amount' => ceil($amount), 'formula_note' => 'THR prorata '.$months.'/12 bulan masa kerja.', 'source_type' => 'thr_calculator', 'source_id' => null, 'sort_order' => $component->sort_order];
    }
}
