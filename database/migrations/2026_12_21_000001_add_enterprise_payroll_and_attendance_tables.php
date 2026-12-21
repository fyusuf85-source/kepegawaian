<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll_periods', function (Blueprint $table): void { $table->string('period_type', 20)->default('regular')->after('code'); });
        Schema::table('reimbursements', function (Blueprint $table): void {
            $table->foreignId('applied_payroll_run_id')->nullable()->after('approved_by_hrd_at')->constrained('payroll_runs')->nullOnDelete();
            $table->timestamp('paid_at')->nullable()->after('applied_payroll_run_id');
        });
        Schema::create('loan_installments', function (Blueprint $table): void {
            $table->id(); $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->foreignId('payroll_period_id')->nullable()->constrained('payroll_periods')->nullOnDelete();
            $table->foreignId('payroll_run_id')->nullable()->constrained('payroll_runs')->nullOnDelete();
            $table->unsignedSmallInteger('installment_number'); $table->decimal('amount', 12, 2);
            $table->string('status', 20)->default('unpaid'); $table->timestamp('paid_at')->nullable(); $table->timestamps();
            $table->unique(['loan_id', 'installment_number']); $table->index(['status', 'payroll_period_id']);
        });
        Schema::create('attendance_overtimes', function (Blueprint $table): void {
            $table->id(); $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('attendance_id')->nullable()->constrained('attendances')->nullOnDelete(); $table->date('work_date');
            $table->decimal('hours', 8, 2); $table->string('status', 20)->default('menunggu'); $table->text('reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamp('approved_at')->nullable();
            $table->foreignId('payroll_run_id')->nullable()->constrained('payroll_runs')->nullOnDelete(); $table->timestamps();
            $table->index(['employee_id', 'work_date', 'status']);
        });
        Schema::create('tax_withholding_slips', function (Blueprint $table): void {
            $table->id(); $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete(); $table->unsignedSmallInteger('tax_year');
            foreach (['gross_income','job_expense','pension_contribution','net_income','ptkp_amount','taxable_income','annual_tax_amount','tax_paid_to_date','tax_adjustment'] as $column) $table->decimal($column, 15, 2)->default(0);
            $table->string('status', 20)->default('draft'); $table->string('export_reference', 100)->nullable(); $table->timestamp('exported_at')->nullable(); $table->timestamps();
            $table->unique(['employee_id', 'tax_year']);
        });
        Schema::create('attendance_sync_events', function (Blueprint $table): void {
            $table->id(); $table->string('device_id', 100); $table->string('event_id', 150); $table->string('pin', 100);
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete(); $table->timestamp('scanned_at');
            $table->string('verification', 30)->nullable(); $table->string('status', 20)->default('processed'); $table->text('message')->nullable(); $table->timestamps();
            $table->unique(['device_id', 'event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_sync_events'); Schema::dropIfExists('tax_withholding_slips'); Schema::dropIfExists('attendance_overtimes'); Schema::dropIfExists('loan_installments');
        Schema::table('reimbursements', function (Blueprint $table): void { $table->dropForeign(['applied_payroll_run_id']); $table->dropColumn(['applied_payroll_run_id', 'paid_at']); });
        Schema::table('payroll_periods', fn (Blueprint $table) => $table->dropColumn('period_type'));
    }
};
