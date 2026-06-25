<?php
/**
 * Fallback template — redirects to front-page if it exists.
 *
 * @package SMPN3_Wonogiri
 */

get_header();

if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
        the_content();
    endwhile;
endif;

get_footer();
