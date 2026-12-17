@extends('readygo.layout')

@section('content')
@php
    $isComplete = (bool) $history->is_complete;
    $total = max(0, (int) $history->total_count);
    $checked = max(0, (int) $history->checked_count);
    $missingCount = max(0, $total - $checked);
    $pct = $total > 0 ? (int) round(($checked / $total) * 100) : 0;
    $dateLabel = \Carbon\Carbon::parse($history->completed_at, 'Asia/Jakarta')
        ->locale('id')
        ->translatedFormat('l, d F Y');
    $category = $history->category;
    $uncheckedItems = (!$isComplete && $category)
        ? $category->items->where('is_checked', false)->sortByDesc('is_essential')->take(6)
        : collect();
@endphp

<div class="px-6 md:px-0 pt-6 md:pt-10 flex items-center justify-center">
    <div class="w-full max-w-xl bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-7 md:p-9 shadow-sm text-center relative overflow-hidden">
        <!-- Aksen Latar Halus -->
        <div class="absolute -top-16 -right-16 w-44 h-44 rounded-full {{ $isComplete ? 'bg-emerald-400/15' : 'bg-amber-400/15' }} pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-44 h-44 rounded-full bg-[#D57A40]/10 pointer-events-none"></div>

        <div class="relative z-10">
            <!-- Ikon Status -->
            <div class="w-20 h-20 mx-auto rounded-3xl flex items-center justify-center shadow-md {{ $isComplete ? 'bg-gradient-to-br from-emerald-500 to-emerald-700 text-white' : 'bg-gradient-to-br from-[#E28545] to-[#C8662B] text-white' }}">
                <i data-lucide="{{ $isComplete ? 'check-circle-2' : 'alert-triangle' }}" class="w-10 h-10"></i>
            </div>

            <!-- Badge Status -->
            <div class="mt-5">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[11px] font-extrabold {{ $isComplete ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    <i data-lucide="{{ $history->category_icon ?: 'folder' }}" class="w-3.5 h-3.5"></i>
                    {{ $history->category_name }} • {{ $isComplete ? 'Lengkap 100%' : 'Tercatat ' . $pct . '%' }}
                </span>
            </div>

            <!-- Judul & Subjudul -->
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#4A3A33] mt-4 tracking-tight">
                {{ $isComplete ? 'Siap Berangkat!' : 'Sesi Tersimpan' }}
            </h1>
            <p class="text-xs md:text-sm text-[#6D5B52] mt-1.5 max-w-md mx-auto leading-relaxed">
                @if($isComplete)
                    Seluruh perlengkapan <strong>{{ $history->category_name }}</strong> sudah lengkap dicek. Berangkat tenang, tanpa ada yang tertinggal!
                @else
                    Sesi <strong>{{ $history->category_name }}</strong> berhasil dicatat, tetapi masih ada <strong>{{ $missingCount }} barang</strong> yang belum dicentang.
                @endif
            </p>

            <!-- Ringkasan Angka -->
            <div class="grid grid-cols-3 gap-2.5 mt-6">
                <div class="bg-[#EFE0CE]/75 rounded-2xl p-3.5">
                    <div class="text-lg font-extrabold text-[#4A3A33] leading-none">{{ $checked }}/{{ $total }}</div>
                    <div class="text-[10px] font-bold text-[#6D5B52] uppercase tracking-wider mt-1">Barang Siap</div>
                </div>
                <div class="rounded-2xl p-3.5 {{ $isComplete ? 'bg-emerald-100/80' : 'bg-amber-100/80' }}">
                    <div class="text-lg font-extrabold leading-none {{ $isComplete ? 'text-emerald-800' : 'text-amber-800' }}">{{ $pct }}%</div>
                    <div class="text-[10px] font-bold uppercase tracking-wider mt-1 {{ $isComplete ? 'text-emerald-700' : 'text-amber-700' }}">Kesiapan</div>
                </div>
                <div class="bg-[#EFE0CE]/75 rounded-2xl p-3.5">
                    <div class="text-lg font-extrabold text-[#4A3A33] leading-none">{{ $missingCount }}</div>
                    <div class="text-[10px] font-bold text-[#6D5B52] uppercase tracking-wider mt-1">Terlewat</div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mt-4">
                <div class="h-2.5 w-full rounded-full bg-[#EFE0CE] overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-700 {{ $isComplete ? 'bg-emerald-500' : 'bg-gradient-to-r from-[#D57A40] to-[#FFB070]' }}"
                         style="width: {{ min(100, max(0, $pct)) }}%"></div>
                </div>
                <p class="text-[11px] font-semibold text-[#6D5B52] mt-2">Dicatat pada {{ $dateLabel }}</p>
            </div>

            <!-- Daftar Barang Belum Dicek (hanya muncul jika belum 100%) -->
            @if($uncheckedItems->count() > 0)
                <div class="mt-5 text-left bg-amber-50/90 border border-amber-200 rounded-2xl p-4">
                    <p class="text-[11px] font-extrabold text-amber-900 mb-2 flex items-center gap-1.5">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        Masih perlu dicek sebelum berangkat:
                    </p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($uncheckedItems as $item)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white border border-amber-200 text-[11px] font-bold text-[#4A3A33]">
                                {{ $item->name }}
                                @if($item->is_essential)
                                    <span class="text-[9px] font-extrabold text-[#B55F29] uppercase">Wajib</span>
                                @endif
                            </span>
                        @endforeach
                        @if($missingCount > $uncheckedItems->count())
                            <span class="px-2.5 py-1 rounded-full bg-amber-100 text-[11px] font-bold text-amber-800">
                                +{{ $missingCount - $uncheckedItems->count() }} lainnya
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Tombol Aksi -->
            <div class="flex flex-col sm:flex-row gap-2.5 mt-7">
                <a href="{{ route('rg.home') }}"
                   class="flex-1 inline-flex items-center justify-center gap-2 py-3 px-4 rounded-2xl bg-[#4A3A33] hover:bg-[#3A2C26] text-[#FFB070] text-xs font-bold shadow-sm transition">
                    <i data-lucide="layout-grid" class="w-4 h-4"></i>
                    Kembali ke Dashboard
                </a>

                @if($category && !$isComplete)
                    <a href="{{ route('rg.checklist', $category->slug) }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 py-3 px-4 rounded-2xl bg-[#D57A40] hover:bg-[#BE6831] text-white text-xs font-bold shadow-sm transition">
                        <i data-lucide="check-square" class="w-4 h-4"></i>
                        Lengkapi Checklist
                    </a>
                @elseif($category)
                    <form action="{{ route('rg.history.reuse', $history->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-2xl bg-[#F0DCC7] hover:bg-[#E4CBB0] text-[#4A3A33] text-xs font-bold transition cursor-pointer">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            Ulangi Checklist
                        </button>
                    </form>
                @endif
            </div>

            <a href="{{ route('rg.history') }}"
               class="inline-flex items-center gap-1.5 mt-4 text-xs font-bold text-[#6D5B52] hover:text-[#D57A40] transition">
                <i data-lucide="history" class="w-3.5 h-3.5"></i>
                Lihat Semua Riwayat
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($isComplete)
<script>
    (function () {
        const canvas = document.createElement('canvas');
        canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:50;';
        document.body.appendChild(canvas);
        const ctx = canvas.getContext('2d');

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        const colors = ['#D57A40', '#FFB070', '#4A3A33', '#10B981', '#F59E0B', '#F0DCC7'];
        const pieces = Array.from({ length: 70 }, () => ({
            x: Math.random() * canvas.width,
            y: -20 - Math.random() * canvas.height * 0.45,
            w: 6 + Math.random() * 6,
            h: 4 + Math.random() * 6,
            vy: 2.5 + Math.random() * 3.5,
            vx: (Math.random() - 0.5) * 2.4,
            rot: Math.random() * Math.PI * 2,
            vrot: (Math.random() - 0.5) * 0.16,
            color: colors[Math.floor(Math.random() * colors.length)],
        }));

        const start = performance.now();
        function frame(now) {
            const elapsed = now - start;
            const alpha = elapsed > 2100 ? Math.max(0, 1 - (elapsed - 2100) / 800) : 1;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.globalAlpha = alpha;

            pieces.forEach(p => {
                p.x += p.vx;
                p.y += p.vy;
                p.rot += p.vrot;
                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.rotate(p.rot);
                ctx.fillStyle = p.color;
                ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
                ctx.restore();
            });

            if (elapsed < 2950) {
                requestAnimationFrame(frame);
            } else {
                window.removeEventListener('resize', resize);
                canvas.remove();
            }
        }
        requestAnimationFrame(frame);
    })();
</script>
@endif
@endpush