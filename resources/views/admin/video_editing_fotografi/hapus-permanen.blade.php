@extends('layout.admin')
@section('title', 'Elmuna - Hapus Permanen Video Editing & Fotografi')
@section('content')
    <div class="page-hero text-center">
        <h1>Hapus Permanen Data Peserta Video Editing & Fotografi</h1>
    </div>

    <div class="admin-form-card">
        <div class="admin-form-header">
            <h3>Konfirmasi Hapus Permanen Data Peserta</h3>
        </div>
        <div class="admin-form-body">
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class='bx bx-error fs-4'></i>
                <div>
                    <strong>Peringatan:</strong> data yang dihapus secara permanen tidak bisa dipulihkan kembali.
                </div>
            </div>

            <p class="admin-form-section-title">Apakah anda yakin ingin menghapus permanen data peserta berikut?</p>

            <div class="table-shell">
                <table class="table detail-table align-middle mb-0">
                    <tbody>
                        <tr>
                            <th>NIK</th>
                            <td>{{ $data->nik }}</td>
                        </tr>
                        <tr>
                            <th>NISN</th>
                            <td>{{ $data->nisn }}</td>
                        </tr>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td>{{ $data->nama }}</td>
                        </tr>
                        <tr>
                            <th>Tempat Lahir</th>
                            <td>{{ $data->tempat_lahir }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ $data->tanggal_lahir->isoFormat('D MMMM Y') }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $data->jk }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $data->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td>{{ $data->kecamatan }}</td>
                        </tr>
                        <tr>
                            <th>Kabupaten</th>
                            <td>{{ $data->kabupaten }}</td>
                        </tr>
                        <tr>
                            <th>Agama</th>
                            <td>{{ $data->agama }}</td>
                        </tr>
                        <tr>
                            <th>Status Pekerjaan</th>
                            <td>{{ $data->status }}</td>
                        </tr>
                        <tr>
                            <th>Nama Ibu</th>
                            <td>{{ $data->nama_ibu }}</td>
                        </tr>
                        <tr>
                            <th>Nama Ayah</th>
                            <td>{{ $data->nama_ayah }}</td>
                        </tr>
                        <tr>
                            <th>No. WA</th>
                            <td>{{ $data->telepon }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $data->email }}</td>
                        </tr>
                        <tr>
                            <th>Paket</th>
                            <td>
                                @php
                                    $paketan = json_decode($data->paket);
                                @endphp
                                @if (is_array($paketan) || is_object($paketan))
                                    @foreach ($paketan as $paket)
                                        <span class="badge-pill">{{ $paket }}</span>
                                    @endforeach
                                @else
                                    <span class="badge-pill badge-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <form action="{{ url('/force-delete-video_editing_fotografi/' . $data->id) }}" method="POST"
                class="admin-form-actions mt-3">
                @method('DELETE')
                @csrf
                <a href="{{ url('/data_video_editing_fotografi/terhapus') }}" class="btn btn-secondary"><i
                        class='bx bx-arrow-back me-1'></i>Kembali</a>
                <button class="btn btn-danger" type="submit"><i class='bx bxs-trash me-1'></i>Hapus Permanen</button>
            </form>
        </div>
    </div>
@endsection
