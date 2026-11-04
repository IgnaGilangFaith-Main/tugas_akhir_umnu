<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserUpdateRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->route('id'))],
            'new_password' => ['nullable', Password::defaults(), 'same:new_password_confirmation', 'required_with:new_password_confirmation'],
            'new_password_confirmation' => 'required_with:new_password',
            'permission' => 'array',
            'permission.*' => 'exists:permissions,name',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Nama wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Email harus berformat email!',
            'email.unique' => 'Email sudah terdaftar, silahkan gunakan email lain!',
            'new_password.required_with' => 'Password harus diisi!',
            'new_password.same' => 'Password harus sama dengan Konfirmasi Password!',
            'new_password.min' => 'Password harus minimal :min karakter!',
            'new_password.numbers' => 'Password harus mengandung angka!',
            'new_password.letters' => 'Password harus mengandung huruf!',
            'new_password_confirmation.required_with' => 'Konfirmasi Password harus diisi!',
            'permission.*.exists' => 'Permission tidak dikenal!',
        ];
    }
}
