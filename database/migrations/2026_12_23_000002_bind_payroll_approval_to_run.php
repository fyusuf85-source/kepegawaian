<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('approval_instances', function (Blueprint $table): void {
            $table->foreignId('payroll_run_id')
                ->nullable()
                ->after('subject_id')
                ->constrained('payroll_runs')
                ->nullOnDelete();
            $table->index(['subject_type', 'subject_id', 'payroll_run_id'], 'idx_approval_subject_run');
        });
    }

    public function down(): void
    {
        Schema::table('approval_instances', function (Blueprint $table): void {
            $table->dropIndex('idx_approval_subject_run');
            $table->dropForeign(['payroll_run_id']);
            $table->dropColumn('payroll_run_id');
        });
    }
};
