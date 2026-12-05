<?php

namespace Tests\Unit;

use App\Services\QrCodeService;
use PHPUnit\Framework\TestCase;

/**
 * Uji struktur QR Code yang dipakai di kartu serah terima.
 * (Pengujian "bisa dipindai atau tidak" dilakukan manual dengan kamera HP saat demo.)
 */
class QrCodeServiceTest extends TestCase
{
    /** 8 kode format resmi untuk level koreksi M (mask 0-7) dari standar ISO/IEC 18004. */
    private const FORMAT_CODES_LEVEL_M = [0x5412, 0x5125, 0x5E7C, 0x5B4B, 0x45F9, 0x40CE, 0x4F97, 0x4AA0];

    public function test_booking_code_fits_in_smallest_version()
    {
        $matrix = (new QrCodeService())->matrix('RR-261205-AB3C');

        $this->assertCount(21, $matrix, 'Versi 1 berukuran 21 x 21 modul');
        $this->assertCount(21, $matrix[0]);
    }

    public function test_version_grows_with_data_length()
    {
        $qr = new QrCodeService();

        $this->assertCount(21, $qr->matrix(str_repeat('A', 14))); // batas versi 1 level M
        $this->assertCount(25, $qr->matrix(str_repeat('A', 15))); // versi 2
        $this->assertCount(33, $qr->matrix('http://127.0.0.1:8000/staff/transaksi/RR-261205-AB3C')); // versi 4
        $this->assertCount(57, $qr->matrix(str_repeat('A', 213))); // versi 10 (maksimum)
    }

    public function test_finder_patterns_exist_in_three_corners()
    {
        $matrix = (new QrCodeService())->matrix('RR-DEMO-001');
        $size = count($matrix);

        foreach ([[0, 0], [$size - 7, 0], [0, $size - 7]] as [$left, $top]) {
            for ($y = 0; $y < 7; $y++) {
                for ($x = 0; $x < 7; $x++) {
                    $ring = max(abs($x - 3), abs($y - 3));
                    $this->assertSame($ring !== 2, $matrix[$top + $y][$left + $x], "Finder di ($left,$top) salah pada ($x,$y)");
                }
            }
        }
    }

    public function test_both_format_information_copies_are_valid_for_level_m()
    {
        $matrix = (new QrCodeService())->matrix('https://rimbarent.test/staff/transaksi/RR-270115-ZX9Q');
        $size = count($matrix);

        $first = 0;
        for ($i = 0; $i <= 5; $i++) {
            $first |= ($matrix[$i][8] ? 1 : 0) << $i;
        }
        $first |= ($matrix[7][8] ? 1 : 0) << 6;
        $first |= ($matrix[8][8] ? 1 : 0) << 7;
        $first |= ($matrix[8][7] ? 1 : 0) << 8;
        for ($i = 9; $i < 15; $i++) {
            $first |= ($matrix[8][14 - $i] ? 1 : 0) << $i;
        }

        $second = 0;
        for ($i = 0; $i < 8; $i++) {
            $second |= ($matrix[8][$size - 1 - $i] ? 1 : 0) << $i;
        }
        for ($i = 8; $i < 15; $i++) {
            $second |= ($matrix[$size - 15 + $i][8] ? 1 : 0) << $i;
        }

        $this->assertContains($first, self::FORMAT_CODES_LEVEL_M);
        $this->assertSame($first, $second, 'Dua salinan info format harus sama');
        $this->assertTrue($matrix[$size - 8][8], 'Modul gelap wajib harus ada');
    }

    public function test_svg_output_is_self_contained()
    {
        $svg = (new QrCodeService())->svg('RR-261205-AB3C', 160);

        $this->assertStringStartsWith('<svg', $svg);
        $this->assertStringContainsString('viewBox="0 0 29 29"', $svg); // 21 modul + margin 4 di kiri & kanan
        $this->assertStringContainsString('width="160"', $svg);
        $this->assertStringContainsString('<path', $svg);
        $this->assertStringNotContainsString('http', str_replace('http://www.w3.org/2000/svg', '', $svg));
    }

    public function test_data_longer_than_213_bytes_is_rejected()
    {
        $this->expectException(\InvalidArgumentException::class);

        (new QrCodeService())->matrix(str_repeat('A', 214));
    }
}
