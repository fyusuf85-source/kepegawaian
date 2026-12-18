<article class="hr-item">
    <div>
        <strong>{{ $task->title }}</strong>
        <p>{{ $task->assignee?->full_name ?? 'Belum ditugaskan' }}
            @if($task->workflow) · {{ ucfirst($task->workflow->type) }} {{ $task->workflow->employee?->full_name }} @endif
        </p>
        <p>Target {{ \App\Support\Format::date($task->due_date) }}
            @if($task->due_date && $task->due_date->lt(now('Asia/Jakarta')->startOfDay()) && $task->status !== 'done') · <b>Terlambat</b> @endif
        </p>
        @if($task->notes)<p>{{ $task->notes }}</p>@endif
    </div>
    <form method="POST" action="{{ route('hr-workspace.task-status', $task) }}" class="hr-inline">
        @csrf @method('PATCH')
        <label>Status
            <select name="status">
                @foreach(['todo' => 'Belum dikerjakan', 'in_progress' => 'Diproses', 'done' => 'Selesai'] as $value => $label)
                    <option value="{{ $value }}" @selected($task->status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button>Simpan</button>
    </form>
    @if($manage)
        <details class="hr-task-edit">
            <summary>Ubah tugas</summary>
            <form method="POST" action="{{ route('hr-workspace.task-update', $task) }}" class="hr-form">
                @csrf @method('PATCH')
                <label class="hr-field">Judul <input name="title" value="{{ $task->title }}" maxlength="180" required></label>
                <label class="hr-field">Penanggung jawab
                    <select name="assigned_employee_id"><option value="">Belum ditugaskan</option>
                        @foreach($employees as $person)
                            <option value="{{ $person->id }}" @selected($task->assigned_employee_id == $person->id)>{{ $person->full_name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="hr-field">Target selesai <input type="date" name="due_date" value="{{ $task->due_date?->toDateString() }}"></label>
                <label class="hr-field">Catatan <textarea name="notes">{{ $task->notes }}</textarea></label>
                <button>Simpan perubahan</button>
            </form>
        </details>
    @endif
</article>
