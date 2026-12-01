<x-app-layout>
    <x-slot name="title">Perangkat Saya â€” Manajemen Perangkat IoT & Kolam</x-slot>

    @php
        $totalDevices = $devices->count();
        $activeDevices = $devices->filter(function ($d) {
            $r = $d->readings->first();
            return $r && $r->reading_time && $r->reading_time->diffInMinutes(now()) <= 15;
        })->count();
        $waitingDevices = $devices->filter(fn ($d) => $d->readings->isEmpty())->count();
    @endphp

    <div class="py-7" x-data="{ search: '', showMqtt: false }">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-6">

            {{-- Pesan Sukses --}}
            @if(session('success'))
                <div class="p-4 rounded-xl bg-[#ECFDF5] border border-[#BBF7D0] text-[#15803D] flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-base"></i>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                    @if(session('device_code'))
                        <span class="text-xs bg-white px-2.5 py-1 rounded-lg border border-[#BBF7D0] font-mono text-[#374151]">
                            {{ session('device_code') }}
                        </span>
                    @endif
                </div>
            @endif

            {{-- Pesan Error Validasi --}}
            @if($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation text-base mt-0.5"></i>
                    <div class="text-xs sm:text-sm">
                        <p class="font-bold mb-1">Terjadi kesalahan pada input:</p>
                        <ul class="list-disc list-inside space-y-0.5 mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Header Halaman & Aksi Cepat (Gaya Referensi CoE STAS-RG) --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Manajemen Perangkat IoT</span>
                        </span>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-[#111827] leading-tight mt-2.5 mb-0">
                            Perangkat Saya
                        </h1>
                        <p class="text-xs sm:text-sm text-[#6B7280] mt-1 mb-0">
                            Kelola perangkat sensor kualitas air, pantau status pengiriman data, serta ubah informasi kolam.
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5 flex-wrap">
                        <button type="button"
                                @click="showMqtt = !showMqtt"
                                class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white hover:bg-[#F8FAF9] border border-[#D8E2DD] text-xs font-semibold text-[#374151] transition">
                            <i class="fa-solid fa-satellite-dish text-[#1B6B2F]"></i>
                            <span>Info Koneksi MQTT</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-[#6B7280] transition-transform" :class="{ 'rotate-180': showMqtt }"></i>
                        </button>

                        <button type="button"
                                data-modal-target="modal-create-device"
                                class="inline-flex items-center gap-2 bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs sm:text-sm font-bold py-2.5 px-4 rounded-xl shadow-xs transition">
                            <i class="fa-solid fa-plus text-xs"></i>
                            <span>Tambah Perangkat</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Panel Info MQTT (Tersimpan Rapi, Bisa Dibuka Jika Dibutuhkan) --}}
            <div x-show="showMqtt"
                 x-transition
                 style="display: none;"
                 class="p-4 rounded-2xl bg-[#F0F9FF] border border-[#BAE6FD] flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 border border-sky-200 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-satellite-dish text-sm"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold text-[#0C4A6E]">Komunikasi Sensor via MQTT</span>
                            <span class="px-2 py-0.5 rounded-full bg-white text-sky-700 text-[10px] font-mono font-bold border border-sky-200">
                                Port {{ config('mqtt.port', 1883) }}
                            </span>
                        </div>
                        <p class="text-xs text-sky-900/80 mt-1 mb-0">
                            Server Broker: <code class="font-mono text-[#0C4A6E] font-semibold">{{ config('mqtt.host') }}:{{ config('mqtt.port') }}</code>
                            &bull; Topik: <code class="font-mono text-[#0C4A6E] font-semibold">toksisitas/sensor-data</code>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-sky-800 hidden sm:inline">Perintah Layanan:</span>
                    <code class="px-3 py-1.5 rounded-lg bg-[#111827] text-emerald-400 font-mono text-xs select-all">php artisan mqtt:subscribe</code>
                </div>
            </div>

            {{-- 3 Kartu Ringkasan Singkat (Ikon & Badge Pastel) --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Total Perangkat</span>
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center">
                            <i class="fa-solid fa-microchip text-sm"></i>
                        </span>
                    </div>
                    <strong class="block text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">{{ $totalDevices }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700">Unit Terdaftar</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Sedang Aktif</span>
                        <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center">
                            <i class="fa-solid fa-signal text-sm"></i>
                        </span>
                    </div>
                    <strong class="block text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">{{ $activeDevices }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-700">Online Real-Time</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 shadow-xs flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <span class="text-xs sm:text-sm font-medium text-[#6B7280]">Menunggu Data</span>
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </span>
                    </div>
                    <strong class="block text-3xl font-extrabold text-[#111827] mt-2.5 mb-2">{{ $waitingDevices }}</strong>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700">Siaga Koneksi</span>
                    </div>
                </div>
            </div>

            {{-- Kartu Daftar Perangkat --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] shadow-xs overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#EEF2F0] bg-[#F8FAF9] flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#111827] m-0">Daftar Perangkat</h2>
                        <p class="text-xs text-[#6B7280] mt-0.5 mb-0">Menampilkan {{ $totalDevices }} perangkat terdaftar</p>
                    </div>

                    <div class="relative w-full sm:w-72">
                        <i class="fa-solid fa-magnifying-glass text-xs text-[#9CA3AF] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text"
                               x-model="search"
                               placeholder="Cari nama, kode, atau lokasi..."
                               class="w-full pl-9 pr-3.5 py-2 text-xs rounded-xl border border-[#D8E2DD] bg-white text-[#111827] placeholder-[#9CA3AF] focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                    </div>
                </div>

                @if($devices->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#F8F9FA] border border-[#E5E7EB] text-[#9CA3AF] mb-4">
                            <i class="fa-solid fa-microchip text-2xl"></i>
                        </span>
                        <p class="text-sm font-bold text-[#111827] mb-1">Belum ada perangkat terdaftar</p>
                        <p class="text-xs text-[#6B7280] mb-5 max-w-sm mx-auto">
                            Tambahkan perangkat sensor pertama Anda untuk mulai memantau kualitas air secara langsung.
                        </p>
                        <button type="button"
                                data-modal-target="modal-create-device"
                                class="inline-flex items-center gap-2 bg-[#1B6B2F] hover:bg-[#14532D] text-white text-xs font-semibold py-2.5 px-4 rounded-xl transition">
                            <i class="fa-solid fa-plus"></i>
                            <span>Tambah Perangkat Sekarang</span>
                        </button>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs uppercase tracking-wider text-[#6B7280] bg-[#FAFBFC] border-b border-[#E5E7EB]">
                                    <th class="px-6 py-3.5 font-bold">Nama Perangkat</th>
                                    <th class="px-6 py-3.5 font-bold">Kode Perangkat</th>
                                    <th class="px-6 py-3.5 font-bold">Lokasi</th>
                                    <th class="px-6 py-3.5 font-bold">Status & Data Terbaru</th>
                                    <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E5E7EB]">
                                @foreach($devices as $device)
                                    @php
                                        $latestReading = $device->readings->first();
                                        $isRecent = $latestReading && $latestReading->reading_time && $latestReading->reading_time->diffInMinutes(now()) <= 15;
                                        $searchHaystack = strtolower(($device->name ?? '') . ' ' . ($device->device_code ?? '') . ' ' . ($device->location ?? ''));
                                    @endphp
                                    <tr id="device-row-{{ $device->id }}"
                                        x-show="search.trim() === '' || @js($searchHaystack).includes(search.toLowerCase().trim())"
                                        class="hover:bg-[#F9FAFB] transition group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-[#F3F4F6] text-[#4B5563] flex items-center justify-center flex-shrink-0 group-hover:bg-[#ECFDF5] group-hover:text-[#1B6B2F] transition">
                                                    <i class="fa-solid fa-microchip text-sm"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <a href="{{ route('devices.show', $device) }}"
                                                       class="font-bold text-[#111827] hover:text-[#1B6B2F] transition block truncate">
                                                        {{ $device->name }}
                                                    </a>
                                                    <span class="text-xs text-[#9CA3AF] block truncate max-w-xs">
                                                        {{ $device->description ?: 'Tanpa deskripsi' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#F1F3F5] text-[#4B5563] font-mono text-xs border border-[#E5E7EB]">
                                                    {{ $device->device_code }}
                                                </span>
                                                <button type="button"
                                                        onclick="copyDeviceCode('{{ $device->device_code }}', this)"
                                                        title="Salin kode perangkat"
                                                        class="w-7 h-7 rounded-lg text-[#9CA3AF] hover:text-[#1B6B2F] hover:bg-[#ECFDF5] flex items-center justify-center transition">
                                                    <i class="fa-regular fa-copy text-xs"></i>
                                                </button>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-[#4B5563] whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 text-xs">
                                                <i class="fa-solid fa-location-dot text-[#9CA3AF]"></i>
                                                <span>{{ $device->location ?: 'Belum diisi' }}</span>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap" id="device-reading-cell-{{ $device->id }}">
                                            @if($latestReading)
                                                <div class="space-y-1">
                                                    <div class="flex items-center gap-2">
                                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold border {{ $isRecent ? 'bg-[#ECFDF5] text-[#15803D] border-[#BBF7D0]' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                                            <span class="w-1.5 h-1.5 rounded-full {{ $isRecent ? 'bg-[#1B6B2F]' : 'bg-amber-500' }}"></span>
                                                            {{ $isRecent ? 'Aktif' : 'Siaga' }}
                                                        </span>
                                                        <span class="text-[11px] text-[#9CA3AF]">
                                                            {{ $latestReading->reading_time->diffForHumans() }}
                                                        </span>
                                                    </div>
                                                    <div class="text-xs text-[#4B5563] font-medium">
                                                        @if($latestReading->water_temperature !== null)
                                                            <span>Suhu {{ number_format($latestReading->water_temperature, 1) }}Â°C</span> &bull;
                                                        @endif
                                                        @if($latestReading->ph !== null)
                                                            <span>pH {{ number_format($latestReading->ph, 1) }}</span> &bull;
                                                        @endif
                                                        @if($latestReading->dissolved_oxygen !== null)
                                                            <span>DO {{ number_format($latestReading->dissolved_oxygen, 1) }} mg/L</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gray-100 text-[#6B7280] text-[11px] font-semibold">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                                    Menunggu Data
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('devices.show', $device) }}"
                                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#1B6B2F] hover:bg-[#14532D] text-white font-semibold text-xs transition"
                                                   title="Pantau data sensor">
                                                    <i class="fa-solid fa-eye text-[11px]"></i>
                                                    <span>Pantau</span>
                                                </a>

                                                <button type="button"
                                                        data-id="{{ $device->id }}"
                                                        data-name="{{ $device->name }}"
                                                        data-code="{{ $device->device_code }}"
                                                        data-location="{{ $device->location }}"
                                                        data-description="{{ $device->description }}"
                                                        onclick="openEditModalFromData(this)"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#E5E7EB] bg-white hover:border-[#1B6B2F] hover:text-[#1B6B2F] text-[#4B5563] font-semibold text-xs transition"
                                                        title="Edit perangkat">
                                                    <i class="fa-regular fa-pen-to-square text-xs"></i>
                                                    <span>Edit</span>
                                                </button>

                                                <button type="button"
                                                        onclick="confirmDeleteDevice({{ $device->id }}, '{{ addslashes($device->name) }}', '{{ $device->device_code }}')"
                                                        class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg border border-[#E5E7EB] bg-white hover:border-red-300 hover:bg-red-50 hover:text-red-600 text-[#6B7280] text-xs transition"
                                                        title="Hapus perangkat">
                                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                                    <span class="sr-only">Hapus</span>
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
    </div>

    {{-- MODAL 1: Tambah Perangkat Baru --}}
    <div id="modal-create-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm p-4 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-md bg-white rounded-2xl border border-[#E5E7EB] shadow-xl my-auto overflow-hidden">
            <form action="{{ route('devices.store') }}" method="POST">
                @csrf
                <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB] bg-[#FAFBFC]">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#ECFDF5] text-[#1B6B2F] flex items-center justify-center">
                            <i class="fa-solid fa-microchip text-sm"></i>
                        </span>
                        <h3 class="text-sm font-bold text-[#111827] m-0">Tambah Perangkat Baru</h3>
                    </div>
                    <button type="button" data-modal-hide="modal-create-device" class="text-[#6B7280] hover:text-[#111827] bg-transparent border-0 p-1 cursor-pointer" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label for="input-create-name" class="block text-xs font-bold text-[#374151] mb-1.5">
                            Nama Perangkat <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="input-create-name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Buoy Kolam Nila #1"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition"
                               required>
                        <x-input-error :messages="$errors->get('name')" class="text-xs text-red-500 mt-1" />
                    </div>

                    <div>
                        <label for="input-create-location" class="block text-xs font-bold text-[#374151] mb-1.5">Lokasi</label>
                        <input type="text"
                               id="input-create-location"
                               name="location"
                               value="{{ old('location') }}"
                               placeholder="Contoh: Waduk Cirata Blok A-4"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition">
                        <x-input-error :messages="$errors->get('location')" class="text-xs text-red-500 mt-1" />
                    </div>

                    <div>
                        <label for="input-create-description" class="block text-xs font-bold text-[#374151] mb-1.5">Deskripsi</label>
                        <textarea id="input-create-description"
                                  name="description"
                                  rows="3"
                                  placeholder="Catatan singkat mengenai kolam atau perangkat..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition resize-none">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="text-xs text-red-500 mt-1" />
                    </div>

                    <div class="p-3 rounded-xl bg-[#ECFDF5]/70 border border-[#BBF7D0] text-xs text-[#15803D] flex items-start gap-2">
                        <i class="fa-solid fa-circle-info mt-0.5"></i>
                        <span>Kode unik perangkat (<code class="font-mono font-bold">DEV-XXXXXX</code>) akan dibuat otomatis oleh sistem.</span>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 px-5 py-3.5 border-t border-[#F0F1F3] bg-[#FAFBFC]">
                    <button type="button" data-modal-hide="modal-create-device" class="px-4 py-2 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-xs hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white font-semibold text-xs transition">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Perangkat</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: Edit Perangkat --}}
    <div id="modal-edit-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm p-4 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-md bg-white rounded-2xl border border-[#E5E7EB] shadow-xl my-auto overflow-hidden">
            <form id="form-edit-device" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="index">

                <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB] bg-[#FAFBFC]">
                    <div>
                        <h3 class="text-sm font-bold text-[#111827] m-0">Edit Perangkat</h3>
                        <span id="modal-edit-code-badge" class="font-mono text-[11px] text-[#6B7280]"></span>
                    </div>
                    <button type="button" onclick="closeEditModal()" class="text-[#6B7280] hover:text-[#111827] bg-transparent border-0 p-1 cursor-pointer" aria-label="Tutup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <label for="modal-edit-name" class="block text-xs font-bold text-[#374151] mb-1.5">
                            Nama Perangkat <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="modal-edit-name"
                               name="name"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition"
                               required>
                    </div>

                    <div>
                        <label for="modal-edit-location" class="block text-xs font-bold text-[#374151] mb-1.5">Lokasi</label>
                        <input type="text"
                               id="modal-edit-location"
                               name="location"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition">
                    </div>

                    <div>
                        <label for="modal-edit-description" class="block text-xs font-bold text-[#374151] mb-1.5">Deskripsi</label>
                        <textarea id="modal-edit-description"
                                  name="description"
                                  rows="3"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 text-sm outline-none transition resize-none"></textarea>
                    </div>

                    <div class="p-3 rounded-xl bg-[#F8F9FA] border border-[#E5E7EB] text-[11px] text-[#4B5563] flex items-center justify-between gap-2">
                        <span>Topik MQTT:</span>
                        <code id="modal-edit-mqtt-topic" class="font-mono text-[#111827] font-bold truncate"></code>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 px-5 py-3.5 border-t border-[#F0F1F3] bg-[#FAFBFC]">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-xs hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1B6B2F] hover:bg-[#14532D] text-white font-semibold text-xs transition">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 3: Konfirmasi Hapus Perangkat --}}
    <div id="modal-delete-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm p-4 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-sm bg-white rounded-2xl border border-[#E5E7EB] shadow-xl p-6 text-center">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-red-50 text-red-600 mb-3 border border-red-100">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </span>
            <h3 class="text-base font-bold text-[#111827] mb-1.5">Hapus Perangkat?</h3>
            <p class="text-xs text-[#4B5563] mb-5 leading-relaxed">
                Anda yakin ingin menghapus <strong id="delete-name-display" class="text-[#111827]"></strong> (<span id="delete-code-display" class="font-mono text-[#374151]"></span>)? Riwayat data sensor perangkat ini akan ikut terhapus permanen.
            </p>

            <form id="form-delete-device" method="POST" action="">
                @csrf
                @method('DELETE')
                <input type="hidden" name="redirect_to" value="index">
                <div class="flex items-center justify-center gap-2.5">
                    <button type="button" onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-xs hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold text-xs transition">
                        <i class="fa-regular fa-trash-can"></i>
                        <span>Ya, Hapus</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function copyDeviceCode(code, btn) {
            navigator.clipboard.writeText(code).then(() => {
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.className = 'fa-solid fa-check text-[#1B6B2F] text-xs';
                    setTimeout(() => { icon.className = 'fa-regular fa-copy text-xs'; }, 2000);
                }
            }).catch(err => alert('Gagal menyalin kode: ' + err));
        }

        const openCreateModal = () => {
            const el = document.getElementById('modal-create-device');
            if (el) {
                el.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                setTimeout(() => document.getElementById('input-create-name')?.focus(), 50);
            }
        };

        const closeCreateModal = () => {
            const el = document.getElementById('modal-create-device');
            if (el) {
                el.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        };

        document.querySelectorAll('[data-modal-target="modal-create-device"]').forEach(btn => btn.addEventListener('click', openCreateModal));
        document.querySelectorAll('[data-modal-hide="modal-create-device"]').forEach(btn => btn.addEventListener('click', closeCreateModal));

        function openEditModalFromData(btn) {
            openEditModal({
                id: btn.dataset.id,
                name: btn.dataset.name,
                device_code: btn.dataset.code,
                location: btn.dataset.location,
                description: btn.dataset.description
            });
        }

        function openEditModal(payload) {
            const modal = document.getElementById('modal-edit-device');
            const form = document.getElementById('form-edit-device');
            form.action = `/user/devices/${payload.id}`;
            document.getElementById('modal-edit-name').value = payload.name ?? '';
            document.getElementById('modal-edit-location').value = payload.location ?? '';
            document.getElementById('modal-edit-description').value = payload.description ?? '';
            document.getElementById('modal-edit-code-badge').textContent = `Kode: ${payload.device_code}`;
            document.getElementById('modal-edit-mqtt-topic').textContent = `toksisitas/devices/${payload.device_code}/telemetry`;
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            setTimeout(() => document.getElementById('modal-edit-name')?.focus(), 50);
        }

        function closeEditModal() {
            const modal = document.getElementById('modal-edit-device');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }

        function confirmDeleteDevice(id, name, code) {
            const form = document.getElementById('form-delete-device');
            form.action = `/user/devices/${id}`;
            document.getElementById('delete-name-display').textContent = name;
            document.getElementById('delete-code-display').textContent = code;
            const modal = document.getElementById('modal-delete-device');
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('modal-delete-device');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }

        ['modal-create-device', 'modal-edit-device', 'modal-delete-device'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                    }
                });
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeCreateModal();
                closeEditModal();
                closeDeleteModal();
            }
        });

        @if(request()->has('open_create') || $errors->any())
            openCreateModal();
        @endif

        // Pembaruan Data Sensor Real-Time
        function showIndexToast(msg) {
            let container = document.getElementById('index-toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'index-toast-container';
                container.className = 'fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none';
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto bg-[#111827] text-white text-xs font-semibold px-4 py-3 rounded-xl shadow-lg flex items-center gap-2.5';
            toast.innerHTML = `<span class="w-2 h-2 rounded-full bg-[#1B6B2F]"></span><span>${msg}</span>`;
            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        function updateDeviceRowRealtime(data) {
            if (!data || !data.device) return;

            const deviceId = data.device.id;
            const reading = data.reading || {};
            const cell = document.getElementById('device-reading-cell-' + deviceId);
            const row = document.getElementById('device-row-' + deviceId);

            if (row) {
                row.classList.add('bg-[#ECFDF5]/50');
                setTimeout(() => row.classList.remove('bg-[#ECFDF5]/50'), 1500);
            }

            if (cell) {
                const temp = reading.water_temperature != null ? `Suhu ${parseFloat(reading.water_temperature).toFixed(1)}Â°C` : '--';
                const ph = reading.ph != null ? `pH ${parseFloat(reading.ph).toFixed(1)}` : '--';
                const doVal = reading.dissolved_oxygen != null ? `DO ${parseFloat(reading.dissolved_oxygen).toFixed(1)} mg/L` : '--';

                cell.innerHTML = `
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#ECFDF5] text-[#15803D] border border-[#BBF7D0]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#1B6B2F]"></span>
                                Aktif
                            </span>
                            <span class="text-[11px] text-[#1B6B2F] font-semibold">Baru saja</span>
                        </div>
                        <div class="text-xs text-[#4B5563] font-medium">
                            <span>${temp}</span> &bull; <span>${ph}</span> &bull; <span>${doVal}</span>
                        </div>
                    </div>
                `;
            }

            showIndexToast(`Data baru diterima dari <strong>${data.device.name}</strong> (Suhu ${reading.water_temperature ?? '--'}Â°C)`);
        }

        function initIndexEcho() {
            const connect = () => {
                if (window.Echo) {
                    window.Echo.channel('telemetry.user.{{ Auth::id() }}')
                        .listen('.TelemetryReceived', (data) => updateDeviceRowRealtime(data));
                } else {
                    setTimeout(connect, 1000);
                }
            };
            connect();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initIndexEcho);
        } else {
            initIndexEcho();
        }
    </script>
</x-app-layout>
