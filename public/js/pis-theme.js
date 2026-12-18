(function () {
    const key = 'pis_theme';
    const system = window.matchMedia('(prefers-color-scheme: dark)');
    let preference = null;
    try { preference = localStorage.getItem(key); } catch (_) {}
    if (preference !== 'dark' && preference !== 'light') preference = null;
    function current() { return preference || (system.matches ? 'dark' : 'light'); }
    function updateCharts() {
        if (!window.Chart) return;
        const dark = current() === 'dark';
        document.querySelectorAll('canvas').forEach(function (canvas) {
            const chart = window.Chart.getChart(canvas);
            if (!chart) return;
            const text = dark ? '#b6c9bd' : '#64748b';
            const grid = dark ? '#304239' : '#e7eee9';
            if (chart.options.plugins && chart.options.plugins.legend && chart.options.plugins.legend.labels) {
                chart.options.plugins.legend.labels.color = text;
            }
            Object.values(chart.options.scales || {}).forEach(function (scale) {
                if (scale.ticks) scale.ticks.color = text;
                if (scale.grid) scale.grid.color = grid;
            });
            chart.update('none');
        });
    }
    function apply() {
        const dark = current() === 'dark';
        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            const label = dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';
            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
            button.setAttribute('aria-pressed', String(dark));
        });
        updateCharts();
    }
    apply();
    document.addEventListener('DOMContentLoaded', function () {
        apply();
        window.setTimeout(updateCharts, 0);
        document.addEventListener('click', function (event) {
            if (!event.target.closest('[data-theme-toggle]')) return;
            preference = current() === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem(key, preference); } catch (_) {}
            apply();
        });
    });
    system.addEventListener('change', function () { if (!preference) apply(); });
    window.addEventListener('storage', function (event) {
        if (event.key !== key) return;
        preference = event.newValue === 'dark' || event.newValue === 'light' ? event.newValue : null;
        apply();
    });
}());
