<?php

namespace App\Services;

/**
 * Generator QR Code (ISO/IEC 18004) yang menghasilkan gambar SVG.
 *
 * Dibuat tanpa package Composer supaya kartu serah terima tetap bisa dicetak
 * walaupun laptop tidak terhubung internet (sebelumnya memakai api.qrserver.com).
 *
 * Batasan yang sengaja dipilih agar kodenya ringkas:
 * - Mode data      : byte (UTF-8), cukup untuk URL atau kode booking.
 * - Koreksi error  : level M (sekitar 15% modul boleh rusak/kotor dan tetap terbaca).
 * - Versi          : 1-10 (maksimal 213 byte), dipilih otomatis sesuai panjang data.
 */
class QrCodeService
{
    /**
     * Struktur blok untuk level M.
     * versi => [jumlah codeword koreksi per blok, [[jumlah blok, codeword data per blok], ...]]
     */
    private const BLOCKS_M = [
        1 => [10, [[1, 16]]],
        2 => [16, [[1, 28]]],
        3 => [26, [[1, 44]]],
        4 => [18, [[2, 32]]],
        5 => [24, [[2, 43]]],
        6 => [16, [[4, 27]]],
        7 => [18, [[4, 31]]],
        8 => [22, [[2, 38], [2, 39]]],
        9 => [22, [[3, 36], [2, 37]]],
        10 => [26, [[4, 43], [1, 44]]],
    ];

    /** Posisi pusat pola alignment untuk tiap versi. */
    private const ALIGNMENT = [
        1 => [],
        2 => [6, 18],
        3 => [6, 22],
        4 => [6, 26],
        5 => [6, 30],
        6 => [6, 34],
        7 => [6, 22, 38],
        8 => [6, 24, 42],
        9 => [6, 26, 46],
        10 => [6, 28, 50],
    ];

    private int $size = 0;

    /** @var array<int, array<int, bool>> true = modul gelap */
    private array $modules = [];

    /** @var array<int, array<int, bool>> true = modul milik pola tetap (finder, timing, dll.) */
    private array $isFunction = [];

