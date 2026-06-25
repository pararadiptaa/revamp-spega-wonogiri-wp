<?php
/**
 * Custom Post Types & Taxonomies Registration
 *
 * @package SMPN3_Wonogiri
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register all Custom Post Types.
 */
add_action( 'init', 'smpn3_register_post_types' );
function smpn3_register_post_types(): void {
    $post_types = array(
        'prestasi'        => array(
            'labels'          => array(
                'name'               => _x( 'Prestasi', 'post type general name', 'smpn3-wonogiri' ),
                'singular_name'      => _x( 'Prestasi', 'post type singular name', 'smpn3-wonogiri' ),
                'add_new'            => __( 'Tambah Prestasi', 'smpn3-wonogiri' ),
                'add_new_item'       => __( 'Tambah Prestasi Baru', 'smpn3-wonogiri' ),
                'edit_item'          => __( 'Edit Prestasi', 'smpn3-wonogiri' ),
                'new_item'           => __( 'Prestasi Baru', 'smpn3-wonogiri' ),
                'view_item'          => __( 'Lihat Prestasi', 'smpn3-wonogiri' ),
                'search_items'       => __( 'Cari Prestasi', 'smpn3-wonogiri' ),
                'not_found'          => __( 'Tidak ada prestasi ditemukan.', 'smpn3-wonogiri' ),
                'not_found_in_trash' => __( 'Tidak ada prestasi di tong sampah.', 'smpn3-wonogiri' ),
                'menu_name'          => __( 'Prestasi', 'smpn3-wonogiri' ),
            ),
            'public'          => true,
            'menu_icon'       => 'dashicons-awards',
            'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'show_in_rest'    => true,
            'rewrite'         => array( 'slug' => 'item-prestasi' ),
            'has_archive'     => false,
        ),
        'guru'            => array(
            'labels'          => array(
                'name'               => _x( 'Guru & Staf', 'post type general name', 'smpn3-wonogiri' ),
                'singular_name'      => _x( 'Guru', 'post type singular name', 'smpn3-wonogiri' ),
                'add_new'            => __( 'Tambah Guru', 'smpn3-wonogiri' ),
                'add_new_item'       => __( 'Tambah Guru Baru', 'smpn3-wonogiri' ),
                'edit_item'          => __( 'Edit Guru', 'smpn3-wonogiri' ),
                'new_item'           => __( 'Guru Baru', 'smpn3-wonogiri' ),
                'view_item'          => __( 'Lihat Guru', 'smpn3-wonogiri' ),
                'search_items'       => __( 'Cari Guru', 'smpn3-wonogiri' ),
                'not_found'          => __( 'Tidak ada guru ditemukan.', 'smpn3-wonogiri' ),
                'not_found_in_trash' => __( 'Tidak ada guru di tong sampah.', 'smpn3-wonogiri' ),
                'menu_name'          => __( 'Guru & Staf', 'smpn3-wonogiri' ),
            ),
            'public'          => true,
            'menu_icon'       => 'dashicons-groups',
            'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'show_in_rest'    => true,
            'rewrite'         => array( 'slug' => 'item-guru' ),
            'has_archive'     => false,
        ),
        'ekstrakurikuler' => array(
            'labels'          => array(
                'name'               => _x( 'Ekstrakurikuler', 'post type general name', 'smpn3-wonogiri' ),
                'singular_name'      => _x( 'Ekstrakurikuler', 'post type singular name', 'smpn3-wonogiri' ),
                'add_new'            => __( 'Tambah Ekskul', 'smpn3-wonogiri' ),
                'add_new_item'       => __( 'Tambah Ekskul Baru', 'smpn3-wonogiri' ),
                'edit_item'          => __( 'Edit Ekskul', 'smpn3-wonogiri' ),
                'new_item'           => __( 'Ekskul Baru', 'smpn3-wonogiri' ),
                'view_item'          => __( 'Lihat Ekskul', 'smpn3-wonogiri' ),
                'search_items'       => __( 'Cari Ekskul', 'smpn3-wonogiri' ),
                'not_found'          => __( 'Tidak ada ekskul ditemukan.', 'smpn3-wonogiri' ),
                'not_found_in_trash' => __( 'Tidak ada ekskul di tong sampah.', 'smpn3-wonogiri' ),
                'menu_name'          => __( 'Ekstrakurikuler', 'smpn3-wonogiri' ),
            ),
            'public'          => true,
            'menu_icon'       => 'dashicons-universal-access-alt',
            'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'show_in_rest'    => true,
            'rewrite'         => array( 'slug' => 'item-ekskul' ),
            'has_archive'     => false,
        ),
    );

    foreach ( $post_types as $slug => $args ) {
        register_post_type( $slug, $args );
    }
}

