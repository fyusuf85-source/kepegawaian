<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => 'payroll.stage5_configured'],
            [
                'group' => 'payroll',
                'value' => '0',
                'value_type' => 'boolean',
                'effective_from' => '2026-01-01',
                'description' => 'Sahkan konfigurasi tarif, formula, BPJS, dan PPh 21 Tahap 5 setelah diverifikasi terhadap kebijakan resmi.',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('settings')->where('key', 'payroll.stage5_configured')->delete();
    }
};