    /**
     * Membuat QR Code dalam bentuk string SVG yang bisa langsung ditaruh di HTML.
     */
    public function svg(string $data, int $pixelSize = 160, int $margin = 4): string
    {
        $matrix = $this->matrix($data);
        $count = count($matrix);
        $view = $count + 2 * $margin;

        // Gabungkan modul gelap yang berderet dalam satu baris agar SVG lebih kecil.
        $path = '';
        foreach ($matrix as $y => $row) {
            $x = 0;
            while ($x < $count) {
                if (!$row[$x]) {
                    $x++;
                    continue;
                }
                $start = $x;
                while ($x < $count && $row[$x]) {
                    $x++;
                }
                $length = $x - $start;
                $path .= 'M' . ($start + $margin) . ',' . ($y + $margin) . 'h' . $length . 'v1h-' . $length . 'z';
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $view . ' ' . $view . '"'
            . ' width="' . $pixelSize . '" height="' . $pixelSize . '"'
            . ' shape-rendering="crispEdges" role="img" aria-label="QR Code">'
            . '<rect width="' . $view . '" height="' . $view . '" fill="#ffffff"/>'
            . '<path fill="#000000" d="' . $path . '"/>'
            . '</svg>';
    }

    /**
     * Menghasilkan matriks modul QR (baris x kolom). true = modul gelap.
     *
     * @return array<int, array<int, bool>>
     */
    public function matrix(string $data): array
    {
        $bytes = $data === '' ? [] : array_values(unpack('C*', $data));
        $version = $this->chooseVersion(count($bytes));
        $codewords = $this->addErrorCorrection($this->encodeData($bytes, $version), $version);

        $this->size = $version * 4 + 17;
        $this->modules = array_fill(0, $this->size, array_fill(0, $this->size, false));
        $this->isFunction = $this->modules;

        $this->drawFunctionPatterns($version);
        $this->drawCodewords($codewords);

        // Coba 8 pola mask, pilih yang skor penaltinya paling kecil (paling mudah dipindai).
        $unmasked = $this->modules;
        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        for ($mask = 0; $mask < 8; $mask++) {
            $this->modules = $unmasked;
            $this->applyMask($mask);
            $this->drawFormatBits($mask);
            $penalty = $this->penaltyScore();
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
            }
        }

        $this->modules = $unmasked;
        $this->applyMask($bestMask);
        $this->drawFormatBits($bestMask);

        return $this->modules;
    }

    private function chooseVersion(int $byteLength): int
    {
        foreach (self::BLOCKS_M as $version => $spec) {
            $countBits = $version < 10 ? 8 : 16;
            if (4 + $countBits + $byteLength * 8 <= $this->dataCodewordCount($version) * 8) {
                return $version;
            }
        }

        throw new \InvalidArgumentException('Data QR terlalu panjang (maksimal 213 byte).');
    }

    private function dataCodewordCount(int $version): int
    {
        $total = 0;
        foreach (self::BLOCKS_M[$version][1] as [$blockCount, $perBlock]) {
            $total += $blockCount * $perBlock;
        }

        return $total;
    }

    /**
     * Ubah data menjadi deret codeword: mode byte + panjang data + isi + terminator + padding.
     *
     * @param  array<int, int>  $bytes
     * @return array<int, int>
     */
    private function encodeData(array $bytes, int $version): array
    {
        $capacityBits = $this->dataCodewordCount($version) * 8;
        $bits = [];

        $this->appendBits($bits, 0b0100, 4); // indikator mode byte
        $this->appendBits($bits, count($bytes), $version < 10 ? 8 : 16);
        foreach ($bytes as $byte) {
            $this->appendBits($bits, $byte, 8);
        }

        $this->appendBits($bits, 0, min(4, $capacityBits - count($bits))); // terminator
        $this->appendBits($bits, 0, (8 - count($bits) % 8) % 8);           // genapkan ke 8 bit

        $codewords = [];
        for ($i = 0; $i < count($bits); $i += 8) {
            $value = 0;
            for ($j = 0; $j < 8; $j++) {
                $value = ($value << 1) | $bits[$i + $j];
            }
            $codewords[] = $value;
        }

        // Byte pengisi bergantian 0xEC dan 0x11 sampai kapasitas penuh.
        for ($pad = 0xEC; count($codewords) < $capacityBits / 8; $pad ^= 0xEC ^ 0x11) {
            $codewords[] = $pad;
        }

        return $codewords;
    }

    /**
     * @param  array<int, int>  $bits
     */
    private function appendBits(array &$bits, int $value, int $length): void
    {
        for ($i = $length - 1; $i >= 0; $i--) {
            $bits[] = ($value >> $i) & 1;
        }
    }

    /**
     * Pecah data per blok, tambahkan codeword Reed-Solomon, lalu susun selang-seling.
     *
     * @param  array<int, int>  $data
     * @return array<int, int>
     */
    private function addErrorCorrection(array $data, int $version): array
    {
        [$ecLength, $groups] = self::BLOCKS_M[$version];
        $generator = $this->reedSolomonGenerator($ecLength);

        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;
        foreach ($groups as [$blockCount, $perBlock]) {
            for ($i = 0; $i < $blockCount; $i++) {
                $block = array_slice($data, $offset, $perBlock);
                $offset += $perBlock;
                $dataBlocks[] = $block;
                $ecBlocks[] = $this->reedSolomonRemainder($block, $generator);
            }
        }

        $result = [];
        $longestBlock = max(array_map('count', $dataBlocks));
        for ($i = 0; $i < $longestBlock; $i++) {
            foreach ($dataBlocks as $block) {
                if ($i < count($block)) {
                    $result[] = $block[$i];
                }
            }
        }
        for ($i = 0; $i < $ecLength; $i++) {
            foreach ($ecBlocks as $block) {
                $result[] = $block[$i];
            }
        }

        return $result;
    }

    /**
     * @return array<int, int>
     */
    private function reedSolomonGenerator(int $degree): array
    {
        $result = array_fill(0, $degree, 0);
        $result[$degree - 1] = 1;
        $root = 1;
        for ($i = 0; $i < $degree; $i++) {
            for ($j = 0; $j < $degree; $j++) {
                $result[$j] = $this->gfMultiply($result[$j], $root);
                if ($j + 1 < $degree) {
                    $result[$j] ^= $result[$j + 1];
                }
            }
            $root = $this->gfMultiply($root, 0x02);
        }

        return $result;
    }

    /**
     * @param  array<int, int>  $data
     * @param  array<int, int>  $generator
     * @return array<int, int>
     */
    private function reedSolomonRemainder(array $data, array $generator): array
    {
        $result = array_fill(0, count($generator), 0);
        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($result);
            $result[] = 0;
            foreach ($generator as $i => $coefficient) {
                $result[$i] ^= $this->gfMultiply($coefficient, $factor);
            }
        }

        return $result;
    }

