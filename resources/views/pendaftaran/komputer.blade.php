@extends('layout.main')
@section('title', 'Elmuna - Daftar Komputer')
@section('content')
    <div class="card registration-card">
        <div class="card-header registration-header">
            <h3>Form Pendaftaran Kursus Komputer</h3>
        </div>
        <div class="card-body registration-body">
            <form class="registration-form" action="{{ url('/tambah-komputer') }}" method="post">
                @csrf
                <h5 class="registration-section-title">Identitas Peserta</h5>

                <div class="mb-3">
                    <label for="nik" class="form-label">NIK <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="nik" id="nik"
                        class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $profil?->nik) }}"
                        placeholder="16 digit sesuai KTP" aria-describedby="nikHelp">
                    <div id="nikHelp" class="form-text">Isi 16 digit angka sesuai KTP</div>
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nisn" class="form-label">NISN</label>
                    <input type="text" name="nisn" id="nisn" class="form-control" value="{{ old('nisn', $profil?->nisn) }}">
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="nama" id="nama"
                        class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $profil?->name) }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                        class="form-control @error('tempat_lahir') is-invalid @enderror" value="{{ old('tempat_lahir', $profil?->tempat_lahir) }}">
                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                        class="form-control @error('tanggal_lahir') is-invalid @enderror"
                        value="{{ old('tanggal_lahir', $profil?->tanggal_lahir?->format('Y-m-d')) }}">
                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="jk" class="form-label">Jenis Kelamin <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="jk" id="jk" class="form-select select2 @error('jk') is-invalid @enderror"
                        data-placeholder="Pilih Jenis Kelamin">
                        <option></option>
                        <option value="Laki-laki" {{ old('jk', $profil?->jk) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jk', $profil?->jk) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="alamat" id="alamat"
                        class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat', $profil?->alamat) }}">
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="kecamatan" id="kecamatan"
                        class="form-control @error('kecamatan') is-invalid @enderror" value="{{ old('kecamatan', $profil?->kecamatan) }}">
                    @error('kecamatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kabupaten" class="form-label">Kabupaten <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="kabupaten" id="kabupaten"
                        class="form-control @error('kabupaten') is-invalid @enderror" value="{{ old('kabupaten', $profil?->kabupaten) }}">
                    @error('kabupaten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kode_pos" class="form-label">Kode Pos <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="kode_pos" id="kode_pos"
                        class="form-control @error('kode_pos') is-invalid @enderror" value="{{ old('kode_pos', $profil?->kode_pos) }}"
                        placeholder="5 digit" aria-describedby="kodePosHelp">
                    <div id="kodePosHelp" class="form-text">Isi 5 digit kode pos wilayah</div>
                    @error('kode_pos')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="agama" class="form-label">Agama <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="agama" id="agama"
                        class="form-control @error('agama') is-invalid @enderror" value="{{ old('agama', $profil?->agama) }}">
                    @error('agama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Pekerjaan <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="status" id="status"
                        class="form-select select2 @error('status') is-invalid @enderror"
                        data-placeholder="Pilih Status Pekerjaan">
                        <option></option>
                        <option value="Bekerja" {{ old('status', $profil?->status) == 'Bekerja' ? 'selected' : '' }}>Bekerja</option>
                        <option value="Pelajar/Mahasiswa" {{ old('status', $profil?->status) == 'Pelajar/Mahasiswa' ? 'selected' : '' }}>
                            Pelajar/Mahasiswa</option>
                        <option value="Tidak Bekerja" {{ old('status', $profil?->status) == 'Tidak Bekerja' ? 'selected' : '' }}>Tidak
                            Bekerja</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_ibu" class="form-label">Nama Ibu <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="nama_ibu" id="nama_ibu"
                        class="form-control @error('nama_ibu') is-invalid @enderror" value="{{ old('nama_ibu', $profil?->nama_ibu) }}">
                    @error('nama_ibu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_ayah" class="form-label">Nama Ayah <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="nama_ayah" id="nama_ayah"
                        class="form-control @error('nama_ayah') is-invalid @enderror" value="{{ old('nama_ayah', $profil?->nama_ayah) }}">
                    @error('nama_ayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="telepon" class="form-label">No. WA <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" name="telepon" id="telepon"
                        class="form-control @error('telepon') is-invalid @enderror" aria-describedby="teleponHelp"
                        value="{{ old('telepon', $profil?->telepon) }}" placeholder="Contoh: 081XXXXXXXXX atau 6281XXXXXXXXX">
                    <div id="teleponHelp" class="form-text">Contoh: 081XXXXXXXXX atau 6281XXXXXXXXX</div>
                    @error('telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="email" name="email" id="email"
                        class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profil?->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 @error('paket') border border-danger rounded p-3 @enderror">
                    <label for="paket" class="form-label">Pilih Paket <span class="text-danger" aria-hidden="true">*</span></label>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_lengkap" class="form-check-input"
                            value="PAKET MS. OFFICE LENGKAP"
                            {{ in_array('PAKET MS. OFFICE LENGKAP', old('paket', [])) ? 'checked' : '' }}>
                        <label for="paket_ms_office_lengkap" class="form-check-label">PAKET MS. OFFICE LENGKAP</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_word" class="form-check-input"
                            value="PAKET MS. OFFICE WORD"
                            {{ in_array('PAKET MS. OFFICE WORD', old('paket', [])) ? 'checked' : '' }}>
                        <label for="paket_ms_office_word" class="form-check-label">PAKET MS. OFFICE WORD</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_excel" class="form-check-input"
                            value="PAKET MS. OFFICE EXCEL"
                            {{ in_array('PAKET MS. OFFICE EXCEL', old('paket', [])) ? 'checked' : '' }}>
                        <label for="paket_ms_office_excel" class="form-check-label">PAKET MS. OFFICE EXCEL</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_power_point" class="form-check-input"
                            value="PAKET MS. OFFICE POWERPOINT"
                            {{ in_array('PAKET MS. OFFICE POWERPOINT', old('paket', [])) ? 'checked' : '' }}>
                        <label for="paket_ms_office_power_point" class="form-check-label">
                            PAKET MS. OFFICE POWERPOINT
                        </label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_ms_office_power_point_spesial"
                            class="form-check-input" value="PAKET MS. OFFICE POWERPOINT SPESIAL"
                            {{ in_array('PAKET MS. OFFICE POWERPOINT SPESIAL', old('paket', [])) ? 'checked' : '' }}>
                        <label for="paket_ms_office_power_point_spesial" class="form-check-label">
                            PAKET MS. OFFICE POWERPOINT SPESIAL</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_pelajar" class="form-check-input"
                            value="PAKET PELAJAR" {{ in_array('PAKET PELAJAR', old('paket', [])) ? 'checked' : '' }}>
                        <label for="paket_pelajar" class="form-check-label">PAKET PELAJAR</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="paket[]" id="paket_hemat" class="form-check-input"
                            value="PAKET HEMAT" {{ in_array('PAKET HEMAT', old('paket', [])) ? 'checked' : '' }}>
                        <label for="paket_hemat" class="form-check-label">PAKET HEMAT</label>
                    </div>
                    @error('paket')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="my-2 registration-actions">
                    <a href="{{ url('/') }}" class="btn btn-secondary"><i
                            class='bx bx-arrow-back me-1'></i>Kembali</a>
                    <button type="reset" class="btn btn-danger mx-2"><i class='bx bx-x me-1'></i>Batal</button>
                    <button type="submit" class="btn btn-success"><i class='bx bx-plus me-1'></i>Daftar</button>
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
