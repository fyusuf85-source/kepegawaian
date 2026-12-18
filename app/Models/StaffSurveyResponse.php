<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSurveyResponse extends Model
{
    protected $table = 'staff_survey_responses';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['rating' => 'integer'];
    }

}
