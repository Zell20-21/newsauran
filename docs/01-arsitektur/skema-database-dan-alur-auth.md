# Architecture, Database Schema, and Authentication

Technical specification of application layers, relational data contracts, credential security, and authorization boundaries in SAURAN.

---

## 1. Application Layer Boundaries

The backend separates HTTP protocol translation in controllers from domain validation and atomic writes in single-action classes:

```text
app/
├── Actions/
│   ├── Assessment/
│   │   ├── BuildDashboardData.php
│   │   └── SaveEvidence.php
│   └── Authentication/
│       └── AuthenticateSauranAccount.php
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── AuthSessionController.php
│   │   ├── CaptchaController.php
│   │   ├── DashboardController.php
│   │   ├── EvidenceController.php
│   │   └── LandingPageController.php
│   ├── Middleware/
│   │   ├── EnsureSauranAuthenticated.php
│   │   └── SetSecurityHeaders.php
│   └── Requests/
│       ├── LoginRequest.php
│       └── StoreEvidenRequest.php
├── Models/
│   ├── Asesor.php
│   ├── Bidang.php
│   ├── Indikator.php
│   ├── Instansi.php
│   ├── Penilaian.php
│   ├── Periode.php
│   └── User.php
├── Rules/
│   └── ValidCaptchaRule.php
├── Services/
│   └── CaptchaService.php
└── Support/
    ├── SauranData.php
    └── SauranFallbackData.php
```

