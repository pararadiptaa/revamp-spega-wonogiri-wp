# Architecture Overview — SMPN 3 Wonogiri WordPress Theme

**Version:** 1.0.0  
**Date:** June 2026  
**Prepared for:** Technical Presentation

---

## 1. Traffic Flow & Infrastructure Topology

```
┌──────────┐
│  USER /  │  Step 1: Browser initiates request to
│  BROWSER │  https://spega-wonogiri.onigirispace.web.id
└────┬─────┘
     │
     │  DNS Query: spega-wonogiri.onigirispace.web.id
     ▼
┌──────────┐
│CLOUDFLARE│  Step 2: Cloudflare resolves the domain
│  (DNS    │  to the server's public IP (43.134.15.198).
│  ONLY)   │  Proxy/SSL is OFF — Cloudflare acts strictly
└────┬─────┘  as a DNS provider, no traffic passes through.
     │
     │  A Record: 43.134.15.198
     ▼
┌──────────┐
│  NGINX   │  Step 3: Nginx receives the request on
│  1.24.0  │  port 443 (HTTPS). It terminates the
│          │  Let's Encrypt SSL certificate, decrypts
│  SSL     │  the traffic, and passes the request to
│  TERM.   │  PHP-FPM via FastCGI.
└────┬─────┘
     │
     │  fastcgi_pass unix:/var/run/php/php8.3-fpm.sock
     ▼
┌──────────┐
│ PHP 8.3  │  Step 4: PHP-FPM processes the request
│   FPM    │  through WordPress core. The smpn3-wonogiri
│          │  theme loads, executes template files
│  WORDPRESS│  (front-page.php, single.php, etc.),
│  CORE +   │  evaluates ACF field groups, and
│  THEME    │  constructs the HTML response.
└────┬─────┘
     │
     │  MySQL queries via mysqli
     ▼
┌──────────┐
│ MARIADB  │  Step 5: MariaDB 10.11 executes SQL
│  10.11   │  queries from WordPress: posts, postmeta,
│          │  options, users, CPT entries, taxonomies,
│  smpn3_  │  and ACF field values — all stored in the
│  wonogiri│  `smpn3_wonogiri` database.
└──────────┘
```

### Hop-by-Hop Explanation

**Hop 1 — Client/Browser:** The end-user enters the URL or clicks a link. The browser initiates an HTTPS connection to `spega-wonogiri.onigirispace.web.id`.

**Hop 2 — Cloudflare (DNS Only):** Cloudflare acts strictly as an authoritative DNS provider. It resolves the domain's A record to the server's public IP (`43.134.15.198`). The orange cloud (proxy) is disabled — no traffic passes through Cloudflare's reverse proxy or CDN. This keeps the origin server directly reachable and avoids SSL certificate conflicts.

**Hop 3 — Nginx (SSL Termination):** Nginx receives the HTTPS request on port 443. It terminates the Let's Encrypt SSL/TLS certificate, decrypting the traffic. Nginx then applies its virtual host rules: permalink rewrite (`try_files $uri $uri/ /index.php?$args`), static file serving, and PHP request forwarding. HTTP traffic on port 80 is permanently redirected to HTTPS via a 301 redirect (configured by Certbot's `--redirect` flag).

**Hop 4 — PHP-FPM (Application Layer):** The FastCGI process manager (`php8.3-fpm`) receives the request via a Unix socket. WordPress core loads, bootstraps the `smpn3-wonogiri` theme, and executes the appropriate template file based on the WordPress template hierarchy. PHP processes custom post type queries, ACF field lookups, and renders the final HTML with all Tailwind utility classes preserved.

**Hop 5 — MariaDB (Database Layer):** WordPress issues SQL queries via `mysqli` to the MariaDB engine. The `smpn3_wonogiri` database stores all persistent data: posts, pages, CPT entries (`prestasi`, `guru`, `ekstrakurikuler`, `ppdb_entry`), postmeta (including ACF field values), taxonomies, users, options, and rewrite rules.

---

## 2. Infrastructure & Web Server

| Component | Specification |
|-----------|---------------|
| **OS** | Ubuntu 24.04.4 LTS (Noble Numbat) |
| **Web Server** | Nginx 1.24.0 |
| **PHP** | 8.3.6 (FPM) |
| **Database** | MariaDB 10.11.14 |
| **SSL** | Let's Encrypt (auto-renew via Certbot) |
| **Domain** | `spega-wonogiri.onigirispace.web.id` |
| **DNS** | Cloudflare (proxy/SSL off — DNS only) |

