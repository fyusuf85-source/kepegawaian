<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Loan;
use App\Models\Reimbursement;
use App\Models\User;
use App\Services\FinanceService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinanceController extends Controller
{
    public function __construct(private readonly FinanceService $finance) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $employee = $user->employee;

        $reimbursements = $this->scopeFinanceQuery(
            Reimbursement::query()->with('employee:id,full_name,org_unit_id'),
            $user,
            'reimbursement.view.all',
            'reimbursement.approve.supervisor',
            'reimbursement.approve.hrd'
        )->latest()->paginate(15, ['*'], 'reimbursement_page');

        $loans = $this->scopeFinanceQuery(
            Loan::query()->with('employee:id,full_name,org_unit_id'),
            $user,
            'loan.view.all',
            'loan.approve.supervisor',
            'loan.approve.hrd'
        )->latest()->paginate(15, ['*'], 'loan_page');

        return view('finance.index', compact('reimbursements', 'loans', 'employee'));
    }

    public function storeReimbursement(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee, 403, 'Akun Anda belum terhubung dengan data pegawai.');

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'amount' => 'required|numeric|min:1000',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $request->file('attachment')?->store('finance/reimbursement');

        $this->finance->submitReimbursement($employee, $data, $path, $request->user());

        return redirect()->route('finance.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function approveReimbursement(Request $request, Reimbursement $reimbursement): RedirectResponse
    {
        $user = $request->user();

        if ($reimbursement->status === 'menunggu_atasan') {
            abort_unless($user->hasPermission('reimbursement.approve.supervisor'), 403, 'Anda tidak memiliki hak persetujuan atasan.');
            $this->finance->approveReimbursementBySupervisor($reimbursement, $user);
        } elseif ($reimbursement->status === 'menunggu_hrd') {
            abort_unless($user->hasPermission('reimbursement.approve.hrd'), 403, 'Anda tidak memiliki hak verifikasi HRD.');
            $this->finance->approveReimbursementByHrd($reimbursement, $user);
        } else {
            return back()->withErrors(['reimbursement' => 'Pengajuan tidak berada pada status menunggu persetujuan.']);
        }

        return back()->with('success', 'Pengajuan reimbursement disetujui.');
    }

    public function reimbursementAttachment(Request $request, Reimbursement $reimbursement): StreamedResponse
    {
        $user = $request->user();
        $employeeId = $user->employee_id;

        $allowed = $employeeId !== null && $employeeId === $reimbursement->employee_id;

        if (! $allowed && ($user->hasPermission('reimbursement.view.all') || $user->hasPermission('reimbursement.approve.hrd'))) {
            $allowed = true;
        }

        if (! $allowed && $user->hasPermission('reimbursement.approve.supervisor')) {
            $unitIds = $user->scopedOrgUnitIds();
            $allowed = ($employeeId !== null && $employeeId === $reimbursement->supervisor_id)
                || ($unitIds !== [] && Employee::query()->whereKey($reimbursement->employee_id)->whereIn('org_unit_id', $unitIds)->exists());
        }

        abort_unless($allowed, 403, 'Anda tidak memiliki akses ke lampiran pengajuan ini.');

        abort_unless(
            $reimbursement->attachment_path && Storage::disk('local')->exists($reimbursement->attachment_path),
            404,
            'Lampiran tidak ditemukan.'
        );

        return Storage::disk('local')->download($reimbursement->attachment_path);
    }

    public function storeLoan(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;
        abort_unless($employee, 403, 'Akun Anda belum terhubung dengan data pegawai.');

        $data = $request->validate([
            'amount' => 'required|numeric|min:10000',
            'tenor_months' => 'required|integer|min:1|max:24',
            'reason' => 'required|string',
        ]);

        $this->finance->submitLoan($employee, $data, $request->user());

        return redirect()->route('finance.index')->with('success', 'Pengajuan pinjaman berhasil dikirim.');
    }

    public function approveLoan(Request $request, Loan $loan): RedirectResponse
    {
        $user = $request->user();

        if ($loan->status === 'menunggu_atasan') {
            abort_unless($user->hasPermission('loan.approve.supervisor'), 403, 'Anda tidak memiliki hak persetujuan atasan.');
            $this->finance->approveLoanBySupervisor($loan, $user);
        } elseif ($loan->status === 'menunggu_hrd') {
            abort_unless($user->hasPermission('loan.approve.hrd'), 403, 'Anda tidak memiliki hak verifikasi HRD.');
            $this->finance->approveLoanByHrd($loan, $user);
        } else {
            return back()->withErrors(['loan' => 'Pengajuan pinjaman tidak berada pada status menunggu persetujuan.']);
        }

        return back()->with('success', 'Pengajuan pinjaman disetujui.');
    }

    public function reject(Request $request, string $type, int $id): RedirectResponse
    {
        abort_unless(in_array($type, ['reimbursement', 'loan'], true), 404);

        $request->validate(['reason' => 'required|string|max:1000']);
        $actor = $request->user();

        if ($type === 'reimbursement') {
            $reimbursement = Reimbursement::findOrFail($id);
            $requiredPermission = $reimbursement->status === 'menunggu_atasan'
                ? 'reimbursement.approve.supervisor'
                : 'reimbursement.approve.hrd';
            abort_unless($actor->hasPermission($requiredPermission), 403, 'Anda tidak memiliki hak menolak pengajuan ini.');

            $this->finance->rejectReimbursement($reimbursement, $actor, (string) $request->input('reason'));
        } else {
            $loan = Loan::findOrFail($id);
            $requiredPermission = $loan->status === 'menunggu_atasan'
                ? 'loan.approve.supervisor'
                : 'loan.approve.hrd';
            abort_unless($actor->hasPermission($requiredPermission), 403, 'Anda tidak memiliki hak menolak pengajuan ini.');

            $this->finance->rejectLoan($loan, $actor, (string) $request->input('reason'));
        }

        return back()->with('success', 'Pengajuan ditolak.');
    }

    private function scopeFinanceQuery(
        Builder $query,
        User $user,
        string $viewAllPermission,
        string $supervisorPermission,
        string $hrdPermission
    ): Builder {
        if ($user->hasPermission($viewAllPermission) || $user->hasPermission($hrdPermission)) {
            return $query;
        }

        $selfEmployeeId = $user->employee_id ?? 0;

        if ($user->hasPermission($supervisorPermission)) {
            $unitIds = $user->scopedOrgUnitIds();

            return $query->where(function (Builder $q) use ($selfEmployeeId, $unitIds) {
                $q->where('employee_id', $selfEmployeeId)
                    ->orWhere('supervisor_id', $selfEmployeeId);

                if ($unitIds !== []) {
                    $q->orWhereIn('employee_id', Employee::query()->whereIn('org_unit_id', $unitIds)->select('id'));
                }
            });
        }

        return $query->where('employee_id', $selfEmployeeId);
    }
}
