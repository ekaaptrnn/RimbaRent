<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RimbaRent - Persewaan Alat Camping & Outdoor Terbaik')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            50: '#F0F6F2',
                            100: '#DCE8DE',
                            200: '#BCD3BF',
                            500: '#2F5D3A', // Primary forest green
                            600: '#264E30',
                            700: '#1F3F27',
                            800: '#18311E',
                            900: '#112215',
                        },
                        cream: {
                            50: '#FDFCF9',
                            100: '#FBF9F4',
                            200: '#F5F1E8', // Primary cream
                            300: '#EDE4D4',
                            400: '#E4D6BE',
                        },
                        rimbaAccent: {
                            50: '#FCF4EC',
                            100: '#F8E3D2',
                            500: '#E07A2F', // Orange accent
                            600: '#C76621',
                            700: '#A45217',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F6F0;
            color: #172B1E;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }
        .font-mono-tech {
            font-family: 'JetBrains Mono', monospace;
        }
        /* Topographic contour pattern */
        .bg-topo-subtle {
            background-image: radial-gradient(#18311E 0.75px, transparent 0.75px), radial-gradient(#18311E 0.75px, #F8F6F0 0.75px);
            background-size: 30px 30px;
            background-position: 0 0, 15px 15px;
            background-opacity: 0.05;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen">
    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-[#18311E] flex items-center justify-center text-white shadow-md border border-forest-700 group-hover:bg-forest-600 transition">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l7-4 7 4v14M10 21V12h4v9"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-2xl font-black text-forest-900 tracking-tight leading-none block">Rimba<span class="text-rimbaAccent-500">Rent</span></span>
                        <span class="text-[9px] font-mono-tech font-bold text-forest-700 tracking-widest block uppercase mt-0.5">OUTFITTER & EXPEDITION GEAR</span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-gray-700">
                    <a href="{{ route('home') }}" class="hover:text-forest-600 transition {{ request()->routeIs('home') ? 'text-forest-600 font-bold' : '' }}">Beranda</a>
                    <a href="{{ route('catalog.index') }}" class="hover:text-forest-600 transition {{ request()->routeIs('catalog.*') ? 'text-forest-600 font-bold' : '' }}">Katalog Alat</a>
                    <a href="{{ route('packages.index') }}" class="hover:text-forest-600 transition {{ request()->routeIs('packages.*') ? 'text-forest-600 font-bold' : '' }}">Paket Hemat</a>
                    <a href="{{ route('articles.index') }}" class="hover:text-forest-600 transition {{ request()->routeIs('articles.*') ? 'text-forest-600 font-bold' : '' }}">Artikel & Tips</a>
                    <a href="{{ route('contact.index') }}" class="hover:text-forest-600 transition {{ request()->routeIs('contact.*') ? 'text-forest-600 font-bold' : '' }}">Kontak</a>
                    <a href="{{ route('check-booking.index') }}" class="text-rimbaAccent-600 hover:text-rimbaAccent-700 transition flex items-center gap-1.5 {{ request()->routeIs('check-booking.*') ? 'font-bold' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Cek Booking
                    </a>
                </nav>

                <!-- Auth Buttons / User Menu -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <div class="relative group">
                            <button class="flex items-center gap-3 py-1.5 px-3 rounded-xl border border-gray-200 hover:border-forest-500 transition bg-white text-left">
                                <div class="w-8 h-8 rounded-lg bg-forest-100 text-forest-700 font-bold flex items-center justify-center text-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                                <div class="hidden lg:block text-xs">
                                    <div class="font-bold text-gray-900 leading-tight">{{ auth()->user()->name }}</div>
                                    <div class="text-gray-500 text-[10px] uppercase font-semibold">{{ auth()->user()->role }}</div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-forest-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div class="absolute right-0 top-full w-52 pt-2 hidden group-hover:block group-focus-within:block z-50">
    <div class="bg-white rounded-xl shadow-xl border border-gray-100 py-2">
                                @if(auth()->user()->isStaffOrAdmin())
                                    <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-forest-700 hover:bg-forest-50">
                                        <svg class="w-4 h-4 text-forest-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                        Panel Staff
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-purple-700 hover:bg-purple-50">
                                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                            Kelola Pengguna
                                        </a>
                                    @endif
                                    <hr class="my-1 border-gray-100">
                                @endif

                                @if(auth()->user()->isUser())
                                    <a href="{{ route('user.profile') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-gray-700 hover:bg-forest-50 hover:text-forest-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        Profil Akun
                                    </a>
                                    <a href="{{ route('user.bookings.history') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-gray-700 hover:bg-forest-50 hover:text-forest-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        Riwayat Sewa
                                    </a>
                                    <hr class="my-1 border-gray-100">
                                @endif

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Keluar
                                    </button>
                                </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-forest-700 hover:text-forest-900 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-forest-600 hover:bg-forest-700 text-white text-sm font-bold shadow-md shadow-forest-600/20 transition">
                            Daftar
                        </a>
                    @endauth

                    <a href="{{ route('reservation.index') }}" class="px-5 py-2.5 rounded-xl bg-rimbaAccent-500 hover:bg-rimbaAccent-600 text-white text-sm font-bold shadow-md shadow-rimbaAccent-500/20 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Sewa Sekarang
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center md:hidden">
                    <button id="mobileMenuBtn" aria-label="Buka menu navigasi" class="p-2 rounded-xl text-gray-700 hover:bg-gray-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 bg-white px-4 pt-3 pb-6 space-y-3">
            <a href="{{ route('home') }}" class="block py-2 text-sm font-semibold text-gray-800">Beranda</a>
            <a href="{{ route('catalog.index') }}" class="block py-2 text-sm font-semibold text-gray-800">Katalog Alat</a>
            <a href="{{ route('packages.index') }}" class="block py-2 text-sm font-semibold text-gray-800">Paket Hemat</a>
            <a href="{{ route('articles.index') }}" class="block py-2 text-sm font-semibold text-gray-800">Artikel & Tips</a>
            <a href="{{ route('contact.index') }}" class="block py-2 text-sm font-semibold text-gray-800">Kontak</a>
            <a href="{{ route('check-booking.index') }}" class="block py-2 text-sm font-bold text-rimbaAccent-600">Cek Status Booking</a>
            <div class="pt-3 border-t border-gray-100 space-y-2">
                @auth
                    <div class="px-2 py-1 text-xs font-bold text-gray-500 uppercase">{{ auth()->user()->name }} ({{ auth()->user()->role }})</div>
                    @if(auth()->user()->isStaffOrAdmin())
                        <a href="{{ route('staff.dashboard') }}" class="block py-2 text-sm font-bold text-forest-700">Panel Staff</a>
                    @else
                        <a href="{{ route('user.profile') }}" class="block py-2 text-sm font-semibold text-gray-800">Profil Saya</a>
                        <a href="{{ route('user.bookings.history') }}" class="block py-2 text-sm font-semibold text-gray-800">Riwayat Booking</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="block w-full text-left py-2 text-sm font-bold text-red-600">Keluar</button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <a href="{{ route('login') }}" class="text-center py-2.5 rounded-xl border border-gray-200 text-sm font-bold text-gray-800">Masuk</a>
                        <a href="{{ route('register') }}" class="text-center py-2.5 rounded-xl bg-forest-600 text-white text-sm font-bold">Daftar</a>
                    </div>
                @endauth
                <a href="{{ route('reservation.index') }}" class="block text-center py-3 rounded-xl bg-rimbaAccent-500 text-white font-bold text-sm shadow-md">
                    Sewa Sekarang
                </a>
            </div>
        </div>
    </header>

    <!-- Global Toast / Alert Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full no-print">
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="text-sm font-bold">Harap periksa kembali form berikut:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 pl-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-forest-900 text-cream-100 pt-16 pb-12 border-t border-forest-800 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <!-- Col 1: Brand Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-forest-800 border border-forest-700 flex items-center justify-center text-emerald-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l7-4 7 4v14M10 21V12h4v9"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-2xl font-black text-white tracking-tight leading-none block">Rimba<span class="text-rimbaAccent-500">Rent</span></span>
                            <span class="text-[9px] font-mono-tech text-forest-400 tracking-wider block uppercase mt-0.5">OUTFITTER & EXPEDITION GEAR</span>
                        </div>
                    </div>
                    <p class="text-xs text-cream-300 leading-relaxed font-normal">
                        Layanan persewaan alat camping dan ekspedisi pendakian gunung di Indonesia. Unit steril, teruji cuaca gunung tropis, dengan sistem escrow deposit aman dan garansi refund 100%.
                    </p>
                    <div class="flex items-center gap-2 text-forest-400 text-xs font-mono-tech">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>BASECAMP: BUKA SETIAP HARI 08.00 - 21.00 WIB</span>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Navigasi Cepat</h3>
                    <ul class="space-y-2.5 text-sm text-cream-300">
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-rimbaAccent-500 transition">Katalog Perlengkapan</a></li>
                        <li><a href="{{ route('packages.index') }}" class="hover:text-rimbaAccent-500 transition">Paket Camping Hemat</a></li>
                        <li><a href="{{ route('reservation.index') }}" class="hover:text-rimbaAccent-500 transition">Form Reservasi Online</a></li>
                        <li><a href="{{ route('check-booking.index') }}" class="hover:text-rimbaAccent-500 transition">Cek Tiket / Kartu Booking</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-rimbaAccent-500 transition">Panduan & Tips Outdoor</a></li>
                    </ul>
                </div>

                <!-- Col 3: Policy & Trust -->
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Kebijakan Sewa</h3>
                    <ul class="space-y-2.5 text-sm text-cream-300">
                        <li><span class="text-cream-400 font-medium">Proteksi Sewa (Add-on 10%)</span>: Perlindungan refund s/d 100% jika mendadak batal.</li>
                        <li><span class="text-cream-400 font-medium">Uang Jaminan (Deposit)</span>: Dikembalikan utuh setelah inspeksi alat selesai.</li>
                        <li><span class="text-cream-400 font-medium">Kondisi Alat</span>: Bersih, kering, & siap pasang sebelum diserahkan.</li>
                    </ul>
                </div>

                <!-- Col 4: Store & Contact -->
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Kontak & Basecamp</h3>
                    <p class="text-sm text-cream-300 mb-2">
                        Jl. Raya Hutan Rimba No. 45, Kawasan Wisata Alam, Indonesia
                    </p>
                    <p class="text-sm text-cream-300 mb-2">
                        <strong class="text-white">WhatsApp:</strong> +62 812-3456-7890
                    </p>
                    <p class="text-sm text-cream-300">
                        <strong class="text-white">Email:</strong> halo@rimbarent.test
                    </p>
                </div>
            </div>

            <div class="pt-8 border-t border-forest-800 text-center text-xs text-cream-400 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p>&copy; {{ date('Y') }} RimbaRent. Hak Cipta Dilindungi Undang-Undang.</p>
                <p class="text-cream-400">Dibuat untuk praktikum persewaan outdoor - Prioritas Stabil, Cepat & Terpercaya.</p>
            </div>
        </div>
    </footer>

    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
