<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StaffReportExportController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $days = (int) $request->query('periode', 30);
        if (!in_array($days, [7, 30, 90], true)) $days = 30;
        $from = now('Asia/Jakarta')->subDays($days - 1)->startOfDay();
        $to = now('Asia/Jakarta')->endOfDay();
        $bookings = Booking::with('package')->whereBetween('created_at', [$from, $to])->orderBy('created_at')->get();
        $filename = 'laporan-rimbarent-' . $days . 'hari-' . now('Asia/Jakarta')->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($bookings) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Booking', 'Nama Pemesan', 'Email', 'Telepon', 'Paket', 'Tanggal Mulai', 'Tanggal Selesai', 'Hari', 'Subtotal', 'Deposit', 'Proteksi', 'Total', 'Status Booking', 'Status Pembayaran', 'Dibuat']);
            foreach ($bookings as $booking) {
                fputcsv($out, [
                    $booking->code, $booking->contact_name, $booking->contact_email, $booking->contact_phone,
                    $booking->package->name ?? 'Item Custom', $booking->start_date->format('Y-m-d'),
                    $booking->end_date->format('Y-m-d'), $booking->days, $booking->subtotal, $booking->deposit,
                    $booking->protection_fee, $booking->total_price, $booking->status, $booking->payment_status,
                    $booking->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}