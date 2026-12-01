<x-app-layout>
    <x-slot name="title">Panduan Penggunaan</x-slot>

    @php
        $parameters = [
            [
                'name' => 'Suhu Air',
                'ideal' => '26 â€“ 30 Â°C',
                'danger' => '< 22 Â°C atau > 33 Â°C',
                'desc' => 'Memengaruhi metabolisme, nafsu makan ikan, dan kadar oksigen air.',
                'action' => 'Pasang peneduh saat panas ekstrem atau jaga kedalaman kolam minimal 1,2 meter.',
            ],
            [
                'name' => 'Derajat Keasaman (pH)',
                'ideal' => '6,8 â€“ 8,2',
                'danger' => '< 6,0 atau > 8,8',
                'desc' => 'pH terlalu asam membuat ikan stres, sedangkan pH terlalu basa memicu racun amonia.',
                'action' => 'Jika terlalu rendah berikan kapur dolomit 10â€“20 g/mÂ³; jika terlalu tinggi ganti sebagian air.',
            ],
            [
                'name' => 'Oksigen Terlarut (DO)',
                'ideal' => '> 5,0 mg/L',
                'danger' => '< 3,0 mg/L',
                'desc' => 'Sangat penting untuk pernapasan ikan dan mencegah pertumbuhan bakteri merugikan.',
                'action' => 'Nyalakan aerator/kincir air segera dan hentikan pemberian pakan sementara.',
            ],
            [
                'name' => 'Kekeruhan',
                'ideal' => '< 5,0 NTU',
                'danger' => '> 15,0 NTU',
                'desc' => 'Air terlalu keruh menghambat cahaya matahari dan dapat mengganggu insang ikan.',
                'action' => 'Bersihkan endapan dasar kolam (sipon) dan periksa filter mekanis.',
            ],
            [
                'name' => 'Konduktivitas (EC)',
                'ideal' => '0,0005 â€“ 0,0035 S/m',
                'danger' => 'Lonjakan > 50%',
                'desc' => 'Menunjukkan kadar garam dan ion mineral terlarut di dalam air.',
                'action' => 'Lakukan sirkulasi air tawar secara bertahap agar ikan tidak stres.',
            ],
            [
                'name' => 'Padatan Terlarut (TDS)',
                'ideal' => '< 500 ppm',
                'danger' => '> 1.000 ppm',
                'desc' => 'TDS tinggi umumnya berasal dari penumpukan sisa pakan dan bahan organik.',
                'action' => 'Ganti air 15â€“20% secara berkala dan berikan probiotik pengurai.',
            ],
            [
                'name' => 'Potensial Redoks (ORP)',
                'ideal' => '+250 s/d +450 mV',
                'danger' => '< +150 mV',
                'desc' => 'Menandakan tingkat kebersihan air; nilai rendah mengindikasikan penumpukan gas beracun.',
                'action' => 'Tingkatkan aerasi dasar kolam dan bersihkan lumpur hitam di dasar.',
            ],
        ];

        $faqs = [
            [
                'q' => 'Seberapa sering perangkat sensor mengirimkan data kualitas air?',
                'a' => 'Perangkat mengirimkan data secara otomatis setiap 1â€“5 menit ke server AquaSmart sehingga perubahan kondisi air dapat langsung terlihat di dasbor.',
            ],
            [
                'q' => 'Bagaimana jika pembacaan sensor terlihat tidak wajar?',
                'a' => 'Bersihkan ujung sensor secara perlahan menggunakan kuas halus, bilas dengan air suling (akuades), lalu lakukan kalibrasi ulang memakai larutan standar.',
            ],
            [
                'q' => 'Apakah perangkat tetap bekerja saat mendung atau malam hari?',
                'a' => 'Ya. Perangkat dilengkapi baterai dan panel surya yang tetap mampu beroperasi hingga beberapa hari tanpa sinar matahari langsung.',
            ],
            [
                'q' => 'Bagaimana cara mengunduh laporan data kualitas air?',
                'a' => 'Buka menu Laporan & Ekspor di sidebar kiri, pilih perangkat dan rentang waktu yang diinginkan, lalu klik Unduh CSV, Unduh Excel, atau Cetak PDF.',
            ],
        ];
    @endphp

    <div class="py-7"
         x-data="{
            tab: 'mulai',
            search: '',
            openFaq: 0,
            matches(text) {
                if (!this.search.trim()) return true;
                return text.toLowerCase().includes(this.search.toLowerCase().trim());
            }
         }">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-6">

            {{-- Header & Pencarian Cepat (Gaya Referensi CoE STAS-RG) --}}
            <div class="bg-white rounded-2xl border border-[#E5ECE9] p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>SOP & Dokumentasi</span>
                        </span>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-[#111827] leading-tight mt-2.5 mb-0">
                            Panduan Penggunaan
                        </h1>
                        <p class="text-xs sm:text-sm text-[#6B7280] mt-1 mb-0">
                            Panduan singkat pemakaian sistem, batas aman kualitas air, kalibrasi sensor, dan tanya jawab.
                        </p>
                    </div>

                    <div class="relative w-full sm:w-80">
                        <i class="fa-solid fa-magnifying-glass text-xs text-[#9CA3AF] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text"
                               x-model="search"
                               placeholder="Cari topik (pH, oksigen, kalibrasi, laporan)..."
                               class="w-full pl-9 pr-8 py-2.5 text-xs rounded-xl border border-[#D8E2DD] bg-[#F8FAF9] text-[#111827] placeholder-[#9CA3AF] focus:bg-white focus:border-[#1B6B2F] focus:ring-2 focus:ring-[#1B6B2F]/15 outline-none transition">
                        <button type="button"
                                x-show="search.length > 0"
                                @click="search = ''"
                                style="display: none;"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#6B7280] hover:text-[#111827] bg-transparent border-0 p-1 cursor-pointer text-xs"
                                aria-label="Hapus pencarian">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tab Kategori (Disembunyikan saat mode pencarian aktif agar semua hasil langsung tampil) --}}
            <div x-show="search.trim() === ''" class="flex items-center gap-2 overflow-x-auto pb-1">
                <button type="button"
                        @click="tab = 'mulai'"
                        :class="tab === 'mulai' ? 'bg-[#1B6B2F] text-white border-[#1B6B2F] shadow-xs' : 'bg-white text-[#4B5563] border-[#E5ECE9] hover:border-[#1B6B2F] hover:text-[#1B6B2F]'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border text-xs font-semibold whitespace-nowrap transition cursor-pointer">
                    <i class="fa-solid fa-rocket text-[11px]"></i>
                    <span>Mulai Cepat & Status</span>
                </button>

                <button type="button"
                        @click="tab = 'parameter'"
                        :class="tab === 'parameter' ? 'bg-[#1B6B2F] text-white border-[#1B6B2F] shadow-xs' : 'bg-white text-[#4B5563] border-[#E5ECE9] hover:border-[#1B6B2F] hover:text-[#1B6B2F]'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border text-xs font-semibold whitespace-nowrap transition cursor-pointer">
                    <i class="fa-solid fa-droplet text-[11px]"></i>
                    <span>Standar 7 Parameter Air</span>
                </button>

                <button type="button"
                        @click="tab = 'kalibrasi'"
                        :class="tab === 'kalibrasi' ? 'bg-[#1B6B2F] text-white border-[#1B6B2F] shadow-xs' : 'bg-white text-[#4B5563] border-[#E5ECE9] hover:border-[#1B6B2F] hover:text-[#1B6B2F]'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border text-xs font-semibold whitespace-nowrap transition cursor-pointer">
                    <i class="fa-solid fa-sliders text-[11px]"></i>
                    <span>Kalibrasi Sensor</span>
                </button>

                <button type="button"
                        @click="tab = 'faq'"
                        :class="tab === 'faq' ? 'bg-[#1B6B2F] text-white border-[#1B6B2F] shadow-xs' : 'bg-white text-[#4B5563] border-[#E5ECE9] hover:border-[#1B6B2F] hover:text-[#1B6B2F]'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border text-xs font-semibold whitespace-nowrap transition cursor-pointer">
                    <i class="fa-solid fa-circle-question text-[11px]"></i>
                    <span>Tanya Jawab</span>
                </button>
            </div>

            {{-- TAB 1: MULAI CEPAT & STATUS PERINGATAN --}}
            <div x-show="tab === 'mulai' || search.trim() !== ''" class="space-y-6">
                <section x-show="matches('mulai cepat langkah tambah perangkat pasang kolam pantau dasbor')"
                         class="bg-white rounded-2xl border border-[#E5E7EB] p-5 sm:p-6">
                    <h2 class="text-base font-bold text-[#111827] mb-1">3 Langkah Mulai Menggunakan AquaSmart</h2>
                    <p class="text-xs text-[#6B7280] mb-5">Ikuti langkah singkat berikut agar perangkat sensor langsung terbaca di dasbor.</p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 rounded-xl bg-[#FAFBFC] border border-[#E5E7EB]">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-[#1B6B2F] text-white text-xs font-bold mb-3">1</span>
                            <h3 class="text-sm font-bold text-[#111827] mb-1">Daftarkan Perangkat</h3>
                            <p class="text-xs text-[#4B5563] leading-relaxed mb-0">
                                Buka menu <strong>Perangkat</strong>, klik <strong>Tambah Perangkat</strong>, lalu isi nama dan lokasi kolam Anda.
                            </p>
                        </div>

                        <div class="p-4 rounded-xl bg-[#FAFBFC] border border-[#E5E7EB]">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-[#1B6B2F] text-white text-xs font-bold mb-3">2</span>
                            <h3 class="text-sm font-bold text-[#111827] mb-1">Pasang di Area Kolam</h3>
                            <p class="text-xs text-[#4B5563] leading-relaxed mb-0">
                                Letakkan perangkat pada area tengah kolam atau dekat aliran sirkulasi agar pembacaan sensor akurat.
                            </p>
                        </div>

                        <div class="p-4 rounded-xl bg-[#FAFBFC] border border-[#E5E7EB]">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-[#1B6B2F] text-white text-xs font-bold mb-3">3</span>
                            <h3 class="text-sm font-bold text-[#111827] mb-1">Pantau Kondisi Air</h3>
                            <p class="text-xs text-[#4B5563] leading-relaxed mb-0">
                                Pantau grafik kualitas air, skor kesehatan air, dan peringatan dini langsung melalui halaman <strong>Dasbor</strong>.
                            </p>
                        </div>
                    </div>
                </section>

                <section x-show="matches('status peringatan dini optimal perhatian kritis darurat risiko aerator')"
                         class="bg-white rounded-2xl border border-[#E5E7EB] p-5 sm:p-6">
                    <h2 class="text-base font-bold text-[#111827] mb-1">Arti Status Kesehatan Air</h2>
                    <p class="text-xs text-[#6B7280] mb-5">Sistem mengelompokkan kondisi perairan menjadi 3 tingkat agar mudah dipahami.</p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 rounded-xl bg-[#ECFDF5]/60 border border-[#BBF7D0]">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#1B6B2F] text-white text-[11px] font-bold mb-2">Optimal</span>
                            <h3 class="text-sm font-bold text-[#111827] mb-1">Risiko &lt; 35%</h3>
                            <p class="text-xs text-[#374151] leading-relaxed mb-0">
                                Seluruh parameter air berada dalam rentang aman. Lanjutkan jadwal pakan dan aerasi normal.
                            </p>
                        </div>

                        <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-500 text-white text-[11px] font-bold mb-2">Perlu Perhatian</span>
                            <h3 class="text-sm font-bold text-[#111827] mb-1">Risiko 35% â€“ 69%</h3>
                            <p class="text-xs text-[#374151] leading-relaxed mb-0">
                                Sebagian parameter mendekati batas aman. Tambah aerasi malam hari, kurangi pakan 25%, dan cek sensor.
                            </p>
                        </div>

                        <div class="p-4 rounded-xl bg-red-50/70 border border-red-200">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-red-600 text-white text-[11px] font-bold mb-2">Kritis / Bahaya</span>
                            <h3 class="text-sm font-bold text-[#111827] mb-1">Risiko &ge; 70%</h3>
                            <p class="text-xs text-[#374151] leading-relaxed mb-0">
                                Kondisi air berbahaya. Nyalakan seluruh aerator darurat, hentikan pakan sementara, dan ganti air 20â€“30%.
                            </p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- TAB 2: STANDAR 7 PARAMETER AIR --}}
            <div x-show="tab === 'parameter' || search.trim() !== ''" style="display: none;">
                <section class="bg-white rounded-2xl border border-[#E5E7EB] overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-[#E5E7EB]">
                        <h2 class="text-base font-bold text-[#111827] m-0">Standar 7 Parameter Kualitas Air</h2>
                        <p class="text-xs text-[#6B7280] mt-0.5 mb-0">Acuan nilai ideal, batas bahaya, dan langkah penanganan cepat untuk setiap parameter sensor.</p>
                    </div>

                    <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($parameters as $p)
                            @php
                                $searchKey = $p['name'] . ' ' . $p['ideal'] . ' ' . $p['desc'] . ' ' . $p['action'];
                            @endphp
                            <div x-show="matches(@js($searchKey))"
                                 class="p-4 rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h3 class="text-sm font-bold text-[#111827] m-0">{{ $p['name'] }}</h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#ECFDF5] text-[#15803D] border border-[#BBF7D0]">
                                        Ideal: {{ $p['ideal'] }}
                                    </span>
                                </div>
                                <p class="text-xs text-[#4B5563] leading-relaxed mb-0">{{ $p['desc'] }}</p>
                                <div class="pt-2 border-t border-[#E5E7EB] space-y-1 text-xs">
                                    <div class="text-red-700 font-semibold">
                                        <i class="fa-solid fa-triangle-exclamation text-[10px] mr-1"></i>
                                        Batas Bahaya: {{ $p['danger'] }}
                                    </div>
                                    <div class="text-[#374151]">
                                        <i class="fa-solid fa-wrench text-[10px] text-[#1B6B2F] mr-1"></i>
                                        <strong>Penanganan:</strong> {{ $p['action'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- TAB 3: KALIBRASI SENSOR --}}
            <div x-show="tab === 'kalibrasi' || search.trim() !== ''" style="display: none;">
                <section x-show="matches('kalibrasi sensor probe ph buffer oksigen do natrium sulfit akuades')"
                         class="bg-white rounded-2xl border border-[#E5E7EB] p-5 sm:p-6">
                    <h2 class="text-base font-bold text-[#111827] mb-1">Panduan Kalibrasi & Perawatan Sensor</h2>
                    <p class="text-xs text-[#6B7280] mb-5">Lakukan kalibrasi rutin setiap 2â€“4 minggu sekali agar hasil pengukuran tetap akurat.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-5 rounded-xl bg-[#FAFBFC] border border-[#E5E7EB]">
                            <h3 class="text-sm font-bold text-[#111827] mb-3 flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-[#ECFDF5] text-[#1B6B2F] flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-flask"></i>
                                </span>
                                <span>Kalibrasi Sensor pH (3 Titik)</span>
                            </h3>
                            <ol class="list-decimal list-inside space-y-2 text-xs text-[#4B5563] leading-relaxed pl-0 mb-0">
                                <li>Bilas ujung sensor pH dengan air suling (akuades) lalu keringkan perlahan dengan tisu halus.</li>
                                <li>Celupkan ke larutan standar <strong>pH 7,00</strong>, tunggu sekitar 60 detik hingga angka stabil, lalu simpan kalibrasi.</li>
                                <li>Bilas kembali, kemudian ulangi pada larutan <strong>pH 4,01</strong> (asam) dan <strong>pH 10,01</strong> (basa).</li>
                            </ol>
                        </div>

                        <div class="p-5 rounded-xl bg-[#FAFBFC] border border-[#E5E7EB]">
                            <h3 class="text-sm font-bold text-[#111827] mb-3 flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-[#ECFDF5] text-[#1B6B2F] flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-wind"></i>
                                </span>
                                <span>Kalibrasi Sensor Oksigen (DO)</span>
                            </h3>
                            <ol class="list-decimal list-inside space-y-2 text-xs text-[#4B5563] leading-relaxed pl-0 mb-0">
                                <li><strong>Titik Nol (0% DO):</strong> Larutkan 2 gram Natrium Sulfit dalam 100 ml air suling, celupkan sensor hingga terbaca 0,0 mg/L.</li>
                                <li><strong>Titik Penuh (100% DO):</strong> Gantung sensor sekitar 2 cm di atas permukaan air dalam wadah tertutup lembap selama 10 menit hingga stabil.</li>
                            </ol>
                        </div>
                    </div>
                </section>
            </div>

            {{-- TAB 4: TANYA JAWAB (FAQ) --}}
            <div x-show="tab === 'faq' || search.trim() !== ''" style="display: none;">
                <section class="bg-white rounded-2xl border border-[#E5E7EB] p-5 sm:p-6">
                    <h2 class="text-base font-bold text-[#111827] mb-1">Pertanyaan yang Sering Diajukan</h2>
                    <p class="text-xs text-[#6B7280] mb-4">Klik pertanyaan di bawah ini untuk melihat jawabannya.</p>

                    <div class="space-y-2.5">
                        @foreach ($faqs as $idx => $faq)
                            @php $faqSearch = $faq['q'] . ' ' . $faq['a']; @endphp
                            <div x-show="matches(@js($faqSearch))"
                                 class="rounded-xl border border-[#E5E7EB] bg-[#FAFBFC] overflow-hidden">
                                <button type="button"
                                        @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                                        class="w-full px-4 py-3.5 text-left text-sm font-bold text-[#111827] flex items-center justify-between gap-3 bg-transparent border-0 cursor-pointer">
                                    <span>{{ $faq['q'] }}</span>
                                    <i class="fa-solid fa-chevron-down text-xs text-[#9CA3AF] transition-transform flex-shrink-0"
                                       :class="{ 'rotate-180 text-[#1B6B2F]': openFaq === {{ $idx }} }"></i>
                                </button>
                                <div x-show="openFaq === {{ $idx }}"
                                     x-transition
                                     style="{{ $idx === 0 ? '' : 'display: none;' }}"
                                     class="px-4 pb-4 pt-2 border-t border-[#E5E7EB] bg-white text-xs text-[#4B5563] leading-relaxed">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

        </div>
    </div>
</x-app-layout>
