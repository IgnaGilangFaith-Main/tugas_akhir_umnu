@extends('layout.main')
@section('title', 'Edit Profil Siswa')
@section('content')
    <div class="container py-4">
        <div class="card registration-card">
            <div class="card-header registration-header">
                <h3>Edit Profil Siswa</h3>
            </div>
            <div class="card-body registration-body">
                <form method="POST" action="{{ url('/siswa/profil') }}" class="registration-form">@csrf @method('PUT')
                    @foreach (['name' => 'Nama Lengkap', 'email' => 'Email'] as $field => $label)
                        <div class="mb-3"><label class="form-label"
                                for="{{ $field }}">{{ $label }}</label><input
                                class="form-control @error($field) is-invalid @enderror" id="{{ $field }}"
                                name="{{ $field }}" value="{{ old($field, $user->$field) }}"
                                @if ($field === 'email') type="email" @else type="text" @endif required>
                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                    @include('siswa._fields', ['user' => $user])
                    <div class="registration-actions"><button class="btn btn-primary" type="submit">Simpan
                            Profil</button><a class="btn btn-outline-secondary" href="{{ url('/siswa/profil') }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
