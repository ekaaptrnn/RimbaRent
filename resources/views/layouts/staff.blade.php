<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Staff & Admin - RimbaRent')</title>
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
                            500: '#2F5D3A',
                            600: '#264E30',
                            700: '#1F3F27',
                            800: '#18311E',
                            900: '#112215',
                        },
                        cream: {
                            50: '#FDFCF9',
                            100: '#FBF9F4',
                            200: '#F5F1E8',
                            300: '#EDE4D4',
                        },
                        rimbaAccent: {
                            500: '#E07A2F',
                            600: '#C76621',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAF9;
            color: #1A2E20;
        }
    </style>
    @stack('styles')
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Sidebar Desktop -->
    <aside class="hidden md:flex flex-col w-64 bg-forest-900 text-cream-100 border-r border-forest-800 flex-shrink-0">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-forest-800 gap-3">
            <div class="w-10 h-10 rounded-xl bg-forest-600 flex items-center justify-center text-white shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11"/></svg>
            </div>
            <div>
                <span class="text-xl font-extrabold text-white tracking-tight">Rimba<span class="text-rimbaAccent-500">Rent</span></span>
                <span class="block text-[10px] font-bold text-forest-300 uppercase tracking-widest">{{ auth()->user()->role }} PANEL</span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5 text-sm font-semibold">
            <div class="px-3 pb-2 text-[10px] uppercase font-bold tracking-wider text-forest-400">Operasional</div>

            <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.dashboard') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>

            <a href="{{ route('staff.bookings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.bookings.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Transaksi & Sewa
            </a>

            <a href="{{ route('staff.cancels.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.cancels.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pembatalan Sewa
            </a>

            <a href="{{ route('staff.inspections.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.inspections.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Inspeksi Pengembalian
            </a>

            <div class="pt-4 px-3 pb-2 text-[10px] uppercase font-bold tracking-wider text-forest-400">Master Data</div>

            <a href="{{ route('staff.equipments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.equipments.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Katalog Alat
            </a>

            <a href="{{ route('staff.articles.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.articles.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                Artikel & Edukasi
            </a>
            <a href="{{ route('staff.packages.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.packages.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">Kelola Paket</a>
            <a href="{{ route('staff.maintenance.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.maintenance.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">Antrean Perawatan</a>
            <a href="{{ route('staff.payments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.payments.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">Verifikasi Pembayaran</a>

            <a href="{{ route('staff.reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('staff.reports.*') ? 'bg-forest-700 text-white shadow-sm' : 'text-cream-300 hover:bg-forest-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Laporan & Grafik
            </a>

            @if(auth()->user()->isAdmin())
                <div class="pt-4 px-3 pb-2 text-[10px] uppercase font-bold tracking-wider text-purple-300">Khusus Administrator</div>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-purple-800 text-white shadow-sm' : 'text-purple-200 hover:bg-purple-900 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Kelola Pengguna
                </a>

                <a href="{{ route('admin.logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.logs.*') ? 'bg-purple-800 text-white shadow-sm' : 'text-purple-200 hover:bg-purple-900 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Log Aktivitas
                </a>
            @endif
        </nav>

        <!-- User info & Logout -->
        <div class="p-4 border-t border-forest-800 flex items-center justify-between">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-9 h-9 rounded-xl bg-forest-700 text-white font-bold flex items-center justify-center text-xs flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="truncate text-xs">
                    <div class="font-bold text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-forest-400 font-semibold">{{ auth()->user()->role }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="p-2 text-forest-400 hover:text-red-400 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Topbar -->
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-4 sm:px-6 z-10 flex-shrink-0">
            <div class="flex items-center gap-3">
                <button id="staffMobileBtn" class="md:hidden p-2 rounded-xl text-gray-700 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-bold text-gray-900 truncate">@yield('page_title', 'Panel Staff RimbaRent')</h1>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-gray-200 text-gray-700 hover:border-forest-500 hover:text-forest-700 text-xs font-bold transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Lihat Web Publik
                </a>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            <!-- Toast alerts -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-semibold">{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Mobile Drawer for Staff -->
    <div id="staffMobileMenu" class="fixed inset-0 z-50 bg-black/50 hidden md:hidden">
        <div class="w-72 bg-forest-900 h-full p-4 overflow-y-auto text-cream-100 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-forest-800 mb-4">
                    <span class="text-lg font-bold text-white">Rimba<span class="text-rimbaAccent-500">Rent</span> Panel</span>
                    <button id="closeStaffMenu" class="text-gray-400 hover:text-white">&times;</button>
                </div>
                <nav class="space-y-2 text-sm font-semibold">
                    <a href="{{ route('staff.dashboard') }}" class="block py-2 text-cream-200">Dashboard</a>
                    <a href="{{ route('staff.bookings.index') }}" class="block py-2 text-cream-200">Transaksi & Sewa</a>
                    <a href="{{ route('staff.cancels.index') }}" class="block py-2 text-cream-200">Pembatalan</a>
                    <a href="{{ route('staff.inspections.index') }}" class="block py-2 text-cream-200">Inspeksi</a>
                    <a href="{{ route('staff.equipments.index') }}" class="block py-2 text-cream-200">Katalog Alat</a>
                    <a href="{{ route('staff.articles.index') }}" class="block py-2 text-cream-200">Artikel</a>
                    <a href="{{ route('staff.packages.index') }}" class="block py-2 text-cream-200">Kelola Paket</a>
                    <a href="{{ route('staff.maintenance.index') }}" class="block py-2 text-cream-200">Perawatan Alat</a>
                    <a href="{{ route('staff.payments.index') }}" class="block py-2 text-cream-200">Verifikasi Pembayaran</a>
                    <a href="{{ route('staff.reports.index') }}" class="block py-2 text-cream-200">Laporan</a>
                    @if(auth()->user()->isAdmin())
                        <hr class="my-2 border-forest-800">
                        <a href="{{ route('admin.users.index') }}" class="block py-2 text-purple-300">Kelola Pengguna</a>
                        <a href="{{ route('admin.logs.index') }}" class="block py-2 text-purple-300">Log Aktivitas</a>
                    @endif
                </nav>
            </div>
            <div class="pt-4 border-t border-forest-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left py-2 font-bold text-red-400">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const staffMobileBtn = document.getElementById('staffMobileBtn');
        const staffMobileMenu = document.getElementById('staffMobileMenu');
        const closeStaffMenu = document.getElementById('closeStaffMenu');
        if (staffMobileBtn && staffMobileMenu && closeStaffMenu) {
            staffMobileBtn.addEventListener('click', () => staffMobileMenu.classList.remove('hidden'));
            closeStaffMenu.addEventListener('click', () => staffMobileMenu.classList.add('hidden'));
        }
    </script>
    @stack('scripts')
</body>
</html>
