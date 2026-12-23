@extends('layouts.app', [
    'title' => 'Detail Lembur',
    'heading' => 'Detail Pengajuan Lembur',
    'subheading' => \App\Support\Format::date($overtime->work_date).' - '.$overtime->employee?->full_name,
])

@section('content')
    @php($statuses = \App\Models\AttendanceOvertime::statusLabels())

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Pegawai</p>
                    <p class="text-lg font-semibold text-slate-900">{{ $overtime->employee?->full_name }}</p>
                    <p class="text-xs text-slate-500">
                        {{ $overtime->employee?->nip }} &middot;
                        {{ $overtime->employee?->position?->name }} &middot;
                        {{ $overtime->employee?->orgUnit?->name }}
                    </p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                    {{ $statuses[$overtime->status] ?? $overtime->status }}
                </span>
            </div>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-slate-500">Tanggal</dt>
                    <dd class="font-medium">{{ \App\Support\Format::date($overtime->work_date) }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Jumlah jam</dt>
                    <dd class="font-medium">{{ $overtime->hours }} jam</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Pemutus</dt>
                    <dd class="font-medium">{{ $overtime->approver?->name ?? '-' }}</dd>
                    <dd class="text-xs text-slate-500">
                        {{ $overtime->approved_at ? 'Diputuskan '.\App\Support\Format::dateTime($overtime->approved_at) : 'Belum diputuskan' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Status payroll</dt>
                    <dd class="font-medium">{{ $overtime->payrollRun ? 'Sudah masuk payroll' : 'Belum masuk payroll' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Alasan / uraian pekerjaan</dt>
                    <dd class="mt-1 rounded-lg bg-slate-50 p-3 text-sm whitespace-pre-line">{{ $overtime->reason }}</dd>
                </div>
            </dl>
        </div>

        <div class="space-y-4">
            @if($canApprove)
                <form method="POST" action="{{ route('overtime.approve', $overtime) }}"
                      class="rounded-xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                    @csrf
                    <p class="text-sm font-semibold text-emerald-900">Setujui lembur</p>
                    <p class="mt-1 text-xs text-emerald-800">Lembur yang disetujui akan dihitung pada payroll periode terkait.</p>
                    <button class="mt-3 w-full rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                        Setujui Lembur
                    </button>
                </form>

                <form method="POST" action="{{ route('overtime.reject', $overtime) }}"
                      class="rounded-xl border border-rose-200 bg-rose-50 p-5 shadow-sm">
                    @csrf
                    <p class="text-sm font-semibold text-rose-900">Tolak pengajuan</p>
                    <textarea name="reason" rows="2" required minlength="5" placeholder="Alasan penolakan (wajib)"
                              class="mt-2 w-full rounded-lg border border-rose-300 px-3 py-2 text-sm">{{ old('reason') }}</textarea>
                    @error('reason')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    <button class="mt-2 w-full rounded-lg border border-rose-300 bg-white px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                        Tolak Lembur
                    </button>
                </form>
            @endif

            @if($canCancel)
                <form method="POST" action="{{ route('overtime.cancel', $overtime) }}">
                    @csrf
                    <button class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        Batalkan Pengajuan
                    </button>
                </form>
            @endif

            <a href="{{ route('overtime.index') }}" class="block text-center text-sm text-slate-600 hover:underline">Kembali ke daftar lembur</a>
        </div>
    </div>
@endsection
