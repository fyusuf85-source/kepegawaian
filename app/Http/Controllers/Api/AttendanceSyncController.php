<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceSyncEvent;
use App\Models\Employee;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceSyncController extends Controller
{
    public function __construct(private readonly AttendanceService $attendance) {}

    public function sync(Request $request): JsonResponse
    {
        $data = $request->validate([
            'device_id' => ['required', 'string', 'max:100'],
            'events' => ['required', 'array', 'min:1', 'max:500'],
            'events.*.event_id' => ['required', 'string', 'max:150'],
            'events.*.pin' => ['required', 'string', 'max:100'],
            'events.*.timestamp' => ['required', 'date'],
            'events.*.verification' => ['nullable', 'string', 'max:30'],
        ]);
        $result = ['processed' => 0, 'duplicate' => 0, 'failed' => []];
        foreach ($data['events'] as $event) {
            try { $status = $this->processEvent((string) $data['device_id'], $event); $result[$status]++; }
            catch (\Throwable $e) { $result['failed'][] = ['event_id' => $event['event_id'], 'message' => $e->getMessage()]; }
        }
        return response()->json($result);
    }

    private function processEvent(string $deviceId, array $event): string
    {
        if (AttendanceSyncEvent::query()->where('device_id', $deviceId)->where('event_id', $event['event_id'])->exists()) return 'duplicate';
        $employee = Employee::query()->where('nip', $event['pin'])->where('is_active', true)->firstOrFail();
        $at = Carbon::parse($event['timestamp'], 'Asia/Jakarta'); $date = $at->toDateString();
        $resolved = $this->attendance->resolveSchedule($employee, $date); $shift = $resolved['shift'];
        abort_unless($shift, 422, 'Shift pegawai tidak ditemukan.');
        DB::transaction(function () use ($deviceId, $event, $employee, $at, $date, $resolved, $shift): void {
            $row = Attendance::query()->where('employee_id', $employee->id)->whereDate('work_date', $date)->where('shift_id', $shift->id)->lockForUpdate()->first();
            if (! $row) $row = new Attendance(['employee_id' => $employee->id, 'work_date' => $date, 'shift_id' => $shift->id, 'schedule_assignment_id' => $resolved['assignment']?->id, 'work_location_id' => $resolved['location']?->id]);
            if (! $row->check_in_at) { $row->check_in_at = $at->utc(); $row->source = 'device'; $row->check_in_idempotency_key = 'device-'.$deviceId.'-'.$event['event_id']; $row->status = 'hadir'; }
            elseif (! $row->check_out_at) { $row->check_out_at = $at->utc(); $row->source = 'device'; $row->check_out_idempotency_key = 'device-'.$deviceId.'-'.$event['event_id']; $row->work_minutes = max(0, $row->check_in_at->diffInMinutes($row->check_out_at, false) - $shift->break_minutes); }
            $row->save();
            AttendanceSyncEvent::create(['device_id' => $deviceId, 'event_id' => $event['event_id'], 'pin' => $event['pin'], 'employee_id' => $employee->id, 'scanned_at' => $at->utc(), 'verification' => $event['verification'] ?? null, 'status' => 'processed']);
        });
        return 'processed';
    }
}
