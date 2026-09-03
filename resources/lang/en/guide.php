<?php

return [
    // Header & Meta
    'page_title' => 'Smart Aquaculture User Guide & Documentation',
    'badge' => 'OPERATIONAL GUIDELINES & STANDARDS',
    'title' => 'AquaSmart System Guide',
    'subtitle' => 'Comprehensive documentation on IoT Buoy operation, water quality parameters, feed management, and risk mitigation for precision aquaculture.',
    'search_placeholder' => 'Search guide (e.g. pH calibration, DO level, feed dosage, ammonia mitigation)...',

    // Quick Stats Bar
    'stats_parameters' => '7 Water Quality Parameters',
    'stats_sensors' => 'Optical & Electrochemical Probes',
    'stats_species' => 'Tilapia, Vannamei & Catfish',
    'stats_sync' => 'Real-time LoRa & MQTT Sync',

    // Tabs / Sidebar Navigation
    'tab_overview' => '1. Architecture & Quick Start',
    'tab_parameters' => '2. 7 Water Quality Standards',
    'tab_hardware' => '3. Sensor Installation & Calibration',
    'tab_feeding' => '4. Feed Management & FCR',
    'tab_early_warning' => '5. Early Warning & Mitigation',
    'tab_faq' => '6. FAQ & Troubleshooting',

    // Section 1: Overview & Quickstart
    'overview_title' => 'AquaSmart IoT Telemetry System Overview',
    'overview_desc' => 'AquaSmart Monitor is an Internet of Things (IoT) based water quality monitoring and precision aquaculture platform developed by CoE STAS-RG to detect physicochemical changes in water bodies in real-time before mass mortality occurs.',
    'step1_title' => '1. Connect & Register Devices',
    'step1_desc' => 'Register your AquaSmart Buoy station via the "Add Device" modal by specifying your pond name and aquaculture zone location.',
    'step2_title' => '2. Optimal Buoy Placement',
    'step2_desc' => 'Deploy the buoy station at the pond center or within the aerator circulation stream to ensure representative multi-depth sampling.',
    'step3_title' => '3. Real-Time AI Monitoring & Analytics',
    'step3_desc' => 'Monitor 24/7 telemetry data through interactive dashboards, historical charts, and intelligent pond health risk scores.',

    // Section 2: Water Quality Parameters
    'parameters_title' => 'Quality Standards & Interpretation of 7 Key Water Parameters',
    'parameters_desc' => 'Each parameter possesses critical physiological thresholds for freshwater and brackish aquatic species. Below are standard national and global aquaculture guidelines:',
    
    'param_temp_name' => 'Water Temperature',
    'param_temp_opt' => '26.0 – 30.0 °C',
    'param_temp_crit' => '< 22.0 °C or > 33.0 °C',
    'param_temp_bio' => 'Controls metabolic rate, feed appetite, and dissolved oxygen solubility. A 1°C drop can decrease feed consumption rate by up to 10%.',
    'param_temp_mit' => 'Use shade nets during intense sunlight or maintain minimum water depth of 1.2–1.5 meters.',

    'param_ph_name' => 'Acidity / Alkalinity (pH)',
    'param_ph_opt' => '6.8 – 8.2 (Daily fluctuation < 0.5)',
    'param_ph_crit' => '< 6.0 (Acidic) or > 8.8 (Acute Alkaline)',
    'param_ph_bio' => 'Low pH induces osmotic stress and gill damage. Elevated pH exponentially increases lethal Un-ionized Free Ammonia (NH3).',
    'param_ph_mit' => 'For low pH: apply agricultural dolomite lime 10–20 g/m³. For high pH: apply molasses or conduct a 10% water exchange.',

    'param_do_name' => 'Dissolved Oxygen (DO)',
    'param_do_opt' => '> 5.0 mg/L (Minimum 4.0 mg/L at night)',
    'param_do_crit' => '< 3.0 mg/L (Critical: mortality within hours)',
    'param_do_bio' => 'The most vital element for aquatic respiration, nutrient digestion, and suppressing anaerobic pathogens like Aeromonas & Vibrio.',
    'param_do_mit' => 'Immediately run paddlewheel aerators, reduce or pause feeding, and deploy emergency aeration or hydrogen peroxide treatment.',

    'param_turbidity_name' => 'Turbidity',
    'param_turbidity_opt' => '< 5.0 NTU (Except Biofloc: 25–40 NTU)',
    'param_turbidity_crit' => '> 15.0 NTU in clear water aquaculture',
    'param_turbidity_bio' => 'Suspended clay particles block sunlight for phytoplankton photosynthesis and cause physical clogging of fish gill lamellae.',
    'param_turbidity_mit' => 'Siphon pond bottom sediment to remove uneaten feed/feces, and add mechanical or settling filtration.',

    'param_ec_name' => 'Electrical Conductivity (EC)',
    'param_ec_opt' => '0.0005 – 0.0035 S/m (Fresh) | 1.5 – 3.0 S/m (Brackish)',
    'param_ec_crit' => 'Sudden spikes > 50% from baseline',
    'param_ec_bio' => 'Measures water ability to conduct electrical current based on dissolved mineral ion concentration, directly affecting osmotic pressure.',
    'param_ec_mit' => 'Gradually balance salinity and water inflow to prevent acute osmotic shock.',

    'param_tds_name' => 'Total Dissolved Solids (TDS & TDS EC Mod)',
    'param_tds_opt' => '< 500 ppm (Freshwater) | 1,000 – 5,000 ppm (Shrimp)',
    'param_tds_crit' => '> 1,000 ppm in sensitive freshwater fish',
    'param_tds_bio' => 'High TDS from accumulated dissolved organics reduces carrying capacity and triggers pathogenic bacterial blooms.',
    'param_tds_mit' => 'Perform 15–20% partial water exchange and inoculate organic-digesting probiotics (Bacillus subtilis).',

    'param_orp_name' => 'Oxidation-Reduction Potential (ORP / Redox)',
    'param_orp_opt' => '+250 to +450 mV',
    'param_orp_crit' => '< +150 mV (Anoxic / Toxic Reduction Zone)',
    'param_orp_bio' => 'Primary indicator of water cleanliness and oxidation potential. Negative or low ORP (< 150 mV) fosters toxic H2S gas and Nitrite (NO2-).',
    'param_orp_mit' => 'Increase benthic pond bottom aeration, clear black sludge deposits, and broadcast zeolite mineral powder.',

    // Section 3: Hardware Installation & Calibration
    'hardware_title' => 'Sensor Installation, Calibration & Hardware Maintenance',
    'hardware_desc' => 'To maintain long-term sensor fidelity, perform routine calibration every 2–4 weeks according to CoE STAS-RG laboratory procedures.',
    'calib_ph_title' => 'pH Probe Calibration Protocol (3-Point Method)',
    'calib_ph_step1' => 'Rinse the glass bulb probe with distilled water and gently pat dry with optical lens tissue (never scrub).',
    'calib_ph_step2' => 'Immerse probe into standard pH 7.00 buffer solution. Wait 60 seconds for reading to stabilize, then trigger pH 7 calibration.',
    'calib_ph_step3' => 'Rinse again with distilled water, then calibrate against pH 4.01 buffer (acidic) and pH 10.01 buffer (alkaline).',
    'calib_do_title' => 'Optical DO Probe Calibration (Luminescence)',
    'calib_do_step1' => 'Zero Calibration (0% DO): Dissolve 2g Sodium Sulfite (Na2SO3) in 100ml oxygen-free water; immerse probe until it reads 0.0 mg/L.',
    'calib_do_step2' => 'Span Calibration (100% Air Saturation): Suspend sensor 2 cm above water in a humid, temperature-stable chamber for 10 minutes.',

    // Section 4: Feeding & FCR
    'feeding_title' => 'Precision Feeding Guidelines & FCR Calculator',
    'feeding_desc' => 'Feed constitutes 60–70% of aquaculture operating expenditures. Feed efficiency is measured by Feed Conversion Ratio (FCR), with target values between 1.0 – 1.3.',
    'fcr_formula' => 'FCR = Total Feed Given (kg) / (Harvest Biomass (kg) - Initial Biomass (kg))',
    'calc_title' => 'Daily Feed Dosage Calculator',
    'calc_label_species' => 'Select Aquaculture Species',
    'calc_label_pop' => 'Estimated Population (Fish / Shrimp Count)',
    'calc_label_abw' => 'Average Body Weight / ABW (Grams / Fish)',
    'calc_label_rate' => 'Daily Feeding Rate (% of Biomass)',
    'calc_btn' => 'Calculate Feed Requirement',
    'calc_result_biomass' => 'Total Pond Biomass',
    'calc_result_daily_feed' => 'Total Daily Feed Dosage',
    'calc_result_per_feeding' => 'Dosage Per Feeding Session (3x / day)',

    // Section 5: Early Warning & Troubleshooting
    'warning_title' => 'Early Warning System & Emergency Action Protocols',
    'warning_desc' => 'AquaSmart automatically evaluates water parameters and assigns 3 real-time pond health risk tiers:',
    'status_safe_title' => 'Optimal Condition (Risk < 35%)',
    'status_safe_desc' => 'All parameters are well within biological safety bounds. Proceed with standard feeding schedules and normal aeration cycles.',
    'status_warn_title' => 'Warning / Attention (Risk 35% – 69%)',
    'status_warn_desc' => 'One or more parameters approach tolerance limits. Extend nocturnal aeration hours, reduce feed ration by 25%, and inspect sensor probe cleanliness.',
    'status_crit_title' => 'Critical Hazard / Emergency (Risk >= 70%)',
    'status_crit_desc' => 'Acute toxic conditions or severe oxygen depletion. Turn on all emergency aerators, halt feeding 100%, execute 20-30% water exchange, and alert farm technicians.',

    // Section 6: FAQ
    'faq_title' => 'Frequently Asked Questions (FAQ)',
    'faq1_q' => 'How frequently does the IoT Buoy transmit telemetry data?',
    'faq1_a' => 'The Buoy station transmits telemetry data every 1–5 minutes wirelessly via encrypted LoRaWAN and MQTT protocols directly to the AquaSmart cloud.',
    'faq2_q' => 'What should I do if a sensor shows abnormal or drifting readings?',
    'faq2_a' => 'Perform mechanical cleaning on the probe membrane with a soft oil-free brush, rinse with distilled water, and recalibrate using standard buffer solutions.',
    'faq3_q' => 'Does the system operate reliably during overcast weather or nighttime?',
    'faq3_a' => 'Yes, AquaSmart Buoys are equipped with high-capacity LiFePO4 battery packs and monocrystalline solar panels capable of up to 5 days autonomous operation without direct sunlight.',
    'faq4_q' => 'How do I export historical water quality logs for reports?',
    'faq4_a' => 'Navigate to Devices > Select Unit > Apply time filter (Daily/Weekly/Monthly) to view and download full telemetry logs and water quality trend analytics.',
];
