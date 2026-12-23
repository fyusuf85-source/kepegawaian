<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AttendancePeriodSummary;
use App\Models\Employee;
use App\Models\PayrollAdjustment;
use App\Models\PayrollDetail;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunEmployee;
use App\Models\Reimbursement;
use App\Models\AttendanceOvertime;
use App\Models\LoanInstallment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayrollService
{
    public function __construct(private readonly AuditLogger $audit, private readonly PayrollCalculator $calculator, private readonly PayrollConfigurationService $configuration) {}

    public function snapshot(PayrollPeriod $period, User $user): int
    {
        if ($period->isLocked()) throw ValidationException::withMessages(['period' => 'Periode payroll sudah dikunci.']);

        return DB::transaction(function () use ($period, $user) {
            $employees = Employee::query()->where('is_active', true)->get(['id']);
            foreach ($employees as $employee) {
                $rows = Attendance::query()->where('employee_id', $employee->id)->whereBetween('work_date', [$period->start_date, $period->end_date])->get();
                $counts = $rows->countBy('status');
                AttendancePeriodSummary::query()->updateOrCreate(
                    ['payroll_period_id' => $period->id, 'employee_id' => $employee->id],
                    [
                        'work_days' => $rows->count(), 'present_days' => ($counts['hadir'] ?? 0) + ($counts['terlambat'] ?? 0) + ($counts['pulang_awal'] ?? 0),
                        'late_days' => $rows->where('late_minutes', '>', 0)->count(), 'total_late_minutes' => $rows->sum('late_minutes'),
                        'early_leave_days' => $rows->where('early_leave_minutes', '>', 0)->count(), 'total_early_minutes' => $rows->sum('early_leave_minutes'),
                        'absent_days' => $counts['tidak_hadir'] ?? 0, 'paid_leave_days' => ($counts['izin'] ?? 0) + ($counts['sakit'] ?? 0),
                        'unpaid_leave_days' => 0, 'holiday_days' => $counts['libur'] ?? 0, 'special_days' => $counts['dispensasi'] ?? 0,
                        'is_locked' => false, 'generated_at' => now(), 'generated_by' => $user->id,
                    ]
                );
            }
            $period->update(['status' => 'dihitung']);
            $this->audit->recordRaw('payroll.snapshot.generated', PayrollPeriod::class, $period->id, null, ['employee_count' => $employees->count()]);
            return $employees->count();
        });
    }

    public function calculateSkeleton(PayrollPeriod $period, User $user): PayrollRun
    {
        if ($period->isLocked()) throw ValidationException::withMessages(['period' => 'Periode payroll sudah dikunci.']);
        $this->configuration->ensureReady($period);
        if (! AttendancePeriodSummary::query()->where('payroll_period_id', $period->id)->exists()) throw ValidationException::withMessages(['period' => 'Buat snapshot absensi sebelum menghitung payroll.']);

        return DB::transaction(function () use ($period, $user) {
            $oldRunIds = PayrollRun::query()
                ->where('payroll_period_id', $period->id)
                ->whereIn('status', ['draf', 'final'])
                ->pluck('id');

            PayrollRun::query()
                ->whereIn('id', $oldRunIds)
                ->update(['status' => 'dibatalkan']);

            if ($oldRunIds->isNotEmpty()) {
                \App\Models\ApprovalInstance::query()
                    ->where('subject_type', $period->getMorphClass())
                    ->where('subject_id', $period->id)
                    ->whereIn('payroll_run_id', $oldRunIds)
                    ->whereIn('status', ['menunggu', 'disetujui'])
                    ->update(['status' => 'dibatalkan', 'completed_at' => now()]);

                // Penyesuaian yang hanya masuk ke run yang dibatalkan harus
                // tersedia kembali untuk snapshot run terbaru.
                PayrollAdjustment::query()
                    ->whereIn('applied_run_id', $oldRunIds)
                    ->update(['applied_run_id' => null]);
                Reimbursement::query()
                    ->whereIn('applied_payroll_run_id', $oldRunIds)
                    ->update(['applied_payroll_run_id' => null, 'paid_at' => null]);
                AttendanceOvertime::query()
                    ->whereIn('payroll_run_id', $oldRunIds)
                    ->update(['payroll_run_id' => null]);
                LoanInstallment::query()
                    ->whereIn('payroll_run_id', $oldRunIds)
                    ->update(['payroll_run_id' => null]);
            }

            $version = ((int) PayrollRun::query()->where('payroll_period_id', $period->id)->max('version')) + 1;
            $run = PayrollRun::query()->create(['payroll_period_id' => $period->id, 'version' => $version, 'status' => 'draf', 'calculated_by' => $user->id, 'calculated_at' => now()]);
            $summaries = AttendancePeriodSummary::query()->where('payroll_period_id', $period->id)->get();
            foreach ($summaries as $summary) {
                $runEmployee = PayrollRunEmployee::query()->create([
                    'payroll_run_id' => $run->id,
                    'employee_id' => $summary->employee_id,
                    'attendance_summary_id' => $summary->id,
                    'status' => 'dihitung',
                ]);
                foreach ($this->calculator->calculate($period, $runEmployee) as $detail) {
                    PayrollDetail::query()->create(['payroll_run_employee_id' => $runEmployee->id] + $detail);
                    if (($detail['source_type'] ?? null) === 'loan_installment' && ! empty($detail['source_id'])) {
                        LoanInstallment::query()->where('loan_id', $detail['source_id'])->where('payroll_period_id', $period->id)->where('status', 'unpaid')->update(['payroll_run_id' => $run->id]);
                    }
                }
                if ($runEmployee->notes) {
                    $runEmployee->update(['status' => 'anomali']);
                }
                $this->applyApprovedAdjustments($period, $run, $runEmployee);
            }
            $this->refreshRunTotals($run);
            $run->update(['employee_count' => $summaries->count()]);
            $period->update(['status' => 'dihitung']);
            $this->audit->recordRaw('payroll.run.created', PayrollRun::class, $run->id, null, ['version' => $version, 'employee_count' => $summaries->count()]);
            return $run;
        });
    }

    private function applyApprovedAdjustments(PayrollPeriod $period, PayrollRun $run, PayrollRunEmployee $runEmployee): void
    {
        $adjustments = PayrollAdjustment::query()
            ->where('payroll_period_id', $period->id)
            ->where('employee_id', $runEmployee->employee_id)
            ->where('status', 'disetujui')
            ->whereNull('applied_run_id')
            ->get();

        foreach ($adjustments as $adjustment) {
            $component = $adjustment->component;
            if (! $component) continue;
            PayrollDetail::query()->create([
                'payroll_run_employee_id' => $runEmployee->id,
                'component_id' => $component->id,
                'type' => $adjustment->type,
                'quantity' => 1,
                'unit_rate' => $adjustment->amount,
                'amount' => abs((float) $adjustment->amount),
                'formula_note' => 'Penyesuaian disetujui: '.$adjustment->reason,
                'source_type' => 'manual_adjustment',
                'source_id' => $adjustment->id,
            ]);
            $adjustment->update(['applied_run_id' => $run->id]);
        }
    }

    private function refreshRunTotals(PayrollRun $run): void
    {
        $rows = $run->employees()->with('details')->get();
        $gross = $deduction = $employer = 0.0;
        foreach ($rows as $row) {
            $income = (float) $row->details->where('type', 'penghasilan')->sum('amount');
            $cuts = (float) $row->details->where('type', 'potongan')->sum(fn ($d) => abs((float) $d->amount));
            $employerForEmployee = (float) $row->details->where('type', 'iuran_pemberi')->sum('amount');
            $row->update(['gross' => $income, 'total_deduction' => $cuts, 'employer_contribution' => $employerForEmployee, 'net' => $income - $cuts]);
            $gross += $income; $deduction += $cuts; $employer += $employerForEmployee;
        }
        $run->update(['total_gross' => $gross, 'total_deduction' => $deduction, 'total_net' => $gross - $deduction, 'total_employer_contribution' => $employer]);
    }

    public function lock(PayrollPeriod $period, User $user): void
    {
        DB::transaction(function () use ($period, $user): void {
            $period = PayrollPeriod::query()->lockForUpdate()->findOrFail($period->id);
            $this->configuration->ensureReady($period);

            if ($period->isLocked()) throw ValidationException::withMessages(['period' => 'Periode sudah dikunci.']);
            $approved = \App\Models\ApprovalInstance::query()->where('subject_type', $period->getMorphClass())->where('subject_id', $period->id)->where('status', 'disetujui')->exists();
            if (! $approved) throw ValidationException::withMessages(['period' => 'Periode wajib mendapat persetujuan HRD, Keuangan, dan Pimpinan sebelum dikunci.']);
            $run = $period->runs()->where('status', 'final')->latest('version')->first();
            if (! $run) throw ValidationException::withMessages(['period' => 'Periode hanya dapat dikunci setelah payroll disetujui dan run berstatus final.']);
            $approvedForRun = \App\Models\ApprovalInstance::query()
                ->where('subject_type', $period->getMorphClass())
                ->where('subject_id', $period->id)
                ->where('payroll_run_id', $run->id)
                ->where('status', 'disetujui')
                ->exists();
            if (! $approvedForRun) throw ValidationException::withMessages(['period' => 'Run payroll terbaru belum mendapat persetujuan.']);
            if (! $period->summaries()->exists()) throw ValidationException::withMessages(['period' => 'Snapshot absensi wajib tersedia sebelum periode dikunci.']);

            $loanIds = PayrollDetail::query()
                ->whereIn('payroll_run_employee_id', $run->employees()->select('id'))
                ->where('source_type', 'loan_installment')
                ->whereNotNull('source_id')
                ->pluck('source_id')
                ->unique();

            foreach ($loanIds as $loanId) {
                $loan = \App\Models\Loan::query()->lockForUpdate()->find($loanId);
                $installment = \App\Models\LoanInstallment::query()->where('loan_id', $loanId)->where('payroll_run_id', $run->id)->where('status', 'unpaid')->lockForUpdate()->first();
                if ($installment) {
                    $installment->update(['status' => 'paid', 'paid_at' => now()]);
                    if ($loan && $loan->paid_installments < $loan->tenor_months) $loan->increment('paid_installments');
                }
            }

            $reimbursementIds = PayrollDetail::query()->whereIn('payroll_run_employee_id', $run->employees()->select('id'))->where('source_type', 'reimbursement')->whereNotNull('source_id')->pluck('source_id')->unique();
            if ($reimbursementIds->isNotEmpty()) \App\Models\Reimbursement::query()->whereIn('id', $reimbursementIds)->whereNull('applied_payroll_run_id')->update(['applied_payroll_run_id' => $run->id, 'paid_at' => now()]);
            \App\Models\AttendanceOvertime::query()->whereIn('employee_id', $run->employees()->select('employee_id'))->where('status', 'disetujui')->whereNull('payroll_run_id')->whereBetween('work_date', [$period->start_date, $period->end_date])->update(['payroll_run_id' => $run->id]);

            $period->summaries()->update(['is_locked' => true]);
            Attendance::query()->whereBetween('work_date', [$period->start_date, $period->end_date])->update(['is_locked' => true, 'payroll_period_id' => $period->id]);
            $period->update(['status' => 'dikunci', 'locked_at' => now(), 'locked_by' => $user->id]);
            $this->audit->recordRaw('payroll.period.locked', PayrollPeriod::class, $period->id);
        });
    }
}
