import Chart from 'chart.js/auto';

// Halaman pratinjau UI. Chart.js dibundel lewat Vite agar tidak bergantung
// pada CDN, sebab CSP produksi hanya mengizinkan skrip dari origin sendiri.

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('-translate-x-full');
    document.getElementById('overlay').classList.toggle('hidden');
}

function toggleGroup(button) {
    const body = button.parentElement.querySelector('.nav-body');
    const chevron = button.querySelector('.chev');
    body.classList.toggle('hidden');
    chevron.classList.toggle('rotate-180');
}

window.toggleSidebar = toggleSidebar;
window.toggleGroup = toggleGroup;

document.addEventListener('DOMContentLoaded', () => {
    const gridColor = '#e2e8f0';
    const tickColor = '#64748b';

    new Chart(document.getElementById('attendanceChart'), {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [
                { label: 'Hadir', data: [118, 120, 115, 122, 119, 45, 30], borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,.08)', fill: true, tension: .4, pointRadius: 3, pointBackgroundColor: '#16a34a', borderWidth: 2 },
                { label: 'Terlambat', data: [6, 4, 8, 5, 7, 2, 1], borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,.06)', fill: true, tension: .4, pointRadius: 3, pointBackgroundColor: '#f59e0b', borderWidth: 2 },
                { label: 'Izin', data: [3, 3, 4, 2, 3, 1, 0], borderColor: '#0ea5e9', backgroundColor: 'rgba(14,165,233,.06)', fill: true, tension: .4, pointRadius: 3, pointBackgroundColor: '#0ea5e9', borderWidth: 2 },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, color: '#475569' } } },
            scales: {
                x: { grid: { display: false }, ticks: { color: tickColor } },
                y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } },
            },
        },
    });

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pendidik', 'Tenaga Kependidikan', 'Keuangan', 'Administrasi'],
            datasets: [{ data: [42, 25, 18, 15], backgroundColor: ['#16a34a', '#f59e0b', '#0ea5e9', '#8b5cf6'], borderWidth: 0, hoverOffset: 4 }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: { legend: { display: false } },
        },
    });
});
