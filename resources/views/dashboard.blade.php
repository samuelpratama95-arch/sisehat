<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat Dashboard</title>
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
                <a href="{{ url('/dashboard') }}" class="nav-item active">
                    <i class="ph ph-squares-four"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ url('/analysis') }}" class="nav-item">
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
                        <h1 class="page-title">Organizational Health Overview</h1>
                        <p class="page-subtitle">Pantau indikator kinerja organisasi utama berdasarkan survei karyawan
                            terbaru.</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn btn-outline">
                            <i class="ph ph-calendar-blank"></i>
                            Terakhir 30 Hari
                        </button>

                    </div>
                </div>

                @unless($hasSurveyData ?? false)
                    @include('partials.survey-empty-banner')
                @endunless

                <!-- KPI Grid -->
                <div class="kpi-grid">
                    <!-- KPI 1 -->
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon text-blue bg-blue-light"><i class="ph-fill ph-check-circle"></i></div>
                            <div class="kpi-tag tag-neutral">—</div>
                        </div>
                        <div class="kpi-title">ORGANIZATIONAL VALUES</div>
                        <div class="kpi-value">— <span class="kpi-subtext">Rata-rata</span></div>
                        <div class="progress-bar-container">
                            <div class="progress-bar bg-blue" style="width: 0%;"></div>
                        </div>
                    </div>
                    <!-- KPI 2 -->
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon text-orange bg-orange-light"><i class="ph-fill ph-users-three"></i></div>
                            <div class="kpi-tag tag-neutral">—</div>
                        </div>
                        <div class="kpi-title">LEADER INVOLVEMENT</div>
                        <div class="kpi-value">— <span class="kpi-subtext">Rata-rata</span></div>
                        <div class="progress-bar-container">
                            <div class="progress-bar bg-orange" style="width: 0%;"></div>
                        </div>
                    </div>
                    <!-- KPI 3 -->
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon text-red bg-red-light"><i class="ph-fill ph-archive-box"></i></div>
                            <div class="kpi-tag tag-neutral">—</div>
                        </div>
                        <div class="kpi-title">INSTITUTIONAL RESOURCES</div>
                        <div class="kpi-value">— <span class="kpi-subtext">Rata-rata</span></div>
                        <div class="progress-bar-container">
                            <div class="progress-bar bg-red" style="width: 0%;"></div>
                        </div>
                    </div>
                    <!-- KPI 4 -->
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon text-gray bg-gray-light"><i class="ph-fill ph-gear-six"></i></div>
                            <div class="kpi-tag tag-neutral">—</div>
                        </div>
                        <div class="kpi-title">OPERATIONAL STABILITY</div>
                        <div class="kpi-value">— <span class="kpi-subtext">Rata-rata</span></div>
                        <div class="progress-bar-container">
                            <div class="progress-bar bg-gray" style="width: 0%;"></div>
                        </div>
                    </div>
                    <!-- KPI 5 -->
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon text-yellow bg-yellow-light"><i class="ph-fill ph-shield-plus"></i></div>
                            <div class="kpi-tag tag-neutral">—</div>
                        </div>
                        <div class="kpi-title">QUALITY OF WORKPLACE</div>
                        <div class="kpi-value">— <span class="kpi-subtext">Rata-rata</span></div>
                        <div class="progress-bar-container">
                            <div class="progress-bar bg-yellow" style="width: 0%;"></div>
                        </div>
                    </div>
                    <!-- KPI 6 -->
                    <div class="kpi-card">
                        <div class="kpi-header">
                            <div class="kpi-icon text-blue bg-blue-light"><i class="ph-fill ph-coin-vertical"></i></div>
                            <div class="kpi-tag tag-neutral">—</div>
                        </div>
                        <div class="kpi-title">ECONOMIC PERFORMANCE</div>
                        <div class="kpi-value">— <span class="kpi-subtext">Rata-rata</span></div>
                        <div class="progress-bar-container">
                            <div class="progress-bar bg-blue" style="width: 0%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Middle Section -->
                <div class="middle-section">
                    <!-- Chart Card -->
                    <div class="card chart-card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title">Komparasi Faktor Kesehatan Organisasi</h3>
                                <p class="card-subtitle">Visualisasi 6 faktor utama berdasarkan skor rata-rata survei.
                                </p>
                            </div>
                            <button class="icon-btn"><i class="ph ph-dots-three"></i></button>
                        </div>
                        <div class="chart-container">
                            <canvas id="healthChart"></canvas>
                        </div>
                        <div class="chart-legend">
                            <div class="legend-item"><span class="legend-color bg-blue-dark"></span> TINGGI (>3.0)</div>
                            <div class="legend-item"><span class="legend-color bg-blue-light2"></span> MODERAT (2.5 -
                                3.0)</div>
                            <div class="legend-item"><span class="legend-color bg-red"></span> RENDAH (<2.0)</div>
                        </div>
                    </div>

                    <!-- Summary Card -->
                    <div class="card dark-card">
                        <div class="dark-card-title">
                            <i class="ph ph-users-three"></i> Ringkasan Sampel
                        </div>
                        <div class="dark-card-content">
                            <div class="total-respondents">
                                <span class="label">TOTAL RESPONDEN (N)</span>
                                <span class="value">0</span>
                            </div>
                            <div class="demographics">
                                <div>
                                    <span class="label">Laki-laki</span>
                                    <span class="value">0 <span class="pct">0%</span></span>
                                </div>
                                <div>
                                    <span class="label">Perempuan</span>
                                    <span class="value">0 <span class="pct">0%</span></span>
                                </div>
                            </div>
                            <div class="confidence">
                                <div class="confidence-header">
                                    <span class="label">Tingkat Keyakinan</span>
                                </div>
                                <div class="confidence-bar-wrapper">
                                    <div class="confidence-bar" style="width: 0%;"></div>
                                    <span class="confidence-val">0%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Section -->
                <div class="card table-card">
                    <div class="card-header">
                        <h3 class="card-title">Rincian Data per Departemen</h3>
                        <div class="table-actions">
                            <button class="btn btn-small">CSV</button>
                            <button class="btn btn-small">PDF</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>DEPARTEMEN</th>
                                    <th>RESPONDEN</th>
                                    <th>SKOR KESEHATAN</th>
                                    <th>STATUS</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="deptTableBody">
                                <tr class="empty-data-row">
                                    <td colspan="5" style="text-align:center;padding:32px;color:#94a3b8;font-size:14px;">
                                        Belum ada data departemen. Data akan muncul setelah survei karyawan dan owner terkumpul.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>window.SISEHAT_HAS_SURVEY_DATA = @json($hasSurveyData ?? false);</script>
    @if (!empty($dashboardData))
        <script>window.SISEHAT_DASHBOARD = @json($dashboardData);</script>
    @endif
    <script src="{{ asset('script.js') }}"></script>
    <script src="{{ asset('dashboard.js') }}"></script>
</body>

</html>
