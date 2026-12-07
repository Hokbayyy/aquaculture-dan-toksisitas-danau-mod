# AquaSmart Monitor — Aquaculture & Water Toxicity Monitoring System

> Full-stack Laravel application for real-time water quality monitoring in aquaculture ponds and lakes. Built by **CoE STAS-RG**.

---

## Features

- **Real-time sensor monitoring** — pH, Water Temperature, DO, Turbidity, EC, TDS, TDS EC Mod, ORP
- **Water Quality Index (WQI) & Toxicity Scoring** — automatic weighted WQI, toxicity assessment, and actionable insights per reading
- **Sensor calibration management** — per-device slope/offset calibration profiles with raw trace preservation
- **Multi-device management** — register and manage multiple monitoring buoy stations per user
- **Trend charts & reports** — historical visualization plus CSV, Excel, and printable PDF reports
- **Bilingual landing & UI** — English and Bahasa Indonesia support
- **Role-based access** — Admin workspace and User monitoring dashboard
- **REST API** — Sanctum-authenticated endpoints for IoT & client integration
- **MQTT integration** — receive sensor data from hardware buoys (`firmware/heltec_master/`) via MQTT broker
- **Real-time push** — Laravel Reverb WebSockets for live dashboard updates and alerts

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Alpine.js, Tailwind CSS, Chart.js |
| Auth | Laravel Sanctum (API tokens + session) |
| WebSockets | Laravel Reverb |
| IoT Protocol | MQTT (`php-mqtt/client`) |
| Testing | Pest |
| Database | MySQL / MariaDB |
| Queue | Laravel Queue (database driver) |

---

## Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18 & npm
- MySQL or MariaDB
- An MQTT broker (e.g. Mosquitto) for live sensor ingestion

---

## Installation

```bash
# 1. Clone the repository
git clone <repo-url>
cd toksisitas-danau

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Configure environment
cp .env.example .env
php artisan key:generate

# 5. Set database credentials in .env
# DB_DATABASE=aquaculture
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Run migrations and seeders
php artisan migrate
php artisan db:seed

# 7. Create storage symlink (for profile photos)
php artisan storage:link

# 8. Start development server
composer run dev
```

`composer run dev` starts all services concurrently: HTTP server (port 8000), queue worker, log watcher, and Vite dev server.

---

## Environment Variables

Key variables to configure in `.env`:

```env
APP_NAME="AquaSmart Monitor"
APP_LOCALE=id                  # Default locale: id or en
APP_URL=https://dev-aquaculture.stas-rg.com

DB_CONNECTION=mysql
DB_DATABASE=aquaculture

# MQTT broker
MQTT_HOST=broker.example.com
MQTT_PORT=1883
MQTT_USE_TLS=false
MQTT_USERNAME=
MQTT_PASSWORD=

# Reverb WebSockets
REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_HOST=dev-aquaculture.stas-rg.com
REVERB_PORT=443
REVERB_SCHEME=https

# Storage (profile photos)
FILESYSTEM_DISK=public
```

---

## Project Structure

```
├── app/
│   ├── Console/Commands/          # MQTT subscriber & test publisher commands
│   ├── Events/                    # Reverb WebSocket broadcast events
│   ├── Http/
│   │   ├── Controllers/           # Web controllers (Device, Report, User, Profile, Auth)
│   │   │   └── Api/               # REST API controllers
│   │   └── Middleware/            # RoleMiddleware, SetLocale
│   ├── Models/
│   │   ├── User.php
│   │   ├── Device.php
│   │   ├── DeviceCalibration.php
│   │   ├── SensorReading.php
│   │   └── WaterQualityReading.php
│   ├── Policies/                  # Authorization policies
│   └── Services/                  # WaterQualityCalculator, ActionableInsightsEngine, TelemetryIngestionService, SensorCalibrationService
├── docs/                          # Architecture, MQTT, and API documentation
├── firmware/
│   └── heltec_master/             # ESP32 / Heltec LoRa 32 V3 Arduino firmware
├── public/
│   └── assets/                    # Images, 3D buoy model, landing CSS, auth video
├── resources/
│   ├── views/                     # Blade templates
│   │   ├── admin/                 # Admin workspace & user management
│   │   ├── auth/                  # Authentication views
│   │   ├── devices/               # Device index, edit, detail & calibration
│   │   ├── profile/               # Profile settings
│   │   ├── user/                  # User dashboard, guide, and reports
│   │   ├── layouts/               # App, guest, sidebar, topbar layouts
│   │   └── components/            # Reusable Blade components
│   ├── lang/
│   │   ├── en/                    # landing.php, ui.php
│   │   └── id/                    # landing.php, ui.php
│   ├── js/                        # app.js, bootstrap.js, echo.js, motion.js
│   └── css/                       # app.css (Tailwind)
├── routes/
│   ├── web.php                    # Web routes
│   ├── api.php                    # REST API routes
│   ├── channels.php               # Broadcast channels
│   └── auth.php                   # Breeze auth routes
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
└── tests/                         # Pest & PHPUnit test suites
```

