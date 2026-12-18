@extends('layouts.app', ['title' => 'Dasbor', 'heading' => 'Dasbor'])

@section('content')
@php($u = auth()->user())
                @include('partials.dashboard-focus')
                <?php
                    $modernMetrics = [];
                    if (isset($stats['employees_active'])) {
                        $modernMetrics[] = ['label' => 'Pegawai aktif', 'value' => number_format($stats['employees_active'], 0, ',', '.'), 'note' => 'Dalam cakupan akses Anda', 'tone' => '', 'icon' => 'users'];
                    }
                    if ($attendanceChart) {
                        $modernMetrics[] = ['label' => 'Hadir hari ini', 'value' => number_format($stats['present_today'] ?? 0, 0, ',', '.'), 'note' => 'Termasuk terlambat dan pulang awal', 'tone' => 'blue', 'icon' => 'clock'];
                    }
                    $modernMetrics[] = ['label' => 'Persetujuan', 'value' => number_format($stats['pending_approvals'] ?? 0, 0, ',', '.'), 'note' => 'Menunggu tindakan Anda', 'tone' => 'violet', 'icon' => 'check'];
                    if (isset($stats['leave_pending'])) {
                        $modernMetrics[] = ['label' => 'Izin menunggu', 'value' => number_format($stats['leave_pending'], 0, ',', '.'), 'note' => 'Pengajuan izin dan cuti', 'tone' => 'amber', 'icon' => 'calendar'];
                    }
                    if (isset($stats['contracts_active'])) {
                        $modernMetrics[] = ['label' => 'Kontrak aktif', 'value' => number_format($stats['contracts_active'], 0, ',', '.'), 'note' => 'Kontrak yang berjalan', 'tone' => '', 'icon' => 'file'];
                    }
                    if (isset($stats['kpi_count'])) {
                        $modernMetrics[] = ['label' => 'Penilaian KPI', 'value' => number_format($stats['kpi_count'], 0, ',', '.'), 'note' => 'Rata-rata '.number_format((float) $stats['kpi_average'], 1, ',', '.'), 'tone' => 'blue', 'icon' => 'chart'];
                    }
                    if (isset($stats['payroll_net'])) {
                        $modernMetrics[] = ['label' => 'Netto payroll', 'value' => 'Rp '.number_format((float) $stats['payroll_net'], 0, ',', '.'), 'note' => 'Periode terakhir', 'tone' => '', 'icon' => 'wallet'];
                    }
                    $priority = match ($dashboardFocus) {
                        'hrd' => ['Persetujuan', 'Izin menunggu', 'Pegawai aktif', 'Kontrak aktif'],
                        'pimpinan', 'kepala_bagian' => ['Hadir hari ini', 'Persetujuan', 'Pegawai aktif', 'Penilaian KPI'],
                        'keuangan' => ['Netto payroll', 'Persetujuan', 'Pegawai aktif'],
                        default => ['Persetujuan', 'Hadir hari ini'],
                    };
                    usort($modernMetrics, fn ($a, $b) => (array_search($a['label'], $priority, true) !== false ? array_search($a['label'], $priority, true) : 99)
                        <=> (array_search($b['label'], $priority, true) !== false ? array_search($b['label'], $priority, true) : 99));
                    $modernIcons = [
                        'users' => 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M16 4a4 4 0 0 1 0 8M22 21v-2a4 4 0 0 0-3-3.9M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0z',
                        'clock' => 'M12 8v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z',
                        'check' => 'M8 12l3 3 5-6M6 4h12v17H6zM9 3h6v3H9z',
                        'calendar' => 'M7 3v4M17 3v4M3 10h18M4 5h16v16H4z',
                        'file' => 'M6 3h8l5 5v13H6zM14 3v6h5M9 13h7M9 17h7',
                        'chart' => 'M4 20h17M7 16v-5M12 16V5M17 16V8',
                        'wallet' => 'M4 7h16v13H4zM4 7V5h13M16 12h4v5h-4z',
                    ];
                ?>
                <div class="modern-metrics">
                    @foreach(array_slice($modernMetrics, 0, 4) as $metric)
                        <article class="modern-card modern-metric">
                            <div class="modern-metric-top">
                                <span class="modern-metric-label">{{ $metric['label'] }}</span>
                                <span class="modern-metric-icon {{ $metric['tone'] }}">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $modernIcons[$metric['icon']] }}"/></svg>
                                </span>
                            </div>
                            <div class="modern-metric-value">{{ $metric['value'] }}</div>
                            <p class="modern-metric-note">{{ $metric['note'] }}</p>
                        </article>
                    @endforeach
                </div>
                @if($attendanceChart || $categoryChart)
                    <div class="modern-grid">
                        @if($attendanceChart)
                            <article class="modern-card modern-panel">
                                <div class="modern-panel-heading"><div><h2>Tren kehadiran</h2><p>7 hari terakhir</p></div></div>
                                <div class="modern-chart"><canvas id="modernAttendanceChart" aria-label="Grafik tren kehadiran"></canvas></div>
                            </article>
                        @endif
                        @if($categoryChart)
                            <article class="modern-card modern-panel">
                                <div class="modern-panel-heading"><div><h2>Komposisi pegawai</h2><p>Menurut kategori pegawai aktif</p></div></div>
                                <div class="modern-donut"><canvas id="modernCategoryChart" aria-label="Grafik komposisi pegawai"></canvas></div>
                            </article>
                        @endif
                    </div>
                @endif
                <div class="modern-grid">
                    <article class="modern-card modern-panel">
                        <div class="modern-panel-heading"><div><h2>Perlu perhatian</h2><p>Ringkasan pekerjaan yang menunggu</p></div></div>
                        <div class="modern-task">
                            <div><strong>Persetujuan</strong><small>{{ $stats['pending_approvals'] ?? 0 }} menunggu tindakan Anda</small></div>
                            <a href="{{ route('approvals.index') }}">Lihat daftar</a>
                        </div>
                        @if(isset($stats['leave_pending']))
                            <div class="modern-task">
                                <div><strong>Izin dan cuti</strong><small>{{ $stats['leave_pending'] }} pengajuan menunggu</small></div>
                                <a href="{{ route('leave.index') }}">Lihat izin</a>
                            </div>
                        @endif
                        @foreach(array_slice($modernMetrics, 4) as $metric)
                            <div class="modern-task"><div><strong>{{ $metric['label'] }}</strong><small>{{ $metric['note'] }}</small></div><strong>{{ $metric['value'] }}</strong></div>
                        @endforeach
                    </article>
                    <article class="modern-card modern-panel">
                        <div class="modern-panel-heading"><div><h2>Hari libur</h2><p>Jadwal berikutnya</p></div></div>
                        @forelse($upcomingHolidays as $holiday)
                            <div class="modern-task"><strong>{{ $holiday->name }}</strong><small>{{ \App\Support\Format::date($holiday->date) }}</small></div>
                        @empty
                            <p>Belum ada hari libur mendatang.</p>
                        @endforelse
                    </article>
                </div>
                @if($recentEmployees && $recentEmployees->count())
                    <article class="modern-card modern-panel">
                        <div class="modern-panel-heading"><div><h2>Pegawai terbaru</h2><p>Data pegawai dalam cakupan akses Anda</p></div><a class="modern-link" href="{{ route('employees.index') }}">Semua pegawai</a></div>
                        <div style="overflow-x:auto">
                            <table class="modern-table">
                                <thead><tr><th>Nama</th><th>NIP</th><th>Unit</th><th>Jabatan</th></tr></thead>
                                <tbody>
                                @foreach($recentEmployees as $recent)
                                    <tr><td><a class="modern-link" href="{{ route('employees.show', $recent) }}">{{ $recent->full_name }}</a></td><td>{{ $recent->nip }}</td><td>{{ $recent->orgUnit?->name ?? '—' }}</td><td>{{ $recent->position?->name ?? '—' }}</td></tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </article>
                @endif
                @if($attendanceChart || $categoryChart)
                    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
                    <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        if (typeof Chart === 'undefined') return;
                        @if($attendanceChart)
                        new Chart(document.getElementById('modernAttendanceChart'), {
                            type: 'line',
                            data: { labels: @json($attendanceChart['labels']), datasets: [
                                {label:'Hadir',data:@json($attendanceChart['hadir']),borderColor:'#087552',backgroundColor:'rgba(8,117,82,.10)',fill:true,tension:.35},
                                {label:'Terlambat',data:@json($attendanceChart['terlambat']),borderColor:'#d39832',tension:.35},
                                {label:'Pulang awal',data:@json($attendanceChart['pulang_awal']),borderColor:'#8674bd',tension:.35},
                                {label:'Izin',data:@json($attendanceChart['izin']),borderColor:'#6796c7',tension:.35}
                            ]},
                            options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{usePointStyle:true,boxWidth:8}}},scales:{y:{beginAtZero:true,grid:{color:'#e7eee9'},ticks:{precision:0}},x:{grid:{display:false}}}}
                        });
                        @endif
                        @if($categoryChart)
                        new Chart(document.getElementById('modernCategoryChart'), {
                            type:'doughnut',
                            data:{labels:@json($categoryChart['labels']),datasets:[{data:@json($categoryChart['data']),backgroundColor:['#087552','#d39832','#6796c7','#8674bd','#c96d76'],borderWidth:0}]},
                            options:{responsive:true,maintainAspectRatio:false,cutout:'70%',plugins:{legend:{position:'bottom',labels:{usePointStyle:true,boxWidth:8}}}}
                        });
                        @endif
                    });
                    </script>
                @endif

@endsection
