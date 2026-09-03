<?php

return [
    // Navigation
    'dashboard' => 'Dashboard',
    'growth_chart' => 'Growth Chart',
    'notifications' => 'Notifications',
    'profile' => 'Profile',
    'log_out' => 'Log Out',
    'language' => 'Language',
    'no_notifications' => 'No new notifications.',
    'latest_notifications' => 'Latest Notifications',
    'settings' => 'Settings',

    // Admin
    'admin_user_management' => 'Admin User Management',
    'user_management' => 'User Management',
    'user_management_desc' => 'Manage all user accounts and access rights.',
    'user_account_management' => 'User Account Management',
    'user_list' => 'User List',
    'add_new_user' => 'Add New User',
    'welcome' => 'Welcome',
    'logged_in_as' => 'You are logged in as',

    // Dashboard
    'total_devices' => 'Total Devices',
    'active_devices' => 'Active Devices',
    'last_update' => 'Last Update',
    'no_data_yet' => 'No data yet',
    'your_devices_list' => 'Your Devices List',
    'device_count' => '{0} No devices yet|{1} :count Connected Device|[2,*] :count Connected Devices',
    'add_device' => 'Add Device',
    'no_devices_yet' => 'You don\'t have any devices yet. Add a device to start monitoring.',
    'device_name' => 'Device Name',
    'device_code' => 'Device Code',
    'location' => 'Location',
    'last_updated' => 'Last Updated',
    'actions' => 'Actions',
    'detail' => 'Detail',
    'edit' => 'Edit',
    'delete' => 'Delete',
    'edit_device' => 'Edit Device',
    'save' => 'Save',
    'cancel' => 'Cancel',
    'confirm_delete' => 'Are you sure you want to delete this device?',
    'description' => 'Description',
    'recent_readings' => 'Recent Readings',
    'no_readings_yet' => 'No readings data from your devices yet.',
    'device' => 'Device',
    'time' => 'Time',
    'risk' => 'Risk',

    // Device Show
    'alert' => 'Alert',
    'filter_time' => 'Time Filter:',
    'all' => 'All',
    'daily' => 'Daily',
    'weekly' => 'Weekly',
    'monthly' => 'Monthly',
    'yearly' => 'Yearly',
    'old_sensor' => 'Old Sensor (Temperature, pH, DO)',
    'new_sensor' => 'New Sensor (Turbidity, EC, TDS, TDS EC Mod, ORP)',
    'no_old_sensor_data' => 'No old sensor data',
    'no_new_sensor_data' => 'No new sensor data',
    'not_set' => 'Not set',
    'no_description' => 'No description',

    // Risk levels
    'risk_not_assessed' => 'Not Assessed',
    'risk_critical' => 'Critical',
    'risk_warning' => 'Warning',
    'risk_optimal' => 'Optimal',
    'no_alerts' => 'No alerts detected.',

    // Trend monitor
    'trend_monitor' => 'Trend Monitor',
    'trend_title' => 'Water Quality Trend',
    'last_sync' => 'Last Sync',
    'active_device' => 'Active Device',
    'location_not_set' => 'Location not set',
    'water_temp' => 'Water Temperature',
    'latest_points' => 'Latest data points',
    'hint_temp' => 'Ideal: 25–30°C for tropical fish',
    'scale_0_14' => 'Scale 0–14',
    'hint_ph' => 'Optimal: 6.5–8.5 for most aquatic life',
    'hint_do' => 'Dissolved oxygen, optimal: >5 mg/L',
    'hint_turbidity' => 'Water clarity, lower is clearer',
    'hint_ec' => 'Electrical conductivity (μS/cm)',
    'hint_tds' => 'Total dissolved solids (ppm)',
    'hint_tds_ec_mod' => 'Modified TDS/EC ratio',
    'hint_orp' => 'Oxidation-reduction potential (mV)',

    // Sensor table
    'sensor_log' => 'Sensor Log',
    'all_sensor_readings' => 'All Sensor Readings',
    'sensor_table_note' => 'Historical sensor data from this device.',
    'total_sensor_data' => 'Total Sensor Data',
    'last_synced' => 'Last Synced',
    'reading' => 'Reading #',
    'temp_short' => 'Temp',
    'status' => 'Status',
    'chart' => 'Chart',
    'top' => 'Top',
    'no_sensor_readings' => 'No sensor readings yet.',
    'device_location_not_set' => 'Location not set',

    // Devices index
    'my_devices' => 'My Devices',
    'devices_subtitle' => 'Monitor all your ponds and sensors from one place.',
    'device_list' => 'Device List',
    'no_devices_title' => 'No devices registered yet.',
    'no_devices_desc' => 'Add your first device to start monitoring water quality.',
    'add_new_device' => 'Add New Device',
    'save_device' => 'Save Device',
    'name' => 'Name',
    'view' => 'View',

    // Recent readings table
    'temp_celsius' => 'Temp (°C)',
    'ph' => 'pH',
    'do_mgl' => 'DO (mg/L)',

    // User dashboard - status
    'status_optimal' => 'Optimal',
    'status_attention' => 'Needs Attention',
    'status_critical' => 'Critical',
    'no_sync' => 'Never synced',

    // Farm status
    'farm_waiting_status' => 'Waiting',
    'farm_waiting_msg' => 'Add devices and start monitoring your farm.',
    'farm_stable_status' => 'Stable',
    'farm_stable_msg' => 'All parameters are within safe range.',
    'farm_watch_status' => 'Monitor',
    'farm_watch_msg' => 'Some parameters need attention.',
    'farm_risk_status' => 'Alert',
    'farm_risk_msg' => 'Critical water quality parameters detected.',

    // User dashboard - hero
    'hero_title' => 'Your Farm at a Glance',
    'hero_subtitle' => 'Real-time water quality monitoring for your aquaculture ponds.',
    'manage_devices' => 'Manage Devices',
    'farm_status_label' => 'Farm Status',

    // User dashboard - stats bar
    'latest_sync' => 'Latest Sync',
    'latest_sync_desc' => 'Last data update received',
    'avg_risk' => 'Average Risk',
    'avg_risk_desc' => 'Overall risk assessment',
    'issues_detected' => 'Issues Detected',
    'issues_detected_desc' => 'Parameters out of safe range',

    // Metric cards
    'connected_devices' => 'Connected Devices',
    'connected_devices_desc' => 'Active monitoring stations',
    'avg_ph' => 'Average pH',
    'avg_ph_desc' => 'pH level across all devices',
    'avg_do' => 'Average DO',
    'avg_do_desc' => 'Dissolved oxygen average',
    'avg_temp' => 'Average Temp',
    'avg_temp_desc' => 'Water temperature average',

    // Main pond summary
    'main_pond_summary' => 'Main Pond Summary',
    'main_pond_summary_desc' => 'Overview of your primary monitoring device.',
    'location_empty' => 'Location not set',
    'health_score' => 'Health Score',
    'add_device_hint' => 'Add a device to start monitoring.',

    // Water quality trend
    'water_quality_trend' => 'Water Quality Trend',
    'water_quality_trend_desc' => 'Temperature readings over time.',
    'no_trend' => 'No trend data',
    'no_trend_desc' => 'Start monitoring to see trend data.',

    // Focus monitoring
    'focus_monitoring' => 'Focus Monitoring',
    'focus_monitoring_desc' => 'Key parameters for your primary monitoring device.',
    'view_detail' => 'View Detail',
    'no_active_device' => 'No active devices',
    'no_active_device_desc' => 'Connect a device to start monitoring.',

    // Devices & ponds section
    'devices_ponds_heading' => 'Devices & Ponds',
    'devices_ponds_heading_desc' => 'All your registered monitoring stations.',
    'no_devices_registered' => 'No devices registered yet.',
    'no_device_description' => 'No description',
    'device_no_data' => 'No data available',

    // Latest activity
    'latest_activity' => 'Latest Activity',
    'latest_activity_desc' => 'Recent sensor readings from all your devices.',
    'no_readings_recorded' => 'No readings recorded yet.',
    'view_all_params' => 'View all parameters',

    // Profile - sidebar
    'profile_title' => 'Account Settings',
    'profile_intro' => 'Manage your personal information, security settings, and connected devices.',
    'devices_connected_label' => 'Devices connected',
    'active_language_label' => 'Active language',
    'back_to_dashboard' => 'Back to dashboard',
    'active_ponds' => ':count pond(s) active',
    'contact' => 'Contact',
    'saved' => 'Saved',
    'incomplete' => 'Incomplete',
    'account_protected' => 'Protected',
    'ready_to_use' => 'Ready',
    'not_added' => 'Add phone in profile',

    // Profile - account info form
    'account_info' => 'Account Information',
    'account_info_desc' => 'Update your profile details. Your photo will appear on the dashboard.',
    'choose_photo' => 'Choose Photo',
    'photo_hint' => 'JPG or PNG, max 2 MB.',
    'full_name' => 'Full Name',
    'phone_number' => 'Phone Number',
    'role' => 'Role',
    'save_changes' => 'Save Changes',
    'profile_updated' => 'Profile updated successfully!',

    // Profile - login security form
    'login_security' => 'Login & Security',
    'login_security_desc' => 'Update your password to keep your account secure.',
    'current_password' => 'Current Password',
    'new_password' => 'New Password',
    'confirm_new_password' => 'Confirm New Password',
    'update_password' => 'Update Password',
    'password_updated' => 'Password updated successfully!',

    // Profile - danger zone
    'danger_zone' => 'Danger Zone',
    'danger_zone_desc' => 'Permanently delete your account and all related data.',
    'danger_note1' => 'This action cannot be undone.',
    'danger_note2' => 'All your data will be permanently deleted.',
    'delete_account' => 'Delete Account',
    'delete_account_confirm_title' => 'Confirm Account Deletion',
    'delete_account_confirm_desc' => 'Are you sure you want to permanently delete your account? Enter your password to confirm.',
    'password' => 'Password',
    'enter_your_password' => 'Enter your password',
    'yes_delete_account' => 'Yes, delete my account',

    // Device show - dynamic strings
    'trend_subtitle' => 'Sensor trend data for :device.',
    'showing_entries' => 'Showing :first–:last of :total entries for :device.',
    'devices_stable_now' => ':count device(s) stable right now.',
    'device_code_sync_line' => 'Code: :code · Synced :time',

    // Fish feeding
    'fish_monitoring' => 'Fish Monitoring',
    'add_data' => 'Add Data',
    'fish_name' => 'Fish Name',
    'feed_type' => 'Feed Type',
    'time_hour' => 'Time (hour)',
    'feed_weight_gr' => 'Feed Weight (gr)',
    'fish_growth_chart' => 'Fish Growth Chart',
    'fish_weight_gram' => 'Fish Weight (gram)',
    'growth_over_time' => 'Growth Over Time',
    'weight_gr' => 'Weight (gr)',
    'date' => 'Date',
    'add_feed_data' => 'Add Feed Data',
    'feeding_time' => 'Feeding Time',
    'feed_weight_gram' => 'Feed Weight (gram)',
    'fish_weight_optional' => 'Fish Weight (optional)',
    'fish_count_optional' => 'Fish Count (optional)',
    'notes' => 'Notes',

    // Alarm & Push Notifications
    'early_warning_system' => 'IoT Early Warning System',
    'sound_alarm' => 'Sound Alarm',
    'sound_active' => 'Alarm Active',
    'sound_muted' => 'Alarm Muted',
    'test_alarm' => 'Test Siren Alarm',
    'stop_alarm' => 'Stop Alarm',
    'push_notification' => 'Browser Notifications',
    'push_active' => 'Notifications Active',
    'enable_push' => 'Enable Notifications',
    'push_blocked' => 'Notifications Blocked',
    'push_unsupported' => 'Browser Unsupported',
    'critical_alert_detected' => 'Critical Water Parameter Detected!',
    'critical_alert_desc' => 'Unsafe water conditions detected requiring immediate intervention.',
    'immediate_action_recommended' => 'Recommended Immediate Actions',
    'silence_alarm' => 'Silence Siren',
    'view_device_telemetry' => 'Inspect Station Sensors',
    'alarm_system_live' => 'Critical Watch Radar Active',

    // WQI & Lake Toxicity Index
    'wqi_title' => 'Water Quality Index (WQI)',
    'toxicity_index' => 'Lake Toxicity Score',
    'toxicity_score_desc' => 'Lake toxicity evaluated from aggregate physical-chemical water parameters (0–100).',
    'wqi_score_desc' => 'Overall water health aggregate score based on Weighted Arithmetic Index.',
    'wqi_pristine' => 'Pristine / Excellent',
    'wqi_moderate' => 'Slightly Polluted',
    'wqi_toxic' => 'Critically Toxic / Hazardous',
    'wqi_hint_pristine' => 'Water quality is pristine. Aquatic ecosystem & fish biomass are in optimal condition.',
    'wqi_hint_moderate' => 'Water quality is declining. Monitor dissolved oxygen and enhance water circulation.',
    'wqi_hint_toxic' => 'Critical toxicity danger! Immediate aeration or water exchange required to prevent fish mortality.',
    'water_health_gauge' => 'Water Health & Toxicity Levels',
    'parameter_breakdown' => 'Sensor Sub-Index Breakdown',

    // Actionable Insights & Mitigations
    'actionable_insights' => 'Intelligent Actionable Insights',
    'actionable_insights_desc' => 'Automated field mitigation guidelines generated from live telemetry sensor anomalies.',
    'urgency_emergency' => 'Emergency Action',
    'urgency_warning' => 'Attention Required',
    'urgency_optimal' => 'Optimal Condition',

    'insight_ammonia_title' => 'Toxic Free Ammonia (NH3) Danger!',
    'insight_ammonia_action' => 'Combination of high pH and warm temperature exponentially elevates toxic unionized ammonia. Cease feeding immediately today, perform a 20-30% gradual fresh water exchange, and apply nitrifying probiotics.',

    'insight_anoxic_title' => 'Severe Anoxia & Toxic H2S Gas Danger!',
    'insight_anoxic_action' => 'Severe anaerobic sludge decomposition detected at the bottom. Turn on bottom diffuser aerators/paddlewheels immediately at full power and siphon bottom sludge.',

    'insight_do_critical_title' => 'Critical Oxygen Asphyxia! Activate Aerators Immediately',
    'insight_do_critical_action' => 'DO level is critical (:val mg/L < 3.0). High fish mortality risk. Turn on all paddlewheels / aerators immediately, stop feeding temporarily, and supply fresh water.',

    'insight_do_warning_title' => 'Oxygen Declining, Increase Aeration',
    'insight_do_warning_action' => 'DO level (:val mg/L) is below the optimal 5.0 mg/L threshold. Activate secondary aerators and reduce feed ration by 25% to stabilize dissolved oxygen.',

    'insight_ph_low_title' => 'Water Too Acidic! Apply Agricultural Lime',
    'insight_ph_low_action' => 'pH level (:val) is below safe limits. Broadcast agricultural dolomite lime (CaCO3) at 20–40 g/m³ evenly to restore alkalinity and buffer pH.',

    'insight_ph_high_title' => 'Water Too Alkaline! Neutralize pH',
    'insight_ph_high_action' => 'pH level (:val) exceeds 8.5 threshold. Apply humic acid or molasses and circulate fresh water to control excessive microalgal blooms.',

    'insight_turbidity_high_title' => 'High Turbidity! Inspect Filtration & Bottom Sludge',
    'insight_turbidity_high_action' => 'Turbidity (:val NTU) is elevated due to suspended solids or excess feed. Clean mechanical filters, minimize pond sediment disturbance, and siphon detritus.',

    'insight_orp_low_title' => 'Low Redox Potential! Apply Probiotics',
    'insight_orp_low_action' => 'ORP (:val mV) indicates a reducing/anaerobic environment. Apply beneficial probiotic bacteria (Bacillus sp.) and boost deep aeration.',

    'insight_temp_high_title' => 'High Water Temperature, Boost Circulation',
    'insight_temp_high_action' => 'Elevated temperature (:val °C) reduces oxygen solubility. Increase paddlewheel aeration and install shade nets (paranet) if possible.',

    'insight_temp_low_title' => 'Low Water Temperature, Reduce Feed Portion',
    'insight_temp_low_action' => 'Temperature (:val °C) is below ideal. Fish metabolic rate drops significantly, reduce feed dosage to prevent uneaten feed decomposition.',

    'insight_tds_high_title' => 'Excessive Dissolved Solids / Mineral Concentration',
    'insight_tds_high_action' => 'TDS level (:val ppm) is elevated. Perform bottom drain purge and introduce fresh water.',

    'insight_all_optimal_title' => 'All Water Parameters in Pristine Balance',
    'insight_all_optimal_action' => 'Physical and chemical parameters are fully balanced and highly conducive to fish growth. Proceed with standard scheduled feeding and routine maintenance.',

    // Reports & Export Center
    'reports_and_export' => 'Reports & Data Export Center',
    'reports_desc' => 'Download sensor telemetry history and comprehensive water quality reports in CSV, Excel, and official PDF formats.',
    'print_pdf_report' => 'Print PDF Report',
    'filter_data' => 'Filter Period & Station',
    'station_or_device' => 'Monitoring Station',
    'all_stations' => 'All Stations',
    'time_range' => 'Time Range',
    'start_date' => 'Start Date',
    'end_date' => 'End Date',
    'total_records' => 'Total Sensor Records',
    'sensor_telemetry_history' => 'Telemetry Sensor Measurement Log',
    'export_quick_action' => 'Quick Export',

    // 🤖 AquaSmart AI Consultant & Gemini Intelligence
    'ai_consultant_title' => 'AquaSmart AI Limnologist',
    'ai_consultant_subtitle' => 'Google Gemini powered AI assistant grounded with live lake & aquaculture IoT telemetry.',
    'ai_run_health_audit' => 'Lake Health Audit',
    'ai_ask_placeholder' => 'Ask water analysis, feeding adjustment, or lime dosage...',
    'ai_station_context' => 'Station Telemetry Context',
    'ai_live_connected' => 'Connected to Live IoT Telemetry',
    'ai_clear_history' => 'Clear Conversation',
    'ai_copy_reply' => 'Copy Reply',
    'ai_copied' => 'Copied!',
];
