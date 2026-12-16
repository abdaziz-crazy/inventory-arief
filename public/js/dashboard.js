(function () {
    'use strict';

    var canvas = document.getElementById('grafikStok');
    if (!canvas) { return; }
    if (typeof Chart === 'undefined') {
        canvas.parentNode.innerHTML = '<p class="empty">Grafik tidak dapat dimuat.</p>';
        return;
    }

    var labels = JSON.parse(canvas.dataset.label);
    var data   = JSON.parse(canvas.dataset.data);
    var ctx    = canvas.getContext('2d');
    var grad   = ctx.createLinearGradient(0, 0, 0, 230);
    grad.addColorStop(0, 'rgba(59,130,246,.28)');
    grad.addColorStop(1, 'rgba(59,130,246,0)');

    new Chart(ctx, {
        type: 'line',
        data: { labels: labels, datasets: [{
            label: 'Total stok', data: data, borderColor: '#1d4ed8', backgroundColor: grad,
            fill: true, tension: .3, pointRadius: 4, pointBackgroundColor: '#1d4ed8'
        }]},
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: '#e9eefb' } }, x: { grid: { display: false } } }
        }
    });
})();