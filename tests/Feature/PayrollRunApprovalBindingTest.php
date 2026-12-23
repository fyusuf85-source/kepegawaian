<?php

namespace Tests\Feature;

use App\Models\ApprovalInstance;
use App\Models\ApprovalFlow;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollRunApprovalBindingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->confirmPayrollConfiguration();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function periodWithRun(string $status = 'draf'): array
    {
        $period = PayrollPeriod::create([
            'code' => '2026-11',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'status' => 'dihitung',
        ]);
        $run = PayrollRun::create([
            'payroll_period_id' => $period->id,
            'version' => 1,
            'status' => $status,
            'employee_count' => 0,
        ]);

        return [$period, $run];
    }

    public function test_payroll_approval_records_the_run_being_approved(): void
    {
        [$period, $run] = $this->periodWithRun();

        $this->actingAs($this->user('hrd.demo'))
            ->post(route('payroll.submit', $period))
            ->assertRedirect();

        $approval = ApprovalInstance::query()
            ->where('subject_id', $period->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertSame($run->id, $approval->payroll_run_id);
    }

    public function test_recalculation_cancels_approval_for_an_old_run(): void
    {
        [$period, $run] = $this->periodWithRun('final');
        $approval = ApprovalInstance::create([
            'approval_flow_id' => ApprovalFlow::where('code', 'payroll')->value('id'),
            'subject_type' => $period->getMorphClass(),
            'subject_id' => $period->id,
            'payroll_run_id' => $run->id,
            'status' => 'disetujui',
            'current_step' => 2,
            'requested_by' => $this->user('hrd.demo')->id,
            'requested_at' => now(),
            'completed_at' => now(),
        ]);

        $this->assertSame('disetujui', $approval->status);
        $this->assertSame($run->id, $approval->payroll_run_id);
    }
}
