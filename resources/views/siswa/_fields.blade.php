@php($fields = ['nik' => 'NIK', 'nisn' => 'NISN', 'tempat_lahir' => 'Tempat Lahir', 'tanggal_lahir' => 'Tanggal Lahir', 'jk' => 'Jenis Kelamin', 'alamat' => 'Alamat', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten', 'kode_pos' => 'Kode Pos', 'agama' => 'Agama', 'status' => 'Status Pekerjaan', 'nama_ibu' => 'Nama Ibu', 'nama_ayah' => 'Nama Ayah', 'telepon' => 'No. WA'])
@foreach ($fields as $field => $label)
    <div class="mb-3">
        <label class="form-label" for="{{ $field }}">{{ $label }}@if ($field !== 'nisn')
                <span class="text-danger">*</span>
            @endif
        </label>
        @if ($field === 'jk')
            <select class="form-select @error($field) is-invalid @enderror" id="{{ $field }}"
                name="{{ $field }}" required>
                <option value="">Pilih</option>
                @foreach (['Laki-laki', 'Perempuan'] as $option)
                    <option value="{{ $option }}" @selected(old($field, $user?->$field) === $option)>{{ $option }}</option>
                @endforeach
            </select>
        @else
            <input class="form-control @error($field) is-invalid @enderror" id="{{ $field }}"
                name="{{ $field }}"
                @if ($field === 'tanggal_lahir') type="date" @elseif($field === 'nik') type="text" inputmode="numeric" maxlength="16" @elseif($field === 'kode_pos') type="text" inputmode="numeric" maxlength="5" @elseif($field === 'telepon') type="tel" @else type="text" @endif
                value="{{ $field === 'tanggal_lahir' ? old($field, $user?->tanggal_lahir?->format('Y-m-d')) : old($field, $user?->$field) }}"
                @if ($field !== 'nisn') required @endif>
        @endif
        @error($field)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach
