@extends('layout.main')
@section('title', 'Daftar Akun Siswa')
@section('content')
    <div class="container py-4">
        <div class="card registration-card">
            <div class="card-header registration-header">
                <h3>Daftar Akun Siswa</h3>
            </div>
            <div class="card-body registration-body">
                <form method="POST" action="{{ url('/siswa/daftar') }}" class="registration-form">@csrf
                    <h5 class="registration-section-title">Akun</h5>
                    @foreach (['name' => 'Nama Lengkap', 'email' => 'Email'] as $field => $label)
                        <div class="mb-3"><label class="form-label"
                                for="{{ $field }}">{{ $label }}</label><input
                                class="form-control @error($field) is-invalid @enderror" id="{{ $field }}"
                                name="{{ $field }}" value="{{ old($field) }}"
                                @if ($field === 'email') type="email" @else type="text" @endif required>
                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                    @foreach (['password' => 'Password', 'password_confirmation' => 'Ulangi Password'] as $field => $label)
                        <div class="mb-3"><label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            <div class="input-group"><input class="form-control @error('password') is-invalid @enderror"
                                    type="password" id="{{ $field }}" name="{{ $field }}" required><button
                                    type="button" class="btn btn-outline-secondary"
                                    data-password-toggle="{{ $field }}" aria-label="Tampilkan password"
                                    aria-pressed="false"><i class="bx bx-show" aria-hidden="true"></i></button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                    <h5 class="registration-section-title mt-4">Data Diri</h5>
                    @include('siswa._fields', ['user' => null])
                    <div class="registration-actions"><button class="btn btn-primary" type="submit">Buat Akun</button><a
                            class="btn btn-outline-secondary" href="{{ route('siswa.login') }}">Login Siswa</a></div>
                </form>
            </div>
        </div>
    </div>
@endsection
