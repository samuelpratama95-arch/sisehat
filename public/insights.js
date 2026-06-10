document.addEventListener('DOMContentLoaded', function () {
    const data = window.SISEHAT_ANALYTICS;
    const hasData = window.SISEHAT_HAS_SURVEY_DATA === true && data?.insights;

    if (!hasData) {
        applyInsightsEmptyState();
        initSentimentChart(null);
        return;
    }

    applyInsightsData(data);
    initSentimentChart(data);
});

function applyInsightsEmptyState() {
    const miniBoxes = document.querySelectorAll('.mini-stats-grid .mini-stat-box');
    miniBoxes.forEach((box, i) => {
        const num = box.querySelector('.mini-stat-number');
        if (num) num.textContent = i === 1 ? '0%' : '0';
        const bar = box.querySelector('.mini-progress-fill');
        if (bar) bar.style.width = '0%';
        const badge = box.querySelector('.trend-badge');
        if (badge) badge.style.display = 'none';
    });

    const execSubtitle = document.querySelector('.exec-subtitle');
    if (execSubtitle) {
        execSubtitle.textContent = 'Menunggu data survei karyawan dan owner';
    }

    const paragraph = document.querySelector('.exec-paragraph');
    if (paragraph) {
        paragraph.textContent =
            'Ringkasan eksekutif akan muncul setelah ada respon survei. Silakan bagikan form karyawan atau isi form owner terlebih dahulu.';
    }

    const centerValue = document.querySelector('.doughnut-center-value');
    const centerLabel = document.querySelector('.doughnut-center-label');
    if (centerValue) centerValue.textContent = '0';
    if (centerLabel) centerLabel.textContent = 'JAWABAN';

    document.querySelectorAll('.sentiment-legend-item .legend-pct').forEach((el) => {
        el.textContent = '0%';
    });

    const grid = document.getElementById('rekomendasiGrid');
    if (grid) {
        grid.innerHTML = `
            <div class="rek-card" style="grid-column: 1 / -1;">
                <h3 class="rek-title">Belum ada rekomendasi</h3>
                <p class="rek-desc">Rekomendasi strategis dihasilkan otomatis setelah kuesioner karyawan dan/atau owner diisi.</p>
                <a href="/entryform" class="rek-link">Isi Form Owner <i class="ph ph-arrow-right"></i></a>
            </div>
        `;
    }
}

function applyInsightsData(data) {
    const ins = data.insights;

    const miniBoxes = document.querySelectorAll('.mini-stats-grid .mini-stat-box');
    if (miniBoxes[0]) {
        miniBoxes[0].querySelector('.mini-stat-number').textContent = ins.skor_kesehatan;
        const bar = miniBoxes[0].querySelector('.mini-progress-fill');
        if (bar) bar.style.width = ins.skor_kesehatan + '%';
    }
    if (miniBoxes[1]) {
        miniBoxes[1].querySelector('.mini-stat-number').textContent = ins.partisipasi + '%';
        const bar = miniBoxes[1].querySelector('.mini-progress-fill');
        if (bar) bar.style.width = ins.partisipasi + '%';
    }
    if (miniBoxes[2]) {
        miniBoxes[2].querySelector('.mini-stat-number').textContent = ins.sentimen_net;
        const bar = miniBoxes[2].querySelector('.mini-progress-fill');
        if (bar) bar.style.width = Math.min(100, Math.max(0, ins.sentimen_net)) + '%';
    }

    miniBoxes.forEach((box) => {
        const badge = box.querySelector('.trend-badge');
        if (badge) badge.style.display = 'none';
    });

    const execSubtitle = document.querySelector('.exec-subtitle');
    if (execSubtitle && data.periode) {
        execSubtitle.textContent = 'Dihasilkan otomatis dari survei • Periode: ' + data.periode;
    }

    const paragraph = document.querySelector('.exec-paragraph');
    if (paragraph && ins.ringkasan_teks) {
        paragraph.innerHTML = ins.ringkasan_teks.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    }

    const centerValue = document.querySelector('.doughnut-center-value');
    const centerLabel = document.querySelector('.doughnut-center-label');
    if (centerValue) {
        centerValue.textContent = data.ringkasan?.total ?? ins.total_jawaban ?? 0;
    }
    if (centerLabel) centerLabel.textContent = 'JAWABAN';

    const dist = ins.sentimen_distribusi;
    const total = ins.total_jawaban || 1;
    const pcts = {
        positif: Math.round((dist.positif / total) * 100),
        netral: Math.round((dist.netral / total) * 100),
        negatif: Math.round((dist.negatif / total) * 100),
    };

    const legendItems = document.querySelectorAll('.sentiment-legend-item .legend-pct');
    if (legendItems[0]) legendItems[0].textContent = pcts.positif + '%';
    if (legendItems[1]) legendItems[1].textContent = pcts.netral + '%';
    if (legendItems[2]) legendItems[2].textContent = pcts.negatif + '%';

    renderRekomendasi(data.rekomendasi ?? []);
}

