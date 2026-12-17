@extends('readygo.layout')

@section('content')
@php
    $itemsState = $category->items->mapWithKeys(function ($item) use ($category) {
        return [
            $item->id => [
                'id' => $item->id,
                'name' => $item->name,
                'is_checked' => (bool) $item->is_checked,
                'is_essential' => (bool) $item->is_essential,
                'toggle_url' => route('rg.item.toggle', [$category->slug, $item->id]),
                'essential_url' => route('rg.item.essential', [$category->slug, $item->id]),
                'update_url' => route('rg.item.update', [$category->slug, $item->id]),
            ],
        ];
    });

    $iconOptions = [
        'graduation-cap' => 'Kuliah',
        'briefcase' => 'Kerja',
        'plane' => 'Travel',
        'shopping-cart' => 'Belanja',
        'dumbbell' => 'Gym',
        'coffee' => 'Nongkrong',
        'car' => 'Berkendara',
        'camera' => 'Liputan',
        'book-open' => 'Belajar',
        'map-pin' => 'Lainnya',
    ];

    $bundles = [
        [
            'key' => 'hujan',
            'label' => 'Paket Hujan',
            'desc' => 'Jas Hujan, Payung Lipat, Kantong Anti-Air',
            'icon' => 'cloud-rain',
        ],
        [
            'key' => 'menginap',
            'label' => 'Paket Menginap',
            'desc' => 'Pakaian Ganti, Sikat & Pasta Gigi, Powerbank',
            'icon' => 'moon',
        ],
        [
            'key' => 'presentasi',
            'label' => 'Paket Presentasi',
            'desc' => 'Adapter HDMI/VGA, Flashdisk Cadangan, Pulpen & Catatan',
            'icon' => 'presentation',
        ],
    ];
@endphp

