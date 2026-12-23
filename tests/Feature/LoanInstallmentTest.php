<?php

namespace Tests\Feature;

use App\Models\AttendancePeriodSummary;
use App\Models\Employee;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\PayrollComponent;
use App\Models\PayrollDetail;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunEmployee;
use App\Models\User;
use App\Services\PayrollCalculator;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Karakterisasi potongan cicilan pinjaman: satu cicilan per bulan, nomor
 * cicilan naik mengikuti paid_installments, cicilan terakhir memakai sisa
 * pokok agar total tepat, dan status lunas baru berubah saat payroll dikunci.
 */
class LoanInstallmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->confirmPayrollConfiguration();
    }

    private function employee(): Employee
    {
        $employee = $this->makeEmployee(['hire_date' => '2026-01-05']);
        $employee->payrollProfile()->create([
            'education_id' => null,
            'dependents_count' => 0,
            'last_salary_amount' => 4000000,
            'last_salary_effective_from' => '2026-01-05',
            'effective_from' => '2026-01-05',
        ]);

        return $employee->fresh(['payrollProfile']);
    }

    private function period(string $code = '2026-11', string $start = '2026-11-01', string $end = '2026-11-30'): PayrollPeriod
    {
        return PayrollPeriod::create([
            'code' => $code,
            'start_date' => $start,
            'end_date' => $end,
            'status' => 'dihitung',
        ]);
    }

    private function approvedLoan(Employee $employee, float $amount, int $tenor, float $installment, int $paid = 0): Loan
    {
        return Loan::create([
            'employee_id' => $employee->id,
            'amount' => $amount,
            'tenor_months' => $tenor,
            'monthly_installment' => $installment,
            'paid_installments' => $paid,
            'reason' => 'Kebutuhan keluarga',
            'status' => 'disetujui',
        ]);
    }

    private function calculate(Employee $employee, PayrollPeriod $period): array
    {
        $summary = AttendancePeriodSummary::create([
            'payroll_period_id' => $period->id,
            'employee_id' => $employee->id,
            'work_days' => 0, 'present_days' => 0, 'late_days' => 0, 'total_late_minutes' => 0,
            'early_leave_days' => 0, 'total_early_minutes' => 0, 'absent_days' => 0,
            'paid_leave_days' => 0, 'unpaid_leave_days' => 0, 'holiday_days' => 0, 'special_days' => 0,
            'generated_at' => now(),
        ]);
        $run = PayrollRun::create([
            'payroll_period_id' => $period->id, 'version' => 1, 'status' => 'draf', 'calculated_at' => now(),
        ]);
        $row = PayrollRunEmployee::create([
            'payroll_run_id' => $run->id,
            'employee_id' => $employee->id,
            'attendance_summary_id' => $summary->id,
            'status' => 'dihitung',
        ]);

        return app(PayrollCalculator::class)->calculate($period, $row);
    }

    public function test_approved_loan_produces_one_deduction_line(): void
    {
        $employee = $this->employee();
        $period = $this->period();
        $loan = $this->approvedLoan($employee, 3000000, 6, 500000);

        $details = collect($this->calculate($employee, $period));
        $loanLines = $details->where('source_type', 'loan_installment');

        $this->assertCount(1, $loanLines);
        $line = $loanLines->first();
        $this->assertSame('potongan', $line['type']);
        $this->assertSame($loan->id, $line['source_id']);
        $this->assertEquals(500000, (float) $line['amount']);
        $this->assertSame(PayrollComponent::query()->where('code', 'potongan_pinjaman')->value('id'), $line['component_id']);

        $this->assertDatabaseHas('loan_installments', [
            'loan_id' => $loan->id,
            'installment_number' => 1,
            'status' => 'unpaid',
            'payroll_period_id' => $period->id,
        ]);
    }

    public function test_installment_number_follows_paid_installments(): void
    {
        $employee = $this->employee();
        $period = $this->period();
        $loan = $this->approvedLoan($employee, 3000000, 6, 500000, 2);

        $this->calculate($employee, $period);

        $this->assertDatabaseHas('loan_installments', ['loan_id' => $loan->id, 'installment_number' => 3]);
        $this->assertDatabaseMissing('loan_installments', ['loan_id' => $loan->id, 'installment_number' => 1]);
    }

    public function test_final_installment_uses_remaining_principal(): void
    {
        $employee = $this->employee();
        $period = $this->period();
        // Pokok 2.500.000, 5 x 500.000, sudah bayar 4 -> sisa 500.000 pada cicilan ke-5
        $this->approvedLoan($employee, 2500000, 5, 500000, 4);

        $details = collect($this->calculate($employee, $period));
        $line = $details->firstWhere('source_type', 'loan_installment');

        $this->assertNotNull($line);
        $this->assertEquals(500000, (float) $line['amount']);
    }

    public function test_final_installment_takes_remainder_when_installment_exceeds_principal(): void
    {
        $employee = $this->employee();
        $period = $this->period();
        // Pokok 1.200.000, tenor 3 x 500.000 (total 1.500.000). Sudah bayar 2 (1.000.000),
        // cicilan terakhir harus 200.000, bukan 500.000.
        $this->approvedLoan($employee, 1200000, 3, 500000, 2);

        $details = collect($this->calculate($employee, $period));
        $line = $details->firstWhere('source_type', 'loan_installment');

        $this->assertNotNull($line);
        $this->assertEquals(200000, (float) $line['amount']);
    }

    public function test_loan_that_is_already_paid_off_is_skipped(): void
    {
        $employee = $this->employee();
        $period = $this->period();
        $this->approvedLoan($employee, 1500000, 3, 500000, 3);

        $details = collect($this->calculate($employee, $period));

        $this->assertNull($details->firstWhere('source_type', 'loan_installment'));
        $this->assertSame(0, LoanInstallment::query()->count());
    }

    public function test_pending_and_rejected_loans_are_not_deducted(): void
    {
        $employee = $this->employee();
        $period = $this->period();
        $this->approvedLoan($employee, 3000000, 6, 500000);
        Loan::query()->update(['status' => 'menunggu_hrd']);

        $details = collect($this->calculate($employee, $period));

        $this->assertNull($details->firstWhere('source_type', 'loan_installment'));
    }

    public function test_paid_installment_is_not_deducted_again(): void
    {
        $employee = $this->employee();
        $period = $this->period();
        $loan = $this->approvedLoan($employee, 3000000, 6, 500000);
        LoanInstallment::create([
            'loan_id' => $loan->id,
            'installment_number' => 1,
            'amount' => 500000,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $details = collect($this->calculate($employee, $period));

        $this->assertNull($details->firstWhere('source_type', 'loan_installment'));
    }

    public function test_locking_payroll_marks_installment_paid_and_increments_loan(): void
    {
        $employee = $this->employee();
        $period = $this->period();
        $loan = $this->approvedLoan($employee, 3000000, 6, 500000);

        $finance = User::where('username', 'keuangan.demo')->firstOrFail();
        $this->actingAs($finance)->post(route('payroll.snapshot', $period))->assertRedirect();
        $this->actingAs($finance)->post(route('payroll.calculate', $period))->assertRedirect();

        $run = PayrollRun::query()->where('payroll_period_id', $period->id)->latest('version')->firstOrFail();
        $installment = LoanInstallment::query()->where('loan_id', $loan->id)->firstOrFail();
        $this->assertSame($run->id, $installment->payroll_run_id);

        // Kunci mensyaratkan persetujuan dan run final.
        \App\Models\ApprovalInstance::create([
            'approval_flow_id' => \App\Models\ApprovalFlow::query()->where('code', 'payroll')->value('id'),
            'subject_type' => $period->getMorphClass(),
            'subject_id' => $period->id,
            'payroll_run_id' => $run->id,
            'status' => 'disetujui',
            'current_step' => 2,
            'requested_by' => $finance->id,
            'requested_at' => now(),
            'completed_at' => now(),
        ]);
        $run->update(['status' => 'final']);
        $period->update(['status' => 'disetujui']);

        app(PayrollService::class)->lock($period->fresh(), $finance);

        $installment->refresh();
        $this->assertSame('paid', $installment->status);
        $this->assertNotNull($installment->paid_at);
        $this->assertSame(1, $loan->fresh()->paid_installments);
        $this->assertSame('dikunci', $period->fresh()->status);
    }
}
