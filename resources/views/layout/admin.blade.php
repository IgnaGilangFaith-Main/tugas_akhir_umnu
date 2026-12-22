<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Elmuna | @yield('title')</title>
    <link rel="icon" href="{{ asset('asset/img/icon1.png') }}" type="image/x-icon">
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ url('/bootstrap-5.1.3-dist/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            background:
                radial-gradient(circle at top left, rgba(15, 118, 110, 0.06), transparent 26%),
                radial-gradient(circle at bottom right, rgba(37, 99, 235, 0.06), transparent 28%),
                #eef3f9;
            color: #0f172a;
        }

        #layoutSidenav_content main {
            min-height: calc(100vh - 150px);
        }

        .sb-topnav {
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        }

        .sb-sidenav {
            border-right: 1px solid #dbe2ea;
            box-shadow: 8px 0 20px rgba(15, 23, 42, 0.05);
        }

        .sb-sidenav .nav-link {
            border-radius: 12px;
            margin: 2px 10px;
            padding: 0.75rem 0.9rem;
            font-weight: 600;
        }

        .sb-sidenav .nav-link:hover,
        .sb-sidenav .nav-link:focus {
            background: rgba(15, 118, 110, 0.08);
            color: #0f766e;
        }

        /* Fokus menu: SAM sidebar (start simple-layout) */
        .sb-sidenav-light .sb-sidenav-menu .nav-link.active,
        .sb-sidenav .sb-sidenav-menu .nav .nav-link.active {
            background: linear-gradient(135deg, #0f766e 0%, #155e75 100%);
            color: #fff;
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.28);
        }

        .sb-sidenav-light .sb-sidenav-menu .nav-link.active .sb-nav-link-icon,
        .sb-sidenav-light .sb-sidenav-menu .nav-link.active .sb-sidenav-collapse-arrow,
        .sb-sidenav .sb-sidenav-menu .nav .nav-link.active .sb-nav-link-icon,
        .sb-sidenav .sb-sidenav-menu .nav .nav-link.active .sb-sidenav-collapse-arrow {
            color: #fff;
        }

        .sb-sidenav-menu-heading {
            letter-spacing: 0.12em;
            color: #64748b;
            font-size: 0.72rem;
        }

        .sb-sidenav-footer {
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .page-hero {
            background: linear-gradient(135deg, #ffffff 0%, #f7fbff 100%);
            border: 1px solid #dbe2ea;
            border-radius: 20px;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
            padding: 24px 26px;
            margin-bottom: 22px;
        }

        .page-hero h1 {
            margin: 0;
            font-size: clamp(1.35rem, 2.4vw, 2rem);
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.3px;
        }

        .page-hero p {
            margin: 8px 0 0;
            color: #64748b;
            font-weight: 500;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .action-card {
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 18px;
            box-shadow: 0 12px 28px rgba(2, 8, 23, 0.06);
            padding: 16px;
        }

        .action-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            font-size: 0.9rem;
            font-weight: 800;
            letter-spacing: 0.2px;
            color: #0f172a;
            text-transform: uppercase;
        }

        .action-title i {
            color: #0f766e;
        }

        .input-group .form-control,
        .input-group .form-select,
        .input-group .input-group-text {
            border-color: #dbe2ea;
            border-radius: 10px;
        }

        .input-group .btn {
            border-radius: 10px;
            font-weight: 700;
            border: 0;
            padding-left: 14px;
            padding-right: 14px;
        }

        .input-group .btn-primary,
        .btn-certificate,
        .btn-restore {
            background: linear-gradient(135deg, #0f766e 0%, #155e75 100%);
            color: #fff;
        }

        .input-group .btn-success {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: #fff;
        }

        .input-group .btn-danger,
        .btn-delete,
        .btn-permanent {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #fff;
        }

        .table-shell {
            background: #fff;
            border: 1px solid #dbe2ea;
            border-radius: 20px;
            overflow: auto;
            max-height: 72vh;
            box-shadow: 0 14px 34px rgba(2, 8, 23, 0.07);
        }

        .table-shell.table-responsive {
            overflow: auto;
        }

        .table-shell .table {
            margin-bottom: 0;
            min-width: max-content;
        }

        .table-shell thead th {
            background: #f6f9fc;
            color: #0f172a;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            font-weight: 800;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .table-shell tbody td {
            vertical-align: middle;
            color: #334155;
        }

        .table-shell tbody tr:hover {
            background: #f8fbff;
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 999px;
            background: #eef6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            margin: 2px 4px 2px 0;
        }

        .badge-muted {
            background: #f1f5f9;
            color: #475569;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }

        .action-buttons .btn {
            border-radius: 10px;
            font-weight: 700;
            border: 0;
            padding: 7px 12px;
            font-size: 0.85rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #fff;
        }

        .btn-edit:hover,
        .btn-delete:hover,
        .btn-certificate:hover,
        .btn-restore:hover,
        .btn-permanent:hover {
            color: #fff;
            filter: brightness(1.05);
        }

        .admin-form-card {
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 16px 36px rgba(2, 8, 23, 0.08);
            background: #fff;
        }

        .admin-form-header {
            background: linear-gradient(135deg, #f8fbff 0%, #eef6ff 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 20px;
        }

        .admin-form-header h3 {
            margin: 0;
            font-size: clamp(1.2rem, 2.2vw, 1.6rem);
            font-weight: 800;
            color: #0f172a;
            text-align: center;
        }

        .admin-form-body {
            padding: 20px;
        }

        .admin-edit-form .form-label {
            color: #1e293b;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .admin-edit-form .form-control,
        .admin-edit-form .form-select {
            border-color: #d6dee8;
            border-radius: 10px;
            min-height: 42px;
        }

        .admin-edit-form .form-control:focus,
        .admin-edit-form .form-select:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.18);
        }

        /* Error harus selalu merah, termasuk saat fokus. Tanpa ini aturan teal di
           atas menang dan border kembali hijau. */
        .admin-edit-form .form-control.is-invalid,
        .admin-edit-form .form-select.is-invalid,
        .admin-edit-form .form-control.is-invalid:focus,
        .admin-edit-form .form-select.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.18);
        }

        /* Select2 menggambar bordernya di span pengganti, bukan di <select>. */
        .admin-edit-form .is-invalid+.select2-container .select2-selection,
        .admin-edit-form .is-invalid+.select2-container.select2-container--focus .select2-selection {
            border-color: #dc3545;
        }

        .admin-form-section-title {
            margin-bottom: 16px;
            text-align: center;
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
        }

        .admin-form-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .admin-form-actions .btn {
            border-radius: 10px;
            font-weight: 700;
            padding: 8px 16px;
        }

        .detail-table {
            min-width: 680px;
        }

        .detail-table th,
        .detail-table td {
            border-color: #e2e8f0;
            vertical-align: middle;
            padding: 10px 14px;
        }

        .detail-table th {
            width: 32%;
            min-width: 180px;
            background: #f8fafc;
            color: #0f172a;
            font-weight: 700;
        }

        .detail-table td {
            color: #334155;
        }

        .empty-state {
            padding: 44px 18px;
            text-align: center;
            color: #64748b;
        }

        .empty-state h3 {
            margin-bottom: 6px;
            color: #0f172a;
        }

        .pagination {
            margin: 0;
            padding: 18px 16px 20px;
            justify-content: center;
        }

        .pagination .page-link {
            border-radius: 10px;
            margin: 0 3px;
            color: #0f766e;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #0f766e 0%, #155e75 100%);
            border-color: #0f766e;
        }

        @media (max-width: 992px) {
            .action-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @stack('css')
    <script src="{{ asset('js/scripts.js') }}"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="{{ url('/dashboard') }}"><img src="{{ asset('asset/img/icon1.png') }}"
                alt="Logo" width="40" height="40"> {{ optional(Auth::user())->name }}</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
            <i class='bx bx-menu'></i>
        </button>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menu</div>
                        @php
                            $on = fn(...$paths) => request()->is(...$paths);
                            // [url, label, [pattern,...]] — pattern Dicegah agar tetap aktif di halaman detail modul
                            $kursus = [
                                [
                                    '/data_bahasa_inggris',
                                    'Kursus Bahasa Inggris',
                                    [
                                        'data_bahasa_inggris*',
                                        'tambah-bahasa_inggris',
                                        'edit_bahasa_inggris*',
                                        'hapus_bahasa_inggris*',
                                        'hapus_permanen_bahasa_inggris*',
                                        'daftar_bahasa_inggris',
                                        'restore-bahasa_inggris*',
                                    ],
                                ],
                                [
                                    '/data_desain_grafis',
                                    'Kursus Desain Grafis',
                                    [
                                        'data_desain_grafis*',
                                        'tambah-desain_grafis',
                                        'edit_desain_grafis*',
                                        'hapus_desain_grafis*',
                                        'hapus_permanen_desain_grafis*',
                                        'daftar_desain_grafis',
                                        'restore-desain_grafis*',
                                    ],
                                ],
                                [
                                    '/data_digital_marketing',
                                    'Kursus Digital Marketing',
                                    [
                                        'data_digital_marketing*',
                                        'tambah-digital_marketing',
                                        'edit_digital_marketing*',
                                        'hapus_digital_marketing*',
                                        'hapus_permanen_digital_marketing*',
                                        'daftar_digital_marketing',
                                        'restore-digital_marketing*',
                                    ],
                                ],
                                [
                                    '/data_komputer',
                                    'Kursus Komputer',
                                    [
                                        'data_komputer*',
                                        'tambah-komputer',
                                        'edit_komputer*',
                                        'hapus_komputer*',
                                        'hapus_permanen_komputer*',
                                        'daftar_komputer',
                                        'restore-komputer*',
                                    ],
                                ],
                                [
                                    '/data_mengemudi',
                                    'Kursus Mengemudi',
                                    [
                                        'data_mengemudi*',
                                        'tambah-mengemudi',
                                        'edit_mengemudi*',
                                        'hapus_mengemudi*',
                                        'hapus_permanen_mengemudi*',
                                        'daftar_mengemudi',
                                        'restore-mengemudi*',
                                    ],
                                ],
                                [
                                    '/data_pemrograman',
                                    'Kursus Pemrograman',
                                    [
                                        'data_pemrograman*',
                                        'tambah-pemrograman',
                                        'edit_pemrograman*',
                                        'hapus_pemrograman*',
                                        'hapus_permanen_pemrograman*',
                                        'daftar_pemrograman',
                                        'restore-pemrograman*',
                                    ],
                                ],
                                [
                                    '/data_public_speaking',
                                    'Kursus Public Speaking',
                                    [
                                        'data_public_speaking*',
                                        'tambah-public-speaking',
                                        'edit_public_speaking*',
                                        'hapus_public_speaking*',
                                        'hapus_permanen_public_speaking*',
                                        'daftar_public_speaking',
                                        'restore-public_speaking*',
                                    ],
                                ],
                                [
                                    '/data_video_editing_fotografi',
                                    'Kursus Video Editing & Fotografi',
                                    [
                                        'data_video_editing_fotografi*',
                                        'tambah-video_editing_fotografi',
                                        'edit_video_editing_fotografi*',
                                        'hapus_video_editing_fotografi*',
                                        'hapus_permanen_video_editing_fotografi*',
                                        'daftar_video_editing_fotografi',
                                        'restore-video_editing_fotografi*',
                                    ],
                                ],
                            ];
                            $sertifikat = [
                                ['/sertifikat/bahasa-inggris', 'Sertifikat Bahasa Inggris', 'bahasa-inggris'],
                                ['/sertifikat/desain-grafis', 'Sertifikat Desain Grafis', 'desain-grafis'],
                                ['/sertifikat/digital-marketing', 'Sertifikat Digital Marketing', 'digital-marketing'],
                                ['/sertifikat/komputer', 'Sertifikat Komputer', 'komputer'],
                                ['/sertifikat/mengemudi', 'Sertifikat Mengemudi', 'mengemudi'],
                                ['/sertifikat/pemrograman', 'Sertifikat Pemrograman', 'pemrograman'],
                                ['/sertifikat/public-speaking', 'Sertifikat Public Speaking', 'public-speaking'],
                                [
                                    '/sertifikat/video-editing-fotografi',
                                    'Sertifikat Video Editing & Fotografi',
                                    'video-editing-fotografi',
                                ],
                            ];
                            $onKursus = $on(
                                'data_*',
                                'tambah-*',
                                'edit_*',
                                'hapus_*',
                                'hapus_permanen_*',
                                'daftar_*',
                                'restore-*',
                            );
                            $onSertifikat = $on('sertifikat/*');
                        @endphp
                        <a class="nav-link {{ $on('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                            <div class="sb-nav-link-icon">
                                <i class='bx bxs-dashboard'></i>
                            </div>
                            Dashboard
                        </a>
                        @can('admin-user')
                            <a class="nav-link {{ $onKursus ? 'active' : '' }} {{ $onKursus ? '' : 'collapsed' }}"
                                href="#" data-bs-toggle="collapse" data-bs-target="#dataPeserta"
                                aria-expanded="{{ $onKursus ? 'true' : 'false' }}" aria-controls="dataPeserta">
                                <div class="sb-nav-link-icon"><i class='bx bxs-folder'></i></div>
                                Data Peserta Kursus
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class='bx bxs-chevron-down'></i>
                                </div>
                            </a>
                            <div class="collapse {{ $onKursus ? 'show' : '' }}" id="dataPeserta"
                                data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    @foreach ($kursus as [$href, $label, $patterns])
                                        <a href="{{ url($href) }}"
                                            class="nav-link {{ $on(...$patterns) ? 'active' : '' }}">{{ $label }}</a>
                                    @endforeach
                                </nav>
                            </div>

                            <a class="nav-link {{ $onSertifikat ? 'active' : '' }} {{ $onSertifikat ? '' : 'collapsed' }}"
                                href="#" data-bs-toggle="collapse" data-bs-target="#dataSertifikat"
                                aria-expanded="{{ $onSertifikat ? 'true' : 'false' }}" aria-controls="dataSertifikat">
                                <div class="sb-nav-link-icon"><i class='bx bxs-folder'></i></div>
                                Sertifikat
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class='bx bxs-chevron-down'></i>
                                </div>
                            </a>
                            <div class="collapse {{ $onSertifikat ? 'show' : '' }}" id="dataSertifikat"
                                data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    @foreach ($sertifikat as [$href, $label, $slug])
                                        <a href="{{ url($href) }}"
                                            class="nav-link {{ $on("sertifikat/$slug", "sertifikat/$slug/*", "sertifikat/tambah/$slug/*", "tambah-sertifikat/$slug") ? 'active' : '' }}">{{ $label }}</a>
                                    @endforeach
                                </nav>
                            </div>
                        @endcan

                        <a href="{{ url('/user') }}" class="nav-link {{ $on('user', 'user/*') ? 'active' : '' }}">
                            <div class="sb-nav-link-icon"><i class='bx bxs-user'></i></div>
                            Data User
                        </a>
                        <a href="{{ url('/') }}"
                            class="nav-link {{ request()->path() === '/' ? 'active' : '' }}">
                            <div class="sb-nav-link-icon"><i class='bx bxs-home'></i></div>
                            Daftar Kursus
                        </a>
                        <form action="{{ url('/logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link"
                                style="background: none; border: none; cursor: pointer;">
                                <div class="sb-nav-link-icon"><i class='bx bx-log-out bx-flip-horizontal'></i></div>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Login sebagai</div>
                    {{ optional(Auth::user())->name }}
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4 my-3">
                    @yield('content')
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Gilang Risky M {{ date('Y') }}</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    {{-- jQuery full (bukan slim): Select2 butuh ajax/effects. Muat SEBELUM plugin, satu kali saja --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{ url('/bootstrap-5.1.3-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var autoHiddenHeaders = new Set([
                'nik',
                'nisn',
                'agama',
                'status',
                'nama ibu',
                'nama ayah',
                'tanggal mulai kursus',
                'tanggal selesai kursus',
                'paket',
                'email',
                'mapel 1',
                'mapel 2',
                'mapel 3',
                'mapel 4',
                'mapel 5',
                'nilai 1',
                'nilai 2',
                'nilai 3',
                'nilai 4',
                'nilai 5',
                'keterangan 1',
                'keterangan 2',
                'keterangan 3',
                'keterangan 4',
                'keterangan 5',
                'tanggal mulai',
                'tanggal selesai',
                'tempat lahir',
                'tanggal lahir',
            ]);

            function setDetailColumnVisibility(table, hiddenIndexes, isShown) {
                var displayValue = isShown ? '' : 'none';

                var headerCells = table.querySelectorAll('thead th');
                hiddenIndexes.forEach(function(idx) {
                    if (headerCells[idx]) {
                        headerCells[idx].style.display = displayValue;
                    }
                });

                table.querySelectorAll('tbody tr').forEach(function(row) {
                    var cells = row.querySelectorAll('td');
                    hiddenIndexes.forEach(function(idx) {
                        if (cells[idx]) {
                            cells[idx].style.display = displayValue;
                        }
                    });
                });
            }

            document.querySelectorAll('.table-shell table').forEach(function(table) {
                var headerCells = Array.from(table.querySelectorAll('thead th'));
                var hiddenIndexes = [];

                headerCells.forEach(function(th, index) {
                    var label = (th.textContent || '').trim().toLowerCase().replace(/\s+/g, ' ');
                    if (autoHiddenHeaders.has(label) || th.classList.contains('col-detail')) {
                        hiddenIndexes.push(index);
                    }
                });

                if (hiddenIndexes.length === 0) {
                    return;
                }

                table.dataset.detailIndexes = JSON.stringify(hiddenIndexes);
                table.dataset.detailShown = 'false';
                setDetailColumnVisibility(table, hiddenIndexes, false);
            });

            document.querySelectorAll('.js-toggle-detail-cols').forEach(function(button) {
                button.addEventListener('click', function() {
                    var shell = button.closest('.table-shell');
                    if (!shell) {
                        return;
                    }

                    var table = shell.querySelector('table');
                    if (!table || !table.dataset.detailIndexes) {
                        return;
                    }

                    var hiddenIndexes = JSON.parse(table.dataset.detailIndexes);
                    var isShown = table.dataset.detailShown !== 'true';
                    table.dataset.detailShown = isShown ? 'true' : 'false';
                    setDetailColumnVisibility(table, hiddenIndexes, isShown);

                    var label = isShown ? 'Sembunyikan Detail Kolom' : 'Tampilkan Detail Kolom';
                    button.innerHTML = "<i class='bx bx-columns me-1'></i>" + label;
                });
            });
        });
    </script>
    @stack('js')
</body>

</html>
