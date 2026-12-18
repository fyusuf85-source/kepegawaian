@php
    $focusLabels = ['hrd' => 'HRD', 'pimpinan' => 'Pimpinan', 'kepala_bagian' => 'Kepala bagian', 'keuangan' => 'Keuangan', 'pegawai' => 'Pegawai'];
    $viewer = auth()->user();
@endphp
<section class="workspace-focus">
    <div>
        <p class="workspace-kicker">Ruang kerja {{ $focusLabels[$dashboardFocus] ?? 'Pegawai' }} · {{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</p>
        <h1>Selamat datang, {{ $viewer->name }}</h1>
        @if($dashboardFocus === 'pegawai')
            <p>Presensi hari ini · {{ $personalToday?->status ? ucfirst($personalToday->status) : 'Belum tercatat' }}</p>
        @elseif($dashboardFocus === 'hrd')
            <p>Pantau administrasi pegawai dan pengajuan yang memerlukan tindak lanjut.</p>
        @elseif(in_array($dashboardFocus, ['pimpinan', 'kepala_bagian'], true))
            <p>Pantau kehadiran unit dan keputusan yang menunggu Anda.</p>
        @else
            <p>Pantau laporan dan pengajuan sesuai akses Anda.</p>
        @endif
    </div>
    <div class="workspace-actions">
        <a href="{{ route('approvals.index') }}">Pusat persetujuan <span>{{ $stats['pending_approvals'] ?? 0 }}</span></a>
        <a href="{{ route('calendar.index') }}">Kalender</a>
        <a href="{{ route('hr-workspace.index') }}">Ruang HR</a>
        @if($viewer->hasPermission('leave.request'))
            <a href="{{ route('leave.create') }}">Ajukan cuti / izin</a>
        @endif
        @if($viewer->hasPermission('attendance.self'))<a href="{{ route('attendance.index') }}">Presensi saya</a>@endif
    </div>
</section>
@if($unitAttendance->isNotEmpty())
    <section class="workspace-units">
        <h2>Kehadiran per unit hari ini</h2>
        <p>Jumlah hadir dibandingkan dengan catatan presensi yang tersedia.</p>
        <div class="unit-grid">
            @foreach($unitAttendance as $unit)
                <div class="unit-item">
                    <strong>{{ $unit['name'] }}</strong>
                    <span>{{ $unit['present'] }} / {{ $unit['total'] }} tercatat hadir</span>
                    <progress value="{{ $unit['present'] }}" max="{{ max(1, $unit['total']) }}"></progress>
                </div>
            @endforeach
        </div>
    </section>
@endif
