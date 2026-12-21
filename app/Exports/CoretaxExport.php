<?php

namespace App\Exports;

use App\Models\TaxWithholdingSlip;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CoretaxExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly int $year) {}
    public function collection(): Collection { return TaxWithholdingSlip::query()->with('employee:id,nip,full_name')->where('tax_year', $this->year)->get()->map(fn ($s) => [$s->employee?->nip, $s->employee?->full_name, $s->tax_year, $s->gross_income, $s->job_expense, $s->net_income, $s->ptkp_amount, $s->taxable_income, $s->annual_tax_amount, $s->tax_paid_to_date, $s->tax_adjustment]); }
    public function headings(): array { return ['NIP/NPWP', 'Nama', 'Tahun Pajak', 'Bruto', 'Biaya Jabatan', 'Netto', 'PTKP', 'PKP', 'PPh Terutang', 'PPh Dipotong', 'Penyesuaian']; }
}
