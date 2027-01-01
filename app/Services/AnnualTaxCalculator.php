<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\TaxPtkp;
use App\Models\TaxWithholdingSlip;
use Illuminate\Support\Facades\DB;

class AnnualTaxCalculator
{
    public function calculate(Employee $employee, int $year, float $currentGross = 0, float $currentTax = 0, float $jhtEmployee = 0): TaxWithholdingSlip
    {
        $runEmployees = DB::table('payroll_run_employees as pre')
            ->join('payroll_runs as pr', 'pr.id', '=', 'pre.payroll_run_id')
            ->join('payroll_periods as pp', 'pp.id', '=', 'pr.payroll_period_id')
            ->where('pre.employee_id', $employee->id)->where('pr.status', 'final')->whereYear('pp.end_date', $year)->pluck('pre.id');
        $details = DB::table('payroll_details')->whereIn('payroll_run_employee_id', $runEmployees)->get();
        $gross = (float) $details->where('type', 'penghasilan')->sum('amount') + $currentGross;
        $taxPaid = (float) DB::table('payroll_details as pd')->join('payroll_components as pc', 'pc.id', '=', 'pd.component_id')->whereIn('pd.payroll_run_employee_id', $runEmployees)->where('pc.code', 'pph21')->sum('pd.amount') + $currentTax;
        $jobExpense = min($gross * 0.05, 6000000);
        $status = strtoupper((string) ($employee->payrollProfile?->tax_status ?: 'TK/0'));
        $ptkp = (float) (TaxPtkp::query()->where('tax_year', $year)->where('status_code', $status)->value('amount') ?? $this->fallbackPtkp($status));
        $net = max(0, $gross - $jobExpense - $jhtEmployee);
        $taxable = max(0, floor(($net - $ptkp) / 1000) * 1000);
        $annualTax = $this->progressiveTax($taxable);
        return TaxWithholdingSlip::query()->updateOrCreate(['employee_id' => $employee->id, 'tax_year' => $year], [
            'gross_income' => $gross, 'job_expense' => $jobExpense, 'pension_contribution' => $jhtEmployee, 'net_income' => $net,
            'ptkp_amount' => $ptkp, 'taxable_income' => $taxable, 'annual_tax_amount' => $annualTax,
            'tax_paid_to_date' => $taxPaid, 'tax_adjustment' => $annualTax - $taxPaid, 'status' => 'calculated',
        ]);
    }

    public function progressiveTax(float $income): float
    {
        $brackets = [[60000000, .05], [250000000, .15], [500000000, .25], [5000000000, .30], [INF, .35]];
        $tax = 0; $previous = 0;
        foreach ($brackets as [$limit, $rate]) { $part = min($income, $limit) - $previous; if ($part > 0) $tax += $part * $rate; if ($income <= $limit) break; $previous = $limit; }
        return ceil($tax);
    }

    private function fallbackPtkp(string $code): float
    {
        $base = 54000000; $married = str_starts_with($code, 'K/'); $children = $married ? (int) substr($code, 2) : (int) substr($code, 3);
        return $base + ($married ? 4500000 : 0) + min(3, $children) * 4500000;
    }
}
