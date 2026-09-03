<x-app-layout>
    <x-slot name="title">{{ __('ui.fish_monitoring') }} — Monitoring & Grafik Pertumbuhan Ikan</x-slot>
    <div class="py-8">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6">

            {{-- Header --}}
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#0AB600] text-white">
                        <i class="fa-solid fa-fish-fins text-xl"></i>
                    </span>
                    <div>
                        <h1 class="text-2xl font-bold text-[#111827] leading-tight">
                            {{ __('ui.fish_monitoring') }}
                        </h1>
                        <p class="text-sm text-[#4B5563]">
                            {{ __('ui.growth_over_time') }}
                        </p>
                    </div>
                </div>

                <button class="inline-flex items-center gap-2 bg-[#0AB600] hover:bg-[#089A00] text-white text-sm font-semibold py-2.5 px-4 rounded-lg transition"
                        data-modal-target="modal-tambah" data-modal-toggle="modal-tambah">
                    <i class="fa-solid fa-plus"></i> {{ __('ui.add_data') }}
                </button>
            </div>

            <!-- Table & Chart Card -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#E5E7EB]">
                        <h2 class="text-base font-semibold text-[#111827]">{{ __('ui.fish_monitoring') }}</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs uppercase tracking-wider text-[#6B7280] bg-[#FAFBFC] border-b border-[#E5E7EB]">
                                    <th class="px-6 py-3 font-semibold">{{ __('ui.fish_name') }}</th>
                                    <th class="px-6 py-3 font-semibold">{{ __('ui.feed_type') }}</th>
                                    <th class="px-6 py-3 font-semibold">{{ __('ui.time_hour') }}</th>
                                    <th class="px-6 py-3 font-semibold text-right">{{ __('ui.feed_weight_gr') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E5E7EB]">
                                @forelse ($feedings as $feeding)
                                    <tr class="hover:bg-[#F9FAFB] transition">
                                        <td class="px-6 py-4 font-semibold text-[#111827]">{{ $feeding->fish_name }}</td>
                                        <td class="px-6 py-4 text-[#4B5563]">{{ $feeding->feed_type }}</td>
                                        <td class="px-6 py-4 text-[#4B5563]">{{ $feeding->feeding_time }}</td>
                                        <td class="px-6 py-4 text-right font-semibold text-[#111827]">{{ $feeding->feed_weight }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center text-[#9CA3AF]">{{ __('ui.no_data_yet') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6">
                    <h3 class="text-base font-semibold text-[#111827] mb-4">{{ __('ui.fish_growth_chart') }}</h3>
                    <div class="h-64">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->
    <div id="modal-tambah" tabindex="-1" aria-modal="true" role="dialog" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm p-3 sm:p-6 flex items-center justify-center min-h-screen">
        <div class="relative w-full max-w-xl bg-white rounded-2xl border border-[#E5E7EB] shadow-2xl my-auto flex flex-col max-h-[calc(100vh-2rem)] sm:max-h-[calc(100vh-3rem)] max-h-[calc(100dvh-2rem)] sm:max-h-[calc(100dvh-3rem)] overflow-hidden">
            <form action="{{ route('store-fish') }}" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf

                {{-- Modal Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-[#E5E7EB] bg-white shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#EAF8E8] text-[#0AB600]">
                            <i class="fa-solid fa-fish-fins text-sm"></i>
                        </span>
                        <h3 class="text-base font-bold text-[#111827]">{{ __('ui.add_feed_data') }}</h3>
                    </div>
                    <button type="button" data-modal-hide="modal-tambah" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition text-lg leading-none" aria-label="Close modal">&times;</button>
                </div>

                {{-- Modal Body (Scrollable) --}}
                <div class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">{{ __('ui.fish_name') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="fish_name" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">{{ __('ui.feed_type') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="feed_type" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition" required>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">{{ __('ui.feeding_time') }} <span class="text-red-500">*</span></label>
                            <input type="time" name="feeding_time" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">{{ __('ui.feed_weight_gram') }} <span class="text-red-500">*</span></label>
                            <input type="number" step="0.01" name="feed_weight" class="w-full px-3 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition" required>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">{{ __('ui.fish_weight_optional') }}</label>
                            <input type="number" step="0.01" name="fish_weight" class="w-full px-3 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">{{ __('ui.fish_count_optional') }}</label>
                            <input type="number" name="fish_count" class="w-full px-3 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#4B5563] mb-1.5">{{ __('ui.notes') }}</label>
                        <textarea name="notes" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] focus:bg-white focus:border-[#0AB600] focus:ring-2 focus:ring-[#0AB600]/20 text-sm outline-none transition resize-none" placeholder="{{ __('ui.notes') }}..."></textarea>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-[#E5E7EB] bg-[#F9FAFB] shrink-0">
                    <button type="button" data-modal-hide="modal-tambah" class="px-4 py-2.5 rounded-xl border border-[#E5E7EB] bg-white text-[#4B5563] font-semibold text-sm hover:bg-gray-100 transition">{{ __('ui.cancel') }}</button>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0AB600] hover:bg-[#089A00] text-white font-semibold text-sm shadow-sm transition">
                        <i class="fa-solid fa-check text-xs"></i> {{ __('ui.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('growthChart')?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: '{{ __('ui.fish_weight_gram') }}',
                        data: @json($weights),
                        borderColor: '#0AB600',
                        backgroundColor: 'rgba(10, 182, 0, 0.1)',
                        tension: 0.35,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#0AB600',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: { display: true, text: '{{ __('ui.weight_gr') }}' }
                        },
                        x: {
                            title: { display: true, text: '{{ __('ui.date') }}' }
                        }
                    }
                }
            });
        }

        const openModal = (targetId) => {
            const el = document.getElementById(targetId);
            if (el) {
                el.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        };

        const closeModal = (targetId) => {
            const el = document.getElementById(targetId);
            if (el) {
                el.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        };

        document.querySelectorAll('[data-modal-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                const target = button.getAttribute('data-modal-target');
                openModal(target);
            });
        });

        document.querySelectorAll('[data-modal-hide]').forEach(button => {
            button.addEventListener('click', () => {
                const target = button.getAttribute('data-modal-hide');
                closeModal(target);
            });
        });

        const modalTambah = document.getElementById('modal-tambah');
        if (modalTambah) {
            modalTambah.addEventListener('click', (e) => {
                if (e.target === modalTambah) {
                    closeModal('modal-tambah');
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal('modal-tambah');
            }
        });
    </script>
</x-app-layout>

