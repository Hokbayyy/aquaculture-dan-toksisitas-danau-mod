<x-app-layout>
    <x-slot name="title">{{ __('ui.my_devices') }} — Manajemen Perangkat IoT & Kolam</x-slot>
    <div class="py-8">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6">

            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-[#EAF8E8] border border-[#BBEABE] text-[#088E00] flex items-center justify-between shadow-sm animate-in fade-in duration-200">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
                @if(session('device_code'))
                <span class="text-xs bg-white px-2.5 py-1 rounded-md border border-[#BBEABE] font-mono text-gray-700">
                    {{ session('device_code') }}
                </span>
                @endif
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-start gap-3 shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-lg mt-0.5"></i>
                <div class="text-sm">
                    <p class="font-bold mb-1">Terjadi kesalahan pada input:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Judul Halaman & Action Bar --}}
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#0AB600] text-white shadow-sm">
                        <i class="fa-solid fa-microchip text-xl"></i>
                    </span>
                    <div>
                        <h1 class="text-2xl font-bold text-[#111827] leading-tight">
                            {{ __('ui.my_devices') }}
                        </h1>
                        <p class="text-sm text-[#4B5563]">
                            Kelola perangkat telemetri IoT, pantau koneksi MQTT, serta edit atau hapus perangkat kolam.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[rgba(10,182,0,0.08)] text-[#0AB600] text-xs font-semibold border border-[rgba(10,182,0,0.18)]">
                        <i class="fa-solid fa-circle-nodes"></i>
                        {{ trans_choice('ui.device_count', $devices->count(), ['count' => $devices->count()]) }}
                    </span>

                    <button type="button"
                        data-modal-target="modal-create-device"
                        class="inline-flex items-center gap-2 bg-[#0AB600] hover:bg-[#089A00] text-white text-sm font-semibold py-2.5 px-4 rounded-xl shadow-sm transition">
                        <i class="fa-solid fa-plus"></i>
                        {{ __('ui.add_new_device') }}
                    </button>
                </div>
            </div>

            {{-- MQTT IoT Info Banner --}}
            <div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-blue-50/80 via-white to-emerald-50/80 border border-blue-200/60 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-satellite-dish text-base"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-900">Komunikasi Sensor via MQTT</span>
                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-mono font-bold">Port 1883</span>
                        </div>
                        <p class="text-xs text-gray-600 mt-0.5">
                            Broker: <code class="font-mono text-gray-800 font-semibold">{{ config('mqtt.host') }}:{{ config('mqtt.port') }}</code> &bull; Topik: <code class="font-mono text-gray-800 font-semibold">toksisitas/sensor-data</code>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-gray-500 hidden sm:inline">Daemon Terminal:</span>
                    <code class="px-3 py-1.5 rounded-lg bg-gray-900 text-emerald-400 font-mono text-xs select-all">php artisan mqtt:subscribe</code>
                </div>
            </div>

            {{-- Kartu Daftar Device --}}
            <div class="bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-[#E5E7EB] flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#111827]">{{ __('ui.device_list') }}</h2>
                    <span class="text-xs text-gray-400">Total: {{ $devices->count() }} perangkat</span>
                </div>

                @if($devices->isEmpty())
                <div class="px-6 py-16 text-center">
                    <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#F8F9FA] border border-[#E5E7EB] text-[#9CA3AF] mb-4">
                        <i class="fa-solid fa-satellite-dish text-2xl"></i>
                    </span>
                    <p class="text-[#111827] font-semibold mb-1">{{ __('ui.no_devices_title') }}</p>
                    <p class="text-sm text-[#6B7280] mb-5 max-w-sm mx-auto">{{ __('ui.no_devices_desc') }}</p>
                    <button type="button"
                        data-modal-target="modal-create-device"
                        class="inline-flex items-center gap-2 bg-[#0AB600] hover:bg-[#089A00] text-white text-xs font-semibold py-2.5 px-4 rounded-xl shadow-sm transition">
                        <i class="fa-solid fa-plus"></i> Tambah Perangkat Sekarang
                    </button>
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-xs uppercase tracking-wider text-[#6B7280] bg-[#FAFBFC] border-b border-[#E5E7EB]">
                                <th class="px-6 py-3.5 font-bold">{{ __('ui.name') }}</th>
                                <th class="px-6 py-3.5 font-bold">{{ __('ui.device_code') }}</th>
                                <th class="px-6 py-3.5 font-bold">{{ __('ui.location') }}</th>
                                <th class="px-6 py-3.5 font-bold">Status Telemetri</th>
                                <th class="px-6 py-3.5 font-bold text-right">{{ __('ui.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB]">
                            @foreach($devices as $device)
                            @php
                                $latestReading = $device->readings->first();
                                $isRecent = $latestReading && $latestReading->reading_time && $latestReading->reading_time->diffInMinutes(now()) <= 15;
                            @endphp
                            <tr id="device-row-{{ $device->id }}" class="hover:bg-[#F9FAFB] transition group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0 group-hover:bg-[#EAF8E8] group-hover:text-[#0AB600] transition">
                                            <i class="fa-solid fa-microchip"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('devices.show', $device) }}" class="font-bold text-[#111827] hover:text-[#0AB600] transition block truncate">
                                                {{ $device->name }}
                                            </a>
                                            <span class="text-xs text-gray-400 block truncate max-w-xs">
                                                {{ $device->description ?: 'Tidak ada deskripsi' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="inline-flex items-center gap-1.5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#F1F3F5] text-[#4B5563] font-mono text-xs border border-[#E5E7EB]">
                                            {{ $device->device_code }}
                                        </span>
                                        <button type="button"
                                            onclick="copyDeviceCode('{{ $device->device_code }}', this)"
                                            title="Salin Kode Perangkat"
                                            class="w-7 h-7 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center transition">
                                            <i class="fa-regular fa-copy text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-[#4B5563]">
                                    <span class="inline-flex items-center gap-1.5 text-xs">
                                        <i class="fa-solid fa-location-dot text-gray-400"></i>
                                        {{ $device->location ?: '—' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4" id="device-reading-cell-{{ $device->id }}">
                                    @if($latestReading)
                                        <div class="space-y-1">
                                            <div class="flex items-center gap-2">
                                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold {{ $isRecent ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $isRecent ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' }}"></span>
                                                    {{ $isRecent ? 'Online' : 'Standby' }}
                                                </span>
                                                <span class="text-[11px] text-gray-400">
                                                    {{ $latestReading->reading_time->diffForHumans() }}
                                                </span>
                                            </div>
                                            <div class="text-[11px] text-gray-600 font-medium">
                                                @if($latestReading->water_temperature !== null)
                                                    <span>{{ number_format($latestReading->water_temperature, 1) }}°C</span> &bull;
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
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gray-100 text-gray-500 text-[11px] font-medium">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            Menunggu Data
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        {{-- Tombol Lihat/Detail --}}
                                        <a href="{{ route('devices.show', $device) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-[#0AB600] hover:text-[#0AB600] text-gray-700 font-semibold text-xs transition"
                                            title="Lihat Telemetri Sensor Real-Time">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                            <span>Pantau</span>
                                        </a>

                                        {{-- Tombol Edit Modal --}}
                                        <button type="button"
                                            data-id="{{ $device->id }}"
                                            data-name="{{ $device->name }}"
                                            data-code="{{ $device->device_code }}"
                                            data-location="{{ $device->location }}"
                                            data-description="{{ $device->description }}"
                                            onclick="openEditModalFromData(this)"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-gray-200 hover:border-amber-500 hover:text-amber-600 text-gray-700 font-semibold text-xs transition"
                                            title="Edit Nama / Lokasi Perangkat">
                                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            <span>Edit</span>
                                        </button>

                                        {{-- Tombol Hapus Modal --}}
                                        <button type="button"
                                            onclick="confirmDeleteDevice({{ $device->id }}, '{{ addslashes($device->name) }}', '{{ $device->device_code }}')"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-gray-200 hover:border-red-500 hover:text-red-600 text-gray-500 font-semibold text-xs transition"
                                            title="Hapus Perangkat">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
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

    {{-- MODAL 1: Tambah Device Baru --}}
    <div id="modal-create-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm p-3 sm:p-6 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-lg bg-white rounded-2xl border border-[#E5E7EB] shadow-2xl my-auto flex flex-col max-h-[calc(100vh-2rem)] sm:max-h-[calc(100vh-3rem)] overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <form action="{{ route('devices.store') }}" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf

                {{-- Modal Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-[#E5E7EB] bg-white shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#EAF8E8] text-[#0AB600]">
                            <i class="fa-solid fa-microchip text-sm"></i>
                        </span>
                        <h3 class="text-base font-bold text-[#111827]">{{ __('ui.add_new_device') }}</h3>
                    </div>
                    <button type="button" data-modal-hide="modal-create-device" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition text-lg leading-none" aria-label="Close modal">&times;</button>
                </div>

                {{-- Modal Body --}}
                <div class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
                    <div>
                        <label for="input-create-name" class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">
                            {{ __('ui.device_name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            id="input-create-name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Buoy Kolam Pembesaran Nila #1"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition"
                            required>
                        <x-input-error :messages="$errors->get('name')" class="text-xs text-red-500 mt-1" />
                    </div>

                    <div>
                        <label for="input-create-location" class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">
                            {{ __('ui.location') }}
                        </label>
                        <input type="text"
                            id="input-create-location"
                            name="location"
                            value="{{ old('location') }}"
                            placeholder="Contoh: Waduk Cirata Blok A-4"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition">
                        <x-input-error :messages="$errors->get('location')" class="text-xs text-red-500 mt-1" />
                    </div>

                    <div>
                        <label for="input-create-description" class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">
                            {{ __('ui.description') }}
                        </label>
                        <textarea id="input-create-description"
                            name="description"
                            rows="3"
                            placeholder="Catatan mengenai jenis tambak, kedalaman sensor, atau spesifikasi..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition resize-none">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="text-xs text-red-500 mt-1" />
                    </div>

                    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200/60 text-xs text-blue-800 flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-info text-blue-600 mt-0.5"></i>
                        <span>Kode unik perangkat (<code class="font-mono font-bold">DEV-XXXXXX</code>) akan dibuat otomatis untuk diisi pada firmware mikrokontroler.</span>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-[#E5E7EB] bg-[#F9FAFB] shrink-0">
                    <button type="button" data-modal-hide="modal-create-device" class="px-4 py-2.5 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-sm hover:bg-gray-100 transition">
                        {{ __('ui.cancel') }}
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0AB600] hover:bg-[#089A00] text-white font-semibold text-sm shadow-sm transition">
                        <i class="fa-solid fa-plus text-xs"></i>
                        {{ __('ui.save_device') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: Edit Device --}}
    <div id="modal-edit-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm p-3 sm:p-6 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-lg bg-white rounded-2xl border border-[#E5E7EB] shadow-2xl my-auto flex flex-col max-h-[calc(100vh-2rem)] sm:max-h-[calc(100vh-3rem)] overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <form id="form-edit-device" method="POST" action="" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="index">

                {{-- Modal Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-[#E5E7EB] bg-white shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-50 text-amber-600 border border-amber-200">
                            <i class="fa-solid fa-pen-to-square text-sm"></i>
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-[#111827]">{{ __('ui.edit_device') }}</h3>
                            <span id="modal-edit-code-badge" class="font-mono text-[11px] text-gray-500"></span>
                        </div>
                    </div>
                    <button type="button" onclick="closeEditModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition text-lg leading-none" aria-label="Close modal">&times;</button>
                </div>

                {{-- Modal Body --}}
                <div class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
                    <div>
                        <label for="modal-edit-name" class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">
                            {{ __('ui.device_name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            id="modal-edit-name"
                            name="name"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition"
                            required>
                    </div>

                    <div>
                        <label for="modal-edit-location" class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">
                            {{ __('ui.location') }}
                        </label>
                        <input type="text"
                            id="modal-edit-location"
                            name="location"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition">
                    </div>

                    <div>
                        <label for="modal-edit-description" class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">
                            {{ __('ui.description') }}
                        </label>
                        <textarea id="modal-edit-description"
                            name="description"
                            rows="3"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition resize-none"></textarea>
                    </div>

                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-200 text-[11px] text-gray-600 flex items-center justify-between">
                        <span>Topik MQTT Perangkat:</span>
                        <code id="modal-edit-mqtt-topic" class="font-mono text-gray-800 font-bold"></code>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-[#E5E7EB] bg-[#F9FAFB] shrink-0">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-sm hover:bg-gray-100 transition">
                        {{ __('ui.cancel') }}
                    </button>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0AB600] hover:bg-[#089A00] text-white font-semibold text-sm shadow-sm transition">
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        {{ __('ui.save_changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 3: Konfirmasi Hapus Device --}}
    <div id="modal-delete-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm p-4 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-md bg-white rounded-2xl border border-gray-200 shadow-2xl p-6 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <div class="text-center">
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-red-50 text-red-600 mb-4 border border-red-100">
                    <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                </span>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Hapus Perangkat?</h3>
                <p class="text-xs text-gray-600 mb-5 leading-relaxed">
                    Apakah Anda yakin ingin menghapus perangkat <strong id="delete-name-display" class="text-gray-900"></strong> (<span id="delete-code-display" class="font-mono text-gray-700"></span>)? Riwayat data telemetri dan profil kalibrasinya akan dihapus secara permanen.
                </p>
            </div>

            <form id="form-delete-device" method="POST" action="">
                @csrf
                @method('DELETE')
                <input type="hidden" name="redirect_to" value="index">
                <div class="flex items-center justify-center gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="w-1/2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-semibold text-xs hover:bg-gray-100 transition">
                        {{ __('ui.cancel') }}
                    </button>
                    <button type="submit" class="w-1/2 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold text-xs shadow-sm transition">
                        <i class="fa-solid fa-trash-can"></i>
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ── Salin Kode Perangkat ──
        function copyDeviceCode(code, btn) {
            navigator.clipboard.writeText(code).then(() => {
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.className = 'fa-solid fa-check text-emerald-600 text-xs';
                    setTimeout(() => {
                        icon.className = 'fa-regular fa-copy text-xs';
                    }, 2000);
                }
            }).catch(err => alert('Gagal menyalin: ' + err));
        }

        // ── Modal Create Device ──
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

        document.querySelectorAll('[data-modal-target="modal-create-device"]').forEach(btn => {
            btn.addEventListener('click', openCreateModal);
        });

        document.querySelectorAll('[data-modal-hide="modal-create-device"]').forEach(btn => {
            btn.addEventListener('click', closeCreateModal);
        });

        // ── Modal Edit Device ──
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

        // ── Modal Delete Device ──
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

        // ── Outside Click & Escape Handlers ──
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

        // ── Real-Time WebSockets (Reverb & Echo) ──
        function showIndexToast(msg) {
            let container = document.getElementById('index-toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'index-toast-container';
                container.className = 'fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none';
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto bg-gray-900/95 backdrop-blur text-white text-xs font-semibold px-4 py-3 rounded-xl shadow-xl border border-gray-700 flex items-center gap-3 animate-in fade-in slide-in-from-bottom-3 duration-200';
            toast.innerHTML = `
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                <span class="flex-1">${msg}</span>
            `;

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
                row.classList.add('bg-emerald-50/60');
                setTimeout(() => row.classList.remove('bg-emerald-50/60'), 1500);
            }

            if (cell) {
                const temp = reading.water_temperature !== undefined && reading.water_temperature !== null
                    ? `${parseFloat(reading.water_temperature).toFixed(1)}°C` : '--';
                const ph = reading.ph !== undefined && reading.ph !== null
                    ? `pH ${parseFloat(reading.ph).toFixed(1)}` : '--';
                const doVal = reading.dissolved_oxygen !== undefined && reading.dissolved_oxygen !== null
                    ? `DO ${parseFloat(reading.dissolved_oxygen).toFixed(1)} mg/L` : '--';

                cell.innerHTML = `
                    <div class="space-y-1 animate-in fade-in duration-300">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Online (Real-Time)
                            </span>
                            <span class="text-[11px] text-emerald-600 font-semibold">
                                Baru saja
                            </span>
                        </div>
                        <div class="text-[11px] text-gray-700 font-medium">
                            <span>${temp}</span> &bull;
                            <span>${ph}</span> &bull;
                            <span>${doVal}</span>
                        </div>
                    </div>
                `;
            }

            showIndexToast(`📡 Telemetri baru diterima untuk <strong>${data.device.name}</strong> (${data.reading?.water_temperature ?? '--'}°C)`);
        }

        function initIndexEcho() {
            const connect = () => {
                if (window.Echo) {
                    const userId = {{ Auth::id() }};
                    console.log('[Echo:DevicesIndex] Subscribed to user channel:', 'telemetry.user.' + userId);
                    window.Echo.channel('telemetry.user.' + userId)
                        .listen('.TelemetryReceived', (data) => {
                            console.log('[Echo:DevicesIndex] TelemetryReceived:', data);
                            updateDeviceRowRealtime(data);
                        });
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
