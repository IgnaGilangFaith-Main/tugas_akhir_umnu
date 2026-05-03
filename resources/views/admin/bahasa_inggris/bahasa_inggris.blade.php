@extends('layout.admin')
@section('title', 'Elmuna - Data Bahasa Inggris')
@section('content')
    <section class="page-hero text-center">
        <h1>Data Peserta Kursus Bahasa Inggris</h1>
    </section>

    <div class="mb-3">
        <a href="{{ url('/data_bahasa_inggris/terhapus') }}" class="btn btn-secondary btn-restore">
            <i class='bx bx-history me-1'></i> Restore Data
        </a>
    </div>

    <div class="action-grid">
        <div class="action-card">
            <div class="action-title"><i class='bx bx-search-alt-2'></i> Cari Data</div>
            <form action="{{ url('/data_bahasa_inggris') }}" method="get">
                <div class="input-group">
                    <input type="text" class="form-control" name="cari" placeholder="Kata Kunci" required>
                    <button type="submit" class="btn btn-primary">
                        <i class='bx bx-search me-1'></i>Cari
                    </button>
                    <a href="{{ url('/data_bahasa_inggris') }}" class="btn btn-danger">
                        <i class='bx bx-x me-1'></i>Batal
                    </a>
                </div>
            </form>
        </div>

        <div class="action-card">
            <div class="action-title"><i class='bx bx-filter-alt'></i> Filter Tanggal</div>
            <form action="{{ url('/data_bahasa_inggris/filter') }}" method="get">
                <div class="input-group">
                    <span class="input-group-text">Dari</span>
                    <input type="date" class="form-control" name="tgl_awal" required>
                    <span class="input-group-text">Sampai</span>
                    <input type="date" name="tgl_akhir" class="form-control" required>
                    <button type="submit" class="btn btn-primary">
                        <i class='bx bx-filter-alt me-1'></i>Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="action-card">
            <div class="action-title"><i class='bx bxs-download'></i> Export Excel</div>
            <form action="{{ url('/data_bahasa_inggris/export') }}" method="post">
                @csrf
                <div class="input-group">
                    <span class="input-group-text">Dari</span>
                    <input type="date" class="form-control" name="tgl_awal" required>
                    <span class="input-group-text">Sampai</span>
                    <input type="date" name="tgl_akhir" class="form-control" required>
                    <button type="submit" class="btn btn-success">
                        <i class='bx bxs-file-export me-1'></i>Export
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-shell table-responsive">
        <div class="p-2 bg-light border-bottom">
            <button type="button" class="btn btn-outline-secondary btn-sm js-toggle-detail-cols">
                <i class='bx bx-columns me-1'></i>Tampilkan Detail Kolom
            </button>
        </div>
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>NIK</th>
                    <th>NISN</th>
                    <th>Nama Peserta</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Kecamatan</th>
                    <th>Kabupaten</th>
                    <th>Kode Pos</th>
                    <th>Agama</th>
                    <th>Status</th>
                    <th>Nama Ibu</th>
                    <th>Nama Ayah</th>
                    <th>No. WA</th>
                    <th>Email</th>
                    <th>Tanggal Mendaftar</th>
                    <th>Tanggal Mulai Kursus</th>
                    <th>Tanggal Selesai Kursus</th>
                    <th>Paket</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if (count($data) > 0)
                    @foreach ($data as $datum)
                        <tr class="text-center">
                            <td>{{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}</td>
                            <td>{{ $datum->nik }}</td>
                            <td>{{ $datum->nisn }}</td>
                            <td>{{ $datum->nama }}</td>
                            <td>{{ $datum->tempat_lahir }}</td>
                            <td>{{ $datum->tanggal_lahir->isoFormat('D MMMM Y') }}</td>
                            <td>{{ $datum->jk }}</td>
                            <td>{{ $datum->alamat }}</td>
                            <td>{{ $datum->kecamatan }}</td>
                            <td>{{ $datum->kabupaten }}</td>
                            <td>{{ $datum->kode_pos }}</td>
                            <td>{{ $datum->agama }}</td>
                            <td>{{ $datum->status }}</td>
                            <td>{{ $datum->nama_ibu }}</td>
                            <td>{{ $datum->nama_ayah }}</td>
                            <td>{{ $datum->telepon }}</td>
                            <td>{{ $datum->email }}</td>
                            <td>{{ $datum->created_at->isoFormat('D MMMM Y') }}</td>
                            <td>
                                @if ($datum->tgl_mulai)
                                    {{ $datum->tgl_mulai->isoFormat('D MMMM Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($datum->tgl_selesai)
                                    {{ $datum->tgl_selesai->isoFormat('D MMMM Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @php
                                    $paketan = json_decode($datum->paket);
                                @endphp
                                @forelse ($paketan ?? [] as $paket)
                                    <span class="badge-pill">{{ $paket }}</span>
                                @empty
                                    <span class="badge-pill badge-muted">-</span>
                                @endforelse
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ url('/edit_bahasa_inggris/' . $datum->id) }}" class="btn btn-edit">
                                        <i class='bx bx-edit me-1'></i>Edit
                                    </a>
                                    <a href="{{ url('/hapus_bahasa_inggris/' . $datum->id) }}" class="btn btn-delete">
                                        <i class='bx bx-trash me-1'></i>Hapus
                                    </a>
                                    <a href="{{ url('/sertifikat/tambah/bahasa-inggris/' . $datum->id) }}"
                                        class="btn btn-certificate">
                                        <i class='bx bxs-file-plus me-1'></i>Buat Sertifikat
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="22">
                            <div class="empty-state">
                                <h3>Data Kosong</h3>
                                <p>Belum ada peserta yang terdaftar.</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
        {{ $data->appends(request()->query())->links() }}
    </div>
@endsection
