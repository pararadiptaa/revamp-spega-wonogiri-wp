# WordPress Migration Progress Tracker — SMPN 3 Wonogiri

## Phase 0: Infrastructure & WordPress Core Provisioning
- [x] Install LEMP stack (nginx, mariadb, php8.3-fpm & extensions).
- [x] Start & enable all services (nginx, mariadb, php8.3-fpm).
- [x] Setup MariaDB database `smpn3_wonogiri` and `wp_user` with generated credentials.
- [x] Install WP-CLI (v2.12.0).
- [x] Download WordPress 7.0 (id_ID) via `wp core download`.
- [x] Generate `wp-config.php` with credentials + WP_DEBUG=false.
- [x] Create Nginx vhost for `spega-wonogiri.onigirispace.web.id` with PHP-FPM passthrough.
- [x] Install certbot + python3-certbot-nginx; obtain Let's Encrypt SSL certificate.
- [x] Configure Nginx to enforce HTTPS redirect (certbot --redirect).
- [x] Run `wp core install` with HTTPS URL, admin user created (creds saved to /root/.wp-admin-cred).
- [x] Set permalink structure to `/%postname%/` and flush rewrite rules.
- [x] Install & activate ACF Free (v6.8.4) via WP-CLI.
- [x] Scaffold theme directory `smpn3-wonogiri/` with `assets/{images,styles,scripts}` and `inc/`.
- [x] Copy static assets from workspace (logo, CSS, JS) into theme directory.
- [x] Fix ownership: all files under `/var/www/spega-wonogiri` owned by `www-data:www-data`.

## Phase 1: Core Foundation & Asset Pipeline
- [x] Create `.gitignore` in WP root (ignore core, wp-config, uploads; track only theme).
- [x] Initialize `style.css` with valid theme declaration headers (Theme Name, Version, Text Domain, etc.).
- [x] Port static CSS/JS/Image structures over to `/assets/` directory.
- [x] Build robust `functions.php` containing explicit `wp_enqueue_scripts` routines (variables.css → global.css → main.js with proper dependency chaining).
- [x] Bind theme location wrappers via `register_nav_menus()` for header layout (Primary Menu).
- [x] Enable explicit theme capabilities via `add_theme_support()` (post-thumbnails, HTML5, title-tag).
- [x] Remove `@import` from `global.css` — dependencies handled via `wp_enqueue_style` array.
- [x] Create `index.php` fallback template (required for theme activation).
- [x] Activate `smpn3-wonogiri` theme via WP-CLI.
- [x] Verify all 4 assets (style.css, variables.css, global.css, main.js) enqueued on frontend.

## Phase 2: Structural Data Layer (CPT & Taxonomies)
- [x] Build `/inc/cpt.php` to register `prestasi` CPT and `prestasi_category` taxonomy.
- [x] Register `guru` CPT paired with a dedicated `mata_pelajaran` custom taxonomy.
- [x] Register `ekstrakurikuler` CPT bundled with `ekskul_category` custom taxonomy.
- [x] Include `inc/cpt.php` in `functions.php` via `require_once`.
- [x] Add `after_switch_theme` hook to flush rewrite rules (calls both registration functions + `flush_rewrite_rules()`).
- [x] Verify all 3 CPTs and 3 taxonomies registered via WP-CLI.
- [x] Set `show_in_rest => true` on all CPTs and taxonomies.
- [x] Set `supports => [title, editor, thumbnail, excerpt]` on all CPTs.

## Phase 3: Advanced Custom Fields (ACF) Code Registration
- [x] Scaffold `/inc/acf-setup.php` with `acf_add_local_field_group()` wrapped in `function_exists` guard.
- [x] Field group "Detail Prestasi" → `prestasi` CPT with fields: `student_name` (text), `year` (number), `achievement_title` (text).
- [x] Field group "Profil Guru" → `guru` CPT with fields: `subject` (text), `position` (text).
- [x] Field group "Homepage Data" → `page` post type with fields: `visi` (textarea), `misi` (wysiwyg). (No Options Page — ACF Free limitation; no repeater — ACF PRO only.)
- [x] Include `inc/acf-setup.php` in `functions.php` via `require_once`.
- [x] Verify all 3 field groups registered via `acf_get_field_groups()`.

