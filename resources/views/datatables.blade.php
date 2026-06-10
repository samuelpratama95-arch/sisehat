<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat - Data Tables</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .dt-container {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .dt-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #f1f5f9;
            overflow: hidden;
        }

        .dt-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .dt-table th {
            padding: 16px 24px;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .dt-table td {
            padding: 16px 24px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .dt-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .dt-table tbody tr:last-child td {
            border-bottom: none;
        }

        .dt-table th:not(:first-child),
        .dt-table td:not(:first-child) {
            text-align: center;
        }

        .dt-table td:first-child {
            font-weight: 500;
            color: #1e293b;
        }

        .dt-bottom-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .dt-info-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.02);
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
        }

        .dt-info-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .dt-info-title {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
        }

        .dt-tag {
            font-size: 10px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .dt-tag-high {
            background-color: #dcfce7;
            color: #10b981;
        }

        .dt-tag-mod {
            background-color: #e0e7ff;
            color: #4f46e5;
        }

        .dt-stat-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 12px;
        }

        .dt-stat-label {
            font-size: 13px;
            color: #64748b;
        }

        .dt-stat-value {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }

        .dt-progress-bg {
            height: 6px;
            background-color: #f1f5f9;
            border-radius: 3px;
            margin-bottom: 16px;
            overflow: hidden;
        }

        .dt-progress-fill {
            height: 100%;
            border-radius: 3px;
        }

        .dt-fill-green { background-color: #10b981; }
        .dt-fill-blue { background-color: #3b82f6; }

        .dt-desc {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.5;
        }

        .dt-help-desc {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 24px;
            flex: 1;
        }

        .dt-link {
            font-size: 13px;
            font-weight: 600;
            color: #0ea5e9;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .dt-link:hover {
            text-decoration: underline;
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
                <a href="{{ url('/insights') }}" class="nav-item">
                    <i class="ph ph-lightbulb"></i>
                    <span>Insights</span>
                </a>
                <a href="{{ url('/datatables') }}" class="nav-item active">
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

            <!-- Content -->
            <div class="content-wrapper">
                <div class="header-section" style="margin-bottom: 24px;">
                    <div>
                        <h1 class="page-title">Analisis Faktor Organisasi</h1>
                        <p class="page-subtitle" id="datatablesSubtitle">Ringkasan statistik untuk variabel kesehatan organisasi.</p>
                    </div>
                </div>

                @unless($hasSurveyData ?? false)
                    @include('partials.survey-empty-banner')
                @endunless

                <div class="dt-container">
                    <!-- Table Card -->
                    <div class="dt-card">
                        <table class="dt-table" id="mainDataTable">
                            <thead>
                                <tr>
                                    <th>FACTOR NAME</th>
                                    <th>N</th>
                                    <th>MISSING</th>
                                    <th>MEAN</th>
                                    <th>MEDIAN</th>
                                    <th>SD</th>
                                    <th>MINIMUM</th>
                                    <th>MAXIMUM</th>
                                </tr>
                            </thead>
                            <tbody id="mainDataTableBody">
                                @foreach ([
                                    'Organizational values',
                                    'Leader involvement',
                                    'Institutional resources',
                                    'Operational stability',
                                    'The quality of the workplace',
                                    'Economic performance',
                                ] as $factorName)
                                <tr>
                                    <td>{{ $factorName }}</td>
                                    <td>0</td>
                                    <td style="color: #94a3b8;">0</td>
                                    <td>—</td>
                                    <td>—</td>
                                    <td>—</td>
                                    <td>—</td>
                                    <td>—</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Bottom Cards -->
                    <div class="dt-bottom-grid">
                        <div class="dt-info-card">
                            <div class="dt-info-header">
                                <h3 class="dt-info-title">Validitas Data</h3>
                                <span class="dt-tag dt-tag-high">HIGH</span>
                            </div>
                            <div class="dt-stat-row">
                                <span class="dt-stat-label">Responden Terverifikasi</span>
                                <span class="dt-stat-value">0%</span>
                            </div>
                            <div class="dt-progress-bg">
                                <div class="dt-progress-fill dt-fill-green" style="width: 0%;"></div>
                            </div>
                            <p class="dt-desc">Menunggu pengisian survei karyawan dan owner.</p>
                        </div>

                        <div class="dt-info-card">
                            <div class="dt-info-header">
                                <h3 class="dt-info-title">Variabilitas (SD)</h3>
                                <span class="dt-tag dt-tag-mod">—</span>
                            </div>
                            <div class="dt-stat-row">
                                <span class="dt-stat-label">Rentang Deviasi Standar</span>
                                <span class="dt-stat-value">—</span>
                            </div>
                            <div class="dt-progress-bg">
                                <div class="dt-progress-fill dt-fill-blue" style="width: 0%;"></div>
                            </div>
                            <p class="dt-desc">Belum ada data untuk menghitung variabilitas.</p>
                        </div>

                        <div class="dt-info-card">
                            <div class="dt-info-header">
                                <h3 class="dt-info-title">Bantuan Analisis</h3>
                            </div>
                            <p class="dt-help-desc">Butuh interpretasi mendalam untuk data kesehatan organisasi Anda?</p>
                            <a href="#" class="dt-link">Buka Panduan Statistik <i class="ph-bold ph-arrow-right"></i></a>
                        </div>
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
    <script src="{{ asset('datatables.js') }}"></script>
</body>
</html>
