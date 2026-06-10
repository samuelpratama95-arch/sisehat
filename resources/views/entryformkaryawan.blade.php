<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat - Entry Form Karyawan</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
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
                <a href="{{ route('login') }}" class="nav-item">
                    <i class="ph ph-arrow-left"></i>
                    <span>Kembali ke Login</span>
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
                <div class="header-section" style="margin-bottom: 32px;">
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

                <form id="karyawanForm" class="questions-list" method="POST" action="{{ route('entryform.employee.submit') }}">
                    @csrf

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-input" placeholder="Isi teks..."
                            value="{{ old('nama', auth()->user()?->display_name) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="">— Pilih —</option>
                            <option value="1" @selected(old('gender') == '1' || old('gender') == 1)>Laki-laki</option>
                            <option value="2" @selected(old('gender') == '2' || old('gender') == 2)>Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Asal UMKM</label>
                        <select name="id_umkm" class="form-select" required>
                            <option value="">— Pilih UMKM —</option>
                            @foreach ($umkmList as $umkm)
                                <option value="{{ $umkm->id_umkm }}"
                                    @selected(old('id_umkm', $defaultUmkmId) == $umkm->id_umkm)>
                                    {{ $umkm->nama_umkm }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <h2 class="section-title" style="margin-top: 32px;">Pertanyaan <span style="font-size: 14px; color: #94a3b8; font-weight: 500;">(Karyawan — {{ $questionsByPilar->flatten()->count() }} item)</span></h2>

                    @include('partials.questions-section')

                    <div style="display: flex; justify-content: flex-end; margin-top: 24px;">
                        <button type="submit" class="btn btn-primary" style="padding: 16px 40px; font-size: 16px;">Kirim Survei</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="{{ asset('script.js') }}"></script>
    <script src="{{ asset('entryformkaryawan.js') }}"></script>
</body>

</html>
