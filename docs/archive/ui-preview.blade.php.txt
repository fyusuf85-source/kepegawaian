<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PIS HRIS — Pratinjau Dashboard</title>
    @vite(['resources/css/app.css'])
    <style>
        :root{--bg:#f5f7f6;--surface:#fff;--ink:#182925;--muted:#62736e;--line:#e0e7e3;--green:#087552;--green-dark:#07583f;--soft:#e8f4ed;--sidebar:254px;--radius:14px}
        *,*::before,*::after{box-sizing:border-box}
        body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;font-size:14px;line-height:1.5}
        button,input{font:inherit}button{cursor:pointer}button:focus-visible,a:focus-visible,input:focus-visible{outline:3px solid #38a77b;outline-offset:3px}
        button{color:inherit}svg{display:block;flex-shrink:0}.icon{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
        .shell{min-height:100vh;display:flex;align-items:flex-start}
        .sidebar{width:var(--sidebar);height:100vh;position:sticky;top:0;flex-shrink:0;display:flex;flex-direction:column;background:var(--surface);border-right:1px solid var(--line);z-index:20}
        .brand{height:76px;display:flex;align-items:center;gap:12px;padding:0 22px;border-bottom:1px solid var(--line)}
        .brand-mark{height:40px;width:40px;display:grid;place-items:center;background:var(--green-dark);border-radius:12px;color:white}
        .brand-mark .icon{width:24px;height:24px;stroke-width:1.6}
        .brand-name{font-size:19px;line-height:1.15;font-weight:750;letter-spacing:-.055em;color:#173a2e}
        .brand-sub{font-size:11px;color:var(--muted);margin-top:3px;white-space:nowrap}
        .nav{flex:1;overflow-y:auto;padding:20px 14px}
        .nav-caption{font-size:10px;font-weight:700;letter-spacing:.12em;color:#72837b;padding:0 12px;margin:19px 0 8px}
        .nav-caption:first-child{margin-top:0}
        .nav-item{width:100%;display:flex;align-items:center;gap:12px;padding:10px 12px;margin:2px 0;border:0;border-radius:9px;background:transparent;text-align:left;color:#43534d;font-weight:550;min-height:42px}
        .nav-item .icon{width:19px;height:19px;color:#697a72}
        .nav-item:hover{background:#f1f5f2}
        .nav-item.active{background:var(--soft);color:var(--green-dark);font-weight:700}
        .nav-item.active .icon{color:var(--green)}
        .sidebar-foot{border-top:1px solid var(--line);padding:16px 20px;display:flex;align-items:center;gap:10px}
        .avatar{display:grid;place-items:center;flex-shrink:0;width:36px;height:36px;border-radius:50%;background:#dcece2;color:#14563b;font-weight:750}
        .person-name{font-weight:650;line-height:1.3}.small{font-size:12px;color:var(--muted)}
        .workspace{flex:1;min-width:0}
        .topbar{height:76px;position:sticky;top:0;z-index:10;background:rgba(255,255,255,.97);border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:12px;padding:0 32px}
        .crumb{display:flex;align-items:center;gap:9px;color:var(--muted);font-size:13px;min-width:0}
        .crumb strong{color:var(--ink);font-weight:650}.crumb .icon{width:15px;height:15px}
        .top-actions{display:flex;align-items:center;gap:10px}
        .icon-button,.search-button{display:flex;align-items:center;justify-content:center;gap:9px;border:1px solid var(--line);background:white;border-radius:10px;height:38px;padding:0 11px;color:#45564e}
        .search-button{font-size:13px;min-width:150px;justify-content:flex-start;background:#f8faf8}
        .key{margin-left:auto;font-size:10px;color:#69776f;border:1px solid #d9e2dc;border-radius:5px;padding:1px 4px;background:white}
        .preview-tag{background:var(--soft);color:var(--green-dark);font-size:11px;font-weight:700;border-radius:20px;padding:5px 10px;white-space:nowrap}
        .mobile-toggle{display:none}
        .content{max-width:1510px;margin:0 auto;padding:30px 32px 44px}
        .page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:24px}
        .eyebrow{color:var(--green);font-size:11px;font-weight:750;letter-spacing:.12em;text-transform:uppercase;margin:0 0 6px}
        h1,h2,h3,p{margin:0}h1{font-size:clamp(25px,2.4vw,34px);letter-spacing:-.055em;line-height:1.18;font-weight:730}
        .subtitle{color:var(--muted);margin-top:6px;font-size:14px}
        .date-pill{border:1px solid var(--line);background:white;color:#48594f;display:flex;align-items:center;gap:8px;padding:9px 12px;border-radius:10px;font-size:12px;white-space:nowrap}
        .date-pill .icon{width:16px;height:16px}
        .metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}
        .card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:0 2px 5px rgba(24,41,37,.035);min-width:0}
        .metric{padding:17px 18px 16px}
        .metric-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:13px}
        .metric-label{font-size:13px;font-weight:600;color:#46584e}
        .metric-icon{width:35px;height:35px;display:grid;place-items:center;border-radius:10px;background:#e8f4ed;color:#087552}
        .metric-icon.blue{background:#e9f1fc;color:#3568a3}.metric-icon.amber{background:#fff3dc;color:#97610b}.metric-icon.violet{background:#f0edfc;color:#6550a5}
        .metric-icon .icon{width:18px;height:18px}
        .metric-value{font-size:32px;letter-spacing:-.055em;font-weight:750;line-height:1.1}
        .metric-note{font-size:12px;color:var(--muted);margin-top:7px}
        .overview{display:grid;grid-template-columns:minmax(0,1.85fr) minmax(250px,1fr);gap:18px;margin-bottom:18px}
        .panel{padding:20px}
        .panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:18px}
        h2{font-size:18px;letter-spacing:-.035em;line-height:1.3;font-weight:700}
        .panel-sub{font-size:12px;color:var(--muted);margin-top:3px}
        .segmented{display:flex;padding:3px;border:1px solid var(--line);background:#f6f8f6;border-radius:9px;flex-shrink:0}
        .segmented button{border:0;background:transparent;border-radius:6px;padding:5px 9px;font-size:11px;color:var(--muted);font-weight:600}
        .segmented button.active{color:var(--green-dark);background:white;box-shadow:0 1px 3px #172c201a}
        .chart{width:100%;height:auto;min-height:145px;overflow:visible}
        .chart text{font-family:inherit;font-size:11px;fill:#62736e}
        .legend{display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin-top:10px;font-size:12px;color:var(--muted)}
        .legend span,.legend-row{display:flex;align-items:center;gap:7px}
        .dot{width:9px;height:9px;border-radius:50%;background:#0b8058;display:inline-block;flex-shrink:0}
        .dot.amber{background:#d39832}.dot.blue{background:#6796c7}.dot.gray{background:#dce6e0}
        .donut{width:142px;height:142px;border-radius:50%;background:conic-gradient(#087552 0 68%,#d39832 68% 88%,#6796c7 88% 100%);display:grid;place-items:center;margin:4px auto 17px}
        .donut-center{width:106px;height:106px;border-radius:50%;background:white;display:flex;flex-direction:column;align-items:center;justify-content:center}
        .donut-center strong{font-size:25px;letter-spacing:-.05em;line-height:1.15}
        .donut-legend{display:grid;gap:9px;font-size:12px;color:#47584f}
        .legend-row{justify-content:space-between}.legend-row b{font-weight:700;color:var(--ink)}
        .bottom-grid{display:grid;grid-template-columns:minmax(0,1.85fr) minmax(250px,1fr);gap:18px}
        .task-list{display:grid;gap:0}
        .task{display:flex;align-items:center;gap:12px;padding:12px 0;border-top:1px solid #edf1ee}
        .task-icon{height:36px;width:36px;border-radius:10px;display:grid;place-items:center;background:#eef5f0;color:var(--green)}
        .task-icon .icon{width:18px;height:18px}
        .task-copy{flex:1;min-width:0}.task-copy strong{font-size:13px;display:block;font-weight:650}
        .pill{font-size:11px;font-weight:650;white-space:nowrap;border-radius:20px;background:#fff3dc;color:#86530a;padding:4px 9px}
        .pill.green{background:var(--soft);color:var(--green-dark)}
        .link-button{border:0;background:transparent;padding:0;color:var(--green);font-weight:650;font-size:12px}
        .activity{display:grid;gap:13px}
        .activity-item{display:flex;gap:11px;align-items:flex-start}
        .activity-mark{width:8px;height:8px;border-radius:50%;background:#16815b;margin-top:7px;box-shadow:0 0 0 4px #e8f4ed;flex-shrink:0}
        .activity-item strong{font-weight:600;font-size:13px}
        .module-table{width:100%;border-collapse:collapse;text-align:left;font-size:13px}
        .module-table th,.module-table td{padding:13px 10px;border-bottom:1px solid var(--line)}
        .module-table th{color:var(--muted);font-size:12px;font-weight:650;background:#f7f9f7}
        .table-wrap{overflow:auto}
        .hidden,[hidden]{display:none!important}
        .overlay{position:fixed;inset:0;background:#162a2270;z-index:30}
        .dialog{position:fixed;z-index:40;top:12vh;left:50%;transform:translateX(-50%);width:min(460px,calc(100% - 28px));padding:18px;background:white;border:1px solid var(--line);border-radius:16px;box-shadow:0 16px 45px #172c2033}
        .dialog input{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:9px;margin:12px 0}
        .dialog-list{max-height:48vh;overflow:auto;display:grid;gap:4px}
        .dialog-list button{border:0;background:#f5f8f5;padding:9px 12px;text-align:left;border-radius:8px}
        .close{margin-left:auto}
        .notice{position:fixed;top:68px;right:32px;z-index:25;width:min(320px,calc(100% - 28px));padding:16px;background:white;border:1px solid var(--line);border-radius:12px;box-shadow:0 8px 24px #172c2020}
        .notice p{padding:9px 0;border-top:1px solid var(--line);font-size:13px}
        @media(max-width:1200px){:root{--sidebar:226px}.content{padding:24px}.topbar{padding:0 24px}.metric{padding:14px}.metric-value{font-size:28px}.panel{padding:17px}}
        @media(max-width:1000px){.metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.overview,.bottom-grid{grid-template-columns:minmax(0,1fr)}.donut-panel{display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:10px}.donut-panel .panel-head{grid-column:1/-1;margin-bottom:0}}
        @media(max-width:760px){.sidebar{position:fixed;left:0;top:0;transform:translateX(-100%);transition:transform .2s ease;z-index:35;width:254px}.sidebar.open{transform:translateX(0)}.mobile-toggle{display:flex}.topbar{height:62px;padding:0 14px}.content{padding:20px 14px 32px}.search-button{min-width:0;width:38px;padding:0}.search-button span,.search-button .key,.crumb .parent-crumb,.preview-tag{display:none}.page-heading{align-items:flex-start;flex-direction:column;gap:10px}.date-pill{padding:6px 9px}.metrics{gap:10px}.metric{padding:12px}.metric-top{margin-bottom:9px}.metric-label{font-size:12px}.metric-value{font-size:25px}.metric-icon{width:29px;height:29px}.panel-head{flex-wrap:wrap}.notice{right:14px}.donut-panel{display:block}.donut-panel .panel-head{margin-bottom:12px}}
        @media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important;transition:none!important}}
    </style>
</head>
<body>
<svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">
    <symbol id="i-brand" viewBox="0 0 24 24"><path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-7h6v7M9 9h.01M15 9h.01"/></symbol>
    <symbol id="i-home" viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M16 4a4 4 0 0 1 0 8M22 21v-2a4 4 0 0 0-3-3.9"/><circle cx="10" cy="7" r="4"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4M17 3v4M3 10h18"/></symbol>
    <symbol id="i-file" viewBox="0 0 24 24"><path d="M6 3h8l5 5v13H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM14 3v6h5M8 13h7M8 17h7"/></symbol>
    <symbol id="i-wallet" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="14" rx="3"/><path d="M3 9V7a3 3 0 0 1 3-3h11M16 12h5v5h-5a2.5 2.5 0 0 1 0-5z"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 20h17M7 16v-5M12 16V5M17 16V8"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 3h6v4H9zM8 14l3 3 5-6"/></symbol>
    <symbol id="i-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M9 3h6l.6 3 2.6 1.5 2.8-1 3 5-2.4 2-.1 2.7-2.6 1.6-.8 3.2h-6l-.8-3.2-2.6-1.6L6 17l-3-5 2.4-2 .1-2.7L8 5.7z" transform="translate(1 0) scale(.9)"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></symbol>
    <symbol id="i-chevron" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
    <symbol id="i-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
</svg>
<div class="shell">
    <div id="shade" class="overlay" hidden></div>
    <aside id="sidebar" class="sidebar" aria-label="Navigasi pratinjau">
        <div class="brand">
            <div class="brand-mark"><svg class="icon"><use href="#i-brand"/></svg></div>
            <div><div class="brand-name">PIS HRIS</div><div class="brand-sub">Pesantren Imam Syafi'i</div></div>
            <button id="close-side" class="icon-button close mobile-toggle" aria-label="Tutup menu"><svg class="icon"><use href="#i-close"/></svg></button>
        </div>
        <nav class="nav">
            <div class="nav-caption">RUANG KERJA</div>
            <button class="nav-item active" data-page="Dasbor"><svg class="icon"><use href="#i-home"/></svg>Dasbor</button>
            <div class="nav-caption">KEPEGAWAIAN</div>
            <button class="nav-item" data-page="Pegawai"><svg class="icon"><use href="#i-users"/></svg>Pegawai</button>
            <button class="nav-item" data-page="Kehadiran"><svg class="icon"><use href="#i-clock"/></svg>Kehadiran</button>
            <button class="nav-item" data-page="Cuti & Izin"><svg class="icon"><use href="#i-calendar"/></svg>Cuti &amp; Izin</button>
            <button class="nav-item" data-page="Administrasi"><svg class="icon"><use href="#i-file"/></svg>Administrasi</button>
            <div class="nav-caption">MANAJEMEN</div>
            <button class="nav-item" data-page="Payroll"><svg class="icon"><use href="#i-wallet"/></svg>Payroll</button>
            <button class="nav-item" data-page="Kinerja"><svg class="icon"><use href="#i-chart"/></svg>Kinerja</button>
            <button class="nav-item" data-page="Persetujuan"><svg class="icon"><use href="#i-check"/></svg>Persetujuan</button>
            <button class="nav-item" data-page="Laporan"><svg class="icon"><use href="#i-file"/></svg>Laporan</button>
            <div class="nav-caption">SISTEM</div>
            <button class="nav-item" data-page="Pengaturan"><svg class="icon"><use href="#i-settings"/></svg>Pengaturan</button>
        </nav>
        <div class="sidebar-foot"><div class="avatar">H</div><div><div class="person-name">Tim HRD</div><div class="small">Administrator HRD</div></div></div>
    </aside>
    <div class="workspace">
        <header class="topbar">
            <div class="crumb">
                <button id="open-side" class="icon-button mobile-toggle" aria-label="Buka menu" aria-expanded="false"><svg class="icon"><use href="#i-menu"/></svg></button>
                <span class="parent-crumb">Ruang kerja</span><svg class="icon parent-crumb"><use href="#i-chevron"/></svg><strong id="crumb-page">Dasbor</strong>
            </div>
            <div class="top-actions">
                <span class="preview-tag">Data contoh</span>
                <button id="search-open" class="search-button" aria-label="Cari menu"><svg class="icon"><use href="#i-search"/></svg><span>Cari menu</span><span class="key">Ctrl K</span></button>
                <button id="notice-open" class="icon-button" aria-label="Notifikasi" aria-expanded="false"><svg class="icon"><use href="#i-bell"/></svg></button>
            </div>
        </header>
        <main class="content">
            <section id="dashboard">
                <div class="page-heading">
                    <div><p class="eyebrow">Ringkasan HRD</p><h1>Ringkasan kepegawaian</h1><p class="subtitle">Pantau kehadiran dan pekerjaan yang perlu ditindaklanjuti.</p></div>
                    <div class="date-pill"><svg class="icon"><use href="#i-calendar"/></svg><span id="today">Hari ini</span></div>
                </div>
                <div class="metrics">
                    <article class="card metric"><div class="metric-top"><span class="metric-label">Pegawai aktif</span><span class="metric-icon"><svg class="icon"><use href="#i-users"/></svg></span></div><div class="metric-value">127</div><p class="metric-note">Dalam organisasi</p></article>
                    <article class="card metric"><div class="metric-top"><span class="metric-label">Hadir hari ini</span><span class="metric-icon blue"><svg class="icon"><use href="#i-clock"/></svg></span></div><div class="metric-value">112</div><p class="metric-note">88% dari pegawai aktif</p></article>
                    <article class="card metric"><div class="metric-top"><span class="metric-label">Izin menunggu</span><span class="metric-icon amber"><svg class="icon"><use href="#i-calendar"/></svg></span></div><div class="metric-value">8</div><p class="metric-note">Pengajuan perlu ditinjau</p></article>
                    <article class="card metric"><div class="metric-top"><span class="metric-label">Persetujuan</span><span class="metric-icon violet"><svg class="icon"><use href="#i-check"/></svg></span></div><div class="metric-value">12</div><p class="metric-note">Menunggu proses</p></article>
                </div>
                <div class="overview">
                    <article class="card panel">
                        <div class="panel-head">
                            <div><h2>Tren kehadiran</h2><p class="panel-sub">Jumlah pegawai berdasarkan hari</p></div>
                            <div class="segmented" aria-label="Periode grafik"><button class="active" data-period="week" aria-pressed="true">7 hari</button><button data-period="month" aria-pressed="false">30 hari</button></div>
                        </div>
                        <svg class="chart" viewBox="0 0 560 222" role="img" aria-label="Grafik contoh tren kehadiran">
                            <defs><linearGradient id="area" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#42ad7c" stop-opacity=".27"/><stop offset="100%" stop-color="#42ad7c" stop-opacity=".015"/></linearGradient></defs>
                            <g stroke="#e1e9e3" stroke-width="1" stroke-dasharray="4 4"><path d="M39 18H547M39 62H547M39 106H547M39 150H547M39 194H547"/></g>
                            <g text-anchor="end"><text x="31" y="22">120</text><text x="31" y="66">90</text><text x="31" y="110">60</text><text x="31" y="154">30</text><text x="31" y="198">0</text></g>
                            <path id="chart-area" d="M40 70 C65 70 86 54 124 54 S176 67 208 60 S267 40 292 43 S347 56 376 48 S431 37 460 40 S515 30 546 30 L546 194 H40Z" fill="url(#area)"/>
                            <path id="chart-line" d="M40 70 C65 70 86 54 124 54 S176 67 208 60 S267 40 292 43 S347 56 376 48 S431 37 460 40 S515 30 546 30" fill="none" stroke="#087552" stroke-width="3" stroke-linecap="round"/>
                            <g id="chart-labels" text-anchor="middle"><text x="40" y="215">Sen</text><text x="124" y="215">Sel</text><text x="208" y="215">Rab</text><text x="292" y="215">Kam</text><text x="376" y="215">Jum</text><text x="460" y="215">Sab</text><text x="546" y="215">Min</text></g>
                        </svg>
                        <div class="legend"><span><i class="dot"></i>Hadir</span><span>Data contoh</span></div>
                    </article>
                    <article class="card panel donut-panel">
                        <div class="panel-head"><div><h2>Komposisi pegawai</h2><p class="panel-sub">Berdasarkan kategori</p></div></div>
                        <div class="donut" role="img" aria-label="Komposisi contoh 68 persen tetap, 20 persen kontrak, 12 persen lainnya"><div class="donut-center"><strong>127</strong><span class="small">Pegawai</span></div></div>
                        <div class="donut-legend">
                            <div class="legend-row"><span><i class="dot"></i>Tetap</span><b>68%</b></div>
                            <div class="legend-row"><span><i class="dot amber"></i>Kontrak</span><b>20%</b></div>
                            <div class="legend-row"><span><i class="dot blue"></i>Lainnya</span><b>12%</b></div>
                        </div>
                    </article>
                </div>
                <div class="bottom-grid">
                    <article class="card panel">
                        <div class="panel-head"><div><h2>Perlu perhatian</h2><p class="panel-sub">Pekerjaan yang menunggu tindak lanjut</p></div><button class="link-button" data-go="Persetujuan">Lihat semua</button></div>
                        <div class="task-list">
                            <div class="task"><span class="task-icon"><svg class="icon"><use href="#i-calendar"/></svg></span><div class="task-copy"><strong>Pengajuan cuti dan izin</strong><span class="small">8 pengajuan menunggu</span></div><span class="pill">Menunggu</span></div>
                            <div class="task"><span class="task-icon"><svg class="icon"><use href="#i-file"/></svg></span><div class="task-copy"><strong>Kontrak mendekati akhir</strong><span class="small">4 kontrak dalam 30 hari</span></div><span class="pill">Tinjau</span></div>
                        </div>
                    </article>
                    <article class="card panel">
                        <div class="panel-head"><div><h2>Aktivitas terbaru</h2><p class="panel-sub">Pembaruan contoh</p></div></div>
                        <div class="activity">
                            <div class="activity-item"><i class="activity-mark"></i><div><strong>Presensi tercatat</strong><div class="small">10 menit lalu</div></div></div>
                            <div class="activity-item"><i class="activity-mark"></i><div><strong>Pengajuan cuti masuk</strong><div class="small">35 menit lalu</div></div></div>
                            <div class="activity-item"><i class="activity-mark"></i><div><strong>Dokumen diperbarui</strong><div class="small">1 jam lalu</div></div></div>
                        </div>
                    </article>
                </div>
            </section>
            <section id="module" hidden>
                <div class="page-heading"><div><p class="eyebrow">Pratinjau modul</p><h1 id="module-title"></h1><p class="subtitle">Contoh tampilan daftar dalam sistem PIS HRIS.</p></div><button class="link-button" data-go="Dasbor">Kembali ke dasbor</button></div>
                <article class="card panel"><div class="panel-head"><div><h2>Daftar contoh</h2><p class="panel-sub">Data ilustrasi untuk pratinjau</p></div></div>
                    <div class="table-wrap"><table class="module-table"><thead><tr><th>Nama</th><th>Keterangan</th><th>Status</th></tr></thead><tbody id="module-rows"></tbody></table></div>
                </article>
            </section>
        </main>
    </div>
</div>
<div id="notice" class="notice" hidden><h2>Notifikasi</h2><p>Pengajuan cuti menunggu persetujuan.</p><p>Kontrak mendekati akhir masa berlaku.</p><button class="link-button" data-go="Persetujuan">Buka persetujuan</button></div>
<div id="dialog-shade" class="overlay" hidden></div>
<div id="search-dialog" class="dialog" role="dialog" aria-modal="true" aria-labelledby="search-title" hidden>
    <div style="display:flex;align-items:center"><h2 id="search-title">Cari menu</h2><button id="search-close" class="icon-button close" aria-label="Tutup pencarian"><svg class="icon"><use href="#i-close"/></svg></button></div>
    <input id="search-input" type="search" placeholder="Ketik nama menu…" aria-label="Nama menu">
    <div id="search-results" class="dialog-list"></div>
</div>
<script>
(function(){
    const q = s => document.querySelector(s);
    const qa = s => Array.from(document.querySelectorAll(s));
    const pages = qa('.nav-item').map(b => b.dataset.page);
    const samples = {
        'Pegawai':[['Nur Aisyah','Staf administrasi','Aktif'],['Ahmad Fauzi','Tenaga pengajar','Aktif'],['Siti Rahma','Keuangan','Aktif']],
        'Kehadiran':[['Nur Aisyah','Presensi masuk','Tercatat'],['Ahmad Fauzi','Presensi masuk','Tercatat']],
        'Cuti & Izin':[['Siti Rahma','Cuti tahunan','Menunggu'],['Ahmad Fauzi','Izin','Disetujui']],
        'Administrasi':[['Kontrak contoh 01','Kontrak kerja','Aktif'],['SK contoh 02','Penempatan','Draf']],
        'Payroll':[['Periode contoh','Penggajian bulanan','Draf']],
        'Kinerja':[['Penilaian contoh','Periode berjalan','Menunggu']],
        'Persetujuan':[['Pengajuan cuti','Cuti tahunan','Menunggu'],['Kontrak contoh','Administrasi','Menunggu']],
        'Laporan':[['Laporan kehadiran','Ringkasan bulanan','Tersedia'],['Laporan pegawai','Data organisasi','Tersedia']],
        'Pengaturan':[['Profil organisasi','Identitas PIS','Tersedia']]
    };
    function sidebar(open){
        q('#sidebar').classList.toggle('open',open);
        q('#shade').hidden=!open;
        q('#open-side').setAttribute('aria-expanded',String(open));
    }
    function search(open){
        q('#search-dialog').hidden=!open;q('#dialog-shade').hidden=!open;
        if(open){q('#search-input').value='';renderSearch();q('#search-input').focus();}
        else q('#search-open').focus();
    }
    function notice(open){q('#notice').hidden=!open;q('#notice-open').setAttribute('aria-expanded',String(open));}
    function navigate(page){
        if(!pages.includes(page))return;
        qa('.nav-item').forEach(b=>{b.classList.toggle('active',b.dataset.page===page);b.setAttribute('aria-current',b.dataset.page===page?'page':'false');});
        q('#crumb-page').textContent=page;q('#dashboard').hidden=page!=='Dasbor';q('#module').hidden=page==='Dasbor';
        if(page!=='Dasbor'){
            q('#module-title').textContent=page;
            const body=q('#module-rows');body.replaceChildren();
            (samples[page]||[]).forEach(row=>{const tr=document.createElement('tr');row.forEach((value,i)=>{const td=document.createElement('td');if(i===2){const badge=document.createElement('span');badge.className='pill '+(['Aktif','Tercatat','Disetujui','Tersedia'].includes(value)?'green':'');badge.textContent=value;td.append(badge);}else td.textContent=value;tr.append(td);});body.append(tr);});
        }
        sidebar(false);notice(false);
        if(!q('#search-dialog').hidden)search(false);
        window.scrollTo({top:0,behavior:'auto'});
    }
    function renderSearch(){
        const results=q('#search-results');results.replaceChildren();
        pages.filter(p=>p.toLowerCase().includes(q('#search-input').value.toLowerCase())).forEach(p=>{const b=document.createElement('button');b.textContent=p;b.addEventListener('click',()=>navigate(p));results.append(b);});
        if(!results.children.length){const p=document.createElement('p');p.className='small';p.textContent='Menu tidak ditemukan.';results.append(p);}
    }
    qa('[data-page],[data-go]').forEach(b=>b.addEventListener('click',()=>navigate(b.dataset.page||b.dataset.go)));
    q('#open-side').addEventListener('click',()=>sidebar(true));q('#close-side').addEventListener('click',()=>sidebar(false));q('#shade').addEventListener('click',()=>sidebar(false));
    q('#search-open').addEventListener('click',()=>{notice(false);search(true);});q('#search-close').addEventListener('click',()=>search(false));q('#dialog-shade').addEventListener('click',()=>search(false));q('#search-input').addEventListener('input',renderSearch);
    q('#notice-open').addEventListener('click',()=>notice(q('#notice').hidden));
    document.addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'){e.preventDefault();notice(false);search(true);}if(e.key==='Escape'){if(!q('#search-dialog').hidden)search(false);notice(false);sidebar(false);}});
    document.addEventListener('click',e=>{if(!q('#notice').hidden&&!q('#notice').contains(e.target)&&!q('#notice-open').contains(e.target))notice(false);});
    const date=new Intl.DateTimeFormat('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric',timeZone:'Asia/Jakarta'}).format(new Date());
    q('#today').textContent=date;
    const chartPaths={
        week:'M40 70 C65 70 86 54 124 54 S176 67 208 60 S267 40 292 43 S347 56 376 48 S431 37 460 40 S515 30 546 30',
        month:'M40 85 C70 77 91 70 124 74 S176 45 208 52 S261 67 292 58 S346 35 376 42 S430 50 460 37 S520 25 546 31'
    };
    qa('[data-period]').forEach(b=>b.addEventListener('click',()=>{
        const period=b.dataset.period;qa('[data-period]').forEach(x=>{x.classList.toggle('active',x===b);x.setAttribute('aria-pressed',String(x===b));});
        q('#chart-line').setAttribute('d',chartPaths[period]);q('#chart-area').setAttribute('d',chartPaths[period]+' L546 194 H40Z');
        const labels=period==='week'?['Sen','Sel','Rab','Kam','Jum','Sab','Min']:['1','5','10','15','20','25','30'];
        qa('#chart-labels text').forEach((t,i)=>t.textContent=labels[i]);
    }));
})();
</script>
</body>
</html>
