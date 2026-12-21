<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class AttendanceOvertime extends Model { protected $guarded=['id']; protected function casts(): array { return ['work_date'=>'date','hours'=>'decimal:2','approved_at'=>'datetime']; } public function employee(): BelongsTo { return $this->belongsTo(Employee::class); } public function attendance(): BelongsTo { return $this->belongsTo(Attendance::class); } public function payrollRun(): BelongsTo { return $this->belongsTo(PayrollRun::class); } }
