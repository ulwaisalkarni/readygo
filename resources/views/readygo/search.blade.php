@extends('readygo.layout')

@section('content')
@php
    $searchableItems = $allItems->map(fn($item) => [
        'id' => $item->id,
        'name' => $item->name,
        'is_checked' => (bool) $item->is_checked,
        'is_essential' => (bool) $item->is_essential,
        'category_name' => $item->category->name ?? 'Umum',
        'category_slug' => $item->category->slug ?? '',
    ])->values();
@endphp

<div class="px-6 md:px-0 pt-3" x-data="{
    query: @js($q),
    selectedCategory: 'all',
    onlyUnchecked: false,
    onlyEssential: false,
    items: @js($searchableItems),
    get filteredItems() {
        const qLower = this.query.toLowerCase().trim();
        return this.items.filter(item => {
            const matchQuery = qLower === '' ||
                item.name.toLowerCase().includes(qLower) ||
                item.category_name.toLowerCase().includes(qLower);
            const matchCat = this.selectedCategory === 'all' || item.category_slug === this.selectedCategory;
            const matchUnchecked = !this.onlyUnchecked || !item.is_checked;
            const matchEssential = !this.onlyEssential || item.is_essential;
            return matchQuery && matchCat && matchUnchecked && matchEssential;
        });
    },
    async toggleItem(item) {
        const res = await fetch(`/checklist/${item.category_slug}/toggle/${item.id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            }
        });
        const data = await res.json();
        item.is_checked = data.checked;
    }
}">
    <!-- Header & Search Bar -->
    <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-5 md:p-7 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#4A3A33]">Pencarian Cepat</h1>
                <p class="text-xs md:text-sm text-[#6D5B52] mt-0.5">
                    Temukan barang di seluruh kategori dan centang langsung tanpa berpindah halaman
                </p>
            </div>
            <span class="text-xs font-bold text-[#D57A40] bg-[#D57A40]/10 px-3.5 py-1.5 rounded-full self-start md:self-auto">
                Menampilkan <span x-text="filteredItems.length"></span> dari {{ $allItems->count() }} barang
            </span>
        </div>

        <form action="{{ route('rg.search') }}" method="GET" class="relative">
            <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
            <input type="text" name="q" x-model="query" placeholder="Ketik nama barang atau aktivitas (misal: Charger, KTM, Kuliah)..."
                   class="w-full bg-white border border-[#4A3A33]/10 rounded-2xl pl-11 pr-24 py-3.5 text-xs md:text-sm placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-[#D57A40] shadow-xs">
            <button type="button" x-show="query !== ''" @click="query = ''"
                    class="absolute right-20 top-1/2 -translate-y-1/2 text-xs font-bold text-stone-400 hover:text-[#4A3A33] px-2">
                Reset
            </button>
            <button type="submit"
                    class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#4A3A33] hover:bg-[#352924] text-[#FFB070] text-xs font-bold px-3.5 py-2 rounded-xl transition">
                Simpan
            </button>
        </form>

        <!-- Quick Tags -->
        <div class="flex flex-wrap items-center gap-2 mt-3.5">
            <span class="text-[11px] font-bold text-[#6D5B52] mr-1">Saran Cepat:</span>
            @foreach($quickTags as $tag)
            <button type="button" @click="query = '{{ $tag }}'"
                    class="text-[11px] font-semibold px-3 py-1 rounded-full border transition cursor-pointer"
                    :class="query.toLowerCase() === '{{ strtolower($tag) }}' ? 'bg-[#4A3A33] text-[#FFB070] border-[#4A3A33]' : 'bg-white/90 hover:bg-white text-[#4A3A33] border-[#4A3A33]/10'">
                {{ $tag }}
            </button>
            @endforeach
        </div>
    </div>

    <!-- Bento Grid: Direktori Hasil (Kiri) + History & Filter (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6 items-start">
        <!-- Kolom Kiri: Hasil Pencarian Live -->
        <div class="lg:col-span-8 space-y-3">
            <!-- Filter Bar Kategori & Status -->
            <div class="flex flex-wrap items-center justify-between gap-2 bg-[#FAF1E6]/80 border border-[#4A3A33]/10 rounded-2xl p-2.5">
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="selectedCategory = 'all'"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer"
                            :class="selectedCategory === 'all' ? 'bg-[#4A3A33] text-[#FFB070]' : 'text-[#4A3A33] hover:bg-white'">
                        Semua
                    </button>
                    @foreach($categories as $cat)
                    <button type="button" @click="selectedCategory = '{{ $cat->slug }}'"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer"
                            :class="selectedCategory === '{{ $cat->slug }}' ? 'bg-[#4A3A33] text-[#FFB070]' : 'text-[#4A3A33] hover:bg-white'">
                        {{ $cat->name }}
                    </button>
                    @endforeach
                </div>

                <div class="flex items-center gap-2 px-1">
                    <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#4A3A33] cursor-pointer">
                        <input type="checkbox" x-model="onlyUnchecked" class="rounded accent-[#D57A40]">
                        <span>Belum Siap</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#D57A40] cursor-pointer">
                        <input type="checkbox" x-model="onlyEssential" class="rounded accent-[#D57A40]">
                        <span>Wajib</span>
                    </label>
                </div>
            </div>

            <!-- Daftar Barang -->
            <div class="space-y-2.5">
                <template x-for="item in filteredItems" :key="item.id">
                    <div class="bg-[#FAF1E6] hover:bg-white border border-[#4A3A33]/10 rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3 shadow-xs transition">
                        <label class="flex items-center gap-3.5 flex-1 cursor-pointer select-none">
                            <input type="checkbox" :checked="item.is_checked" @change="toggleItem(item)"
                                   class="w-5 h-5 rounded accent-[#263238] cursor-pointer">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-sm font-bold transition"
                                          :class="item.is_checked ? 'line-through text-stone-400' : 'text-[#4A3A33]'"
                                          x-text="item.name"></span>
                                    <span x-show="item.is_essential"
                                          class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-[#D57A40]/15 text-[#D57A40]">
                                        Wajib
                                    </span>
                                </div>
                                <span class="text-[11px] text-[#6D5B52]">
                                    Kategori: <strong class="text-[#4A3A33]" x-text="item.category_name"></strong>
                                </span>
                            </div>
                        </label>

                        <a :href="'/checklist/' + item.category_slug"
                           class="text-xs font-bold px-3 py-1.5 rounded-xl bg-[#F0DCC7]/70 hover:bg-[#4A3A33] text-[#4A3A33] hover:text-[#FFB070] transition shrink-0">
                            Buka →
                        </a>
                    </div>
                </template>

                <!-- State Kosong Jika Tidak Cocok -->
                <div x-show="filteredItems.length === 0" x-cloak
                     class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-8 text-center">
                    <p class="text-sm font-extrabold text-[#4A3A33]">Barang tidak ditemukan</p>
                    <p class="text-xs text-[#6D5B52] mt-1">
                        Coba ubah kata kunci atau reset filter kategori yang sedang aktif.
                    </p>
                    <button type="button" @click="query = ''; selectedCategory = 'all'; onlyUnchecked = false; onlyEssential = false"
                            class="mt-4 px-4 py-2 rounded-xl bg-[#4A3A33] text-[#FFB070] text-xs font-bold cursor-pointer">
                        Reset Semua Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: History Pencarian -->
        <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-20">
            <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-5 shadow-xs">
                <div class="flex items-center justify-between mb-3.5">
                    <h2 class="text-sm font-extrabold text-[#4A3A33]">Riwayat Pencarian</h2>
                    @if($logs->count() > 0)
                    <form action="{{ route('rg.search.delete') }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-bold text-[#D57A40] hover:underline cursor-pointer">
                            Hapus Semua
                        </button>
                    </form>
                    @endif
                </div>

                <div class="divide-y divide-[#4A3A33]/10">
                    @forelse($logs as $log)
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <button type="button" @click="query = '{{ $log->keyword }}'"
                                class="flex items-center gap-2.5 text-xs font-semibold text-[#4A3A33] hover:text-[#D57A40] text-left flex-1 cursor-pointer">
                            <i data-lucide="history" class="w-3.5 h-3.5 text-stone-400 shrink-0"></i>
                            <span>{{ $log->keyword }}</span>
                        </button>
                        <form action="{{ route('rg.search.delete', $log->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-stone-400 hover:text-red-500 p-1 cursor-pointer">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    </div>
                    @empty
                    <p class="text-xs text-stone-500 py-2">Belum ada riwayat pencarian tersimpan.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-[#4A3A33] text-[#FAF1E6] rounded-3xl p-5 shadow-xs">
                <p class="text-xs font-extrabold text-[#FFB070] flex items-center gap-1.5">
                    <i data-lucide="zap" class="w-4 h-4"></i> Cek Cepat Sebelum Keluar
                </p>
                <p class="text-[11px] text-[#E6D5C7] mt-1.5 leading-relaxed">
                    Gunakan filter <strong>Belum Siap + Wajib</strong> untuk langsung menyaring barang krusial yang masih tertinggal di semua aktivitas.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection