<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTraining extends Model
{
    protected $table = 'employee_trainings';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['completed_date' => 'date', 'expires_on' => 'date'];
    }

    public function employee() { return $this->belongsTo(Employee::class); }
}
