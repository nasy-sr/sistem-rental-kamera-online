<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// KF01.a, KF01.b, KN12, KN15
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'password' => ['required', 'string', 'min:6', 'regex:/[a-zA-Z]/', 'regex:/[0-9]/', 'confirmed'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email ini sudah terdaftar. Satu email hanya untuk satu akun.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.regex' => 'Password harus kombinasi huruf dan angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}
