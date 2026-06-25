<?php
/**
 * Template Name: Prestasi Siswa
 *
 * @package SMPN3_Wonogiri
 */

get_header();
?>

<main class="flex-grow pt-[140px] pb-lg flex flex-col gap-lg">
    <header class="max-w-[1440px] mx-auto px-sm md:px-xl w-full text-center flex flex-col items-center gap-md">
        <div class="inline-flex items-center gap-xs bg-primary-soft text-primary font-tag-label text-tag-label uppercase tracking-wider rounded-full px-sm py-xs mb-sm">
            <span class="material-symbols-outlined text-[16px] fill-icon text-accent-yellow">star</span>
            <?php echo esc_html__( 'Hall of Fame', 'smpn3-wonogiri' ); ?>
        </div>
        <h1 class="font-display-hero-mobile md:font-display-hero text-display-hero-mobile md:text-display-hero text-on-surface">
            <?php echo esc_html__( 'Prestasi Siswa', 'smpn3-wonogiri' ); ?>
        </h1>
        <p class="font-body-lead text-body-lead text-on-surface-variant max-w-2xl mt-md">
            <?php echo esc_html__( 'Merayakan dedikasi, bakat, dan kerja keras siswa-siswi SMPN 3 Wonogiri yang telah mengharumkan nama sekolah di berbagai tingkat kompetisi.', 'smpn3-wonogiri' ); ?>
        </p>
    </header>
    <section class="max-w-[1440px] mx-auto px-sm md:px-xl w-full">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
            <?php
            $prestasi_query = new WP_Query(
                array(
                    'post_type'      => 'prestasi',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish',
                )
            );

            if ( $prestasi_query->have_posts() ) :
                while ( $prestasi_query->have_posts() ) :
                    $prestasi_query->the_post();

                    $student_name      = get_field( 'student_name' );
                    $year              = get_field( 'year' );
                    $achievement_title = get_field( 'achievement_title' );
                    $terms             = get_the_terms( get_the_ID(), 'prestasi_category' );
                    ?>
                    <article class="bg-surface-container-lowest p-[32px] rounded-[48px] border border-outline-variant/20 flex flex-col gap-md relative overflow-hidden group hover:-translate-y-2 hover:shadow-xl hover:shadow-primary/5 transition-all duration-500 ease-out">
                        <div class="flex items-start justify-between mb-sm">
                            <div class="w-[80px] h-[110px] rounded-[40px] overflow-hidden shrink-0 border-4 border-surface-bright shadow-sm">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'medium' ) ); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=400" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </div>
                            <?php if ( $year ) : ?>
                                <div class="bg-primary-soft text-primary font-tag-label text-tag-label rounded-full px-sm py-xs uppercase tracking-wider mt-xs"><?php echo esc_html( $year ); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="flex flex-col gap-xs">
                            <?php
                            if ( $terms && ! is_wp_error( $terms ) ) {
                                echo '<span class="font-tag-label text-tag-label text-outline uppercase tracking-wider">' . esc_html( $terms[0]->name ) . '</span>';
                            }
                            ?>
                            <h3 class="font-heading-card text-heading-card text-on-surface"><?php echo $student_name ? esc_html( $student_name ) : the_title(); ?></h3>
                            <?php if ( $achievement_title ) : ?>
                                <p class="font-body-lead text-body-lead text-primary mt-xs font-semibold"><?php echo esc_html( $achievement_title ); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p class="font-body text-body text-on-surface-variant col-span-3 text-center">' . esc_html__( 'Belum ada data prestasi.', 'smpn3-wonogiri' ) . '</p>';
            endif;
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
