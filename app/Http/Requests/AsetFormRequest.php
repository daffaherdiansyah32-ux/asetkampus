<?php

namespace App\Http\Requests;

use App\Models\Aset;
use Illuminate\Validation\Rule;

class AsetFormRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $kodeAset = Rule::unique('aset', 'kode_aset');
        $aset = $this->route('aset');

        if ($aset instanceof Aset) {
            $kodeAset->ignore($aset->getKey());
        }

        return [
            'kode_aset' => ['required', 'string', 'max:50', $kodeAset],
            'nama_aset' => ['required', 'string', 'max:150'],
            'kategori_aset_id' => ['required', 'integer', 'exists:kategori_aset,id'],
            'lokasi_id' => ['nullable', 'integer', 'exists:lokasi,id'],
            'merk' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'kondisi' => ['required', Rule::in(['baik', 'rusak', 'perlu_perawatan'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_aset.required' => 'Kode aset wajib diisi.',
            'kode_aset.unique' => 'Kode aset sudah digunakan.',
            'kode_aset.max' => 'Kode aset maksimal :max karakter.',
            'nama_aset.required' => 'Nama aset wajib diisi.',
            'nama_aset.max' => 'Nama aset maksimal :max karakter.',
            'kategori_aset_id.required' => 'Kategori aset wajib dipilih.',
            'kategori_aset_id.exists' => 'Kategori yang dipilih tidak valid.',
            'lokasi_id.exists' => 'Lokasi yang dipilih tidak valid.',
            'merk.max' => 'Merk maksimal :max karakter.',
            'deskripsi.max' => 'Deskripsi maksimal :max karakter.',
            'kondisi.required' => 'Kondisi aset wajib dipilih.',
            'kondisi.in' => 'Kondisi aset yang dipilih tidak valid.',
            'foto.image' => 'Foto harus berupa gambar yang valid.',
            'foto.mimes' => 'Foto hanya boleh berformat JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kode_aset' => 'kode aset',
            'nama_aset' => 'nama aset',
            'kategori_aset_id' => 'kategori',
            'lokasi_id' => 'lokasi',
            'merk' => 'merk',
            'deskripsi' => 'deskripsi',
            'kondisi' => 'kondisi',
            'foto' => 'foto aset',
        ];
    }
}
