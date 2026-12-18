<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_workflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees');
            $table->string('type', 20);
            $table->date('target_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        Schema::create('hr_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->nullable()->constrained('hr_workflows');
            $table->foreignId('assigned_employee_id')->nullable()->constrained('employees');
            $table->string('title', 180);
            $table->text('notes')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status', 20)->default('todo');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'due_date']);
        });
        Schema::create('biodata_change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees');
            $table->string('field', 30);
            $table->text('old_value')->nullable();
            $table->text('new_value');
            $table->text('reason');
            $table->string('status', 20)->default('pending');
            $table->text('review_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
        Schema::create('employee_trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees');
            $table->string('title', 180);
            $table->string('provider', 150)->nullable();
            $table->date('completed_date');
            $table->date('expires_on')->nullable();
            $table->string('certificate_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        Schema::create('staffing_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('org_unit_id')->constrained('org_units');
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('target_count');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['org_unit_id', 'year']);
        });
        Schema::create('staff_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->date('closes_on');
            $table->timestamps();
        });
        Schema::create('staff_survey_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id')->constrained('staff_surveys');
            $table->foreignId('user_id')->constrained('users');
            $table->unsignedTinyInteger('rating');
            $table->timestamps();
            $table->unique(['survey_id', 'user_id']);
        });
    }

    public function down(): void
    {
        foreach (['staff_survey_responses', 'staff_surveys', 'staffing_plans', 'employee_trainings', 'biodata_change_requests', 'hr_tasks', 'hr_workflows'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
