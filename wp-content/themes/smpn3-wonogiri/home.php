<?php
/**
 * Home Page Template (Blog Index)
 *
 * @package SMPN3_Wonogiri
 */

get_header();
?>

<main class="flex-grow pt-[140px] pb-lg px-sm md:px-xl max-w-[1440px] mx-auto w-full flex flex-col gap-lg">
    <section class="flex flex-col gap-md">
        <h1 class="font-display-hero-mobile md:font-display-hero text-display-hero-mobile md:text-display-hero text-on-background"><?php echo esc_html__( 'Berita Terbaru', 'smpn3-wonogiri' ); ?></h1>
        <div class="flex overflow-x-auto pb-4 gap-sm scrollbar-hide -mx-sm px-sm md:mx-0 md:px-0">
            <button class="whitespace-nowrap px-lg py-sm rounded-full bg-primary text-on-primary font-button-label text-button-label transition-colors"><?php echo esc_html__( 'Berita', 'smpn3-wonogiri' ); ?></button>
            <button class="whitespace-nowrap px-lg py-sm rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-button-label text-button-label transition-colors"><?php echo esc_html__( 'Prestasi', 'smpn3-wonogiri' ); ?></button>
            <button class="whitespace-nowrap px-lg py-sm rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-button-label text-button-label transition-colors"><?php echo esc_html__( 'Pengumuman', 'smpn3-wonogiri' ); ?></button>
        </div>
    </section>

    <?php if ( have_posts() ) : ?>

        <?php
        // Track counter for first-post featured layout.
        $post_count = 0;
        ?>

        <?php while ( have_posts() ) : the_post(); ?>
            <?php ++$post_count; ?>

            <?php if ( 1 === $post_count ) : ?>
                <section class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-center">
                    <div class="lg:col-span-7 h-[500px] w-full rounded-[48px] overflow-hidden relative group">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>')"></div>
                            <?php else : ?>
                                <div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105" style="background-image: url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1200')"></div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        </a>
                    </div>
                    <div class="lg:col-span-5 flex flex-col gap-lg bg-surface-container-lowest p-[40px] rounded-[48px] border border-surface-variant shadow-sm relative lg:-ml-xl lg:z-10 mt-[-60px] lg:mt-0 mx-sm lg:mx-0">
                        <div class="flex items-center gap-xs">
                            <?php
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) {
                                echo '<span class="chip-tag">' . esc_html( $categories[0]->name ) . '</span>';
                            }
                            ?>
                            <span class="text-on-surface-variant font-body text-body text-sm"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></span>
                        </div>
                        <h2 class="font-display-lg text-display-lg text-on-background leading-tight"><?php the_title(); ?></h2>
                        <p class="font-body-lead text-body-lead text-on-surface-variant"><?php echo esc_html( get_the_excerpt() ); ?></p>
                        <a class="font-button-label text-button-label text-primary flex items-center gap-xs group w-fit mt-sm" href="<?php the_permalink(); ?>">
                            <?php echo esc_html__( 'Baca Selengkapnya', 'smpn3-wonogiri' ); ?>
                            <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                        </a>
                    </div>
                </section>
            <?php endif; ?>
        <?php endwhile; ?>
        <?php rewind_posts(); ?>

        <section>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                <?php while ( have_posts() ) : the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="bg-surface-container-lowest rounded-[48px] p-[40px] border border-surface-variant flex flex-col gap-md group hover:shadow-lg transition-shadow duration-300">
                        <div class="flex flex-wrap items-center gap-xs">
                            <?php
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) {
                                echo '<span class="chip-tag">' . esc_html( $categories[0]->name ) . '</span>';
                            }
                            ?>
                            <span class="text-on-surface-variant font-body text-sm"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></span>
                        </div>
                        <h3 class="font-heading-card text-heading-card text-on-background"><?php the_title(); ?></h3>
                        <p class="font-body text-body text-on-surface-variant line-clamp-3"><?php echo esc_html( get_the_excerpt() ); ?></p>
                    </a>
                <?php endwhile; ?>
            </div>
        </section>

        <section class="flex justify-center mt-lg">
            <?php
            the_posts_pagination(
                array(
                    'mid_size'  => 2,
                    'prev_text' => '<span class="material-symbols-outlined">chevron_left</span>',
                    'next_text' => '<span class="material-symbols-outlined">chevron_right</span>',
                    'before_page_number' => '<span class="font-button-label text-button-label">',
                    'after_page_number'  => '</span>',
                )
            );
            ?>
        </section>

    <?php else : ?>
        <p class="font-body text-body text-on-surface-variant"><?php echo esc_html__( 'Belum ada berita.', 'smpn3-wonogiri' ); ?></p>
    <?php endif; ?>
</main>

<?php
get_footer();
