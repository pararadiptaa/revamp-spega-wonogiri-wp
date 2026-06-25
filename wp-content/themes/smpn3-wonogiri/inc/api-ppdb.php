<?php
/**
 * PPDB REST API Endpoint & CPT Registration
 *
 * @package SMPN3_Wonogiri
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register private ppdb_entry CPT for storing submissions.
 */
add_action( 'init', 'smpn3_register_ppdb_cpt' );
function smpn3_register_ppdb_cpt(): void {
    register_post_type(
        'ppdb_entry',
        array(
            'labels'          => array(
                'name'               => _x( 'PPDB Entries', 'post type general name', 'smpn3-wonogiri' ),
                'singular_name'      => _x( 'PPDB Entry', 'post type singular name', 'smpn3-wonogiri' ),
                'add_new'            => __( 'Tambah Entry', 'smpn3-wonogiri' ),
                'add_new_item'       => __( 'Tambah Entry Baru', 'smpn3-wonogiri' ),
                'edit_item'          => __( 'Edit Entry', 'smpn3-wonogiri' ),
                'new_item'           => __( 'Entry Baru', 'smpn3-wonogiri' ),
                'view_item'          => __( 'Lihat Entry', 'smpn3-wonogiri' ),
                'search_items'       => __( 'Cari Entry', 'smpn3-wonogiri' ),
                'not_found'          => __( 'Tidak ada entry ditemukan.', 'smpn3-wonogiri' ),
                'not_found_in_trash' => __( 'Tidak ada entry di tong sampah.', 'smpn3-wonogiri' ),
                'menu_name'          => __( 'PPDB Entries', 'smpn3-wonogiri' ),
            ),
            'public'          => false,
            'show_ui'         => true,
            'show_in_menu'    => true,
            'menu_icon'       => 'dashicons-feedback',
            'supports'        => array( 'title', 'custom-fields' ),
            'show_in_rest'    => false,
            'capability_type' => 'post',
            'map_meta_cap'    => true,
        )
    );
}

/**
 * Register REST API route for PPDB form submission.
 */
add_action( 'rest_api_init', 'smpn3_register_ppdb_route' );
function smpn3_register_ppdb_route(): void {
    register_rest_route(
        'ppdb/v1',
        '/register',
        array(
            'methods'             => 'POST',
            'callback'            => 'smpn3_handle_ppdb_submission',
            'permission_callback' => '__return_true',
        )
    );
}

/**
 * Handle PPDB form submission.
 */
function smpn3_handle_ppdb_submission( WP_REST_Request $request ): WP_REST_Response {
    $params = $request->get_params();

    // 1. Verify nonce.
    if ( ! isset( $params['ppdb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $params['ppdb_nonce'] ) ), 'ppdb_register' ) ) {
        return new WP_REST_Response(
            array(
                'success' => false,
                'message' => esc_html__( 'Security check failed. Please refresh the page and try again.', 'smpn3-wonogiri' ),
            ),
            403
        );
    }

    // 2. Sanitize input.
    $data = array(
        'nama_lengkap'   => isset( $params['nama_lengkap'] ) ? sanitize_text_field( wp_unslash( $params['nama_lengkap'] ) ) : '',
        'nisn'           => isset( $params['nisn'] ) ? sanitize_text_field( wp_unslash( $params['nisn'] ) ) : '',
        'asal_sekolah'   => isset( $params['asal_sekolah'] ) ? sanitize_text_field( wp_unslash( $params['asal_sekolah'] ) ) : '',
        'no_telepon'     => isset( $params['no_telepon'] ) ? sanitize_text_field( wp_unslash( $params['no_telepon'] ) ) : '',
    );

    // 3. Validate required fields.
    $errors = array();

    if ( empty( $data['nama_lengkap'] ) || strlen( $data['nama_lengkap'] ) < 3 ) {
        $errors[] = __( 'Nama lengkap harus diisi minimal 3 karakter.', 'smpn3-wonogiri' );
    }

    if ( empty( $data['nisn'] ) ) {
        $errors[] = __( 'NISN wajib diisi.', 'smpn3-wonogiri' );
    } elseif ( ! preg_match( '/^\d{10}$/', $data['nisn'] ) ) {
        $errors[] = __( 'NISN harus berupa 10 digit angka.', 'smpn3-wonogiri' );
    }

    if ( empty( $data['asal_sekolah'] ) ) {
        $errors[] = __( 'Asal sekolah wajib diisi.', 'smpn3-wonogiri' );
    }

    if ( empty( $data['no_telepon'] ) ) {
        $errors[] = __( 'Nomor HP wajib diisi.', 'smpn3-wonogiri' );
    } elseif ( ! preg_match( '/^0\d{8,12}$/', $data['no_telepon'] ) ) {
        $errors[] = __( 'Nomor HP harus diawali 0 dan terdiri dari 9-13 digit.', 'smpn3-wonogiri' );
    }

    if ( ! empty( $errors ) ) {
        return new WP_REST_Response(
            array(
                'success' => false,
                'message' => implode( ' ', $errors ),
            ),
            400
        );
    }

    // 4. Check unique NISN.
    $existing = get_posts(
        array(
            'post_type'      => 'ppdb_entry',
            'meta_key'       => 'nisn',
            'meta_value'     => $data['nisn'],
            'posts_per_page' => 1,
            'fields'         => 'ids',
        )
    );

    if ( ! empty( $existing ) ) {
        return new WP_REST_Response(
            array(
                'success' => false,
                'message' => __( 'NISN sudah terdaftar. Silakan hubungi panitia PPDB.', 'smpn3-wonogiri' ),
            ),
            409
        );
    }

    // 5. Create ppdb_entry post.
    $post_id = wp_insert_post(
        array(
            'post_title'  => $data['nama_lengkap'] . ' - ' . $data['nisn'],
            'post_type'   => 'ppdb_entry',
            'post_status' => 'publish',
            'meta_input'  => array(
                'nama_lengkap' => $data['nama_lengkap'],
                'nisn'         => $data['nisn'],
                'asal_sekolah' => $data['asal_sekolah'],
                'no_telepon'   => $data['no_telepon'],
            ),
        ),
        true
    );

    if ( is_wp_error( $post_id ) ) {
        return new WP_REST_Response(
            array(
                'success' => false,
                'message' => __( 'Gagal menyimpan data. Silakan coba lagi.', 'smpn3-wonogiri' ),
            ),
            500
        );
    }

    return new WP_REST_Response(
        array(
            'success' => true,
            'message' => __( 'Pendaftaran berhasil! Data Anda akan se diverifikasi oleh tim PPDB.', 'smpn3-wonogiri' ),
        ),
        201
    );
}
