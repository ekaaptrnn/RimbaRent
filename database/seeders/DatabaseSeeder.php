<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\CancelRequest;
use App\Models\Article;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Seeding RimbaRent demo database...');

        // 1. Seed Users (4 Users)
        $passwordAdmin = Hash::make('Admin#2026', ['rounds' => 10]);
        $passwordStaff = Hash::make('Staff#2026', ['rounds' => 10]);
        $passwordUser  = Hash::make('User#2026', ['rounds' => 10]);

        $admin = User::updateOrCreate(
            ['email' => 'admin@demo.test'],
            [
                'name' => 'Admin RimbaRent',
                'phone' => '081234567890',
                'password' => $passwordAdmin,
                'role' => 'ADMIN',
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@demo.test'],
            [
                'name' => 'Staff Operasional Rimba',
                'phone' => '081234567891',
                'password' => $passwordStaff,
                'role' => 'STAFF',
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@demo.test'],
            [
                'name' => 'User Rimba',
                'phone' => '081234567892',
                'password' => $passwordUser,
                'role' => 'USER',
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@demo.test'],
            [
                'name' => 'Budi Petualang',
                'phone' => '081234567893',
                'password' => $passwordUser,
                'role' => 'USER',
            ]
        );

        $this->command->info('✓ 4 Users seeded (Admin, Staff, User, Budi)');

        // 2. Seed Categories
        $categories = [
            'cat-tenda' => 'Tenda & Shelter',
            'cat-carrier' => 'Carrier & Tas',
            'cat-sleeping' => 'Sleeping System',
            'cat-masak' => 'Alat Masak & Makan',
            'cat-penerangan' => 'Penerangan & Elektronik',
            'cat-aksesoris' => 'Aksesoris & Tracking',
        ];

        foreach ($categories as $id => $name) {
            Category::updateOrCreate(['id' => $id], ['name' => $name]);
        }

        // 3. Seed 14 Equipment Items
        $equipments = [
            [
                'id' => 'eq-tenda-2p',
                'category_id' => 'cat-tenda',
                'name' => 'Tenda Dome 2 Person (Double Layer)',
                'description' => 'Tenda waterproof 3000mm dengan vestibular luas, frame alloy ringan, cocok untuk cuaca gunung tropis.',
                'image_url' => 'https://i.pinimg.com/736x/8d/4f/84/8d4f84929d28079f4ee26a23ff3bec56.jpg',
                'total_stock' => 6,
                'daily_rate' => 35000,
                'deposit' => 50000,
                'replacement_price' => 450000,
            ],
            [
                'id' => 'eq-tenda-4p',
                'category_id' => 'cat-tenda',
                'name' => 'Tenda Dome 4 Person (Double Layer)',
                'description' => 'Tenda kapasitas 4 orang dengan ventilasi ganda, double doors, dan ketahanan angin kencang.',
                'image_url' => 'https://i.pinimg.com/1200x/3b/d0/42/3bd0426295162bce8c5c2575413f2fa5.jpg',
                'total_stock' => 8,
                'daily_rate' => 50000,
                'deposit' => 75000,
                'replacement_price' => 650000,
            ],
            [
                'id' => 'eq-tenda-glamping',
                'category_id' => 'cat-tenda',
                'name' => 'Tenda Safari Glamping 6P',
                'description' => 'Tenda mewah bahan canvas tebal dan rangka kokoh, ideal untuk glamping keluarga atau basecamp.',
                'image_url' => 'https://i.pinimg.com/1200x/84/8c/4b/848c4b04231f8b47af510930d83d94a1.jpg',
                'total_stock' => 3,
                'daily_rate' => 120000,
                'deposit' => 150000,
                'replacement_price' => 1800000,
            ],
            [
                'id' => 'eq-carrier-60l',
                'category_id' => 'cat-carrier',
                'name' => 'Carrier 60L Ekspedisi Pro',
                'description' => 'Tas ransel gunung dengan backsystem ergonomic air-comfort, kompartemen sleeping bag terpisah, dan raincover.',
                'image_url' => 'https://i.pinimg.com/736x/cc/3f/e5/cc3fe597fe324203d817afa3ef38c138.jpg',
                'total_stock' => 10,
                'daily_rate' => 30000,
                'deposit' => 50000,
                'replacement_price' => 550000,
            ],
            [
                'id' => 'eq-carrier-45l',
                'category_id' => 'cat-carrier',
                'name' => 'Carrier 45L Ultralight Trek',
                'description' => 'Carrier medium yang ringkas dan nyaman untuk pendakian tektok 2 hari 1 malam.',
                'image_url' => 'https://i.pinimg.com/736x/1a/6d/3b/1a6d3b21fa55266d446be89c882ab393.jpg',
                'total_stock' => 8,
                'daily_rate' => 25000,
                'deposit' => 40000,
                'replacement_price' => 450000,
            ],
            [
                'id' => 'eq-sb-polar',
                'category_id' => 'cat-sleeping',
                'name' => 'Sleeping Bag Polar Tebal',
                'description' => 'Kantung tidur insulasi polar lembut dengan batas kenyamanan suhu 10-15°C.',
                'image_url' => 'https://i.pinimg.com/1200x/3b/0b/48/3b0b48693f124771ef78a9b1e72ba72e.jpg',
                'total_stock' => 15,
                'daily_rate' => 15000,
                'deposit' => 25000,
                'replacement_price' => 150000,
            ],
            [
                'id' => 'eq-sb-down',
                'category_id' => 'cat-sleeping',
                'name' => 'Sleeping Bag Goose Down / Bulu Angsa',
                'description' => 'Sleeping bag bulu angsa ultra hangat untuk suhu ekstrem 0-5°C, berat packing sangat ringan.',
                'image_url' => 'https://i.pinimg.com/1200x/a3/f2/9e/a3f29ea75a71d6d6b467d70fa9914692.jpg',
                'total_stock' => 6,
                'daily_rate' => 30000,
                'deposit' => 50000,
                'replacement_price' => 450000,
            ],
            [
                'id' => 'eq-matras-inflatable',
                'category_id' => 'cat-sleeping',
                'name' => 'Matras Inflatable Otomatis',
                'description' => 'Matras tiup ergonomis setebal 5cm, menjaga tubuh dari dinginnya tanah secara optimal.',
                'image_url' => 'https://i.pinimg.com/1200x/4e/1d/3b/4e1d3bdbbdf5522b9a235ac7e86108fe.jpg',
                'total_stock' => 12,
                'daily_rate' => 15000,
                'deposit' => 20000,
                'replacement_price' => 180000,
            ],
            [
                'id' => 'eq-kompor-portable',
                'category_id' => 'cat-masak',
                'name' => 'Kompor Ultralight Windproof Portable',
                'description' => 'Kompor lipat anti-angin dengan pemantik piezo elektrik otomatis, hemat gas.',
                'image_url' => 'https://antarestar.com/wp-content/uploads/2022/07/KOMPOR-WINDPROOF.png',
                'total_stock' => 12,
                'daily_rate' => 15000,
                'deposit' => 20000,
                'replacement_price' => 120000,
            ],
            [
                'id' => 'eq-nesting-set',
                'category_id' => 'cat-masak',
                'name' => 'Nesting Cookware Set 4-in-1 Anodized',
                'description' => 'Panci dan wajan aluminium anodized food-grade anti-lengket lengkap dengan mangkuk dan spons.',
                'image_url' => 'https://i.pinimg.com/736x/9b/64/bb/9b64bba6ba6712f021a9a82b6b559512.jpg',
                'total_stock' => 10,
                'daily_rate' => 20000,
                'deposit' => 30000,
                'replacement_price' => 220000,
            ],
            [
                'id' => 'eq-headlamp-led',
                'category_id' => 'cat-penerangan',
                'name' => 'Headlamp LED 500 Lumens Waterproof',
                'description' => 'Senter kepala rechargeable USB-C dengan sensor gerak dan mode lampu merah anti-silau.',
                'image_url' => 'https://i.pinimg.com/1200x/5f/f5/e5/5ff5e55c58362d07f67add7c98da8669.jpg',
                'total_stock' => 15,
                'daily_rate' => 10000,
                'deposit' => 15000,
                'replacement_price' => 95000,
            ],
            [
                'id' => 'eq-lentera-retro',
                'category_id' => 'cat-penerangan',
                'name' => 'Lentera Tenda Retro Rechargeable',
                'description' => 'Lentera hangat (warm light) gaya vintage untuk penerangan meja atau digantung di dalam tenda.',
                'image_url' => 'https://i.pinimg.com/1200x/1b/f4/d6/1bf4d698009e8fcf92fedc8dac0c91c1.jpg',
                'total_stock' => 8,
                'daily_rate' => 15000,
                'deposit' => 25000,
                'replacement_price' => 140000,
            ],
            [
                'id' => 'eq-flysheet-3x4',
                'category_id' => 'cat-tenda',
                'name' => 'Flysheet 3x4 Meter Waterproof 3000mm',
                'description' => 'Pelindung tambahan dari hujan deras atau peneduh area santai dengan 16 lubang pengait.',
                'image_url' => 'https://i.pinimg.com/1200x/6e/0a/f4/6e0af45839bd35ef689a39b8a4124438.jpg',
                'total_stock' => 10,
                'daily_rate' => 15000,
                'deposit' => 20000,
                'replacement_price' => 130000,
            ],
            [
                'id' => 'eq-trekking-pole',
                'category_id' => 'cat-aksesoris',
                'name' => 'Trekking Pole Aluminium Anti-Shock',
                'description' => 'Tongkat pendakian teleskopik 3 segmen dengan peredam kejut dan handle spons EVA nyaman.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQEC962z91NqSpbiXqCkGAdyVAEUrtmMHjwJMHAuvIVNA&s=10',
                'total_stock' => 14,
                'daily_rate' => 10000,
                'deposit' => 15000,
                'replacement_price' => 90000,
            ],
        ];

        foreach ($equipments as $eq) {
            Equipment::updateOrCreate(['id' => $eq['id']], $eq);
        }

        $this->command->info('✓ 14 Equipments seeded');

        // 4. Seed 3 Packages
        $packages = [
            [
                'id' => 'pkg-solo',
                'name' => 'Paket Solo Hiker (1 Orang)',
                'description' => 'Paket ringkas lengkap untuk pendaki mandiri. Tidak ribet, langsung siap mendaki.',
                'image_url' => '/images/packages/paket-solo.jpg',
                'daily_rate' => 75000,
                'deposit' => 100000,
                'items' => [
                    ['equipment_id' => 'eq-tenda-2p', 'qty' => 1],
                    ['equipment_id' => 'eq-carrier-45l', 'qty' => 1],
                    ['equipment_id' => 'eq-sb-polar', 'qty' => 1],
                    ['equipment_id' => 'eq-matras-inflatable', 'qty' => 1],
                    ['equipment_id' => 'eq-kompor-portable', 'qty' => 1],
                    ['equipment_id' => 'eq-headlamp-led', 'qty' => 1],
                ],
            ],
            [
                'id' => 'pkg-duo',
                'name' => 'Paket Duo Camper (2 Orang)',
                'description' => 'Pilihan favorit pasangan atau sahabat untuk berkemah ceria dengan perlengkapan lengkap.',
                'image_url' => '/images/packages/paket-duo.jpg',
                'daily_rate' => 120000,
                'deposit' => 150000,
                'items' => [
                    ['equipment_id' => 'eq-tenda-2p', 'qty' => 1],
                    ['equipment_id' => 'eq-carrier-60l', 'qty' => 1],
                    ['equipment_id' => 'eq-sb-polar', 'qty' => 2],
                    ['equipment_id' => 'eq-matras-inflatable', 'qty' => 2],
                    ['equipment_id' => 'eq-kompor-portable', 'qty' => 1],
                    ['equipment_id' => 'eq-nesting-set', 'qty' => 1],
                    ['equipment_id' => 'eq-lentera-retro', 'qty' => 1],
                ],
            ],
            [
                'id' => 'pkg-family',
                'name' => 'Paket Family Camp (4 Orang)',
                'description' => 'Kenyamanan maksimal untuk berkemah bersama keluarga atau rombongan pertemanan.',
                'image_url' => '/images/packages/paket-family.jpg',
                'daily_rate' => 210000,
                'deposit' => 250000,
                'items' => [
                    ['equipment_id' => 'eq-tenda-4p', 'qty' => 1],
                    ['equipment_id' => 'eq-flysheet-3x4', 'qty' => 1],
                    ['equipment_id' => 'eq-sb-polar', 'qty' => 4],
                    ['equipment_id' => 'eq-matras-inflatable', 'qty' => 4],
                    ['equipment_id' => 'eq-kompor-portable', 'qty' => 2],
                    ['equipment_id' => 'eq-nesting-set', 'qty' => 1],
                    ['equipment_id' => 'eq-lentera-retro', 'qty' => 2],
                    ['equipment_id' => 'eq-trekking-pole', 'qty' => 2],
                ],
            ],
        ];

        foreach ($packages as $pkg) {
            $items = $pkg['items'];
            unset($pkg['items']);

            Package::updateOrCreate(['id' => $pkg['id']], $pkg);

            PackageItem::where('package_id', $pkg['id'])->delete();
            foreach ($items as $item) {
                PackageItem::create([
                    'package_id' => $pkg['id'],
                    'equipment_id' => $item['equipment_id'],
                    'qty' => $item['qty'],
                ]);
            }
        }

        $this->command->info('✓ 3 Packages seeded');

        // 5. Seed 4 Articles
        $articles = [
            [
                'id' => 'art-1',
                'title' => 'Panduan Memilih Perlengkapan Gunung untuk Pendaki Pemula',
                'slug' => 'panduan-perlengkapan-gunung-pemula',
                'excerpt' => 'Mendaki gunung membutuhkan persiapan matang. Ketahui apa saja alat wajib yang perlu dibawa.',
                'cover_url' => '/images/articles/pemula.jpg',
                'published_at' => Carbon::parse('2026-10-01'),
                'content' => "## Pendahuluan\nMendaki gunung adalah pengalaman luar biasa yang menyuguhkan keindahan alam liar. Namun, keselamatan harus selalu menjadi prioritas utama.\n\n### Perlengkapan Wajib yang Harus Disiapkan:\n1. **Sistem Perlindungan (Shelter)**: Tenda dengan double layer anti-badai.\n2. **Sistem Tidur (Sleeping System)**: Sleeping bag polar atau down sesuai suhu lokasi gunung.\n3. **Pakaian & Layering**: Hindari katun! Gunakan bahan quickdry, fleece, dan jaket windproof/waterproof.\n4. **Logistik & Masak**: Kompor portable praktis dan nesting set anti lengket.\n\nSewa perlengkapan di RimbaRent untuk memastikan alat Anda selalu dalam kondisi prima dan teruji!",
            ],
            [
                'id' => 'art-2',
                'title' => 'Cara Merawat dan Membersihkan Tenda Camping agar Awet',
                'slug' => 'cara-merawat-tenda-camping',
                'excerpt' => 'Jangan biarkan tenda lembap disimpan di gudang. Ikuti langkah mencuci dan menyimpannya di sini.',
                'cover_url' => '/images/articles/tenda.jpg',
                'published_at' => Carbon::parse('2026-10-10'),
                'content' => "## Merawat Tenda dengan Benar\nBanyak tenda rusak bukan karena dipakai di gunung, melainkan karena penyimpanan yang keliru.\n\n### Langkah Perawatan:\n- **Jangan dicuci mesin**: Cukup bilas dengan air bersih dan sabun lembut berbahan netral bila ada lumpur membandel.\n- **Keringkan 100%**: Jangan melipat tenda dalam kondisi lembap karena akan menimbulkan jamur dan merusak lapisan seam sealer waterproof.\n- **Simpan di tempat teduh**: Hindari paparan panas matahari berlebih dalam waktu lama saat penyimpanan.",
            ],
            [
                'id' => 'art-3',
                'title' => 'Etika Zero Waste: Menjaga Kelestarian Alam saat Berkemah',
                'slug' => 'etika-zero-waste-camping',
                'excerpt' => 'Bawa kembali sampahmu! Kenali 7 prinsip Leave No Trace untuk kelestarian alam nusantara.',
                'cover_url' => '/images/articles/zerowaste.jpg',
                'published_at' => Carbon::parse('2026-10-15'),
                'content' => "## 7 Prinsip Leave No Trace\n1. **Rencanakan dan Persiapkan Sebelumnya**\n2. **Berkemah di Permukaan yang Kuat**\n3. **Kelola Sampah dengan Benar** (Bawa kembali apa yang dibawa naik)\n4. **Tinggalkan Apa yang Kamu Temukan**\n5. **Minimalkan Dampak Api Unggun**\n6. **Hormati Kehidupan Satwa Liar**\n7. **Hargai Pengunjung Lain**\n\nMari bersama kita jaga rimba agar generasi mendatang dapat menikmatinya!",
            ],
            [
                'id' => 'art-4',
                'title' => 'Teknik Packing Carrier yang Benar agar Beban Terasa Ringan',
                'slug' => 'teknik-packing-carrier-seimbang',
                'excerpt' => 'Punggung pegal saat mendaki seringkali karena distribusi beban ransel yang salah. Pelajari triknya.',
                'cover_url' => '/images/articles/packing.jpg',
                'published_at' => Carbon::parse('2026-10-20'),
                'content' => "## Prinsip Dasar Packing Carrier (ABCE)\n- **A (Accessibility)**: Barang darurat (jas hujan, P3K, headlamp) di bagian atas atau saku luar.\n- **B (Balance)**: Distribusi berat seimbang antara sisi kiri dan kanan.\n- **C (Compactness)**: Padatkan ruang, jangan biarkan ada celah kosong.\n- **E (Expectation)**: Lindungi isi tas dengan trash bag atau dry bag sebagai lapisan dalam anti air.\n\n### Letak Beban:\n- **Bawah**: Sleeping bag dan pakaian cadangan (ringan dan empuk).\n- **Tengah dekat punggung**: Benda terberat (tenda, nesting, bahan makanan kaleng).\n- **Atas**: Jaket, jas hujan, makanan ringan, dan P3K.",
            ],
        ];

        foreach ($articles as $art) {
            Article::updateOrCreate(
                ['slug' => $art['slug']],
                array_merge($art, ['author_id' => $admin->id])
            );
        }

        $this->command->info('✓ 4 Articles seeded');

        // 6. Seed 7 Scenario Bookings (RR-DEMO-001..007)
        // Clean existing demo bookings
        $demoCodes = [
            'RR-DEMO-001', 'RR-DEMO-002', 'RR-DEMO-003',
            'RR-DEMO-004', 'RR-DEMO-005', 'RR-DEMO-006', 'RR-DEMO-007'
        ];
        Booking::whereIn('code', $demoCodes)->delete();

        // RR-DEMO-001: CONFIRMED, User: user@demo.test, Protection: true
        $b1 = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-DEMO-001',
            'user_id' => $user->id,
            'contact_name' => $user->name,
            'contact_email' => $user->email,
            'contact_phone' => $user->phone ?: '081234567892',
            'start_date' => Carbon::parse('2026-11-10'),
            'end_date' => Carbon::parse('2026-11-12'),
            'days' => 3,
            'subtotal' => (50000 * 1 * 3) + (15000 * 1 * 3), // 195.000
            'deposit' => 95000,
            'protection' => true,
            'protection_fee' => 19500,
            'total_price' => 195000 + 95000 + 19500,
            'status' => 'CONFIRMED',
            'payment_status' => 'PAID',
            'paid_at' => Carbon::parse('2026-10-25 10:00:00'),
        ]);
        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b1->id,
            'equipment_id' => 'eq-tenda-4p',
            'qty' => 1,
            'unit_price' => 50000,
            'condition' => 'OK',
            'fine_amount' => 0,
        ]);
        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b1->id,
            'equipment_id' => 'eq-kompor-portable',
            'qty' => 1,
            'unit_price' => 15000,
            'condition' => 'OK',
            'fine_amount' => 0,
        ]);

        // RR-DEMO-002: PICKED_UP, User: user@demo.test
        $b2 = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-DEMO-002',
            'user_id' => $user->id,
            'contact_name' => $user->name,
            'contact_email' => $user->email,
            'contact_phone' => $user->phone ?: '081234567892',
            'start_date' => Carbon::parse('2026-10-27'),
            'end_date' => Carbon::parse('2026-10-29'),
            'days' => 3,
            'package_id' => 'pkg-duo',
            'package_qty' => 1,
            'subtotal' => 120000 * 3,
            'deposit' => 150000,
            'protection' => false,
            'protection_fee' => 0,
            'total_price' => 360000 + 150000,
            'status' => 'PICKED_UP',
            'payment_status' => 'PAID',
            'paid_at' => Carbon::parse('2026-10-26 08:00:00'),
            'picked_up_at' => Carbon::parse('2026-10-27 09:00:00'),
        ]);
        foreach ([
            ['eq-tenda-2p', 1],
            ['eq-carrier-60l', 1],
            ['eq-sb-polar', 2],
            ['eq-matras-inflatable', 2],
            ['eq-kompor-portable', 1],
            ['eq-nesting-set', 1],
            ['eq-lentera-retro', 1],
        ] as [$eqId, $qty]) {
            BookingItem::create([
                'id' => (string) Str::uuid(),
                'booking_id' => $b2->id,
                'equipment_id' => $eqId,
                'qty' => $qty,
                'unit_price' => 0,
                'condition' => 'OK',
            ]);
        }

        // RR-DEMO-003: RETURNED, User: budi@demo.test (Awaiting inspection)
        $b3 = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-DEMO-003',
            'user_id' => $budi->id,
            'contact_name' => $budi->name,
            'contact_email' => $budi->email,
            'contact_phone' => $budi->phone ?: '081234567893',
            'start_date' => Carbon::parse('2026-10-24'),
            'end_date' => Carbon::parse('2026-10-26'),
            'days' => 3,
            'subtotal' => (35000 * 1 * 3) + (30000 * 1 * 3), // 195.000
            'deposit' => 100000,
            'protection' => false,
            'protection_fee' => 0,
            'total_price' => 195000 + 100000,
            'status' => 'RETURNED',
            'payment_status' => 'PAID',
            'paid_at' => Carbon::parse('2026-10-23 14:00:00'),
            'picked_up_at' => Carbon::parse('2026-10-24 08:30:00'),
            'returned_at' => Carbon::parse('2026-10-26 17:00:00'),
            'handover_note' => 'Alat diserahkan kembali oleh penyewa di gerai RimbaRent, menunggu inspeksi teknis.',
        ]);
        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b3->id,
            'equipment_id' => 'eq-tenda-2p',
            'qty' => 1,
            'unit_price' => 35000,
            'condition' => 'OK',
        ]);
        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b3->id,
            'equipment_id' => 'eq-sb-down',
            'qty' => 1,
            'unit_price' => 30000,
            'condition' => 'OK',
        ]);

        // RR-DEMO-004: COMPLETED with fines, User: user@demo.test
        $b4 = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-DEMO-004',
            'user_id' => $user->id,
            'contact_name' => $user->name,
            'contact_email' => $user->email,
            'contact_phone' => $user->phone ?: '081234567892',
            'start_date' => Carbon::parse('2026-10-15'),
            'end_date' => Carbon::parse('2026-10-17'),
            'days' => 3,
            'subtotal' => (15000 * 1 * 3) + (10000 * 1 * 3), // 75.000
            'deposit' => 35000,
            'protection' => false,
            'protection_fee' => 0,
            'total_price' => 75000 + 35000,
            'fine_total' => 20000,
            'status' => 'COMPLETED',
            'payment_status' => 'PAID',
            'paid_at' => Carbon::parse('2026-10-14 09:00:00'),
            'picked_up_at' => Carbon::parse('2026-10-15 08:00:00'),
            'returned_at' => Carbon::parse('2026-10-17 16:00:00'),
            'handover_note' => 'Inspeksi selesai: Flysheet sobek kecil di sudut (denda Rp20.000). Sisa deposit dikembalikan: Rp15.000.',
        ]);
        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b4->id,
            'equipment_id' => 'eq-flysheet-3x4',
            'qty' => 1,
            'unit_price' => 15000,
            'condition' => 'DAMAGED',
            'fine_amount' => 20000,
            'note' => 'Sobek 3cm pada sudut jahitan pengait.',
        ]);
        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b4->id,
            'equipment_id' => 'eq-headlamp-led',
            'qty' => 1,
            'unit_price' => 10000,
            'condition' => 'OK',
            'fine_amount' => 0,
        ]);

        // RR-DEMO-005: PENDING_PAYMENT, User: budi@demo.test (Holds stock)
        Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-DEMO-005',
            'user_id' => $budi->id,
            'contact_name' => $budi->name,
            'contact_email' => $budi->email,
            'contact_phone' => $budi->phone ?: '081234567893',
            'start_date' => Carbon::parse('2026-11-15'),
            'end_date' => Carbon::parse('2026-11-17'),
            'days' => 3,
            'package_id' => 'pkg-solo',
            'package_qty' => 1,
            'subtotal' => 75000 * 3,
            'deposit' => 100000,
            'protection' => true,
            'protection_fee' => 22500,
            'total_price' => 225000 + 100000 + 22500,
            'status' => 'PENDING_PAYMENT',
            'payment_status' => 'UNPAID',
            'expires_at' => Carbon::now('Asia/Jakarta')->addMinutes(45),
        ]);

        // RR-DEMO-006: CONFIRMED with PENDING CancelRequest, User: user@demo.test
        $b6 = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-DEMO-006',
            'user_id' => $user->id,
            'contact_name' => $user->name,
            'contact_email' => $user->email,
            'contact_phone' => $user->phone ?: '081234567892',
            'start_date' => Carbon::parse('2026-11-20'),
            'end_date' => Carbon::parse('2026-11-22'),
            'days' => 3,
            'subtotal' => 35000 * 2 * 3, // 210.000
            'deposit' => 100000,
            'protection' => true,
            'protection_fee' => 21000,
            'total_price' => 210000 + 100000 + 21000,
            'status' => 'CONFIRMED',
            'payment_status' => 'PAID',
            'paid_at' => Carbon::parse('2026-10-25 11:00:00'),
        ]);
        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b6->id,
            'equipment_id' => 'eq-tenda-2p',
            'qty' => 2,
            'unit_price' => 35000,
            'condition' => 'OK',
        ]);
        CancelRequest::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b6->id,
            'reason' => 'Ada musibah keluarga mendadak, tidak memungkinkan untuk berangkat camping.',
            'status' => 'PENDING',
            'refund_amount' => 0,
        ]);

        // RR-DEMO-007: CANCELLED (Approved), User: budi@demo.test
        $b7 = Booking::create([
            'id' => (string) Str::uuid(),
            'code' => 'RR-DEMO-007',
            'user_id' => $budi->id,
            'contact_name' => $budi->name,
            'contact_email' => $budi->email,
            'contact_phone' => $budi->phone ?: '081234567893',
            'start_date' => Carbon::parse('2026-11-25'),
            'end_date' => Carbon::parse('2026-11-27'),
            'days' => 3,
            'subtotal' => 50000 * 1 * 3, // 150.000
            'deposit' => 75000,
            'protection' => true,
            'protection_fee' => 15000,
            'total_price' => 150000 + 75000 + 15000,
            'status' => 'CANCELLED',
            'payment_status' => 'REFUNDED',
            'paid_at' => Carbon::parse('2026-10-20 10:00:00'),
        ]);
        BookingItem::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b7->id,
            'equipment_id' => 'eq-tenda-4p',
            'qty' => 1,
            'unit_price' => 50000,
            'condition' => 'OK',
        ]);
        CancelRequest::create([
            'id' => (string) Str::uuid(),
            'booking_id' => $b7->id,
            'reason' => 'Jadwal cuti tahunan kantor digeser, batal berangkat.',
            'status' => 'APPROVED',
            'refund_amount' => 240000,
            'admin_note' => 'Pembatalan disetujui sesuai klausul proteksi sewa > 3 hari. Refund 100% diproses.',
            'decided_by_id' => $staff->id,
            'decided_at' => Carbon::parse('2026-10-22 14:30:00'),
        ]);

        $this->command->info('✓ 7 Demo Bookings seeded (RR-DEMO-001 through RR-DEMO-007)');

        // 7. Seed Initial Activity Logs
        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => $admin->id,
            'action' => 'SYSTEM_INITIALIZED',
            'entity' => 'System',
            'entity_id' => 'SYSTEM',
            'detail' => 'Inisialisasi sistem RimbaRent Laravel dan seed data awal.',
        ]);

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => $staff->id,
            'action' => 'CANCEL_APPROVED',
            'entity' => 'Booking',
            'entity_id' => $b7->id,
            'detail' => 'Menyetujui pembatalan booking RR-DEMO-007 dengan refund penuh Rp240.000.',
        ]);

        $this->command->info('✓ Activity logs seeded');
        $this->command->info('Database seeding successfully finished!');
    }
}
