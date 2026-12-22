<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Elmuna | Login</title>
    <link rel="icon" href="{{ asset('asset/img/icon1.png') }}" type="image/x-icon">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --login-bg-1: #081120;
            --login-bg-2: #0b2a3d;
            --login-accent: #14b8a6;
            --login-accent-2: #2563eb;
            --login-text: #e2e8f0;
            --login-muted: #94a3b8;
            --login-card-border: rgba(255, 255, 255, 0.16);
        }

        body.login-page {
            min-height: 100vh;
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(20, 184, 166, 0.26), transparent 30%),
                radial-gradient(circle at bottom right, rgba(37, 99, 235, 0.24), transparent 32%),
                linear-gradient(135deg, var(--login-bg-1) 0%, #0f172a 48%, var(--login-bg-2) 100%);
            color: var(--login-text);
            overflow-x: hidden;
        }

        .login-shell {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 32px 0;
        }

        .login-shell::before,
        .login-shell::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            pointer-events: none;
            opacity: 0.55;
        }

        .login-shell::before {
            width: 180px;
            height: 180px;
            top: 5%;
            right: 8%;
            background: rgba(20, 184, 166, 0.16);
        }

        .login-shell::after {
            width: 240px;
            height: 240px;
            left: -80px;
            bottom: 6%;
            background: rgba(37, 99, 235, 0.14);
        }

        .login-card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--login-card-border);
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.82), rgba(15, 23, 42, 0.68));
            backdrop-filter: blur(18px);
            box-shadow: 0 24px 60px rgba(2, 8, 23, 0.42);
        }

        .login-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(20, 184, 166, 0.12), transparent 36%, rgba(37, 99, 235, 0.10));
            pointer-events: none;
        }

        .login-brand {
            position: relative;
            min-height: 100%;
            padding: 34px;
            background: linear-gradient(160deg, rgba(20, 184, 166, 0.18), rgba(37, 99, 235, 0.12));
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        .login-brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            margin-bottom: 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            color: #f8fafc;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .login-brand img {
            width: min(260px, 100%);
            height: auto;
            filter: drop-shadow(0 10px 30px rgba(2, 8, 23, 0.35));
        }

        .login-brand h1 {
            margin: 24px 0 12px;
            font-size: clamp(1.9rem, 3vw, 3rem);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -0.04em;
            color: #f8fafc;
        }

        .login-brand p {
            margin: 0;
            max-width: 34rem;
            color: rgba(226, 232, 240, 0.82);
            font-size: 1rem;
            line-height: 1.7;
        }

        .login-form-area {
            position: relative;
            padding: 34px;
            background: rgba(255, 255, 255, 0.02);
        }

        .login-form-title {
            margin-bottom: 26px;
        }

        .login-form-title h2 {
            margin: 0 0 8px;
            color: #f8fafc;
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .login-form-title span {
            color: var(--login-muted);
            font-size: 0.95rem;
        }

        .login-alert {
            border: 1px solid rgba(248, 113, 113, 0.25);
            background: rgba(127, 29, 29, 0.42);
            color: #fecaca;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 18px;
        }

        .login-field {
            position: relative;
        }

        .login-field .form-floating>.form-control {
            height: 64px;
            padding-left: 3rem;
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.72);
            color: #f8fafc;
            box-shadow: none;
        }

        .login-field .form-floating>.form-control:focus {
            border-color: rgba(20, 184, 166, 0.8);
            box-shadow: 0 0 0 0.22rem rgba(20, 184, 166, 0.16);
            background: rgba(15, 23, 42, 0.88);
        }

        .login-field .form-floating>label {
            padding-left: 3rem;
            color: rgba(226, 232, 240, 0.72);
        }

        /* Field yang gagal validasi tetap merah, termasuk saat fokus. */
        .login-field .form-floating>.form-control.is-invalid,
        .login-field .form-floating>.form-control.is-invalid:focus {
            border-color: #f87171;
            box-shadow: 0 0 0 0.22rem rgba(248, 113, 113, 0.18);
        }

        .login-field .form-floating>.form-control:not(:placeholder-shown)~label,
        .login-field .form-floating>.form-control:focus~label {
            color: #cbd5e1;
        }

        .login-field-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 4;
            color: #94a3b8;
            font-size: 1.1rem;
            pointer-events: none;
        }

        .login-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 6px;
        }

        .login-actions .btn {
            min-width: 120px;
            border-radius: 14px;
            padding: 0.85rem 1.15rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .btn-login-primary {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, var(--login-accent) 0%, var(--login-accent-2) 100%);
            box-shadow: 0 16px 30px rgba(37, 99, 235, 0.24);
        }

        .btn-login-primary:hover {
            color: #fff;
            filter: brightness(1.05);
        }

        .btn-login-secondary {
            border: 1px solid rgba(148, 163, 184, 0.28);
            background: rgba(255, 255, 255, 0.04);
            color: #e2e8f0;
        }

        .btn-login-secondary:hover {
            color: #fff;
            border-color: rgba(226, 232, 240, 0.4);
            background: rgba(255, 255, 255, 0.08);
        }

        .login-footer-note {
            margin-top: 18px;
            color: rgba(226, 232, 240, 0.68);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        @media (max-width: 991.98px) {
            .login-brand {
                border-right: 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                padding: 30px 24px;
            }

            .login-form-area {
                padding: 28px 24px 30px;
            }
        }

        @media (max-width: 575.98px) {
            .login-shell {
                padding: 18px 0;
            }

            .login-card {
                border-radius: 22px;
            }

            .login-brand,
            .login-form-area {
                padding: 22px 18px;
            }

            .login-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body class="login-page">
    <div class="login-shell">
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="login-card">
                        <div class="row g-0 align-items-stretch">
                            <div class="col-lg-6">
                                <div class="login-brand h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="login-brand-badge">
                                            <i class='bx bx-shield-quarter'></i>
                                            SISPEN Kursus
                                        </div>
                                        <a href="{{ url('/') }}" class="d-inline-block text-decoration-none">
                                            <img src="{{ asset('asset/img/elmuna.webp') }}" alt="Logo Elmuna">
                                        </a>
                                        <h1>Masuk ke Sistem Pengelolaan Kursus
                                        </h1>
                                    </div>

                                    <div class="mt-4 d-flex flex-wrap gap-2">
                                        <span class="badge rounded-pill bg-light text-dark px-3 py-2">Data
                                            terpusat</span>
                                        <span class="badge rounded-pill bg-light text-dark px-3 py-2">Akses cepat</span>
                                        <span class="badge rounded-pill bg-light text-dark px-3 py-2">Responsif</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="login-form-area h-100 d-flex align-items-center">
                                    <div class="w-100">
                                        <div class="login-form-title">
                                            <h2>Login Admin</h2>
                                            <span>Gunakan akun yang sudah terdaftar untuk masuk ke sistem.</span>
                                        </div>

                                        @if ($errors->any())
                                            <div class="login-alert">
                                                <div class="d-flex align-items-start gap-2">
                                                    <i class='bx bx-error fs-5 mt-1'></i>
                                                    <div>
                                                        <strong>Login gagal.</strong>
                                                        <div class="mt-1">Periksa kembali email dan password yang Anda
                                                            masukkan.</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <form action="{{ url('/login') }}" method="POST" class="login-form">
                                            @csrf
                                            <div class="mb-3 login-field">
                                                <div class="form-floating">
                                                    <span class="login-field-icon"><i class='bx bx-envelope'></i></span>
                                                    <input type="email"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        id="email" placeholder="Email" name="email"
                                                        value="{{ old('email') }}" autocomplete="username" required>
                                                    <label for="email">Email</label>
                                                </div>
                                                @error('email')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-4 login-field">
                                                <div class="form-floating">
                                                    <span class="login-field-icon"><i class='bx bx-lock-alt'></i></span>
                                                    <input type="password"
                                                        class="form-control @error('password') is-invalid @enderror"
                                                        id="pw" placeholder="Password" name="password"
                                                        autocomplete="current-password" required>
                                                    <label for="pw">Password</label>
                                                </div>
                                                @error('password')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="login-actions">
                                                <button type="reset" class="btn btn-login-secondary">
                                                    <i class='bx bx-reset me-1'></i>Batal
                                                </button>
                                                <button type="submit" class="btn btn-login-primary">
                                                    <i class='bx bx-log-in-circle me-1'></i>Login
                                                </button>
                                            </div>
                                        </form>

                                        <div class="text-center mt-3">
                                            Login siswa? <a href="{{ route('siswa.login') }}">Masuk di sini</a> ·
                                            <a href="{{ route('siswa.daftar') }}">Daftar akun siswa</a>
                                        </div>

                                        <div class="login-footer-note">
                                            Pastikan data login Anda benar. Jika lupa akses, hubungi pengelola sistem.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