function renderRekomendasi(cards) {
    const grid = document.getElementById('rekomendasiGrid');
    if (!grid || !cards.length) return;

    const config = {
        tinggi: {
            tag: 'PRIORITAS TINGGI',
            tagClass: 'rek-tag-red',
            icon: 'ph-warning-circle',
            iconClass: 'rek-icon-red',
            cardClass: '',
        },
        menengah: {
            tag: 'PRIORITAS MENENGAH',
            tagClass: 'rek-tag-yellow',
            icon: 'ph-warning',
            iconClass: 'rek-icon-yellow',
            cardClass: '',
        },
        rendah: {
            tag: 'PRIORITAS RENDAH',
            tagClass: 'rek-tag-green',
            icon: 'ph-check-circle',
            iconClass: 'rek-icon-green',
            cardClass: ' rek-card-green',
        },
    };

    grid.innerHTML = cards.slice(0, 3).map((card) => {
        const c = config[card.prioritas] ?? config.menengah;
        return `
            <div class="rek-card${c.cardClass}">
                <div class="rek-header">
                    <span class="rek-tag ${c.tagClass}">${c.tag}</span>
                    <i class="ph ${c.icon} rek-icon ${c.iconClass}"></i>
                </div>
                <h3 class="rek-title">${escapeHtml(card.title)}</h3>
                <p class="rek-desc">${escapeHtml(card.desc)}</p>
                <a href="/analysis" class="rek-link">Lihat Detail <i class="ph ph-arrow-right"></i></a>
            </div>
        `;
    }).join('');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function initSentimentChart(data) {
    const sentimentChartCanvas = document.getElementById('sentimentChart');
    if (!sentimentChartCanvas) return;

    const dist = data?.insights?.sentimen_distribusi ?? { positif: 0, netral: 0, negatif: 0 };
    const total = (dist.positif + dist.netral + dist.negatif) || 1;
    const hasScores = (dist.positif + dist.netral + dist.negatif) > 0;
    const chartData = hasScores
        ? [
            Math.round((dist.positif / total) * 100),
            Math.round((dist.netral / total) * 100),
            Math.round((dist.negatif / total) * 100),
        ]
        : [0, 0, 0];

    new Chart(sentimentChartCanvas.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Positif', 'Netral', 'Negatif'],
            datasets: [{
                data: chartData,
                backgroundColor: hasScores
                    ? ['#05cd99', '#f59e0b', '#ef4444']
                    : ['#e2e8f0', '#e2e8f0', '#e2e8f0'],
                borderWidth: 0,
                hoverOffset: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => {
                            const v = context.raw;
                            return v > 0 ? ' ' + context.label + ': ' + v + '%' : ' Belum ada data';
                        },
                    },
                },
            },
        },
    });
}
