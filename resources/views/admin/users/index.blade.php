<x-app-layout>
    <x-slot name="title">Manajemen Pengguna</x-slot>

    <div class="py-7" x-data="{ search: '', deleteModal: false, deleteUrl: '', deleteName: '', deleteEmail: '' }">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-6">

            {{-- Pesan Sukses / Error --}}
            @if(session('success'))
                <div class="p-4 rounded-xl bg-[#ECFDF5] border border-[#BBF7D0] text-[#15803D] flex items-center gap-3 text-sm font-semibold">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3 text-sm font-semibold">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Header & Tombol Tambah (Gaya Referensi CoE STAS-RG) --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Kontrol Akses Admin</span>
                        </span>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-[#111827] leading-tight mt-2.5 mb-0">
                            Manajemen Pengguna
                        </h1>
                        <p class="text-xs sm:text-sm text-[#6B7280] mt-1 mb-0">
                            Kelola daftar akun pengguna, informasi kontak, serta akses pemantauan kualitas air.
                        </p>
                    </div>

                    <a href="{{ route('users.create') }}"
                       class="inline-flex items-center gap-2 bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs sm:text-sm font-bold py-2.5 px-4 rounded-xl shadow-xs transition">
                        <i class="fa-solid fa-user-plus text-xs"></i>
                        <span>Tambah Pengguna</span>
                    </a>
                </div>
            </div>

            {{-- 3 Kartu Ringkasan Sistem (Ikon & Badge Pastel) --}}
            @php
                $totalAdminCount = \App\Models\User::where('role', 'admin')->count();
                $totalSystemDevices = \App\Models\Device::count();
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Total Pengguna</span>
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center">
                            <i class="fa-solid fa-users text-sm"></i>
                        </span>
                    </div>
                    <strong class="block text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">{{ number_format($users->count()) }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700">Akun Terdaftar</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Total Admin</span>
                        <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center">
                            <i class="fa-solid fa-user-shield text-sm"></i>
                        </span>
                    </div>
                    <strong class="block text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">{{ number_format($totalAdminCount) }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-700">Hak Akses Penuh</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs p-5 flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Perangkat Terdaftar</span>
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center">
                            <i class="fa-solid fa-microchip text-sm"></i>
                        </span>
                    </div>
                    <strong class="block text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">{{ number_format($totalSystemDevices) }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700">Sensor Aktif Sistem</span>
                    </div>
                </div>
            </div>

            {{-- Kartu Daftar Pengguna --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#EEF2F0] bg-[#F8FAF9] flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#111827] m-0">Daftar Pengguna</h2>
                        <p class="text-xs text-[#6B7280] mt-0.5 mb-0">Total {{ $users->count() }} akun pengguna terdaftar</p>
                    </div>

                    <div class="relative w-full sm:w-72">
                        <i class="fa-solid fa-magnifying-glass text-xs text-[#9CA3AF] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text"
                               x-model="search"
                               placeholder="Cari nama, email, atau telepon..."
                               class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl border border-[#D8E2DD] bg-white text-[#111827] placeholder-[#9CA3AF] focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                    </div>
                </div>

                @if($users->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#F8F9FA] border border-[#E5E7EB] text-[#9CA3AF] mb-4">
                            <i class="fa-solid fa-users text-2xl"></i>
                        </span>
                        <p class="text-sm font-bold text-[#111827] mb-1">Belum ada akun pengguna</p>
                        <p class="text-xs text-[#6B7280] mb-5 max-w-sm mx-auto">
                            Tambahkan akun pengguna baru agar dapat mengakses dasbor pemantauan sensor.
                        </p>
                        <a href="{{ route('users.create') }}"
                           class="inline-flex items-center gap-2 bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold py-2.5 px-4 rounded-xl transition">
                            <i class="fa-solid fa-plus"></i>
                            <span>Tambah Pengguna</span>
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs uppercase tracking-wider text-[#6B7280] bg-[#FAFBFC] border-b border-[#E5E7EB]">
                                    <th class="px-6 py-3.5 font-bold">Nama</th>
                                    <th class="px-6 py-3.5 font-bold">Email</th>
                                    <th class="px-6 py-3.5 font-bold">Telepon</th>
                                    <th class="px-6 py-3.5 font-bold">Perangkat</th>
                                    <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E5E7EB]">
                                @foreach($users as $user)
                                    @php
                                        $initials = collect(explode(' ', trim($user->name ?? 'U')))
                                            ->filter()->take(2)
                                            ->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))
                                            ->implode('');
                                        $searchHaystack = strtolower(($user->name ?? '') . ' ' . ($user->email ?? '') . ' ' . ($user->phone ?? ''));
                                    @endphp
                                    <tr x-show="search.trim() === '' || @js($searchHaystack).includes(search.toLowerCase().trim())"
                                        class="hover:bg-[#F9FAFB] transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <span class="w-9 h-9 rounded-full bg-[#ECFDF5] text-[#15803D] border border-[#BBF7D0] flex items-center justify-center text-xs font-extrabold flex-shrink-0">
                                                    {{ $initials }}
                                                </span>
                                                <div class="min-w-0">
                                                    <div class="font-bold text-[#111827] truncate">{{ $user->name }}</div>
                                                    @if($user->created_at)
                                                        <div class="text-[11px] text-[#9CA3AF]">Bergabung {{ $user->created_at->translatedFormat('d M Y') }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-[#4B5563]">
                                            <span class="inline-flex items-center gap-2 text-xs font-medium">
                                                <i class="fa-regular fa-envelope text-[#9CA3AF]"></i>
                                                <span>{{ $user->email }}</span>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-[#4B5563]">
                                            <span class="inline-flex items-center gap-2 text-xs font-medium">
                                                <i class="fa-solid fa-phone text-[11px] text-[#9CA3AF]"></i>
                                                <span>{{ $user->phone ?: 'â€”' }}</span>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F3F4F6] text-[#4B5563] text-xs font-semibold border border-[#E5E7EB]">
                                                <i class="fa-solid fa-microchip text-[10px] text-[#1B6B2F]"></i>
                                                <span>{{ $user->devices_count ?? 0 }} perangkat</span>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <a href="{{ route('users.edit', $user->id) }}"
                                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E5E7EB] bg-white text-xs font-semibold text-[#374151] hover:border-[#1B6B2F] hover:text-[#1B6B2F] transition">
                                                    <i class="fa-regular fa-pen-to-square text-[11px]"></i>
                                                    <span>Edit</span>
                                                </a>

                                                <button type="button"
                                                        @click="deleteUrl = '{{ route('users.destroy', $user->id) }}'; deleteName = @js($user->name); deleteEmail = @js($user->email); deleteModal = true"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E5E7EB] bg-white text-xs font-semibold text-red-600 hover:border-red-300 hover:bg-red-50 transition">
                                                    <i class="fa-regular fa-trash-can text-[11px]"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Modal Konfirmasi Hapus Pengguna --}}
        <div x-show="deleteModal"
             @keydown.escape.window="deleteModal = false"
             @click.self="deleteModal = false"
             style="display: none;"
             class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm p-4 flex items-center justify-center">
            <div class="w-full max-w-sm bg-white rounded-2xl border border-[#E5E7EB] shadow-xl p-6 text-center">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-red-50 text-red-600 mb-3 border border-red-100">
                    <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                </span>
                <h3 class="text-base font-bold text-[#111827] mb-1.5">Hapus Pengguna?</h3>
                <p class="text-xs text-[#4B5563] mb-5 leading-relaxed">
                    Anda yakin ingin menghapus akun <strong class="text-[#111827]" x-text="deleteName"></strong> (<span x-text="deleteEmail"></span>)? Tindakan ini tidak dapat dibatalkan.
                </p>

                <form :action="deleteUrl" method="POST" class="flex items-center gap-2.5">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="deleteModal = false"
                            class="flex-1 px-4 py-2.5 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-xs hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold text-xs transition">
                        <i class="fa-regular fa-trash-can"></i>
                        <span>Ya, Hapus</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
