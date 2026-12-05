<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Validasi form Cek Booking publik (/cek-booking).
 *
 * Format kode resmi : RR-YYMMDD-XXXX (YYMMDD = tanggal mulai sewa, XXXX = 4 huruf/angka acak)
 * Kode data demo     : RR-DEMO-001 s/d RR-DEMO-007 (dari seeder) tetap diterima.
 */
class CheckBookingRequest extends FormRequest
{
    public const CODE_PATTERN = '/^RR-(\d{6}-[A-Z0-9]{4}|DEMO-\d{3})$/';

    public function authorize(): bool
    {
        return true;
    }

    /** " rr-261205-ab12 " -> "RR-261205-AB12" */
    public static function normalizeCode(string $code): string
    {
        return strtoupper(preg_replace('/\s+/', '', $code) ?? '');
    }

    protected function prepareForValidation(): void
    {
        $code = $this->input('code');
        $contact = $this->input('contact');

        $this->merge([
            'code' => is_string($code) ? self::normalizeCode($code) : $code,
            'contact' => is_string($contact) ? trim($contact) : $contact,
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', 'regex:' . self::CODE_PATTERN],
            'contact' => ['required', 'string', 'min:5', 'max:150'],
        ];
    }

    /** Bagian YYMMDD harus berupa tanggal kalender yang valid (misal 261332 ditolak). */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->has('code')) {
                return;
            }

            if (preg_match('/^RR-(\d{2})(\d{2})(\d{2})-/', (string) $this->input('code'), $match)
                && !checkdate((int) $match[2], (int) $match[3], 2000 + (int) $match[1])) {
                $validator->errors()->add('code', 'Tanggal pada kode booking tidak valid.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode booking wajib diisi.',
            'code.regex' => 'Format kode booking tidak valid. Contoh yang benar: RR-261205-AB12.',
            'code.max' => 'Format kode booking tidak valid. Contoh yang benar: RR-261205-AB12.',
            'contact.required' => 'Email atau nomor HP pemesan wajib diisi.',
            'contact.min' => 'Email atau nomor HP terlalu pendek.',
            'contact.max' => 'Email atau nomor HP terlalu panjang.',
        ];
    }
}
