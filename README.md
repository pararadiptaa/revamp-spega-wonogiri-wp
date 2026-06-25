# SMPN 3 Wonogiri — WordPress Theme

A custom WordPress theme for the official website of SMP Negeri 3 Wonogiri. Built with Tailwind CSS, this theme transforms a static HTML frontend into a fully dynamic, secure, and maintainable content management system.

## Theme Architecture

```
smpn3-wonogiri/
├── assets/
│   ├── images/              # School logo and graphics
│   ├── styles/              # variables.css, global.css
│   └── scripts/             # main.js, tailwind-config.js, ppdb.js
├── inc/
│   ├── cpt.php              # Custom Post Type & Taxonomy registrations
│   ├── acf-setup.php        # ACF local field group definitions
│   └── api-ppdb.php         # PPDB REST API endpoint + private CPT
├── header.php               # Global header with glass-header nav
├── footer.php               # Global footer with school contact info
├── front-page.php           # Homepage with hero, visi-misi, news grid
├── home.php                 # Blog index with featured + grid layout
├── single.php               # Single article with related posts
├── page-prestasi.php        # Student achievements (CPT: prestasi)
├── page-guru.php            # Faculty grid (CPT: guru)
├── page-ekskul.php          # Extracurricular cards (CPT: ekstrakurikuler)
├── page-ppdb.php            # PPDB registration form
├── index.php                # Fallback template
├── functions.php            # Theme setup, enqueues, includes
└── style.css                # Theme metadata header
```

## Custom Post Types

| Post Type | Slug | Taxonomy | Purpose |
|-----------|------|----------|---------|
| Prestasi | `prestasi` | `prestasi_category` | Student achievements (Academic, Sports, Arts) |
| Guru | `guru` | `mata_pelajaran` | Faculty and staff directory |
| Ekstrakurikuler | `ekstrakurikuler` | `ekskul_category` | Extracurricular activities |
| PPDB Entry | `ppdb_entry` | — | Private CPT for PPDB form submissions |

All public CPTs support `title`, `editor`, `thumbnail`, and `excerpt`. They are registered with `show_in_rest => true` for API access.

## Advanced Custom Fields (ACF)

Field groups are registered via PHP in `inc/acf-setup.php` using `acf_add_local_field_group()`:

- **Detail Prestasi** — mapped to `prestasi` CPT: `student_name` (text), `year` (number), `achievement_title` (text)
- **Profil Guru** — mapped to `guru` CPT: `subject` (text), `position` (text)
- **Homepage Data** — mapped to `page` post type: `visi` (textarea), `misi` (wysiwyg editor)

## REST API — PPDB Registration

**Endpoint:** `POST /wp-json/ppdb/v1/register`

**Request body:**
```json
{
  "nama_lengkap": "string (min 3 chars)",
  "nisn": "string (10 digits)",
  "asal_sekolah": "string",
  "no_telepon": "string (09-13 digits, starts with 0)",
  "ppdb_nonce": "string (from wp_nonce_field)"
}
```

**Security:**
- Nonce verification (CSRF protection)
- Input sanitization via `sanitize_text_field()`
- Validation: NISN format (10 digits), phone format (09-13 digits), unique NISN check
- Data stored in private `ppdb_entry` CPT (hidden from frontend and REST API index)

**Response:**
- `201` — `{"success": true, "message": "Pendaftaran berhasil!"}`
- `400` — `{"success": false, "message": "Validation error details"}`
- `403` — `{"success": false, "message": "Security check failed"}`
- `409` — `{"success": false, "message": "NISN already registered"}`

## Design System

| Token | Value |
|-------|-------|
| Primary | `#1A13FF` |
| Background | `#F5F5F5` |
| Accent Yellow | `#F6F21D` |
| Card Radius | `48px` |
| Button Radius | `9999px` (pill) |
| Display Font | Plus Jakarta Sans |
| Body Font | Inter |

## Development

The theme uses Tailwind CSS via CDN for runtime compilation. All utility classes from the original static design are preserved.

### Requirements
- WordPress 6.4+
- PHP 8.1+
- ACF Free (v6+)

### Setup
1. Activate the `smpn3-wonogiri` theme in WordPress Admin > Appearance > Themes.
2. Create pages: Beranda (front), Berita (posts), Prestasi, Guru, Ekstrakurikuler, PPDB.
3. Assign page templates where applicable (Prestasi Siswa, Guru & Staf, Ekstrakurikuler, PPDB).
4. Set Reading settings: Front page displays > A static page (Beranda), Posts page (Berita).
5. Create and assign a Primary Menu via Appearance > Menus.
