<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Serah Terima {{ $booking->code }} - RimbaRent</title>
    {{-- Halaman ini sengaja tidak memakai CDN/font luar supaya tetap bisa dicetak tanpa internet --}}
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px 16px; background: #EDEAE2; color: #172B1E; font-family: "Segoe UI", Roboto, Arial, sans-serif; font-size: 12px; }
        .toolbar { max-width: 190mm; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 10px; border: 0; background: #2F5D3A; color: #fff; font-weight: 700; font-size: 13px; text-decoration: none; cursor: pointer; }
        .btn-light { background: #fff; color: #2F5D3A; border: 1px solid #BCD3BF; }
        .sheet { max-width: 190mm; margin: 0 auto; background: #fff; border: 2px solid #2F5D3A; border-radius: 14px; padding: 9mm; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; gap: 8mm; padding-bottom: 6mm; border-bottom: 2px dashed #BCD3BF; }
        .brand { font-size: 22px; font-weight: 800; letter-spacing: -0.3px; }
        .brand span { color: #E07A2F; }
        .tagline { font-size: 9px; letter-spacing: 2px; color: #2F5D3A; font-weight: 700; text-transform: uppercase; }
        .title { margin-top: 5mm; font-size: 11px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 1.5px; }
        .code { font-family: "Courier New", Consolas, monospace; font-size: 26px; font-weight: 800; letter-spacing: 1px; margin-top: 1mm; }
        .status { display: inline-block; margin-top: 2mm; padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 800; background: #DCE8DE; color: #18311E; }
        .qr { text-align: center; }
        .qr-frame { width: 44mm; height: 44mm; padding: 1.5mm; border: 2px solid #2F5D3A; border-radius: 8px; background: #fff; }
        .qr-frame svg { width: 100%; height: 100%; display: block; }
        .qr small { display: block; margin-top: 1.5mm; font-size: 8.5px; font-weight: 700; letter-spacing: 1px; color: #6B7280; }
        .grid { display: grid; grid-template-columns: 1.6fr 1fr 1fr 1fr; gap: 3mm; margin: 6mm 0; padding: 4mm; background: #FBF9F4; border: 1px solid #EDE4D4; border-radius: 10px; }
        .label { display: block; font-size: 9px; color: #6B7280; font-weight: 600; margin-bottom: 0.8mm; }
        .value { font-size: 12px; font-weight: 700; word-break: break-word; }
        h2 { font-size: 13px; margin: 0 0 3mm; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #D1D5DB; padding: 2.2mm 2.5mm; vertical-align: middle; }
        th { background: #F3F4F6; font-size: 9.5px; text-transform: uppercase; letter-spacing: 0.5px; text-align: left; }
        .center { text-align: center; }
        .right { text-align: right; }
        .box { display: inline-block; width: 5mm; height: 5mm; border: 1.5px solid #4B5563; border-radius: 1mm; }
        .condition { font-size: 9px; color: #4B5563; white-space: nowrap; }
        .condition .box { width: 3.5mm; height: 3.5mm; vertical-align: -0.6mm; margin: 0 0.8mm 0 2mm; }
        .summary { display: flex; justify-content: space-between; gap: 8mm; margin-top: 6mm; }
        .rules { flex: 1; font-size: 10px; line-height: 1.55; color: #374151; }
        .rules ol { margin: 0; padding-left: 4.5mm; }
        .money { width: 62mm; font-size: 11px; }
        .money div { display: flex; justify-content: space-between; padding: 0.8mm 0; }
        .money .total { border-top: 1.5px solid #172B1E; margin-top: 1mm; padding-top: 1.5mm; font-size: 13px; font-weight: 800; }
        .signatures { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8mm; margin-top: 9mm; text-align: center; font-size: 10.5px; }
        .sign-space { height: 17mm; border-bottom: 1px solid #4B5563; margin: 2mm 0 1.5mm; }
        .footer { margin-top: 7mm; padding-top: 3mm; border-top: 1px solid #E5E7EB; display: flex; justify-content: space-between; gap: 6mm; font-size: 8.5px; color: #6B7280; }
        @media (max-width: 640px) {
            .header, .summary { flex-direction: column; }
            .grid, .signatures { grid-template-columns: repeat(2, 1fr); }
            .money { width: 100%; }
        }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none; }
            /* Versi cetak dipadatkan agar muat 1 halaman A4 (sampai ±10 jenis alat) */
            .sheet { max-width: none; border-radius: 0; border-width: 1.5px; padding: 6mm; }
            .header { padding-bottom: 4mm; }
            .title { margin-top: 3mm; }
            .qr-frame { width: 36mm; height: 36mm; }
            .grid { margin: 4mm 0; padding: 3mm; gap: 2mm; }
            th, td { padding: 1.4mm 2mm; }
            .summary { margin-top: 4mm; }
            .signatures { margin-top: 5mm; }
            .sign-space { height: 13mm; }
            .footer { margin-top: 4mm; }
            thead { display: table-header-group; }
            tr, .summary, .signatures, .footer { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('check-booking.show', $booking->code) }}" class="btn btn-light">&larr; Kembali ke status booking</a>
        <button type="button" class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <div class="brand">Rimba<span>Rent</span></div>
                <div class="tagline">Outfitter &amp; Expedition Gear</div>
                <div class="title">Kartu Serah Terima Alat</div>
                <div class="code">{{ $booking->code }}</div>
                <span class="status">{{ statusBadgeInfo($booking->status)['label'] }}</span>
            </div>
            <div class="qr">
                <div class="qr-frame">{!! $qrSvg !!}</div>
                <small>DIPINDAI OLEH PETUGAS OUTLET</small>
            </div>
        </div>

        <div class="grid">
            <div><span class="label">Nama Penyewa</span><span class="value">{{ $booking->contact_name }}</span></div>
            <div><span class="label">No. WhatsApp</span><span class="value">{{ $booking->contact_phone }}</span></div>
            <div><span class="label">Tanggal Ambil</span><span class="value">{{ formatTanggalID($booking->start_date) }}</span></div>
            <div><span class="label">Tanggal Kembali</span><span class="value">{{ formatTanggalID($booking->end_date) }}</span></div>
            <div><span class="label">Email</span><span class="value">{{ $booking->contact_email }}</span></div>
            <div><span class="label">Durasi</span><span class="value">{{ $booking->days }} hari</span></div>
            <div><span class="label">Pembayaran</span><span class="value">{{ $booking->payment_status === 'PAID' ? 'LUNAS' : $booking->payment_status }}</span></div>
            <div><span class="label">Paket</span><span class="value">{{ $booking->package ? $booking->package->name . ' x' . $booking->package_qty : 'Alat satuan' }}</span></div>
        </div>

        <h2>Checklist Fisik Alat ({{ $booking->items->sum('qty') }} unit)</h2>
        <table>
            <thead>
                <tr>
                    <th class="center" style="width: 8mm;">No</th>
                    <th>Nama Perlengkapan</th>
                    <th class="center" style="width: 16mm;">Jumlah</th>
                    <th class="center" style="width: 18mm;">Diambil</th>
                    <th class="center" style="width: 18mm;">Kembali</th>
                    <th style="width: 50mm;">Kondisi saat kembali</th>
                </tr>
            </thead>
            <tbody>
                @foreach($booking->items as $item)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->equipment ? $item->equipment->name : 'Alat Camping' }}</strong></td>
                        <td class="center">{{ $item->qty }} unit</td>
                        <td class="center"><span class="box"></span></td>
                        <td class="center"><span class="box"></span></td>
                        <td class="condition"><span class="box"></span>Baik<span class="box"></span>Rusak<span class="box"></span>Hilang</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="rules">
                <strong>Ketentuan serah terima:</strong>
                <ol>
                    <li>Tunjukkan kartu ini dan KTP/SIM asli saat mengambil alat.</li>
                    <li>Periksa kelengkapan &amp; kondisi alat bersama petugas, lalu centang kolom "Diambil".</li>
                    <li>Kembalikan alat paling lambat {{ formatTanggalID($booking->end_date) }} pada jam operasional (08.00-21.00 WIB).</li>
                    <li>Deposit dikembalikan setelah inspeksi. Alat rusak dikenai denda sesuai kerusakan; alat hilang diganti 100% nilai ganti rugi.</li>
                </ol>
            </div>
            <div class="money">
                <div><span>Subtotal sewa</span><span>{{ formatRupiah($booking->subtotal) }}</span></div>
                <div><span>Deposit (jaminan)</span><span>{{ formatRupiah($booking->deposit) }}</span></div>
                <div><span>Proteksi sewa</span><span>{{ $booking->protection ? formatRupiah($booking->protection_fee) : '-' }}</span></div>
                <div class="total"><span>Total dibayar</span><span>{{ formatRupiah($booking->total_price) }}</span></div>
            </div>
        </div>

        <div class="signatures">
            <div>Penyewa<div class="sign-space"></div><strong>{{ $booking->contact_name }}</strong></div>
            <div>Petugas Serah (Ambil)<div class="sign-space"></div>( ............................ )</div>
            <div>Petugas Terima (Kembali)<div class="sign-space"></div>( ............................ )</div>
        </div>

        <div class="footer">
            <span>Dicetak {{ formatTanggalWaktuID(now('Asia/Jakarta')) }}</span>
            <span>Verifikasi petugas: {{ $qrPayload }}</span>
        </div>
    </div>

    <script>
        // Buka dengan ?print=1 untuk langsung menampilkan dialog cetak
        if (new URLSearchParams(window.location.search).has('print')) {
            window.addEventListener('load', () => window.print());
        }
    </script>
</body>
</html>
