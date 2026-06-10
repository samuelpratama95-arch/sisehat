document.addEventListener('DOMContentLoaded', function () {
    const data = window.SISEHAT_ANALYTICS;
    const hasData = window.SISEHAT_HAS_SURVEY_DATA === true && data;

    if (hasData) {
        applyDatatablesData(data);
    } else {
        const subtitle = document.getElementById('datatablesSubtitle');
        if (subtitle) {
            subtitle.textContent = 'Ringkasan statistik — belum ada data survei (N=0).';
        }
    }

    const tableRows = document.querySelectorAll('#mainDataTable tbody tr');
    tableRows.forEach((row) => {
        row.addEventListener('click', function () {
            tableRows.forEach((r) => (r.style.backgroundColor = ''));
            this.style.backgroundColor = '#f1f5f9';
        });
    });
});

function applyDatatablesData(data) {
    const subtitle = document.getElementById('datatablesSubtitle');
    const totalN = data.ringkasan?.total ?? 0;
    if (subtitle) {
        subtitle.textContent =
            'Ringkasan statistik untuk variabel kesehatan organisasi' +
            (totalN > 0 ? ' (N=' + totalN + ' responden, periode ' + (data.periode || '') + ').' : '.');
    }

    const tbody = document.querySelector('#mainDataTable tbody');
    if (tbody && data.data_table_rows?.length) {
        tbody.innerHTML = data.data_table_rows.map((row) => `
            <tr>
                <td>${escapeHtml(row.name)}</td>
                <td>${row.n}</td>
                <td style="color: #94a3b8;">${row.missing}</td>
                <td>${formatNum(row.mean)}</td>
                <td>${formatNum(row.median)}</td>
                <td>${formatNum(row.sd)}</td>
                <td>${formatNum(row.min)}</td>
                <td>${formatNum(row.max)}</td>
            </tr>
        `).join('');
    }

    const infoCards = document.querySelectorAll('.dt-bottom-grid .dt-info-card');
    if (infoCards[0] && data.validitas) {
        const v = data.validitas;
        infoCards[0].querySelector('.dt-stat-value').textContent = v.verified_pct + '%';
        const bar = infoCards[0].querySelector('.dt-progress-fill');
        if (bar) bar.style.width = v.verified_pct + '%';
        const desc = infoCards[0].querySelector('.dt-desc');
        if (desc) {
            desc.textContent =
                v.missing_total === 0
                    ? 'Tidak ada data yang hilang pada jawaban survei periode ini.'
                    : 'Terdapat ' + v.missing_total + ' data tidak lengkap.';
        }
    }

    if (infoCards[1] && data.variabilitas) {
        const vr = data.variabilitas;
        const tag = infoCards[1].querySelector('.dt-tag');
        if (tag) {
            tag.textContent = vr.label;
            tag.className = 'dt-tag ' + (vr.label === 'HIGH' ? 'dt-tag-high' : 'dt-tag-mod');
        }
        infoCards[1].querySelector('.dt-stat-value').textContent = vr.range;
        const bar = infoCards[1].querySelector('.dt-progress-fill');
        if (bar) bar.style.width = vr.progress + '%';
        const desc = infoCards[1].querySelector('.dt-desc');
        if (desc) desc.textContent = vr.desc;
    }
}

function formatNum(n) {
    if (n === 0 || n === null || n === undefined) return '—';
    return Number(n).toFixed(2);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