    /** Perkalian di Galois Field GF(256) dengan polinomial 0x11D. */
    private function gfMultiply(int $x, int $y): int
    {
        $z = 0;
        for ($i = 7; $i >= 0; $i--) {
            $z = ($z << 1) ^ (($z >> 7) * 0x11D);
            $z ^= (($y >> $i) & 1) * $x;
        }

        return $z;
    }

    private function drawFunctionPatterns(int $version): void
    {
        // Garis timing (selang-seling gelap/terang)
        for ($i = 0; $i < $this->size; $i++) {
            $this->setFunctionModule(6, $i, $i % 2 === 0);
            $this->setFunctionModule($i, 6, $i % 2 === 0);
        }

        // Tiga kotak penanda di pojok (finder) beserta pemisahnya
        $this->drawFinderPattern(3, 3);
        $this->drawFinderPattern($this->size - 4, 3);
        $this->drawFinderPattern(3, $this->size - 4);

        // Pola alignment (versi 2 ke atas)
        $positions = self::ALIGNMENT[$version];
        $count = count($positions);
        for ($i = 0; $i < $count; $i++) {
            for ($j = 0; $j < $count; $j++) {
                $overlapsFinder = ($i === 0 && $j === 0)
                    || ($i === 0 && $j === $count - 1)
                    || ($i === $count - 1 && $j === 0);
                if (!$overlapsFinder) {
                    $this->drawAlignmentPattern($positions[$i], $positions[$j]);
                }
            }
        }

        // Cadangkan area format (isi sebenarnya digambar setelah mask dipilih)
        $this->drawFormatBits(0);
        $this->drawVersionBits($version);
    }

    private function setFunctionModule(int $x, int $y, bool $dark): void
    {
        $this->modules[$y][$x] = $dark;
        $this->isFunction[$y][$x] = true;
    }

    private function drawFinderPattern(int $centerX, int $centerY): void
    {
        for ($dy = -4; $dy <= 4; $dy++) {
            for ($dx = -4; $dx <= 4; $dx++) {
                $x = $centerX + $dx;
                $y = $centerY + $dy;
                if ($x < 0 || $y < 0 || $x >= $this->size || $y >= $this->size) {
                    continue;
                }
                $distance = max(abs($dx), abs($dy));
                $this->setFunctionModule($x, $y, $distance !== 2 && $distance !== 4);
            }
        }
    }

    private function drawAlignmentPattern(int $centerX, int $centerY): void
    {
        for ($dy = -2; $dy <= 2; $dy++) {
            for ($dx = -2; $dx <= 2; $dx++) {
                $this->setFunctionModule($centerX + $dx, $centerY + $dy, max(abs($dx), abs($dy)) !== 1);
            }
        }
    }

    private function drawFormatBits(int $mask): void
    {
        $data = (0b00 << 3) | $mask; // 00 = level koreksi M
        $remainder = $data;
        for ($i = 0; $i < 10; $i++) {
            $remainder = ($remainder << 1) ^ (($remainder >> 9) * 0x537);
        }
        $bits = (($data << 10) | $remainder) ^ 0x5412;

        // Salinan pertama (di sekitar finder kiri atas)
        for ($i = 0; $i <= 5; $i++) {
            $this->setFunctionModule(8, $i, $this->bitAt($bits, $i));
        }
        $this->setFunctionModule(8, 7, $this->bitAt($bits, 6));
        $this->setFunctionModule(8, 8, $this->bitAt($bits, 7));
        $this->setFunctionModule(7, 8, $this->bitAt($bits, 8));
        for ($i = 9; $i < 15; $i++) {
            $this->setFunctionModule(14 - $i, 8, $this->bitAt($bits, $i));
        }

        // Salinan kedua (finder kanan atas dan kiri bawah)
        for ($i = 0; $i < 8; $i++) {
            $this->setFunctionModule($this->size - 1 - $i, 8, $this->bitAt($bits, $i));
        }
        for ($i = 8; $i < 15; $i++) {
            $this->setFunctionModule(8, $this->size - 15 + $i, $this->bitAt($bits, $i));
        }
        $this->setFunctionModule(8, $this->size - 8, true); // modul gelap wajib
    }