### Provisioning Flow

```
User Request → Cloudflare DNS → Nginx (port 443) → SSL Termination → PHP-FPM Socket → WordPress → MariaDB
```

- Nginx configured with `try_files $uri $uri/ /index.php?$args` for WordPress permalink support.
- PHP-FPM listens on `unix:/var/run/php/php8.3-fpm.sock`.
- HTTP (port 80) automatically redirects to HTTPS via Certbot's `--redirect` flag.
- All files under `/var/www/spega-wonogiri` owned by `www-data:www-data` for secure web server access.
- Credential files (`wp-config.php`, `.wp-db-cred`, `.wp-admin-cred`) stored outside the web-accessible directory tree or explicitly gitignored.

### Git Repository

- **Remote:** `git@github.com:pararadiptaa/revamp-spega-wonogiri-wp.git`
- **Branch:** `main`
- **`.gitignore` strategy:** Ignores all WordPress core files, `wp-config.php`, `wp-content/uploads/`, credential files, and system artifacts. Only tracks `wp-content/themes/smpn3-wonogiri/` and workspace documentation (`.md` files).

---

## 3. Backend & CMS Architecture

### WordPress Core

- **Version:** 7.0 (id_ID locale)
- **Installation:** Via WP-CLI 2.12.0
- **Permalink Structure:** `/%postname%/`
- **Front Page:** Static page "Beranda" (ID 5)
- **Posts Page:** "Berita" (ID 6)

### Theme Structure

```
smpn3-wonogiri/
├── assets/              # Static assets (images, CSS, JS)
├── inc/                 # Modular PHP back-end logic
│   ├── cpt.php          # CPT & taxonomy registrations
│   ├── acf-setup.php    # ACF local field groups (PHP)
│   └── api-ppdb.php     # REST API endpoint + private CPT
├── header.php           # Global header (glass-header nav)
├── footer.php           # Global footer (school contact info)
├── front-page.php       # Homepage template
├── home.php             # Blog index template
├── single.php           # Single post template
├── page-prestasi.php    # Achievements page template
├── page-guru.php        # Faculty page template
├── page-ekskul.php      # Extracurriculars page template
├── page-ppdb.php        # PPDB registration page template
├── index.php            # Fallback template
├── functions.php        # Theme setup, enqueues, includes
└── style.css            # Theme metadata header
```

### Custom Post Types (Data Isolation)

| CPT | Slug | Taxonomy | Purpose | REST API |
|-----|------|----------|---------|----------|
| Prestasi | `prestasi` | `prestasi_category` | Student achievements | ✅ |
| Guru | `guru` | `mata_pelajaran` | Faculty directory | ✅ |
| Ekstrakurikuler | `ekstrakurikuler` | `ekskul_category` | Extracurricular activities | ✅ |
| PPDB Entry | `ppdb_entry` | — | Form submissions (private) | ❌ |

All public CPTs support `title`, `editor`, `thumbnail`, and `excerpt`. Rewrite slugs use `item-` prefix (e.g., `item-prestasi`) with `has_archive => false` to prevent slug conflicts with page templates.

### Advanced Custom Fields (ACF Free)

Field groups registered natively via PHP in `inc/acf-setup.php` using `acf_add_local_field_group()`:

| Field Group | Location | Fields |
|-------------|----------|--------|
| Detail Prestasi | `prestasi` CPT | `student_name` (text), `year` (number), `achievement_title` (text) |
| Profil Guru | `guru` CPT | `subject` (text), `position` (text) |
| Homepage Data | `page` post type | `visi` (textarea), `misi` (wysiwyg) |

**Constraint:** ACF Free does not support `acf_add_options_page()` or repeater fields. The `misi` field uses a WYSIWYG editor as a workaround for bullet-point formatting.

---

## 4. Frontend & UI Layer

### Styling Methodology

The theme uses **Tailwind CSS via CDN** for runtime compilation. The original static frontend relied on the Tailwind CDN playground script (`cdn.tailwindcss.com`) to parse utility classes at runtime — this dependency is preserved in the WordPress theme.

### Asset Enqueueing Pipeline

