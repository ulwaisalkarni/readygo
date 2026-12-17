@extends('readygo.layout', ['hideNav' => true, 'hideHeader' => true])

@section('content')
<div class="min-h-screen flex flex-col">
    <!-- Top Navbar -->
    <header class="w-full max-w-6xl mx-auto px-6 py-5 flex items-center justify-between gap-4">
        <a href="{{ route('rg.landing') }}" class="flex items-center gap-3">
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

        <div class="flex items-center gap-2.5">
            @auth
                <a href="{{ route('rg.home') }}"
                   class="px-5 py-2.5 rounded-2xl bg-[#4A3A33] hover:bg-[#3A2C26] text-[#FFB070] text-xs font-extrabold shadow-sm transition">
                    Buka Dashboard →
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="px-4 py-2.5 rounded-2xl bg-[#FAF1E6] hover:bg-[#F0DCC7] border border-[#4A3A33]/10 text-[#4A3A33] text-xs font-bold transition">
                    Masuk
                </a>
                <form action="{{ route('rg.demo.login') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2.5 rounded-2xl bg-[#D57A40] hover:bg-[#BE6831] text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                        Coba Demo
                    </button>
                </form>
            @endauth
        </div>
    </header>

    <!-- Hero -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-6 py-8 md:py-14 space-y-14">
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FAF1E6] border border-[#4A3A33]/10 text-[11px] font-extrabold text-[#B55F29]">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#D57A40]"></i>
                    {{ $categoryCount ?? 5 }} Kategori Aktivitas Siap Pakai
                </span>

                <h1 class="text-3xl md:text-5xl font-extrabold text-[#4A3A33] leading-[1.12] tracking-tight">
                    Jangan ada lagi barang <span class="text-[#D57A40]">penting</span> yang tertinggal.
                </h1>

                <p class="text-sm md:text-base text-[#6D5B52] leading-relaxed max-w-lg">
                    ReadyGo membantu kamu menyiapkan perlengkapan sebelum berangkat kuliah, kerja, traveling, belanja, atau gym — lengkap dengan prioritas barang Wajib, pencarian cepat, dan riwayat kesiapan.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ route('rg.home') }}"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#4A3A33] hover:bg-[#3A2C26] text-[#FFB070] text-xs font-extrabold shadow-md transition">
                            Lanjut ke Dashboard
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#4A3A33] hover:bg-[#3A2C26] text-[#FFB070] text-xs font-extrabold shadow-md transition">
                            Mulai Sekarang
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <form action="{{ route('rg.demo.login') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#FAF1E6] hover:bg-[#F0DCC7] border border-[#4A3A33]/15 text-[#4A3A33] text-xs font-extrabold transition cursor-pointer">
                                <i data-lucide="play" class="w-4 h-4 text-[#D57A40]"></i>
                                Coba Akun Demo
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <!-- Preview Card Realistis -->
            <div class="lg:col-span-6">
                <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-[32px] p-6 shadow-xl space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-[#4A3A33] text-[#FFB070] flex items-center justify-center">
                                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-sm font-extrabold text-[#4A3A33]">Persiapan Kuliah</p>
                                <p class="text-[11px] font-semibold text-[#6D5B52]">Berangkat 08:00 • 7/9 barang siap</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#F0DCC7] text-[#B55F29] text-xs font-extrabold">78%</span>
                    </div>

                    <div class="h-2.5 w-full rounded-full bg-[#EFE0CE] overflow-hidden">
                        <div class="h-full w-[78%] rounded-full bg-gradient-to-r from-[#D57A40] to-[#FFB070]"></div>
                    </div>

                    <div class="space-y-2 pt-1">
                        <div class="flex items-center justify-between bg-[#F2E7D8] rounded-2xl px-4 py-2.5 text-xs">
                            <span class="flex items-center gap-2 font-bold text-[#6D5B52] line-through">
                                <i data-lucide="check-square" class="w-4 h-4 text-emerald-600"></i>
                                Laptop & Dompet
                            </span>
                            <span class="text-[10px] font-extrabold text-emerald-700">Siap</span>
                        </div>
                        <div class="flex items-center justify-between bg-[#F2E7D8] rounded-2xl px-4 py-2.5 text-xs">
                            <span class="flex items-center gap-2 font-bold text-[#6D5B52] line-through">
                                <i data-lucide="check-square" class="w-4 h-4 text-emerald-600"></i>
                                Kunci Motor & KTM
                            </span>
                            <span class="text-[10px] font-extrabold text-emerald-700">Siap</span>
                        </div>
                        <div class="flex items-center justify-between bg-white border border-[#D57A40]/30 rounded-2xl px-4 py-2.5 text-xs">
                            <span class="flex items-center gap-2 font-extrabold text-[#4A3A33]">
                                <i data-lucide="square" class="w-4 h-4 text-[#D57A40]"></i>
                                Charger
                                <span class="text-[9px] uppercase bg-[#D57A40]/15 text-[#B55F29] px-1.5 py-0.5 rounded-full">Wajib</span>
                            </span>
                            <span class="text-[10px] font-extrabold text-[#B55F29]">Belum dicek</span>
                        </div>
                    </div>

                    <div class="bg-[#4A3A33] text-[#FAF1E6] rounded-2xl px-4 py-3 flex items-center justify-between gap-3">
                        <span class="text-[11px] font-semibold">
                            <strong class="text-[#FFB070]">Peringatan:</strong> 1 barang Wajib belum dicentang
                        </span>
                        <i data-lucide="shield-alert" class="w-4 h-4 text-[#FFB070] shrink-0"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3 Fitur Utama -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-6 shadow-xs rg-card-hover">
                <div class="w-10 h-10 rounded-2xl bg-[#F0DCC7] text-[#D57A40] flex items-center justify-center mb-4">
                    <i data-lucide="layout-grid" class="w-5 h-5"></i>
                </div>
                <h2 class="text-sm font-extrabold text-[#4A3A33]">Checklist per Aktivitas</h2>
                <p class="text-xs text-[#6D5B52] mt-1.5 leading-relaxed">
                    Kelompokkan barang sesuai rutinitasmu dan tambahkan paket cepat seperti Hujan, Menginap, atau Presentasi dalam sekali klik.
                </p>
            </div>

            <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-6 shadow-xs rg-card-hover">
                <div class="w-10 h-10 rounded-2xl bg-[#F0DCC7] text-[#D57A40] flex items-center justify-center mb-4">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
                <h2 class="text-sm font-extrabold text-[#4A3A33]">Prioritas Barang Wajib</h2>
                <p class="text-xs text-[#6D5B52] mt-1.5 leading-relaxed">
                    Tandai barang krusial agar langsung muncul peringatan saat ada yang terlewat dan mudah disaring lewat Pencarian Cepat.
                </p>
            </div>

            <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-6 shadow-xs rg-card-hover">
                <div class="w-10 h-10 rounded-2xl bg-[#F0DCC7] text-[#D57A40] flex items-center justify-center mb-4">
                    <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                </div>
                <h2 class="text-sm font-extrabold text-[#4A3A33]">Riwayat & Statistik</h2>
                <p class="text-xs text-[#6D5B52] mt-1.5 leading-relaxed">
                    Pantau konsistensi kesiapanmu lewat grafik 7 hari terakhir, streak aktif, dan ulangi sesi lama lewat tombol Gunakan Lagi.
                </p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-6xl mx-auto px-6 py-6 border-t border-[#4A3A33]/10 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] font-semibold text-[#6D5B52]">
        <span>© {{ date('Y') }} ReadyGo — Smart Departure Checklist</span>
        <span>Kelompok 6 • UAS MPTI</span>
    </footer>
</div>
@endsection