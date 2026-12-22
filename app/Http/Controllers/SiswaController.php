<?php

namespace App\Http\Controllers;

use App\Models\BahasaInggris;
use App\Models\DesainGrafis;
use App\Models\DigitalMarketing;
use App\Models\Komputer;
use App\Models\Mengemudi;
use App\Models\Pemrograman;
use App\Models\PublicSpeaking;
use App\Models\Siswa;
use App\Models\VideoFoto;
use Illuminate\Auth\SessionGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    private function guard(): SessionGuard
    {
        return Auth::guard('siswa');
    }

    public function login()
    {
        return view('siswa.login');
    }

    public function authenticating(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! $this->guard()->attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        sweetalert()->info('Selamat datang '.Siswa::get()->first()->name.'!');

        return redirect()->intended('/siswa/profil');
    }

    public function logout(Request $request)
    {
        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        sweetalert()->success('Berhasil logout!');

        return redirect('/siswa/login');
    }

    public function create()
    {
        return view('siswa.daftar');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:siswas,email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'nik' => ['required', 'digits:16', 'unique:siswas,nik'],
            'nisn' => ['nullable', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jk' => ['required', 'in:Laki-laki,Perempuan'],
            'alamat' => ['required', 'string', 'max:2000'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kabupaten' => ['required', 'string', 'max:255'],
            'kode_pos' => ['required', 'digits:5'],
            'agama' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'nama_ayah' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
        ]);

        $siswa = Siswa::create([
            ...collect($data)->except('password')->all(),
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);
        $this->guard()->login($siswa);
        $request->session()->regenerate();

        sweetalert()->success('Pendaftaran Berhasil!! Akun berhasil dibuat. Silakan cek profil Anda.');

        return redirect('/siswa/profil');
    }

    public function edit()
    {
        return view('siswa.edit', ['user' => $this->guard()->user()]);
    }

    public function show()
    {
        return view('siswa.profil', ['user' => $this->guard()->user()]);
    }

    public function update(Request $request)
    {
        $user = $this->guard()->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:siswas,email,'.$user->id, 'unique:users,email'],
            'nik' => ['required', 'digits:16', 'unique:siswas,nik,'.$user->id],
            'nisn' => ['nullable', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jk' => ['required', 'in:Laki-laki,Perempuan'],
            'alamat' => ['required', 'string', 'max:2000'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kabupaten' => ['required', 'string', 'max:255'],
            'kode_pos' => ['required', 'digits:5'],
            'agama' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'nama_ayah' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
        ]);
        $user->update($data);

        sweetalert()->success('Profil berhasil diperbarui!.');

        return redirect('/siswa/profil');
    }

    public function riwayat()
    {
        $kursus = [
            'Bahasa Inggris' => BahasaInggris::class,
            'Desain Grafis' => DesainGrafis::class,
            'Digital Marketing' => DigitalMarketing::class,
            'Komputer' => Komputer::class,
            'Mengemudi' => Mengemudi::class,
            'Pemrograman' => Pemrograman::class,
            'Public Speaking' => PublicSpeaking::class,
            'Video Editing & Fotografi' => VideoFoto::class,
        ];
        $riwayat = collect($kursus)->flatMap(fn ($model, $nama) => $model::query()->where('nik', $this->guard()->user()->nik)->get()->map(fn ($item) => [
            'kursus' => $nama,
            'paket' => $item->paket,
            'tanggal' => $item->created_at,
        ]))->sortByDesc('tanggal')->values();

        return view('siswa.riwayat', compact('riwayat'));
    }
}
