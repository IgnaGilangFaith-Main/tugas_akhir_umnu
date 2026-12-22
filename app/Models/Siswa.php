<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'email_verified_at', 'blocked_at', 'nik', 'nisn',
        'tempat_lahir', 'tanggal_lahir', 'jk', 'alamat', 'kecamatan', 'kabupaten',
        'kode_pos', 'agama', 'status', 'nama_ibu', 'nama_ayah', 'telepon',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'tanggal_lahir' => 'date:Y-m-d',
        'password' => 'hashed',
    ];
}
