<?php
/**
 * Template Name: Guru & Staf
 *
 * @package SMPN3_Wonogiri
 */

get_header();
?>

<main class="flex-grow pt-[140px] pb-lg flex flex-col gap-lg">
    <header class="max-w-[1440px] mx-auto px-sm md:px-xl w-full text-center flex flex-col items-center gap-md">
        <div class="inline-flex items-center gap-xs bg-primary-soft text-primary font-tag-label text-tag-label uppercase tracking-wider rounded-full px-sm py-xs mb-sm">
            <span class="material-symbols-outlined text-[16px] fill-icon text-accent-yellow">school</span>
            <?php echo esc_html__( 'Tenaga Pendidik', 'smpn3-wonogiri' ); ?>
        </div>
        <h1 class="font-display-hero-mobile md:font-display-hero text-display-hero-mobile md:text-display-hero text-on-surface">
            <?php echo esc_html__( 'Guru & Staf', 'smpn3-wonogiri' ); ?>
        </h1>
        <p class="font-body-lead text-body-lead text-on-surface-variant max-w-2xl mt-md">
            <?php echo esc_html__( 'Para pendidik berdedikasi yang membimbing siswa-siswi SMPN 3 Wonogiri menuju prestasi terbaik.', 'smpn3-wonogiri' ); ?>
        </p>
    </header>
    <section class="max-w-[1440px] mx-auto px-sm md:px-xl w-full">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
            <?php
            $guru_query = new WP_Query(
                array(
                    'post_type'      => 'guru',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish',
                )
            );

            if ( $guru_query->have_posts() ) :
                while ( $guru_query->have_posts() ) :
                    $guru_query->the_post();

                    $subject  = get_field( 'subject' );
                    $position = get_field( 'position' );
                    $terms    = get_the_terms( get_the_ID(), 'mata_pelajaran' );
                    ?>
                    <article class="bg-surface-container-lowest p-[40px] rounded-[48px] border border-outline-variant/20 flex flex-col items-center gap-md text-center group hover:-translate-y-2 hover:shadow-xl hover:shadow-primary/5 transition-all duration-500 ease-out">
                        <div class="w-[120px] h-[120px] rounded-full overflow-hidden border-4 border-primary-soft shadow-sm">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'medium' ) ); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php else : ?>
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                        </div>
                        <?php
                        if ( $terms && ! is_wp_error( $terms ) ) {
                            echo '<span class="chip-tag">' . esc_html( $terms[0]->name ) . '</span>';
                        } elseif ( $subject ) {
                            echo '<span class="chip-tag">' . esc_html( $subject ) . '</span>';
                        } elseif ( $position ) {
                            echo '<span class="chip-tag">' . esc_html( $position ) . '</span>';
                        }
                        ?>
                        <h3 class="font-heading-card text-heading-card text-on-surface"><?php the_title(); ?></h3>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p class="font-body text-body text-on-surface-variant col-span-3 text-center">' . esc_html__( 'Belum ada data guru.', 'smpn3-wonogiri' ) . '</p>';
            endif;
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
