<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ReadyGo — Berangkat tenang, tanpa ada yang tertinggal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #EFE0CE;
            background-image: radial-gradient(rgba(74, 58, 51, 0.06) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen text-[#4A3A33] antialiased">
    @php
        $route = Route::currentRouteName();
        $authUser = Auth::user();
        $displayName = $authUser ? $authUser->name : 'Ahmad Fulan';
        $initials = collect(explode(' ', trim($displayName)))
            ->filter()
            ->map(fn($w) => strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->join('');
    @endphp

    <div class="min-h-screen flex flex-col md:flex-row">
        @if(!isset($hideNav))
        <!-- Desktop Sidebar -->
        <aside class="hidden md:flex md:flex-col md:w-64 lg:w-72 md:fixed md:inset-y-0 bg-[#FAF1E6] border-r border-[#4A3A33]/10 p-6 justify-between z-30 shadow-xs">
            <div>
                <a href="{{ route('rg.home') }}" class="flex items-center gap-3 px-2">
                    <div class="w-10 h-10 rounded-2xl bg-[#4A3A33] flex items-center justify-center shadow-md">
                        <i data-lucide="compass" class="w-5 h-5 text-[#FFB070]"></i>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight block leading-none">
                            <span class="text-[#D57A40]">Ready</span><span class="text-[#4A3A33]">Go</span>
                        </span>
                        <span class="text-[11px] font-medium text-[#6D5B52]">Smart Departure Checklist</span>
                    </div>
                </a>

                <div class="mt-7 px-2">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#6D5B52]/70 mb-2">Menu Utama</p>
                </div>

                <nav class="space-y-1.5">
                    <a href="{{ route('rg.home') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition {{ in_array($route, ['rg.home', 'rg.checklist', 'rg.success']) ? 'bg-[#4A3A33] text-[#FFB070] shadow-md' : 'text-[#4A3A33] hover:bg-[#F0DCC7]/60' }}">
                        <i data-lucide="layout-grid" class="w-5 h-5"></i>
                        <span>Dashboard & Aktivitas</span>
                    </a>

                    <a href="{{ route('rg.search') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition {{ $route === 'rg.search' ? 'bg-[#4A3A33] text-[#FFB070] shadow-md' : 'text-[#4A3A33] hover:bg-[#F0DCC7]/60' }}">
                        <i data-lucide="search" class="w-5 h-5"></i>
                        <span>Pencarian Cepat</span>
                    </a>

                    <a href="{{ route('rg.history') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition {{ $route === 'rg.history' ? 'bg-[#4A3A33] text-[#FFB070] shadow-md' : 'text-[#4A3A33] hover:bg-[#F0DCC7]/60' }}">
                        <i data-lucide="history" class="w-5 h-5"></i>
                        <span>Riwayat Checklist</span>
                    </a>

                    <a href="{{ route('rg.profile') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition {{ $route === 'rg.profile' ? 'bg-[#4A3A33] text-[#FFB070] shadow-md' : 'text-[#4A3A33] hover:bg-[#F0DCC7]/60' }}">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                        <span>Profil & Statistik</span>
                    </a>
                </nav>
            </div>

            <div class="space-y-3">
                <div class="bg-[#F0DCC7]/60 border border-[#4A3A33]/10 rounded-2xl p-3.5">
                    <p class="text-[11px] font-bold text-[#4A3A33] flex items-center gap-1.5">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#D57A40]"></i> Tips Anti Lupa
                    </p>
                    <p class="text-[11px] text-[#6D5B52] mt-1 leading-relaxed">
                        Tandai barang krusial sebagai <strong>Wajib</strong> agar mendapat peringatan prioritas.
                    </p>
                </div>

                <div class="flex items-center justify-between bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-2xl p-3">
                    <a href="{{ route('rg.profile') }}" class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-[#D57A40] text-white font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-bold text-[#4A3A33] leading-tight truncate">{{ $displayName }}</p>
                            <p class="text-[10px] text-[#6D5B52] truncate">{{ $authUser->email ?? 'Kelompok 6 • UAS MPTI' }}</p>
                        </div>
                    </a>
                    <form action="{{ route('rg.logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar Akun" class="p-1.5 rounded-lg hover:bg-red-50 text-[#4A3A33] hover:text-red-600 transition cursor-pointer">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        @endif

        <!-- Area Konten -->
        <div class="flex-1 flex flex-col min-h-screen {{ !isset($hideNav) ? 'md:pl-64 lg:pl-72' : '' }}">
            @if(!isset($hideHeader))
            <!-- Mobile Header -->
            <header class="md:hidden px-6 pt-6 pb-2 flex items-center justify-between">
                <a href="{{ route('rg.home') }}" class="p-1.5 rounded-lg hover:bg-black/5">
                    <i data-lucide="layout-grid" class="w-6 h-6 text-[#4A3A33]"></i>
                </a>
                <a href="{{ route('rg.home') }}" class="text-xl font-extrabold tracking-tight">
                    <span class="text-[#D57A40]">Ready</span><span class="text-[#4A3A33]">Go</span>
                </a>
                <a href="{{ route('rg.profile') }}" class="p-1.5 rounded-lg hover:bg-black/5">
                    <i data-lucide="user" class="w-6 h-6 text-[#4A3A33]"></i>
                </a>
            </header>

            <!-- Desktop Top Bar -->
            <header class="hidden md:flex items-center justify-between px-8 py-3.5 bg-[#FAF1E6]/85 backdrop-blur-md border-b border-[#4A3A33]/10 sticky top-0 z-20">
                <div class="flex items-center gap-2 text-xs font-semibold text-[#6D5B52]">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('rg.history') }}" class="text-xs font-bold text-[#4A3A33] hover:text-[#D57A40] px-3 py-1.5 rounded-full bg-[#F0DCC7]/70 transition">
                        Riwayat
                    </a>
                    <a href="{{ route('rg.profile') }}" class="flex items-center gap-2 bg-[#4A3A33] text-[#FFB070] px-3.5 py-1.5 rounded-full shadow-xs transition">
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                        <span class="text-xs font-bold">{{ $displayName }}</span>
                    </a>
                </div>
            </header>
            @endif

            <main class="flex-1 w-full {{ !isset($hideNav) ? 'max-w-6xl mx-auto pb-28 md:pb-12 md:px-8 md:pt-6' : '' }}">
                @yield('content')
            </main>
        </div>

        @if(!isset($hideNav))
        <!-- Mobile Bottom Nav -->
        <nav class="md:hidden fixed bottom-4 left-1/2 -translate-x-1/2 w-[92%] max-w-[400px] bg-white rounded-[28px] shadow-xl px-6 py-2.5 flex items-center justify-between z-40 border border-black/5">
            <a href="{{ route('rg.home') }}" class="flex flex-col items-center relative {{ in_array($route, ['rg.home', 'rg.checklist']) ? '-mt-7' : '' }}">
                <div class="{{ in_array($route, ['rg.home', 'rg.checklist']) ? 'w-12 h-12 rounded-full bg-white border-4 border-[#F0DCC7] shadow-md flex items-center justify-center' : 'p-1' }}">
                    <i data-lucide="home" class="w-5 h-5 {{ in_array($route, ['rg.home', 'rg.checklist']) ? 'text-[#4A3A33]' : 'text-stone-400' }}"></i>
                </div>
                <span class="text-[11px] mt-0.5 {{ in_array($route, ['rg.home', 'rg.checklist']) ? 'font-bold text-[#4A3A33]' : 'text-stone-400' }}">Home</span>
            </a>

            <a href="{{ route('rg.search') }}" class="flex flex-col items-center relative {{ $route === 'rg.search' ? '-mt-7' : '' }}">
                <div class="{{ $route === 'rg.search' ? 'w-12 h-12 rounded-full bg-white border-4 border-[#F0DCC7] shadow-md flex items-center justify-center' : 'p-1' }}">
                    <i data-lucide="search" class="w-5 h-5 {{ $route === 'rg.search' ? 'text-[#4A3A33]' : 'text-stone-400' }}"></i>
                </div>
                <span class="text-[11px] mt-0.5 {{ $route === 'rg.search' ? 'font-bold text-[#4A3A33]' : 'text-stone-400' }}">Search</span>
            </a>

            <a href="{{ route('rg.history') }}" class="flex flex-col items-center relative {{ $route === 'rg.history' ? '-mt-7' : '' }}">
                <div class="{{ $route === 'rg.history' ? 'w-12 h-12 rounded-full bg-white border-4 border-[#F0DCC7] shadow-md flex items-center justify-center' : 'p-1' }}">
                    <i data-lucide="send" class="w-5 h-5 {{ $route === 'rg.history' ? 'text-[#4A3A33]' : 'text-stone-400' }}"></i>
                </div>
                <span class="text-[11px] mt-0.5 {{ $route === 'rg.history' ? 'font-bold text-[#4A3A33]' : 'text-stone-400' }}">History</span>
            </a>

            <a href="{{ route('rg.profile') }}" class="flex flex-col items-center relative {{ $route === 'rg.profile' ? '-mt-7' : '' }}">
                <div class="{{ $route === 'rg.profile' ? 'w-12 h-12 rounded-full bg-white border-4 border-[#F0DCC7] shadow-md flex items-center justify-center' : 'p-1' }}">
                    <i data-lucide="user" class="w-5 h-5 {{ $route === 'rg.profile' ? 'text-[#4A3A33]' : 'text-stone-400' }}"></i>
                </div>
                <span class="text-[11px] mt-0.5 {{ $route === 'rg.profile' ? 'font-bold text-[#4A3A33]' : 'text-stone-400' }}">Profile</span>
            </a>
        </nav>
        @endif
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>