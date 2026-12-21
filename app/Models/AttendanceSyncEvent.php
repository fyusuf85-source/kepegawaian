<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AttendanceSyncEvent extends Model { protected $guarded=['id']; protected function casts(): array { return ['scanned_at'=>'datetime']; } }
