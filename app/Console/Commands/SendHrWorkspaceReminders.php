<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\EmployeeTraining;
use App\Models\HrTask;
use App\Models\User;
use App\Services\ApprovalService;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendHrWorkspaceReminders extends Command
{
    protected $signature = 'hr:remind';
    protected $description = 'Kirim ringkasan pengingat HRD dan tugas harian';

    public function handle(NotificationService $notifications, ApprovalService $approvals): int
    {
        if (! \Illuminate\Support\Facades\Schema::hasTable('hr_tasks')) {
            $this->warn('Tabel Ruang HR belum tersedia.');
            return self::SUCCESS;
        }
        $today = now('Asia/Jakarta')->toDateString();
        $soon = now('Asia/Jakarta')->addDays(30)->toDateString();
        $taskDue = now('Asia/Jakarta')->addDays(3)->toDateString();
        $documents = EmployeeDocument::query()->whereBetween('expiry_date', [$today, $soon])->count();
        $probations = Employee::query()->where('is_active', true)->whereBetween('probation_end_date', [$today, $soon])->count();
        $certificates = EmployeeTraining::query()->whereBetween('expires_on', [$today, $soon])->count();
        $tasks = HrTask::query()->where('status', '!=', 'done')->whereDate('due_date', '<=', $taskDue)->count();
        $sent = 0;
        if ($documents + $probations + $certificates + $tasks > 0) {
            $sent += $notifications->sendToRole('hrd', 'hr_workspace', 'Ringkasan pengingat HRD',
                "$documents dokumen dan $certificates sertifikat mendekati kedaluwarsa, $probations masa percobaan berakhir dalam 30 hari, $tasks tugas jatuh tempo dalam 3 hari atau terlambat.",
                ['dedupe_key' => 'hr-overview-'.$today, 'hr_workspace_tab' => 'tasks']);
        }
        $dueTasks = HrTask::query()->with('assignee.user')->where('status', '!=', 'done')
            ->whereDate('due_date', '<=', $taskDue)->get();
        foreach ($dueTasks as $task) {
            if ($user = $task->assignee?->user) {
                if ($notifications->send($user, 'hr_workspace', 'Pengingat tugas', $task->title,
                    ['dedupe_key' => 'hr-task-'.$task->id.'-'.$today, 'hr_workspace_tab' => 'tasks'])) $sent++;
            }
        }
        User::query()->where('is_active', true)->chunkById(100, function ($users) use ($approvals, $notifications, $today, &$sent) {
            foreach ($users as $user) {
                $count = $approvals->pendingForUser($user)->count();
                if ($count && $notifications->send($user, 'hr_workspace', 'Persetujuan menunggu',
                    "$count pengajuan menunggu keputusan Anda.",
                    ['dedupe_key' => 'hr-approvals-'.$today, 'hr_workspace_tab' => 'approvals'])) $sent++;
            }
        });
        $this->info("Pengingat terkirim: $sent");
        return self::SUCCESS;
    }
}
