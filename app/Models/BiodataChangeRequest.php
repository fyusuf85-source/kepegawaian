<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiodataChangeRequest extends Model
{
    protected $table = 'biodata_change_requests';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function employee() { return $this->belongsTo(Employee::class); }
}
