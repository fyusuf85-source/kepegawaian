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
</head>
<body class="h-full text-slate-600 antialiased">
@php($u = auth()->user())
<div class="flex min-h-full">
    <!-- Mobile overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm md:hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-200/80 bg-white transition-transform duration-300 md:static md:translate-x-0">
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-slate-100 px-6">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-white shadow-sm shadow-emerald-200">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-sm font-bold tracking-tight text-slate-900">PIS HRIS</p>
                <p class="text-[11px] font-medium text-slate-400">Pesantren Imam Syafi'i</p>
            </div>
            <button onclick="toggleSidebar()" class="ml-auto rounded-md p-1 text-slate-400 hover:bg-slate-100 md:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5 text-sm">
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
    <div class="flex min-w-0 flex-1 flex-col lg:pl-0">
        <!-- Topbar -->
        <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-4 border-b border-slate-200/80 bg-white/80 px-4 backdrop-blur-md sm:px-6 lg:px-8">
            <button onclick="toggleSidebar()" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 md:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="min-w-0 flex-1">
                <h1 class="truncate text-lg font-bold tracking-tight text-slate-900">{{ $heading ?? ($title ?? 'Dasbor') }}</h1>
                @isset($subheading)
                    <p class="truncate text-xs text-slate-500">{{ $subheading }}</p>
                @endisset
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-xs font-medium text-slate-400 sm:block">{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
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
        <main class="flex-1 px-4 py-8 sm:px-6 lg:px-8">
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="border-t border-slate-200/80 bg-white px-4 py-4 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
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
@stack('scripts')
</body>
</html>
