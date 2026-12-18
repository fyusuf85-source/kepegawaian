<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSurvey extends Model
{
    protected $table = 'staff_surveys';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['closes_on' => 'date'];
    }

    public function responses() { return $this->hasMany(StaffSurveyResponse::class, 'survey_id'); }
}
