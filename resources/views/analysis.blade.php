<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat - Analisis Faktor Organisasi</title>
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
                <a href="{{ url('/analysis') }}" class="nav-item active">
                    <i class="ph ph-chart-bar"></i>
                    <span>Factor Analysis</span>
                </a>
                <a href="{{ url('/insights') }}" class="nav-item">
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

            <!-- Dashboard Content -->
            <div class="content-wrapper">
                <div class="header-section">
                    <div>
                        <h1 class="page-title">Analisis Faktor Organisasi</h1>
                        <p class="page-subtitle">Deep dive ke dalam 6 pilar utama kesehatan organisasi berdasarkan data survei terbaru. Identifikasi kekuatan dan area untuk perbaikan strategis.</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-outline" id="analysisPeriodeBtn">
                            <i class="ph ph-calendar-blank"></i>
                            Q3 2023 - Sekarang
                        </button>
                    </div>
                </div>

                @unless($hasSurveyData ?? false)
                    @include('partials.survey-empty-banner')
                @endunless

                <!-- Top 3 Columns Grid -->
                <div class="analysis-top-grid">
                    <!-- Radar Chart Card -->
                    <div class="card radar-card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title" style="font-size: 14px;">Perbandingan Mean Antar Faktor</h3>
                                <p class="card-subtitle" style="font-size: 10px; text-transform: uppercase;">Visualisasi Radar Kesehatan Organisasi</p>
                            </div>
                            <button class="icon-btn"><i class="ph ph-dots-three-vertical"></i></button>
                        </div>
                        <div class="radar-container">
                            <canvas id="radarChart"></canvas>
                        </div>
                        <div class="radar-legend">
                            <div class="legend-item"><span class="legend-circle bg-blue-dark"></span> Rata-rata Organisasi</div>
                            <div class="legend-item"><span class="legend-circle bg-gray-light"></span> Benchmark Industri</div>
                        </div>
                    </div>

                    <!-- Image Card -->
                    <div class="image-card">
                        <div class="image-overlay"></div>
                        <div class="image-content">
                            <span class="trend-tag">TREND UTAMA</span>
                            <h3>Optimasi Sumber Daya</h3>
                            <p>Peningkatan efisiensi sebesar 12% tercatat pada kuartal ini melalui redistribusi sumber daya institusional.</p>
                        </div>
                    </div>

                    <!-- Stats Stack -->
                    <div class="stats-stack">
                        <div class="stat-card stat-green">
                            <div class="stat-icon-top"><i class="ph ph-trend-up"></i></div>
                            <div class="stat-content">
                                <span class="stat-label">SKOR KESEHATAN TERTINGGI</span>
                                <h4>Nilai Organisasi</h4>
                                <div class="stat-value">
                                    <span class="highlight">4.82</span> / 5.0 
                                    <span class="trend-up"><i class="ph-fill ph-caret-up"></i> 4% vs bln lalu</span>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card stat-white">
                            <div class="stat-icon-top text-red"><i class="ph ph-warning"></i></div>
                            <div class="stat-content">
                                <span class="stat-label text-muted">PERHATIAN DIBUTUHKAN</span>
                                <h4 class="text-dark">Stabilitas Operasional</h4>
                                <div class="stat-value text-dark">
                                    <span class="highlight text-red">3.15</span> / 5.0 
                                    <span class="trend-down"><i class="ph-fill ph-caret-down"></i> 2% vs bln lalu</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6 Factors Grid -->
                <div class="factors-grid" id="factorsGrid">
                    <!-- Factor 1 -->
                    <div class="factor-card">
                        <div class="factor-header">
                            <div class="factor-title">
                                <i class="ph-fill ph-check-circle" style="color: #05cd99;"></i>
                                <span>Nilai Organisasi</span>
                            </div>
                            <span class="factor-tag tag-success-light">OPTIMAL</span>
                        </div>
                        <div class="factor-stats">
                            <div class="stat-item"><span>Mean</span><strong>4.8</strong></div>
                            <div class="stat-item"><span>Med</span><strong>5.0</strong></div>
                            <div class="stat-item"><span>SD</span><strong>0.4</strong></div>
                            <div class="stat-item"><span>Min</span><strong>4.0</strong></div>
                            <div class="stat-item"><span>Max</span><strong>5.0</strong></div>
                        </div>
                        <div class="progress-bar-container mt-auto">
                            <div class="progress-bar bg-blue" style="width: 96%;"></div>
                        </div>
                    </div>

                    <!-- Factor 2 -->
                    <div class="factor-card">
                        <div class="factor-header">
                            <div class="factor-title">
                                <i class="ph-fill ph-users-three" style="color: #4318ff;"></i>
                                <span>Keterlibatan Pemimpin</span>
                            </div>
                            <span class="factor-tag tag-blue-light">STABIL</span>
                        </div>
                        <div class="factor-stats">
                            <div class="stat-item"><span>Mean</span><strong>4.2</strong></div>
                            <div class="stat-item"><span>Med</span><strong>4.0</strong></div>
                            <div class="stat-item"><span>SD</span><strong>0.8</strong></div>
                            <div class="stat-item"><span>Min</span><strong>2.0</strong></div>
                            <div class="stat-item"><span>Max</span><strong>5.0</strong></div>
                        </div>
                        <div class="progress-bar-container mt-auto">
                            <div class="progress-bar bg-blue-light2" style="width: 84%;"></div>
                        </div>
                    </div>

                    <!-- Factor 3 -->
                    <div class="factor-card">
                        <div class="factor-header">
                            <div class="factor-title">
                                <i class="ph-fill ph-archive-box" style="color: #eab308;"></i>
                                <span>Sumber Daya</span>
                            </div>
                            <span class="factor-tag tag-warning-light">PENINJAUAN</span>
                        </div>
                        <div class="factor-stats">
                            <div class="stat-item"><span>Mean</span><strong>3.8</strong></div>
                            <div class="stat-item"><span>Med</span><strong>4.0</strong></div>
                            <div class="stat-item"><span>SD</span><strong>0.9</strong></div>
                            <div class="stat-item"><span>Min</span><strong>1.5</strong></div>
                            <div class="stat-item"><span>Max</span><strong>5.0</strong></div>
                        </div>
                        <div class="progress-bar-container mt-auto">
                            <div class="progress-bar bg-red" style="width: 76%;"></div>
                        </div>
                    </div>

                    <!-- Factor 4 -->
                    <div class="factor-card">
                        <div class="factor-header">
                            <div class="factor-title">
                                <i class="ph-fill ph-gear-six" style="color: #ef4444;"></i>
                                <span>Stabilitas Operasional</span>
                            </div>
                            <span class="factor-tag tag-danger-light">KRITIS</span>
                        </div>
                        <div class="factor-stats">
                            <div class="stat-item"><span>Mean</span><strong>3.1</strong></div>
                            <div class="stat-item"><span>Med</span><strong>3.0</strong></div>
                            <div class="stat-item"><span>SD</span><strong>1.2</strong></div>
                            <div class="stat-item"><span>Min</span><strong>1.0</strong></div>
                            <div class="stat-item"><span>Max</span><strong>4.5</strong></div>
                        </div>
                        <div class="progress-bar-container mt-auto">
                            <div class="progress-bar bg-gray" style="width: 62%;"></div>
                        </div>
                    </div>

                    <!-- Factor 5 -->
                    <div class="factor-card">
                        <div class="factor-header">
                            <div class="factor-title">
                                <i class="ph-fill ph-shield-plus" style="color: #05cd99;"></i>
                                <span>Kualitas Kerja</span>
                            </div>
                            <span class="factor-tag tag-success-light">BAIK</span>
                        </div>
                        <div class="factor-stats">
                            <div class="stat-item"><span>Mean</span><strong>4.5</strong></div>
                            <div class="stat-item"><span>Med</span><strong>4.5</strong></div>
                            <div class="stat-item"><span>SD</span><strong>0.5</strong></div>
                            <div class="stat-item"><span>Min</span><strong>3.5</strong></div>
                            <div class="stat-item"><span>Max</span><strong>5.0</strong></div>
                        </div>
                        <div class="progress-bar-container mt-auto">
                            <div class="progress-bar bg-warning" style="width: 90%;"></div>
                        </div>
                    </div>

                    <!-- Factor 6 -->
                    <div class="factor-card">
                        <div class="factor-header">
                            <div class="factor-title">
                                <i class="ph-fill ph-coin-vertical" style="color: #4318ff;"></i>
                                <span>Performa Ekonomi</span>
                            </div>
                            <span class="factor-tag tag-blue-light">BERTUMBUH</span>
                        </div>
                        <div class="factor-stats">
                            <div class="stat-item"><span>Mean</span><strong>4.0</strong></div>
                            <div class="stat-item"><span>Med</span><strong>4.0</strong></div>
                            <div class="stat-item"><span>SD</span><strong>0.7</strong></div>
                            <div class="stat-item"><span>Min</span><strong>2.5</strong></div>
                            <div class="stat-item"><span>Max</span><strong>5.0</strong></div>
                        </div>
                        <div class="progress-bar-container mt-auto">
                            <div class="progress-bar bg-warning" style="width: 80%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Footer Banner -->
                <div class="footer-banner">
                    <div class="banner-content">
                        <h3>Tindakan Strategis yang<br>Direkomendasikan</h3>
                        <p id="footerRekomendasiText">Berdasarkan data di atas, prioritaskan perbaikan pada <strong>Stabilitas Operasional</strong> untuk mencegah burnout tim dan ketidakefisienan biaya produksi di kuartal mendatang.</p>
                    </div>
                    <div class="banner-actions">
                        <button class="btn btn-white">Unduh Laporan PDF</button>
                        <button class="btn btn-outline-dark">Jadwalkan Konsultasi</button>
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
    <script src="{{ asset('analysis.js') }}"></script>
</body>

</html>