## Phase 4: Structural Layout Decomposition
- [x] Create `header.php` with `<!DOCTYPE html>`, `language_attributes()`, `wp_head()`, `body_class()`.
- [x] Extract glass-header nav with dynamic logo path (`get_template_directory_uri()`).
- [x] Replace static nav links with `wp_nav_menu( 'primary' )` + fallback function `smpn3_wonogiri_primary_fallback()`.
- [x] Preserve `#mobile-menu-toggle`, `#mobile-menu`, and `#main-nav` for JS hooks.
- [x] Create `footer.php` with exact school info (SMP NEGERI 3 WONOGIRI, address, NSPN 20311093, Kepsek, Telepon).
- [x] Include tagline "Beriman, Disiplin, Cerdas" in copyright.
- [x] Include `wp_footer()` before closing `</body>`.
- [x] Enqueue Google Fonts (Plus Jakarta Sans, Inter, Material Symbols) via `wp_enqueue_scripts`.
- [x] Enqueue Tailwind CDN + custom config via `wp_enqueue_scripts`.
- [x] Verify all assets, nav links, and footer content render on frontend.

## Phase 5: Template Integration & WordPress Query Implementations
- [x] Remove Tailwind CDN enqueues from `functions.php` (violated styling immutability — relying on local compiled assets only).
- [x] Convert `index.html` to `front-page.php` with:
  - Hero section (exact Tailwind classes preserved).
  - Visi & Misi section using `get_field('visi')` / `get_field('misi')` with empty-state fallbacks.
  - `WP_Query` fetching 3 most recent posts with `the_permalink()`, `the_post_thumbnail_url()`, `the_title()`, `get_the_excerpt()`.
  - Fallback "Belum ada berita terbaru." when no posts.
  - `wp_reset_postdata()` after custom loop.
  - CTA "Bergabung Bersama Kami" section.
- [x] Create `home.php` (blog index) with:
  - Standard WordPress loop (`have_posts()` / `the_post()`).
  - Featured article layout for the first post (large hero image + overlay card).
  - Remaining posts in 3-column grid cards.
  - `the_posts_pagination()` with Material Symbols chevrons.
  - Fallback "Belum ada berita." when no posts.
- [x] Create `single.php` (article detail) with:
  - Dynamic back link to `page_for_posts`.
  - `the_title()`, `get_the_date()`, `the_post_thumbnail()`, `the_content()`.
  - Tailwind prose classes via `[&>p]:mb-md` selectors.
  - Share section preserved from original HTML.
  - Related articles `WP_Query` (3 posts from same category, excluding current).
  - `wp_reset_postdata()` after related loop.
- [x] Set up static front page (Beranda) + posts page (Berita) via WP reading settings.
- [x] Restore Tailwind CDN enqueues in `functions.php` (styling requires runtime compilation).
- [x] Build `page-prestasi.php` with `WP_Query` (`posts_per_page => -1`), ACF fields (`student_name`, `year`, `achievement_title`), taxonomy `prestasi_category` in chip tags.
- [x] Build `page-guru.php` with `WP_Query` (`posts_per_page => -1`), ACF fields (`subject`, `position`), taxonomy `mata_pelajaran` in chip tags.
- [x] Build `page-ekskul.php` with `WP_Query` (`posts_per_page => -1`), taxonomy `ekskul_category` in overlay badge, excerpt as description.
- [x] Fix CPT slug conflict: changed rewrite slugs to `item-prestasi`, `item-guru`, `item-ekskul` and disabled archives (`has_archive => false`) so page templates take priority.
- [x] Create WordPress pages for Prestasi, Guru, Ekstrakurikuler with template assignments.
- [x] Verify all 3 pages render via `https://spega-wonogiri.onigirispace.web.id/{prestasi,guru,ekstrakurikuler}/`.

## Phase 6: Custom REST API Delivery (PPDB)
- [x] Register private `ppdb_entry` CPT (`public => false`, `show_ui => true`) for storing submissions.
- [x] Construct `/inc/api-ppdb.php` registering the namespace route `POST /wp-json/ppdb/v1/register`.
- [x] Implement nonce verification (CSRF protection) via `wp_verify_nonce()`.
- [x] Sanitize all inputs: `sanitize_text_field()`, `wp_unslash()`.
- [x] Validate: NISN format (10 digits), phone format (09-13 digits), required fields, unique NISN check via `get_posts()`.
- [x] Return proper JSON responses: 201 success, 400 validation, 403 nonce, 409 duplicate.
- [x] Create `page-ppdb.php` with 4-step flow, glass-form, nonce field, and Tailwind classes preserved.
- [x] Create `assets/scripts/ppdb.js` with Fetch API, client-side validation, loading spinner, success/error states.
- [x] Update `functions.php`: require `api-ppdb.php`, enqueue `ppdb.js` only on PPDB page via `is_page_template()`, pass REST URL and nonce via `wp_localize_script()`.
- [x] Create PPDB page in WordPress with template assignment.
- [x] Test REST endpoint: nonce failure returns 403 as expected.
- [x] Rewrite `README.md` as comprehensive WordPress theme documentation.