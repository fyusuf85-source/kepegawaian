@extends('layouts.app', [
    'title' => 'Pengajuan Lembur',
    'heading' => 'Ajukan Lembur',
    'subheading' => $employee->full_name.' - '.$employee->nip,
])

@section('content')
    <form method="POST" action="{{ route('overtime.store') }}"
          class="max-w-3xl space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @if($attendance)
            <input type="hidden" name="attendance_id" value="{{ $attendance->id }}">
        @endif

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700">Tanggal <span class="text-rose-600">*</span></label>
                <input type="date" name="work_date" value="{{ old('work_date', $workDate) }}" required
                       max="{{ now('Asia/Jakarta')->toDateString() }}"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('work_date')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Jumlah jam <span class="text-rose-600">*</span></label>
                <input type="number" name="hours" value="{{ old('hours', '1') }}" required step="0.5" min="0.5" max="12"
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('hours')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700">Alasan / uraian pekerjaan <span class="text-rose-600">*</span></label>
                <textarea name="reason" rows="4" required minlength="10" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('reason') }}</textarea>
                <p class="mt-1 text-xs text-slate-500">Minimal 10 karakter, jelaskan pekerjaan yang dikerjakan di luar jam kerja.</p>
                @error('reason')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="rounded-lg bg-amber-50 p-3 text-xs text-amber-900">
            Lembur yang disetujui dihitung otomatis pada payroll bila komponen gaji kode lembur aktif:
            jam pertama 1,5x dan jam berikutnya 2x upah per jam (upah bulanan / 173).
        </div>

        <div class="flex gap-3">
            <button class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Kirim Pengajuan</button>
            <a href="{{ route('overtime.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection
