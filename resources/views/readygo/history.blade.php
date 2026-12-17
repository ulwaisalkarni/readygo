@extends('readygo.layout')

@section('content')
<div class="px-6 md:px-0 pt-3">
    <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-5 md:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#4A3A33]">Riwayat Checklist</h1>
            <p class="text-xs md:text-sm text-[#6D5B52] mt-0.5">
                Catatan kesiapan perjalananmu — klik <strong>Gunakan Lagi</strong> untuk mengulang checklist
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <div class="bg-[#F0DCC7]/70 px-3.5 py-2 rounded-2xl text-center">
                <span class="block text-sm font-extrabold text-[#4A3A33]">{{ $totalSessions }}</span>
                <span class="text-[10px] font-bold text-[#6D5B52]">Total Sesi</span>
            </div>
            <div class="bg-emerald-100/80 px-3.5 py-2 rounded-2xl text-center">
                <span class="block text-sm font-extrabold text-emerald-800">{{ $completeSessions }}</span>
                <span class="text-[10px] font-bold text-emerald-700">Lengkap 100%</span>
            </div>
        </div>
    </div>

    <!-- Filter Dinamis Semua Kategori -->
    <div class="flex gap-2 overflow-x-auto py-4">
        <a href="{{ route('rg.history', ['filter' => 'semua']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition {{ $filter === 'semua' ? 'bg-[#4A3A33] text-[#FFB070]' : 'bg-[#FAF1E6] hover:bg-white text-[#4A3A33]' }}">
            Semua
        </a>
        <a href="{{ route('rg.history', ['filter' => 'selesai']) }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition {{ $filter === 'selesai' ? 'bg-[#4A3A33] text-[#FFB070]' : 'bg-[#FAF1E6] hover:bg-white text-[#4A3A33]' }}">
            Selesai 100%
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('rg.history', ['filter' => strtolower($cat->name)]) }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition {{ $filter === strtolower($cat->name) ? 'bg-[#4A3A33] text-[#FFB070]' : 'bg-[#FAF1E6] hover:bg-white text-[#4A3A33]' }}">
            {{ $cat->name }}
        </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
        @forelse($histories as $item)
        <div class="bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-2xl p-4 flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-[#F0DCC7] flex items-center justify-center shrink-0">
                    <i data-lucide="{{ $item->category_icon }}" class="w-5 h-5 text-[#4A3A33]"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-[#4A3A33]">{{ $item->category_name }}</h3>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $item->is_complete ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $item->checked_count }}/{{ $item->total_count }}
                        </span>
                    </div>
                    <p class="text-[11px] text-stone-500 mt-0.5">{{ $item->completed_at->translatedFormat('d M Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-1.5">
                @if($item->category)
                <form action="{{ route('rg.history.reuse', $item->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[11px] font-bold px-3 py-2 rounded-xl bg-[#4A3A33] hover:bg-[#352924] text-[#FFB070] transition cursor-pointer">
                        Gunakan Lagi
                    </button>
                </form>
                @endif

                <form action="{{ route('rg.history.destroy', $item->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" title="Hapus riwayat" class="p-2 rounded-xl hover:bg-red-50 text-stone-400 hover:text-red-500 transition cursor-pointer">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="md:col-span-2 bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-8 text-center">
            <p class="text-sm font-bold text-[#4A3A33]">Belum ada riwayat pada filter ini</p>
            <p class="text-xs text-[#6D5B52] mt-1">Selesaikan salah satu checklist aktivitas untuk mencatat riwayat baru.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection