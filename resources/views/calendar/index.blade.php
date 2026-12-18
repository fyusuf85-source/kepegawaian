@extends('layouts.app', ['title' => 'Kalender', 'heading' => 'Kalender kepegawaian'])

@section('content')
<div class="calendar-toolbar">
    <a href="{{ route('calendar.index', ['month' => $month->copy()->subMonthNoOverflow()->format('Y-m')]) }}">← Bulan lalu</a>
    <strong>{{ $month->locale('id')->translatedFormat('F Y') }}</strong>
    <a href="{{ route('calendar.index', ['month' => $month->copy()->addMonthNoOverflow()->format('Y-m')]) }}">Bulan berikutnya →</a>
    <a href="{{ route('calendar.index') }}">Hari ini</a>
</div>
<p class="mb-4 text-sm text-slate-500">Hari libur, jadwal kerja pribadi, dan cuti yang telah disetujui sesuai cakupan Anda.</p>
<div class="calendar-grid">
    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $label)
        <div class="calendar-label">{{ $label }}</div>
    @endforeach
    @foreach($days as $day)
        <div class="calendar-day {{ $day['date']->month !== $month->month ? 'outside' : '' }}">
            <strong><span class="calendar-weekday">{{ $day['date']->locale('id')->translatedFormat('D') }}, </span>{{ $day['date']->day }}</strong>
            @foreach($day['holidays'] as $holiday)<span class="calendar-event holiday">{{ $holiday->name }}</span>@endforeach
            @if($day['shift'])<span class="calendar-event shift">{{ $day['shift'] }}</span>@endif
            @foreach($day['leaves'] as $leave)<span class="calendar-event">{{ $leave->employee?->full_name }} · {{ $leave->leaveType?->name }}</span>@endforeach
        </div>
    @endforeach
</div>
@endsection
