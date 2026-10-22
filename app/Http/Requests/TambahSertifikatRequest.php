<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TambahSertifikatRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Rute: /tambah-sertifikat/{slug} — tabel mengikuti slug modul.
        $table = 'sertifikat_'.str_replace('-', '_', $this->segment(2));

        return [
            'no_sertifikat' => ['required', 'string', 'max:255', 'unique:'.$table.',no_sertifikat'],
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'nis' => 'required',
            'program' => 'required',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'mapel1' => 'required',
            'mapel2' => 'nullable',
            'mapel3' => 'nullable',
            'mapel4' => 'nullable',
            'mapel5' => 'nullable',
            'nilai1' => 'required',
            'nilai2' => 'nullable',
            'nilai3' => 'nullable',
            'nilai4' => 'nullable',
            'nilai5' => 'nullable',

        ];
    }

    public function messages()
    {
        return [
            'no_sertifikat.required' => 'Nomor Sertifikat wajib diisi',
            'nama.required' => 'Nama wajib diisi',
            'tempat_lahir.required' => 'Tempat Lahir wajib diisi',
            'tanggal_lahir.required' => 'Tanggal Lahir wajib diisi',
            'nis.required' => 'NIS wajib diisi',
            'program.required' => 'Program wajib diisi',
            'tgl_mulai.required' => 'Tanggal Mulai wajib diisi',
            'tgl_selesai.required' => 'Tanggal Selesai wajib diisi',
            'mapel1.required' => 'Mata Pelajaran yang diujikan wajib diisi',
            'nilai1.required' => 'Nilai wajib diisi',

        ];
    }
}
