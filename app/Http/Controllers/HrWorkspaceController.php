<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\BiodataChangeRequest;
use App\Models\Employee;
use App\Models\EmployeeTraining;
use App\Models\HrTask;
use App\Models\HrWorkflow;
use App\Models\OrgUnit;
use App\Models\StaffingPlan;
use App\Models\StaffSurvey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class HrWorkspaceController extends Controller
{
    private const FIELDS = [
        'phone' => 'Telepon', 'email' => 'Email', 'address' => 'Alamat',
        'city' => 'Kota', 'province' => 'Provinsi', 'family_note' => 'Perubahan keluarga',
    ];

    private function manages(Request $request): bool
    {
        return $request->user()->hasPermission('employee.update');
    }

    private function requireManager(Request $request): void
    {
        abort_unless($this->manages($request), 403);
    }

    private function employeeQuery(Request $request)
    {
        return Employee::query()->visibleTo($request->user());
    }

    private function units(Request $request)
    {
        $user = $request->user();
        $query = OrgUnit::query()->where('is_active', true);
        if (! $user->hasPermission('employee.view.all')) {
            $query->whereIn('id', $user->scopedOrgUnitIds());
        }
        return $query->orderBy('name');
    }

    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'tasks');
        abort_unless(in_array($tab, ['tasks', 'lifecycle', 'biodata', 'training', 'analytics', 'staffing', 'surveys'], true), 404);
        if (! \Illuminate\Support\Facades\Schema::hasTable('hr_tasks')) {
            return view('hr-workspace.pending');
        }
        $manage = $this->manages($request);
        $user = $request->user();
        $canAnalytics = $user->hasAnyPermission(['employee.view.all', 'employee.view.unit']);
        if (in_array($tab, ['lifecycle', 'staffing'], true)) abort_unless($manage, 403);
        if ($tab === 'analytics') abort_unless($canAnalytics, 403);
        $employees = $manage ? $this->employeeQuery($request)->orderBy('full_name')->get(['id', 'full_name', 'nip']) : collect();
        $units = $manage ? $this->units($request)->get(['id', 'name']) : collect();
        $data = [];
        if ($tab === 'tasks') {
            $query = HrTask::query()->with(['assignee:id,full_name', 'workflow.employee:id,full_name']);
            if (! $manage) $query->where('assigned_employee_id', $user->employee_id ?? 0);
            $data['tasks'] = $query->orderByRaw("CASE WHEN status = 'done' THEN 1 ELSE 0 END")
                ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')->orderBy('due_date')->paginate(20)->withQueryString();
            if ($manage) {
                $today = now('Asia/Jakarta')->toDateString();
                $end = now('Asia/Jakarta')->addDays(30)->toDateString();
                $ids = $this->employeeQuery($request)->select('id');
                $data['expiringDocuments'] = \App\Models\EmployeeDocument::query()->whereIn('employee_id', $ids)
                    ->with('employee:id,full_name')->whereBetween('expiry_date', [$today, $end])->orderBy('expiry_date')->limit(10)->get();
                $data['probations'] = $this->employeeQuery($request)->where('is_active', true)
                    ->whereBetween('probation_end_date', [$today, $end])->orderBy('probation_end_date')->limit(10)->get(['id', 'full_name', 'probation_end_date']);
                $data['expiringTraining'] = EmployeeTraining::query()->whereIn('employee_id', $this->employeeQuery($request)->select('id'))
                    ->with('employee:id,full_name')->whereBetween('expires_on', [$today, $end])->orderBy('expires_on')->limit(10)->get();
            }
        } elseif ($tab === 'lifecycle') {
            $data['workflows'] = HrWorkflow::query()->whereIn('employee_id', $employees->pluck('id'))
                ->with(['employee:id,full_name', 'tasks.assignee:id,full_name'])->latest()->paginate(15)->withQueryString();
        } elseif ($tab === 'biodata') {
            $query = BiodataChangeRequest::query()->with('employee:id,full_name');
            $query->whereIn('employee_id', $manage ? $employees->pluck('id') : [$user->employee_id ?? 0]);
            $data['changes'] = $query->latest()->paginate(20)->withQueryString();
            $data['fields'] = self::FIELDS;
        } elseif ($tab === 'training') {
            $data['trainings'] = EmployeeTraining::query()->whereIn('employee_id', $this->employeeQuery($request)->select('id'))
                ->with('employee:id,full_name')->orderByDesc('completed_date')->paginate(20)->withQueryString();
        } elseif ($tab === 'staffing') {
            $data['plans'] = StaffingPlan::query()->whereIn('org_unit_id', $units->pluck('id'))
                ->with('orgUnit:id,name')->orderByDesc('year')->paginate(20)->withQueryString();
            $data['actuals'] = $this->employeeQuery($request)->where('is_active', true)
                ->selectRaw('org_unit_id, COUNT(*) as total')->groupBy('org_unit_id')->pluck('total', 'org_unit_id');
        } elseif ($tab === 'analytics') {
            $year = (int) $request->input('year', now('Asia/Jakarta')->year);
            abort_unless($year >= 2000 && $year <= 2100, 422);
            $start = $year.'-01-01';
            $end = $year.'-12-31';
            $base = $this->employeeQuery($request);
            $hires = (clone $base)->whereBetween('hire_date', [$start, $end])->pluck('hire_date');
            $exits = (clone $base)->whereBetween('termination_date', [$start, $end])->pluck('termination_date');
            $months = collect(range(1, 12))->map(fn ($month) => [
                'month' => $month,
                'hires' => $hires->filter(fn ($d) => (int) substr((string) $d, 5, 2) === $month)->count(),
                'exits' => $exits->filter(fn ($d) => (int) substr((string) $d, 5, 2) === $month)->count(),
            ]);
            $unitCounts = (clone $base)->selectRaw('org_unit_id, COUNT(*) as total')
                ->where('is_active', true)->groupBy('org_unit_id')->pluck('total', 'org_unit_id');
            $absences = Attendance::query()->whereIn('employee_id', (clone $base)->select('id'))
                ->whereBetween('work_date', [$start, $end])->where('status', 'tidak_hadir')
                ->join('employees', 'employees.id', '=', 'attendances.employee_id')
                ->selectRaw('employees.org_unit_id, COUNT(*) as total')->groupBy('employees.org_unit_id')->pluck('total', 'org_unit_id');
            $data = compact('year', 'months', 'unitCounts', 'absences');
            $data['unitNames'] = OrgUnit::query()->whereIn('id', $unitCounts->keys())->pluck('name', 'id');
        } elseif ($tab === 'surveys') {
            $data['surveys'] = StaffSurvey::query()->withCount('responses')->withAvg('responses', 'rating')->latest()->paginate(15)->withQueryString();
            $data['responded'] = \App\Models\StaffSurveyResponse::query()->where('user_id', $user->id)->pluck('survey_id');
        }
        return view('hr-workspace.index', compact('tab', 'manage', 'canAnalytics', 'employees', 'units', 'data'));
    }

    public function task(Request $request): RedirectResponse
    {
        $this->requireManager($request);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'], 'notes' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['nullable', 'date'], 'assigned_employee_id' => ['nullable', 'integer'],
        ]);
        if (! empty($data['assigned_employee_id'])) $this->employeeQuery($request)->findOrFail($data['assigned_employee_id']);
        HrTask::create($data);
        return back()->with('success', 'Tugas berhasil dibuat.');
    }

    public function taskUpdate(Request $request, HrTask $task): RedirectResponse
    {
        $this->requireManager($request);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'], 'notes' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['nullable', 'date'], 'assigned_employee_id' => ['nullable', 'integer'],
        ]);
        if (! empty($data['assigned_employee_id'])) $this->employeeQuery($request)->findOrFail($data['assigned_employee_id']);
        $task->update($data);
        return back()->with('success', 'Tugas berhasil diperbarui.');
    }

    public function taskStatus(Request $request, HrTask $task): RedirectResponse
    {
        abort_unless($this->manages($request) || ($request->user()->employee_id && (int) $task->assigned_employee_id === (int) $request->user()->employee_id), 403);
        $data = $request->validate(['status' => ['required', Rule::in(['todo', 'in_progress', 'done'])]]);
        $task->update(['status' => $data['status'], 'completed_at' => $data['status'] === 'done' ? now() : null]);
        return back()->with('success', 'Status tugas diperbarui.');
    }

    public function workflow(Request $request): RedirectResponse
    {
        $this->requireManager($request);
        $data = $request->validate([
            'employee_id' => ['required', 'integer'], 'type' => ['required', Rule::in(['onboarding', 'offboarding'])],
            'target_date' => ['nullable', 'date'], 'assigned_employee_id' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $this->employeeQuery($request)->findOrFail($data['employee_id']);
        if (! empty($data['assigned_employee_id'])) $this->employeeQuery($request)->findOrFail($data['assigned_employee_id']);
        $steps = $data['type'] === 'onboarding'
            ? ['Verifikasi biodata', 'Lengkapi dokumen pegawai', 'Tetapkan unit dan jabatan', 'Tetapkan jadwal kerja', 'Orientasi pegawai', 'Evaluasi masa percobaan']
            : ['Konfirmasi tanggal akhir kerja', 'Serah terima pekerjaan', 'Pengembalian inventaris', 'Finalisasi administrasi dan penggajian', 'Terbitkan dokumen akhir'];
        DB::transaction(function () use ($data, $steps) {
            $workflow = HrWorkflow::create(['employee_id' => $data['employee_id'], 'type' => $data['type'], 'target_date' => $data['target_date'] ?? null, 'notes' => $data['notes'] ?? null]);
            foreach ($steps as $step) {
                $workflow->tasks()->create(['title' => $step, 'due_date' => $data['target_date'] ?? null, 'assigned_employee_id' => $data['assigned_employee_id'] ?? null, 'status' => 'todo']);
            }
        });
        return back()->with('success', 'Checklist berhasil dibuat.');
    }

    public function change(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee, 422, 'Akun belum tertaut ke pegawai.');
        $data = $request->validate([
            'field' => ['required', Rule::in(array_keys(self::FIELDS))], 'new_value' => ['required', 'string', 'max:1000'],
            'reason' => ['required', 'string', 'max:2000'],
        ]);
        $limits = ['phone' => 30, 'email' => 150, 'address' => 255, 'city' => 100, 'province' => 100];
        if (isset($limits[$data['field']]) && mb_strlen($data['new_value']) > $limits[$data['field']]) {
            throw ValidationException::withMessages(['new_value' => 'Isian melebihi panjang maksimum.']);
        }
        if ($data['field'] === 'email' && ! filter_var($data['new_value'], FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages(['new_value' => 'Alamat email tidak valid.']);
        }
        $old = $data['field'] === 'family_note' ? null : $employee->getAttribute($data['field']);
        if (BiodataChangeRequest::query()->where('employee_id', $employee->id)->where('field', $data['field'])->where('status', 'pending')->exists()) {
            throw ValidationException::withMessages(['field' => 'Masih ada pengajuan tertunda untuk kolom ini.']);
        }
        BiodataChangeRequest::create($data + ['employee_id' => $employee->id, 'old_value' => $old]);
        return back()->with('success', 'Pengajuan perubahan dikirim ke HRD.');
    }

    public function reviewChange(Request $request, BiodataChangeRequest $change): RedirectResponse
    {
        $this->requireManager($request);
        $this->employeeQuery($request)->findOrFail($change->employee_id);
        $data = $request->validate(['decision' => ['required', Rule::in(['approved', 'rejected'])], 'review_note' => ['nullable', 'string', 'max:2000']]);
        DB::transaction(function () use ($request, $change, $data) {
            $record = BiodataChangeRequest::query()->lockForUpdate()->findOrFail($change->id);
            abort_unless($record->status === 'pending', 409, 'Pengajuan sudah diproses.');
            if ($data['decision'] === 'approved') {
                $employee = Employee::query()->lockForUpdate()->findOrFail($record->employee_id);
                abort_unless(array_key_exists($record->field, self::FIELDS), 422);
                if ($record->field !== 'family_note') {
                    if ((string) $employee->getAttribute($record->field) !== (string) $record->old_value) {
                        throw ValidationException::withMessages(['review_note' => 'Biodata sudah berubah. Tolak pengajuan ini dan minta pengajuan baru.']);
                    }
                    $employee->update([$record->field => $record->new_value]);
                }
            }
            $record->update(['status' => $data['decision'], 'review_note' => $data['review_note'] ?? null, 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
        });
        return back()->with('success', 'Pengajuan berhasil diproses.');
    }

    public function training(Request $request): RedirectResponse
    {
        return $this->saveTraining($request);
    }

    public function trainingUpdate(Request $request, EmployeeTraining $training): RedirectResponse
    {
        $this->employeeQuery($request)->findOrFail($training->employee_id);
        return $this->saveTraining($request, $training);
    }

    private function saveTraining(Request $request, ?EmployeeTraining $training = null): RedirectResponse
    {
        $this->requireManager($request);
        $data = $request->validate([
            'employee_id' => [$training ? 'nullable' : 'required', 'integer'], 'title' => ['required', 'string', 'max:180'],
            'provider' => ['nullable', 'string', 'max:150'], 'completed_date' => ['required', 'date'],
            'expires_on' => ['nullable', 'date', 'after_or_equal:completed_date'],
            'certificate_number' => ['nullable', 'string', 'max:100'], 'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        if ($training) {
            unset($data['employee_id']);
            $training->update($data);
        } else {
            $this->employeeQuery($request)->findOrFail($data['employee_id']);
            EmployeeTraining::create($data);
        }
        return back()->with('success', 'Pelatihan berhasil disimpan.');
    }

    public function plan(Request $request): RedirectResponse
    {
        $this->requireManager($request);
        $data = $request->validate([
            'org_unit_id' => ['required', 'integer'], 'year' => ['required', 'integer', 'between:2000,2100'],
            'target_count' => ['required', 'integer', 'min:0', 'max:100000'], 'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $this->units($request)->findOrFail($data['org_unit_id']);
        StaffingPlan::updateOrCreate(['org_unit_id' => $data['org_unit_id'], 'year' => $data['year']], ['target_count' => $data['target_count'], 'notes' => $data['notes'] ?? null]);
        return back()->with('success', 'Rencana kebutuhan pegawai disimpan.');
    }

    public function survey(Request $request): RedirectResponse
    {
        $this->requireManager($request);
        $data = $request->validate(['title' => ['required', 'string', 'max:180'], 'description' => ['nullable', 'string', 'max:2000'], 'closes_on' => ['required', 'date', 'after_or_equal:today']]);
        StaffSurvey::create($data);
        return back()->with('success', 'Survei berhasil dibuat.');
    }

    public function respond(Request $request, StaffSurvey $survey): RedirectResponse
    {
        abort_if($survey->closes_on->toDateString() < now('Asia/Jakarta')->toDateString(), 422, 'Survei sudah ditutup.');
        $data = $request->validate(['rating' => ['required', 'integer', 'between:1,5']]);
        $survey->responses()->firstOrCreate(['user_id' => $request->user()->id], $data);
        return back()->with('success', 'Jawaban survei tersimpan.');
    }
}
