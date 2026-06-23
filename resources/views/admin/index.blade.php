@extends('layout.admin')
@section('title', 'Elmuna - Program Kursus')
@push('css')
    <style>
        .admin-hero {
            background: linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid #e3e8ef;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
            padding: 22px 24px;
            margin-bottom: 22px;
        }

        .admin-hero h1 {
            margin: 0;
            font-size: clamp(1.8rem, 2.8vw, 2.5rem);
            font-weight: 800;
            line-height: 1.2;
            color: #111827;
            text-align: center;
        }

        .admin-hero p {
            margin: 10px 0 0;
            text-align: center;
            color: #64748b;
            font-weight: 500;
        }

        .course-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            background: #fff;
            height: 100%;
        }

        .course-card:hover {
            transform: translateY(-6px);
            border-color: #2563eb;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.16);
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
            padding: 16px 16px 14px;
            text-align: center;
        }

        .course-title {
            min-height: 2.8em;
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .course-btn {
            border-radius: 10px;
            font-weight: 700;
            padding: 8px 18px;
            min-width: 140px;
        }
    </style>
@endpush
@section('content')
    @php
        $kursus = [
            [
                'nama' => 'Kursus Bahasa Inggris',
                'img' => 'bahasainggris.webp',
                'url' => '/data_bahasa_inggris',
            ],
            [
                'nama' => 'Kursus Desain Grafis',
                'img' => 'desaingrafis.webp',
                'url' => '/data_desain_grafis',
            ],
            [
                'nama' => 'Kursus Digital Marketing',
                'img' => 'digitalmarketing.webp',
                'url' => '/data_digital_marketing',
            ],
            [
                'nama' => 'Kursus Komputer',
                'img' => 'programkomputer.webp',
                'url' => '/data_komputer',
            ],
            [
                'nama' => 'Kursus Mengemudi',
                'img' => 'mobil.webp',
                'url' => '/data_mengemudi',
            ],
            [
                'nama' => 'Kursus Pemrograman',
                'img' => 'koding.webp',
                'url' => '/data_pemrograman',
            ],
            [
                'nama' => 'Kursus Public Speaking',
                'img' => 'public-speaking.webp',
                'url' => '/data_public_speaking',
            ],
            [
                'nama' => 'Kursus Video Editing & Fotografi',
                'img' => 'video-editing.webp',
                'url' => '/data_video_editing_fotografi',
            ],
        ];
    @endphp

    <section class="admin-hero">
        <h1>Selamat Datang di Sistem Informasi Manajemen<br>ELMUNA KEBUMEN</h1>
    </section>

    <div class="row mt-4">
        @foreach ($kursus as $item)
            <div class="col-sm-6 col-lg-3 mb-4">
                <article class="card course-card shadow-sm">
                    <div class="course-media">
                        <span class="course-tag">PROGRAM</span>
                        <img src="{{ asset('asset/img/' . $item['img']) }}" class="card-img-top" alt="{{ $item['nama'] }}">
                    </div>
                    <div class="course-content">
                        <h3 class="course-title">{{ $item['nama'] }}</h3>
                        <a href="{{ url($item['url']) }}" class="btn btn-primary course-btn mt-1">
                            <i class='bx bx-right-arrow-alt me-1'></i>Lihat Data
                        </a>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
@endsection
