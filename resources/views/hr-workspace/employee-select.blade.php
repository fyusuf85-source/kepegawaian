<label class="hr-field">{{ $label ?? 'Pegawai' }}
    <select name="{{ $name ?? 'employee_id' }}" @required($required ?? true)>
        <option value="">{{ ($required ?? true) ? 'Pilih pegawai' : 'Belum ditugaskan' }}</option>
        @foreach($employees as $person)
            <option value="{{ $person->id }}">{{ $person->full_name }} · {{ $person->nip }}</option>
        @endforeach
    </select>
</label>
