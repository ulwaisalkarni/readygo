@extends('readygo.layout')

@section('content')
<div class="px-6 md:px-0 pt-3" x-data="{ showCreateModal: false }">
    <!-- Header Sapaan & Ringkasan -->
    <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-5 md:p-7 shadow-xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-3 py-1 rounded-full bg-[#D57A40]/15 text-[#D57A40] mb-2">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Kesiapan Barang Hari Ini: {{ $totalItems ? round(($totalChecked / $totalItems) * 100) : 0 }}%
            </span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#4A3A33]">Halo, {{ $shortName }}!</h1>
            <p class="text-xs md:text-sm text-[#6D5B52] mt-1">
                Jangan tinggalkan aku — cek seluruh perlengkapanmu sebelum berangkat.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <form action="{{ route('rg.search') }}" method="GET" class="flex-1 sm:w-64">
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" placeholder="Cari barang atau aktivitas..."
                           class="w-full bg-[#F0DCC7]/60 rounded-2xl pl-10 pr-4 py-2.5 text-xs md:text-sm placeholder-stone-500 focus:outline-none focus:ring-2 focus:ring-[#D57A40]">
                </div>
            </form>

            <button type="button" @click="showCreateModal = true"
                    class="bg-[#D57A40] hover:bg-[#bf6831] text-white font-bold text-xs md:text-sm px-4 py-2.5 rounded-2xl flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Aktivitas Baru</span>
            </button>
        </div>
    </div>

    <!-- Section Kategori Aktivitas -->
    <div class="flex items-center justify-between mt-7 mb-3.5">
        <div>
            <h2 class="text-base md:text-lg font-extrabold text-[#4A3A33]">Kategori Aktivitas</h2>
            <p class="text-[11px] md:text-xs text-[#6D5B52]">Pilih aktivitas untuk mulai mengecek daftar barang bawaan</p>
        </div>
        <span class="text-xs font-bold text-[#6D5B52] bg-[#FAF1E6] px-3 py-1 rounded-full border border-[#4A3A33]/10">
            {{ $categories->count() }} Aktivitas
        </span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5 md:gap-4">
        @foreach($categories as $category)
        @php
            $catTotal = $category->items->count();
            $catChecked = $category->items->where('is_checked', true)->count();
            $catPct = $catTotal > 0 ? round(($catChecked / $catTotal) * 100) : 0;
            $isReady = $catTotal > 0 && $catChecked === $catTotal;
        @endphp
        <a href="{{ route('rg.checklist', $category->slug) }}"
           class="{{ $category->is_full_width ? 'col-span-2 md:col-span-1' : 'col-span-1' }} bg-[#4A3A33] hover:bg-[#3a2d27] rounded-[24px] p-4 md:p-5 flex flex-col justify-between min-h-[155px] md:min-h-[175px] shadow-md hover:-translate-y-1 transition group relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center">
                    <i data-lucide="{{ $category->icon }}" class="w-5 h-5 text-white group-hover:scale-110 transition"></i>
                </div>
                @if($isReady)
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                        Siap 100%
                    </span>
                @elseif($category->departure_time)
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FFB070]/20 text-[#FFB070]">
                        ⏰ {{ $category->departure_time }}
                    </span>
                @endif
            </div>

            <div class="mt-4">
                <span class="text-sm md:text-base font-extrabold text-[#FFB070] block">{{ $category->name }}</span>
                <div class="flex items-center justify-between text-[11px] text-[#E6D5C7] mt-0.5">
                    <span>{{ $catChecked }}/{{ $catTotal }} barang</span>
                    <span class="font-bold">{{ $catPct }}%</span>
                </div>
                <div class="w-full h-1.5 bg-white/15 rounded-full overflow-hidden mt-2">
                    <div class="h-full {{ $isReady ? 'bg-emerald-400' : 'bg-[#FFB070]' }} rounded-full" style="width: {{ $catPct }}%"></div>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <!-- Bento Grid Bawah (Mengisi area kosong desktop dengan info aktif) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mt-7">
        <!-- Kolom Kiri: Sedang Dipersiapkan -->
        <div class="lg:col-span-7 bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-5 md:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm md:text-base font-extrabold text-[#4A3A33]">Sedang Dipersiapkan</h3>
                    <p class="text-[11px] text-[#6D5B52]">Aktivitas yang barangnya belum 100% lengkap</p>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">
                    {{ $inProgressCategories->count() }} Belum Lengkap
                </span>
            </div>

            <div class="space-y-3">
                @forelse($inProgressCategories as $inCat)
                @php
                    $missing = $inCat->items->where('is_checked', false);
                    $doneCount = $inCat->items->where('is_checked', true)->count();
                    $allCount = $inCat->items->count();
                @endphp
                <div class="bg-[#F0DCC7]/55 hover:bg-[#F0DCC7]/85 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#4A3A33] text-[#FFB070] flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $inCat->icon }}" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="text-sm font-extrabold text-[#4A3A33]">Persiapan {{ $inCat->name }}</h4>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white text-[#D57A40]">
                                    {{ $doneCount }}/{{ $allCount }}
                                </span>
                            </div>
                            <p class="text-[11px] text-[#6D5B52] mt-1">
                                Belum dicek:
                                <span class="font-semibold text-[#4A3A33]">
                                    {{ $missing->pluck('name')->take(3)->join(', ') }}{{ $missing->count() > 3 ? ' +' . ($missing->count() - 3) . ' lainnya' : '' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('rg.checklist', $inCat->slug) }}"
                       class="inline-flex items-center justify-center gap-1.5 bg-[#4A3A33] hover:bg-[#352924] text-[#FFB070] text-xs font-bold px-3.5 py-2 rounded-xl shrink-0 transition">
                        <span>Lanjutkan</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                @empty
                <div class="text-center py-8 bg-[#F0DCC7]/40 rounded-2xl">
                    <p class="text-sm font-bold text-[#4A3A33]">Semua aktivitas sudah siap 100%!</p>
                    <p class="text-xs text-[#6D5B52] mt-1">Tidak ada barang yang tertinggal saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Barang Prioritas Rawan Lupa & Riwayat Terakhir -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-5 md:p-6 shadow-xs">
                <div class="flex items-center justify-between mb-3.5">
                    <div>
                        <h3 class="text-sm md:text-base font-extrabold text-[#4A3A33]">Barang Rawan Tertinggal</h3>
                        <p class="text-[11px] text-[#6D5B52]">Klik item untuk langsung masuk ke checklist-nya</p>
                    </div>
                    <i data-lucide="alert-circle" class="w-5 h-5 text-[#D57A40]"></i>
                </div>

                <div class="space-y-2">
                    @forelse($uncheckedEssentials as $uItem)
                    <a href="{{ route('rg.checklist', $uItem->category->slug) }}"
                       class="flex items-center justify-between bg-white/80 hover:bg-white px-3.5 py-2.5 rounded-xl border border-[#4A3A33]/5 transition">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $uItem->is_essential ? 'bg-[#D57A40]' : 'bg-stone-400' }}"></span>
                            <span class="text-xs font-bold text-[#4A3A33]">{{ $uItem->name }}</span>
                            @if($uItem->is_essential)
                            <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-[#D57A40]/15 text-[#D57A40]">Wajib</span>
                            @endif
                        </div>
                        <span class="text-[11px] font-semibold text-[#6D5B52]">{{ $uItem->category->name }} →</span>
                    </a>
                    @empty
                    <p class="text-xs text-[#6D5B52]">Semua barang wajib sudah tercentang!</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-5 shadow-xs">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-extrabold text-[#4A3A33]">Selesai Terakhir</h3>
                    <a href="{{ route('rg.history') }}" class="text-[11px] font-bold text-[#D57A40] hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-2">
                    @foreach($recentHistories as $hist)
                    <div class="flex items-center justify-between text-xs py-1.5 border-b border-[#4A3A33]/5 last:border-0">
                        <span class="font-bold text-[#4A3A33]">{{ $hist->category_name }}</span>
                        <span class="text-[11px] text-[#6D5B52]">{{ $hist->completed_at->translatedFormat('d M Y') }} ({{ $hist->checked_count }}/{{ $hist->total_count }})</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Buat Aktivitas Baru -->
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center p-5 z-50">
        <div @click.away="showCreateModal = false" class="w-full max-w-md bg-[#FAF1E6] border border-[#4A3A33]/15 rounded-[28px] p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-[#4A3A33]">Buat Aktivitas Baru</h3>
                    <p class="text-xs text-[#6D5B52]">Tambahkan kategori checklist khusus versimu</p>
                </div>
                <button type="button" @click="showCreateModal = false" class="w-8 h-8 rounded-full bg-[#F0DCC7] flex items-center justify-center text-[#4A3A33]">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form action="{{ route('rg.category.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#4A3A33] mb-1">Nama Aktivitas</label>
                    <input type="text" name="name" required placeholder="Contoh: Mudik, Camping, Presentasi UAS"
                           class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#D57A40]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4A3A33] mb-1">Deskripsi Singkat</label>
                    <input type="text" name="subtitle" placeholder="Contoh: Pastikan berkas & alat presentasi lengkap"
                           class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-[#D57A40]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#4A3A33] mb-1">Pilih Ikon</label>
                        <select name="icon" class="w-full bg-white border border-stone-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-[#D57A40]">
                            <option value="compass">Kompas / Umum</option>
                            <option value="graduation-cap">Topi Wisuda / Kampus</option>
                            <option value="plane">Pesawat / Mudik</option>
                            <option value="tent">Tenda / Camping</option>
                            <option value="briefcase">Tas Kerja / Acara</option>
                            <option value="car">Kendaraan / Touring</option>
                            <option value="dumbbell">Olahraga / Futsal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#4A3A33] mb-1">Target Berangkat</label>
                        <input type="time" name="departure_time"
                               class="w-full bg-white border border-stone-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-[#D57A40]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4A3A33] mb-1">Salin Template Barang Dari (Opsional)</label>
                    <select name="template_slug" class="w-full bg-white border border-stone-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-[#D57A40]">
                        <option value="">-- Paket Dasar (Dompet, HP, Charger, Kunci) --</option>
                        @foreach($categories as $catOpt)
                        <option value="{{ $catOpt->slug }}">Salin dari {{ $catOpt->name }} ({{ $catOpt->items->count() }} barang)</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-2 flex gap-2.5">
                    <button type="button" @click="showCreateModal = false" class="flex-1 py-3 rounded-xl bg-[#F0DCC7] text-xs font-bold text-[#4A3A33]">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-[#4A3A33] text-xs font-bold text-[#FFB070] shadow">
                        Simpan & Buka
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection