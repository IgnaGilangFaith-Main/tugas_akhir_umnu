@extends('layout.main')
@section('title', 'Elmuna - Program Kursus')
@push('css')
    <style>
        .welcome-panel {
            position: relative;
            overflow: hidden;
            padding: 42px;
            border-radius: 24px;
            color: #fff;
            background: linear-gradient(135deg, #0f172a 0%, #0f766e 100%);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
        }

        .welcome-panel::after {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            right: -70px;
            top: -90px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .welcome-panel h1 {
            position: relative;
            z-index: 1;
            max-width: 680px;
            font-size: clamp(1.8rem, 3.2vw, 2.7rem);
            font-weight: 800;
            line-height: 1.16;
            margin-bottom: 14px;
        }

        .welcome-panel p {
            position: relative;
            z-index: 1;
            max-width: 580px;
            color: rgba(255, 255, 255, 0.82);
            margin-bottom: 22px;
        }

        .welcome-actions {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .welcome-actions .btn {
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 700;
        }

        .welcome-actions .btn-light {
            color: #0f766e;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .info-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 10px 24px rgba(2, 8, 23, 0.05);
        }

        .info-card i {
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #dff5f2;
            color: #0f766e;
            font-size: 1.35rem;
            margin-bottom: 14px;
        }

        .info-card h3 {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
        }

        .info-card p {
            margin: 0;
            color: #64748b;
            font-size: 0.95rem;
        }

        .section-heading {
            margin: 34px 0 18px;
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
        }

        @media (max-width: 768px) {
            .welcome-panel {
                padding: 28px 22px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        .course-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .course-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 26px rgba(2, 8, 23, 0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            height: 100%;
        }

        .course-card:hover {
            transform: translateY(-6px);
            border-color: #2563eb;
            box-shadow: 0 16px 34px rgba(37, 99, 235, 0.14);
        }

        .course-media {
            position: relative;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            background: #e5e7eb;
        }

        .course-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .course-card:hover .course-media img {
            transform: scale(1.06);
        }

        .course-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 1;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #dbe2ea;
            color: #1f2937;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.35px;
        }

        .course-content {
            padding: 16px 16px 18px;
            text-align: center;
        }

        .course-title {
            min-height: 2.6em;
            font-size: 1.05rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 14px;
            line-height: 1.28;
        }

        .course-btn {
            border-radius: 10px;
            font-weight: 700;
            padding: 9px 18px;
            min-width: 140px;
            background: linear-gradient(135deg, #0f766e 0%, #155e75 100%);
            border: 0;
            box-shadow: 0 8px 16px rgba(15, 118, 110, 0.18);
        }

        .course-btn:hover {
            filter: brightness(1.05);
        }

        @media (max-width: 1200px) {
            .course-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 992px) {
            .course-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .course-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
@section('content')
    @php
        $kursus = [
            [
                'nama' => 'Kursus Bahasa Inggris',
                'img' => 'bahasainggris.webp',
                'url' => '/daftar_bahasa_inggris',
            ],
            [
                'nama' => 'Kursus Desain Grafis',
                'img' => 'desaingrafis.webp',
                'url' => '/daftar_desain_grafis',
            ],
            [
                'nama' => 'Kursus Digital Marketing',
                'img' => 'digitalmarketing.webp',
                'url' => '/daftar_digital_marketing',
            ],
            [
                'nama' => 'Kursus Komputer',
                'img' => 'programkomputer.webp',
                'url' => '/daftar_komputer',
            ],
            [
                'nama' => 'Kursus Mengemudi',
                'img' => 'mobil.webp',
                'url' => '/daftar_mengemudi',
            ],
            [
                'nama' => 'Kursus Pemrograman',
                'img' => 'koding.webp',
                'url' => '/daftar_pemrograman',
            ],
            [
                'nama' => 'Kursus Public Speaking',
                'img' => 'public-speaking.webp',
                'url' => '/daftar_public_speaking',
            ],
            [
                'nama' => 'Kursus Video Editing & Fotografi',
                'img' => 'video-editing.webp',
                'url' => '/daftar_video_editing_fotografi',
            ],
        ];
    @endphp

    <section class="welcome-panel">
        <h1>Belajar Keterampilan Baru di ELMUNA Kebumen</h1>
        <p>Daftar akun siswa terlebih dahulu, lalu pilih program kursus yang ingin Anda ikuti.</p>
        @if (!auth('siswa')->check() && !auth()->check())
            <div class="welcome-actions">
                <a href="{{ route('siswa.daftar') }}" class="btn btn-light">Daftar Akun Siswa</a>
                <a href="{{ route('siswa.login') }}" class="btn btn-outline-light">Login Siswa</a>
            </div>
        @endif
    </section>

    <div class="info-grid mt-4">
        <div class="info-card">
            <i class="bx bx-user-plus"></i>
            <h3>Buat Akun</h3>
            <p>Lengkapi data diri Anda sekali untuk keperluan pendaftaran kursus.</p>
        </div>
        <div class="info-card">
            <i class="bx bx-book-open"></i>
            <h3>Pilih Kursus</h3>
            <p>Lihat program yang tersedia dan daftar ke kursus yang Anda minati.</p>
        </div>
        <div class="info-card">
            <i class="bx bx-history"></i>
            <h3>Pantau Riwayat</h3>
            <p>Cek kembali kursus yang sudah Anda daftarkan melalui halaman riwayat.</p>
        </div>
    </div>

    @if (auth('siswa')->check() || auth()->check())
        <h2 class="section-heading">Pilih Program Kursus</h2>
        <div class="course-grid">
            @foreach ($kursus as $item)
                <article class="course-card">
                    <div class="course-media">
                        <span class="course-tag">PROGRAM</span>
                        <img src="{{ asset('asset/img/' . $item['img']) }}" class="card-img-top" alt="{{ $item['nama'] }}">
                    </div>
                    <div class="course-content">
                        <h3 class="course-title">{{ $item['nama'] }}</h3>
                        <a href="{{ url($item['url']) }}" class="btn course-btn text-white">
                            <i class='bx bx-right-arrow-alt me-1'></i>Daftar Sekarang
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
