<?php

namespace App\Http\Requests;

class ApiApprovalRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan_admin' => ['required_if:status,ditolak', 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status persetujuan wajib diisi.',
            'status.in' => 'Status hanya boleh disetujui atau ditolak.',
            'catatan_admin.required_if' => 'Alasan penolakan wajib diisi.',
            'catatan_admin.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ];
    }
}
