@extends('layout.admin')
@section('title', 'Elmuna - Data User')
@section('content')
    <section class="page-hero text-center">
        <h1>Data User</h1>
    </section>

    <div class="action-grid">
        <div class="action-card">
            <div class="action-title"><i class='bx bx-user-plus'></i> Tambah User</div>
            <a href="{{ url('/user/create') }}" class="btn btn-success w-100">
                <i class='bx bx-plus me-1'></i> Tambah User Baru
            </a>
        </div>

        @can('admin-user')
            <div class="action-card">
                <div class="action-title"><i class='bx bx-search-alt-2'></i> Cari Data</div>
                <form action="{{ url('/user') }}" method="get">
                    <div class="input-group">
                        <input type="text" class="form-control" name="cari" placeholder="Kata Kunci" required>
                        <button type="submit" class="btn btn-primary">
                            <i class='bx bx-search me-1'></i>Cari
                        </button>
                        <a href="{{ url('/user') }}" class="btn btn-danger">
                            <i class='bx bx-x me-1'></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        @endcan
    </div>

    <div class="table-shell table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-center">
                    @can('admin-user')
                        <th>No</th>
                    @endcan
                    <th>Nama</th>
                    <th>Waktu Daftar</th>
                    <th>Verifikasi Email</th>
                    @can('admin-user')
                        <th>Block</th>
                    @endcan
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if (count($data) > 0)
                    @foreach ($data as $value)
                        <tr class="text-center">
                            @can('admin-user')
                                <td>{{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}</td>
                            @endcan
                            <td>
                                <strong>{{ $value->name }}</strong>
                                <div class="small text-muted">{{ $value->email }}</div>
                            </td>
                            <td>{{ $value->created_at->isoFormat('dddd, D MMMM Y') }}</td>
                            <td class="text-center">
                                @if ($value->email_verified_at)
                                    <span class="badge rounded-pill bg-success">Terverifikasi</span>
                                @else
                                    <span class="badge rounded-pill bg-warning text-dark">Belum Terverifikasi</span>
                                @endif
                            </td>
                            @can('admin-user')
                                <td class="text-center">
                                    <form action="{{ url('/user/' . $value->id . '/toggle-block') }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        <button type="submit" class="p-0 border-0 bg-transparent">
                                            @if ($value->blocked_at != null)
                                                <span class="badge rounded-pill bg-danger">IYA</span>
                                            @else
                                                <span class="badge rounded-pill bg-success">TIDAK</span>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                            @endcan
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ url('/user/' . $value->id . '/edit') }}" class="btn btn-edit">
                                        <i class='bx bx-edit me-1'></i>Edit
                                    </a>
                                    <a href="{{ url('/user/' . $value->id . '/delete') }}" class="btn btn-delete">
                                        <i class='bx bx-trash me-1'></i>Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <h3>Data Kosong</h3>
                                <p>Belum ada data user.</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
        @can('admin-user')
            <div class="border-top">
                {{ $data->appends(request()->query())->links() }}
            </div>
        @endcan
    </div>
@endsection
