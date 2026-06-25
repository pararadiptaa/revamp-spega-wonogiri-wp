<!DOCTYPE html>
<html class="scroll-smooth" <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-background text-on-background font-body min-h-screen flex flex-col' ); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
    wp_body_open();
}
?>
<nav class="glass-header fixed top-0 w-full z-50 flex justify-between items-center px-xl py-md max-w-[1440px] mx-auto transition-all duration-300 ease-in-out" id="main-nav">
    <a class="flex items-center" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-smpn3.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="h-12 w-auto">
    </a>
    <div class="hidden md:flex items-center gap-lg">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'flex items-center gap-lg',
                'items_wrap'     => '%3$s',
                'fallback_cb'    => 'smpn3_wonogiri_primary_fallback',
            )
        );
        ?>
    </div>
    <div class="flex items-center gap-md">
        <a class="hidden md:inline-flex bg-primary hover:bg-primary-hover text-on-primary font-button-label text-button-label uppercase tracking-wider px-md py-xs rounded-full transition-colors duration-300 items-center justify-center" href="<?php echo esc_url( home_url( '/ppdb' ) ); ?>"><?php echo esc_html__( 'Daftar Sekarang', 'smpn3-wonogiri' ); ?></a>
        <button class="md:hidden flex items-center justify-center w-12 h-12 rounded-full border border-outline text-primary" id="mobile-menu-toggle">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </div>
</nav>
<div class="hidden md:hidden fixed top-[80px] left-0 right-0 z-40 bg-surface-container-lowest shadow-lg p-xl flex flex-col gap-md" id="mobile-menu">
    <?php
    wp_nav_menu(
        array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'flex flex-col gap-md',
            'items_wrap'     => '%3$s',
            'fallback_cb'    => 'smpn3_wonogiri_primary_fallback',
        )
    );
    ?>
    <a class="bg-primary text-on-primary font-button-label text-button-label uppercase tracking-wider py-sm px-md rounded-full text-center" href="<?php echo esc_url( home_url( '/ppdb' ) ); ?>"><?php echo esc_html__( 'Daftar Sekarang', 'smpn3-wonogiri' ); ?></a>
</div>
<main class="flex-grow">
