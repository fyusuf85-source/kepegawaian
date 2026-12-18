
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Aplikasi Kepegawaian PIS' }}</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        if ('serviceWorker' in navigator) { navigator.serviceWorker.register('/sw.js'); }
    </script>
    <style>body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    .ui-modern .topbar-date{display:none}
    </style>

        <style>
.ui-modern{--m-bg:#f5f7f5;--m-ink:#192c25;--m-muted:#64756b;--m-line:#dfe7e1;--m-green:#087552;--m-soft:#e8f4ed;background:var(--m-bg);color:var(--m-ink)}
.ui-modern .app-shell{min-height:100vh;align-items:flex-start}
.ui-modern .app-sidebar{width:254px;background:#fff;border-color:var(--m-line)}
.ui-modern .app-sidebar>div:first-child{height:74px;padding-left:20px;padding-right:16px;border-color:var(--m-line)}
.ui-modern .app-sidebar>div:first-child>div:first-child{background:#07583f;border-radius:12px;width:40px;height:40px;box-shadow:none}
.ui-modern .app-sidebar>nav{padding:18px 12px}
.ui-modern .app-sidebar .nav-section{border:0;padding:0;margin:3px 0}
.ui-modern .app-sidebar nav a,.ui-modern .app-sidebar .nav-section>button{min-height:39px;border-radius:9px;gap:10px;color:#42564a}
.ui-modern .app-sidebar nav a:hover,.ui-modern .app-sidebar .nav-section>button:hover{background:#f1f6f2;color:#07583f}
.ui-modern .app-sidebar nav a.bg-emerald-50{background:var(--m-soft);color:#07583f;font-weight:700}
.ui-modern .app-sidebar .nav-section-body{margin-left:9px;padding-left:8px;border-left:1px solid var(--m-line)}
.ui-modern .app-sidebar>div:last-child{border-color:var(--m-line)}
.ui-modern .app-workspace{min-width:0;min-height:100vh}
.ui-modern .app-topbar{height:74px;background:rgba(255,255,255,.97);border-color:var(--m-line);gap:12px;backdrop-filter:none}
.modern-crumb{display:flex;align-items:center;gap:9px;min-width:0;flex:1;color:var(--m-muted);font-size:13px}
.modern-crumb strong{color:var(--m-ink);font-weight:650;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.modern-search{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--m-line);border-radius:9px;background:#f8faf8;padding:8px 10px;color:var(--m-muted);font-size:12px;white-space:nowrap}
.modern-search kbd{font-size:10px;border:1px solid var(--m-line);border-radius:5px;padding:1px 4px;background:#fff}
.ui-modern .app-content{width:100%;max-width:1510px;margin:0 auto;padding-top:28px;padding-bottom:36px}
.modern-page-heading{margin-bottom:24px}
.modern-page-heading h1,.modern-title{font-size:clamp(25px,2.4vw,34px);font-weight:730;line-height:1.2;letter-spacing:-.045em;color:var(--m-ink)}
.modern-page-heading p,.modern-subtitle{margin-top:6px;font-size:14px;color:var(--m-muted)}
.ui-modern .app-content table{color:#34483b}
.ui-modern .app-content table thead{background:#f1f5f2;color:#4e6356}
.ui-modern .app-content table th{text-transform:none;letter-spacing:normal;font-weight:650}
.ui-modern .app-content input:not([type=checkbox]):not([type=radio]),.ui-modern .app-content select,.ui-modern .app-content textarea{border-color:#cfdcd2;border-radius:9px}
.ui-modern .app-content :is(input,select,textarea):focus-visible,.ui-modern button:focus-visible,.ui-modern a:focus-visible{outline:2px solid #16815b;outline-offset:2px}
.ui-modern .app-footer{background:transparent;color:var(--m-muted);border-color:var(--m-line)}
.modern-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:24px}
.modern-date{display:inline-flex;align-items:center;border:1px solid var(--m-line);background:#fff;border-radius:9px;padding:8px 12px;color:var(--m-muted);font-size:12px;white-space:nowrap}
.modern-actions{display:flex;flex-wrap:wrap;gap:9px;margin-bottom:18px}
.modern-actions a{border:1px solid var(--m-line);border-radius:9px;padding:8px 13px;background:#fff;color:var(--m-green);font-size:13px;font-weight:650;text-decoration:none}
.modern-actions a:first-child{background:#07583f;color:#fff;border-color:#07583f}
.modern-actions a:hover{box-shadow:0 2px 6px rgba(8,80,48,.12)}
.modern-metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}
.modern-card{border:1px solid var(--m-line);border-radius:14px;background:#fff;box-shadow:0 2px 5px rgba(26,48,34,.035);min-width:0}
.modern-metric{padding:17px 18px}
.modern-metric-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:13px}
.modern-metric-label{font-size:13px;font-weight:650;color:#465b4d}
.modern-metric-icon{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:var(--m-soft);color:#087552}
.modern-metric-icon.amber{background:#fff2d9;color:#98610b}
.modern-metric-icon.blue{background:#e8f1fb;color:#3568a3}
.modern-metric-icon.violet{background:#f0edfc;color:#6550a5}
.modern-metric-icon svg{width:19px;height:19px}
.modern-metric-value{font-size:30px;font-weight:750;letter-spacing:-.05em;line-height:1.15;color:var(--m-ink);overflow-wrap:anywhere}
.modern-metric-note{font-size:12px;color:var(--m-muted);margin-top:6px}
.modern-grid{display:grid;grid-template-columns:minmax(0,1.85fr) minmax(240px,1fr);gap:18px;margin-bottom:18px}
.modern-panel{padding:20px}
.modern-panel-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:16px}
.modern-panel h2{font-size:18px;font-weight:700;letter-spacing:-.035em;color:var(--m-ink)}
.modern-panel p{font-size:12px;color:var(--m-muted);margin-top:3px}
.modern-chart{height:240px;position:relative}
.modern-donut{height:200px;position:relative}
.modern-task{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:13px 0;border-top:1px solid var(--m-line);font-size:13px}
.modern-task a,.modern-link{color:var(--m-green);font-weight:650;text-decoration:none}
.modern-task a:hover,.modern-link:hover{text-decoration:underline}
.modern-task small{display:block;color:var(--m-muted);margin-top:2px}
.modern-table{width:100%;border-collapse:collapse;text-align:left;font-size:13px}
.modern-table th,.modern-table td{padding:11px 8px;border-bottom:1px solid var(--m-line)}
.modern-table th{color:var(--m-muted);font-size:12px;font-weight:650}
@media(min-width:768px){.ui-modern .app-sidebar{position:sticky;top:0;height:100vh;flex-shrink:0}}
@media(max-width:1100px){.modern-metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.ui-modern .app-sidebar{width:226px}}
@media(max-width:960px){.modern-grid{grid-template-columns:minmax(0,1fr)}}
@media(max-width:640px){.ui-modern .app-topbar{height:62px}.modern-crumb>span,.modern-search span,.modern-search kbd{display:none}.modern-heading{align-items:flex-start;flex-direction:column;gap:8px}.modern-metrics,.modern-grid{gap:10px}.modern-metric,.modern-panel{padding:13px}.modern-metric-value{font-size:25px}.modern-metric-label{font-size:12px}.modern-metric-icon{width:28px;height:28px}.modern-chart{height:190px}.ui-modern .app-topbar>div:last-child{gap:6px}}

.ui-modern .sidebar-brand{gap:9px}
.ui-modern .sidebar-brand-text{min-width:0;flex:1}
.sidebar-compact-button{display:none;place-items:center;width:29px;height:29px;flex-shrink:0;border:1px solid var(--m-line);border-radius:8px;background:#fff;color:#52675a;cursor:pointer}
.sidebar-compact-button:hover{background:#eef5f0;color:#07583f}
.sidebar-compact-button svg{width:17px;height:17px}
.nav-group-label{padding:0 12px;margin:19px 0 7px;color:#708177;font-size:10px;line-height:1.4;font-weight:750;letter-spacing:.11em;text-transform:uppercase}
.nav-group-label:first-child{margin-top:0}
.ui-modern .app-sidebar .approval-count{display:inline-flex;align-items:center;justify-content:center;min-width:22px;height:22px;border-radius:20px;background:#fff0d5;color:#86530a;padding:0 6px;font-size:11px;font-weight:750}
.ui-modern .app-sidebar .nav-section>button .approval-count{margin-left:auto}
.ui-modern .app-sidebar .nav-section>button[aria-expanded="true"]>svg:last-child{transform:rotate(180deg)}
.ui-modern .app-sidebar .nav-section>button>svg:last-child{transition:transform .18s}
.ui-modern .app-topbar a[href*="profil"]{border:1px solid var(--m-line);border-radius:9px;background:#fff;padding:8px 12px}
@media(min-width:768px){
    .sidebar-compact-button{display:grid}
    .ui-modern .app-sidebar{transition:width .2s ease}
    .ui-modern.sidebar-compact .app-sidebar{width:68px}
    .ui-modern.sidebar-compact .sidebar-brand{justify-content:center;padding:0}
    .ui-modern.sidebar-compact .sidebar-brand>div,.ui-modern.sidebar-compact .sidebar-brand>.mobile-sidebar-close{display:none}
    .ui-modern.sidebar-compact .app-sidebar>nav{padding:16px 8px}
    .ui-modern.sidebar-compact .nav-group-label,.ui-modern.sidebar-compact .nav-section-body{display:none!important}
    .ui-modern.sidebar-compact .app-sidebar nav a,.ui-modern.sidebar-compact .app-sidebar .nav-section>button{justify-content:center;gap:0;padding:10px;min-height:42px}
    .ui-modern.sidebar-compact .app-sidebar nav a>span,.ui-modern.sidebar-compact .app-sidebar .nav-section>button>span,.ui-modern.sidebar-compact .app-sidebar .nav-section>button>svg:last-child{display:none}
    .ui-modern.sidebar-compact .app-sidebar>div:last-child{padding:10px 8px}
    .ui-modern.sidebar-compact .app-sidebar>div:last-child>div{justify-content:center;padding:6px;background:transparent}
    .ui-modern.sidebar-compact .app-sidebar>div:last-child .min-w-0,.ui-modern.sidebar-compact .app-sidebar>div:last-child form{display:none}
}
@media(prefers-reduced-motion:reduce){.ui-modern .app-sidebar,.ui-modern .app-sidebar .nav-section>button>svg:last-child{transition:none}}

</style>

<style>
</style>

</head>
<body class="h-full text-slate-600 antialiased ui-modern">

<script>
try { if (localStorage.getItem('pis_sidebar_compact') === '1') document.body.classList.add('sidebar-compact'); } catch (_) {}
</script>

@php($u = auth()->user())
<div class="app-shell flex min-h-full">
    <!-- Mobile overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm md:hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="app-sidebar fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-200/80 bg-white transition-transform duration-300 md:static md:translate-x-0">
        <div class="sidebar-brand flex h-16 shrink-0 items-center gap-3 border-b border-slate-100 px-6">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-white shadow-sm shadow-emerald-200">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div class="sidebar-brand-text">
                <p class="text-sm font-bold tracking-tight text-slate-900">PIS HRIS</p>
                <p class="text-[11px] font-medium text-slate-400">Pesantren Imam Syafi'i</p>
            </div>

                <button id="sidebar-compact-button" type="button" class="sidebar-compact-button" aria-label="Ciutkan sidebar" aria-controls="sidebar" aria-expanded="true" title="Ciutkan sidebar">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                </button>


            <button onclick="toggleSidebar()" class="mobile-sidebar-close ml-auto rounded-md p-1 text-slate-400 hover:bg-slate-100 md:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav id="main-nav" aria-label="Menu utama" class="flex-1 overflow-y-auto px-4 py-5 text-sm">
            @include('layouts._nav')
        </nav>

        <div class="border-t border-slate-100 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-slate-800">{{ $u->name }}</p>
                    <p class="truncate text-[11px] text-slate-500">{{ $u->roles->pluck('name')->join(', ') ?: 'User' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600" title="Keluar">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="app-workspace flex min-w-0 flex-1 flex-col lg:pl-0">
        <!-- Topbar -->
        <header class="app-topbar sticky top-0 z-30 flex h-16 shrink-0 items-center gap-4 border-b border-slate-200/80 bg-white/80 px-4 backdrop-blur-md sm:px-6 lg:px-8">
            <button onclick="toggleSidebar()" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 md:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

                <div class="modern-crumb">
                    <span>Ruang kerja</span><span aria-hidden="true">/</span>
                    <strong>{{ $heading ?? ($title ?? 'Dasbor') }}</strong>
                </div>

            <div class="flex items-center gap-3">
                <span class="topbar-date hidden text-xs font-medium text-slate-400 sm:block">{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>

                    <button type="button" onclick="document.getElementById('quick-jump-modal').classList.remove('hidden'); document.getElementById('quick-jump-input').focus()" class="modern-search" aria-label="Cari menu">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cari menu</span><kbd>Ctrl K</kbd>
                    </button>


                <div class="relative">
                    <button onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')" class="relative rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600 focus:outline-none">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                        @php($unreadCount = \App\Models\Notification::query()->where('user_id', $u->id)->whereNull('read_at')->count())
                        @if($unreadCount > 0)
                            <span class="absolute right-1.5 top-1.5 flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-rose-500"></span></span>
                        @endif
                    </button>
                    <div id="notif-dropdown" class="absolute right-0 mt-2 hidden w-80 rounded-xl border border-slate-200 bg-white p-3 shadow-lg z-50">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Notifikasi Terbaru</span>
                            <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline">Semua</a>
                        </div>
                        <div class="max-h-64 overflow-y-auto space-y-2 text-xs">
                            @php($recentNotifs = \App\Models\Notification::query()->where('user_id', $u->id)->latest()->take(5)->get())
                            @forelse($recentNotifs as $notif)
                                <div class="p-2 rounded-lg bg-slate-50 {{ $notif->read_at ? '' : 'border-l-2 border-emerald-500 font-medium' }}">
                                    <p class="text-slate-800">{{ $notif->title ?? 'Notifikasi' }}</p>
                                    <p class="text-slate-500 mt-0.5 truncate">{{ $notif->message }}</p>
                                    <span class="text-[10px] text-slate-400 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                                </div>
                            @empty
                                <p class="text-center py-4 text-slate-400">Tidak ada notifikasi</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <a href="{{ route('profile.show') }}" class="hidden rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-200 sm:block">Profil</a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="app-content flex-1 px-4 py-8 sm:px-6 lg:px-8">
            @if(! request()->routeIs('dashboard'))
                <div class="modern-page-heading">
                    <h1>{{ $heading ?? ($title ?? 'Halaman') }}</h1>
                    @isset($subheading)<p>{{ $subheading }}</p>@endisset
                </div>
            @endif
            @include('partials.flash')
            @if(request()->routeIs('dashboard'))
                <?php
                    $modernMetrics = [];
                    if (isset($stats['employees_active'])) {
                        $modernMetrics[] = ['label' => 'Pegawai aktif', 'value' => number_format($stats['employees_active'], 0, ',', '.'), 'note' => 'Dalam cakupan akses Anda', 'tone' => '', 'icon' => 'users'];
                    }
                    if ($attendanceChart) {
                        $modernMetrics[] = ['label' => 'Hadir hari ini', 'value' => number_format(collect($attendanceChart['hadir'])->last() ?? 0, 0, ',', '.'), 'note' => 'Status hadir hari ini', 'tone' => 'blue', 'icon' => 'clock'];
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
                <div class="modern-heading">
                    <div>
                        <p class="modern-subtitle" style="margin:0 0 5px;color:#087552;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase">Dasbor</p>
                        <h1 class="modern-title">Ringkasan kepegawaian</h1>
                        <p class="modern-subtitle">Assalamu'alaikum, {{ $u->name }}. Berikut ringkasan sesuai akses Anda.</p>
                    </div>
                    <div class="modern-date">{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</div>
                </div>
                @if($u->hasPermission('attendance.self') || $u->hasPermission('leave.request'))
                    <div class="modern-actions" aria-label="Aksi cepat">
                        @if($u->hasPermission('attendance.self'))
                            <a href="{{ route('attendance.index') }}">Presensi</a>
                        @endif
                        @if($u->hasPermission('leave.request'))
                            <a href="{{ route('leave.index') }}">Ajukan cuti dan izin</a>
                        @endif
                        <a href="{{ route('profile.show') }}">Profil saya</a>
                    </div>
                @endif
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
            @else
                @yield('content')
            @endif
        </main>

        <footer class="app-footer border-t border-slate-200/80 bg-white px-4 py-4 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} Aplikasi Kepegawaian PIS &middot; Pesantren Imam Syafi'i
        </footer>
    </div>
</div>
<script>
function initSidebar() {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sidebar-overlay');
    sb.style.transform = '';
    if (window.innerWidth < 768) {
        sb.classList.remove('translate-x-0');
        sb.classList.add('-translate-x-full');
        ov.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    } else {
        ov.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}
function toggleSidebar() {
    if (window.innerWidth >= 768) return;
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sidebar-overlay');
    const isOpen = sb.classList.contains('translate-x-0');
    if (isOpen) {
        sb.classList.remove('translate-x-0');
        sb.classList.add('-translate-x-full');
        ov.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    } else {
        sb.classList.remove('-translate-x-full');
        sb.classList.add('translate-x-0');
        ov.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
}
initSidebar();
window.addEventListener('resize', initSidebar);

// Navigasi kolapsibel
function toggleNavSection(btn) {
    const body = btn.nextElementSibling;
    body.classList.toggle('hidden');
}

// Buka otomatis section yang memuat halaman aktif
document.querySelectorAll('.nav-section').forEach(function (section) {
    const body = section.querySelector('.nav-section-body');
    const hasActive = body && body.querySelector('.bg-emerald-50');
    if (hasActive) {
        body.classList.remove('hidden');
    }
});

// Cepat lompat menu (Ctrl+K)
window.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const inp = document.getElementById('quick-jump-input');
        if (!inp) return;
        const modal = document.getElementById('quick-jump-modal');
        if (!modal) return;
        modal.classList.remove('hidden');
        inp.focus();
    }
});
function closeQuickJump() {
    const modal = document.getElementById('quick-jump-modal');
    if (modal) modal.classList.add('hidden');
}
document.querySelectorAll('.quick-jump-link').forEach(function (el) {
    el.addEventListener('click', closeQuickJump);
});
</script>



<script>
(function () {
    const nav = document.getElementById('main-nav');
    const compactButton = document.getElementById('sidebar-compact-button');
    const desktop = window.matchMedia('(min-width: 768px)');
    if (!nav || !compactButton) return;
    const groups = [
        ['Ruang kerja', ['Dasbor', 'Inbox']],
        ['Kepegawaian', ['Kepegawaian', 'Rekrutmen', 'Administrasi HRD']],
        ['Operasional', ['Presensi & Izin', 'Keuangan', 'Kinerja']],
        ['Laporan dan sistem', ['Laporan', 'Data Master', 'Sistem']]
    ];
    const items = Array.from(nav.children).filter(el => el.matches('a, .nav-section'));
    const named = new Map();
    items.forEach(el => {
        const label = el.matches('a') ? el.querySelector('span') : el.querySelector(':scope > button > span');
        if (!label) return;
        const name = label.textContent.trim();
        named.set(name, el);
        const control = el.matches('a') ? el : el.querySelector(':scope > button');
        if (control) { control.title = name; control.setAttribute('aria-label', name); }
        if (name === 'Inbox') label.textContent = 'Kotak masuk';
        if (el.matches('.nav-section')) {
            const body = el.querySelector('.nav-section-body');
            if (control && body) control.setAttribute('aria-expanded', String(!body.classList.contains('hidden')));
        }
    });
    const used = new Set();
    groups.forEach(([title, names]) => {
        const members = names.map(name => named.get(name)).filter(Boolean);
        if (!members.length) return;
        const caption = document.createElement('div');
        caption.className = 'nav-group-label';
        caption.textContent = title;
        nav.append(caption);
        members.forEach(el => { nav.append(el); used.add(el); });
    });
    items.filter(el => !used.has(el)).forEach(el => nav.append(el));
    function updateCompact(compact, persist) {
        document.body.classList.toggle('sidebar-compact', compact);
        compactButton.setAttribute('aria-expanded', String(!compact));
        compactButton.title = compact ? 'Perluas sidebar' : 'Ciutkan sidebar';
        compactButton.setAttribute('aria-label', compactButton.title);
        compactButton.querySelector('path').setAttribute('d', compact ? 'M9 18l6-6-6-6' : 'M15 18l-6-6 6-6');
        if (persist) { try { localStorage.setItem('pis_sidebar_compact', compact ? '1' : '0'); } catch (_) {} }
    }
    updateCompact(document.body.classList.contains('sidebar-compact'), false);
    compactButton.addEventListener('click', () => updateCompact(!document.body.classList.contains('sidebar-compact'), true));
    nav.addEventListener('click', function (event) {
        const button = event.target.closest('.nav-section > button');
        if (button && desktop.matches && document.body.classList.contains('sidebar-compact')) {
            event.preventDefault();
            event.stopImmediatePropagation();
            updateCompact(false, true);
            const body = button.nextElementSibling;
            if (body) body.classList.remove('hidden');
            button.setAttribute('aria-expanded', 'true');
        }
    }, true);
    nav.addEventListener('click', function (event) {
        const button = event.target.closest('.nav-section > button');
        if (button) button.setAttribute('aria-expanded', String(!button.nextElementSibling.classList.contains('hidden')));
    });
})();
</script>

<!-- Quick Jump Modal (Ctrl+K) -->
<div id="quick-jump-modal" class="fixed inset-0 z-[60] flex items-center justify-center hidden bg-slate-900/60 backdrop-blur-sm" onclick="if(event.target===this) closeQuickJump()">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6 border border-slate-100">
        <div class="flex items-center gap-2 mb-4">
            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <p class="font-semibold text-slate-900">Cepat Lompat</p>
        </div>
        <div class="relative mb-6">
            <input id="quick-jump-input" type="text" placeholder="Ketik nama menu…" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
            <span class="absolute right-3 top-2.5 text-[10px] text-slate-400">Ctrl + K</span>
        </div>
        <div id="quick-jump-results" class="max-h-60 overflow-y-auto space-y-1 text-sm">
            <!-- Diisi otomatis oleh JS dari semua <a> di sidebar -->
        </div>
        <template id="quick-jump-template">
            <div class="quick-jump-link px-3 py-2 rounded-lg hover:bg-slate-50 cursor-pointer flex items-center justify-between group">
                <span class="flex-1 truncate text-slate-700"></span>
                <span class="text-[10px] text-slate-400 group-hover:text-emerald-600"></span>
            </div>
        </template>
        <p class="text-[11px] text-slate-400 text-center">Tekan Esc untuk menutup</p>
    </div>
</div>

<script>
// Quick Jump logic
(function () {
    const input = document.getElementById('quick-jump-input');
    const results = document.getElementById('quick-jump-results');
    const template = document.getElementById('quick-jump-template');
    let links = [];

    document.querySelectorAll('#sidebar a').forEach(function (a) {
        const label = a.querySelector('span');
        if (!label) return;
        links.push({ el: a, label: label.textContent.trim(), href: a.getAttribute('href') });
    });

    input.addEventListener('input', function () {
        const q = input.value.toLowerCase();
        results.innerHTML = '';
        links.filter(function (l) { return l.label.toLowerCase().includes(q); }).slice(0, 8).forEach(function (l) {
            const node = document.importNode(template.content, true);
            const span = node.querySelector('span');
            const meta = node.querySelector('span:last-child');
            span.textContent = l.label;
            meta.textContent = l.href.replace(window.location.origin, '');
            node.querySelector('.quick-jump-link').addEventListener('click', function (e) {
                e.preventDefault();
                window.location.href = l.href;
                closeQuickJump();
            });
            results.appendChild(node);
        });
        if (!q) results.innerHTML = '';
    });

    window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeQuickJump();
    });
})();
</script>
@if(!request()->routeIs('dashboard'))
    @stack('scripts')
@endif
</body>
</html>
