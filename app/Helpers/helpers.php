<?php

use Carbon\Carbon;

if (!function_exists('formatRupiah')) {
    function formatRupiah($amount): string
    {
        return 'Rp ' . number_format((int) $amount, 0, ',', '.');
    }
}

if (!function_exists('formatTanggalID')) {
    function formatTanggalID($date): string
    {
        if (!$date) return '-';
        $c = $date instanceof Carbon ? $date : Carbon::parse($date, 'Asia/Jakarta');
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        return $c->day . ' ' . $months[$c->month] . ' ' . $c->year;
    }
}

if (!function_exists('formatTanggalWaktuID')) {
    function formatTanggalWaktuID($date): string
    {
        if (!$date) return '-';
        $c = $date instanceof Carbon ? $date : Carbon::parse($date, 'Asia/Jakarta');
        return formatTanggalID($c) . ' ' . $c->format('H:i') . ' WIB';
    }
}

if (!function_exists('statusBadgeInfo')) {
    function statusBadgeInfo(string $status): array
    {
        return match ($status) {
            'PENDING_PAYMENT' => [
                'bg' => 'bg-amber-100 text-amber-800 border-amber-300',
                'label' => 'Menunggu Pembayaran',
                'icon' => 'clock',
            ],
            'CONFIRMED' => [
                'bg' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'label' => 'Dikonfirmasi (Siap Diambil)',
                'icon' => 'check-circle',
            ],
            'PICKED_UP' => [
                'bg' => 'bg-blue-100 text-blue-800 border-blue-300',
                'label' => 'Alat Sedang Disewa',
                'icon' => 'package-check',
            ],
            'RETURNED' => [
                'bg' => 'bg-purple-100 text-purple-800 border-purple-300',
                'label' => 'Menunggu Inspeksi',
                'icon' => 'search',
            ],
            'COMPLETED' => [
                'bg' => 'bg-forest-100 text-forest-800 border-forest-300',
                'label' => 'Selesai',
                'icon' => 'shield-check',
            ],
            'CANCELLED' => [
                'bg' => 'bg-red-100 text-red-800 border-red-300',
                'label' => 'Dibatalkan',
                'icon' => 'x-circle',
            ],
            'EXPIRED' => [
                'bg' => 'bg-gray-100 text-gray-700 border-gray-300',
                'label' => 'Kedaluwarsa',
                'icon' => 'alert-triangle',
            ],
            default => [
                'bg' => 'bg-gray-100 text-gray-700 border-gray-300',
                'label' => $status,
                'icon' => 'info',
            ],
        };
    }
}
