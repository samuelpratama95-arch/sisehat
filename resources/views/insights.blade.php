<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat - Insights</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .insights-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .exec-summary-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
        }

        .exec-subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .mini-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .mini-stat-box {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 16px;
            display: flex;
            flex-direction: column;
        }

        .mini-stat-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .mini-stat-value-row {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-bottom: 12px;
        }

        .mini-stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
        }

        .trend-badge {
            font-size: 12px;
            font-weight: 600;
        }

        .trend-up { color: #05cd99; }
        .trend-neutral { color: #f59e0b; }

        .mini-progress-bg {
            height: 6px;
            background-color: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
        }

        .mini-progress-fill {
            height: 100%;
            border-radius: 3px;
        }

        .bg-teal { background-color: #05cd99; }
        .bg-dark { background-color: #1e293b; }
        .bg-slate { background-color: #94a3b8; }

        .exec-paragraph {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
        }

        .doughnut-container {
            position: relative;
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 24px;
            margin-top: 24px;
        }

        .doughnut-center-text {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .doughnut-center-value {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }

        .doughnut-center-label {
            font-size: 10px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sentiment-legend {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .sentiment-legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            color: #475569;
        }

        .legend-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .dot-green { background-color: #05cd99; }
        .dot-yellow { background-color: #f59e0b; }
        .dot-red { background-color: #ef4444; }

        .legend-pct {
            font-weight: 600;
            color: #1e293b;
        }

        .section-header {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
        }

        .rekomendasi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .rek-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid transparent;
        }

        .rek-card-green {
            border: 1px solid rgba(5, 205, 153, 0.3);
            border-left: 4px solid #05cd99;
        }

        .rek-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .rek-tag {
            font-size: 10px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .rek-tag-red { background-color: #fee2e2; color: #ef4444; }
        .rek-tag-yellow { background-color: #fef3c7; color: #f59e0b; }
        .rek-tag-green { background-color: #dcfce7; color: #05cd99; }

        .rek-icon {
            font-size: 20px;
        }

        .rek-icon-red { color: #ef4444; }
        .rek-icon-yellow { color: #f59e0b; }
        .rek-icon-green { color: #05cd99; }

        .rek-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .rek-desc {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
            flex: 1;
            margin-bottom: 20px;
        }

        .rek-link {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: opacity 0.3s;
        }

        .rek-link:hover {
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <i class="ph-fill ph-shield-check" style="color: #4f46e5; font-size: 24px;"></i>
                <h2>SiSehat</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ url('/dashboard') }}" class="nav-item">
                    <i class="ph ph-squares-four"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ url('/analysis') }}" class="nav-item">
                    <i class="ph ph-chart-bar"></i>
                    <span>Factor Analysis</span>
                </a>
                <a href="{{ url('/insights') }}" class="nav-item active">
                    <i class="ph ph-lightbulb"></i>
                    <span>Insights</span>
                </a>
                <a href="{{ url('/datatables') }}" class="nav-item">
                    <i class="ph ph-table"></i>
                    <span>Data Tables</span>
                </a>
                <a href="{{ url('/entryform') }}" class="nav-item">
                    <i class="ph ph-note-pencil"></i>
                    <span>Entry Form</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="search-bar">
                    <i class="ph ph-magnifying-glass"></i>
                    <input type="text" placeholder="Cari metrik atau laporan...">
                </div>
                <div class="topbar-actions">
                    <button class="icon-btn"><i class="ph ph-bell"></i></button>
                    <button class="icon-btn"><i class="ph ph-gear"></i></button>
                    <button class="icon-btn"><i class="ph ph-question"></i></button>
                    @include('partials.profile-dropdown')
                </div>
            </header>

            <!-- Insights Content -->
            <div class="content-wrapper">
                <div class="header-section" style="margin-bottom: 24px;">
                    <div>
                        <h1 class="page-title">Analisis Strategis & Insight</h1>
                        <p class="page-subtitle">Tinjauan kesehatan organisasi kuartal terakhir berdasarkan data real-time.</p>
                    </div>
                </div>

                @unless($hasSurveyData ?? false)
                    @include('partials.survey-empty-banner')
                @endunless

                <div class="insights-grid">
                    <!-- Left Column: Ringkasan Eksekutif -->
                    <div class="card">
                        <div class="exec-summary-header">
                            <div>
                                <h3 class="card-title">Ringkasan Eksekutif</h3>
                                <p class="exec-subtitle">Dihasilkan oleh AI • Pembaruan Terakhir: 5 Menit yang lalu</p>
                            </div>
                            <button class="icon-btn"><i class="ph ph-dots-three-vertical"></i></button>
                        </div>
                        
                        <div class="mini-stats-grid">
                            <div class="mini-stat-box">
                                <span class="mini-stat-label">SKOR KESEHATAN</span>
                                <div class="mini-stat-value-row">
                                    <span class="mini-stat-number">78</span>
                                    <span class="trend-badge trend-up">~+4%</span>
                                </div>
                                <div class="mini-progress-bg">
                                    <div class="mini-progress-fill bg-teal" style="width: 78%;"></div>
                                </div>
                            </div>
                            <div class="mini-stat-box">
                                <span class="mini-stat-label">PARTISIPASI</span>
                                <div class="mini-stat-value-row">
                                    <span class="mini-stat-number">92%</span>
                                    <span class="trend-badge trend-up">~+12%</span>
                                </div>
                                <div class="mini-progress-bg">
                                    <div class="mini-progress-fill bg-dark" style="width: 92%;"></div>
                                </div>
                            </div>
                            <div class="mini-stat-box">
                                <span class="mini-stat-label">SENTIMEN NET</span>
                                <div class="mini-stat-value-row">
                                    <span class="mini-stat-number">64</span>
                                    <span class="trend-badge trend-neutral">~0%</span>
                                </div>
                                <div class="mini-progress-bg">
                                    <div class="mini-progress-fill bg-slate" style="width: 64%;"></div>
                                </div>
                            </div>
                        </div>

                        <p class="exec-paragraph">
                            Kesehatan organisasi saat ini berada pada level <strong>Stabil</strong>. Analisis kami menunjukkan peningkatan signifikan pada keterlibatan karyawan sebesar 12% pasca implementasi program fleksibilitas kerja. Namun, terdapat kekhawatiran yang muncul terkait kejelasan jenjang karir di departemen operasional. Secara keseluruhan, sentimen tetap positif meskipun efisiensi komunikasi internal membutuhkan perhatian segera untuk menjaga momentum pertumbuhan.
                        </p>
                    </div>

                    <!-- Right Column: Distribusi Sentimen -->
                    <div class="card">
                        <h3 class="card-title">Distribusi Sentimen</h3>
                        
                        <div class="doughnut-container">
                            <canvas id="sentimentChart"></canvas>
                            <div class="doughnut-center-text">
                                <span class="doughnut-center-value">1,240</span>
                                <span class="doughnut-center-label">RESPONDEN</span>
                            </div>
                        </div>

                        <div class="sentiment-legend">
                            <div class="sentiment-legend-item">
                                <div class="legend-left">
                                    <span class="legend-dot dot-green"></span>
                                    <span>Positif</span>
                                </div>
                                <span class="legend-pct">60%</span>
                            </div>
                            <div class="sentiment-legend-item">
                                <div class="legend-left">
                                    <span class="legend-dot dot-yellow"></span>
                                    <span>Netral</span>
                                </div>
                                <span class="legend-pct">25%</span>
                            </div>
                            <div class="sentiment-legend-item">
                                <div class="legend-left">
                                    <span class="legend-dot dot-red"></span>
                                    <span>Negatif</span>
                                </div>
                                <span class="legend-pct">15%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <h2 class="section-header">Rekomendasi Strategis</h2>
                
                <div class="rekomendasi-grid" id="rekomendasiGrid">
                    <!-- Card 1 -->
                    <div class="rek-card">
                        <div class="rek-header">
                            <span class="rek-tag rek-tag-red">PRIORITAS TINGGI</span>
                            <i class="ph ph-warning-circle rek-icon rek-icon-red"></i>
                        </div>
                        <h3 class="rek-title">Restrukturisasi Komunikasi Internal</h3>
                        <p class="rek-desc">Tim operasional melaporkan hambatan informasi yang kritis. Implementasi platform kolaborasi terpadu diperlukan segera.</p>
                        <a href="#" class="rek-link">Lihat Detail <i class="ph ph-arrow-right"></i></a>
                    </div>

                    <!-- Card 2 -->
                    <div class="rek-card">
                        <div class="rek-header">
                            <span class="rek-tag rek-tag-yellow">PRIORITAS MENENGAH</span>
                            <i class="ph ph-warning rek-icon rek-icon-yellow"></i>
                        </div>
                        <h3 class="rek-title">Pemetaan Jenjang Karir</h3>
                        <p class="rek-desc">Membangun transparansi dalam promosi dan pengembangan diri untuk meningkatkan retensi bakat jangka panjang.</p>
                        <a href="#" class="rek-link">Lihat Detail <i class="ph ph-arrow-right"></i></a>
                    </div>

                    <!-- Card 3 -->
                    <div class="rek-card rek-card-green">
                        <div class="rek-header">
                            <span class="rek-tag rek-tag-green">PRIORITAS RENDAH</span>
                            <i class="ph ph-check-circle rek-icon rek-icon-green"></i>
                        </div>
                        <h3 class="rek-title">Optimalisasi Ruang Kerja</h3>
                        <p class="rek-desc">Peningkatan fasilitas kantor untuk mendukung budaya hybrid dan kenyamanan karyawan saat on-site.</p>
                        <a href="#" class="rek-link">Lihat Detail <i class="ph ph-arrow-right"></i></a>
                    </div>
                </div>

            </div>
        </main>
    </div>
    <script>window.SISEHAT_HAS_SURVEY_DATA = @json($hasSurveyData ?? false);</script>
    @if (!empty($analyticsData))
        <script>window.SISEHAT_ANALYTICS = @json($analyticsData);</script>
    @endif
    <script src="{{ asset('script.js') }}"></script>
    <script src="{{ asset('insights.js') }}"></script>
</body>
</html>
