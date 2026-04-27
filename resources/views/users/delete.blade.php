@extends('layout.admin')
@section('title', 'Elmuna - Hapus Data User')
@section('content')
    <section class="page-hero text-center">
        <h1>Hapus Data User</h1>
        <p>Konfirmasi penghapusan data pengguna</p>
    </section>

    <div class="card admin-form-card">
        <div class="card-header admin-form-header" style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);">
            <h3><i class='bx bx-trash text-danger me-2'></i>Konfirmasi Hapus User</h3>
        </div>
        <div class="card-body admin-form-body">
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class='bx bx-error-circle fs-4'></i>
                <div>
                    <strong>Peringatan:</strong> Data yang dihapus tidak dapat dikembalikan!
                </div>
            </div>

            <p class="admin-form-section-title">Apakah anda yakin ingin menghapus user berikut?</p>

            <div class="table-shell">
                <table class="table detail-table align-middle mb-0">
                    <tbody>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $data->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $data->email }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <form action="{{ url('/user/' . $data->id . '/delete') }}" method="post" class="admin-form-actions mt-3">
                @csrf
                @method('delete')
                <a href="{{ url('/user') }}" class="btn btn-secondary">
                    <i class='bx bx-arrow-back me-1'></i>Kembali
                </a>
                <button class="btn btn-danger" type="submit">
                    <i class='bx bx-trash me-1'></i>Hapus
                </button>
            </form>
        </div>
    </div>
@endsection
