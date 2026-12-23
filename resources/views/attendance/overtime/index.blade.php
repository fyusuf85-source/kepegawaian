@extends('layouts.app', ['title' => 'Lembur', 'heading' => 'Pengajuan Lembur', 'subheading' => 'Pengajuan dan persetujuan jam lembur pegawai'])

@section('content')
    <div class="flex flex-wrap items-center gap-3">
        <form method="GET" class="flex flex-1 flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div>
                <label class="block text-xs font-medium text-slate-500">Status</label>
                <select name="status" class="mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500">Dari</label>
                <input type="date" name="from" value="{{ request('from') }}" class="mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500">Sampai</label>
                <input type="date" name="to" value="{{ request('to') }}" class="mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button class="rounded-lg border border-slate-300 bg-slate-50 px-4 py-2 text-sm hover:bg-slate-100">Filter</button>
        </form>
        @if($canRequest)
            <a href="{{ route('overtime.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Ajukan Lembur</a>
        @endif
    </div>

    <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Pegawai</th>
                    <th class="px-4 py-3">Jam</th>
                    <th class="px-4 py-3">Alasan</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($overtimes as $overtime)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ \App\Support\Format::date($overtime->work_date) }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('overtime.show', $overtime) }}" class="text-emerald-700 hover:underline">{{ $overtime->employee?->full_name }}</a>
                        <div class="text-xs text-slate-500">{{ $overtime->employee?->nip }} &middot; {{ $overtime->employee?->orgUnit?->name }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">{{ $overtime->hours }} jam</td>
                    <td class="px-4 py-3 text-xs">{{ \Illuminate\Support\Str::limit($overtime->reason, 60) }}</td>
                    <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">{{ $statuses[$overtime->status] ?? $overtime->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada pengajuan lembur.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $overtimes->links() }}</div>
@endsection
