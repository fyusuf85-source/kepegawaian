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
    const gridColor = '#e8e4d9';
    const tickColor = '#5f6f65';

    new Chart(document.getElementById('attendanceChart'), {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [
                { label: 'Hadir', data: [118, 120, 115, 122, 119, 45, 30], borderColor: '#07583f', backgroundColor: 'rgba(7,88,63,.10)', fill: true, tension: .4, pointRadius: 3, pointBackgroundColor: '#07583f', borderWidth: 2 },
                { label: 'Terlambat', data: [6, 4, 8, 5, 7, 2, 1], borderColor: '#d39832', backgroundColor: 'rgba(211,152,50,.06)', fill: true, tension: .4, pointRadius: 3, pointBackgroundColor: '#d39832', borderWidth: 2 },
                { label: 'Izin', data: [3, 3, 4, 2, 3, 1, 0], borderColor: '#6796c7', backgroundColor: 'rgba(103,150,199,.06)', fill: true, tension: .4, pointRadius: 3, pointBackgroundColor: '#6796c7', borderWidth: 2 },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, color: '#42564a' } } },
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
            datasets: [{ data: [42, 25, 18, 15], backgroundColor: ['#07583f', '#d39832', '#6796c7', '#8674bd'], borderWidth: 0, hoverOffset: 4 }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: { legend: { display: false } },
        },
    });
});