```
wp_enqueue_scripts (priority order):
  1. smpn3-wonogiri-variables    → assets/styles/variables.css (design tokens)
  2. smpn3-wonogiri-global       → assets/styles/global.css (glass effects, chips)
  3. smpn3-wonogiri-fonts        → Google Fonts (Plus Jakarta Sans, Inter)
  4. smpn3-wonogiri-icons        → Material Symbols Outlined
  5. smpn3-wonogiri-tailwind-cdn → CDN Tailwind (forms + container-queries)
  6. smpn3-wonogiri-tailwind-config → assets/scripts/tailwind-config.js (custom theme)
  7. smpn3-wonogiri-main         → assets/scripts/main.js (nav scroll, mobile toggle)
  8. smpn3-wonogiri-ppdb         → assets/scripts/ppdb.js (conditional: PPDB page only)
```

### Styling Immutability

All Tailwind utility classes from the original static HTML are preserved exactly. No CSS was rewritten — the focus was entirely on mapping HTML templates to WordPress template hierarchy and dynamic data functions.

### Design Tokens

| Token | Value |
|-------|-------|
| Primary | `#1A13FF` |
| Background | `#F5F5F5` |
| Accent Yellow | `#F6F21D` |
| Card Radius | `48px` |
| Button Radius | `9999px` (pill) |
| Display Font | Plus Jakarta Sans (700/800) |
| Body Font | Inter (400/600) |

---

## 5. API & Data Security

### Custom REST API Endpoint

**Route:** `POST /wp-json/ppdb/v1/register`  
**Purpose:** Accept PPDB registration form submissions from the public-facing website.

### Three-Layer Security Model

```
User Input → [1. NONCE VERIFICATION] → [2. SANITIZATION] → [3. VALIDATION] → Storage
```

#### Layer 1: CSRF Protection (Nonce)

- Form generates nonce via `wp_nonce_field('ppdb_register', 'ppdb_nonce')`.
- Server verifies via `wp_verify_nonce()` before any processing.
- JavaScript passes the nonce value from the hidden field to the REST endpoint.

#### Layer 2: Input Sanitization

| Field | Sanitization Function |
|-------|----------------------|
| `nama_lengkap` | `sanitize_text_field()` + `wp_unslash()` |
| `nisn` | `sanitize_text_field()` + `wp_unslash()` |
| `asal_sekolah` | `sanitize_text_field()` + `wp_unslash()` |
| `no_telepon` | `sanitize_text_field()` + `wp_unslash()` |

#### Layer 3: Server-Side Validation

| Check | Rule | Response |
|-------|------|----------|
| Required fields | Non-empty, min 3 chars for name | 400 Bad Request |
| NISN format | Exactly 10 digits (`/^\d{10}$/`) | 400 Bad Request |
| Phone format | Starts with 0, 9-13 digits (`/^0\d{8,12}$/`) | 400 Bad Request |
| Unique NISN | No existing `ppdb_entry` with same NISN | 409 Conflict |
| Nonce validity | `wp_verify_nonce()` | 403 Forbidden |

### Data Storage

Submissions are stored in a **private Custom Post Type** `ppdb_entry`:
- `public => false` — hidden from frontend and REST API index.
- `show_ui => true` — accessible only in WordPress admin dashboard.
- Data stored as post meta fields (`nama_lengkap`, `nisn`, `asal_sekolah`, `no_telepon`).

### Client-Side Security (JavaScript)

- `assets/scripts/ppdb.js` performs client-side validation before submission (mirrors server rules).
- Loading spinner disables the submit button during API calls to prevent duplicate submissions.
- Success/error messages displayed inline without page reload.
- Script only enqueued on the PPDB page via `is_page_template('page-ppdb.php')` conditional.

---

## Summary

```
┌──────────┐     ┌──────────┐     ┌──────────┐     ┌──────────┐     ┌──────────┐
│  USER /  │ ──▶ │CLOUDFLARE│ ──▶ │  NGINX  │ ──▶ │ PHP 8.3 │ ──▶ │ MARIADB │
│  BROWSER │     │  (DNS)   │     │ + SSL   │     │   FPM   │     │  10.11  │
└──────────┘     └──────────┘     └──────────┘     └──────────┘     └──────────┘
                                                                    smpn3_wonogiri
                                                                       database
```
