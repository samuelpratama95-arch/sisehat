<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat - Entry Form</title>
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
                <a href="{{ route('entryform.owner') }}" class="nav-item active">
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

            <!-- Entry Form Content -->
            <div class="content-wrapper">
                <div class="header-section" style="margin-bottom: 24px;">
                    <div>
                        <h1 class="page-title">Formulir Audit Kesehatan Organisasi</h1>
                        <p class="page-subtitle">Masukkan hasil survei terbaru untuk menganalisis performa internal UMKM Anda.</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <h2 class="section-title">Pertanyaan <span style="font-size: 14px; color: #94a3b8; font-weight: 500;">(Owner — {{ $questionsByPilar->flatten()->count() }} item)</span></h2>

                <form id="auditForm" class="questions-list" method="POST" action="{{ route('entryform.owner.submit') }}">
                    @csrf
                    @include('partials.questions-section')

                    <div style="display: flex; justify-content: flex-end; margin-top: 16px;">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>

            </div>
        </main>
    </div>
    
    <script src="{{ asset('script.js') }}"></script>
    <script src="{{ asset('entryform.js') }}"></script>
</body>

</html>
