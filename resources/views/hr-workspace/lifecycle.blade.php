<details class="hr-box">
    <summary>Buat checklist pegawai</summary>
    <form method="POST" action="{{ route('hr-workspace.workflow') }}" class="hr-form">
        @csrf
        @include('hr-workspace.employee-select')
        <label class="hr-field">Jenis proses
            <select name="type" required><option value="onboarding">Onboarding</option><option value="offboarding">Offboarding</option></select>
        </label>
        @include('hr-workspace.employee-select', ['name' => 'assigned_employee_id', 'label' => 'Penanggung jawab', 'required' => false])
        <label class="hr-field">Target selesai <input type="date" name="target_date"></label>
        <label class="hr-field">Catatan <textarea name="notes"></textarea></label>
        <button>Buat checklist</button>
    </form>
</details>
<div class="hr-list">
    @forelse($data['workflows'] as $workflow)
        <section class="hr-box">
            <h3>{{ ucfirst($workflow->type) }} · {{ $workflow->employee?->full_name }}</h3>
            <p>Target {{ \App\Support\Format::date($workflow->target_date) }} · {{ $workflow->tasks->where('status', 'done')->count() }}/{{ $workflow->tasks->count() }} selesai</p>
            @if($workflow->notes)<p>{{ $workflow->notes }}</p>@endif
            <div class="hr-list">
                @foreach($workflow->tasks as $task)
                    @include('hr-workspace.task-row', ['task' => $task])
                @endforeach
            </div>
        </section>
    @empty
        <p class="hr-box">Belum ada checklist.</p>
    @endforelse
    {{ $data['workflows']->links() }}
</div>
