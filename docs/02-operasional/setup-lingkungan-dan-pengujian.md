# Environment Setup, Caching, and Testing

Operational guide covering local environment configuration, database seeding behavior, cache management, automated PHPUnit testing, and security verification.

---

## 1. System Requirements

- **PHP**: 8.3 or newer with `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `bcmath`, and `curl` extensions
- **Composer**: 2.6+
- **Node.js & npm**: Node.js 20 LTS+ for Vite and Tailwind CSS v4 builds
- **Runtime Database**: MySQL 8.0+ or MariaDB 10.5+
- **Test Database**: SQLite in-memory (configured automatically in `phpunit.xml`)

---

## 2. Local Environment Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```

Serve locally with:

```bash
php artisan serve
```

When developing frontend templates or Alpine modules, keep `npm run dev` running or rebuild with `npm run build` after switching Git branches so `public/build/` reflects the active branch.

---

## 3. Database Configuration (`.env`)

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sauran
DB_USERNAME=root
DB_PASSWORD=
```

---

## 4. Seeder Safety and Development Credentials

`SauranDatabaseSeeder` is non-destructive toward pre-existing passwords:

- **With an Official SQL Dump**: Do not run `db:seed`. If triggered accidentally, existing institution and user password hashes are preserved. To activate local test credentials only for `Kwarran Babakan Madang`, `asesor_tergiat`, and `superadmin` without modifying the other 39 councils, run:
  ```bash
  php artisan sauran:dev-account
  ```
- **With an Empty Database**: Run `php artisan migrate --seed` to populate domains, 165 indicators, 40 District Councils, and local development credentials.

| Role | Selector / Panel | Account | Password / PIN |
|---|---|---|---|
| **District Council** | Zone I (Cibinong Raya) | `Kwarran Babakan Madang` | `123456` |
| **Assessor Team** | Assessor tab | `asesor_tergiat` | `asesor2026` |
| **Administrator** | Staff / Admin login | `superadmin` | `admin2026` |

---

## 5. Cache Behavior

- **Public Landing Metadata**: `SauranData` caches `sauran.landing_period`, `sauran.landing_categories`, `sauran.landing_indicators`, and `sauran.landing_kwarrans` for 15 minutes.
- **Admin Leaderboard Feed**: `AdminController` caches the computed 40-council leaderboard under `sauran:admin:leaderboard` (`15` seconds TTL) to prevent repeated heavy aggregations during live tab polling.
- **Automatic Cache Invalidation**: `SaveEvidence` calls `Cache::forget(AdminController::LEADERBOARD_CACHE_KEY)` after committing any assessment write so the Rekapitulasi tab and JSON feed immediately serve updated scores.
- **Manual Flush**:
  ```bash
  php artisan cache:clear
  ```

---

## 6. Automated Test Suite

`phpunit.xml` forces SQLite in-memory isolation so test execution never modifies local MySQL data:

```xml
<env name="DB_CONNECTION" value="sqlite" force="true"/>
<env name="DB_DATABASE" value=":memory:" force="true"/>
```

Every feature test uses `RefreshDatabase` to wrap test cases in isolated transactions.

```bash
# Run full suite (135 PHPUnit tests, 1,539 assertions)
php artisan test --compact

# Verify test order independence
php artisan test --compact --order-by=random

# Run a targeted security or feature suite
php artisan test --compact --filter=AdminSecurityAndPentestTest
```

---

## 7. Security Audit and Verification Checklist

Run the following verification checks before committing or merging:

```bash
# 1. Format modified PHP files to project style rules
vendor/bin/pint --dirty --format agent

# 2. Check PHP dependencies for security advisories
composer audit --no-interaction

# 3. Check production Node dependencies for vulnerabilities
npm audit --omit=dev

# 4. Run full test suite in random order
php artisan test --compact --order-by=random

# 5. Build production frontend assets
npm run build
```

Note on automated DAST scanners: static security scanners (`nuclei`, `trivy`, `schemathesis`) are not bundled in this repository; runtime HTTP checks for security headers, nonce CSP, CSRF rejection, BOLA/BFLA, URL validation, and rate limiting are enforced through the PHPUnit security suites (`AdminSecurityAndPentestTest`, `DeskSecurityBoundaryTest`, `FullSystemUatAndPentestTest`) and can be exercised against a local server instance.
