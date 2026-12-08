<?php

namespace App\Http\Requests;

use App\Services\CatalogService;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi form reservasi (/reservasi).
 *
 * Form mengirim SEMUA alat (qty 0 untuk yang tidak dipilih) dan radio paket yang tersembunyi.
 * Karena itu input dirapikan dulu sesuai "rental_type" sebelum divalidasi:
 * - individual : package_id dibuang, alat dengan qty 0 dibuang.
 * - package    : daftar alat satuan dibuang.
 */
class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $type = $this->input('rental_type');
        if (!in_array($type, ['individual', 'package'], true)) {
            $type = $this->filled('package_id') && count($this->selectedItems()) === 0 ? 'package' : 'individual';
        }

        $data = [
            'rental_type' => $type,
            'protection' => $this->boolean('protection'),
        ];

        if (is_string($this->input('contact_name'))) {
            $data['contact_name'] = trim($this->input('contact_name'));
        }
        if (is_string($this->input('contact_email'))) {
            $data['contact_email'] = strtolower(trim($this->input('contact_email')));
        }
        if (is_string($this->input('contact_phone'))) {
            // "0812-3456 7890" -> "081234567890"
            $data['contact_phone'] = preg_replace('/[\s\-\.\(\)]/', '', $this->input('contact_phone'));
        }

        if ($type === 'package') {
            $data['items'] = [];
        } else {
            $data['package_id'] = null;
            $data['package_qty'] = null;
            $data['items'] = $this->selectedItems();
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();

        return [
            'rental_type' => ['required', Rule::in(['individual', 'package'])],
            'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:' . $today],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'contact_name' => ['required', 'string', 'min:2', 'max:100'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'regex:/^\+?[0-9]{10,15}$/'],
            'protection' => ['boolean'],

            'package_id' => ['nullable', 'required_if:rental_type,package', 'string', Rule::exists('packages', 'id')->where('is_active', true)],
            'package_qty' => ['nullable', 'required_if:rental_type,package', 'integer', 'min:1', 'max:5'],

            'items' => ['array', 'required_if:rental_type,individual'],
            'items.*.equipment_id' => ['required', 'string', 'distinct', Rule::exists('equipment', 'id')->where('is_active', true)],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    /** Aturan tambahan: durasi sewa maksimal 14 hari (inklusif). */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->hasAny(['start_date', 'end_date'])) {
                return;
            }

            $start = Carbon::createFromFormat('Y-m-d', $this->input('start_date'), 'Asia/Jakarta')->startOfDay();
            $end = Carbon::createFromFormat('Y-m-d', $this->input('end_date'), 'Asia/Jakarta')->startOfDay();
            $days = (int) round($start->diffInDays($end, false)) + 1;

            if ($days > CatalogService::MAX_RENTAL_DAYS) {
                $validator->errors()->add('end_date', 'Maksimal durasi sewa adalah ' . CatalogService::MAX_RENTAL_DAYS . ' hari.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'date_format' => 'Format :attribute harus YYYY-MM-DD.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa tidak boleh di masa lalu.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'contact_name.min' => 'Nama lengkap minimal 2 karakter.',
            'contact_phone.regex' => 'Nomor HP hanya boleh berisi angka (10-15 digit), contoh 081234567890.',
            'package_id.required_if' => 'Pilih salah satu paket camping.',
            'package_id.exists' => 'Paket yang dipilih sedang tidak tersedia.',
            'package_qty.required_if' => 'Isi jumlah paket.',
            'package_qty.min' => 'Jumlah paket minimal 1.',
            'package_qty.max' => 'Jumlah paket maksimal 5.',
            'items.required_if' => 'Pilih minimal satu alat dengan jumlah lebih dari 0.',
            'items.*.equipment_id.exists' => 'Ada alat yang sedang tidak tersedia untuk disewa.',
            'items.*.equipment_id.distinct' => 'Alat yang sama tidak boleh dipilih dua kali.',
            'items.*.qty.integer' => 'Jumlah alat harus berupa angka.',
            'items.*.qty.min' => 'Jumlah alat minimal 1 unit.',
            'items.*.qty.max' => 'Jumlah per alat maksimal 20 unit.',
        ];
    }

    public function attributes(): array
    {
        return [
            'rental_type' => 'tipe penyewaan',
            'start_date' => 'tanggal mulai',
            'end_date' => 'tanggal selesai',
            'contact_name' => 'nama lengkap',
            'contact_email' => 'email',
            'contact_phone' => 'nomor HP',
            'package_id' => 'paket',
            'package_qty' => 'jumlah paket',
            'items.*.equipment_id' => 'alat',
            'items.*.qty' => 'jumlah alat',
        ];
    }

    /**
     * Data bersih yang siap dikirim ke BookingService::createBooking().
     */
    public function bookingPayload(): array
    {
        $data = $this->validated();

        $payload = [
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'contact_name' => $data['contact_name'],
            'contact_email' => $data['contact_email'],
            'contact_phone' => $data['contact_phone'],
            'protection' => (bool) ($data['protection'] ?? false),
        ];

        if ($data['rental_type'] === 'package') {
            $payload['package_id'] = $data['package_id'];
            $payload['package_qty'] = (int) $data['package_qty'];
        } else {
            $payload['items'] = array_map(fn ($item) => [
                'equipment_id' => $item['equipment_id'],
                'qty' => (int) $item['qty'],
            ], $data['items']);
        }

        return $payload;
    }

    /**
     * Ambil alat yang benar-benar dipilih (qty bukan kosong/0).
     * Nilai aneh (minus, huruf) tetap diteruskan supaya validator menampilkan pesan error.
     */
    private function selectedItems(): array
    {
        $items = $this->input('items');
        if (!is_array($items)) {
            return [];
        }

        $selected = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $qty = $item['qty'] ?? null;
            if ($qty === null || $qty === '' || (is_numeric($qty) && (int) $qty === 0)) {
                continue;
            }

            $selected[] = [
                'equipment_id' => $item['equipment_id'] ?? null,
                'qty' => $qty,
            ];
        }

        return $selected;
    }
}
