<?php

namespace App\Services;

use App\Models\AttendanceOvertime;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OvertimeService
{
    public function __construct(private readonly NotificationService $notifications)
    {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function submit(Employee $employee, array $data, User $actor): AttendanceOvertime
    {
        $supervisorId = $this->resolveSupervisorId($employee);
        $supervisorUser = $supervisorId
            ? User::query()->where('employee_id', $supervisorId)->where('is_active', true)->first()
            : null;

        $overtime = AttendanceOvertime::create([
            'employee_id' => $employee->id,
            'attendance_id' => $data['attendance_id'] ?? null,
            'work_date' => $data['work_date'],
            'hours' => $data['hours'],
            'status' => 'menunggu',
            'reason' => $data['reason'],
        ]);

        if ($supervisorUser) {
            $this->notifications->send(
                $supervisorUser,
                'attendance_overtime',
                'Lembur menunggu persetujuan',
                $employee->full_name.' mengajukan lembur '.$overtime->hours.' jam tanggal '
                    .$overtime->work_date->toDateString().'.',
                ['overtime_id' => $overtime->id, 'dedupe_key' => 'overtime-'.$overtime->id.'-supervisor']
            );
        } else {
            $this->notifications->sendToPermission(
                'attendance.overtime.approve.hrd',
                'attendance_overtime',
                'Lembur menunggu persetujuan',
                $employee->full_name.' mengajukan lembur '.$overtime->hours.' jam tanggal '
                    .$overtime->work_date->toDateString().'.',
                ['overtime_id' => $overtime->id, 'dedupe_key' => 'overtime-'.$overtime->id.'-hrd']
            );
        }

        return $overtime;
    }

    public function approve(AttendanceOvertime $overtime, User $actor): void
    {
        DB::transaction(function () use ($overtime, $actor): void {
            $record = AttendanceOvertime::query()->lockForUpdate()->findOrFail($overtime->id);

            if ($record->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'overtime' => 'Pengajuan lembur tidak dalam status menunggu.',
                ]);
            }

            if ($actor->employee_id && $actor->employee_id === $record->employee_id) {
                throw ValidationException::withMessages([
                    'overtime' => 'Anda tidak dapat menyetujui pengajuan lembur sendiri.',
                ]);
            }

            $record->update([
                'status' => 'disetujui',
                'approved_by' => $actor->id,
                'approved_at' => now(),
            ]);

            $this->notifyEmployee(
                $record->employee_id,
                'Lembur disetujui',
                'Pengajuan lembur tanggal '.$record->work_date->toDateString()
                    .' ('.$record->hours.' jam) telah disetujui dan akan dihitung pada payroll.'
            );
        });
    }

    public function reject(AttendanceOvertime $overtime, User $actor, string $reason): void
    {
        if (trim($reason) === '') {
            throw ValidationException::withMessages(['reason' => 'Alasan penolakan wajib diisi.']);
        }

        DB::transaction(function () use ($overtime, $actor, $reason): void {
            $record = AttendanceOvertime::query()->lockForUpdate()->findOrFail($overtime->id);

            if ($record->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'overtime' => 'Pengajuan lembur tidak dalam status menunggu.',
                ]);
            }

            if ($actor->employee_id && $actor->employee_id === $record->employee_id) {
                throw ValidationException::withMessages([
                    'overtime' => 'Anda tidak dapat menolak pengajuan lembur sendiri.',
                ]);
            }

            $record->update([
                'status' => 'ditolak',
                'approved_by' => $actor->id,
                'approved_at' => now(),
            ]);

            $this->notifyEmployee(
                $record->employee_id,
                'Lembur ditolak',
                'Pengajuan lembur tanggal '.$record->work_date->toDateString()
                    .' ditolak. Alasan: '.$reason
            );
        });
    }

    public function cancel(AttendanceOvertime $overtime, User $actor): void
    {
        DB::transaction(function () use ($overtime, $actor): void {
            $record = AttendanceOvertime::query()->lockForUpdate()->findOrFail($overtime->id);

            if ($actor->employee_id !== $record->employee_id) {
                throw ValidationException::withMessages([
                    'overtime' => 'Hanya pemilik pengajuan yang dapat membatalkan lembur.',
                ]);
            }

            if ($record->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'overtime' => 'Hanya pengajuan berstatus menunggu yang dapat dibatalkan.',
                ]);
            }

            $record->update(['status' => 'dibatalkan']);
        });
    }

    public function resolveSupervisorId(Employee $employee): ?int
    {
        $assignment = $employee->assignments()->first();

        return $assignment?->direct_supervisor_id ?? $employee->direct_supervisor_id;
    }

    protected function notifyEmployee(int $employeeId, string $title, string $message): void
    {
        $user = User::query()->where('employee_id', $employeeId)->where('is_active', true)->first();

        if ($user) {
            $this->notifications->send($user, 'attendance_overtime', $title, $message);
        }
    }
}
