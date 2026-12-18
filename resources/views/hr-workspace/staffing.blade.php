<details class="hr-box">
    <summary>Atur target kebutuhan pegawai</summary>
    <form method="POST" action="{{ route('hr-workspace.plan') }}" class="hr-form">
        @csrf
        <label class="hr-field">Unit
            <select name="org_unit_id" required><option value="">Pilih unit</option>
                @foreach($units as $unit)<option value="{{ $unit->id }}">{{ $unit->name }}</option>@endforeach
            </select>
        </label>
        <label class="hr-field">Tahun <input type="number" name="year" min="2000" max="2100" value="{{ now('Asia/Jakarta')->year }}" required></label>
        <label class="hr-field">Target pegawai <input type="number" name="target_count" min="0" max="100000" required></label>
        <label class="hr-field">Catatan <textarea name="notes"></textarea></label>
        <button>Simpan target</button>
    </form>
</details>
<div class="hr-list">
@forelse($data['plans'] as $plan)
    @php($actual = (int) ($data['actuals'][$plan->org_unit_id] ?? 0))
    <article class="hr-box">
        <h3>{{ $plan->orgUnit?->name }} · {{ $plan->year }}</h3>
        <div class="hr-values">
            <div><span>Target</span><strong>{{ $plan->target_count }}</strong></div>
            <div><span>Aktif saat ini</span><strong>{{ $actual }}</strong></div>
            <div><span>Selisih target</span><strong>{{ $plan->target_count - $actual }}</strong></div>
        </div>
        @if($plan->notes)<p>{{ $plan->notes }}</p>@endif
    </article>
@empty
    <p class="hr-box">Belum ada rencana kebutuhan.</p>
@endforelse
{{ $data['plans']->links() }}
</div>
