@if(auth()->user()->employee)
<details class="hr-box">
    <summary>Ajukan perubahan biodata saya</summary>
    <form method="POST" action="{{ route('hr-workspace.change') }}" class="hr-form">
        @csrf
        <label class="hr-field">Bagian yang diubah
            <select name="field" required>
                @foreach($data['fields'] as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
            </select>
        </label>
        <label class="hr-field">Nilai baru / rincian keluarga <textarea name="new_value" maxlength="1000" required>{{ old('new_value') }}</textarea></label>
        <label class="hr-field">Alasan <textarea name="reason" maxlength="2000" required>{{ old('reason') }}</textarea></label>
        <p>Perubahan keluarga yang disetujui dicatat untuk ditindaklanjuti HRD pada profil pegawai.</p>
        <button>Kirim pengajuan</button>
    </form>
</details>
@endif
<div class="hr-list">
@forelse($data['changes'] as $change)
    <article class="hr-box">
        <h3>{{ $change->employee?->full_name }} · {{ $data['fields'][$change->field] ?? $change->field }}</h3>
        <p>Status {{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$change->status] ?? $change->status }}</p>
        <dl class="hr-values"><div><dt>Sebelumnya</dt><dd>{{ $change->old_value ?? '—' }}</dd></div>
            <div><dt>Usulan</dt><dd>{{ $change->new_value }}</dd></div>
            <div><dt>Alasan</dt><dd>{{ $change->reason }}</dd></div></dl>
        @if($change->review_note)<p>Catatan HRD · {{ $change->review_note }}</p>@endif
        @if($manage && $change->status === 'pending')
            <form method="POST" action="{{ route('hr-workspace.review-change', $change) }}" class="hr-form">
                @csrf @method('PATCH')
                <label class="hr-field">Catatan pemeriksaan <input name="review_note" maxlength="2000"></label>
                <div class="hr-inline">
                    <button name="decision" value="approved">Setujui</button>
                    <button name="decision" value="rejected" class="secondary">Tolak</button>
                </div>
            </form>
        @endif
    </article>
@empty
    <p class="hr-box">Belum ada pengajuan biodata.</p>
@endforelse
{{ $data['changes']->links() }}
</div>
