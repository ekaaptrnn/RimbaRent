<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\Booking;
use App\Services\BookingAccessService;
use App\Services\BookingService;
use App\Services\CatalogService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    protected BookingService $bookingService;
    protected StockService $stockService;
    protected CatalogService $catalogService;
    protected BookingAccessService $bookingAccess;

    public function __construct(
        BookingService $bookingService,
        StockService $stockService,
        CatalogService $catalogService,
        BookingAccessService $bookingAccess
    ) {
        $this->bookingService = $bookingService;
        $this->stockService = $stockService;
        $this->catalogService = $catalogService;
        $this->bookingAccess = $bookingAccess;
    }

    public function index(Request $request)
    {
        $equipments = Equipment::where('is_active', true)->with('category')->orderBy('category_id')->orderBy('name')->get();
        $packages = Package::where('is_active', true)->with('items.equipment')->orderBy('daily_rate')->get();
        $categories = $equipments->pluck('category')->filter()->unique('id')->values();

        $selectedEquipmentId = is_string($request->query('equipment')) ? $request->query('equipment') : null;
        $selectedPackageId = is_string($request->query('package')) ? $request->query('package') : null;

        // Tanggal awal: dari katalog (?mulai=&selesai=) atau default besok s/d 3 hari
        $range = $this->catalogService->parseDateRange($request->query('mulai'), $request->query('selesai'));
        $defaultStart = $range['active'] ? $range['start']->toDateString() : Carbon::tomorrow('Asia/Jakarta')->toDateString();
        $defaultEnd = $range['active'] ? $range['end']->toDateString() : Carbon::tomorrow('Asia/Jakarta')->addDays(2)->toDateString();

        $user = Auth::user();

        return view('public.reservation.index', compact(
            'equipments',
            'packages',
            'categories',
            'selectedEquipmentId',
            'selectedPackageId',
            'defaultStart',
            'defaultEnd',
            'user'
        ));
    }

    /**
     * JSON: sisa unit semua alat untuk rentang tanggal tertentu (badge "Tersedia X" di form).
     */
    public function availability(Request $request)
    {
        $range = $this->catalogService->parseDateRange($request->query('mulai'), $request->query('selesai'));
        if (!$range['active']) {
            return response()->json(['message' => $range['error'] ?? 'Pilih tanggal sewa terlebih dahulu.'], 422);
        }

        $equipments = Equipment::where('is_active', true)->get();

        return response()->json([
            'start_date' => $range['start']->toDateString(),
            'end_date' => $range['end']->toDateString(),
            'days' => $range['days'],
            'items' => $this->catalogService->availabilityMap($equipments, $range['start'], $range['end']),
        ]);
    }

    /**
     * JSON: hitung harga live + cek stok untuk pilihan saat ini (tanpa menyimpan apa pun).
     */
    public function quote(Request $request)
    {
        $type = $request->input('rental_type') === 'package' ? 'package' : 'individual';

        $data = [
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'protection' => $request->boolean('protection'),
        ];

        if ($type === 'package') {
            $data['package_id'] = is_string($request->input('package_id')) ? $request->input('package_id') : null;
            $data['package_qty'] = min(5, max(1, (int) $request->input('package_qty', 1)));
        } else {
            $data['items'] = $this->cleanQuoteItems($request->input('items'));
        }

        $range = $this->catalogService->parseDateRange($data['start_date'], $data['end_date']);
        if (!$range['active']) {
            return response()->json([
                'is_valid' => false,
                'message' => $range['error'] ?? 'Pilih tanggal sewa terlebih dahulu.',
            ], 422);
        }

        if (($type === 'package' && empty($data['package_id'])) || ($type === 'individual' && empty($data['items']))) {
            return response()->json([
                'is_valid' => false,
                'message' => $type === 'package' ? 'Pilih salah satu paket camping.' : 'Pilih minimal satu alat (isi jumlahnya).',
            ], 422);
        }

        try {
            $quote = $this->bookingService->quoteBooking($data);
            $requestedUnits = $type === 'package'
                ? $this->stockService->expandPackageToItems($data['package_id'], $data['package_qty'])
                : $data['items'];
        } catch (\Exception $e) {
            return response()->json(['is_valid' => false, 'message' => $e->getMessage()], 422);
        }

        // Cek stok setiap alat dengan rumus yang sama seperti saat booking disimpan
        $availability = [];
        foreach ($requestedUnits as $unit) {
            $stock = $this->stockService->getAvailableStock(
                $unit['equipment_id'],
                $range['start']->toDateString(),
                $range['end']->toDateString()
            );
            $availability[] = [
                'equipment_id' => $unit['equipment_id'],
                'name' => $stock['equipment_name'],
                'requested' => (int) $unit['qty'],
                'available' => $stock['available'],
                'ok' => $stock['available'] >= (int) $unit['qty'],
            ];
        }

        $shortages = array_values(array_filter($availability, fn ($row) => !$row['ok']));

        $quote['availability'] = $availability;
        $quote['is_valid'] = count($shortages) === 0;
        $quote['message'] = count($shortages) === 0
            ? null
            : 'Stok tidak mencukupi: ' . implode(', ', array_map(
                fn ($row) => "{$row['name']} (butuh {$row['requested']}, sisa {$row['available']})",
                $shortages
            )) . '. Ubah tanggal atau jumlah.';

        return response()->json($quote);
    }

    public function store(StoreReservationRequest $request)
    {
        try {
            $booking = $this->bookingService->createBooking($request->bookingPayload(), Auth::id());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Browser pembuat booking boleh langsung membuka halaman bayar & kartu serah terima
        $this->bookingAccess->remember($booking->code);

        return redirect()->route('reservation.success', ['code' => $booking->code])
            ->with('success', 'Reservasi berhasil dibuat! Selesaikan pembayaran simulasi sebelum batas waktu.');
    }

    public function success(string $code)
    {
        $booking = Booking::with(['items.equipment', 'package'])->where('code', $code)->firstOrFail();

        if (!$this->bookingAccess->canView($booking)) {
            return redirect()->route('check-booking.index', ['code' => $booking->code])
                ->with('error', 'Masukkan email atau nomor HP pemesan untuk membuka booking ini.');
        }

        return view('public.reservation.success', compact('booking'));
    }

    public function payDummy(string $code)
    {
        try {
            $booking = $this->bookingService->payBookingDummy($code);
            return back()->with('success', 'Pembayaran simulasi berhasil! Reservasi sewa Anda kini berstatus CONFIRMED (Dikonfirmasi).');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Rapikan daftar alat dari request JSON: buang qty <= 0 dan gabungkan alat yang sama.
     *
     * @return array<int, array{equipment_id: string, qty: int}>
     */
    private function cleanQuoteItems(mixed $items): array
    {
        if (!is_array($items)) {
            return [];
        }

        $merged = [];
        foreach ($items as $item) {
            if (!is_array($item) || !is_string($item['equipment_id'] ?? null)) {
                continue;
            }
            $qty = (int) ($item['qty'] ?? 0);
            if ($qty <= 0) {
                continue;
            }
            $merged[$item['equipment_id']] = min(99, ($merged[$item['equipment_id']] ?? 0) + $qty);
        }

        $result = [];
        foreach ($merged as $equipmentId => $qty) {
            $result[] = ['equipment_id' => (string) $equipmentId, 'qty' => $qty];
        }

        return $result;
    }
}
