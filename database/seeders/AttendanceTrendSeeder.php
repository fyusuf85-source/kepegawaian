<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\WorkShift;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AttendanceTrendSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::where('is_active', true)->get();
        $shift = WorkShift::first(); // Assuming at least one shift exists
        if ($employees->isEmpty() || !$shift) {
            return;
        }

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now('Asia/Jakarta')->subDays($i)->toDateString();
            foreach ($employees as $employee) {
                $exists = Attendance::where('employee_id', $employee->id)
                    ->where('work_date', $date)
                    ->exists();

                if (!$exists) {
                    $rand = rand(1, 10);
                    $status = 'hadir';
                    $checkInAt = Carbon::parse($date . ' 07:30:00');
                    $checkOutAt = Carbon::parse($date . ' 16:00:00');

                    if ($rand === 1) {
                        $status = 'terlambat';
                        $checkInAt = Carbon::parse($date . ' 08:15:00');
                    } elseif ($rand === 2) {
                        $status = 'izin';
                        $checkInAt = null;
                        $checkOutAt = null;
                    }

                    Attendance::create([
                        'employee_id' => $employee->id,
                        'shift_id' => $shift->id,
                        'work_date' => $date,
                        'status' => $status,
                        'check_in_at' => $checkInAt,
                        'check_out_at' => $checkOutAt,
                        'check_in_lat' => -6.200000,
                        'check_in_lng' => 106.816666,
                        'check_in_distance_m' => 10.5,
                        'source' => 'system',
                    ]);
                }
            }
        }
    }
}
