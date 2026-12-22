@extends('layout.main')
@section('title', 'Riwayat Kursus')
@section('content')
    <div class="container py-4">
        <div class="card registration-card">
            <div class="card-header registration-header">
                <h3>Riwayat Kursus</h3>
            </div>
            <div class="card-body registration-body">
                <p>Riwayat ditemukan berdasarkan NIK profil: <strong>{{ auth('siswa')->user()->nik }}</strong></p>
                <div class="mb-3"><a class="btn btn-outline-primary" href="{{ url('/siswa/profil') }}">Detail Profil</a>
                </div>
                @if ($riwayat->isEmpty())
                    <p>Belum ada pendaftaran kursus untuk NIK ini.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kursus</th>
                                    <th>Paket</th>
                                    <th>Tanggal Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riwayat as $item)
                                    <tr>
                                        <td>{{ $item['kursus'] }}</td>
                                        <td>{{ is_array($item['paket']) ? implode(', ', $item['paket']) : $item['paket'] }}
                                        </td>
                                        <td>{{ $item['tanggal']?->format('d-m-Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
