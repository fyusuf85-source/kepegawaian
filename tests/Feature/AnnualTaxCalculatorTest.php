<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\PayrollComponent;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunEmployee;
use App\Models\TaxPtkp;
use App\Models\TaxWithholdingSlip;
use App\Services\AnnualTaxCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Karakterisasi PPh 21 tahunan (Pasal 17): bruto setahun dari run final,
 * biaya jabatan 5% maksimal 6 juta, pengurang PTKP, PKP dibulatkan ke bawah
 * ribuan, tarif progresif 5%/15%/25%/30%/35%, lalu selisih terhadap yang
 * sudah dipotong dicatat sebagai penyesuaian.
 */
class AnnualTaxCalculatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function employee(string $taxStatus = 'TK/0'): Employee
    {
        $employee = $this->makeEmployee(['hire_date' => '2026-01-05']);
        $employee->payrollProfile()->create([
            'education_id' => null,
            'dependents_count' => 0,
            'tax_status' => $taxStatus,
            'effective_from' => '2026-01-05',
        ]);

        return $employee->fresh(['payrollProfile']);
    }

    private int $periodSequence = 0;

    private function finalRun(Employee $employee, array $details = []): PayrollRun
    {
        $this->periodSequence++;
        $period = PayrollPeriod::create([
            'code' => '2'.str_pad((string) $this->periodSequence, 6, '0', STR_PAD_LEFT),
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
            'status' => 'disetujui',
        ]);
        $run = PayrollRun::create([
            'payroll_period_id' => $period->id,
            'version' => 1,
            'status' => 'final',
            'calculated_at' => now(),
        ]);
        $row = PayrollRunEmployee::create([
            'payroll_run_id' => $run->id,
            'employee_id' => $employee->id,
            'status' => 'dihitung',
        ]);

        foreach ($details as $detail) {
            \App\Models\PayrollDetail::create(['payroll_run_employee_id' => $row->id] + $detail);
        }

        return $run;
    }

    private function incomeDetail(float $amount): array
    {
        return [
            'component_id' => PayrollComponent::query()->where('code', 'gaji_pokok')->firstOrFail()->id,
            'type' => 'penghasilan',
            'quantity' => 1,
            'unit_rate' => $amount,
            'amount' => $amount,
        ];
    }

    private function taxDetail(float $amount): array
    {
        return [
            'component_id' => PayrollComponent::query()->where('code', 'pph21')->firstOrFail()->id,
            'type' => 'potongan',
            'quantity' => 1,
            'unit_rate' => $amount,
            'amount' => $amount,
        ];
    }

    public function test_progressive_brackets_are_applied_layer_by_layer(): void
    {
        $calculator = app(AnnualTaxCalculator::class);

        // 60 juta x 5% = 3.000.000
        $this->assertEquals(3000000, $calculator->progressiveTax(60000000));
        // 3.000.000 + 40 juta x 15% = 9.000.000
        $this->assertEquals(9000000, $calculator->progressiveTax(100000000));
        // 3.000.000 + 190 juta x 15% = 31.500.000
        $this->assertEquals(31500000, $calculator->progressiveTax(250000000));
        // 60x5% + 190x15% + 250x25% + 4.500x30% ... batas atas sebelum lapis 35%
        $expected = 60000000 * .05 + 190000000 * .15 + 250000000 * .25 + 4500000000 * .30;
        $this->assertEquals($expected, $calculator->progressiveTax(5000000000));
        // Ditambah 1 miliar di lapis 35%
        $this->assertEquals($expected + 1000000000 * .35, $calculator->progressiveTax(6000000000));
    }

    public function test_progressive_tax_returns_zero_for_non_positive_income(): void
    {
        $calculator = app(AnnualTaxCalculator::class);

        $this->assertEquals(0, $calculator->progressiveTax(0));
        $this->assertEquals(0, $calculator->progressiveTax(-1000000));
    }

    public function test_uses_ptkp_table_for_the_year_and_status(): void
    {
        $employee = $this->employee('K/2');
        $this->finalRun($employee, [$this->incomeDetail(8000000)]);

        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026);

        $this->assertEquals(67500000, (float) $slip->ptkp_amount);
        $this->assertDatabaseHas('tax_withholding_slips', ['employee_id' => $employee->id, 'tax_year' => 2026]);
    }

    public function test_falls_back_to_standard_ptkp_when_table_row_missing(): void
    {
        $employee = $this->employee('TK/0');
        TaxPtkp::query()->where('tax_year', 2026)->delete();
        $this->finalRun($employee, [$this->incomeDetail(8000000)]);

        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026);

        // Tanpa baris tabel: 54 juta (TK/0)
        $this->assertEquals(54000000, (float) $slip->ptkp_amount);
    }

    public function test_job_expense_is_five_percent_capped_at_six_million(): void
    {
        $employee = $this->employee('TK/0');

        $this->finalRun($employee, [$this->incomeDetail(50000000)]);
        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026);
        $this->assertEquals(2500000, (float) $slip->job_expense);

        $this->finalRun($employee, [$this->incomeDetail(200000000)]);
        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026);
        $this->assertEquals(6000000, (float) $slip->job_expense);
    }

    public function test_taxable_income_is_rounded_down_to_thousands(): void
    {
        $employee = $this->employee('TK/0');
        // 100.000.000 - 5.000.000 = 95.000.000 netto; - 54.000.000 = 41.000.000 PKP
        $this->finalRun($employee, [$this->incomeDetail(100000000)]);

        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026);

        $this->assertEquals(95000000, (float) $slip->net_income);
        $this->assertEquals(41000000, (float) $slip->taxable_income);
        $this->assertEquals(2050000, (float) $slip->annual_tax_amount);
    }

    public function test_taxable_income_rounding_ignores_sub_thousand_remainder(): void
    {
        $employee = $this->employee('TK/0');
        $this->finalRun($employee, [$this->incomeDetail(100000999)]);
        // netto 95.000.949,13 -> PKP 41.000.949,13 -> dibulatkan ke bawah 41.000.000

        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026);

        $this->assertEquals(41000000, (float) $slip->taxable_income);
        $this->assertEquals(2050000, (float) $slip->annual_tax_amount);
    }

    public function test_adjustment_is_annual_tax_minus_tax_already_withheld(): void
    {
        $employee = $this->employee('TK/0');
        $this->finalRun($employee, [
            $this->incomeDetail(100000000),
            $this->taxDetail(1500000),
        ]);

        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026);

        $this->assertEquals(1500000, (float) $slip->tax_paid_to_date);
        $this->assertEquals(550000, (float) $slip->tax_adjustment);
        $this->assertSame('calculated', $slip->status);
    }

    public function test_includes_current_period_gross_and_tax_not_yet_in_final_runs(): void
    {
        $employee = $this->employee('TK/0');
        $this->finalRun($employee, [$this->incomeDetail(50000000), $this->taxDetail(500000)]);

        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026, 50000000, 500000);

        $this->assertEquals(100000000, (float) $slip->gross_income);
        $this->assertEquals(1000000, (float) $slip->tax_paid_to_date);
    }

    public function test_recalculating_the_same_year_updates_one_slip(): void
    {
        $employee = $this->employee('TK/0');
        $this->finalRun($employee, [$this->incomeDetail(100000000)]);

        app(AnnualTaxCalculator::class)->calculate($employee, 2026);
        app(AnnualTaxCalculator::class)->calculate($employee, 2026, 1000000, 0);

        $this->assertSame(1, TaxWithholdingSlip::query()->where('employee_id', $employee->id)->where('tax_year', 2026)->count());
    }

    public function test_draft_runs_are_excluded_from_annual_gross(): void
    {
        $employee = $this->employee('TK/0');
        $run = $this->finalRun($employee, [$this->incomeDetail(100000000)]);
        $run->update(['status' => 'draf']);

        $slip = app(AnnualTaxCalculator::class)->calculate($employee, 2026);

        $this->assertEquals(0, (float) $slip->gross_income);
        $this->assertEquals(0, (float) $slip->annual_tax_amount);
    }
}
