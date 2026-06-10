<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat - Register</title>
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
    <div class="login-container">
        <!-- Left Side: Form -->
        <div class="login-left">
            <div class="login-form-wrapper">
                <div class="brand">
                    <i class="ph-fill ph-shield-check" style="color: #4f46e5; font-size: 28px;"></i>
                    <span class="brand-name">SiSehat</span>
                </div>

                <div class="header">
                    <h1>Register for MSME Dashboard</h1>
                    <p>Join our community and start tracking your business health.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-error" style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;">
                        <ul style="margin:0;padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="registerForm" method="POST" action="{{ route('register.submit') }}" class="login-form">
                    @csrf
                    <div class="input-group">
                        <label for="nama_umkm">Nama UMKM</label>
                        <input type="text" name="nama_umkm" id="nama_umkm" value="{{ old('nama_umkm') }}" placeholder="Contoh: Warung Sumber Rezeki" required>
                    </div>

                    <div class="input-group">
                        <label for="nama_owner">Nama Owner</label>
                        <input type="text" name="nama_owner" id="nama_owner" value="{{ old('nama_owner') }}" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="input-group">
                        <label for="email">Email address</label>
                        <div class="input-with-icon">
                            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Enter your email" required>
                            <i class="ph ph-check-circle" style="color: #05cd99;"></i>
                        </div>
                    </div>

                    <div class="input-grid">
                        <div class="input-group">
                            <label for="password">Password</label>
                            <div class="input-with-icon">
                                <input type="password" name="password" id="password" placeholder="••••••••" required>
                                <i class="ph ph-eye-slash"></i>
                            </div>
                        </div>
                        <div class="input-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="input-grid">
                        <div class="input-group">
                            <label for="gender">Gender</label>
                            <select name="gender" id="gender" class="form-select" required>
                                <option value="">Select</option>
                                <option value="male" @selected(old('gender') === 'male')>Male</option>
                                <option value="female" @selected(old('gender') === 'female')>Female</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="age">Age</label>
                            <input type="number" name="age" id="age" value="{{ old('age', 25) }}" min="1" required>
                        </div>
                    </div>

                    <div class="input-grid">
                        <div class="input-group">
                            <label for="business_type">Business Type</label>
                            <select name="business_type" id="business_type" class="form-select" required>
                                <option value="fashion" @selected(old('business_type') === 'fashion')>Fashion</option>
                                <option value="fnb" @selected(old('business_type') === 'fnb')>Food & Beverage</option>
                                <option value="tech" @selected(old('business_type') === 'tech')>Technology</option>
                                <option value="other" @selected(old('business_type', 'other') === 'other')>Other</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="company_age">Company Age (yrs)</label>
                            <input type="number" name="company_age" id="company_age" value="{{ old('company_age', 1) }}" min="0" required>
                        </div>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" name="terms" id="terms" value="1" required>
                        <label for="terms">I agree to the Terms of Service</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Account</button>

                    <div class="separator">
                        <span>Or continue with</span>
                    </div>

                    <a href="{{ route('entryform.employee') }}" class="btn btn-outline">As Employee</a>

                    <p class="register-text">
                        Already have an account? <a href="{{ url('/login') }}">Log in</a>
                    </p>
                </form>
            </div>
        </div>

        <!-- Right Side: Visual (Same as Login) -->
        <div class="login-right">
            <div class="overlay"></div>
            <div class="content">
                <div class="badge">
                    <i class="ph-fill ph-sparkle"></i>
                    <span>NEW: PREDICTIVE FACTOR ANALYSIS</span>
                </div>
                <h2>Empower your MSME with data-driven clarity.</h2>
                <p class="description">
                    Advanced health metrics and organizational insights designed specifically for growing businesses. Transform raw data into strategic decisions.
                </p>

                <div class="chart-container-mini" style="height: 150px; margin-bottom: 40px; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">
                    <canvas id="growthChart"></canvas>
                </div>

                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-value">94%</span>
                        <span class="stat-label">Insight Accuracy</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">2.4x</span>
                        <span class="stat-label">Efficiency Gains</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">500+</span>
                        <span class="stat-label">MSME Partners</span>
                    </div>
                </div>

                <div class="secure-badge">
                    <div class="secure-icon">
                        <i class="ph ph-shield-check"></i>
                    </div>
                    <div class="secure-info">
                        <span class="secure-title">Secure Access</span>
                        <span class="secure-desc">AES-256 Multi-layer Encryption</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('register.js') }}"></script>
</body>

</html>
