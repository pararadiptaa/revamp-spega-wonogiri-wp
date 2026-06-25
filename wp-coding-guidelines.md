# WordPress Coding & Security Guidelines

## 1. Directory Architecture
The theme folder must comply with the standard modular WordPress structure:

smpn3-wonogiri/
├── assets/                # Migrated from frontend /public and /src assets
│   ├── images/            # School logos and graphics
│   ├── styles/            # variables.css, global.css (Tailwind build)
│   └── scripts/           # main.js, tailwind-config.js
├── inc/                   # Modular PHP back-end logic
│   ├── cpt.php            # CPT & Taxonomy registrations
│   ├── acf-setup.php      # ACF fields configuration via PHP
│   └── api-ppdb.php       # REST API endpoints for PPDB form
├── header.php             # Global HTML head, nav menu, and glass-header
├── footer.php             # Global school info, credits, and wp_footer
├── front-page.php         # Homepage layout (index.html mapping)
├── archive-berita.php     # News grid view (berita.html mapping)
├── single.php             # Detailed news template (artikel.html mapping)
├── page-prestasi.php      # Student achievements layout
├── page-guru.php          # Faculty grid layout
├── page-ekskul.php        # Extracurricular cards layout
├── page-ppdb.php          # PPDB registration flow and form template
└── style.css              # Required WordPress theme metadata stylesheet


## 2. Enqueueing Standards
- All stylesheets and scripts must be loaded dynamically within `functions.php` using `wp_enqueue_style()` and `wp_enqueue_script()`.
- Never hardcode script or style tags directly into `header.php` or `footer.php`. Always hook into `wp_enqueue_scripts`.

## 3. Querying & Loop Mechanics
- Use `WP_Query` instances for specialized loops (CPT grids for Teachers, Achievements, and Extracurriculars).
- Always invoke `wp_reset_postdata()` immediately following custom loop executions.
- Direct database mutations via `$wpdb` are strictly forbidden; utilize WordPress core APIs and standard abstractions.

## 4. Security, Sanitization & Escaping
- **Output Escaping**: Every dynamic variable injected into the HTML markup must be escaped properly according to its context:
  - Text nodes: `esc_html()`
  - HTML attributes: `esc_attr()`
  - URLs: `esc_url()`
- **Input Sanitization**: All inbound form submissions and API payload variables must undergo strict backend sanitization (e.g., `sanitize_text_field()`, `absint()`).
- **CSRF Protection**: Form rendering and API consumers must implement WordPress Nonce verification.