<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TaxWithholdingSlip extends Model { protected $guarded=['id']; protected function casts(): array { return ['gross_income'=>'decimal:2','job_expense'=>'decimal:2','pension_contribution'=>'decimal:2','net_income'=>'decimal:2','ptkp_amount'=>'decimal:2','taxable_income'=>'decimal:2','annual_tax_amount'=>'decimal:2','tax_paid_to_date'=>'decimal:2','tax_adjustment'=>'decimal:2','exported_at'=>'datetime']; } public function employee(): BelongsTo { return $this->belongsTo(Employee::class); } }
