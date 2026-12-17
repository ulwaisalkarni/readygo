@extends('readygo.layout', ['hideNav' => true, 'hideHeader' => true])

@section('content')
<div class="min-h-screen flex items-center justify-center p-5 md:p-8"
     x-data="{
         tab: '{{ old('_form') === 'register' ? 'register' : 'login' }}',
         showPass: false,
         showRegPass: false,
         submitting: false
     }">
    <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-12 bg-[#FAF1E6] border border-[#4A3A33]/10 rounded-[32px] shadow-xl overflow-hidden">
        <!-- Panel Kiri: Branding & Ringkasan -->
        <div class="lg:col-span-5 bg-[#4A3A33] text-[#FAF1E6] p-7 md:p-9 flex flex-col justify-between">
            <div>
                <a href="{{ route('rg.landing') }}" class="inline-flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-2xl bg-[#D57A40] text-white flex items-center justify-center shadow-md group-hover:scale-105 transition">
                        <i data-lucide="compass" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight block leading-none">
                            <span class="text-[#FFB070]">Ready</span><span class="text-white">Go</span>
                        </span>
                        <span class="text-[11px] text-[#FAF1E6]/70">Smart Departure Checklist</span>
                    </div>
                </a>

                <h1 class="text-2xl font-extrabold text-white mt-8 leading-snug">
                    Berangkat tenang, tanpa ada yang tertinggal.
                </h1>
                <p class="text-xs text-[#FAF1E6]/75 mt-3 leading-relaxed">
                    Kelola daftar bawaan untuk kuliah, kerja, traveling, belanja, hingga gym dalam satu dashboard yang cepat dan rapi.
                </p>

                <div class="space-y-3 mt-7">
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-[#D57A40]/25 text-[#FFB070] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </span>
                        <p class="text-xs text-[#FAF1E6]/85">Peringatan prioritas otomatis untuk barang <strong>Wajib</strong>.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-[#D57A40]/25 text-[#FFB070] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </span>
                        <p class="text-xs text-[#FAF1E6]/85">Pencarian lintas kategori & centang cepat lewat <kbd class="px-1.5 py-0.5 rounded bg-white/10 text-[10px]">Ctrl+K</kbd>.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-[#D57A40]/25 text-[#FFB070] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </span>
                        <p class="text-xs text-[#FAF1E6]/85">Riwayat checklist & statistik mingguan otomatis tercatat.</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-5 border-t border-white/10">
                <p class="text-[11px] font-bold text-[#FFB070] mb-1">Ingin langsung mencoba?</p>
                <p class="text-[11px] text-[#FAF1E6]/70 mb-3">
                    Akun demo: <span class="text-white font-semibold">fulan@readygo.id</span> / <span class="text-white font-semibold">password123</span>
                </p>
                <form action="{{ route('rg.demo.login') }}" method="POST" @submit="submitting = true">
                    @csrf
                    <button type="submit"
                            :disabled="submitting"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-2xl bg-[#D57A40] hover:bg-[#BE6831] disabled:opacity-70 text-white text-xs font-extrabold transition cursor-pointer">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        Masuk Akun Demo (1 Klik)
                    </button>
                </form>
            </div>
        </div>

        <!-- Panel Kanan: Form Masuk & Daftar -->
        <div class="lg:col-span-7 p-7 md:p-10 flex flex-col justify-center">
            <!-- Switcher Tab -->
            <div class="grid grid-cols-2 bg-[#EFE0CE] p-1 rounded-2xl mb-6">
                <button type="button"
                        @click="tab = 'login'"
                        :class="tab === 'login' ? 'bg-[#4A3A33] text-[#FFB070] shadow-xs' : 'text-[#4A3A33]'"
                        class="py-2.5 rounded-xl text-xs font-extrabold transition cursor-pointer">
                    Masuk
                </button>
                <button type="button"
                        @click="tab = 'register'"
                        :class="tab === 'register' ? 'bg-[#4A3A33] text-[#FFB070] shadow-xs' : 'text-[#4A3A33]'"
                        class="py-2.5 rounded-xl text-xs font-extrabold transition cursor-pointer">
                    Daftar Akun Baru
                </button>
            </div>

            <!-- FORM LOGIN -->
            <form x-show="tab === 'login'"
                  action="{{ route('rg.login.submit') }}"
                  method="POST"
                  @submit="submitting = true"
                  class="space-y-4">
                @csrf
                <input type="hidden" name="_form" value="login">

                <div>
                    <h2 class="text-xl font-extrabold text-[#4A3A33]">Selamat datang kembali</h2>
                    <p class="text-xs text-[#6D5B52] mt-0.5">Masuk untuk melanjutkan daftar persiapanmu</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4A3A33] mb-1.5">Alamat Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('_form') !== 'register' ? old('email') : '' }}"
                           required
                           placeholder="nama@email.com"
                           class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-2xl px-4 py-3 text-xs font-semibold text-[#4A3A33] focus:outline-none transition">
                    @if(old('_form') !== 'register')
                        @error('email')<p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>@enderror
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4A3A33] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'"
                               name="password"
                               required
                               placeholder="Masukkan kata sandi"
                               class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-2xl pl-4 pr-16 py-3 text-xs font-semibold text-[#4A3A33] focus:outline-none transition">
                        <button type="button"
                                @click="showPass = !showPass"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[11px] font-bold text-[#6D5B52] hover:text-[#4A3A33] cursor-pointer"
                                x-text="showPass ? 'Tutup' : 'Lihat'"></button>
                    </div>
                </div>

                <button type="submit"
                        :disabled="submitting"
                        class="w-full py-3.5 rounded-2xl bg-[#4A3A33] hover:bg-[#3A2C26] disabled:opacity-70 text-[#FFB070] text-xs font-extrabold shadow-md transition cursor-pointer">
                    <span x-text="submitting ? 'Memproses...' : 'Masuk ke Dashboard'"></span>
                </button>
            </form>

            <!-- FORM REGISTER -->
            <form x-show="tab === 'register'" x-cloak
                  action="{{ route('rg.register.submit') }}"
                  method="POST"
                  @submit="submitting = true"
                  class="space-y-3.5">
                @csrf
                <input type="hidden" name="_form" value="register">

                <div>
                    <h2 class="text-xl font-extrabold text-[#4A3A33]">Buat akun ReadyGo</h2>
                    <p class="text-xs text-[#6D5B52] mt-0.5">Gratis — mulai rapikan barang bawaanmu hari ini</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4A3A33] mb-1">Nama Lengkap</label>
                    <input type="text"
                           name="name"
                           value="{{ old('_form') === 'register' ? old('name') : '' }}"
                           required
                           maxlength="60"
                           placeholder="Misal: Budi Santoso"
                           class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#4A3A33] focus:outline-none">
                    @error('name')<p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#4A3A33] mb-1">Alamat Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('_form') === 'register' ? old('email') : '' }}"
                           required
                           placeholder="nama@email.com"
                           class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#4A3A33] focus:outline-none">
                    @if(old('_form') === 'register')
                        @error('email')<p class="text-[11px] font-semibold text-red-600 mt-1">{{ $message }}</p>@enderror
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#4A3A33] mb-1">Kata Sandi</label>
                        <div class="relative">
                            <input :type="showRegPass ? 'text' : 'password'"
                                   name="password"
                                   required
                                   minlength="6"
                                   placeholder="Min. 6 karakter"
                                   class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-2xl pl-4 pr-14 py-2.5 text-xs font-semibold text-[#4A3A33] focus:outline-none">
                            <button type="button"
                                    @click="showRegPass = !showRegPass"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-bold text-[#6D5B52] cursor-pointer"
                                    x-text="showRegPass ? 'Tutup' : 'Lihat'"></button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#4A3A33] mb-1">Konfirmasi Sandi</label>
                        <input :type="showRegPass ? 'text' : 'password'"
                               name="password_confirmation"
                               required
                               minlength="6"
                               placeholder="Ulangi kata sandi"
                               class="w-full bg-white border border-[#4A3A33]/15 focus:border-[#D57A40] rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#4A3A33] focus:outline-none">
                    </div>
                </div>
                @error('password')<p class="text-[11px] font-semibold text-red-600">{{ $message }}</p>@enderror

                <button type="submit"
                        :disabled="submitting"
                        class="w-full py-3.5 rounded-2xl bg-[#D57A40] hover:bg-[#BE6831] disabled:opacity-70 text-white text-xs font-extrabold shadow-md transition cursor-pointer mt-1">
                    <span x-text="submitting ? 'Membuat akun...' : 'Daftar & Mulai'"></span>
                </button>
            </form>

            <a href="{{ route('rg.landing') }}"
               class="inline-flex items-center justify-center gap-1.5 mt-6 text-xs font-bold text-[#6D5B52] hover:text-[#4A3A33] transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection