<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBiayaRequest extends FormRequest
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
            'nama' => 'required',
            'jumlah' => 'required|numeric',
            'parent_id' => 'nullable|exists:biayas,id',
        ];
    }

    /**
     * Custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama biaya wajib diisi.',
            'jumlah.required' => 'Jumlah biaya wajib diisi.',
            'jumlah.numeric' => 'Jumlah biaya harus berupa angka.',
            'jumlah.min' => 'Jumlah biaya tidak boleh kurang dari 0.',
            'parent_id.exists' => 'Parent ID tidak ditemukan di database.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'jumlah' => str_replace('.', '', $this->jumlah),
        ]);
    }
}
