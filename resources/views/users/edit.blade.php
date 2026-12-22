@extends('layout.admin')
@section('title', 'Elmuna - Edit Data User')
@section('content')
    <section class="page-hero text-center">
        <h1>Edit Data User</h1>
        <p>Edit informasi pengguna: <strong>{{ $data->name }}</strong></p>
    </section>

    <div class="card admin-form-card">
        <div class="card-header admin-form-header">
            <h3>Form Edit User</h3>
        </div>
        <div class="card-body admin-form-body">
            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                    <i class='bx bx-error fs-4'></i>
                    <div>
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form class="admin-edit-form" action="{{ url('/user/' . $data->id . '/update') }}" method="post">
                @csrf
                @method('put')

                <h5 class="admin-form-section-title">Informasi Dasar</h5>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $data->name) }}" id="name" name="name" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $data->email) }}" name="email" id="email" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="email_verified_at" id="email_verified_at" class="form-check-input"
                            {{ old('email_verified_at', $data->email_verified_at) == null ? '' : 'checked' }}>
                        <label for="email_verified_at" class="form-check-label">Verifikasi Email</label>
                    </div>
                </div>

                <h5 class="admin-form-section-title">Ubah Password</h5>
                <p class="text-muted small mb-3">Biarkan kosong jika tidak ingin mengubah password.</p>

                <div class="mb-3">
                    <label for="new_password" class="form-label">Password Baru</label>
                    <div class="input-group"><input type="password"
                            class="form-control @error('new_password') is-invalid @enderror" value=""
                            name="new_password" id="new_password"><button type="button" class="btn btn-outline-secondary"
                            data-password-toggle="new_password" aria-label="Tampilkan password" aria-pressed="false"><i
                                class="bx bx-show" aria-hidden="true"></i></button></div>
                    @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <div class="input-group"><input type="password"
                            class="form-control @error('new_password_confirmation') is-invalid @enderror"
                            name="new_password_confirmation" id="new_password_confirmation"><button type="button"
                            class="btn btn-outline-secondary" data-password-toggle="new_password_confirmation"
                            aria-label="Tampilkan password" aria-pressed="false"><i class="bx bx-show"
                                aria-hidden="true"></i></button></div>
                    @error('new_password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @can('admin-user')
                    <h5 class="admin-form-section-title">Permission</h5>
                    <p class="text-muted small mb-3">Tentukan Permission yang akan diberikan kepada user, biarkan tetap kosong
                        jika user hanya sebagai pengguna biasa.</p>

                    <div class="row row-cols-1 row-cols-md-2 g-2 mb-3">
                        @foreach ($permissions as $key => $value)
                            <div class="col">
                                <label for="{{ $value->name }}"
                                    class="form-check border rounded-3 p-3 h-100 bg-light d-flex align-items-start gap-2">
                                    <input type="checkbox" name="permission[]" id="{{ $value->name }}"
                                        class="form-check-input mt-1" value="{{ $value->name }}"
                                        {{ old('permission', $userPermissions) && in_array($value->name, old('permission', $userPermissions)) ? 'checked' : '' }}>
                                    <span class="form-check-label fw-semibold">{{ $value->name }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endcan

                <div class="admin-form-actions">
                    <a href="{{ url('/user') }}" class="btn btn-secondary">
                        <i class='bx bx-arrow-back me-1'></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class='bx bx-save me-1'></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
