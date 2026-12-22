@extends('layout.main')
@section('title', 'Profil Siswa')
@section('content')
    <div class="container py-4">
        <div class="card registration-card">
            <div class="card-header registration-header">
                <h3>Detail Profil Siswa</h3>
            </div>
            <div class="card-body registration-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @php($fields = ['name' => 'Nama Lengkap', 'email' => 'Email', 'nik' => 'NIK', 'nisn' => 'NISN', 'tempat_lahir' => 'Tempat Lahir', 'tanggal_lahir' => 'Tanggal Lahir', 'jk' => 'Jenis Kelamin', 'alamat' => 'Alamat', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten', 'kode_pos' => 'Kode Pos', 'agama' => 'Agama', 'status' => 'Status Pekerjaan', 'nama_ibu' => 'Nama Ibu', 'nama_ayah' => 'Nama Ayah', 'telepon' => 'No. WA'])
                <dl class="row">
                    @foreach ($fields as $field => $label)
                        <dt class="col-sm-4">{{ $label }}</dt>
                        <dd class="col-sm-8">
                            {{ $field === 'tanggal_lahir' ? $user->$field?->format('d-m-Y') : ($user->$field ?: '—') }}</dd>
                    @endforeach
                </dl>
                <div class="registration-actions"><a class="btn btn-warning" href="{{ url('/siswa/profil/edit') }}">Edit
                        Profil</a><a class="btn btn-primary" href="{{ url('/siswa/riwayat') }}">Riwayat
                        Kursus</a><a class="btn btn-success" href="{{ url('/') }}">Daftar Kursus</a>
                </div>
            </div>
        </div>
    </div>
@endsection
