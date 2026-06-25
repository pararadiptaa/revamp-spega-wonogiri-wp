<?php
/**
 * SMPN 3 Wonogiri Theme Functions
 *
 * @package SMPN3_Wonogiri
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SMPN3_THEME_VERSION', '1.0.0' );
define( 'SMPN3_THEME_DIR', get_template_directory() );
define( 'SMPN3_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup: supports, menus, and core features.
 */
add_action( 'after_setup_theme', 'smpn3_wonogiri_setup' );
function smpn3_wonogiri_setup(): void {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    register_nav_menus(
        array(
            'primary' => esc_html__( 'Primary Menu', 'smpn3-wonogiri' ),
        )
    );
}

/**
 * Load modular includes.
 */
require_once SMPN3_THEME_DIR . '/inc/cpt.php';
require_once SMPN3_THEME_DIR . '/inc/acf-setup.php';

/**
 * Flush rewrite rules on theme activation to prevent 404s on CPT URLs.
 */
add_action( 'after_switch_theme', 'smpn3_flush_rewrite_rules' );
function smpn3_flush_rewrite_rules(): void {
    smpn3_register_post_types();
    smpn3_register_taxonomies();
    flush_rewrite_rules();
}

/**
 * Enqueue styles and scripts.
 */
add_action( 'wp_enqueue_scripts', 'smpn3_wonogiri_assets' );
function smpn3_wonogiri_assets(): void {
    wp_enqueue_style(
        'smpn3-wonogiri-variables',
        SMPN3_THEME_URI . '/assets/styles/variables.css',
        array(),
        SMPN3_THEME_VERSION
    );

    wp_enqueue_style(
        'smpn3-wonogiri-global',
        SMPN3_THEME_URI . '/assets/styles/global.css',
        array( 'smpn3-wonogiri-variables' ),
        SMPN3_THEME_VERSION
    );

    wp_enqueue_script(
        'smpn3-wonogiri-main',
        SMPN3_THEME_URI . '/assets/scripts/main.js',
        array(),
        SMPN3_THEME_VERSION,
        true
    );
}

/**
 * Enqueue Google Fonts and Material Symbols.
 */
add_action( 'wp_enqueue_scripts', 'smpn3_wonogiri_fonts' );
function smpn3_wonogiri_fonts(): void {
    wp_enqueue_style(
        'smpn3-wonogiri-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=Inter:wght@400;600&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'smpn3-wonogiri-icons',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
        array(),
        null
    );
}


/**
 * Fallback menu when no menu is assigned to the primary location.
 */
function smpn3_wonogiri_primary_fallback(): void {
    $pages = array(
        home_url( '/' )              => __( 'Beranda', 'smpn3-wonogiri' ),
        home_url( '/berita' )        => __( 'Berita', 'smpn3-wonogiri' ),
        home_url( '/prestasi' )      => __( 'Prestasi', 'smpn3-wonogiri' ),
        home_url( '/guru' )          => __( 'Guru', 'smpn3-wonogiri' ),
        home_url( '/ekstrakurikuler' ) => __( 'Ekstrakurikuler', 'smpn3-wonogiri' ),
    );
    foreach ( $pages as $url => $label ) {
        echo '<a class="font-button-label text-button-label uppercase tracking-wider text-on-surface py-sm" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
    }
}

/**
 * Enqueue Tailwind CSS CDN and custom config.
 */
add_action( 'wp_enqueue_scripts', 'smpn3_wonogiri_tailwind' );
function smpn3_wonogiri_tailwind(): void {
    wp_enqueue_script(
        'smpn3-wonogiri-tailwind-cdn',
        'https://cdn.tailwindcss.com?plugins=forms,container-queries',
        array(),
        null,
        false
    );

    wp_enqueue_script(
        'smpn3-wonogiri-tailwind-config',
        SMPN3_THEME_URI . '/assets/scripts/tailwind-config.js',
        array( 'smpn3-wonogiri-tailwind-cdn' ),
        SMPN3_THEME_VERSION,
        false
    );
}

/**
 * Load PPDB API module.
 */
require_once SMPN3_THEME_DIR . '/inc/api-ppdb.php';

/**
 * Enqueue PPDB script only on the PPDB page.
 */
add_action( 'wp_enqueue_scripts', 'smpn3_wonogiri_ppdb_assets' );
function smpn3_wonogiri_ppdb_assets(): void {
    if ( ! is_page_template( 'page-ppdb.php' ) ) {
        return;
    }

    wp_enqueue_script(
        'smpn3-wonogiri-ppdb',
        SMPN3_THEME_URI . '/assets/scripts/ppdb.js',
        array(),
        SMPN3_THEME_VERSION,
        true
    );

    wp_localize_script(
        'smpn3-wonogiri-ppdb',
        'PPDB',
        array(
            'ajaxUrl'     => rest_url( 'ppdb/v1/register' ),
            'wpRestNonce' => wp_create_nonce( 'wp_rest' ),
        )
    );
}
