@if($manage)
<details class="hr-box">
    <summary>Buat tugas</summary>
    <form method="POST" action="{{ route('hr-workspace.task') }}" class="hr-form">
        @csrf
        <label class="hr-field">Judul tugas <input name="title" required maxlength="180" value="{{ old('title') }}"></label>
        @include('hr-workspace.employee-select', ['name' => 'assigned_employee_id', 'label' => 'Penanggung jawab', 'required' => false])
        <label class="hr-field">Target selesai <input type="date" name="due_date" value="{{ old('due_date') }}"></label>
        <label class="hr-field">Catatan <textarea name="notes">{{ old('notes') }}</textarea></label>
        <button>Buat tugas</button>
    </form>
</details>
@endif
@if($manage)
<details class="hr-box">
    <summary>Dokumen, masa percobaan & sertifikat dalam 30 hari</summary>
    <h3>Dokumen</h3>
    @forelse($data['expiringDocuments'] as $document)
        <p><a href="{{ route('employees.show', $document->employee_id) }}#profil-documents">{{ $document->employee?->full_name }}</a> · {{ \App\Support\Format::date($document->expiry_date) }}</p>
    @empty<p>Tidak ada dokumen dalam rentang ini.</p>@endforelse
    <h3>Masa percobaan</h3>
    @forelse($data['probations'] as $person)
        <p><a href="{{ route('employees.show', $person) }}">{{ $person->full_name }}</a> · {{ \App\Support\Format::date($person->probation_end_date) }}</p>
    @empty<p>Tidak ada masa percobaan dalam rentang ini.</p>@endforelse
    <h3>Sertifikat</h3>
    @forelse($data['expiringTraining'] as $training)
        <p>{{ $training->employee?->full_name }} · {{ $training->title }} · {{ \App\Support\Format::date($training->expires_on) }}</p>
    @empty<p>Tidak ada sertifikat dalam rentang ini.</p>@endforelse
    <a href="{{ route('hr-workspace.index', ['tab' => 'training']) }}">Buka pelatihan</a>
</details>
@endif
<div class="hr-list">
    @forelse($data['tasks'] as $task)
        @include('hr-workspace.task-row', ['task' => $task])
    @empty
        <p class="hr-box">Belum ada tugas.</p>
    @endforelse
    {{ $data['tasks']->links() }}
</div>
