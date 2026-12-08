@extends('layouts.staff')

@section('title', 'Laporan & Analitik Operasional - RimbaRent Staff')
@section('page_title', 'Laporan & Analitik Operasional')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header & Period Filter -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6">
        <div>
            <h2 class="text-base font-extrabold text-gray-900">Statistik Penyewaan & Utilitas Alat</h2>
            <p class="text-xs text-gray-500">Analisis tren reservasi harian, rasio pembatalan sewa, dan tingkat okupansi peralatan outdoor.</p>
        </div>

        <!-- Period Toggle Pill -->
        <div class="flex items-center gap-1 bg-gray-100 p-1 rounded-2xl border border-gray-200 self-start sm:self-auto">
            <a href="{{ route('staff.reports.index', ['periode' => 7]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $days === 7 ? 'bg-forest-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                7 Hari
            </a>
            <a href="{{ route('staff.reports.index', ['periode' => 30]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $days === 30 ? 'bg-forest-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                30 Hari
            </a>
            <a href="{{ route('staff.reports.index', ['periode' => 90]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $days === 90 ? 'bg-forest-600 text-white shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                90 Hari
            </a>
        </div>
    </div>

    <div class="flex justify-end"><a href="{{ route('staff.reports.export', ['periode' => $days]) }}" class="inline-flex px-4 py-2 rounded-xl bg-forest-700 text-white text-xs font-bold">Unduh Laporan Excel (CSV)</a></div>

    <!-- Charts Row 1: Line Chart & Doughnut Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Daily Rentals Trend (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-gray-900">Tren Pemesanan Sewa Per Hari</h3>
                    <p class="text-[11px] text-gray-500">Jumlah booking baru dibuat dalam periode {{ $days }} hari terakhir</p>
                </div>
                <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-forest-50 text-forest-700 border border-forest-200">
                    Total: {{ collect($reportData['rentals_per_day'])->sum('count') }} Transaksi
                </span>
            </div>

            <div class="h-64 relative">
                <canvas id="rentalsChart"></canvas>
            </div>
        </div>

        <!-- Status Distribution Doughnut (1 col) -->
        <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 space-y-4">
            <div>
                <h3 class="text-sm font-extrabold text-gray-900">Distribusi Status Transaksi</h3>
                <p class="text-[11px] text-gray-500">Rasio selesai vs dibatalkan vs berjalan</p>
            </div>

            <div class="h-52 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>

            <div class="space-y-2 pt-2 border-t border-gray-100">
                @foreach($reportData['status_distribution'] as $st)
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full" style="background-color: {{ $st['color'] }}"></span>
                            <span class="text-gray-700 font-medium">{{ $st['name'] }}</span>
                        </div>
                        <span class="font-extrabold text-gray-900">{{ $st['value'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Charts Row 2: Equipment Utilization Rate Ranking -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold text-gray-900">Tingkat Okupansi / Utilisasi Alat Outdoor</h3>
                <p class="text-xs text-gray-500">Dihitung dari rasio hari sewa terpakai terhadap kapasitas total stok fisik dalam {{ $days }} hari.</p>
            </div>
            <div class="text-[11px] text-gray-400 font-mono">
                Rumus: (Unit-Hari Tersewa / [Total Stok × {{ $days }} Hari]) × 100%
            </div>
        </div>

        <div class="space-y-4">
            @forelse($reportData['equipment_utilization'] as $util)
                <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-gray-50 transition space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-forest-100 text-forest-800 text-[10px] font-bold flex items-center justify-center">
                                {{ $loop->iteration }}
                            </span>
                            <h4 class="text-xs sm:text-sm font-extrabold text-gray-900">{{ $util['equipment_name'] }}</h4>
                        </div>
                        <div class="flex items-center gap-4 text-xs">
                            <span class="text-gray-500">Stok: <strong class="text-gray-800">{{ $util['total_stock'] }} unit</strong></span>
                            <span class="text-gray-500">Tersewa: <strong class="text-gray-800">{{ $util['unit_days_rented'] }} unit-hari</strong></span>
                            <span class="font-extrabold text-sm {{ $util['utilization_rate'] >= 60 ? 'text-forest-700' : ($util['utilization_rate'] >= 30 ? 'text-amber-600' : 'text-gray-500') }}">
                                {{ $util['utilization_rate'] }}%
                            </span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                        <div class="h-2.5 rounded-full transition-all duration-500 {{ $util['utilization_rate'] >= 60 ? 'bg-forest-600' : ($util['utilization_rate'] >= 30 ? 'bg-rimbaAccent-500' : 'bg-gray-400') }}"
                             style="width: {{ max(4, $util['utilization_rate']) }}%"></div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-400 text-xs">
                    Tidak ada data alat aktif untuk ditampilkan.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Line Chart: Rentals Per Day
        const rentalsData = @json($reportData['rentals_per_day']);
        const ctxRentals = document.getElementById('rentalsChart').getContext('2d');
        
        new Chart(ctxRentals, {
            type: 'line',
            data: {
                labels: rentalsData.map(d => d.label),
                datasets: [{
                    label: 'Jumlah Booking',
                    data: rentalsData.map(d => d.count),
                    borderColor: '#2F5D3A',
                    backgroundColor: 'rgba(47, 93, 58, 0.1)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#2F5D3A',
                    pointRadius: rentalsData.length > 30 ? 1 : 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' Transaksi';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 10 } },
                        grid: { color: '#F3F4F6' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });

        // 2. Doughnut Chart: Status Distribution
        const statusData = @json($reportData['status_distribution']);
        const ctxStatus = document.getElementById('statusChart').getContext('2d');

        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: statusData.map(s => s.name),
                datasets: [{
                    data: statusData.map(s => s.value),
                    backgroundColor: statusData.map(s => s.color),
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endsection
