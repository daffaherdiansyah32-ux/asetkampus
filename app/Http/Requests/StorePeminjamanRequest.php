<?php

namespace App\Http\Requests;


class StorePeminjamanRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPeminjam() ?? false;
    }

    public function rules(): array
    {
        return [
            'aset_id' => ['required', 'integer', 'exists:aset,id'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'tujuan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'aset_id.required' => 'Aset wajib dipilih.',
            'aset_id.integer' => 'Pilihan aset tidak valid.',
            'aset_id.exists' => 'Aset yang dipilih tidak ditemukan.',
            'tanggal_pinjam.required' => 'Tanggal peminjaman wajib diisi.',
            'tanggal_pinjam.date' => 'Tanggal peminjaman tidak valid.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal peminjaman tidak boleh sebelum hari ini.',
            'tanggal_rencana_kembali.required' => 'Tanggal rencana pengembalian wajib diisi.',
            'tanggal_rencana_kembali.date' => 'Tanggal rencana pengembalian tidak valid.',
            'tanggal_rencana_kembali.after_or_equal' => 'Tanggal pengembalian harus sama atau setelah tanggal peminjaman.',
            'tujuan.max' => 'Tujuan peminjaman maksimal :max karakter.',
        ];
    }
}
