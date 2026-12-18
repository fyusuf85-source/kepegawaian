<?php

namespace Tests\Feature;

use App\Models\BiodataChangeRequest;
use App\Models\HrTask;
use App\Models\HrWorkflow;
use App\Models\StaffSurvey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    public function test_hrd_can_open_workspace_sections(): void
    {
        $hrd = $this->user('hrd.demo');
        foreach (['tasks', 'lifecycle', 'biodata', 'training', 'analytics', 'staffing', 'surveys'] as $tab) {
            $this->actingAs($hrd)->get(route('hr-workspace.index', ['tab' => $tab]))->assertOk();
        }
    }

    public function test_onboarding_checklist_and_assigned_task_can_be_completed(): void
    {
        $hrd = $this->user('hrd.demo');
        $employee = $this->user('pegawai.demo');
        $this->actingAs($hrd)->post(route('hr-workspace.workflow'), [
            'employee_id' => $employee->employee_id, 'type' => 'onboarding',
            'assigned_employee_id' => $employee->employee_id, 'target_date' => now()->addWeek()->toDateString(),
        ])->assertSessionHas('success');
        $workflow = HrWorkflow::firstOrFail();
        $this->assertCount(6, $workflow->tasks);
        $task = $workflow->tasks()->firstOrFail();
        $this->actingAs($employee)->patch(route('hr-workspace.task-status', $task), ['status' => 'done'])
            ->assertSessionHas('success');
        $this->assertSame('done', $task->fresh()->status);
    }

    public function test_biodata_change_is_applied_after_review(): void
    {
        $employee = $this->user('pegawai.demo');
        $this->actingAs($employee)->post(route('hr-workspace.change'), [
            'field' => 'phone', 'new_value' => '081234567890', 'reason' => 'Nomor baru',
        ])->assertSessionHas('success');
        $change = BiodataChangeRequest::firstOrFail();
        $this->actingAs($this->user('hrd.demo'))->patch(route('hr-workspace.review-change', $change), [
            'decision' => 'approved',
        ])->assertSessionHas('success');
        $this->assertSame('approved', $change->fresh()->status);
        $this->assertSame('081234567890', $employee->employee->fresh()->phone);
    }

    public function test_survey_records_one_response_per_user(): void
    {
        $this->actingAs($this->user('hrd.demo'))->post(route('hr-workspace.survey'), [
            'title' => 'Survei lingkungan kerja', 'closes_on' => now()->addWeek()->toDateString(),
        ])->assertSessionHas('success');
        $survey = StaffSurvey::firstOrFail();
        $employee = $this->user('pegawai.demo');
        for ($i = 0; $i < 2; $i++) {
            $this->actingAs($employee)->post(route('hr-workspace.respond', $survey), ['rating' => 4])
                ->assertSessionHas('success');
        }
        $this->assertCount(1, $survey->responses);
    }

    public function test_daily_reminders_are_not_duplicated(): void
    {
        HrTask::create(['title' => 'Tugas pengingat', 'due_date' => now('Asia/Jakarta')->toDateString(),
            'assigned_employee_id' => $this->user('pegawai.demo')->employee_id, 'status' => 'todo']);
        $this->artisan('hr:remind')->assertSuccessful();
        $count = \App\Models\Notification::where('type', 'hr_workspace')->count();
        $this->artisan('hr:remind')->assertSuccessful();
        $this->assertGreaterThan(0, $count);
        $this->assertSame($count, \App\Models\Notification::where('type', 'hr_workspace')->count());
    }
}
