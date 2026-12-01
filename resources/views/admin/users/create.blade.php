<x-app-layout>
    <x-slot name="title">Tambah Pengguna Baru</x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Header Halaman --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Manajemen Pengguna</span>
                        </span>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-[#111827] leading-tight mt-2.5 mb-0">Tambah Pengguna Baru</h1>
                        <p class="text-xs sm:text-sm text-[#6B7280] mt-1 mb-0">Buat akun pengguna baru untuk mengakses dasbor pemantauan AquaSmart.</p>
                    </div>

                    <a href="{{ route('users.index') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-[#F8FAF9] border border-[#D8E2DD] text-xs font-semibold text-[#374151] transition">
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation text-base mt-0.5"></i>
                    <div class="text-xs">
                        <p class="font-bold mb-1">Terjadi kesalahan pada input:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3 text-xs font-semibold">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Form Card --}}
            <div class="bg-white rounded-2xl border border-[#DCE6E0] border-t-4 border-t-[#1B6B2F] shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#DCE6E0] bg-[#F4F9F6]">
                    <h2 class="text-sm font-bold text-[#0D2016]">Informasi Akun</h2>
                    <p class="text-xs text-[#6B7280] mt-0.5">Lengkapi data profil dan kredensial login pengguna.</p>
                </div>

                <form method="POST" action="{{ route('users.store') }}" class="p-6 space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-xs font-bold text-[#374151] mb-1.5">Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Budi Santoso"
                                   class="block w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] text-[#111827] placeholder-[#9CA3AF] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition"
                                   required
                                   autofocus>
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-[#374151] mb-1.5">Alamat Email</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email') }}"
                                   placeholder="nama@email.com"
                                   class="block w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] text-[#111827] placeholder-[#9CA3AF] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition"
                                   required>
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-[#374151] mb-1.5">Nomor Telepon</label>
                            <input type="text"
                                   name="phone"
                                   id="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="block w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] text-[#111827] placeholder-[#9CA3AF] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition"
                                   required>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-[#374151] mb-1.5">Kata Sandi</label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   placeholder="Minimal 8 karakter"
                                   class="block w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] text-[#111827] placeholder-[#9CA3AF] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition"
                                   required>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-[#374151] mb-1.5">Konfirmasi Kata Sandi</label>
                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   placeholder="Ulangi kata sandi"
                                   class="block w-full px-3.5 py-2.5 text-sm rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] text-[#111827] placeholder-[#9CA3AF] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition"
                                   required>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[#F0F1F3] flex items-center justify-end gap-3">
                        <a href="{{ route('users.index') }}"
                           class="px-4 py-2.5 rounded-xl border border-[#E5E7EB] bg-white text-xs font-semibold text-[#4B5563] hover:bg-[#F9FAFB] transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold transition">
                            <i class="fa-solid fa-check"></i>
                            <span>Simpan Pengguna</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
