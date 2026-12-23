<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel="shortcut icon" href="{{ asset('asset/img/icon1.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('bootstrap-5.1.3-dist/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        body {
            min-height: 100vh;
            color: #0f172a;
            background:
                radial-gradient(circle at top left, rgba(15, 118, 110, 0.08), transparent 28%),
                radial-gradient(circle at bottom right, rgba(37, 99, 235, 0.08), transparent 30%),
                #f5f7fb;
        }

        .navbar {
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        }

        .navbar .nav-link {
            font-weight: 600;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus {
            color: #d1fae5;
        }

        .content-shell {
            position: relative;
            z-index: 1;
        }

        .registration-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 14px 30px rgba(2, 8, 23, 0.08);
            background: #fff;
        }

        .registration-header {
            background: linear-gradient(135deg, #f8fbff 0%, #eef6ff 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 20px;
        }

        .registration-header h3 {
            margin: 0;
            font-size: clamp(1.2rem, 2.2vw, 1.6rem);
            font-weight: 800;
            color: #0f172a;
            text-align: center;
        }

        .registration-body {
            padding: 20px;
        }

        .registration-card .form-control,
        .registration-card .form-select,
        .registration-card .form-check-input {
            border-color: #d6dee8;
        }

        .registration-card .form-control:focus,
        .registration-card .form-select:focus,
        .registration-card .form-check-input:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.16);
        }

        .registration-card .btn {
            border-radius: 10px;
            font-weight: 700;
            padding: 0.7rem 1.1rem;
        }

        .registration-form .form-label {
            color: #1e293b;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .registration-form .form-control,
        .registration-form .form-select {
            border-color: #d6dee8;
            border-radius: 10px;
            min-height: 42px;
        }

        .registration-form .form-control:focus,
        .registration-form .form-select:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.18);
        }

        /* Error harus selalu merah, termasuk saat fokus. Tanpa ini aturan teal di
           atas menang dan border kembali hijau. */
        .registration-form .form-control.is-invalid,
        .registration-form .form-select.is-invalid,
        .registration-form .form-control.is-invalid:focus,
        .registration-form .form-select.is-invalid:focus,
        .registration-card .form-control.is-invalid,
        .registration-card .form-select.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.18);
        }

        /* Select2 menggambar bordernya di span pengganti, bukan di <select>. */
        .registration-form .is-invalid+.select2-container .select2-selection,
        .registration-form .is-invalid+.select2-container.select2-container--focus .select2-selection {
            border-color: #dc3545;
        }

        .registration-section-title {
            margin-bottom: 16px;
            text-align: center;
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
        }

        .registration-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .registration-actions .btn {
            border-radius: 10px;
            font-weight: 700;
            padding: 8px 16px;
        }

        .registration-actions .btn-primary {
            background: linear-gradient(135deg, #0f766e 0%, #155e75 100%);
            border: 0;
        }

        .registration-actions .btn-success {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            border: 0;
        }

        .registration-actions .btn-danger,
        .registration-actions .btn-secondary {
            border: 0;
        }
    </style>
    @stack('css')
    <style>
        :root {
            --neo-paper: #eee9dc;
            --neo-ink: #292824;
            --neo-yellow: #e7cf83;
            --neo-coral: #d98a78;
            --neo-mint: #b9d2bd;
            --neo-surface: #f8f5ed;
        }

        body {
            color: var(--neo-ink);
            background-color: var(--neo-paper);
            background-image: radial-gradient(#171717 0.7px, transparent 0.7px);
            background-size: 18px 18px;
        }

        .navbar,
        footer {
            color: var(--neo-ink) !important;
            background: #e9e3d5 !important;
            border-color: var(--neo-ink) !important;
            box-shadow: 0 4px 0 rgba(41, 40, 36, 0.75);
        }

        .navbar {
            border-bottom: 3px solid var(--neo-ink);
        }

        .navbar .nav-link,
        .navbar .nav-link:hover,
        .navbar .nav-link:focus,
        footer .text-white {
            color: var(--neo-ink) !important;
        }

        .navbar .nav-link {
            display: inline-flex;
            width: 150px;
            flex: 0 0 150px;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 0.85rem !important;
            color: var(--neo-ink) !important;
            background: var(--neo-surface);
            border: 2px solid var(--neo-ink);
            border-radius: 0 !important;
            box-shadow: 3px 3px 0 var(--neo-ink);
            font-weight: 800;
            text-align: center;
            white-space: nowrap;
            transition: transform 120ms ease, box-shadow 120ms ease, background 120ms ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus-visible {
            color: var(--neo-ink) !important;
            background: var(--neo-yellow);
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0 var(--neo-ink);
        }

        footer.bg-dark {
            color: var(--neo-paper) !important;
            background: #34332f !important;
            border-color: #34332f !important;
            box-shadow: none;
        }

        footer.bg-dark .text-white {
            color: var(--neo-paper) !important;
        }

        .content-shell {
            padding-top: 2.5rem !important;
            padding-bottom: 2.5rem !important;
        }

        .registration-card,
        .content-shell .info-card,
        .content-shell .course-card,
        .content-shell .welcome-panel,
        .content-shell .table-responsive,
        .content-shell .card:not(.registration-card) {
            color: var(--neo-ink);
            border: 3px solid var(--neo-ink) !important;
            border-radius: 0 !important;
            box-shadow: 7px 7px 0 var(--neo-ink) !important;
        }

        .registration-card,
        .content-shell .info-card,
        .content-shell .course-card,
        .content-shell .table-responsive,
        .content-shell .card:not(.registration-card) {
            background: #fffdf5 !important;
        }

        .registration-header {
            background: var(--neo-yellow) !important;
            border-bottom: 3px solid var(--neo-ink) !important;
        }

        .registration-header h3,
        .registration-section-title,
        .content-shell .info-card h3,
        .content-shell .section-heading,
        .content-shell .course-title {
            color: var(--neo-ink) !important;
            font-weight: 900;
        }

        .content-shell .welcome-panel {
            background: var(--neo-coral) !important;
        }

        .content-shell .welcome-panel p {
            color: var(--neo-ink) !important;
        }

        .content-shell .info-card i {
            color: var(--neo-ink);
            background: var(--neo-mint);
            border: 2px solid var(--neo-ink);
            border-radius: 0;
        }

        .content-shell .course-card:hover {
            transform: translate(-3px, -3px);
            border-color: var(--neo-ink) !important;
            box-shadow: 10px 10px 0 var(--neo-ink) !important;
        }

        .content-shell .course-tag {
            color: var(--neo-ink);
            background: var(--neo-yellow);
            border: 2px solid var(--neo-ink);
            border-radius: 0;
        }

        .registration-form .form-label {
            color: var(--neo-ink);
            font-weight: 800;
        }

        .registration-form .form-control,
        .registration-form .form-select,
        .registration-card .form-control,
        .registration-card .form-select,
        .registration-card .input-group-text {
            min-height: 44px;
            color: var(--neo-ink);
            background-color: #fffdf5;
            border: 2px solid var(--neo-ink) !important;
            border-radius: 0 !important;
            box-shadow: 3px 3px 0 var(--neo-ink);
        }

        .registration-form .form-control:focus,
        .registration-form .form-select:focus,
        .registration-card .form-control:focus,
        .registration-card .form-select:focus {
            border-color: var(--neo-ink) !important;
            box-shadow: 4px 4px 0 var(--neo-ink) !important;
        }

        .registration-form .form-control.is-invalid,
        .registration-form .form-select.is-invalid,
        .registration-form .form-control.is-invalid:focus,
        .registration-form .form-select.is-invalid:focus,
        .registration-card .form-control.is-invalid,
        .registration-card .form-select.is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 3px 3px 0 #dc3545 !important;
        }

        .content-shell .btn,
        .registration-actions .btn {
            min-height: 42px;
            padding: 0.6rem 1rem;
            color: var(--neo-ink);
            background: var(--neo-yellow);
            border: 2px solid var(--neo-ink) !important;
            border-radius: 0 !important;
            box-shadow: 3px 3px 0 var(--neo-ink);
            font-weight: 800;
            transition: transform 120ms ease, box-shadow 120ms ease;
        }

        .content-shell .btn:hover,
        .content-shell .btn:focus-visible,
        .registration-actions .btn:hover,
        .registration-actions .btn:focus-visible {
            color: var(--neo-ink);
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0 var(--neo-ink);
        }

        .content-shell .btn-success {
            background: var(--neo-mint);
        }

        .content-shell .btn-danger {
            background: var(--neo-coral);
        }

        .content-shell .btn-secondary,
        .content-shell .btn-outline-secondary,
        .content-shell .btn-outline-primary {
            background: #fffdf5;
        }

        .content-shell .table {
            --bs-table-bg: #fffdf5;
            --bs-table-striped-bg: #f7f0dc;
            color: var(--neo-ink);
            border-color: var(--neo-ink);
        }

        .content-shell .alert {
            border: 2px solid var(--neo-ink);
            border-radius: 0;
            box-shadow: 3px 3px 0 var(--neo-ink);
        }

        @media (max-width: 768px) {
            .content-shell .info-grid {
                grid-template-columns: 1fr;
            }

            .content-shell .welcome-panel {
                padding: 28px 22px;
            }

            .navbar .navbar-brand img {
                width: 150px;
            }
        }
    </style>
</head>

<body>
    <div class="min-vh-100 d-flex flex-column justify-content-between">
        {{-- Navbar  --}}
        <nav class="navbar navbar-dark navbar-expand-lg bg-dark sticky-top">
            <div class="container-fluid">
                <div class="d-flex align-items-center">
                    <a href="/" class="">
                        <img src="{{ asset('asset/img/elmuna.webp') }}" alt="Logo Elmuna" width="40%">
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 flex-lg-row align-items-lg-center gap-lg-2">
                        @if (auth('siswa')->check())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/siswa/profil') }}">Profil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}">Daftar Kursus</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/siswa/riwayat') }}">Riwayat Kursus</a>
                            </li>
                            <li class="nav-item">
                                <form method="POST" action="{{ url('/siswa/logout') }}" class="d-inline">@csrf
                                    <button class="nav-link btn btn-link" type="submit">Logout</button>
                                </form>
                            </li>
                        @else
                            @if (auth()->check())
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/') }}">Daftar Kursus</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link" aria-current="page" href="{{ url('/') }}">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('siswa.login') }}">Login Siswa</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/login') }}">Login Admin</a>
                                </li>
                            @endif
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <main class="content-shell flex-grow-1 py-4">
            <div class="container my-3">
                @yield('content')
            </div>
        </main>

        {{-- Footer  --}}
        <footer class="py-4 bg-dark border-top border-dark">
            <div>
                <p class="m-0 text-center text-white">Copyright &copy; Gilang Risky M {{ date('Y') }}</p>
            </div>
        </footer>
    </div>

    {{-- jQuery full (bukan slim): Select2 butuh ajax/effects. Muat SEBELUM plugin, satu kali saja --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{ url('/bootstrap-5.1.3-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);
                const visible = input.type === 'password';
                input.type = visible ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(visible));
                button.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
                button.querySelector('i').className = visible ? 'bx bx-hide' : 'bx bx-show';
            });
        });
    </script>
    @stack('js')
</body>

</html>
