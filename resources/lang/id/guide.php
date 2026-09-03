<?php

return [
    // Header & Meta
    'page_title' => 'Pusat Panduan & Dokumentasi Budidaya Pintar',
    'badge' => 'PANDUAN OPERASIONAL & STANDARISASI',
    'title' => 'Panduan Sistem AquaSmart',
    'subtitle' => 'Dokumentasi komprehensif operasional IoT Buoy, standar parameter kualitas air, manajemen pakan, dan mitigasi risiko budidaya akuakultur presisi.',
    'search_placeholder' => 'Cari panduan (mis. kalibrasi pH, kadar DO, dosis pakan, mitigasi amonia)...',

    // Quick Stats Bar
    'stats_parameters' => '7 Parameter Kualitas Air',
    'stats_sensors' => 'Optical & Electrochemical Probes',
    'stats_species' => 'Nila, Vaname & Lele',
    'stats_sync' => 'Real-time LoRa & MQTT Sync',

    // Tabs / Sidebar Navigation
    'tab_overview' => '1. Arsitektur & Mulai Cepat',
    'tab_parameters' => '2. Standar 7 Parameter Air',
    'tab_hardware' => '3. Instalasi & Kalibrasi Sensor',
    'tab_feeding' => '4. Manajemen Pakan & FCR',
    'tab_early_warning' => '5. Peringatan Dini & Mitigasi',
    'tab_faq' => '6. FAQ & Troubleshoot',

    // Section 1: Overview & Quickstart
    'overview_title' => 'Pengenalan Sistem AquaSmart IoT Telemetry',
    'overview_desc' => 'AquaSmart Monitor adalah platform pemantauan kualitas air dan pengelolaan akuakultur berbasis Internet of Things (IoT) yang dikembangkan oleh CoE STAS-RG untuk mendeteksi perubahan kondisi kimia-fisika perairan secara *real-time* sebelum terjadi kematian massal komoditas.',
    'step1_title' => '1. Hubungkan & Registrasi Perangkat',
    'step1_desc' => 'Daftarkan unit AquaSmart Buoy Anda melalui menu "Tambah Perangkat" dengan memasukkan nama kolam dan lokasi tambak.',
    'step2_title' => '2. Penempatan Buoy di Titik Optimal',
    'step2_desc' => 'Tempatkan stasiun buoy pada area tengah kolam atau zona sirkulasi arus aerator agar pembacaan sensor mewakili kondisi perairan sesungguhnya.',
    'step3_title' => '3. Monitoring & Analisis AI Real-Time',
    'step3_desc' => 'Pantau metrik telemetri 24/7 melalui dasbor interaktif, grafik tren, serta sistem deteksi dini skor risiko kesehatan kolam.',

    // Section 2: Water Quality Parameters
    'parameters_title' => 'Standar Baku Mutu & Interpretasi 7 Parameter Kualitas Air',
    'parameters_desc' => 'Setiap parameter memiliki ambang batas fisiologis kritis bagi organisme perairan air tawar dan payau. Berikut pedoman baku mutu standar nasional dan global akuakultur:',
    
    'param_temp_name' => 'Suhu Air (Water Temperature)',
    'param_temp_opt' => '26.0 – 30.0 °C',
    'param_temp_crit' => '< 22.0 °C atau > 33.0 °C',
    'param_temp_bio' => 'Mempengaruhi laju metabolisme, nafsu makan, dan kelarutan gas oksigen dalam air. Penurunan 1°C dapat menurunkan laju konsumsi pakan hingga 10%.',
    'param_temp_mit' => 'Gunakan peneduh/paranet saat terik ekstrem atau atur kedalaman air kolam minimal 1.2–1.5 meter.',

    'param_ph_name' => 'Derajat Keasaman (pH)',
    'param_ph_opt' => '6.8 – 8.2 (Fluktuasi harian < 0.5)',
    'param_ph_crit' => '< 6.0 (Asam) atau > 8.8 (Basa Akut)',
    'param_ph_bio' => 'pH rendah menyebabkan stres osmoregulasi dan insang rusak. pH tinggi meningkatkan proporsi racun gas Amonia Bebas (NH3) yang mematikan.',
    'param_ph_mit' => 'Jika pH rendah: aplikasikan kapur dolomit (CaMg(CO3)2) 10–20 g/m³. Jika pH terlalu tinggi: berikan molase atau lakukan pergantian air 10%.',

    'param_do_name' => 'Oksigen Terlarut (Dissolved Oxygen / DO)',
    'param_do_opt' => '> 5.0 mg/L (Minimal 4.0 mg/L malam hari)',
    'param_do_crit' => '< 3.0 mg/L (Kritis: kematian dalam beberapa jam)',
    'param_do_bio' => 'Komponen paling vital untuk respirasi, pencernaan pakan, dan pencegahan infeksi patogen anaerob seperti Aeromonas & Vibrio.',
    'param_do_mit' => 'Segera nyalakan kincir air (aerator), kurangi/hentikan pakan sementara, dan semprotkan hidrogen peroksida atau aerasi darurat.',

    'param_turbidity_name' => 'Kekeruhan (Turbidity)',
    'param_turbidity_opt' => '< 5.0 NTU (Kecuali kolam Bioflok: 25–40 NTU)',
    'param_turbidity_crit' => '> 15.0 NTU pada sistem air jernih',
    'param_turbidity_bio' => 'Kekeruhan lumpur menghambat penetrasi sinar matahari untuk fotosintesis fitoplankton dan dapat menyumbat lamela insang ikan.',
    'param_turbidity_mit' => 'Lakukan penyiponan dasar kolam untuk membuang feses/sisa pakan, serta tambahkan filter mekanis/sedimentasi.',

    'param_ec_name' => 'Konduktivitas Listrik (Electrical Conductivity / EC)',
    'param_ec_opt' => '0.0005 – 0.0035 S/m (Tawar) | 1.5 – 3.0 S/m (Payau)',
    'param_ec_crit' => 'Lonjakan mendadak > 50% dari baseline',
    'param_ec_bio' => 'Mengukur kemampuan air menghantarkan listrik berdasarkan konsentrasi ion terlarut (garam mineral). Terkait erat dengan tekanan osmotik tubuh ikan.',
    'param_ec_mit' => 'Atur salinitas atau lakukan sirkulasi air tawar bertahap agar tidak memicu stres osmoregulasi.',

    'param_tds_name' => 'Total Padatan Terlarut (TDS & TDS EC Mod)',
    'param_tds_opt' => '< 500 ppm (Tawar) | 1.000 – 5.000 ppm (Payau/Udang)',
    'param_tds_crit' => '> 1.000 ppm pada budidaya ikan tawar sensitif',
    'param_tds_bio' => 'TDS tinggi akibat akumulasi sisa pakan terlarut menurunkan daya dukung air dan memicu blooming bakteri patogen.',
    'param_tds_mit' => 'Pergantian air berkala 15–20% dan aplikasi probiotik pengurai bahan organik (Bacillus subtilis).',

    'param_orp_name' => 'Potensial Oksidasi-Reduksi (ORP / Redox)',
    'param_orp_opt' => '+250 s/d +450 mV',
    'param_orp_crit' => '< +150 mV (Zona Anoksik / Reduksi Toksik)',
    'param_orp_bio' => 'Indikator kebersihan dan daya oksidasi air. ORP negatif atau rendah (< 150 mV) menandakan pembentukan gas beracun H2S (Asam Sulfida) dan Nitrit (NO2-).',
    'param_orp_mit' => 'Tingkatkan aerasi dasar kolam, bersihkan endapan lumpur hitam (*black sludge*), dan taburkan mineral zeolit.',

    // Section 3: Hardware Installation & Calibration
    'hardware_title' => 'Instalasi, Kalibrasi Sensor & Pemeliharaan Hardware',
    'hardware_desc' => 'Untuk menjaga akurasi sensor jangka panjang, ikuti protokol kalibrasi berkala 2–4 minggu sekali sesuai instruksi laboratorium CoE STAS-RG.',
    'calib_ph_title' => 'Prosedur Kalibrasi Probe pH (Metode 3 Titik)',
    'calib_ph_step1' => 'Bersihkan elektroda kaca probe pH dengan akuades dan lap kering menggunakan tisu lensa secara perlahan (jangan digosok).',
    'calib_ph_step2' => 'Celupkan probe ke larutan buffer pH 7.00 standar. Tunggu pembacaan stabil selama 60 detik lalu tekan tombol kalibrasi pH 7.',
    'calib_ph_step3' => 'Bilas kembali dengan akuades, lalu celupkan ke buffer pH 4.01 (untuk kondisi asam) dan buffer pH 10.01 (untuk kondisi basa).',
    'calib_do_title' => 'Prosedur Kalibrasi Probe DO Optik (Luminescence)',
    'calib_do_step1' => 'Kalibrasi Zero (0% DO): Larutkan 2g Natrium Sulfit (Na2SO3) dalam 100ml air suling bebas oksigen, celupkan probe hingga membaca 0.0 mg/L.',
    'calib_do_step2' => 'Kalibrasi Span (100% DO Udara Jenuh): Gantung sensor 2 cm di atas permukaan air dalam bejana tertutup lembab bersuhu stabil selama 10 menit.',

    // Section 4: Feeding & FCR
    'feeding_title' => 'Panduan Pemberian Pakan & Kalkulator FCR Presisi',
    'feeding_desc' => 'Pakan mencakup 60–70% biaya operasional budidaya. Efisiensi pakan dinilai dari nilai FCR (Feed Conversion Ratio) yang idealnya berkisar antara 1.0 – 1.3.',
    'fcr_formula' => 'FCR = Total Pakan yang Diberikan (kg) / (Biomasa Panen (kg) - Biomasa Awal (kg))',
    'calc_title' => 'Kalkulator Estimasi Dosis Pakan Harian',
    'calc_label_species' => 'Pilih Komoditas Budidaya',
    'calc_label_pop' => 'Estimasi Populasi Ikan/Udang (Ekor)',
    'calc_label_abw' => 'Berat Rata-rata / ABW (Gram/Ekor)',
    'calc_label_rate' => 'Feeding Rate Harian (% Biomasa)',
    'calc_btn' => 'Hitung Kebutuhan Pakan',
    'calc_result_biomass' => 'Total Biomasa Kolam',
    'calc_result_daily_feed' => 'Dosis Pakan Harian Total',
    'calc_result_per_feeding' => 'Dosis Pakan Per Sesi (3x Sehari)',

    // Section 5: Early Warning & Troubleshooting
    'warning_title' => 'Sistem Peringatan Dini (*Early Warning System*) & Tindakan Darurat',
    'warning_desc' => 'AquaSmart secara otomatis mengklasifikasikan kondisi kolam ke dalam 3 status risiko kesehatan:',
    'status_safe_title' => 'Kondisi Optimal (Risiko < 35%)',
    'status_safe_desc' => 'Seluruh parameter berada dalam rentang aman. Lanjutkan jadwal pemberian pakan dan aerasi normal sesuai SOP.',
    'status_warn_title' => 'Perhatian / Warning (Risiko 35% – 69%)',
    'status_warn_desc' => 'Satu atau dua parameter mendekati batas toleransi. Tingkatkan durasi aerasi malam hari, kurangi dosis pakan 25%, dan periksa kebersihan probe sensor.',
    'status_crit_title' => 'Bahaya Kritis / Critical (Risiko >= 70%)',
    'status_crit_desc' => 'Kondisi air beracun atau oksigen anjlok. Nyalakan seluruh aerator darurat, stop pakan 100%, lakukan pergantian air 20-30%, dan hubungi teknisi stasiun.',

    // Section 6: FAQ
    'faq_title' => 'Pertanyaan yang Sering Diajukan (FAQ)',
    'faq1_q' => 'Seberapa sering stasiun IoT Buoy mengirimkan data kualitas air?',
    'faq1_a' => 'Stasiun Buoy mengirimkan data telemetri setiap 1–5 menit secara nirkabel melalui protokol LoRaWAN dan MQTT terenkripsi ke server cloud AquaSmart.',
    'faq2_q' => 'Bagaimana jika salah satu sensor menunjukkan pembacaan yang tidak wajar / drift?',
    'faq2_a' => 'Lakukan pembersihan mekanis pada membrane probe dengan kuas halus bebas minyak, bilas dengan akuades, dan lakukan kalibrasi ulang menggunakan larutan buffer standar.',
    'faq3_q' => 'Apakah sistem tetap bekerja saat cuaca mendung atau malam hari?',
    'faq3_a' => 'Ya, sistem AquaSmart Buoy dilengkapi dengan baterai LiFePO4 berkapasitas tinggi dan panel surya monokristalin efisiensi tinggi yang mampu bertahan hingga 5 hari tanpa sinar matahari langsung.',
    'faq4_q' => 'Bagaimana cara mengekspor data historis untuk laporan budidaya?',
    'faq4_a' => 'Masuk ke menu Perangkat > Pilih Unit > Gunakan filter rentang waktu (Harian/Mingguan/Bulanan) untuk mengunduh log telemetri dan tren kualitas air.',
];