/**
 * Register all Custom Taxonomies.
 */
add_action( 'init', 'smpn3_register_taxonomies' );
function smpn3_register_taxonomies(): void {
    $taxonomies = array(
        'prestasi_category' => array(
            'object_type' => 'prestasi',
            'args'        => array(
                'labels'            => array(
                    'name'              => _x( 'Kategori Prestasi', 'taxonomy general name', 'smpn3-wonogiri' ),
                    'singular_name'     => _x( 'Kategori Prestasi', 'taxonomy singular name', 'smpn3-wonogiri' ),
                    'search_items'      => __( 'Cari Kategori', 'smpn3-wonogiri' ),
                    'all_items'         => __( 'Semua Kategori', 'smpn3-wonogiri' ),
                    'parent_item'       => __( 'Kategori Induk', 'smpn3-wonogiri' ),
                    'parent_item_colon' => __( 'Kategori Induk:', 'smpn3-wonogiri' ),
                    'edit_item'         => __( 'Edit Kategori', 'smpn3-wonogiri' ),
                    'update_item'       => __( 'Perbarui Kategori', 'smpn3-wonogiri' ),
                    'add_new_item'      => __( 'Tambah Kategori Baru', 'smpn3-wonogiri' ),
                    'new_item_name'     => __( 'Nama Kategori Baru', 'smpn3-wonogiri' ),
                    'menu_name'         => __( 'Kategori', 'smpn3-wonogiri' ),
                ),
                'hierarchical'      => true,
                'public'            => true,
                'show_in_rest'      => true,
                'rewrite'           => array( 'slug' => 'kategori-prestasi' ),
            ),
        ),
        'mata_pelajaran'    => array(
            'object_type' => 'guru',
            'args'        => array(
                'labels'            => array(
                    'name'              => _x( 'Mata Pelajaran', 'taxonomy general name', 'smpn3-wonogiri' ),
                    'singular_name'     => _x( 'Mata Pelajaran', 'taxonomy singular name', 'smpn3-wonogiri' ),
                    'search_items'      => __( 'Cari Mapel', 'smpn3-wonogiri' ),
                    'all_items'         => __( 'Semua Mapel', 'smpn3-wonogiri' ),
                    'parent_item'       => __( 'Mapel Induk', 'smpn3-wonogiri' ),
                    'parent_item_colon' => __( 'Mapel Induk:', 'smpn3-wonogiri' ),
                    'edit_item'         => __( 'Edit Mapel', 'smpn3-wonogiri' ),
                    'update_item'       => __( 'Perbarui Mapel', 'smpn3-wonogiri' ),
                    'add_new_item'      => __( 'Tambah Mapel Baru', 'smpn3-wonogiri' ),
                    'new_item_name'     => __( 'Nama Mapel Baru', 'smpn3-wonogiri' ),
                    'menu_name'         => __( 'Mata Pelajaran', 'smpn3-wonogiri' ),
                ),
                'hierarchical'      => true,
                'public'            => true,
                'show_in_rest'      => true,
                'rewrite'           => array( 'slug' => 'mata-pelajaran' ),
            ),
        ),
        'ekskul_category'   => array(
            'object_type' => 'ekstrakurikuler',
            'args'        => array(
                'labels'            => array(
                    'name'              => _x( 'Kategori Ekskul', 'taxonomy general name', 'smpn3-wonogiri' ),
                    'singular_name'     => _x( 'Kategori Ekskul', 'taxonomy singular name', 'smpn3-wonogiri' ),
                    'search_items'      => __( 'Cari Kategori', 'smpn3-wonogiri' ),
                    'all_items'         => __( 'Semua Kategori', 'smpn3-wonogiri' ),
                    'parent_item'       => __( 'Kategori Induk', 'smpn3-wonogiri' ),
                    'parent_item_colon' => __( 'Kategori Induk:', 'smpn3-wonogiri' ),
                    'edit_item'         => __( 'Edit Kategori', 'smpn3-wonogiri' ),
                    'update_item'       => __( 'Perbarui Kategori', 'smpn3-wonogiri' ),
                    'add_new_item'      => __( 'Tambah Kategori Baru', 'smpn3-wonogiri' ),
                    'new_item_name'     => __( 'Nama Kategori Baru', 'smpn3-wonogiri' ),
                    'menu_name'         => __( 'Kategori', 'smpn3-wonogiri' ),
                ),
                'hierarchical'      => true,
                'public'            => true,
                'show_in_rest'      => true,
                'rewrite'           => array( 'slug' => 'kategori-ekskul' ),
            ),
        ),
    );

    foreach ( $taxonomies as $slug => $tax ) {
        register_taxonomy( $slug, $tax['object_type'], $tax['args'] );
    }
}
