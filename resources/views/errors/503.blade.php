<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>503 - Service Unavailable</title>
    <link rel="icon" href="{{ asset('asset/img/icon1.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --error-bg-1: #0f1a1a;
            --error-bg-2: #182d2d;
            --error-accent: #14b8a6;
            --error-text: #e2e8f0;
        }

        body.error-page {
            min-height: 100vh;
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(20, 184, 166, 0.15), transparent 40%),
                radial-gradient(circle at bottom right, rgba(13, 148, 136, 0.15), transparent 40%),
                linear-gradient(135deg, var(--error-bg-1) 0%, #0a1f1f 50%, var(--error-bg-2) 100%);
            color: var(--error-text);
            overflow-x: hidden;
        }

        .error-container {
            position: relative;
            z-index: 1;
        }

        .error-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(20, 184, 166, 0.2);
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(15, 26, 26, 0.9), rgba(10, 20, 20, 0.85));
            backdrop-filter: blur(20px);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(20, 184, 166, 0.1);
            padding: 48px 40px;
            max-width: 500px;
            text-align: center;
        }

        .error-icon {
            font-size: 80px;
            color: var(--error-accent);
            margin-bottom: 24px;
            display: inline-block;
            animation: spin 3s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .error-code {
            font-size: 120px;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(135deg, #2dd4bf 0%, #14b8a6 50%, #0d9488 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 16px;
            letter-spacing: -4px;
        }

        .error-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 16px;
        }

        .error-message {
            color: rgba(226, 232, 240, 0.7);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .btn-error {
            border: 0;
            color: #0f1a1a;
            background: linear-gradient(135deg, #2dd4bf 0%, #14b8a6 100%);
            border-radius: 12px;
            padding: 14px 32px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 10px 30px rgba(20, 184, 166, 0.3);
        }

        .btn-error:hover {
            color: #0f1a1a;
            transform: translateY(-2px);
            box-shadow: 0 14px 40px rgba(20, 184, 166, 0.4);
        }
    </style>
</head>

<body class="error-page">
    <div class="error-container d-flex align-items-center justify-content-center min-vh-100">
        <div class="error-card">
            <i class='bx bx-cog error-icon'></i>
            <h1 class="error-code">503</h1>
            <h4 class="error-title">Layanan Tidak Tersedia</h4>
            <p class="error-message">
                Server sedang dalam pemeliharaan atau terlalu sibuk.<br>Silakan coba lagi beberapa saat lagi.
            </p>
            <a href="{{ url('/') }}" class="btn-error">
                <i class='bx bx-home'></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>

</html>