Component responsibilities:
- `LandingPageController`: Renders the public portal using cached overview metadata from `SauranData`.
- `CaptchaController`: Generates single-use SVG Captcha challenges stored in encrypted session state.
- `AuthSessionController`: Handles login authentication, session regeneration, role bootstrap, and session teardown on logout.
- `DashboardController`: Delegates dashboard dataset assembly to `BuildDashboardData` and returns HTTP 503 if the database is unavailable.
- `AdminController`: Serves the four-tab administrator workspace (`/admin/{tab}`) and the cached JSON leaderboard feed (`/admin/rekapitulasi/data`) with `no-store` cache headers.
- `EvidenceController`: Accepts evidence mutations via `StoreEvidenRequest` and returns JSON responses or RFC 9457 `application/problem+json` error payloads.
- `SaveEvidence`: Validates active organization, active period, and indicator membership inside a retried database transaction and invalidates `AdminController::LEADERBOARD_CACHE_KEY`.
- `SetSecurityHeaders`: Attaches per-request CSP nonces (`script-src` with Vite nonce), `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, and `Permissions-Policy`.

---

## 2. Roles and Access Boundaries

| Role | Route Scope | Tenant Resolution | Permitted Actions |
|---|---|---|---|
| **District Council (`kwarran`)** | `/desk`, `POST /desk/eviden` (`mode=mandiri`) | Always resolved from `session('kwarran.id_instansi')` | Updates self-assessment fields only (`jum_nilai0`, `val_nilai0`, `url_eviden`, `note_eviden`) for its own council. |
| **Assessor (`asesor`)** | `/desk`, `POST /desk/eviden` | Explicitly validated `kwarran_id` | Reviews all 40 councils and writes verification scores and assessor notes (`jum_nilai1`, `val_nilai1`, `note_asesor`). |
| **Administrator (`admin`)** | `/admin/*`, `/admin/rekapitulasi/data`, `/desk`, `POST /desk/eviden` | Explicitly validated `kwarran_id` | Monitors overall completion, corrects council or assessor entries via modal, views master tables, and exports leaderboard CSV reports. |

Non-admin authenticated requests to `/admin` tabs redirect to `/desk`, while calls to `/admin/rekapitulasi/data` return `401` when unauthenticated and `403` for `kwarran` or `asesor` sessions.

---

## 3. Relational Schema

```text
app_md_instansi ──────┐
app_md_periode  ──────┼─── app_md_penilaian
app_md_bidang   ──────┤           │
app_md_indikator ─────┘           └── app_md_user
```

| Table | Purpose | Primary / Composite Keys |
|---|---|---|
| `app_md_instansi` | Cabang and 40 District Council records, zone code (`id_panduwil`), status (`status_aktif`), and council PIN hash (`st_pswd`) | PK: `id_instansi` |
| `app_md_bidang` | Assessment domain definitions across KEP. KWARNAS 179/2013 (60%) and PETIK PH2530 (40%) | PK: `id_bidang` |
| `app_md_indikator` | 165 active evaluation items, display order, indicator weight, and required physical evidence summary | PK: `id_indikator`<br>FK: `id_bidang` |
| `app_md_periode` | Assessment period records (`th_periode`) | PK: `id_periode` |
| `app_md_penilaian` | Assessment rows containing self-submitted volumes/scores, evidence URLs, notes, and assessor verification scores | PK: `id_penilaian`<br>Unique: `(id_instansi, id_indikator, id_periode)` |
| `app_md_user` | Staff and council user accounts with Bcrypt or legacy password hashes (`pswd`) | PK: `id_user`<br>FK: `id_instansi`, `id_bidang` |
| `app_md_asesor` | Assessor committee profiles and verification focus areas | PK: `id_asesor` |

### Composite Uniqueness

`app_md_penilaian` enforces uniqueness on `(id_instansi, id_indikator, id_periode)` so repeated submissions or concurrent clicks resolve idempotently via upsert without creating duplicate assessment rows.

---

## 4. Credential Security and Password Hashing

- Plaintext passwords are never stored in the database or exposed to client payloads.
- All new passwords and migrated hashes use Bcrypt (`BCRYPT_ROUNDS=12`) via `Hash::make()` and `Hash::check()`.
- Legacy SQL dumps contain 32-character hexadecimal MD5 digests in `app_md_instansi.st_pswd` and `app_md_user.pswd`.
- `AuthenticateSauranAccount` verifies legacy digests with constant-time `hash_equals($stored, md5($plain))`. On the user's first successful login, the legacy digest is re-hashed transparently to Bcrypt in place.

---

## 5. Session, Transport, and Input Controls

1. **Session Fixation and Cookie Hardening**:
   `AuthSessionController::store()` calls `$request->session()->regenerate()` after credential and Captcha verification. Session cookies default to `HttpOnly` and `SameSite=Lax`, and authenticated routes set `Cache-Control: no-cache, private, no-store, must-revalidate` and `Pragma: no-cache`.
2. **Single-Use Captcha**:
   `CaptchaService` generates a 5-character SVG challenge stored in encrypted session state with a 5-minute TTL. `ValidCaptchaRule` consumes and invalidates the phrase immediately upon verification, blocking replay attempts even with valid credentials.
3. **Rate Limiting**:
   `POST /login` enforces `throttle:10,1`, `/captcha/refresh` enforces `throttle:30,1`, and `/admin/rekapitulasi/data` enforces `throttle:60,1`.
4. **URL Scheme Allowlist**:
   `StoreEvidenRequest` allows only `http` and `https` schemes for `val_url` and `file_link`, rejecting `javascript:`, `data:`, `vbscript:`, `ftp:`, and protocol-relative `//host` URLs with HTTP `422`. Client rendering in `sauran-admin.js` also applies `safeUrl()` and CSV formula neutralization (`escapeCsvCell()`).
5. **Anti-IDOR and Role Column Isolation**:
   `kwarran` submissions ignore any client-supplied `kwarran_id` and update only self-assessment columns (`jum_nilai0`, `val_nilai0`, `url_eviden`, `note_eviden`). Verification mode (`asesor` / `akhir`) is denied (`403`) to `kwarran` sessions and updates only verification columns (`jum_nilai1`, `val_nilai1`, `note_asesor`).

---

## 6. Evidence Mutation Flow (`SaveEvidence`)

1. Resolve target `id_instansi`: from session for `kwarran`, or from validated `kwarran_id` for `asesor` and `admin`.
2. Verify that the institution is active (`cat_instansi = 'KWARRAN'`, `status_aktif = 'AKTIF'`, `flag_del = 0`).
3. Fetch the active period (`app_md_periode`) and verify that the requested indicator belongs to the selected domain (`app_md_bidang`).
4. Compute weighted score from indicator weight (`bobot_indikator`) and bounded volume (`0–100`).
5. Execute an idempotent upsert on `app_md_penilaian` inside `DB::transaction(..., attempts: 3)`.
6. Clear `AdminController::LEADERBOARD_CACHE_KEY` so subsequent leaderboard queries reflect the saved change.
