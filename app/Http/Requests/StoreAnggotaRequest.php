<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAnggotaRequest extends FormRequest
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
        return [
            'kode_anggota' => 'required|string|max:20|unique:anggota,kode_anggota',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:anggota,email',
            'telepon' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'pekerjaan' => 'nullable|string',
            'tanggal_daftar' => 'required|date',
            'status' => 'required',
        ];
    }
}
