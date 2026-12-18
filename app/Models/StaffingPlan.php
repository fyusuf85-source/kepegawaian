<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffingPlan extends Model
{
    protected $table = 'staffing_plans';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['year' => 'integer', 'target_count' => 'integer'];
    }

    public function orgUnit() { return $this->belongsTo(OrgUnit::class); }
}
