@extends('layout.main')
@section('title', 'Login Siswa')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card registration-card">
                    <div class="card-header registration-header">
                        <h3>Login Siswa</h3>
                    </div>
                    <div class="card-body registration-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <form method="POST" action="{{ url('/siswa/login') }}" class="registration-form">@csrf
                            <div class="mb-3"><label for="email" class="form-label">Email</label><input type="email"
                                    name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3"><label for="password" class="form-label">Password</label>
                                <div class="input-group"><input type="password" name="password" id="password"
                                        class="form-control" required><button type="button"
                                        class="btn btn-outline-secondary" data-password-toggle="password"
                                        aria-label="Tampilkan password" aria-pressed="false"><i class="bx bx-show"
                                            aria-hidden="true"></i></button></div>
                            </div>
                            <div class="registration-actions"><button type="submit"
                                    class="btn btn-primary">Login</button><a href="{{ route('siswa.daftar') }}"
                                    class="btn btn-outline-secondary">Daftar Akun</a></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
