<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_payroll_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('employee_payroll_profiles', 'component_flags')) {
                $table->json('component_flags')->nullable()->after('verification_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_payroll_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('employee_payroll_profiles', 'component_flags')) {
                $table->dropColumn('component_flags');
            }
        });
    }
};
