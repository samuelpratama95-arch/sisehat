<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat - Login</title>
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
    <div class="login-container">
        <!-- Left Side: Form -->
        <div class="login-left">
            <div class="login-form-wrapper">
                <div class="brand">
                    <i class="ph-fill ph-shield-check" style="color: #4f46e5; font-size: 28px;"></i>
                    <span class="brand-name">SiSehat</span>
                </div>

                <div class="header">
                    <h1>Welcome back</h1>
                    <p>Access your MSME analytics dashboard and insights.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-error" style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form id="loginForm" method="POST" action="{{ route('login.submit') }}" class="login-form">
                    @csrf
                    <div class="input-group">
                        <label for="login">Email atau nama pengguna</label>
                        <input type="text" name="login" id="login" value="{{ old('login') }}" placeholder="email@contoh.com atau Responden 1" required>
                    </div>

                    <div class="input-group">
                        <div class="label-row">
                            <label for="password">Password</label>
                            <a href="#" class="forgot-link">Forgot password?</a>
                        </div>
                        <input type="password" name="password" id="password" placeholder="••••••••" required>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" name="remember" id="remember" value="1">
                        <label for="remember">Remember me for 30 days</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Sign in to Dashboard</button>

                    <div class="separator">
                        <span>Or continue with</span>
                    </div>

                    <a href="{{ route('entryform.employee') }}" class="btn btn-outline">As Employee</a>

                    <p class="register-text">
                        Dont have account? <a href="{{ url('/register') }}">Register</a>
                    </p>
                </form>
            </div>
        </div>

        <!-- Right Side: Visual -->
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

    <script src="{{ asset('login.js') }}"></script>
</body>
</html>
