<x-app-layout>
    <x-slot name="title">{{ __('ui.edit_device') }}: {{ $device->name }} ({{ $device->device_code }})</x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">

            {{-- Breadcrumb Navigation --}}
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6 font-medium">
                <a href="{{ route('user.dashboard') }}" class="hover:text-gray-900 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
                <span class="text-gray-300">/</span>
                <a href="{{ route('devices.index') }}" class="hover:text-gray-900 transition">
                    {{ __('ui.my_devices') }}
                </a>
                <span class="text-gray-300">/</span>
                <a href="{{ route('devices.show', $device) }}" class="hover:text-gray-900 transition">
                    {{ $device->name }}
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-900 font-semibold">{{ __('ui.edit_device') }}</span>
            </nav>

            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-[#EAF8E8] border border-[#BBEABE] text-[#088E00] flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 flex items-start gap-3 shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-lg mt-0.5"></i>
                <div class="text-sm">
                    <p class="font-bold mb-1">Periksa kembali formulir Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Main Edit Card --}}
            <div class="bg-white rounded-2xl border border-[#E5E7EB] shadow-sm overflow-hidden mb-8">
                <div class="px-6 py-5 border-b border-[#E5E7EB] bg-gradient-to-r from-white via-white to-gray-50 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[rgba(10,182,0,0.1)] text-[#0AB600] border border-[rgba(10,182,0,0.2)]">
                            <i class="fa-solid fa-pen-to-square text-lg"></i>
                        </span>
                        <div>
                            <h1 class="text-xl font-bold text-[#111827]">
                                {{ __('ui.edit_device') }}
                            </h1>
                            <p class="text-xs text-gray-500">
                                Ubah identitas, lokasi tambak, dan catatan operasional perangkat.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('devices.show', $device) }}"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold transition">
                            <i class="fa-solid fa-arrow-left"></i> Kembali ke Detail
                        </a>
                    </div>
                </div>

                <form action="{{ route('devices.update', $device) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Device Code (Read-Only Information with Copy) --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                            {{ __('ui.device_code') }} <span class="text-xs font-normal text-gray-400 lowercase">(unik & permanen untuk mikrokontroler)</span>
                        </label>
                        <div class="flex items-center gap-3 max-w-md">
                            <div class="relative flex-1">
                                <input type="text"
                                    id="device-code-val"
                                    value="{{ $device->device_code }}"
                                    readonly
                                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 font-mono text-sm select-all cursor-text focus:outline-none">
                            </div>
                            <button type="button"
                                onclick="copyDeviceCode('{{ $device->device_code }}', this)"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold shadow-sm transition">
                                <i class="fa-regular fa-copy"></i>
                                <span>Salin Kode</span>
                            </button>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-1.5 flex items-center gap-1">
                            <i class="fa-solid fa-circle-info text-blue-500"></i>
                            Kode ini diisi pada variabel <code class="bg-gray-100 px-1 py-0.5 rounded text-gray-700">device_code</code> di skrip ESP32 (HELTEC_MASTER.ino).
                        </p>
                    </div>

                    {{-- Nama Device --}}
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                            {{ __('ui.device_name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $device->name) }}"
                            placeholder="Contoh: Buoy Kolam Pembesaran A1"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition"
                            required>
                        <x-input-error :messages="$errors->get('name')" class="text-xs text-red-500 mt-1.5" />
                    </div>

                    {{-- Lokasi Device --}}
                    <div>
                        <label for="location" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                            {{ __('ui.location') }} <span class="text-xs font-normal text-gray-400 lowercase">(tambak / zona danau)</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <input type="text"
                                id="location"
                                name="location"
                                value="{{ old('location', $device->location) }}"
                                placeholder="Contoh: Waduk Cirata Blok A-4"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition">
                        </div>
                        <x-input-error :messages="$errors->get('location')" class="text-xs text-red-500 mt-1.5" />
                    </div>

                    {{-- Deskripsi Device --}}
                    <div>
                        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                            {{ __('ui.description') }} <span class="text-xs font-normal text-gray-400 lowercase">(catatan opsional)</span>
                        </label>
                        <textarea id="description"
                            name="description"
                            rows="4"
                            placeholder="Tuliskan catatan teknis, tanggal penempatan pelampung, atau spesifikasi sensor..."
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition resize-none">{{ old('description', $device->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="text-xs text-red-500 mt-1.5" />
                    </div>

                    {{-- MQTT Integration Preview Pill --}}
                    <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200/80 flex items-start gap-3.5 text-xs text-blue-900">
                        <span class="w-7 h-7 rounded-lg bg-blue-600 text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fa-solid fa-satellite-dish"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <strong class="font-bold block mb-1">Konfigurasi Telemetri MQTT Perangkat Ini:</strong>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono text-blue-950 mt-1.5">
                                <div class="bg-white/80 p-2 rounded-lg border border-blue-100">
                                    <span class="text-[10px] text-gray-500 font-sans uppercase font-bold block">Topik MQTT Spesifik:</span>
                                    <span class="truncate block">toksisitas/devices/{{ $device->device_code }}/telemetry</span>
                                </div>
                                <div class="bg-white/80 p-2 rounded-lg border border-blue-100">
                                    <span class="text-[10px] text-gray-500 font-sans uppercase font-bold block">Topik Umum Terpadu:</span>
                                    <span class="truncate block">toksisitas/sensor-data</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Action Buttons --}}
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('devices.show', $device) }}"
                            class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold transition">
                            {{ __('ui.cancel') }}
                        </a>
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#0AB600] hover:bg-[#089A00] text-white text-sm font-semibold shadow-sm transition">
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            {{ __('ui.save_changes') }}
                        </button>
                    </div>
                </form>
            </div>

            {{-- Danger Zone: Hapus Perangkat --}}
            <div class="bg-white rounded-2xl border border-red-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-red-50/60 border-b border-red-100 flex items-center justify-between">
                    <div class="flex items-center gap-3 text-red-800">
                        <i class="fa-solid fa-triangle-exclamation text-base"></i>
                        <h2 class="text-sm font-bold uppercase tracking-wider">Zona Bahaya (Hapus Perangkat)</h2>
                    </div>
                </div>
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 mb-1">Hapus Perangkat {{ $device->name }}</h3>
                        <p class="text-xs text-gray-500 max-w-xl">
                            Tindakan ini akan menghapus data perangkat, profil kalibrasi sensor, dan riwayat telemetri secara permanen. Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                    <button type="button"
                        onclick="confirmDeleteDevice({{ $device->id }}, '{{ addslashes($device->name) }}', '{{ $device->device_code }}')"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition whitespace-nowrap shadow-sm">
                        <i class="fa-solid fa-trash-can"></i>
                        {{ __('ui.delete') }} Perangkat
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div id="modal-delete-device" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm p-4 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-md bg-white rounded-2xl border border-gray-200 shadow-2xl p-6 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            <div class="text-center">
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-red-50 text-red-600 mb-4 border border-red-100">
                    <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                </span>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Hapus Perangkat?</h3>
                <p class="text-xs text-gray-600 mb-5 leading-relaxed">
                    Apakah Anda yakin ingin menghapus perangkat <strong id="delete-device-name-display" class="text-gray-900"></strong> (<span id="delete-device-code-display" class="font-mono text-gray-700"></span>)? Seluruh riwayat data sensor akan terhapus.
                </p>
            </div>

            <form id="form-delete-device" method="POST" action="">
                @csrf
                @method('DELETE')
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
        function copyDeviceCode(code, btn) {
            navigator.clipboard.writeText(code).then(() => {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check text-green-600"></i> <span class="text-green-600">Tersalin!</span>';
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                }, 2000);
            }).catch(err => {
                alert('Gagal menyalin: ' + err);
            });
        }

        function confirmDeleteDevice(id, name, code) {
            const form = document.getElementById('form-delete-device');
            form.action = `/user/devices/${id}`;
            document.getElementById('delete-device-name-display').textContent = name;
            document.getElementById('delete-device-code-display').textContent = code;

            const modal = document.getElementById('modal-delete-device');
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('modal-delete-device');
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.getElementById('modal-delete-device')?.addEventListener('click', (e) => {
            if (e.target.id === 'modal-delete-device') {
                closeDeleteModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</x-app-layout>
