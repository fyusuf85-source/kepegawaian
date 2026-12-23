<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PIS HRIS — Preview UI Modern</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Gaya dan grafik dibundel Vite: CSP produksi memblokir CDN Tailwind. --}}
    @vite(['resources/css/app.css', 'resources/js/preview.js'])
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.28); border-radius: 4px; }
    </style>
</head>
<body class="h-full bg-[#f7f6f1] text-slate-700 antialiased">
<div class="flex min-h-full">
    <!-- Mobile overlay -->
    <div id="overlay" class="fixed inset-0 z-40 hidden bg-slate-900/40 md:hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-primary-800 text-white transition-transform duration-200 md:static md:translate-x-0" style="background:linear-gradient(180deg,#063b2c 0%,#07583f 55%,#0a6a49 100%)">
        <div class="flex h-16 items-center justify-between border-b border-white/10 px-4">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-sm font-bold text-primary-700 shadow-[0_1px_0_rgba(255,255,255,.25)]">P</div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-white">PIS HRIS</p>
                    <p class="truncate text-[11px] text-white/65">Pesantren Imam Syafi'i</p>
                </div>
            </div>
            <button onclick="toggleSidebar()" class="rounded-lg p-1.5 text-white/70 hover:bg-white/10 md:hidden" aria-label="Tutup">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="sidebar-scroll flex-1 overflow-y-auto px-3 py-4">
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/60">Ruang kerja</p>

            <a href="#" class="mb-1 flex items-center gap-3 rounded-lg bg-white/15 px-3 py-2.5 text-sm font-semibold text-white" style="box-shadow:inset 3px 0 0 #c6a15b">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </span>
                <span>Dasbor</span>
            </a>
            <a href="#" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-white">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-white/80">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 9h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2z"/></svg>
                </span>
                <span>Kalender</span>
            </a>
            <a href="#" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-white">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-white/80">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4zM8 9h8M8 13h5M8 16h3"/></svg>
                </span>
                <span>Ruang HR</span>
            </a>
            <a href="#" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-white">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-white/80">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                </span>
                <span>Kotak masuk</span>
            </a>

            <div class="mt-3 space-y-1">
                <p class="px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white/60">Modul</p>

                @php
                    $menus = [
                        ['label' => 'Kepegawaian', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'items' => ['Data Pegawai']],
                        ['label' => 'Rekrutmen', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'items' => ['Lowongan','Pelamar']],
                        ['label' => 'Presensi', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'items' => ['Presensi','Riwayat Absensi','Rekap Absensi','Koreksi Absensi','Lembur','Dispensasi']],
                        ['label' => 'Izin & Cuti', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'items' => ['Izin & Cuti','Saldo Cuti']],
                        ['label' => 'Keuangan', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'items' => ['Payroll','Slip Gaji Saya','Reimbursement & Kasbon','Penyesuaian Payroll','Komponen Gaji']],
                        ['label' => 'Kinerja', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'items' => ['Penilaian KPI','Pembinaan']],
                        ['label' => 'Administrasi HRD', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'items' => ['Kontrak Kerja','Surat Keputusan','Mutasi & Jabatan','Surat']],
                        ['label' => 'Laporan', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'items' => ['Pusat Laporan']],
                        ['label' => 'Data Master', 'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4', 'items' => ['Unit Organisasi','Jabatan','Lokasi Kerja','Jadwal & Shift','Jenis Izin']],
                        ['label' => 'Sistem', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z', 'items' => ['Pengguna','Peran & Akses','Audit Trail','Riwayat Login','Pengaturan']],
                    ];
                @endphp

                @foreach($menus as $i => $menu)
                <div class="nav-group">
                    <button onclick="toggleGroup(this)" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10 hover:text-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-white/80">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $menu['icon'] }}"/></svg>
                        </span>
                        <span class="flex-1 text-left">{{ $menu['label'] }}</span>
                        <svg class="chev h-4 w-4 text-white/60 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="nav-body hidden pl-11 pr-2 pt-1">
                        @foreach($menu['items'] as $item)
                        <a href="#" class="block rounded-md px-3 py-2 text-sm text-white/70 hover:bg-white/10 hover:text-white">{{ $item }}</a>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-white/10 px-3 py-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-sm font-semibold text-primary-700">A</div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-white">Admin</p>
                    <p class="truncate text-xs text-white/65">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-[#faf9f5]/95 px-4 backdrop-blur sm:px-6">
            <button onclick="toggleSidebar()" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 md:hidden" aria-label="Menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500">Ringkasan</p>
                <h1 class="truncate text-lg font-semibold text-slate-900">Dasbor</h1>
            </div>
            <div class="hidden items-center gap-2 text-sm text-slate-500 sm:flex">
                <span class="inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                Senin, 21 Des 2026
            </div>
            <button class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Notifikasi">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-rose-500"></span>
            </button>
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-700 text-sm font-semibold text-white">A</div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <!-- Hero -->
            <section class="mb-6 overflow-hidden rounded-2xl bg-gradient-to-r from-primary-800 to-primary-600 px-6 py-7 text-white shadow-sm">
                <p class="text-sm font-medium text-primary-100">Assalamu'alaikum, Admin</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight sm:text-3xl">Ringkasan SDM hari ini</h2>
                <p class="mt-2 max-w-2xl text-sm text-primary-100/90">Pantau kehadiran, pengajuan, dan aktivitas penting dari satu tempat.</p>
            </section>

            <!-- KPI cards -->
            <section class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @php
                    $kpis = [
                        ['label' => 'Pegawai Aktif', 'value' => '127', 'note' => 'dari 150 pegawai', 'color' => 'bg-emerald-50 text-emerald-700', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                        ['label' => 'Izin Menunggu', 'value' => '23', 'note' => 'perlu ditindak', 'color' => 'bg-amber-50 text-amber-700', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['label' => 'Netto Payroll', 'value' => 'Rp 450 Jt', 'note' => 'periode berjalan', 'color' => 'bg-sky-50 text-sky-700', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                        ['label' => 'Persetujuan', 'value' => '12', 'note' => 'menunggu proses', 'color' => 'bg-rose-50 text-rose-700', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ];
                @endphp
                @foreach($kpis as $kpi)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ $kpi['label'] }}</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $kpi['value'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $kpi['note'] }}</p>
                        </div>
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $kpi['color'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $kpi['icon'] }}"/></svg>
                        </div>
                    </div>
                </div>
                @endforeach
            </section>

            <!-- Quick actions -->
            <section class="mb-6">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Aksi cepat</h3>
                </div>
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    @php
                        $actions = [
                            ['label' => 'Input Presensi', 'desc' => 'Catat kehadiran', 'bg' => 'bg-emerald-50 text-emerald-700', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['label' => 'Ajukan Cuti', 'desc' => 'Buat pengajuan baru', 'bg' => 'bg-sky-50 text-sky-700', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            ['label' => 'Proses Payroll', 'desc' => 'Kelola gaji periode', 'bg' => 'bg-amber-50 text-amber-700', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                            ['label' => 'Lihat Laporan', 'desc' => 'Ringkasan eksekutif', 'bg' => 'bg-violet-50 text-violet-700', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ];
                    @endphp
                    @foreach($actions as $a)
                    <a href="#" class="group flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-primary-200 hover:shadow">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $a['bg'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $a['icon'] }}"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800 group-hover:text-primary-700">{{ $a['label'] }}</p>
                            <p class="text-xs text-slate-500">{{ $a['desc'] }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>

            <!-- Charts + side panel -->
            <section class="grid gap-6 xl:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Tren Kehadiran</h3>
                            <p class="text-xs text-slate-500">7 hari terakhir</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Stabil</span>
                    </div>
                    <div class="h-72"><canvas id="attendanceChart"></canvas></div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h3 class="text-sm font-semibold text-slate-900">Komposisi Pegawai</h3>
                        <p class="text-xs text-slate-500">Berdasarkan kategori</p>
                    </div>
                    <div class="mx-auto h-56 max-w-[260px]"><canvas id="categoryChart"></canvas></div>
                    <div class="mt-4 space-y-2 text-sm">
                        <div class="flex items-center justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-emerald-600"></span>Pendidik</span><span class="font-medium text-slate-700">42</span></div>
                        <div class="flex items-center justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>Tenaga Kependidikan</span><span class="font-medium text-slate-700">25</span></div>
                        <div class="flex items-center justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>Keuangan</span><span class="font-medium text-slate-700">18</span></div>
                        <div class="flex items-center justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-violet-500"></span>Administrasi</span><span class="font-medium text-slate-700">15</span></div>
                    </div>
                </div>
            </section>

            <!-- Bottom panels -->
            <section class="mt-6 grid gap-6 lg:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="mb-4 text-sm font-semibold text-slate-900">Aktivitas terbaru</h3>
                    <ul class="space-y-4">
                        @foreach([
                            ['dot'=>'bg-emerald-500','text'=>'Presensi masuk tercatat untuk 12 pegawai','time'=>'5 menit lalu'],
                            ['dot'=>'bg-amber-500','text'=>'Pengajuan cuti baru menunggu persetujuan','time'=>'20 menit lalu'],
                            ['dot'=>'bg-sky-500','text'=>'Slip gaji periode November dipublikasikan','time'=>'1 jam lalu'],
                            ['dot'=>'bg-slate-400','text'=>'Data pegawai baru ditambahkan oleh HRD','time'=>'2 jam lalu'],
                        ] as $row)
                        <li class="flex gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $row['dot'] }}"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-slate-700">{{ $row['text'] }}</p>
                                <p class="mt-0.5 text-xs text-slate-400">{{ $row['time'] }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="mb-4 text-sm font-semibold text-slate-900">Agenda & hari libur</h3>
                    <div class="space-y-3">
                        @foreach([
                            ['name'=>'Cuti Bersama','date'=>'24 Des 2026','badge'=>'bg-amber-50 text-amber-700'],
                            ['name'=>'Hari Raya Natal','date'=>'25 Des 2026','badge'=>'bg-emerald-50 text-emerald-700'],
                            ['name'=>'Tahun Baru 2027','date'=>'1 Jan 2027','badge'=>'bg-sky-50 text-sky-700'],
                        ] as $ev)
                        <div class="flex items-center justify-between rounded-lg border border-slate-100 px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-800">{{ $ev['name'] }}</p>
                                <p class="text-xs text-slate-500">{{ $ev['date'] }}</p>
                            </div>
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $ev['badge'] }}">Libur</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-200 px-6 py-4 text-center text-xs text-slate-500">
            &copy; 2026 Aplikasi Kepegawaian PIS &middot; Pesantren Imam Syafi'i
        </footer>
    </div>
</div>

</body>
</html>
