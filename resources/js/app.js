// Native dialog and responsive sidebar; no framework is necessary for Blade.
const sidebar = document.querySelector('#workspace-sidebar');
const toggle = document.querySelector('[data-sidebar-toggle]');
const overlay = document.querySelector('[data-sidebar-overlay]');
function sidebarOpen(open) {
    if (!sidebar || !toggle || !overlay) return;
    sidebar.classList.toggle('hidden', !open);
    sidebar.classList.toggle('flex', open);
    overlay.classList.toggle('hidden', !open);
    toggle.setAttribute('aria-expanded', String(open));
}
toggle?.addEventListener('click', () => sidebarOpen(toggle.getAttribute('aria-expanded') !== 'true'));
overlay?.addEventListener('click', () => sidebarOpen(false));
document.addEventListener('keydown', event => { if (event.key === 'Escape') sidebarOpen(false); });
document.querySelectorAll('[data-dialog-open]').forEach(button => button.addEventListener('click', () => document.getElementById(button.dataset.dialogOpen)?.showModal()));
document.querySelectorAll('[data-dialog-close]').forEach(button => button.addEventListener('click', () => button.closest('dialog')?.close()));

// Progressive enhancement: blank estimate rows are available without JavaScript too.
document.querySelectorAll('[data-estimate-rows]').forEach(container => {
    const rows = [...container.querySelectorAll('[data-estimate-row]')];
    const add = container.querySelector('[data-estimate-add]');
    if (!add) return;
    let lastFilled = rows.reduce((last, row, i) => row.querySelector('select')?.value || row.querySelector('.text-red-600') ? i : last, -1);
    let visible = Math.min(rows.length, Math.max(3, lastFilled + 1));
    const render = () => {
        rows.forEach((row, i) => row.classList.toggle('hidden', i >= visible));
        add.classList.toggle('hidden', visible >= rows.length);
    };
    add.addEventListener('click', () => { visible++; render(); rows[visible - 1]?.querySelector('select')?.focus(); });
    render();
});

// Render only charts with server-sourced, escaped JSON data.
const canvases = document.querySelectorAll('canvas[data-chart]');
if (canvases.length) {
    import('chart.js/auto').then(({default: Chart}) => {
        const palette = ['#64748b','#2563eb','#f59e0b','#d97706','#60a5fa','#1d4ed8','#10b981','#059669','#ef4444'];
        canvases.forEach(canvas => {
            const data = JSON.parse(canvas.dataset.chart);
            new Chart(canvas, {
                type: data.type,
                data: {labels: data.labels, datasets: [{label: data.title, data: data.values, backgroundColor: data.type === 'doughnut' ? palette : '#2563eb', borderColor: '#2563eb', tension: 0.25}]},
                options: {responsive: true, maintainAspectRatio: false, plugins: {legend: {display: data.type === 'doughnut', position: 'bottom'}, tooltip: {callbacks: {label: ctx => `${ctx.label}: ${data.money ? new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR'}).format(ctx.raw) : ctx.raw}`}}}, ...(data.type === 'doughnut' ? {} : {scales: {y: {beginAtZero: true, ticks: {precision: data.money ? 2 : 0}}}})}
            });
        });
    }).catch(error => { console.error('Grafik tidak dapat dimuat', error); canvases.forEach(c => { const message=document.createElement('p');message.textContent='Grafik tidak dapat dimuat. Lihat tabel data grafik.';c.replaceWith(message); }); });
}
document.querySelectorAll('[data-print]').forEach(button => button.addEventListener('click', () => window.print()));

import "./device-api.js";
