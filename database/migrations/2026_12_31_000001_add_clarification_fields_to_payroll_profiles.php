<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_payroll_profiles', function (Blueprint $table) {
            // K-09: CRUD NPWP (sudah ada kolom npwp, pastikan field pendukung siap)
            // K-07 & K-31: Pasangan bekerja di pesantren & struktur
            if (!Schema::hasColumn('employee_payroll_profiles', 'spouse_is_employee')) {
                $table->boolean('spouse_is_employee')->default(false)->after('spouse_status');
            }
            
            // K-10: BPJS Kesehatan tambahan 1%
            $table->unsignedTinyInteger('bpjs_health_extra_family_count')->default(0)->after('bpjs_health_participates');
            
            // K-09: Penanda data belum lengkap (PPh 21/Pajak)
            $table->boolean('is_data_verified')->default(false)->after('tax_borne_by_employer');
            $table->text('verification_notes')->nullable()->after('is_data_verified');
        });
    }

    public function down(): void
    {
        Schema::table('employee_payroll_profiles', function (Blueprint $table) {
            $table->dropColumn(['bpjs_health_extra_family_count', 'is_data_verified', 'verification_notes']);
        });
    }
};
