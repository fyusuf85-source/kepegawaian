@csrf
@if(isset($training)) @method('PATCH') @endif
@if(! isset($training))
    @include('hr-workspace.employee-select')
@endif
<label class="hr-field">Nama pelatihan <input name="title" required maxlength="180" value="{{ $training->title ?? old('title') }}"></label>
<label class="hr-field">Penyelenggara <input name="provider" maxlength="150" value="{{ $training->provider ?? '' }}"></label>
<label class="hr-field">Tanggal selesai <input type="date" name="completed_date" required value="{{ isset($training) ? $training->completed_date?->toDateString() : old('completed_date') }}"></label>
<label class="hr-field">Berlaku sampai <input type="date" name="expires_on" value="{{ isset($training) ? $training->expires_on?->toDateString() : old('expires_on') }}"></label>
<label class="hr-field">Nomor sertifikat <input name="certificate_number" maxlength="100" value="{{ $training->certificate_number ?? '' }}"></label>
<label class="hr-field">Catatan <textarea name="notes">{{ $training->notes ?? '' }}</textarea></label>
<button>Simpan pelatihan</button>
