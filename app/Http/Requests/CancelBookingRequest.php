<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form pengajuan pembatalan di /profil/booking/{code}.
 */
class CancelBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Spasi berlebih dirapikan dulu, supaya "a          b" tidak dihitung 10 karakter. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('reason'))) {
            $this->merge(['reason' => trim(preg_replace('/\s+/', ' ', $this->input('reason')) ?? '')]);
        }
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'min:10', 'max:500'],
            'agree' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Alasan pembatalan wajib diisi.',
            'reason.min' => 'Alasan pembatalan wajib diisi minimal 10 karakter.',
            'reason.max' => 'Alasan pembatalan maksimal 500 karakter.',
            'agree.accepted' => 'Centang pernyataan bahwa Anda sudah membaca estimasi pengembalian dana.',
        ];
    }
}
