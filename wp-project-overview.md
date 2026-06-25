# Project Overview: SMPN 3 Wonogiri — WordPress Theme Conversion

## 1. Objective
Transform the static HTML/Tailwind/Vanilla JS frontend of the SMPN 3 Wonogiri official school website into a fully dynamic, secure, and high-performance custom WordPress theme. The target theme must empower non-technical school administrators to easily update content (News, Achievements, Faculty, and Extracurriculars) without touching code.

## 2. Design System & Philosophy
The original frontend design language must be preserved with absolute precision:
- **Core Aesthetic**: Modern, organic, and community-first.
- **Typography**: Plus Jakarta Sans for display/headings, Inter for body copy.
- **Shapes & Radii**: Strict enforcement of `48px` border-radius for cards and `9999px` pill-shapes for buttons/badges.
- **Color Palette**: Primary Blue (`#1A13FF`), Main Background Canvas (`#F5F5F5`), Accent Amber (`#D97706`), Accent Yellow (`#F6F21D`), and Pure White (`#FFFFFF`) for containers.

## 3. System Boundaries
- **Strictly No Page Builders**: Do NOT use Elementor, Divi, Gutenberg blocks, or any layout builders. All pages must render purely via modular PHP templates utilizing the existing Tailwind utility classes.
- **Code-Driven Data Architecture**: Custom Post Types (CPTs) and custom taxonomies must be registered via PHP code in `functions.php` or its dedicated inclusions. Do not rely on CPT UI plugins.
- **Plugin Minimalization**: The theme should only rely on Advanced Custom Fields (ACF) PRO for extended dynamic metadata.
- **Styling Immutability**: The existing static CSS tokens and utility frameworks are finalized. Do not rewrite styles; focus entirely on mapping HTML templates to WordPress core mechanics.

## 4. Success Criteria
1. Full abstraction of hardcoded text into dynamic WordPress template functions (e.g., `the_title()`, `the_content()`).
2. Clean separation of school datasets into specialized backend panels via CPTs (Faculty, Student Achievements, and Extracurriculars).
3. A bulletproof, validated custom REST API endpoint handling the PPDB student registration form.