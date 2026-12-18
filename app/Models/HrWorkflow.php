<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrWorkflow extends Model
{
    protected $table = 'hr_workflows';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['target_date' => 'date'];
    }

    public function employee() { return $this->belongsTo(Employee::class); }
    public function tasks() { return $this->hasMany(HrTask::class, 'workflow_id'); }
}