---

## API Endpoints

All API routes are prefixed with `/api` and require a Sanctum Bearer token unless noted.

### Authentication
```
POST   /api/login                              # Login, returns token
POST   /api/register                           # Register new user
```

### Devices
```
GET    /api/devices                            # List user's devices
POST   /api/devices                            # Create device
GET    /api/devices/{id}                       # Show device
PUT    /api/devices/{id}                       # Update device
DELETE /api/devices/{id}                       # Delete device
```

### Sensor Data
```
GET    /api/sensor-data                        # List sensor readings
GET    /api/sensor-data/latest                 # Latest reading across devices
POST   /api/sensor-data                        # Store reading (IoT device)
GET    /api/sensor-data/device/{deviceCode}    # Readings by device code
```

**Sensor data payload example:**
```json
{
  "device_code": "BUOY_001",
  "temperature": 28.5,
  "ph": 7.2,
  "do": 6.1,
  "turbidity": 12.0,
  "ec": 450,
  "tds": 280,
  "tds_ec_mod": 1.6,
  "orp": 180
}
```

---

## Language / Localization

Switch language via the navbar dropdown or by visiting:

```
/language/en    # Switch to English
/language/id    # Switch to Bahasa Indonesia
```

The selected locale is stored in the user session and applied on every request by `SetLocale` middleware. Translation files:

| File | Purpose |
|------|---------|
| `landing.php` | Landing page copy, navigation, and metadata |
| `ui.php` | Dashboard, reports, WQI, and actionable insight strings |

---

## Sensor Parameters

| Parameter | Unit | Optimal Range |
|-----------|------|--------------|
| Temperature | °C | 25–30 |
| pH | — | 6.5–8.5 |
| DO (Dissolved Oxygen) | mg/L | > 5 |
| Turbidity | NTU | < 25 |
| EC (Electrical Conductivity) | μS/cm | 200–1500 |
| TDS (Total Dissolved Solids) | ppm | 100–500 |
| TDS EC Mod | — | derived ratio |
| ORP | mV | 200–400 |

---

## Roles

| Role | Access |
|------|--------|
| `admin` | Admin workspace, user management, global device overview |
| `user` | Personal dashboard, own devices, calibration, reports, and guide |

---

## Artisan Commands

```bash
# Cache management
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan optimize:clear

# Database
php artisan migrate
php artisan migrate:status
php artisan db:seed

# Testing
php artisan test
php artisan test --coverage
php artisan test --filter=DeviceControllerTest
```

---

## Security Checklist (Production)

- Set `APP_DEBUG=false` and `APP_ENV=production`
- Use strong, unique database passwords
- Enable HTTPS / SSL certificate
- Configure MQTT broker authentication
- Keep `.env` out of version control (already in `.gitignore`)
- Set file permissions: `755` for files, `775` for `storage/` and `bootstrap/cache/`

---

## Troubleshooting

```bash
# View logs
tail -f storage/logs/laravel.log

# Clear all caches
php artisan optimize:clear

# Check migration status
php artisan migrate:status

# Inspect routes
php artisan route:list
```

---

## License

MIT — see `LICENSE` for details.

---

**Maintained by:** CoE STAS-RG Project Team  
**Last Updated:** June 11, 2026
