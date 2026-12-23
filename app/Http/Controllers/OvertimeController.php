<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\GuardsHrAccess;
use App\Models\Attendance;
use App\Models\AttendanceOvertime;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Services\OvertimeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OvertimeController extends Controller
{
    use GuardsHrAccess;

    private const PERMISSIONS = [
        'attendance.overtime.request',
        'attendance.overtime.approve.supervisor',
        'attendance.overtime.approve.hrd',
    ];

    public function __construct(private readonly OvertimeService $overtime)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->hasAnyPermission(self::PERMISSIONS), 403);

        $query = AttendanceOvertime::query()
            ->with(['employee:id,nip,full_name,org_unit_id', 'employee.orgUnit:id,name', 'approver:id,name']);

        if ($user->hasPermission('attendance.overtime.approve.hrd')) {
            $this->scopeEmployeeRecords($query, $user);
        } elseif ($user->hasPermission('attendance.overtime.approve.supervisor')) {
            $unitIds = $user->scopedOrgUnitIds();
            $query->where(fn ($q) => $q
                ->where('employee_id', $user->employee_id ?? 0)
                ->orWhereIn('employee_id', Employee::query()
                    ->where(fn ($sub) => $sub
                        ->where('direct_supervisor_id', $user->employee_id)
                        ->when(count($unitIds) > 0, fn ($unitQuery) => $unitQuery->orWhereIn('org_unit_id', $unitIds)))
                    ->select('id')));
        } else {
            $query->where('employee_id', $user->employee_id ?? 0);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->input('from')) {
            $query->whereDate('work_date', '>=', $from);
        }

        if ($to = $request->input('to')) {
            $query->whereDate('work_date', '<=', $to);
        }

        return view('attendance.overtime.index', [
            'overtimes' => $query->latest('id')->paginate(15)->withQueryString(),
            'statuses' => AttendanceOvertime::statusLabels(),
            'canRequest' => $user->hasPermission('attendance.overtime.request') && $user->employee_id,
        ]);
    }

    public function create(Request $request): View
    {
        $this->ensurePermission($request, 'attendance.overtime.request');
        $employee = $this->requireEmployee($request);

        $attendance = null;

        if ($request->filled('attendance_id')) {
            $attendance = Attendance::query()
                ->where('employee_id', $employee->id)
                ->findOrFail((int) $request->input('attendance_id'));
        }

        return view('attendance.overtime.form', [
            'employee' => $employee,
            'attendance' => $attendance,
            'workDate' => (string) $request->input('work_date', now('Asia/Jakarta')->toDateString()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensurePermission($request, 'attendance.overtime.request');
        $employee = $this->requireEmployee($request);

        $data = $request->validate([
            'work_date' => ['required', 'date'],
            'hours' => ['required', 'numeric', 'min:0.5', 'max:12'],
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
            'attendance_id' => ['nullable', 'integer', 'exists:attendances,id'],
        ], [
            'hours.min' => 'Jam lembur minimal 0,5 jam.',
            'hours.max' => 'Jam lembur maksimal 12 jam per pengajuan.',
            'reason.min' => 'Alasan lembur minimal 10 karakter.',
        ]);

        if ($data['work_date'] > now('Asia/Jakarta')->toDateString()) {
            throw ValidationException::withMessages([
                'work_date' => 'Tanggal lembur tidak boleh melebihi hari ini.',
            ]);
        }

        if (! empty($data['attendance_id'])) {
            $belongsToEmployee = Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereKey($data['attendance_id'])
                ->exists();

            if (! $belongsToEmployee) {
                throw ValidationException::withMessages([
                    'attendance_id' => 'Absensi yang dipilih bukan milik Anda.',
                ]);
            }
        }

        $lockedPeriod = PayrollPeriod::query()
            ->where('status', 'dikunci')
            ->whereDate('start_date', '<=', $data['work_date'])
            ->whereDate('end_date', '>=', $data['work_date'])
            ->exists();

        if ($lockedPeriod) {
            throw ValidationException::withMessages([
                'work_date' => 'Periode payroll untuk tanggal tersebut sudah dikunci.',
            ]);
        }

        $existingHours = (float) AttendanceOvertime::query()
            ->where('employee_id', $employee->id)
            ->whereDate('work_date', $data['work_date'])
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->sum('hours');

        if ($existingHours + (float) $data['hours'] > 12) {
            throw ValidationException::withMessages([
                'hours' => 'Total jam lembur pada tanggal tersebut tidak boleh melebihi 12 jam.',
            ]);
        }

        $overtime = $this->overtime->submit($employee, $data, $request->user());

        return redirect()->route('overtime.show', $overtime)
            ->with('success', 'Pengajuan lembur dikirim.');
    }

    public function show(Request $request, AttendanceOvertime $overtime): View
    {
        $user = $request->user();
        abort_unless($user->hasAnyPermission(self::PERMISSIONS), 403);

        $this->ensureVisible($request, $overtime);
        $overtime->load(['employee.orgUnit', 'employee.position', 'attendance', 'approver']);

        return view('attendance.overtime.show', [
            'overtime' => $overtime,
            'canApprove' => $this->canApprove($request, $overtime)
                && $overtime->status === 'menunggu'
                && $overtime->employee_id !== $user->employee_id,
            'canCancel' => $user->employee_id === $overtime->employee_id
                && $overtime->status === 'menunggu',
        ]);
    }

    public function approve(Request $request, AttendanceOvertime $overtime): RedirectResponse
    {
        $this->assertCanApprove($request, $overtime);
        $this->overtime->approve($overtime, $request->user());

        return back()->with('success', 'Lembur disetujui.');
    }

    public function reject(Request $request, AttendanceOvertime $overtime): RedirectResponse
    {
        $this->assertCanApprove($request, $overtime);

        $data = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $this->overtime->reject($overtime, $request->user(), $data['reason']);

        return back()->with('success', 'Lembur ditolak.');
    }

    public function cancel(Request $request, AttendanceOvertime $overtime): RedirectResponse
    {
        $this->overtime->cancel($overtime, $request->user());

        return back()->with('success', 'Pengajuan lembur dibatalkan.');
    }

    protected function ensureVisible(Request $request, AttendanceOvertime $overtime): void
    {
        $user = $request->user();

        if ($user->employee_id === $overtime->employee_id) {
            return;
        }

        if ($user->hasPermission('attendance.overtime.approve.hrd')) {
            $this->ensureRecordVisible($request, $overtime->employee_id);

            return;
        }

        if ($user->hasPermission('attendance.overtime.approve.supervisor') && $user->employee_id) {
            $employee = $overtime->employee;
            $unitIds = $user->scopedOrgUnitIds();

            if ($employee
                && ($this->overtime->resolveSupervisorId($employee) === $user->employee_id
                    || in_array($employee->org_unit_id, $unitIds, true))) {
                return;
            }
        }

        abort(403, 'Anda tidak memiliki akses ke pengajuan lembur ini.');
    }

    protected function assertCanApprove(Request $request, AttendanceOvertime $overtime): void
    {
        abort_unless(
            $request->user()->hasAnyPermission([
                'attendance.overtime.approve.supervisor',
                'attendance.overtime.approve.hrd',
            ]),
            403
        );
        abort_unless(
            $this->canApprove($request, $overtime),
            403,
            'Anda tidak memiliki hak untuk memutuskan lembur pegawai ini.'
        );
        $this->ensureVisible($request, $overtime);
    }

    protected function canApprove(Request $request, AttendanceOvertime $overtime): bool
    {
        $user = $request->user();

        if ($user->hasPermission('attendance.overtime.approve.hrd')) {
            return Employee::visibleTo($user)->whereKey($overtime->employee_id)->exists();
        }

        if ($user->hasPermission('attendance.overtime.approve.supervisor') && $user->employee_id) {
            $employee = $overtime->employee;
            if (! $employee) {
                return false;
            }

            $unitIds = $user->scopedOrgUnitIds();

            return $this->overtime->resolveSupervisorId($employee) === $user->employee_id
                || in_array($employee->org_unit_id, $unitIds, true);
        }

        return false;
    }

    protected function requireEmployee(Request $request): Employee
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            throw ValidationException::withMessages([
                'overtime' => 'Akun Anda belum terhubung dengan data pegawai.',
            ]);
        }

        return $employee;
    }
}
