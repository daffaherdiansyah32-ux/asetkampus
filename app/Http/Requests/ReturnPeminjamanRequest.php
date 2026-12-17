<?php

namespace App\Http\Requests;

use App\Models\Peminjaman;

class ReturnPeminjamanRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $peminjaman = $this->route('peminjaman');

        return $user !== null
            && $peminjaman instanceof Peminjaman
            && ($user->isAdmin() || $peminjaman->peminjam_id === $user->id);
    }

    public function rules(): array
    {
        return [
            'kondisi' => ['required', 'in:baik,rusak,perlu_perawatan'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'kondisi.required' => 'Kondisi aset saat dikembalikan wajib dipilih.',
            'kondisi.in' => 'Kondisi aset yang dipilih tidak valid.',
            'deskripsi.max' => 'Deskripsi maksimal :max karakter.',
        ];
    }
}
