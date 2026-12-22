<?php

namespace Tests\Feature;

use App\Exports\CoretaxExport;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\TaxWithholdingSlip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Karakterisasi ekspor Coretax: berkas CSV berisi satu baris per slip PPh 21
 * pada tahun pajak yang dipilih, dengan 11 kolom sesuai format pelaporan.
 */
class CoretaxExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function slip(Employee $employee, int $year, array $values = []): TaxWithholdingSlip
    {
        return TaxWithholdingSlip::create(array_merge([
            'employee_id' => $employee->id,
            'tax_year' => $year,
            'gross_income' => 100000000,
            'job_expense' => 5000000,
            'net_income' => 95000000,
            'ptkp_amount' => 54000000,
            'taxable_income' => 41000000,
            'annual_tax_amount' => 2050000,
            'tax_paid_to_date' => 2000000,
            'tax_adjustment' => 50000,
            'status' => 'calculated',
        ], $values));
    }

    public function test_headings_match_the_coretax_layout(): void
    {
        $headings = (new CoretaxExport(2026))->headings();

        $this->assertSame(
            ['NIP/NPWP', 'Nama', 'Tahun Pajak', 'Bruto', 'Biaya Jabatan', 'Netto', 'PTKP', 'PKP', 'PPh Terutang', 'PPh Dipotong', 'Penyesuaian'],
            $headings
        );
        $this->assertCount(11, $headings);
    }

    public function test_collection_only_contains_slips_of_the_requested_year(): void
    {
        $employee = Employee::query()->where('is_active', true)->firstOrFail();
        $this->slip($employee, 2026);
        $this->slip($employee, 2025);

        $rows = (new CoretaxExport(2026))->collection();

        $this->assertCount(1, $rows);
        $this->assertSame(2026, $rows->first()[2]);
    }

    public function test_row_values_follow_the_heading_order(): void
    {
        $employee = Employee::query()->where('is_active', true)->firstOrFail();
        $this->slip($employee, 2026);

        $row = (new CoretaxExport(2026))->collection()->first();

        $this->assertSame($employee->nip, $row[0]);
        $this->assertSame($employee->full_name, $row[1]);
        $this->assertEquals(100000000, (float) $row[3]);
        $this->assertEquals(5000000, (float) $row[4]);
        $this->assertEquals(95000000, (float) $row[5]);
        $this->assertEquals(54000000, (float) $row[6]);
        $this->assertEquals(41000000, (float) $row[7]);
        $this->assertEquals(2050000, (float) $row[8]);
        $this->assertEquals(2000000, (float) $row[9]);
        $this->assertEquals(50000, (float) $row[10]);
    }

    public function test_empty_year_returns_empty_collection(): void
    {
        $this->assertCount(0, (new CoretaxExport(2030))->collection());
    }

    public function test_finance_can_download_coretax_csv_for_a_period(): void
    {
        $employee = Employee::query()->where('is_active', true)->firstOrFail();
        $this->slip($employee, 2026);

        $period = PayrollPeriod::create([
            'code' => '2026-12',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
            'status' => 'dihitung',
        ]);

        $finance = User::where('username', 'keuangan.demo')->firstOrFail();

        $response = $this->actingAs($finance)->get(route('payroll.coretax.export', $period));

        $response->assertOk();
        $response->assertDownload('coretax-pph21-2026.csv');
    }

    public function test_employee_cannot_download_coretax_export(): void
    {
        $period = PayrollPeriod::create([
            'code' => '2026-12',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
            'status' => 'dihitung',
        ]);

        $pegawai = User::where('username', 'pegawai.demo')->firstOrFail();

        $this->actingAs($pegawai)->get(route('payroll.coretax.export', $period))->assertForbidden();
    }
}
