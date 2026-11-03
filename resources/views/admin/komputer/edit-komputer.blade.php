@extends('layout.admin')
@section('title', 'Elmuna - Edit Komputer')
@section('content')
    @if (Session::has('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card admin-form-card">
        <div class="card-header admin-form-header">
            <h3>Form Edit Peserta Kursus Komputer</h3>
        </div>
        <div class="card-body admin-form-body">
            @if ($errors->any())
                <div class="alert alert-danger mx-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @php
                $paket = (array) json_decode($data->paket, true);
            @endphp
            <form class="admin-edit-form" action="{{ url('/update-komputer/' . $data->id) }}" method="post">
                @csrf
                @method('put')
                <h5 class="admin-form-section-title">Identitas Peserta</h5>
                <div class="mb-3">
                    <label for="nik" class="form-label">NIK <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="nik" id="nik"
                        class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $data->nik) }}"
                        placeholder="16 digit sesuai KTP" aria-describedby="nikHelp">
                    <div id="nikHelp" class="form-text">Isi 16 digit angka sesuai KTP</div>
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="nisn" class="form-label">NISN</label>
                    <input type="text" name="nisn" id="nisn" class="form-control"
                        value="{{ old('nisn', $data->nisn) }}">
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="nama" id="nama"
                        class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $data->nama) }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                        class="form-control @error('tempat_lahir') is-invalid @enderror"
                        value="{{ old('tempat_lahir', $data->tempat_lahir) }}">
                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                        class="form-control @error('tanggal_lahir') is-invalid @enderror"
                        value="{{ old('tanggal_lahir', $data->tanggal_lahir->format('Y-m-d')) }}">
                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="jk" class="form-label">Jenis Kelamin <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="jk" id="jk" class="form-select select2 @error('jk') is-invalid @enderror"
                        data-placeholder="Pilih Jenis Kelamin">
                        <option value="Laki-laki" {{ old('jk', $data->jk) == 'Laki-laki' ? 'selected' : null }}>Laki-laki
                        </option>
                        <option value="Perempuan" {{ old('jk', $data->jk) == 'Perempuan' ? 'selected' : null }}>Perempuan
                        </option>
                    </select>
                    @error('jk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="alamat" id="alamat"
                        class="form-control @error('alamat') is-invalid @enderror"
                        value="{{ old('alamat', $data->alamat) }}">
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="kecamatan" id="kecamatan"
                        class="form-control @error('kecamatan') is-invalid @enderror"
                        value="{{ old('kecamatan', $data->kecamatan) }}">
                    @error('kecamatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="kabupaten" class="form-label">Kabupaten <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="kabupaten" id="kabupaten"
                        class="form-control @error('kabupaten') is-invalid @enderror"
                        value="{{ old('kabupaten', $data->kabupaten) }}">
                    @error('kabupaten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="kode_pos" class="form-label">Kode Pos <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="kode_pos" id="kode_pos"
                        class="form-control @error('kode_pos') is-invalid @enderror"
                        value="{{ old('kode_pos', $data->kode_pos) }}" placeholder="5 digit"
                        aria-describedby="kodePosHelp">
                    <div id="kodePosHelp" class="form-text">Isi 5 digit kode pos wilayah</div>
                    @error('kode_pos')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="agama" class="form-label">Agama <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="agama" id="agama"
                        class="form-control @error('agama') is-invalid @enderror"
                        value="{{ old('agama', $data->agama) }}">
                    @error('agama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status Pekerjaan <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="status" id="status"
                        class="form-select select2 @error('status') is-invalid @enderror"
                        data-placeholder="Pilih Status Pekerjaan">
                        <option value="Bekerja" {{ old('status', $data->status) == 'Bekerja' ? 'selected' : null }}>
                            Bekerja</option>
                        <option value="Pelajar/Mahasiswa"
                            {{ old('status', $data->status) == 'Pelajar/Mahasiswa' ? 'selected' : null }}>
                            Pelajar/Mahasiswa</option>
                        <option value="Tidak Bekerja"
                            {{ old('status', $data->status) == 'Tidak Bekerja' ? 'selected' : null }}>Tidak
                            Bekerja</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="nama_ibu" class="form-label">Nama Ibu <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="nama_ibu" id="nama_ibu"
                        class="form-control @error('nama_ibu') is-invalid @enderror"
                        value="{{ old('nama_ibu', $data->nama_ibu) }}">
                    @error('nama_ibu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="nama_ayah" class="form-label">Nama Ayah <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="nama_ayah" id="nama_ayah"
                        class="form-control @error('nama_ayah') is-invalid @enderror"
                        value="{{ old('nama_ayah', $data->nama_ayah) }}">
                    @error('nama_ayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="telepon" class="form-label">No. WA <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="telepon" id="telepon"
                        class="form-control @error('telepon') is-invalid @enderror" aria-describedby="teleponHelp"
                        value="{{ old('telepon', $data->telepon) }}" placeholder="Contoh: 081XXXXXXXXX atau 6281XXXXXXXXX">
                    <div id="teleponHelp" class="form-text">Contoh: 081XXXXXXXXX atau 6281XXXXXXXXX</div>
                    @error('telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="email" name="email" id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $data->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 @error('paket') border border-danger rounded p-3 @enderror">
                    <label for="paket" class="form-label">Pilih Paket <span class="text-danger" aria-hidden="true">*</span></label>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_lengkap" class="form-check-input"
                            value="PAKET MS. OFFICE LENGKAP"
                            {{ in_array('PAKET MS. OFFICE LENGKAP', $paket) ? 'checked' : '' }}>
                        <label for="paket_ms_office_lengkap" class="form-check-label">PAKET MS. OFFICE LENGKAP</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_word" class="form-check-input"
                            value="PAKET MS. OFFICE WORD"
                            {{ in_array('PAKET MS. OFFICE WORD', $paket) ? 'checked' : '' }}>
                        <label for="paket_ms_office_word" class="form-check-label">PAKET MS. OFFICE WORD</label>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_exel" class="form-check-input"
                            value="PAKET MS. OFFICE EXCEL"
                            {{ in_array('PAKET MS. OFFICE EXCEL', $paket) ? 'checked' : '' }}>
                        <label for="paket_ms_office_exel" class="form-check-label">PAKET MS. OFFICE EXCEL</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_power_point" class="form-check-input"
                            value="PAKET MS. OFFICE POWER POINT"
                            {{ in_array('PAKET MS. OFFICE POWER POINT', $paket) ? 'checked' : '' }}>
                        <label for="paket_ms_office_power_point" class="form-check-label">PAKET MS. OFFICE POWER
                            POINT</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_power_point_spesial"
                            class="form-check-input" value="PAKET MS. OFFICE POWER POINT SPESIAL"
                            {{ in_array('PAKET MS. OFFICE POWER POINT SPESIAL', $paket) ? 'checked' : '' }}>
                        <label for="paket_ms_office_power_point_spesial" class="form-check-label">PAKET MS. OFFICE POWER
                            POINT SPESIAL</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_pelajar" class="form-check-input"
                            value="PAKET PELAJAR" {{ in_array('PAKET PELAJAR', $paket) ? 'checked' : '' }}>
                        <label for="paket_pelajar" class="form-check-label">PAKET PELAJAR</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_hemat" class="form-check-input"
                            value="PAKET HEMAT" {{ in_array('PAKET HEMAT', $paket) ? 'checked' : '' }}>
                        <label for="paket_hemat" class="form-check-label">PAKET HEMAT</label>
                    </div>
                    @error('paket')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tgl_mulai" class="form-label">Tanggal Mulai Kursus</label>
                    <input type="date" class="form-control @error('tgl_mulai') is-invalid @enderror" name="tgl_mulai"
                        id="tgl_mulai"
                        value="{{ old('tgl_mulai', $data->tgl_mulai ? $data->tgl_mulai->format('Y-m-d') : '') }}">
                    @error('tgl_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tgl_selesai" class="form-label">Tanggal Selesai Kursus</label>
                    <input type="date" class="form-control @error('tgl_selesai') is-invalid @enderror"
                        name="tgl_selesai" id="tgl_selesai"
                        value="{{ old('tgl_selesai', $data->tgl_selesai ? $data->tgl_selesai->format('Y-m-d') : '') }}">
                    @error('tgl_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="my-2 admin-form-actions">
                    <a href="{{ url('/data_komputer') }}" class="btn btn-secondary"><i
                            class='bx bx-arrow-back me-1'></i>Kembali</a>
                    <button type="submit" class="btn btn-success ms-2"><i class='bx bx-save me-1'></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $(".select2").select2({
            theme: "bootstrap-5",
        });
    </script>
@endpush
