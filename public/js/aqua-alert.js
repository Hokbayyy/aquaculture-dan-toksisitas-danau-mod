/**
 * AquaSmart Monitor — Real-Time Alert, Audio Siren & Web Push Notification Engine
 * Built by CoE STAS-RG
 */

(function () {
    'use strict';

    class AquaAlertSystem {
        constructor() {
            this.audioCtx = null;
            this.isAlarmPlaying = false;
            this.alarmInterval = null;
            this.autoSilenceTimeout = null;
            this.soundEnabled = localStorage.getItem('aqua_sound_enabled') !== 'false'; // Default enabled
            this.swRegistration = null;
            this.lastAlertedReadingId = localStorage.getItem('aqua_last_alert_id') || null;
            this.lastAlertTime = 0;
            this.criticalReadings = [];
            this.isPolling = false;
            this.pollInterval = null;

            this.initServiceWorker();
            this.initAudioUnlock();
        }

        // ─────────────────────────────────────────────────────────────
        // 1. SERVICE WORKER & WEB PUSH NOTIFICATION
        // ─────────────────────────────────────────────────────────────
        async initServiceWorker() {
            if ('serviceWorker' in navigator) {
                try {
                    this.swRegistration = await navigator.serviceWorker.register('/sw.js');
                    console.log('AquaSmart ServiceWorker registered successfully:', this.swRegistration.scope);
                } catch (err) {
                    console.warn('AquaSmart ServiceWorker registration failed:', err);
                }
            }
        }

        async requestNotificationPermission() {
            if (!('Notification' in window)) {
                alert('Browser Anda tidak mendukung Web Notification.');
                return 'unsupported';
            }

            try {
                const permission = await Notification.requestPermission();
                this.dispatchState();
                if (permission === 'granted') {
                    this.showNotification('🔔 Notifikasi Browser Aktif', {
                        body: 'AquaSmart Monitor akan memberitahu Anda secara instan jika parameter air kritis.',
                        tag: 'aqua-welcome'
                    });
                }
                return permission;
            } catch (err) {
                console.error('Error requesting notification permission:', err);
                return Notification.permission;
            }
        }

        get notificationPermission() {
            return ('Notification' in window) ? Notification.permission : 'unsupported';
        }

        async showNotification(title, options = {}) {
            if (!('Notification' in window) || Notification.permission !== 'granted') {
                return;
            }

            const defaultOpts = {
                icon: '/assets/images/logo.png',
                badge: '/assets/images/logo.png',
                tag: 'aquasmart-alert',
                renotify: true,
                requireInteraction: true,
                vibrate: [300, 150, 300, 150, 500],
                data: {
                    url: '/user/dashboard'
                }
            };

            const finalOpts = Object.assign(defaultOpts, options);

            try {
                if (this.swRegistration && this.swRegistration.showNotification) {
                    await this.swRegistration.showNotification(title, finalOpts);
                } else {
                    new Notification(title, finalOpts);
                }
            } catch (err) {
                console.warn('Direct notification error, trying fallback:', err);
                try {
                    new Notification(title, finalOpts);
                } catch (e) {
                    console.error('Notification failed entirely:', e);
                }
            }
        }

        // ─────────────────────────────────────────────────────────────
        // 2. AUDIO SYNTHESIZER (WEB AUDIO API ALARM SIREN)
        // ─────────────────────────────────────────────────────────────
        initAudioUnlock() {
            const unlock = () => {
                if (!this.audioCtx) {
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    if (AudioContext) {
                        this.audioCtx = new AudioContext();
                    }
                }
                if (this.audioCtx && this.audioCtx.state === 'suspended') {
                    this.audioCtx.resume();
                }
                document.removeEventListener('click', unlock);
                document.removeEventListener('keydown', unlock);
                document.removeEventListener('touchstart', unlock);
            };

            document.addEventListener('click', unlock, { once: true });
            document.addEventListener('keydown', unlock, { once: true });
            document.addEventListener('touchstart', unlock, { once: true });
        }

        ensureAudioContext() {
            if (!this.audioCtx) {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (AudioContext) {
                    this.audioCtx = new AudioContext();
                }
            }
            if (this.audioCtx && this.audioCtx.state === 'suspended') {
                this.audioCtx.resume();
            }
            return this.audioCtx;
        }

        setSoundEnabled(enabled) {
            this.soundEnabled = !!enabled;
            localStorage.setItem('aqua_sound_enabled', this.soundEnabled ? 'true' : 'false');
            if (!this.soundEnabled && this.isAlarmPlaying) {
                this.stopAlarm();
            }
            this.dispatchState();
        }

        /**
         * Plays a single two-tone high urgency siren chirp
         */
        playSirenChirp() {
            const ctx = this.ensureAudioContext();
            if (!ctx) return;

            const now = ctx.currentTime;

            // Oscillator 1 - High pitch (880 Hz / A5)
            const osc1 = ctx.createOscillator();
            const gain1 = ctx.createGain();

            osc1.type = 'sawtooth';
            osc1.frequency.setValueAtTime(880, now);
            osc1.frequency.exponentialRampToValueAtTime(587.33, now + 0.22); // ramp down to D5

            gain1.gain.setValueAtTime(0.001, now);
            gain1.gain.linearRampToValueAtTime(0.35, now + 0.04);
            gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.24);

            osc1.connect(gain1);
            gain1.connect(ctx.destination);

            osc1.start(now);
            osc1.stop(now + 0.25);

            // Oscillator 2 - Resonant sub tone for depth & urgency (440 Hz)
            const osc2 = ctx.createOscillator();
            const gain2 = ctx.createGain();

            osc2.type = 'sine';
            osc2.frequency.setValueAtTime(440, now);
            osc2.frequency.exponentialRampToValueAtTime(659.25, now + 0.22);

            gain2.gain.setValueAtTime(0.001, now);
            gain2.gain.linearRampToValueAtTime(0.20, now + 0.05);
            gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.24);

            osc2.connect(gain2);
            gain2.connect(ctx.destination);

            osc2.start(now);
            osc2.stop(now + 0.25);
        }

        startAlarm() {
            if (!this.soundEnabled) return;
            if (this.isAlarmPlaying) return;

            this.isAlarmPlaying = true;
            this.ensureAudioContext();

            // Play initial pulse immediately
            this.playSirenChirp();

            // Pattern: chirp every 320ms for urgency
            this.alarmInterval = setInterval(() => {
                this.playSirenChirp();
            }, 320);

            // Auto silence after 45 seconds to avoid annoyance
            if (this.autoSilenceTimeout) clearTimeout(this.autoSilenceTimeout);
            this.autoSilenceTimeout = setTimeout(() => {
                this.stopAlarm();
            }, 45000);

            this.dispatchState();
        }

        stopAlarm() {
            if (this.alarmInterval) {
                clearInterval(this.alarmInterval);
                this.alarmInterval = null;
            }
            if (this.autoSilenceTimeout) {
                clearTimeout(this.autoSilenceTimeout);
                this.autoSilenceTimeout = null;
            }
            this.isAlarmPlaying = false;
            this.dispatchState();
        }

        testAlarm() {
            this.ensureAudioContext();
            this.setSoundEnabled(true);
            this.startAlarm();

            // Auto stop test after 3 seconds
            setTimeout(() => {
                this.stopAlarm();
            }, 3200);
        }

        // ─────────────────────────────────────────────────────────────
        // 3. TELEMETRY EVALUATOR & DISPATCHER
        // ─────────────────────────────────────────────────────────────
        evaluateTelemetry(deviceData) {
            if (!deviceData || !Array.isArray(deviceData)) return [];

            const criticalAlerts = [];

            deviceData.forEach(item => {
                const reading = item.reading;
                const device = item.device;
                if (!reading) return;

                const issues = [];
                let isCritical = false;

                // DO check (< 3 mg/L critical, < 5 warning)
                if (reading.dissolved_oxygen !== null && reading.dissolved_oxygen !== undefined) {
                    const doVal = parseFloat(reading.dissolved_oxygen);
                    if (doVal < 3.0) {
                        issues.push(`DO Kritis (${doVal} mg/L < 3.0)`);
                        isCritical = true;
                    } else if (doVal < 5.0) {
                        issues.push(`DO Rendah (${doVal} mg/L)`);
                    }
                }

                // pH check (< 6.0 or > 9.0 critical, < 6.5 or > 8.5 warning)
                if (reading.ph !== null && reading.ph !== undefined) {
                    const phVal = parseFloat(reading.ph);
                    if (phVal < 6.0 || phVal > 9.0) {
                        issues.push(`pH Kritis (${phVal})`);
                        isCritical = true;
                    } else if (phVal < 6.5 || phVal > 8.5) {
                        issues.push(`pH Abnormal (${phVal})`);
                    }
                }

                // Temperature check
                if (reading.water_temperature !== null && reading.water_temperature !== undefined) {
                    const temp = parseFloat(reading.water_temperature);
                    if (temp < 18 || temp > 34) {
                        issues.push(`Suhu Ekstrem (${temp}°C)`);
                        isCritical = true;
                    } else if (temp < 20 || temp > 30) {
                        issues.push(`Suhu Di Luar Ideal (${temp}°C)`);
                    }
                }

                // Turbidity check
                if (reading.turbidity_ntu !== null && reading.turbidity_ntu !== undefined) {
                    const turb = parseFloat(reading.turbidity_ntu);
                    if (turb > 35) {
                        issues.push(`Kekeruhan Tinggi (${turb} NTU)`);
                        if (turb > 50) isCritical = true;
                    }
                }

                // Risk Level check
                const riskVal = parseFloat(reading.risk_level ?? 0);
                if (riskVal >= 0.70) {
                    isCritical = true;
                }

                if (isCritical || issues.length >= 2) {
                    criticalAlerts.push({
                        deviceId: device?.id,
                        deviceName: device?.name || 'Stasiun Pemantau',
                        deviceCode: device?.device_code || '',
                        location: device?.location || 'Danau / Kolam',
                        readingId: reading.id,
                        readingTime: reading.reading_time || reading.created_at,
                        issues: issues,
                        isCritical: true,
                        raw: reading
                    });
                }
            });

            return criticalAlerts;
        }

        processLiveAlerts(alerts) {
            this.criticalReadings = alerts;

            if (alerts.length > 0) {
                const primaryAlert = alerts[0];
                const now = Date.now();
                const isNewAlert = (!this.lastAlertedReadingId || this.lastAlertedReadingId != primaryAlert.readingId) && (now - this.lastAlertTime > 60000);

                if (isNewAlert) {
                    this.lastAlertedReadingId = primaryAlert.readingId;
                    this.lastAlertTime = now;
                    localStorage.setItem('aqua_last_alert_id', primaryAlert.readingId);

                    // 1. Play sound alarm
                    this.startAlarm();

                    // 2. Show Web Push Notification with Actionable Insight recommendation
                    const issueSummary = primaryAlert.issues.join(', ');
                    const topInsight = primaryAlert.raw?.water_quality?.insights?.[0]?.action || 'Segera periksa dan hidupkan aerator jika DO rendah.';
                    this.showNotification(`⚠️ PERINGATAN KRITIS: ${primaryAlert.deviceName}`, {
                        body: `Terdeteksi: ${issueSummary} di ${primaryAlert.location}.\n💡 Tindakan: ${topInsight}`,
                        tag: `aqua-critical-${primaryAlert.deviceId}`,
                        data: {
                            url: `/user/devices/${primaryAlert.deviceId}`
                        }
                    });
                }
            } else {
                if (this.isAlarmPlaying) {
                    this.stopAlarm();
                }
            }

            this.dispatchState();
        }

        // ─────────────────────────────────────────────────────────────
        // 4. BACKGROUND TELEMETRY POLLING
        // ─────────────────────────────────────────────────────────────
        startPolling(intervalMs = 12000) {
            if (this.isPolling) return;
            this.isPolling = true;

            const fetchStatus = async () => {
                try {
                    const res = await fetch('/user/telemetry/live-status', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (res.ok) {
                        const data = await res.json();
                        if (data && data.devices) {
                            const criticals = this.evaluateTelemetry(data.devices);
                            this.processLiveAlerts(criticals);

                            // Dispatch custom event for dashboard graphs/metrics update
                            window.dispatchEvent(new CustomEvent('aqua:telemetry-updated', {
                                detail: data
                            }));
                        }
                    }
                } catch (err) {
                    console.debug('AquaSmart live-status poll skipped:', err);
                }
            };

            // First poll after 4s
            setTimeout(fetchStatus, 4000);
            this.pollInterval = setInterval(fetchStatus, intervalMs);
        }

        stopPolling() {
            if (this.pollInterval) {
                clearInterval(this.pollInterval);
                this.pollInterval = null;
            }
            this.isPolling = false;
        }

        dispatchState() {
            window.dispatchEvent(new CustomEvent('aqua:state-changed', {
                detail: {
                    soundEnabled: this.soundEnabled,
                    isAlarmPlaying: this.isAlarmPlaying,
                    notificationPermission: this.notificationPermission,
                    criticalCount: this.criticalReadings.length,
                    criticalAlerts: this.criticalReadings
                }
            }));
        }
    }

    // Export singleton to global window
    window.AquaAlert = new AquaAlertSystem();

    // Auto-start polling if user is on dashboard
    document.addEventListener('DOMContentLoaded', () => {
        if (window.location.pathname.includes('/user/dashboard') || window.location.pathname.includes('/user/devices')) {
            window.AquaAlert.startPolling(10000);
        }
    });

})();
