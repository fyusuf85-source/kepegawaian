<?php

namespace App\Services;

use App\Models\PayrollPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Menentukan apakah konfigurasi payroll Tahap 5 sudah disahkan untuk periode.
 * Nilai seed yang masih berupa asumsi tidak membuka perhitungan produksi.
 */
class PayrollConfigurationService
{
    public function check(?PayrollPeriod $period = null): array
    {
        $date = $period?->end_date ?? Carbon::today();
        $missing = collect();

        if (! $this->confirmed()) {
            $missing->push('Konfigurasi Tahap 5 belum disahkan oleh pengelola payroll.');
        }

        $requiredComponents = [
            'gaji_pokok', 'gaji_harian', 'tunjangan_kehadiran', 'transport', 'uang_snack',
            'bpjs_jkk_pemberi', 'bpjs_jkm_pemberi', 'bpjs_jht_pemberi', 'bpjs_jht_pegawai',
            'bpjs_kesehatan_pemberi', 'bpjs_kesehatan_pegawai', 'pph21', 'lembur', 'thr',
        ];
        $components = DB::table('payroll_components')
            ->whereIn('code', $requiredComponents)
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $date)
            ->where(function ($query) use ($date): void {
                $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $date);
            })
            ->get(['code', 'calculation_method', 'formula']);
        $componentCodes = $components->pluck('code');
        foreach (array_diff($requiredComponents, $componentCodes->all()) as $code) {
            $missing->push("Komponen payroll aktif belum lengkap: {$code}.");
        }
        foreach (['tunjangan_kehadiran', 'transport', 'uang_snack', 'lembur', 'thr', 'pph21'] as $code) {
            $component = $components->firstWhere('code', $code);
            if ($component && blank($component->formula) && in_array($component->calculation_method, ['formula', 'manual', 'distance_band', 'per_minute', 'per_day'], true)) {
                $missing->push("Formula komponen {$code} belum diisi.");
            }
        }

        $requiredParameters = [
            'days_per_month', 'minutes_per_day', 'minutes_per_month', 'daily_rate_harian',
            'spouse_allowance', 'child_allowance', 'rice_allowance_per_member',
            'attendance_full_standard', 'attendance_full_msu_sd', 'snack_per_day',
            'khidmah_honorarium', 'bpjs_kes_base', 'umr_aceh_besar', 'overtime_divisor',
            'thr_months_full', 'annual_increase_rate', 'education_increase_rate',
        ];
        $parameterCount = DB::table('payroll_parameters')
            ->whereIn('parameter_key', $requiredParameters)
            ->whereDate('effective_from', '<=', $date)
            ->where(function ($query) use ($date): void {
                $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $date);
            })
            ->count();
        if ($parameterCount < count($requiredParameters)) {
            $present = DB::table('payroll_parameters')->whereIn('parameter_key', $requiredParameters)->pluck('parameter_key')->all();
            foreach (array_diff($requiredParameters, $present) as $key) {
                $missing->push("Parameter payroll belum lengkap: {$key}.");
            }
        }

        $bpjs = [
            ['bpjs_tk_jkk', 'employer'], ['bpjs_tk_jkm', 'employer'],
            ['bpjs_tk_jht', 'employer'], ['bpjs_tk_jht', 'employee'],
            ['bpjs_kes', 'employer'], ['bpjs_kes', 'employee'],
        ];
        foreach ($bpjs as [$program, $participant]) {
            $exists = DB::table('bpjs_settings')->where('program', $program)->where('participant_type', $participant)
                ->whereDate('effective_from', '<=', $date)->where(function ($query) use ($date): void {
                    $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $date);
                })->where('rate', '>', 0)->exists();
            if (! $exists) $missing->push("Tarif BPJS {$program} ({$participant}) belum dikonfigurasi.");
        }

        foreach (['A', 'B', 'C'] as $category) {
            if (! DB::table('tax_brackets')->where('category', $category)->where('tax_year', $date->year)->where('rate', '>=', 0)->exists()) {
                $missing->push("Tarif TER PPh 21 kategori {$category} tahun {$date->year} belum dikonfigurasi.");
            }
        }
        foreach (['TK/0', 'K/0', 'K/1', 'K/2', 'K/3'] as $status) {
            if (! DB::table('tax_ptkp')->where('status_code', $status)->where('tax_year', $date->year)->where('amount', '>=', 0)->exists()) {
                $missing->push("PTKP {$status} tahun {$date->year} belum dikonfigurasi.");
            }
        }

        if (! DB::table('payroll_education_bases')->whereDate('effective_from', '<=', $date)->exists()) {
            $missing->push('Tarif gaji pokok berdasarkan pendidikan belum dikonfigurasi.');
        }
        if (! DB::table('payroll_transport_bands')->whereDate('effective_from', '<=', $date)->exists()) {
            $missing->push('Tarif transportasi belum dikonfigurasi.');
        }

        return ['ready' => $missing->isEmpty(), 'missing' => $missing->unique()->values()];
    }

    public function ensureReady(?PayrollPeriod $period = null): void
    {
        $check = $this->check($period);
        if (! $check['ready']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'payroll' => 'Perhitungan final diblokir. Lengkapi konfigurasi Tahap 5 terlebih dahulu.',
                'configuration' => $check['missing']->all(),
            ]);
        }
    }

    public function confirmed(): bool
    {
        return filter_var(DB::table('settings')->where('key', 'payroll.stage5_configured')->value('value'), FILTER_VALIDATE_BOOLEAN);
    }
}
