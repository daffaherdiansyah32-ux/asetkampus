<?php

namespace App\Http\Requests;

use App\Models\KategoriAset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriAsetFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $nama = Rule::unique('kategori_aset', 'nama');
        $kategori = $this->route('kategori');

        if ($kategori instanceof KategoriAset) {
            $nama->ignore($kategori->getKey());
        }

        return [
            'nama' => ['required', 'string', 'max:100', $nama],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
            'nama.max' => 'Nama kategori maksimal :max karakter.',
            'deskripsi.max' => 'Deskripsi maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama kategori',
            'deskripsi' => 'deskripsi',
        ];
    }
}
