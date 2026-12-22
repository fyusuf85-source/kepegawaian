<?php

namespace Tests\Feature;

use App\Models\AttendanceOvertime;
use App\Models\Employee;
use App\Models\PayrollComponent;
use App\Models\PayrollParameter;
use App\Models\PayrollPeriod;
use App\Models\User;
use App\Services\OvertimeCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Karakterisasi komponen lembur: jam diambil hanya dari pengajuan yang sudah
 * disetujui, belum pernah dibayar (payroll_run_id kosong), dan berada di dalam
 * rentang periode. Upah sejam = gaji bulanan / 173, jam pertama 1,5x dan jam
 * berikutnya 2x.
 */
class OvertimeCalculatorTest extends TestCase
{
    use RefreshDatabase;

    private Employee $employee;

    private PayrollPeriod $period;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->employee = Employee::query()->where('is_active', true)->firstOrFail();
        $this->period = PayrollPeriod::create([
            'code' => '2026-11',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'status' => 'draft',
        ]);
    }

    private function components(): \Illuminate\Support\Collection
    {
        // PayrollCalculator hanya mengirim komponen aktif ke kalkulator.
        return PayrollComponent::query()->where('is_active', true)->get()->keyBy('code');
    }

    private function overtime(string $date, float $hours, string $status = 'disetujui', ?int $runId = null): AttendanceOvertime
    {
        return AttendanceOvertime::create([
            'employee_id' => $this->employee->id,
            'work_date' => $date,
            'hours' => $hours,
            'status' => $status,
            'reason' => 'Pekerjaan tambahan',
            'payroll_run_id' => $runId,
        ]);
    }

    public function test_returns_null_without_approved_overtime(): void
    {
        $result = app(OvertimeCalculator::class)
            ->calculate($this->employee, $this->period, $this->components(), 1730000);

        $this->assertNull($result);
    }

    public function test_ignores_pending_rejected_and_already_paid_overtime(): void
    {
        $this->overtime('2026-11-10', 2, 'menunggu');
        $this->overtime('2026-11-11', 2, 'ditolak');

        $paidRun = \App\Models\PayrollRun::create([
            'payroll_period_id' => $this->period->id,
            'version' => 1,
            'status' => 'final',
            'calculated_at' => now(),
        ]);
        $this->overtime('2026-11-12', 2, 'disetujui', $paidRun->id);

        $result = app(OvertimeCalculator::class)
            ->calculate($this->employee, $this->period, $this->components(), 1730000);

        $this->assertNull($result);
    }

    public function test_ignores_approved_overtime_outside_the_period(): void
    {
        $this->overtime('2026-10-31', 3);
        $this->overtime('2026-12-01', 3);

        $result = app(OvertimeCalculator::class)
            ->calculate($this->employee, $this->period, $this->components(), 1730000);

        $this->assertNull($result);
    }

    public function test_applies_1_5x_first_hour_and_2x_remaining_hours(): void
    {
        $this->overtime('2026-11-10', 3);

        // 1.730.000 / 173 = 10.000 per jam; 1,5 x 10.000 + 2 x 2 x 10.000 = 55.000
        $result = app(OvertimeCalculator::class)
            ->calculate($this->employee, $this->period, $this->components(), 1730000);

        $this->assertNotNull($result);
        $this->assertSame($this->components()->get('lembur')->id, $result['component_id']);
        $this->assertSame('penghasilan', $result['type']);
        $this->assertEquals(3, (float) $result['quantity']);
        $this->assertEquals(10000, (float) $result['unit_rate']);
        $this->assertEquals(55000, (float) $result['amount']);
        $this->assertSame('overtime_calculator', $result['source_type']);
    }

    public function test_sums_multiple_approved_overtime_rows(): void
    {
        $this->overtime('2026-11-10', 1);
        $this->overtime('2026-11-17', 1);

        // 2 jam: 1,5 x 10.000 + 1 x 2 x 10.000 = 35.000
        $result = app(OvertimeCalculator::class)
            ->calculate($this->employee, $this->period, $this->components(), 1730000);

        $this->assertNotNull($result);
        $this->assertEquals(35000, (float) $result['amount']);
    }

    public function test_uses_configured_divisor_parameter(): void
    {
        PayrollParameter::query()->updateOrCreate(
            ['parameter_key' => 'overtime_divisor'],
            ['value' => 100, 'unit' => 'jam', 'effective_from' => '2026-01-01']
        );
        $this->overtime('2026-11-10', 2);

        // 1.000.000 / 100 = 10.000; 1,5 + 2 = 3,5 jam setara -> 35.000
        $result = app(OvertimeCalculator::class)
            ->calculate($this->employee, $this->period, $this->components(), 1000000);

        $this->assertNotNull($result);
        $this->assertEquals(35000, (float) $result['amount']);
    }

    public function test_returns_null_when_component_is_inactive(): void
    {
        PayrollComponent::query()->where('code', 'lembur')->update(['is_active' => false]);
        $this->overtime('2026-11-10', 3);

        $result = app(OvertimeCalculator::class)
            ->calculate($this->employee, $this->period, $this->components(), 1730000);

        $this->assertNull($result);
    }
}
