<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSehat - Bukti Submission</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .success-page {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f7f9fc 0%, #edf2f7 100%);
        }

        .receipt-card {
            background: white;
            width: 100%;
            max-width: 480px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            position: relative;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .receipt-header {
            background: var(--sidebar-bg);
            color: white;
            padding: 40px 32px;
            text-align: center;
            position: relative;
        }

        .success-icon-wrapper {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            animation: scaleIn 0.5s 0.3s both cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes scaleIn {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }

        .success-icon-wrapper i {
            font-size: 40px;
            color: #05cd99;
        }

        .receipt-header h1 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .receipt-header p {
            font-size: 14px;
            opacity: 0.8;
        }

        .receipt-body {
            padding: 32px;
            position: relative;
        }

        /* Zigzag edge effect */
        .receipt-body::before {
            content: "";
            position: absolute;
            top: -10px;
            left: 0;
            right: 0;
            height: 20px;
            background-image: radial-gradient(circle at 10px 0, white 10px, transparent 11px);
            background-size: 20px 20px;
            background-position: center;
            transform: translateY(-50%);
        }

        .receipt-details {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 32px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1px dashed var(--gray-light);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
        }

        .detail-value {
            color: var(--text-main);
            font-size: 14px;
            font-weight: 700;
        }

        .receipt-footer {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 0 32px 32px;
        }

        .btn-full {
            width: 100%;
            justify-content: center;
            padding: 14px;
            font-size: 15px;
            border-radius: 12px;
        }

        .status-badge {
            background: rgba(5, 205, 153, 0.1);
            color: #05cd99;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .qr-section {
            text-align: center;
            margin-top: 10px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .qr-placeholder {
            width: 100px;
            height: 100px;
            background: white;
            border: 1px solid var(--gray-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-text {
            font-size: 11px;
            color: var(--text-muted);
        }
    </style>
</head>

<body>
    <div class="success-page">
        <div class="receipt-card">
            <div class="receipt-header">
                <div class="success-icon-wrapper">
                    <i class="ph-fill ph-check-circle"></i>
                </div>
                <h1>Submission Berhasil</h1>
                <p>Data survei Anda telah aman tersimpan di sistem kami.</p>
            </div>

            <div class="receipt-body">
                <div class="receipt-details">
                    <div class="detail-item">
                        <span class="detail-label">Nomor Bukti</span>
                        <span class="detail-value" id="receiptNumber">SSH-7729-X82</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Tanggal & Waktu</span>
                        <span class="detail-value" id="receiptDate">12 Mei 2026, 22:05</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Tipe Form</span>
                        <span class="detail-value" id="receiptType">Audit Kesehatan Organisasi</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Status</span>
                        <span class="status-badge">Terverifikasi</span>
                    </div>
                </div>

                <div class="qr-section">
                    <div class="qr-placeholder">
                        <i class="ph ph-qr-code" style="font-size: 60px; color: var(--text-main);"></i>
                    </div>
                    <span class="qr-text">Scan untuk verifikasi keaslian bukti</span>
                </div>
            </div>

            <div class="receipt-footer">
                <button class="btn btn-primary btn-full" onclick="window.print()">
                    <i class="ph ph-download-simple"></i> Simpan Sebagai PDF
                </button>
                <a href="{{ url('/dashboard') }}" class="btn btn-outline btn-full">
                    <i class="ph ph-house"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        // Set dynamic date
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            document.getElementById('receiptDate').textContent = now.toLocaleDateString('id-ID', options);
            
            // Generate random receipt number
            const randomID = Math.random().toString(36).substring(2, 8).toUpperCase();
            document.getElementById('receiptNumber').textContent = `SSH-${now.getFullYear()}-${randomID}`;

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('type') === 'karyawan') {
                document.getElementById('receiptType').textContent = 'Survei Partisipasi Karyawan';
                const homeLink = document.querySelector('.btn-outline');
                homeLink.href = "{{ url('/login') }}";
                homeLink.innerHTML = '<i class="ph ph-arrow-left"></i> Kembali ke Login';
            }
        });
    </script>
</body>

</html>
