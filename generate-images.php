<?php

$baseDir = __DIR__ . '/public/images';

$dirs = [
    $baseDir,
    $baseDir . '/equipments',
    $baseDir . '/packages',
    $baseDir . '/articles',
    $baseDir . '/logo',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

function generatePlaceholderImage($path, $width, $height, $title, $category, $bgColorHex = '#2F5D3A', $accentHex = '#E07A2F') {
    $img = imagecreatetruecolor($width, $height);

    // Convert hex to rgb
    list($r1, $g1, $b1) = sscanf($bgColorHex, "#%02x%02x%02x");
    list($r2, $g2, $b2) = sscanf($accentHex, "#%02x%02x%02x");

    // Draw background gradient
    for ($y = 0; $y < $height; $y++) {
        $ratio = $y / $height;
        $r = (int) ($r1 + ($r1 * 0.4 - $r1) * $ratio);
        $g = (int) ($g1 + ($g1 * 0.3 - $g1) * $ratio);
        $b = (int) ($b1 + ($b1 * 0.4 - $b1) * $ratio);
        $color = imagecolorallocate($img, max(0, min(255, $r)), max(0, min(255, $g)), max(0, min(255, $b)));
        imageline($img, 0, $y, $width, $y, $color);
    }

    $white = imagecolorallocate($img, 255, 255, 255);
    $cream = imagecolorallocate($img, 245, 241, 232);
    $accent = imagecolorallocate($img, $r2, $g2, $b2);
    $lightGreen = imagecolorallocate($img, 188, 211, 191);
    $cardBg = imagecolorallocatealpha($img, 0, 0, 0, 95);

    // Subtle dark backdrop card for text
    imagefilledrectangle($img, 20, 20, $width - 20, $height - 20, $cardBg);

    // Border line
    imagerectangle($img, 20, 20, $width - 20, $height - 20, $accent);

    // Top Brand Tag
    $brand = "RIMBARENT OUTDOOR";
    imagestring($img, 4, 35, 35, $brand, $accent);

    // Category Tag
    imagestring($img, 3, 35, 60, strtoupper($category), $lightGreen);

    // Title (split into lines if long)
    $words = explode(' ', $title);
    $lines = [];
    $currentLine = '';
    foreach ($words as $word) {
        if (strlen($currentLine . ' ' . $word) > 28) {
            $lines[] = trim($currentLine);
            $currentLine = $word;
        } else {
            $currentLine .= ' ' . $word;
        }
    }
    if (!empty($currentLine)) {
        $lines[] = trim($currentLine);
    }

    $startY = (int) ($height / 2) - (count($lines) * 12);
    foreach ($lines as $i => $line) {
        imagestring($img, 5, 35, $startY + ($i * 24), $line, $white);
    }

    // Bottom tagline
    $bottomText = "Unit Steril & Siap Pakai - Garansi Proteksi";
    imagestring($img, 2, 35, $height - 45, $bottomText, $cream);

    imagejpeg($img, $path, 90);
    imagedestroy($img);
}

// 1. Equipments (14 items)
$equipments = [
    'tenda-2p.jpg' => ['Tenda Dome 2 Person', 'Tenda & Shelter', '#1F3F27'],
    'tenda-4p.jpg' => ['Tenda Dome 4 Person', 'Tenda & Shelter', '#264E30'],
    'tenda-glamping.jpg' => ['Tenda Safari Glamping 6P', 'Tenda & Shelter', '#18311E'],
    'carrier-60l.jpg' => ['Carrier 60L Ekspedisi Pro', 'Carrier & Tas', '#2F5D3A'],
    'carrier-45l.jpg' => ['Carrier 45L Ultralight Trek', 'Carrier & Tas', '#1F3F27'],
    'sb-polar.jpg' => ['Sleeping Bag Polar Tebal', 'Sleeping System', '#264E30'],
    'sb-down.jpg' => ['Sleeping Bag Goose Down', 'Sleeping System', '#18311E'],
    'matras-inflatable.jpg' => ['Matras Inflatable Otomatis', 'Sleeping System', '#2F5D3A'],
    'kompor-portable.jpg' => ['Kompor Ultralight Windproof', 'Alat Masak & Makan', '#334155'],
    'nesting-set.jpg' => ['Nesting Cookware Set 4-in-1', 'Alat Masak & Makan', '#475569'],
    'headlamp.jpg' => ['Headlamp LED 500 Lumens', 'Penerangan & Elektronik', '#1E293B'],
    'lentera.jpg' => ['Lentera Tenda Retro USB-C', 'Penerangan & Elektronik', '#0F172A'],
    'flysheet.jpg' => ['Flysheet 3x4m Waterproof', 'Tenda & Shelter', '#1F3F27'],
    'trekking-pole.jpg' => ['Trekking Pole Anti-Shock', 'Aksesoris & Tracking', '#374151'],
];

foreach ($equipments as $file => $info) {
    generatePlaceholderImage(
        $baseDir . '/equipments/' . $file,
        600, 400,
        $info[0], $info[1], $info[2]
    );
}

// 2. Packages (3 items)
$packages = [
    'paket-solo.jpg' => ['Paket Solo Hiker (1 Orang)', 'Paket Hemat Lengkap', '#18311E'],
    'paket-duo.jpg' => ['Paket Duo Camper (2 Orang)', 'Paket Pasangan / Teman', '#264E30'],
    'paket-family.jpg' => ['Paket Family Camp (4 Orang)', 'Paket Keluarga Glamping', '#1F3F27'],
];

foreach ($packages as $file => $info) {
    generatePlaceholderImage(
        $baseDir . '/packages/' . $file,
        600, 400,
        $info[0], $info[1], $info[2]
    );
}

// 3. Articles (4 items)
$articles = [
    'pemula.jpg' => ['Panduan Perlengkapan Gunung Pemula', 'Edukasi Pendakian', '#1F3F27'],
    'tenda.jpg' => ['Cara Merawat & Mencuci Tenda Camping', 'Tips Perawatan', '#2F5D3A'],
    'zerowaste.jpg' => ['Etika Zero Waste & Leave No Trace', 'Konservasi Alam', '#18311E'],
    'packing.jpg' => ['Teknik Packing Carrier Seimbang', 'Kenyamanan Mendaki', '#264E30'],
];

foreach ($articles as $file => $info) {
    generatePlaceholderImage(
        $baseDir . '/articles/' . $file,
        800, 450,
        $info[0], $info[1], $info[2]
    );
}

echo "All images generated successfully!\n";
