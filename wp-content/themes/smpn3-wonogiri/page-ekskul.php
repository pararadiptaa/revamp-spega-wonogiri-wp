<?php
/**
 * Template Name: Ekstrakurikuler
 *
 * @package SMPN3_Wonogiri
 */

get_header();
?>

<main class="flex-grow">
    <header class="pt-[140px] pb-lg px-xl max-w-[1440px] mx-auto text-center flex flex-col items-center">
        <span class="bg-primary-soft text-primary font-tag-label text-tag-label uppercase py-xs px-sm rounded-full mb-md inline-block"><?php echo esc_html__( 'Pengalaman Siswa', 'smpn3-wonogiri' ); ?></span>
        <h1 class="font-display-hero-mobile md:font-display-hero text-display-hero-mobile md:text-display-hero text-on-surface mb-lg max-w-4xl mx-auto">
            <?php echo esc_html__( 'Temukan', 'smpn3-wonogiri' ); ?> <br><span class="text-primary"><?php echo esc_html__( 'Passionmu', 'smpn3-wonogiri' ); ?></span>
        </h1>
        <p class="font-body-lead text-body-lead text-on-surface-variant max-w-2xl mx-auto">
            <?php echo esc_html__( 'Di luar kelas, berbagai kegiatan ekstrakurikuler menawarkan ruang untuk berinovasi, berekspresi, dan membangun koneksi. Temukan tempatmu.', 'smpn3-wonogiri' ); ?>
        </p>
    </header>
    <section class="px-xl pb-lg max-w-[1440px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-lg">
            <?php
            $ekskul_query = new WP_Query(
                array(
                    'post_type'      => 'ekstrakurikuler',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish',
                )
            );

            if ( $ekskul_query->have_posts() ) :
                while ( $ekskul_query->have_posts() ) :
                    $ekskul_query->the_post();

                    $terms = get_the_terms( get_the_ID(), 'ekskul_category' );
                    ?>
                    <article class="bg-surface-container-lowest rounded-[48px] p-[40px] border border-surface-container-high hover:shadow-xl transition-all duration-500 group flex flex-col gap-lg">
                        <div class="w-full h-[320px] rounded-[48px] overflow-hidden relative">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php else : ?>
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=800" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                            <?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
                                <div class="absolute top-md left-md bg-glass-overlay backdrop-blur-md rounded-full py-xs px-sm border border-canvas-white/20">
                                    <span class="font-tag-label text-tag-label text-on-surface uppercase"><?php echo esc_html( $terms[0]->name ); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex justify-between items-end">
                            <div class="flex flex-col gap-xs max-w-[75%]">
                                <h3 class="font-heading-card text-heading-card text-on-surface"><?php the_title(); ?></h3>
                                <p class="font-body text-body text-on-surface-variant"><?php echo esc_html( get_the_excerpt() ); ?></p>
                            </div>
                            <a class="w-[48px] h-[48px] rounded-full border border-outline flex items-center justify-center text-on-surface hover:bg-primary hover:text-on-primary hover:border-primary transition-all duration-300 group-hover:-translate-y-1 group-hover:translate-x-1" href="<?php the_permalink(); ?>">
                                <span class="material-symbols-outlined">arrow_outward</span>
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p class="font-body text-body text-on-surface-variant col-span-2 text-center">' . esc_html__( 'Belum ada data ekstrakurikuler.', 'smpn3-wonogiri' ) . '</p>';
            endif;
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
