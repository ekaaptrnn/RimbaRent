<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Services\CatalogService;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /** Pilihan urutan katalog: value => label */
    public const SORT_OPTIONS = [
        'rekomendasi' => 'Rekomendasi',
        'termurah' => 'Harga termurah',
        'termahal' => 'Harga termahal',
        'nama' => 'Nama A-Z',
    ];

    public function __construct(protected CatalogService $catalogService)
    {
    }

    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategory = $request->query('kategori');
        $selectedCategory = is_string($selectedCategory) ? $selectedCategory : null;
        $search = $request->query('cari');
        $search = is_string($search) ? trim($search) : '';
        $sort = $request->query('urut');
        $sort = is_string($sort) && array_key_exists($sort, self::SORT_OPTIONS) ? $sort : 'rekomendasi';
        $onlyAvailable = $request->boolean('tersedia');

        // Rentang tanggal opsional, dikirim dari katalog atau dari form "Cari Unit Tersedia" di beranda
        $range = $this->catalogService->parseDateRange(
            $request->query('tanggal_mulai'),
            $request->query('tanggal_selesai')
        );

        $query = Equipment::where('is_active', true)->with('category');

        if (!empty($selectedCategory)) {
            $query->where('category_id', $selectedCategory);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Hitung ketersediaan per alat untuk tanggal yang dipilih (rumus overlap StockService)
        $availability = [];
        if ($range['active']) {
            $candidates = (clone $query)->get();
            $availability = $this->catalogService->availabilityMap($candidates, $range['start'], $range['end']);

            if ($onlyAvailable) {
                $availableIds = array_keys(array_filter($availability, fn ($row) => $row['available'] > 0));
                $query->whereIn('id', $availableIds);
            }
        }

        if ($sort === 'termurah') {
            $query->orderBy('daily_rate')->orderBy('name');
        } elseif ($sort === 'termahal') {
            $query->orderByDesc('daily_rate')->orderBy('name');
        } elseif ($sort === 'nama') {
            $query->orderBy('name');
        } else {
            $query->orderBy('category_id')->orderBy('name');
        }

        $equipments = $query->paginate(12)->withQueryString();
        $sortOptions = self::SORT_OPTIONS;

        return view('public.catalog.index', compact(
            'equipments',
            'categories',
            'selectedCategory',
            'search',
            'sort',
            'sortOptions',
            'onlyAvailable',
            'range',
            'availability'
        ));
    }

    public function show(Request $request, string $id)
    {
        $equipment = Equipment::with('category')->where('is_active', true)->findOrFail($id);

        $related = Equipment::where('is_active', true)
            ->where('category_id', $equipment->category_id)
            ->where('id', '!=', $equipment->id)
            ->orderBy('name')
            ->take(4)
            ->get();

        // Paket yang memuat alat ini (untuk saran "lebih hemat pakai paket")
        $packages = Package::where('is_active', true)
            ->whereHas('items', fn ($q) => $q->where('equipment_id', $equipment->id))
            ->with(['items' => fn ($q) => $q->where('equipment_id', $equipment->id)])
            ->get();

        $calendar = $this->catalogService->monthlyCalendar(
            $equipment,
            $this->catalogService->parseMonth($request->query('bulan'))
        );

        $range = $this->catalogService->parseDateRange(
            $request->query('tanggal_mulai'),
            $request->query('tanggal_selesai')
        );
        $rangeStock = $range['active']
            ? $this->catalogService->rangeAvailability($equipment, $range['start'], $range['end'])
            : null;

        return view('public.catalog.show', compact('equipment', 'related', 'packages', 'calendar', 'range', 'rangeStock'));
    }

    /**
     * Endpoint JSON untuk kalender "live" di halaman detail alat.
     * - ?bulan=YYYY-MM                       -> HTML kalender bulan tersebut
     * - ?tanggal_mulai=...&tanggal_selesai=... -> sisa unit untuk rentang sewa tersebut
     */
    public function availability(Request $request, string $id)
    {
        $equipment = Equipment::where('is_active', true)->findOrFail($id);

        if ($request->filled('tanggal_mulai') || $request->filled('tanggal_selesai')) {
            $range = $this->catalogService->parseDateRange(
                $request->query('tanggal_mulai'),
                $request->query('tanggal_selesai')
            );

            if (!$range['active']) {
                return response()->json(['message' => $range['error'] ?? 'Rentang tanggal tidak valid.'], 422);
            }

            $stock = $this->catalogService->rangeAvailability($equipment, $range['start'], $range['end']);

            return response()->json([
                'start_date' => $range['start']->toDateString(),
                'end_date' => $range['end']->toDateString(),
                'start_label' => formatTanggalID($range['start']),
                'end_label' => formatTanggalID($range['end']),
                'days' => $range['days'],
                'available' => $stock['available'],
                'total' => $stock['total'],
                'level' => $stock['level'],
                'estimated_rent' => $equipment->daily_rate * $range['days'],
                'deposit' => $equipment->deposit,
                'reservation_url' => route('reservation.index', [
                    'equipment' => $equipment->id,
                    'mulai' => $range['start']->toDateString(),
                    'selesai' => $range['end']->toDateString(),
                ]),
            ]);
        }

        $calendar = $this->catalogService->monthlyCalendar(
            $equipment,
            $this->catalogService->parseMonth($request->query('bulan'))
        );

        return response()->json([
            'month' => $calendar['month'],
            'label' => $calendar['label'],
            'html' => view('public.catalog._calendar', compact('equipment', 'calendar'))->render(),
        ]);
    }
}
