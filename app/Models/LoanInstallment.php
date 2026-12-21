<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class LoanInstallment extends Model { protected $guarded=['id']; protected function casts(): array { return ['amount'=>'decimal:2','paid_at'=>'datetime']; } public function loan(): BelongsTo { return $this->belongsTo(Loan::class); } public function payrollPeriod(): BelongsTo { return $this->belongsTo(PayrollPeriod::class); } public function payrollRun(): BelongsTo { return $this->belongsTo(PayrollRun::class); } }
