document.addEventListener('DOMContentLoaded', function () {
    const data = window.SISEHAT_ANALYTICS;
    const hasData = window.SISEHAT_HAS_SURVEY_DATA === true && data;

    if (!hasData) {
        applyAnalysisEmptyState();
        initRadarChart(null);
        return;
    }

    applyAnalysisData(data);
    initRadarChart(data);
});

function applyAnalysisEmptyState() {
    const periodeBtn = document.getElementById('analysisPeriodeBtn');
    if (periodeBtn) {
        periodeBtn.innerHTML = '<i class="ph ph-calendar-blank"></i> Belum ada periode';
    }

    document.querySelectorAll('.stats-stack .stat-card h4').forEach((el) => {
        el.textContent = '—';
    });
    document.querySelectorAll('.stats-stack .highlight').forEach((el) => {
        el.textContent = '—';
    });
    document.querySelectorAll('.stats-stack .trend-up, .stats-stack .trend-down').forEach((el) => {
        el.style.display = 'none';
    });

    document.querySelectorAll('.factor-card').forEach((card) => {
        const tag = card.querySelector('.factor-tag');
        if (tag) {
            tag.className = 'factor-tag tag-neutral';
            tag.textContent = '—';
        }
        card.querySelectorAll('.factor-stats .stat-item strong').forEach((el) => {
            el.textContent = '—';
        });
        const bar = card.querySelector('.progress-bar');
        if (bar) bar.style.width = '0%';
    });

    const footer = document.getElementById('footerRekomendasiText');
    if (footer) {
        footer.textContent =
            'Belum ada data survei. Isi kuesioner owner atau minta karyawan mengisi survei untuk mendapatkan rekomendasi strategis.';
    }
}

function applyAnalysisData(data) {
    const periodeBtn = document.getElementById('analysisPeriodeBtn');
    if (periodeBtn && data.periode) {
        periodeBtn.innerHTML = '<i class="ph ph-calendar-blank"></i> ' + data.periode;
    }

    const statCards = document.querySelectorAll('.stats-stack .stat-card');
    if (data.highlight?.tertinggi && statCards[0]) {
        const h = data.highlight.tertinggi;
        const titleEl = statCards[0].querySelector('h4');
        if (titleEl) titleEl.textContent = h.label;
        const highlight = statCards[0].querySelector('.highlight');
        if (highlight && typeof h.score === 'number') highlight.textContent = h.score.toFixed(2);
        const trend = statCards[0].querySelector('.trend-up, .trend-down');
        if (trend) trend.style.display = 'none';
    }
    if (data.highlight?.terendah && statCards[1]) {
        const l = data.highlight.terendah;
        const titleEl = statCards[1].querySelector('h4');
        if (titleEl) titleEl.textContent = l.label;
        const highlight = statCards[1].querySelector('.highlight');
        if (highlight && typeof l.score === 'number') {
            highlight.textContent = l.score.toFixed(2);
            highlight.classList.add('text-red');
        }
        const trend = statCards[1].querySelector('.trend-up, .trend-down');
        if (trend) trend.style.display = 'none';
    }

    const grid = document.getElementById('factorsGrid');
    if (grid && data.factors_detail?.length) {
        const cards = grid.querySelectorAll('.factor-card');
        data.factors_detail.forEach((factor, i) => {
            const card = cards[i];
            if (!card || factor.mean <= 0) return;

            const titleSpan = card.querySelector('.factor-title span');
            if (titleSpan) titleSpan.textContent = factor.label_id;

            const icon = card.querySelector('.factor-title i');
            if (icon) {
                icon.className = 'ph-fill ' + factor.icon;
                icon.style.color = factor.icon_color;
            }

            const tag = card.querySelector('.factor-tag');
            if (tag && factor.tag) {
                tag.className = 'factor-tag ' + factor.tag.class;
                tag.textContent = factor.tag.text;
            }

            const stats = card.querySelectorAll('.factor-stats .stat-item strong');
            const values = [
                factor.mean.toFixed(2),
                factor.median.toFixed(2),
                factor.sd.toFixed(2),
                factor.min.toFixed(2),
                factor.max.toFixed(2),
            ];
            stats.forEach((el, idx) => {
                if (values[idx] !== undefined) el.textContent = values[idx];
            });

            const bar = card.querySelector('.progress-bar');
            if (bar) {
                bar.style.width = factor.progress + '%';
                bar.className = 'progress-bar ' + factor.bar_class;
            }
        });
    }

    const footer = document.getElementById('footerRekomendasiText');
    if (footer && data.footer_rekomendasi) {
        footer.innerHTML = data.footer_rekomendasi.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    }
}

function initRadarChart(data) {
    const radarChartCanvas = document.getElementById('radarChart');
    if (!radarChartCanvas) return;

    const orgData = data?.radar?.organisasi ?? [0, 0, 0, 0, 0, 0];
    const benchData = data?.radar?.benchmark ?? [3.5, 3.5, 3.5, 3.5, 3.5, 3.5];
    const hasScores = orgData.some((v) => v > 0);

    new Chart(radarChartCanvas.getContext('2d'), {
        type: 'radar',
        data: {
            labels: [
                ['NILAI', 'ORGANISASI'],
                ['KETERLIBATAN', 'PEMIMPIN'],
                ['SUMBER', 'DAYA'],
                ['STABILITAS', 'OPERASIONAL'],
                ['KUALITAS', 'KERJA'],
                ['PERFORMA', 'EKONOMI'],
            ],
            datasets: [
                {
                    label: 'Rata-rata Organisasi',
                    data: orgData,
                    backgroundColor: hasScores ? 'rgba(67, 24, 255, 0.2)' : 'rgba(226, 232, 240, 0.3)',
                    borderColor: hasScores ? '#4318ff' : '#cbd5e1',
                    pointBackgroundColor: hasScores ? '#4318ff' : '#cbd5e1',
                    pointBorderColor: '#fff',
                    borderWidth: 2,
                },
                {
                    label: 'Benchmark Industri',
                    data: benchData,
                    backgroundColor: 'transparent',
                    borderColor: '#cbd5e1',
                    borderDash: [5, 5],
                    pointBackgroundColor: '#cbd5e1',
                    pointBorderColor: '#fff',
                    borderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        title: (context) => context[0].label.replace(/,/g, ' '),
                        label: (ctx) => {
                            const v = ctx.raw;
                            return v > 0 ? ' ' + Number(v).toFixed(2) : ' Belum ada data';
                        },
                    },
                },
            },
            scales: {
                r: {
                    angleLines: { display: true, color: '#f1f5f9' },
                    grid: { color: '#f1f5f9' },
                    pointLabels: {
                        font: { family: 'Inter', size: 9, weight: '600' },
                        color: '#94a3b8',
                    },
                    ticks: { display: false, min: 0, max: 5, stepSize: 1 },
                },
            },
        },
    });
}
