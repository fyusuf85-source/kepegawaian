<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrTask extends Model
{
    protected $table = 'hr_tasks';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'completed_at' => 'datetime'];
    }

    public function workflow() { return $this->belongsTo(HrWorkflow::class, 'workflow_id'); }
    public function assignee() { return $this->belongsTo(Employee::class, 'assigned_employee_id'); }
}