    private function drawVersionBits(int $version): void
    {
        if ($version < 7) {
            return;
        }

        $remainder = $version;
        for ($i = 0; $i < 12; $i++) {
            $remainder = ($remainder << 1) ^ (($remainder >> 11) * 0x1F25);
        }
        $bits = ($version << 12) | $remainder;

        for ($i = 0; $i < 18; $i++) {
            $bit = $this->bitAt($bits, $i);
            $a = $this->size - 11 + $i % 3;
            $b = intdiv($i, 3);
            $this->setFunctionModule($a, $b, $bit);
            $this->setFunctionModule($b, $a, $bit);
        }
    }

    /**
     * Tempatkan bit data secara zig-zag dari pojok kanan bawah.
     *
     * @param  array<int, int>  $codewords
     */
    private function drawCodewords(array $codewords): void
    {
        $totalBits = count($codewords) * 8;
        $index = 0;
        for ($right = $this->size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5; // lewati kolom timing vertikal
            }
            for ($vertical = 0; $vertical < $this->size; $vertical++) {
                for ($j = 0; $j < 2; $j++) {
                    $x = $right - $j;
                    $upward = (($right + 1) & 2) === 0;
                    $y = $upward ? $this->size - 1 - $vertical : $vertical;
                    if (!$this->isFunction[$y][$x] && $index < $totalBits) {
                        $this->modules[$y][$x] = $this->bitAt($codewords[$index >> 3], 7 - ($index & 7));
                        $index++;
                    }
                }
            }
        }
    }

    private function applyMask(int $mask): void
    {
        for ($y = 0; $y < $this->size; $y++) {
            for ($x = 0; $x < $this->size; $x++) {
                if ($this->isFunction[$y][$x]) {
                    continue;
                }
                $invert = match ($mask) {
                    0 => ($x + $y) % 2 === 0,
                    1 => $y % 2 === 0,
                    2 => $x % 3 === 0,
                    3 => ($x + $y) % 3 === 0,
                    4 => (intdiv($x, 3) + intdiv($y, 2)) % 2 === 0,
                    5 => ($x * $y) % 2 + ($x * $y) % 3 === 0,
                    6 => ((($x * $y) % 2) + (($x * $y) % 3)) % 2 === 0,
                    default => ((($x + $y) % 2) + (($x * $y) % 3)) % 2 === 0,
                };
                if ($invert) {
                    $this->modules[$y][$x] = !$this->modules[$y][$x];
                }
            }
        }
    }

    /** Skor penalti standar QR (4 aturan). Semakin kecil, semakin mudah dipindai. */
    private function penaltyScore(): int
    {
        $penalty = 0;
        $size = $this->size;

        $lines = $this->modules;
        for ($x = 0; $x < $size; $x++) {
            $column = [];
            for ($y = 0; $y < $size; $y++) {
                $column[] = $this->modules[$y][$x];
            }
            $lines[] = $column;
        }

        foreach ($lines as $line) {
            // Aturan 1: 5 modul atau lebih dengan warna sama berturut-turut
            $runColor = $line[0];
            $runLength = 1;
            for ($i = 1; $i < $size; $i++) {
                if ($line[$i] === $runColor) {
                    $runLength++;
                    continue;
                }
                if ($runLength >= 5) {
                    $penalty += $runLength - 2;
                }
                $runColor = $line[$i];
                $runLength = 1;
            }
            if ($runLength >= 5) {
                $penalty += $runLength - 2;
            }

            // Aturan 3: pola mirip finder (1:1:3:1:1) yang diapit area terang
            $text = '0000';
            foreach ($line as $dark) {
                $text .= $dark ? '1' : '0';
            }
            $text .= '0000';
            $penalty += 40 * (substr_count($text, '10111010000') + substr_count($text, '00001011101'));
        }

        // Aturan 2: blok 2x2 berwarna sama
        for ($y = 0; $y < $size - 1; $y++) {
            for ($x = 0; $x < $size - 1; $x++) {
                $color = $this->modules[$y][$x];
                if ($color === $this->modules[$y][$x + 1]
                    && $color === $this->modules[$y + 1][$x]
                    && $color === $this->modules[$y + 1][$x + 1]) {
                    $penalty += 3;
                }
            }
        }

        // Aturan 4: proporsi modul gelap menjauh dari 50%
        $dark = 0;
        foreach ($this->modules as $row) {
            foreach ($row as $value) {
                if ($value) {
                    $dark++;
                }
            }
        }
        $total = $size * $size;
        $penalty += 10 * intdiv(abs($dark * 100 - $total * 50), $total * 5);

        return $penalty;
    }

    private function bitAt(int $value, int $index): bool
    {
        return (($value >> $index) & 1) !== 0;
    }
}
