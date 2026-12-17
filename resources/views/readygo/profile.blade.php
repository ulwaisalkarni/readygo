@extends('readygo.layout')

@section('content')
@php
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->map(fn($w) => strtoupper(mb_substr($w, 0, 1)))
        ->take(2)
        ->join('');
@endphp

<div class="px-6 md:px-0 pt-3" x-data="{ editingProfile: {{ $errors->any() ? 'true' : 'false' }} }">
    @if(session('success'))
    <div class="mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 text-xs font-bold px-4 py-3 rounded-2xl">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Profil & Edit Akun -->
        <div class="lg:col-span-5 text-center bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-6 shadow-xs">
            <div class="w-24 h-24 mx-auto rounded-2xl bg-[#4A3A33] p-1 shadow-md">
                <div class="w-full h-full rounded-xl bg-[#D57A40] text-white font-extrabold text-2xl flex items-center justify-center">
                    {{ $initials }}
                </div>
            </div>

            <h1 class="text-xl font-extrabold text-[#4A3A33] mt-3">{{ $user->name }}</h1>
            <p class="text-xs text-[#6D5B52]">{{ $user->email }}</p>

            <div class="grid grid-cols-2 gap-3 mt-5">
                <div class="bg-[#F0DCC7]/60 rounded-2xl p-4">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-[#D57A40] mx-auto mb-1"></i>
                    <div class="text-xl font-extrabold text-[#4A3A33]">{{ $completedCount }}</div>
                    <div class="text-[10px] font-bold tracking-wider text-stone-500 uppercase">Selesai 100%</div>
                </div>
                <div class="bg-[#F0DCC7]/60 rounded-2xl p-4">
                    <i data-lucide="flame" class="w-5 h-5 text-[#D57A40] mx-auto mb-1"></i>
                    <div class="text-xl font-extrabold text-[#4A3A33]">{{ $activeDays }}</div>
                    <div class="text-[10px] font-bold tracking-wider text-stone-500 uppercase">Hari Aktif</div>
                </div>
            </div>

            <!-- Form Edit Profil -->
            <div x-show="editingProfile" x-cloak class="mt-4 text-left bg-white/80 border border-[#4A3A33]/10 rounded-2xl p-4">
                <form action="{{ route('rg.profile.update') }}" method="POST" class="space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-[11px] font-bold text-[#4A3A33] mb-1">Nama Pengguna</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full bg-[#FAF1E6] border border-[#4A3A33]/15 rounded-xl px-3 py-2 text-xs font-semibold">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#4A3A33] mb-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full bg-[#FAF1E6] border border-[#4A3A33]/15 rounded-xl px-3 py-2 text-xs font-semibold">
                    </div>
                    <div class="flex gap-2 pt-1">
                        <button type="button" @click="editingProfile = false" class="flex-1 py-2 rounded-xl bg-stone-200 text-xs font-bold text-[#4A3A33] cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-2 rounded-xl bg-[#4A3A33] text-xs font-bold text-[#FFB070] cursor-pointer">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-4 space-y-2">
                <button type="button" x-show="!editingProfile" @click="editingProfile = true"
                        class="w-full bg-[#F0DCC7]/60 hover:bg-[#F0DCC7] rounded-2xl px-4 py-3.5 flex items-center justify-between text-xs font-bold text-[#4A3A33] transition cursor-pointer">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="user-cog" class="w-4 h-4 text-[#D57A40]"></i>
                        Edit Nama & Email Profil
                    </span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-stone-400"></i>
                </button>

                <form action="{{ route('rg.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full bg-red-50 hover:bg-red-100 rounded-2xl px-4 py-3.5 flex items-center justify-between text-xs font-bold text-red-700 transition cursor-pointer">
                        <span class="flex items-center gap-2.5">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Keluar dari Akun
                        </span>
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Kartu Statistik Mingguan -->
        <div class="lg:col-span-7 bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-3xl p-6 text-left shadow-xs">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-sm md:text-base font-bold text-[#4A3A33]">Statistik Mingguan</h3>
                    <p class="text-xs text-stone-400">Aktivitas persiapan barang 7 hari terakhir (Data Real-Time)</p>
                </div>
                <div class="text-right">
                    <span class="text-sm font-extrabold text-[#4A3A33]">{{ $totalHistoryCount }} Sesi</span>
                    <p class="text-[11px] font-semibold text-[#D57A40]">Tercatat</p>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-3 items-end h-36 md:h-52 mt-6 pt-2">
                @foreach($weeklyBars as $bar)
                <div class="flex flex-col items-center gap-2 h-full justify-end">
                    <span class="text-[10px] font-bold text-[#6D5B52]">{{ $bar['count'] }}</span>
                    <div class="w-full max-w-[36px] rounded-t-xl transition-all {{ $bar['isToday'] ? 'bg-[#D57A40]' : 'bg-[#F0DCC7]' }}" style="height: {{ $bar['pct'] }}%"></div>
                    <span class="text-xs font-bold {{ $bar['isToday'] ? 'text-[#D57A40]' : 'text-stone-400' }}">{{ $bar['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection