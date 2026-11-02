@extends('layout.admin')
@section('title', 'Elmuna - Data Video Editing & Fotografi')
@section('content')
    <section class="page-hero text-center">
        <h1>Data Peserta Kursus Video Editing & Fotografi Yang Dihapus</h1>
    </section>

    <div class="mb-3">
        <a href="{{ url('/data_video_editing_fotografi') }}" class="btn btn-secondary btn-restore">
            <i class='bx bx-arrow-back me-1'></i> Kembali
        </a>
    </div>

    <div class="table-shell table-responsive">
        <div class="p-2 bg-light border-bottom">
            <button type="button" class="btn btn-outline-secondary btn-sm js-toggle-detail-cols">
                <i class='bx bx-columns me-1'></i>Tampilkan Detail Kolom
            </button>
        </div>
        <table class="table table-hover align-middle">
            <thead>
                <tr class="align-middle text-center">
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
                        <tr>
                            <td>{{ $loop->iteration }}</td>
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
                                    $paketan = (array) json_decode($datum->paket, true);
                                @endphp
                                @forelse ($paketan ?? [] as $paket)
                                    <span class="badge-pill">{{ $paket }}</span>
                                @empty
                                    <span class="badge-pill badge-muted">-</span>
                                @endforelse
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <form action="{{ url('/restore-video_editing_fotografi/' . $datum->id) }}" method="POST" class="d-inline">@csrf<button type="submit"
                                        class="btn btn-restore"><i class='bx bx-history me-1'></i>Restore</button></form>
                                    <a href="{{ url('/hapus_permanen_video_editing_fotografi/' . $datum->id) }}"
                                        class="btn btn-permanent"><i class='bx bxs-trash me-1'></i>Hapus Permanen</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="22">
                            <div class="empty-state">
                                <h3>Data Kosong</h3>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
