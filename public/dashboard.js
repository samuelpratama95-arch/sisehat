document.addEventListener('DOMContentLoaded', function () {
    const dashboardData = window.SISEHAT_DASHBOARD;
    const hasSurveyData = window.SISEHAT_HAS_SURVEY_DATA === true && dashboardData;

    if (!hasSurveyData) {
        initHealthChart(buildEmptyKomparasiFaktor());
        return;
    }

    const kpiCards = document.querySelectorAll('.kpi-grid .kpi-card');
    if (dashboardData.kpis) {
        dashboardData.kpis.forEach((kpi, i) => {
            const card = kpiCards[i];
            if (!card || kpi.score <= 0) return;

            const valueEl = card.querySelector('.kpi-value');
            if (valueEl) {
                valueEl.innerHTML = kpi.score.toFixed(2) + ' <span class="kpi-subtext">Rata-rata</span>';
            }

            const bar = card.querySelector('.progress-bar');
            if (bar) {
                bar.style.width = kpi.progress + '%';
            }

            const tag = card.querySelector('.kpi-tag');
            if (tag && kpi.tag) {
                tag.className = 'kpi-tag ' + kpi.tag.class;
                tag.innerHTML = kpi.tag.text;
            }
        });
    }

    if (dashboardData.ringkasan) {
        const r = dashboardData.ringkasan;
        const totalEl = document.querySelector('.dark-card .total-respondents .value');
        if (totalEl && r.total > 0) totalEl.textContent = r.total;

        const demoValues = document.querySelectorAll('.dark-card .demographics .value');
        if (demoValues[0] && r.total > 0) {
            demoValues[0].innerHTML = r.laki + ' <span class="pct">' + r.pct_laki + '%</span>';
        }
        if (demoValues[1] && r.total > 0) {
            demoValues[1].innerHTML = r.perempuan + ' <span class="pct">' + r.pct_perempuan + '%</span>';
        }

        const confBar = document.querySelector('.confidence-bar');
        const confVal = document.querySelector('.confidence-val');
        if (confBar && r.confidence > 0) confBar.style.width = r.confidence + '%';
        if (confVal && r.confidence > 0) confVal.textContent = r.confidence + '%';
    }

    const emptyBanner = document.getElementById('surveyEmptyBanner');
    if (emptyBanner) emptyBanner.remove();

    initHealthChart(dashboardData.komparasiFaktor || buildEmptyKomparasiFaktor());
});

function buildEmptyKomparasiFaktor() {
    return [
        { label: 'Organizational values', score: 0, color: '#cbd5e1' },
        { label: 'Leader involvement', score: 0, color: '#cbd5e1' },
        { label: 'Institutional resources', score: 0, color: '#cbd5e1' },
        { label: 'Operational stability', score: 0, color: '#cbd5e1' },
        { label: 'Quality of workplace', score: 0, color: '#cbd5e1' },
        { label: 'Economic performance', score: 0, color: '#cbd5e1' },
    ];
}

function initHealthChart(komparasiFaktor) {
    const healthChartCanvas = document.getElementById('healthChart');
    if (!healthChartCanvas || !komparasiFaktor) return;

    const ctxHealth = healthChartCanvas.getContext('2d');
    const labels = komparasiFaktor.map(f => f.label);
    const scores = komparasiFaktor.map(f => f.score);
    const backgroundData = scores.map(() => 5);

    new Chart(ctxHealth, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    data: scores,
                    backgroundColor: scores.map(score => {
                        if (score <= 0) return '#e2e8f0';
                        if (score >= 3.0) return '#2563eb';
                        if (score >= 2.5) return '#3b82f6';
                        if (score < 2.0) return '#ef4444';
                        return '#94a3b8';
                    }),
                    borderRadius: 10,
                    borderSkipped: false,
                    barThickness: 16,
                    categoryPercentage: 0.8,
                    barPercentage: 0.9,
                    z: 10,
                },
                {
                    data: backgroundData,
                    backgroundColor: '#f1f5f9',
                    borderRadius: 10,
                    borderSkipped: false,
                    barThickness: 16,
                    categoryPercentage: 0.8,
                    barPercentage: 0.9,
                    z: 0,
                },
            ],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: { top: 20, right: 40, bottom: 0, left: 0 },
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: true,
                    backgroundColor: '#1e293b',
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: (ctx) => {
                            const v = ctx.raw;
                            return v > 0 ? ' Skor: ' + Number(v).toFixed(2) : ' Belum ada data';
                        },
                    },
                },
            },
            scales: {
                x: { display: false, max: 5, stacked: false },
                y: {
                    stacked: true,
                    grid: { display: false, drawBorder: false },
                    ticks: { display: false },
                },
            },
            animation: { duration: 800, easing: 'easeOutQuart' },
        },
        plugins: [{
            id: 'customLabels',
            afterDraw: (chart) => {
                const { ctx, data, chartArea: { left, right }, scales: { y } } = chart;
                ctx.save();
                data.labels.forEach((label, i) => {
                    const yPos = y.getPixelForTick(i);
                    const score = data.datasets[0].data[i];
                    ctx.font = '700 12px "Inter", sans-serif';
                    ctx.fillStyle = '#1e293b';
                    ctx.textAlign = 'left';
                    ctx.fillText(label, left, yPos - 15);
                    ctx.textAlign = 'right';
                    ctx.fillStyle = score > 0 ? '#1e293b' : '#94a3b8';
                    ctx.fillText(score > 0 ? Number(score).toFixed(2) : '—', right + 30, yPos + 5);
                });
                ctx.restore();
            },
        }],
    });
}
