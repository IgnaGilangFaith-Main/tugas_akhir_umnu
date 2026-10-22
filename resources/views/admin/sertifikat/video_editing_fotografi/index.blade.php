@extends('layout.admin')
@section('title', 'Data Sertifikat Video Editing & Fotografi')
@section('content')
    @php
        $predikat = static function ($nilai) {
            if (is_null($nilai)) {
                return '-';
            }

            if ($nilai >= 86) {
                return 'Memuaskan';
            }

            if ($nilai >= 75) {
                return 'Baik';
            }

            if ($nilai >= 65) {
                return 'Cukup';
            }

            if ($nilai >= 55) {
                return 'Kurang';
            }

            return 'Tidak Lulus';
        };
    @endphp

    <section class="page-hero text-center" data-aos="fade-down">
        <h1>Data Sertifikat Video Editing & Fotografi</h1>
    </section>

    <div class="action-grid">
        <div class="action-card">
            <div class="action-title"><i class='bx bx-search-alt-2'></i> Cari Data</div>
            <form action="{{ url('/sertifikat/video-editing-fotografi') }}" method="get">
                <div class="input-group">
                    <input type="text" class="form-control" name="cari" placeholder="Kata kunci" required>
                    <button type="submit" class="btn btn-primary">
                        <i class='bx bx-search me-1'></i>Cari
                    </button>
                    <a href="{{ url('/sertifikat/video-editing-fotografi') }}" class="btn btn-danger">
                        <i class='bx bx-x me-1'></i>Batal
                    </a>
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
                    <th>No.</th>
                    <th>Nama</th>
                    <th>No. Sertifikat</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>NIS</th>
                    <th>Program</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Mapel 1</th>
                    <th>Mapel 2</th>
                    <th>Mapel 3</th>
                    <th>Mapel 4</th>
                    <th>Mapel 5</th>
                    <th>Nilai 1</th>
                    <th>Nilai 2</th>
                    <th>Nilai 3</th>
                    <th>Nilai 4</th>
                    <th>Nilai 5</th>
                    <th>Keterangan 1</th>
                    <th>Keterangan 2</th>
                    <th>Keterangan 3</th>
                    <th>Keterangan 4</th>
                    <th>Keterangan 5</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $datum)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $datum->nama }}</td>
                        <td>{{ $datum->no_sertifikat }}</td>
                        <td>{{ $datum->tempat_lahir }}</td>
                        <td>{{ $datum->tanggal_lahir->isoFormat('D MMMM Y') }}</td>
                        <td>{{ $datum->nis }}</td>
                        <td>{{ $datum->program }}</td>
                        <td>{{ $datum->tgl_mulai ? $datum->tgl_mulai->isoFormat('D MMMM Y') : '-' }}</td>
                        <td>{{ $datum->tgl_selesai ? $datum->tgl_selesai->isoFormat('D MMMM Y') : '-' }}</td>
                        <td>{{ $datum->mapel1 }}</td>
                        <td>{{ $datum->mapel2 }}</td>
                        <td>{{ $datum->mapel3 }}</td>
                        <td>{{ $datum->mapel4 }}</td>
                        <td>{{ $datum->mapel5 }}</td>
                        <td>{{ $datum->nilai1 }}</td>
                        <td>{{ $datum->nilai2 }}</td>
                        <td>{{ $datum->nilai3 }}</td>
                        <td>{{ $datum->nilai4 }}</td>
                        <td>{{ $datum->nilai5 }}</td>
                        <td>{{ $predikat($datum->nilai1) }}</td>
                        <td>{{ $predikat($datum->nilai2) }}</td>
                        <td>{{ $predikat($datum->nilai3) }}</td>
                        <td>{{ $predikat($datum->nilai4) }}</td>
                        <td>{{ $predikat($datum->nilai5) }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ url('/sertifikat/video-editing-fotografi/edit/' . $datum->id) }}"
                                    class="btn btn-edit"><i class='bx bx-edit me-1'></i>Edit</a>
                                <a href="{{ url('/sertifikat/video-editing-fotografi/cetak/' . $datum->id . '/sertifikat') }}"
                                    target="_blank" class="btn btn-certificate"><i class='bx bx-printer me-1'></i>Print
                                    PDF</a>
                                <a href="{{ url('/sertifikat/video-editing-fotografi/cetak/' . $datum->id . '/print-depan') }}"
                                    target="_blank" class="btn btn-secondary"><i class='bx bx-printer me-1'></i>Print
                                    Sertifikat</a>
                                <a href="{{ url('/sertifikat/video-editing-fotografi/cetak/' . $datum->id . '/nilai') }}"
                                    target="_blank" class="btn btn-info"><i class='bx bx-printer me-1'></i>Print
                                    Nilai</a>
                                <a href="{{ url('/sertifikat/video-editing-fotografi/hapus/' . $datum->id) }}"
                                    class="btn btn-delete"><i class='bx bx-trash me-1'></i>Hapus</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="25">
                            <div class="empty-state">
                                <h3>Data Kosong</h3>
                                <p>Belum ada data sertifikat.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
