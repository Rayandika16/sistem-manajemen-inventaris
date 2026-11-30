<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hamparan Artha Citra - Sistem Inventori</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 70%, #533483 100%);
            color: #fff;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 10px #7f5af0, 0 0 20px #7f5af0; }
            50% { box-shadow: 0 0 20px #2cb67d, 0 0 30px #2cb67d; }
        }

        @keyframes slideIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes flash {
            0%, 100% { opacity: 0.2; }
            50% { opacity: 1; }
        }

        @keyframes progress {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        .glow { animation: glow 2s infinite ease-in-out; }
        .fade-slide-in { animation: slideIn 1.2s ease-out forwards; }
        .dot-flash > span { animation: flash 1.2s infinite; }
        .dot-flash > span:nth-child(2) { animation-delay: 0.2s; }
        .dot-flash > span:nth-child(3) { animation-delay: 0.4s; }

        .progress-bar-custom {
            animation: progress 4.5s linear forwards;
            height: 100%;
            background-color: #7f5af0;
            border-radius: 9999px;
        }

        .progress-track {
            width: 256px;
            height: 8px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
            overflow: hidden;
            margin: 0 auto;
        }

        .logo-circle {
            width: 80px;
            height: 80px;
            background-color: #5a4fcf;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .logo-circle svg {
            width: 40px;
            height: 40px;
            color: #fff;
        }
    </style>
    <script>
        setTimeout(() => {
            window.location.href = "login.php";
        }, 4500);
    </script>
</head>

<body>

    <div class="text-center fade-slide-in">
        <!-- Logo -->
        <div class="logo-circle glow">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18M3 9h18M9 15h6M9 21h6" />
            </svg>
        </div>

        <!-- Judul -->
        <h1 class="font-weight-bold" style="letter-spacing: 1px;">Hamparan Artha Citra</h1>
        <p class="mt-2 mb-4" style="color: #b8c1ec; font-size: 1.125rem;">Sistem Inventori Terintegrasi</p>

        <!-- Loading Text -->
        <div class="dot-flash mb-3" style="font-size: 1.25rem; font-family: monospace; color: #e2e0f0;">
            Memuat<span>.</span><span>.</span><span>.</span>
        </div>

        <!-- Progress Bar -->
        <div class="progress-track">
            <div class="progress-bar-custom glow"></div>
        </div>

        <p class="mt-4" style="font-size: 0.875rem; color: #94a3b8;">Mohon tunggu, sedang menginisialisasi sistem...</p>
    </div>

</body>

</html>
