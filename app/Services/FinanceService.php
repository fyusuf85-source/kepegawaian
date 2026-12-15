<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Loan;
use App\Models\Reimbursement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinanceService
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function submitReimbursement(Employee $employee, array $data, ?string $attachmentPath, User $actor): Reimbursement
    {
        return DB::transaction(function () use ($employee, $data, $attachmentPath) {
            $supervisorId = $this->resolveSupervisorId($employee);
            $supervisorUser = $this->activeUserForEmployee($supervisorId);

            $reimbursement = Reimbursement::create([
                'employee_id' => $employee->id,
                'supervisor_id' => $supervisorId,
                'title' => $data['title'],
                'amount' => $data['amount'],
                'expense_date' => $data['expense_date'],
                'description' => $data['description'] ?? null,
                'attachment_path' => $attachmentPath,
                'status' => $supervisorUser ? 'menunggu_atasan' : 'menunggu_hrd',
            ]);

            if ($supervisorUser) {
                $this->notifications->send(
                    $supervisorUser,
                    'approval',
                    'Persetujuan Reimbursement',
                    'Pengajuan reimbursement baru dari '.$employee->full_name.' menunggu persetujuan Anda.'
                );
            } else {
                $this->notifications->sendToPermission(
                    'reimbursement.approve.hrd',
                    'approval',
                    'Verifikasi Reimbursement HRD',
                    'Pengajuan reimbursement baru dari '.$employee->full_name.' menunggu verifikasi HRD.'
                );
            }

            return $reimbursement;
        });
    }

    public function approveReimbursementBySupervisor(Reimbursement $reimbursement, User $actor, ?string $notes = null): Reimbursement
    {
        return DB::transaction(function () use ($reimbursement, $actor) {
            $reimbursement = Reimbursement::query()->with('employee')->lockForUpdate()->findOrFail($reimbursement->id);
            if ($reimbursement->status !== 'menunggu_atasan') {
                throw ValidationException::withMessages(['reimbursement' => 'Pengajuan tidak dalam status menunggu atasan.']);
            }
            $this->assertNotSelf($reimbursement->employee_id, $actor, 'reimbursement');
            $this->assertSupervisorAuthority($reimbursement->employee, $reimbursement->supervisor_id, $actor, 'reimbursement.approve.supervisor', 'reimbursement');

            $reimbursement->update([
                'status' => 'menunggu_hrd',
                'approved_by_supervisor_id' => $actor->employee_id,
                'approved_by_supervisor_at' => now(),
            ]);

            $this->notifications->sendToPermission(
                'reimbursement.approve.hrd',
                'approval',
                'Verifikasi Reimbursement HRD',
                'Reimbursement '.$reimbursement->title.' telah disetujui atasan dan menunggu verifikasi HRD.'
            );

            return $reimbursement;
        });
    }

    public function approveReimbursementByHrd(Reimbursement $reimbursement, User $actor, ?string $notes = null): Reimbursement
    {
        return DB::transaction(function () use ($reimbursement, $actor) {
            $reimbursement = Reimbursement::query()->with('employee.user')->lockForUpdate()->findOrFail($reimbursement->id);
            if ($reimbursement->status !== 'menunggu_hrd') {
                throw ValidationException::withMessages(['reimbursement' => 'Pengajuan tidak dalam status menunggu HRD.']);
            }
            $this->assertNotSelf($reimbursement->employee_id, $actor, 'reimbursement');
            if (! $actor->hasPermission('reimbursement.approve.hrd')) {
                throw ValidationException::withMessages(['reimbursement' => 'Anda tidak memiliki wewenang verifikasi HRD.']);
            }

            $reimbursement->update([
                'status' => 'disetujui',
                'approved_by_hrd_id' => $actor->id,
                'approved_by_hrd_at' => now(),
            ]);

            if ($reimbursement->employee?->user) {
                $this->notifications->send(
                    $reimbursement->employee->user,
                    'info',
                    'Reimbursement Disetujui',
                    'Pengajuan reimbursement '.$reimbursement->title.' telah disetujui.'
                );
            }

            return $reimbursement;
        });
    }

    public function rejectReimbursement(Reimbursement $reimbursement, User $actor, string $reason): Reimbursement
    {
        if (trim($reason) === '') {
            throw ValidationException::withMessages(['reason' => 'Alasan penolakan wajib diisi.']);
        }

        return DB::transaction(function () use ($reimbursement, $actor, $reason) {
            $reimbursement = Reimbursement::query()->with('employee.user')->lockForUpdate()->findOrFail($reimbursement->id);
            if (! in_array($reimbursement->status, ['menunggu_atasan', 'menunggu_hrd'], true)) {
                throw ValidationException::withMessages(['reimbursement' => 'Pengajuan sudah selesai diproses.']);
            }
            $this->assertNotSelf($reimbursement->employee_id, $actor, 'reimbursement');

            if ($reimbursement->status === 'menunggu_atasan') {
                $this->assertSupervisorAuthority($reimbursement->employee, $reimbursement->supervisor_id, $actor, 'reimbursement.approve.supervisor', 'reimbursement');
            } elseif (! $actor->hasPermission('reimbursement.approve.hrd')) {
                throw ValidationException::withMessages(['reimbursement' => 'Anda tidak berwenang menolak pada tahap HRD.']);
            }

            $reimbursement->update([
                'status' => 'ditolak',
                'rejection_reason' => $reason,
            ]);

            if ($reimbursement->employee?->user) {
                $this->notifications->send(
                    $reimbursement->employee->user,
                    'info',
                    'Reimbursement Ditolak',
                    'Pengajuan reimbursement '.$reimbursement->title.' ditolak: '.$reason
                );
            }

            return $reimbursement;
        });
    }

    public function submitLoan(Employee $employee, array $data, User $actor): Loan
    {
        return DB::transaction(function () use ($employee, $data) {
            $supervisorId = $this->resolveSupervisorId($employee);
            $supervisorUser = $this->activeUserForEmployee($supervisorId);
            $tenor = (int) $data['tenor_months'];
            $amount = (float) $data['amount'];
            $monthly = round($amount / max(1, $tenor), 2);

            $loan = Loan::create([
                'employee_id' => $employee->id,
                'supervisor_id' => $supervisorId,
                'amount' => $amount,
                'tenor_months' => $tenor,
                'monthly_installment' => $monthly,
                'reason' => $data['reason'],
                'status' => $supervisorUser ? 'menunggu_atasan' : 'menunggu_hrd',
            ]);

            if ($supervisorUser) {
                $this->notifications->send(
                    $supervisorUser,
                    'approval',
                    'Persetujuan Pinjaman / Kasbon',
                    'Pengajuan pinjaman baru dari '.$employee->full_name.' menunggu persetujuan Anda.'
                );
            } else {
                $this->notifications->sendToPermission(
                    'loan.approve.hrd',
                    'approval',
                    'Verifikasi Pinjaman HRD',
                    'Pengajuan pinjaman baru dari '.$employee->full_name.' menunggu verifikasi HRD.'
                );
            }

            return $loan;
        });
    }

    public function approveLoanBySupervisor(Loan $loan, User $actor): Loan
    {
        return DB::transaction(function () use ($loan, $actor) {
            $loan = Loan::query()->with('employee')->lockForUpdate()->findOrFail($loan->id);
            if ($loan->status !== 'menunggu_atasan') {
                throw ValidationException::withMessages(['loan' => 'Pengajuan pinjaman tidak dalam status menunggu atasan.']);
            }
            $this->assertNotSelf($loan->employee_id, $actor, 'loan');
            $this->assertSupervisorAuthority($loan->employee, $loan->supervisor_id, $actor, 'loan.approve.supervisor', 'loan');

            $loan->update([
                'status' => 'menunggu_hrd',
                'approved_by_supervisor_id' => $actor->employee_id,
                'approved_by_supervisor_at' => now(),
            ]);

            $this->notifications->sendToPermission(
                'loan.approve.hrd',
                'approval',
                'Verifikasi Pinjaman HRD',
                'Pengajuan pinjaman sebesar Rp '.number_format((float) $loan->amount, 0, ',', '.').' telah disetujui atasan.'
            );

            return $loan;
        });
    }

    public function approveLoanByHrd(Loan $loan, User $actor): Loan
    {
        return DB::transaction(function () use ($loan, $actor) {
            $loan = Loan::query()->with('employee.user')->lockForUpdate()->findOrFail($loan->id);
            if ($loan->status !== 'menunggu_hrd') {
                throw ValidationException::withMessages(['loan' => 'Pengajuan pinjaman tidak dalam status menunggu HRD.']);
            }
            $this->assertNotSelf($loan->employee_id, $actor, 'loan');
            if (! $actor->hasPermission('loan.approve.hrd')) {
                throw ValidationException::withMessages(['loan' => 'Anda tidak memiliki wewenang verifikasi HRD.']);
            }

            $loan->update([
                'status' => 'disetujui',
                'approved_by_hrd_id' => $actor->id,
                'approved_by_hrd_at' => now(),
                'paid_installments' => 0,
            ]);

            if ($loan->employee?->user) {
                $this->notifications->send(
                    $loan->employee->user,
                    'info',
                    'Pinjaman Disetujui',
                    'Pengajuan pinjaman sebesar Rp '.number_format((float) $loan->amount, 0, ',', '.').' telah disetujui.'
                );
            }

            return $loan;
        });
    }

    public function rejectLoan(Loan $loan, User $actor, string $reason): Loan
    {
        if (trim($reason) === '') {
            throw ValidationException::withMessages(['reason' => 'Alasan penolakan wajib diisi.']);
        }

        return DB::transaction(function () use ($loan, $actor, $reason) {
            $loan = Loan::query()->with('employee.user')->lockForUpdate()->findOrFail($loan->id);
            if (! in_array($loan->status, ['menunggu_atasan', 'menunggu_hrd'], true)) {
                throw ValidationException::withMessages(['loan' => 'Pengajuan sudah selesai diproses.']);
            }
            $this->assertNotSelf($loan->employee_id, $actor, 'loan');

            if ($loan->status === 'menunggu_atasan') {
                $this->assertSupervisorAuthority($loan->employee, $loan->supervisor_id, $actor, 'loan.approve.supervisor', 'loan');
            } elseif (! $actor->hasPermission('loan.approve.hrd')) {
                throw ValidationException::withMessages(['loan' => 'Anda tidak berwenang menolak pada tahap HRD.']);
            }

            $loan->update([
                'status' => 'ditolak',
                'rejection_reason' => $reason,
            ]);

            if ($loan->employee?->user) {
                $this->notifications->send(
                    $loan->employee->user,
                    'info',
                    'Pinjaman Ditolak',
                    'Pengajuan pinjaman ditolak: '.$reason
                );
            }

            return $loan;
        });
    }

    private function resolveSupervisorId(Employee $employee): ?int
    {
        $latestAssignment = $employee->assignments()->latest('effective_from')->first();

        return $latestAssignment?->direct_supervisor_id ?? $employee->direct_supervisor_id;
    }

    private function activeUserForEmployee(?int $employeeId): ?User
    {
        if (! $employeeId) {
            return null;
        }

        return User::query()->where('employee_id', $employeeId)->where('is_active', true)->first();
    }

    private function assertNotSelf(int $ownerEmployeeId, User $actor, string $errorKey): void
    {
        if ($actor->employee_id && $actor->employee_id === $ownerEmployeeId) {
            throw ValidationException::withMessages([$errorKey => 'Anda tidak dapat memproses persetujuan pengajuan Anda sendiri.']);
        }
    }

    private function assertSupervisorAuthority(?Employee $employee, ?int $supervisorId, User $actor, string $permission, string $errorKey): void
    {
        if (! $actor->hasPermission($permission)) {
            throw ValidationException::withMessages([$errorKey => 'Anda tidak memiliki hak persetujuan atasan.']);
        }

        $isDirectSupervisor = $supervisorId && $actor->employee_id === $supervisorId;
        $isUnitHead = $employee && $employee->org_unit_id && in_array($employee->org_unit_id, $actor->scopedOrgUnitIds(), true);

        if (! $isDirectSupervisor && ! $isUnitHead) {
            throw ValidationException::withMessages([$errorKey => 'Anda hanya dapat memproses pengajuan pegawai dalam lingkup atasan/unit Anda.']);
        }
    }
}
