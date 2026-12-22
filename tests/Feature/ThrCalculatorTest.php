<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\PayrollComponent;
use App\Models\PayrollPeriod;
use App\Services\ThrCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Karakterisasi THR: prorata berdasarkan bulan masa kerja penuh (bukan pecahan
 * bulan), dibatasi 12 bulan, dan dasar perhitungan memakai gaji terakhir +
 * tunjangan jabatan + tunjangan istimewa.
 */
class ThrCalculatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function components(): \Illuminate\Support\Collection
    {
        // PayrollCalculator hanya mengirim komponen aktif ke kalkulator.
        return PayrollComponent::query()->where('is_active', true)->get()->keyBy('code');
    }

    private function period(string $start, string $end): PayrollPeriod
    {
        // Kolom code dibatasi 7 karakter; format T + YYMM tetap unik.
        return PayrollPeriod::create([
            'code' => 'T'.substr($end, 2, 2).substr($end, 5, 2),
            'period_type' => 'thr',
            'start_date' => $start,
            'end_date' => $end,
            'status' => 'draft',
        ]);
    }

    /**
     * @param  array<string, mixed>  $profile
     */
    private function employee(string $hireDate, float $salary, array $profile = []): Employee
    {
        $employee = $this->makeEmployee(['hire_date' => $hireDate]);
        $employee->payrollProfile()->create(array_merge([
            'education_id' => null,
            'dependents_count' => 0,
            'last_salary_amount' => $salary,
            'last_salary_effective_from' => $hireDate,
            'effective_from' => $hireDate,
        ], $profile));

        return $employee->fresh(['payrollProfile', 'position']);
    }

    public function test_returns_null_when_salary_basis_is_empty(): void
    {
        $employee = $this->employee('2026-01-05', 0);

        $result = app(ThrCalculator::class)
            ->calculate($employee, $employee->payrollProfile, $this->period('2026-06-01', '2026-06-30'), $this->components());

        $this->assertNull($result);
    }

    public function test_full_thr_after_twelve_months_of_service(): void
    {
        $employee = $this->employee('2026-01-05', 4800000);

        $result = app(ThrCalculator::class)
            ->calculate($employee, $employee->payrollProfile, $this->period('2026-12-01', '2026-12-31'), $this->components());

        $this->assertNotNull($result);
        $this->assertSame('penghasilan', $result['type']);
        $this->assertEquals(4800000, (float) $result['amount']);
        $this->assertEquals(1, (float) $result['quantity']);
        $this->assertSame('thr_calculator', $result['source_type']);
        $this->assertStringContainsString('12/12', $result['formula_note']);
    }

    public function test_prorata_counts_completed_months_only(): void
    {
        // Masuk 15 Juli, periode berakhir 31 Desember = 6 bulan (Jul-Des).
        $employee = $this->employee('2026-07-15', 4800000);

        $result = app(ThrCalculator::class)
            ->calculate($employee, $employee->payrollProfile, $this->period('2026-12-01', '2026-12-31'), $this->components());

        $this->assertNotNull($result);
        $this->assertEquals(2400000, (float) $result['amount'], 'THR prorata harus 6/12 dari gaji, bukan 6,5/12.');
        $this->assertStringContainsString('6/12', $result['formula_note']);
    }

    public function test_base_includes_position_and_special_allowances(): void
    {
        $employee = $this->employee('2026-01-05', 4000000);
        $employee->payrollProfile()->update(['special_allowance_amount' => 500000]);

        $position = \App\Models\Position::query()->whereNotNull('allowance_amount')->where('allowance_amount', '>', 0)->first();
        if ($position) {
            $employee->update(['position_id' => $position->id]);
        }
        $employee = $employee->fresh(['payrollProfile', 'position']);

        $result = app(ThrCalculator::class)
            ->calculate($employee, $employee->payrollProfile, $this->period('2026-12-01', '2026-12-31'), $this->components());

        $this->assertNotNull($result);
        $expected = 4000000 + 500000 + (float) ($employee->position?->allowance_amount ?? 0);
        $this->assertEquals($expected, (float) $result['amount']);
    }

    public function test_returns_null_when_thr_component_is_inactive(): void
    {
        PayrollComponent::query()->where('code', 'thr')->update(['is_active' => false]);
        $employee = $this->employee('2026-01-05', 4800000);

        $result = app(ThrCalculator::class)
            ->calculate($employee, $employee->payrollProfile, $this->period('2026-12-01', '2026-12-31'), $this->components());

        $this->assertNull($result);
    }
}
