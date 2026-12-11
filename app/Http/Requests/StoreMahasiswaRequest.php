<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMahasiswaRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna diizinkan melakukan request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi input untuk pembuatan data mahasiswa.
     *
     * @return array<string, array<int, ValidationRule|string>|string>
     */
    public function rules(): array
    {
        return [
            'nim' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9-]+$/', 'unique:mahasiswa,nim'],
            'nama' => ['required', 'string', 'min:2', 'max:100'],
            'jurusan' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:mahasiswa,email'],
        ];
    }

    /**
     * Pesan kesalahan validasi kustom.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nim.regex' => 'NIM hanya boleh berisi huruf, angka, dan tanda hubung.',
            'nama.required' => 'Nama mahasiswa wajib diisi.',
            'nama.min' => 'Nama minimal 2 karakter.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'jurusan.min' => 'Jurusan minimal 2 karakter.',
            'jurusan.max' => 'Jurusan maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'email.max' => 'Email maksimal 100 karakter.',
        ];
    }
}
