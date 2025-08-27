<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiswaRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'wali_id' => 'nullable',
            'nama' => 'required',
            'biaya_id' => 'required|exists:biayas,id',
            'nisn' => 'required|unique:siswas,nisn, ' . $this->siswa,
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'nama_kelas' => 'required',
            'kelas' => 'required',
            'angkatan' => 'required',
            'foto' => 'nullable|max:2000|mimes:jpg,jpeg,png',
        ];
    }
}