<div class="px-6 md:px-0 pt-3 space-y-6" x-data="rgChecklistPage()">
    <!-- HEADER AKTIVITAS -->
    <section class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-6 md:p-7 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5">
            <div class="flex items-start gap-4 min-w-0">
                <a href="{{ route('rg.home') }}"
                   title="Kembali ke Dashboard"
                   class="w-10 h-10 rounded-2xl bg-[#EFE0CE] hover:bg-[#E4D1BA] text-[#4A3A33] flex items-center justify-center shrink-0 transition">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <div class="w-9 h-9 rounded-xl bg-[#4A3A33] text-[#FFB070] flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $category->icon ?: 'folder' }}" class="w-4 h-4"></i>
                        </div>
                        <h1 class="text-xl md:text-2xl font-extrabold text-[#4A3A33] truncate">{{ $category->name }}</h1>
                        @if($category->departure_time)
                            <span :class="reminderEnabled ? 'bg-[#D57A40] text-white ring-2 ring-[#F0DCC7]' : 'bg-[#F0DCC7] text-[#B55F29]'"
                                  class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold transition">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                Berangkat {{ $category->departure_time }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs md:text-sm text-[#6D5B52] mt-1.5">{{ $category->subtitle }}</p>
                </div>
            </div>

            <!-- Kontrol Jam & Edit/Hapus Aktivitas -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <form action="{{ route('rg.checklist.departure', $category->slug) }}" method="POST" class="flex items-center gap-1.5 bg-[#EFE0CE]/75 border border-[#4A3A33]/10 rounded-2xl px-2.5 py-1.5">
                    @csrf
                    <i data-lucide="alarm-clock" class="w-3.5 h-3.5 text-[#D57A40] shrink-0"></i>
                    <input type="time"
                           name="departure_time"
                           value="{{ $category->departure_time }}"
                           class="bg-transparent text-xs font-bold text-[#4A3A33] focus:outline-none">
                    <button type="submit"
                            class="px-2.5 py-1 rounded-xl bg-[#4A3A33] hover:bg-[#3A2C26] text-[#FFB070] text-[10px] font-bold transition cursor-pointer">
                        Simpan Jam
                    </button>
                </form>

                <button type="button"
                        @click="openEditCat = true"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-2xl bg-[#EFE0CE] hover:bg-[#E4D1BA] text-[#4A3A33] text-xs font-bold transition cursor-pointer">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    Edit
                </button>

                <form id="rg-del-cat-form" action="{{ route('rg.category.destroy', $category->slug) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="button"
                            @click="confirmDeleteCategory()"
                            title="Hapus Aktivitas"
                            class="p-2.5 rounded-2xl bg-red-50 hover:bg-red-100 text-red-700 transition cursor-pointer">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- STICKY PROGRESS & FILTER -->
    <section class="sticky top-2 md:top-[64px] z-20 bg-[#FAF1E6]/95 backdrop-blur-md border border-[#4A3A33]/10 rounded-3xl p-4 md:p-5 shadow-md">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-2.5">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="text-sm font-extrabold text-[#4A3A33]" x-text="`${checkedCount}/${totalCount} barang siap`"></span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold"
                      :class="isAllComplete ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F0DCC7] text-[#B55F29]'"
                      x-text="`${progressPct}%`"></span>
                <span class="text-[11px] font-bold"
                      :class="missingEssentialCount > 0 ? 'text-[#B55F29]' : 'text-emerald-700'"
                      x-text="statusMessage"></span>
            </div>

            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button"
                        @click="filter = 'semua'"
                        :class="filter === 'semua' ? 'bg-[#4A3A33] text-[#FFB070]' : 'bg-[#EFE0CE]/70 text-[#4A3A33] hover:bg-[#EFE0CE]'"
                        class="px-3 py-1.5 rounded-full text-[11px] font-bold transition cursor-pointer">
                    Semua
                </button>
                <button type="button"
                        @click="filter = 'belum'"
                        :class="filter === 'belum' ? 'bg-[#4A3A33] text-[#FFB070]' : 'bg-[#EFE0CE]/70 text-[#4A3A33] hover:bg-[#EFE0CE]'"
                        class="px-3 py-1.5 rounded-full text-[11px] font-bold transition cursor-pointer">
                    Belum Siap (<span x-text="totalCount - checkedCount"></span>)
                </button>
                <button type="button"
                        @click="filter = 'wajib'"
                        :class="filter === 'wajib' ? 'bg-[#4A3A33] text-[#FFB070]' : 'bg-[#EFE0CE]/70 text-[#4A3A33] hover:bg-[#EFE0CE]'"
                        class="px-3 py-1.5 rounded-full text-[11px] font-bold transition cursor-pointer">
                    Wajib (<span x-text="essentialCount"></span>)
                </button>
            </div>
        </div>

        <div class="h-2.5 w-full rounded-full bg-[#EFE0CE] overflow-hidden">
            <div class="h-full rounded-full transition-all duration-300"
                 :class="isAllComplete ? 'bg-emerald-500' : 'bg-gradient-to-r from-[#D57A40] to-[#FFB070]'"
                 :style="`width: ${progressPct}%`"></div>
        </div>
    </section>

    <!-- KONTEN UTAMA: DAFTAR BARANG + PANEL TAMBAH -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kiri: Daftar Barang -->
        <div class="lg:col-span-8 space-y-3">
            @forelse($category->items as $item)
                <div x-show="isVisible({{ $item->id }})"
                     :class="states[{{ $item->id }}]?.is_checked ? 'bg-[#F2E7D8] border-[#4A3A33]/5 opacity-85' : 'bg-[#FAF1E6] border-[#4A3A33]/10'"
                     class="border rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition hover:border-[#D57A40]/40">

                    <!-- Mode Normal -->
                    <div x-show="editingId !== {{ $item->id }}" class="flex items-center gap-3.5 min-w-0 flex-1">
                        <input type="checkbox"
                               :checked="states[{{ $item->id }}]?.is_checked"
                               :disabled="!!busyIds[{{ $item->id }}]"
                               @change="toggleChecked({{ $item->id }})"
                               class="w-5 h-5 rounded-md accent-[#D57A40] shrink-0 cursor-pointer">

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span :class="states[{{ $item->id }}]?.is_checked ? 'line-through text-[#6D5B52]' : 'text-[#4A3A33]'"
                                      class="text-sm font-extrabold break-words"
                                      x-text="states[{{ $item->id }}]?.name"></span>
                                <span x-show="states[{{ $item->id }}]?.is_essential"
                                      class="text-[9px] font-extrabold uppercase tracking-wider bg-[#D57A40]/15 text-[#B55F29] px-2 py-0.5 rounded-full shrink-0">
                                    Wajib
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Mode Edit Nama Inline -->
                    <div x-show="editingId === {{ $item->id }}" x-cloak class="flex items-center gap-2 flex-1">
                        <input type="text"
                               x-model="editingName"
                               @keydown.enter.prevent="saveEdit({{ $item->id }})"
                               @keydown.escape.prevent="cancelEdit()"
                               maxlength="100"
                               class="flex-1 bg-white border border-[#D57A40] rounded-xl px-3 py-2 text-xs font-bold text-[#4A3A33] focus:outline-none">
                        <button type="button"
                                @click="saveEdit({{ $item->id }})"
                                class="px-3 py-2 rounded-xl bg-[#4A3A33] text-[#FFB070] text-[11px] font-bold cursor-pointer">
                            Simpan
                        </button>
                        <button type="button"
                                @click="cancelEdit()"
                                class="px-2.5 py-2 rounded-xl bg-[#EFE0CE] text-[#4A3A33] text-[11px] font-bold cursor-pointer">
                            Batal
                        </button>
                    </div>

                    <!-- Aksi Item -->
                    <div x-show="editingId !== {{ $item->id }}" class="flex items-center gap-1.5 shrink-0 self-end sm:self-center">
                        <button type="button"
                                @click="toggleEssential({{ $item->id }})"
                                :disabled="!!busyIds[{{ $item->id }}]"
                                :title="states[{{ $item->id }}]?.is_essential ? 'Hapus status Wajib' : 'Tandai sebagai Wajib'"
                                :class="states[{{ $item->id }}]?.is_essential ? 'bg-[#D57A40] text-white' : 'bg-[#EFE0CE]/80 text-[#6D5B52] hover:text-[#4A3A33]'"
                                class="px-2.5 py-1.5 rounded-xl text-[10px] font-extrabold transition cursor-pointer">
                            <span x-text="states[{{ $item->id }}]?.is_essential ? 'Wajib ★' : '+ Wajib'"></span>
                        </button>

                        <button type="button"
                                @click="startEdit({{ $item->id }})"
                                title="Edit Nama Barang"
                                class="p-2 rounded-xl bg-[#EFE0CE]/70 hover:bg-[#E4D1BA] text-[#4A3A33] transition cursor-pointer">
                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                        </button>

                        <form id="rg-del-item-{{ $item->id }}" action="{{ route('rg.item.destroy', [$category->slug, $item->id]) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="button"
                                    @click="confirmDeleteItem({{ $item->id }})"
                                    title="Hapus Barang"
                                    class="p-2 rounded-xl bg-[#EFE0CE]/70 hover:bg-red-100 text-[#6D5B52] hover:text-red-600 transition cursor-pointer">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-8 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-[#EFE0CE] text-[#D57A40] flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="package-plus" class="w-6 h-6"></i>
                    </div>
                    <p class="text-sm font-extrabold text-[#4A3A33]">Belum ada barang di aktivitas ini</p>
                    <p class="text-xs text-[#6D5B52] mt-1">Tambahkan barang lewat form di samping atau pilih Paket Cepat.</p>
                </div>
            @endforelse

            <!-- State saat filter menghasilkan 0 item -->
            @if($category->items->count() > 0)
                <div x-show="visibleCount === 0" x-cloak
                     class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-8 text-center">
                    <p class="text-sm font-extrabold text-[#4A3A33]">Tidak ada barang di filter ini</p>
                    <p class="text-xs text-[#6D5B52] mt-1">
                        <span x-show="filter === 'belum'">Semua barang di aktivitas ini sudah dicentang!</span>
                        <span x-show="filter === 'wajib'">Belum ada barang yang ditandai sebagai Wajib.</span>
                    </p>
                    <button type="button" @click="filter = 'semua'"
                            class="mt-3 px-4 py-2 rounded-xl bg-[#EFE0CE] hover:bg-[#E4D1BA] text-xs font-bold text-[#4A3A33] cursor-pointer">
                        Tampilkan Semua
                    </button>
                </div>
            @endif

            <!-- BAR AKSI BAWAH -->
            <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 mt-4">
                <form id="rg-reset-checklist-form" action="{{ route('rg.checklist.reset', $category->slug) }}" method="POST">
                    @csrf
                    <button type="button"
                            @click="confirmResetChecklist()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-[#EFE0CE] hover:bg-[#E4D1BA] text-[#4A3A33] text-xs font-bold transition cursor-pointer">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        Reset Centang
                    </button>
                </form>

                <form id="rg-complete-checklist-form"
                      action="{{ route('rg.checklist.complete', $category->slug) }}"
                      method="POST"
                      @submit.prevent="handleComplete()"
                      class="flex-1 sm:flex-initial">
                    @csrf
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#D57A40] hover:bg-[#BE6831] text-white text-xs font-extrabold shadow-md transition cursor-pointer">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        Selesai & Catat Riwayat
                    </button>
                </form>
            </div>
        </div>

        <!-- Kanan: Tambah Barang & Paket Cepat -->
        <aside class="lg:col-span-4 space-y-4">
            <!-- Form Tambah Barang -->
            <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-5 shadow-xs">
                <h2 class="text-sm font-extrabold text-[#4A3A33] mb-1">Tambah Barang Baru</h2>
                <p class="text-[11px] text-[#6D5B52] mb-3.5">Masukkan perlengkapan lain yang perlu dibawa</p>

                <form action="{{ route('rg.item.store', $category->slug) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <input type="text"
                               name="name"
                               required
                               maxlength="100"
                               placeholder="Misal: Powerbank, Jas Hujan..."
                               class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-2xl px-3.5 py-2.5 text-xs font-semibold text-[#4A3A33] focus:outline-none">
                        @error('name')<p class="text-[11px] text-red-600 font-semibold mt-1">{{ $message }}</p>@enderror
                    </div>

                    <label class="flex items-center gap-2 text-xs font-bold text-[#4A3A33] cursor-pointer select-none">
                        <input type="checkbox" name="is_essential" value="1" class="w-4 h-4 rounded accent-[#D57A40]">
                        <span>Tandai sebagai barang <strong>Wajib</strong></span>
                    </label>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-2xl bg-[#4A3A33] hover:bg-[#3A2C26] text-[#FFB070] text-xs font-bold transition cursor-pointer">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Tambahkan ke Daftar
                    </button>
                </form>
            </div>

            <!-- Paket Cepat (Bundles) -->
            <div class="bg-[#4A3A33] text-[#FAF1E6] rounded-3xl p-5 shadow-md space-y-3">
                <div>
                    <h2 class="text-xs font-extrabold tracking-wide text-[#FFB070] flex items-center gap-1.5">
                        <i data-lucide="zap" class="w-4 h-4"></i>
                        Paket Tambahan Cepat
                    </h2>
                    <p class="text-[11px] text-[#FAF1E6]/75 mt-1">
                        Tambahkan 3 barang sekaligus sesuai kondisi hari ini (duplikat otomatis dilewati).
                    </p>
                </div>

                <div class="space-y-2">
                    @foreach($bundles as $bundle)
                        <form action="{{ route('rg.item.bundle', $category->slug) }}" method="POST">
                            @csrf
                            <input type="hidden" name="bundle" value="{{ $bundle['key'] }}">
                            <button type="submit"
                                    class="w-full flex items-start gap-3 text-left bg-white/10 hover:bg-white/15 border border-white/10 rounded-2xl p-3 transition cursor-pointer">
                                <div class="w-8 h-8 rounded-xl bg-[#D57A40]/30 text-[#FFB070] flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="{{ $bundle['icon'] }}" class="w-4 h-4"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-white">{{ $bundle['label'] }}</p>
                                    <p class="text-[10px] text-[#FAF1E6]/70 mt-0.5 leading-snug">{{ $bundle['desc'] }}</p>
                                </div>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>

    <!-- MODAL EDIT AKTIVITAS -->
    <div x-show="openEditCat" x-cloak
         class="fixed inset-0 bg-[#2E211C]/45 backdrop-blur-xs z-50 flex items-center justify-center p-4"
         @keydown.escape.window="openEditCat = false"
         @click.self="openEditCat = false">
        <div class="bg-[#FAF1E6] border border-[#4A3A33]/15 rounded-3xl shadow-2xl w-full max-w-md p-6 rg-fade-up">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-[#4A3A33]">Edit Aktivitas</h3>
                    <p class="text-xs text-[#6D5B52]">Ubah nama, deskripsi, jam berangkat, atau ikon</p>
                </div>
                <button type="button" @click="openEditCat = false" class="p-1.5 rounded-xl hover:bg-[#EFE0CE] text-[#6D5B52] cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form action="{{ route('rg.category.update', $category->slug) }}" method="POST" class="space-y-3.5">
                @csrf @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold text-[#4A3A33] mb-1">Nama Aktivitas</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required maxlength="50"
                           class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-[#4A3A33] mb-1">Jam Berangkat (Opsional)</label>
                    <input type="time" name="departure_time" value="{{ old('departure_time', $category->departure_time) }}"
                           class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-[#4A3A33] mb-1">Deskripsi Singkat</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $category->subtitle) }}" maxlength="120"
                           class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-[#4A3A33] mb-1.5">Pilih Ikon</label>
                    <input type="hidden" name="icon" :value="selectedIcon">
                    <div class="grid grid-cols-5 gap-2">
                        @foreach($iconOptions as $iconKey => $iconLabel)
                            <button type="button"
                                    @click="selectedIcon = '{{ $iconKey }}'"
                                    :class="selectedIcon === '{{ $iconKey }}' ? 'bg-[#4A3A33] text-[#FFB070] border-[#4A3A33]' : 'bg-white text-[#4A3A33] border-[#4A3A33]/10 hover:bg-[#EFE0CE]'"
                                    class="flex flex-col items-center gap-1 py-2 px-1 rounded-xl border text-[10px] font-bold transition cursor-pointer">
                                <i data-lucide="{{ $iconKey }}" class="w-4 h-4"></i>
                                <span class="truncate max-w-full">{{ $iconLabel }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openEditCat = false"
                            class="px-4 py-2.5 rounded-xl bg-[#EFE0CE] hover:bg-[#E4D1BA] text-xs font-bold text-[#4A3A33] cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#D57A40] hover:bg-[#BE6831] text-xs font-bold text-white cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.rgChecklistPage = function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        return {
            categoryName: @json($category->name),
            states: @json($itemsState),
            filter: 'semua',
            busyIds: {},
            editingId: null,
            editingName: '',
            openEditCat: false,
            selectedIcon: @json(old('icon', $category->icon ?: 'folder')),
            reminderEnabled: localStorage.getItem('rg_pref_reminder') !== '0',
            strictWajib: localStorage.getItem('rg_pref_strict_wajib') !== '0',

            get allItems() {
                return Object.values(this.states);
            },
            get totalCount() {
                return this.allItems.length;
            },
            get checkedCount() {
                return this.allItems.filter(i => i.is_checked).length;
            },
            get essentialCount() {
                return this.allItems.filter(i => i.is_essential).length;
            },
            get missingEssentials() {
                return this.allItems.filter(i => i.is_essential && !i.is_checked);
            },
            get missingEssentialCount() {
                return this.missingEssentials.length;
            },
            get progressPct() {
                return this.totalCount > 0 ? Math.round((this.checkedCount / this.totalCount) * 100) : 0;
            },
            get isAllComplete() {
                return this.totalCount > 0 && this.checkedCount === this.totalCount;
            },
            get statusMessage() {
                if (this.totalCount === 0) return 'Belum ada barang.';
                if (this.isAllComplete) return '✓ Lengkap! Siap berangkat.';
                if (this.missingEssentialCount > 0) return `⚠ ${this.missingEssentialCount} barang Wajib belum dicek`;
                return 'Barang Wajib sudah aman.';
            },
            get visibleCount() {
                return Object.keys(this.states).filter(id => this.isVisible(id)).length;
            },

            isVisible(id) {
                const it = this.states[id];
                if (!it) return false;
                if (this.filter === 'belum') return !it.is_checked;
                if (this.filter === 'wajib') return it.is_essential;
                return true;
            },

            async toggleChecked(id) {
                const it = this.states[id];
                if (!it || this.busyIds[id]) return;
                this.busyIds[id] = true;
                try {
                    const res = await fetch(it.toggle_url, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    });
                    if (!res.ok) throw new Error();
                    const data = await res.json();
                    it.is_checked = !!data.checked;
                    window.rgToast?.(
                        `${it.name} ${it.is_checked ? 'siap dibawa' : 'belum siap'}`,
                        it.is_checked ? 'success' : 'default',
                        1800
                    );
                } catch (e) {
                    window.rgToast?.('Gagal memperbarui status barang.', 'danger');
                } finally {
                    delete this.busyIds[id];
                }
            },

            async toggleEssential(id) {
                const it = this.states[id];
                if (!it || this.busyIds[id]) return;
                this.busyIds[id] = true;
                try {
                    const res = await fetch(it.essential_url, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    });
                    if (!res.ok) throw new Error();
                    const data = await res.json();
                    it.is_essential = !!data.is_essential;
                    window.rgToast?.(
                        `${it.name} ${it.is_essential ? 'ditandai Wajib' : 'dilepas dari Wajib'}`,
                        'default',
                        2000
                    );
                } catch (e) {
                    window.rgToast?.('Gagal mengubah prioritas barang.', 'danger');
                } finally {
                    delete this.busyIds[id];
                }
            },

            startEdit(id) {
                const it = this.states[id];
                if (!it) return;
                this.editingId = id;
                this.editingName = it.name;
            },

            cancelEdit() {
                this.editingId = null;
                this.editingName = '';
            },

            async saveEdit(id) {
                const it = this.states[id];
                const newName = (this.editingName || '').trim();
                if (!it || !newName) return;
                this.busyIds[id] = true;
                try {
                    const res = await fetch(it.update_url, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ name: newName }),
                    });
                    if (!res.ok) throw new Error();
                    const data = await res.json();
                    it.name = data.name;
                    this.cancelEdit();
                    window.rgToast?.('Nama barang diperbarui!', 'success', 2000);
                } catch (e) {
                    window.rgToast?.('Gagal menyimpan perubahan nama.', 'danger');
                } finally {
                    delete this.busyIds[id];
                }
            },

            askConfirm({ title, desc, confirmText, danger, onConfirm }) {
                if (typeof window.rgConfirm === 'function') {
                    window.rgConfirm({ title, desc, confirmText, danger, onConfirm });
                } else if (window.confirm(`${title}\n\n${desc}`)) {
                    onConfirm();
                }
            },

            confirmDeleteItem(id) {
                const it = this.states[id];
                if (!it) return;
                this.askConfirm({
                    title: 'Hapus Barang?',
                    desc: `"${it.name}" akan dihapus dari checklist ${this.categoryName}.`,
                    confirmText: 'Hapus',
                    danger: true,
                    onConfirm: () => document.getElementById('rg-del-item-' + id)?.submit(),
                });
            },

            confirmDeleteCategory() {
                this.askConfirm({
                    title: `Hapus Aktivitas "${this.categoryName}"?`,
                    desc: 'Seluruh daftar barang di dalam aktivitas ini akan ikut terhapus.',
                    confirmText: 'Hapus Aktivitas',
                    danger: true,
                    onConfirm: () => document.getElementById('rg-del-cat-form')?.submit(),
                });
            },

            confirmResetChecklist() {
                if (this.checkedCount === 0) {
                    window.rgToast?.('Belum ada centang yang perlu direset.', 'default', 2000);
                    return;
                }
                this.askConfirm({
                    title: 'Reset Semua Centang?',
                    desc: `Semua ${this.checkedCount} barang yang sudah dicek di "${this.categoryName}" akan dikosongkan.`,
                    confirmText: 'Ya, Reset',
                    danger: false,
                    onConfirm: () => document.getElementById('rg-reset-checklist-form')?.submit(),
                });
            },

            handleComplete() {
                const missing = this.missingEssentials;
                const form = document.getElementById('rg-complete-checklist-form');
                if (!form) return;

                if (missing.length > 0 && this.strictWajib) {
                    const names = missing.slice(0, 3).map(m => m.name).join(', ');
                    const extra = missing.length > 3 ? ` + ${missing.length - 3} lainnya` : '';
                    this.askConfirm({
                        title: `${missing.length} Barang Wajib Belum Dicek`,
                        desc: `Yang belum siap: ${names}${extra}. Tetap catat sesi ini ke riwayat?`,
                        confirmText: 'Tetap Selesai',
                        danger: true,
                        onConfirm: () => form.submit(),
                    });
                    return;
                }
                form.submit();
            },
        };
    };
</script>
@endpush