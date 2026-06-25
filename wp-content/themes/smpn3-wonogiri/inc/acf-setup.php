<?php
/**
 * Advanced Custom Fields — Local Field Group Registrations
 *
 * @package SMPN3_Wonogiri
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
    return;
}

acf_add_local_field_group(
    array(
        'key'      => 'group_detail_prestasi',
        'title'    => __( 'Detail Prestasi', 'smpn3-wonogiri' ),
        'fields'   => array(
            array(
                'key'   => 'field_student_name',
                'label' => __( 'Nama Siswa', 'smpn3-wonogiri' ),
                'name'  => 'student_name',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_year',
                'label' => __( 'Tahun', 'smpn3-wonogiri' ),
                'name'  => 'year',
                'type'  => 'number',
            ),
            array(
                'key'   => 'field_achievement_title',
                'label' => __( 'Judul Prestasi', 'smpn3-wonogiri' ),
                'name'  => 'achievement_title',
                'type'  => 'text',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'prestasi',
                ),
            ),
        ),
    )
);

acf_add_local_field_group(
    array(
        'key'      => 'group_profil_guru',
        'title'    => __( 'Profil Guru', 'smpn3-wonogiri' ),
        'fields'   => array(
            array(
                'key'   => 'field_subject',
                'label' => __( 'Mata Pelajaran', 'smpn3-wonogiri' ),
                'name'  => 'subject',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_position',
                'label' => __( 'Jabatan', 'smpn3-wonogiri' ),
                'name'  => 'position',
                'type'  => 'text',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'guru',
                ),
            ),
        ),
    )
);

acf_add_local_field_group(
    array(
        'key'      => 'group_homepage_data',
        'title'    => __( 'Homepage Data', 'smpn3-wonogiri' ),
        'fields'   => array(
            array(
                'key'   => 'field_hero_title',
                'label' => __( 'Hero Title', 'smpn3-wonogiri' ),
                'name'  => 'hero_title',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_hero_image',
                'label' => __( 'Hero Image', 'smpn3-wonogiri' ),
                'name'  => 'hero_image',
                'type'  => 'image',
                'return_format' => 'url',
            ),
            array(
                'key'   => 'field_visi',
                'label' => __( 'Visi', 'smpn3-wonogiri' ),
                'name'  => 'visi',
                'type'  => 'textarea',
            ),
            array(
                'key'   => 'field_misi',
                'label' => __( 'Misi', 'smpn3-wonogiri' ),
                'name'  => 'misi',
                'type'  => 'wysiwyg',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'page',
                ),
            ),
        ),
    )
);
