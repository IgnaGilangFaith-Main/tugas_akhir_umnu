@extends('layout.main')
@section('title', 'Elmuna - Program Kursus')
@push('css')
    <style>
        .page-hero {
            background: linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid #e3e8ef;
            border-radius: 18px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
            padding: 24px 24px 20px;
            margin-bottom: 24px;
        }

        .page-hero h1 {
            margin: 0;
            text-align: center;
            font-size: clamp(1.75rem, 3vw, 2.55rem);
            font-weight: 800;
            line-height: 1.18;
            color: #0f172a;
            letter-spacing: -0.4px;
        }

        .page-hero p {
            margin: 10px 0 0;
            text-align: center;
            color: #64748b;
            font-weight: 500;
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
            .page-hero {
                padding: 18px 16px 16px;
            }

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
                'img' => 'bahasainggris.png',
                'url' => '/daftar_bahasa_inggris',
            ],
            [
                'nama' => 'Kursus Desain Grafis',
                'img' => 'desaingrafis.jpg',
                'url' => '/daftar_desain_grafis',
            ],
            [
                'nama' => 'Kursus Digital Marketing',
                'img' => 'digitalmarketing.png',
                'url' => '/daftar_digital_marketing',
            ],
            [
                'nama' => 'Kursus Komputer',
                'img' => 'programkomputer.png',
                'url' => '/daftar_komputer',
            ],
            [
                'nama' => 'Kursus Mengemudi',
                'img' => 'mobil.png',
                'url' => '/daftar_mengemudi',
            ],
            [
                'nama' => 'Kursus Pemrograman',
                'img' => 'koding.png',
                'url' => '/daftar_pemrograman',
            ],
            [
                'nama' => 'Kursus Public Speaking',
                'img' => 'public-speaking.jpg',
                'url' => '/daftar_public_speaking',
            ],
            [
                'nama' => 'Kursus Video Editing & Fotografi',
                'img' => 'video-editing.jpg',
                'url' => '/daftar_video_editing_fotografi',
            ],
        ];
    @endphp

    <section class="page-hero">
        <h1>Selamat Datang di SISPEN Kursus<br>ELMUNA KEBUMEN</h1>
        <p>Pilih program kursus yang ingin Anda ikuti dan daftar secara langsung.</p>
    </section>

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
@endsection
