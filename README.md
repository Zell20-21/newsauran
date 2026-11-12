# SAURAN — District Scout Council Evaluation System

Official digital assessment portal for Kwartir Cabang Gerakan Pramuka Kabupaten Bogor under Program Hebat 2030 (PH-2530).

SAURAN (*Sistem Analisis Unggulan Ranting*) enables all 40 District Scout Councils in Bogor Regency to submit self-assessment volumes and supporting document links, while allowing assessors and administrators to verify evidence, audit scores, and monitor district rankings.

---

## Core Capabilities

- **Two-Part Scoring Framework (16 Assessment Domains, 165 Indicators)**:
  - **Part I — KEP. KWARNAS 179/2013 (60% total weight, 5 domains)**:
    1. Organization (`ORGANISASI`, 10%)
    2. Finance, Administration, and Facilities (`KEU-ADM-SAR`, 10%)
    3. Public Relations and Community Service (`HUMAS-ABDIMAS`, 10%)
    4. Scouting Activities and Special Units (`PRAMUKA`, 15%)
    5. Education, Training, and Research (`DIKLAT`, 15%)
  - **Part II — PETIK PH2530 Field Verification (40% total weight, 11 domains)**:
    Covers Garuda Scouts (4%), Exemplary Scouts (4%), Leaders and Trainers (2.5%), Unit Accreditation (4%), Community Service (4%), Scout Villages (4%), Partnerships (2.5%), Digital Documentation (3.5%), Leader Forums (3.5%), Youth Council DKR (4%), and Governance (4%).
- **Three Role-Based Workspaces**:
  - **District Council (`kwarran`)**: PIN authentication locked strictly to its own organization session; edits self-assessment scores, evidence links, and notes on `/desk`.
  - **Assessor Team (`asesor`)**: Reviews submitted evidence links across all 40 District Councils and records verified final scores and assessor notes on `/desk`.
  - **Administrator (`admin`)**: Four-tab portal on `/admin` covering Evaluation Dashboard, Unified Verification Matrix, Master Data inspection, and compact Leaderboard Summary with CSV export and cached live polling (`/admin/rekapitulasi/data`).
- **Security and Reliability Controls**:
  - Single-use SVG Captcha verification, session regeneration on login, and `throttle:10,1` login rate limiting.
  - Session-derived tenant scoping to block insecure direct object references (`kwarran_id` spoofing) and privilege escalation between `mandiri` and `asesor`/`akhir` write modes.
  - Strict nonce Content Security Policy (`SetSecurityHeaders`), `no-store` cache headers on private routes, HTTP/HTTPS-only evidence URL validation, and RFC 9457 JSON error responses (`application/problem+json`).
  - Bcrypt hashing (cost factor 12) with transparent MD5 legacy hash migration upon valid login.
  - Atomic database upserts constrained by `(id_instansi, id_indikator, id_periode)` and automatic leaderboard cache invalidation on writes.

---

## Technology Stack

- **Backend**: Laravel 13 (`^13.17`), PHP 8.3+
- **Database**: MySQL 8.0 / MariaDB (in-memory SQLite for automated tests)
- **Frontend**: Blade Templates, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js `^3.17`, Vite `^8.0`
- **Charts**: Chart.js `^4.4`
- **Testing & Quality**: PHPUnit `^12.5`, Laravel Pint `^1.27`

---

## Local Setup

### 1. Prerequisites
- PHP >= 8.3 (`pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `bcmath`, `curl`)
- Composer >= 2.6
- Node.js >= 20 LTS and npm

### 2. Install Dependencies
```bash
git clone <repository_url> newsauran
cd newsauran

composer install
npm install
```

### 3. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Update database credentials in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sauran
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Prepare the Database

Choose the workflow matching your data source:

- **Option A — Official SQL Dump**:
  1. Import the official SQL dump into MySQL.
  2. Run pending migrations for schema constraints and indexes:
     ```bash
     php artisan migrate
     ```
  3. Optionally enable the three local development credentials without modifying the other 39 councils:
     ```bash
     php artisan sauran:dev-account
     ```

- **Option B — Fresh Local Database**:
  ```bash
  php artisan migrate --seed
  ```

### 5. Build Frontend Assets and Start the Server
```bash
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## Local Test Accounts

| Role | District / Selector | Account / Dropdown Entry | Password / PIN |
|---|---|---|---|
| **District Council (`kwarran`)** | Zone I (Cibinong Raya) | `Kwarran Babakan Madang` | `123456` |
| **Assessor (`asesor`)** | - | `asesor_tergiat` | `asesor2026` |
| **Administrator (`admin`)** | - | `superadmin` | `admin2026` |

---

## Automated Tests

Execute all 135 PHPUnit tests against isolated in-memory SQLite:

```bash
php artisan test --compact
```

See [docs/README.md](docs/README.md) for architecture specifications, database schema contracts, and operational testing procedures.

---

## Maintainers

Bidang Komunikasi, Media dan Teknologi Informasi & Komisi Evaluasi Tergiat, Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
