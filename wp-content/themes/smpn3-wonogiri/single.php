<?php
/**
 * Single Post Template
 *
 * @package SMPN3_Wonogiri
 */

get_header();
?>

<main class="flex-grow pt-[140px] pb-lg px-sm md:px-xl max-w-[1440px] mx-auto w-full flex flex-col gap-lg">

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

    <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="inline-flex items-center gap-xs text-primary font-button-label text-button-label uppercase tracking-wider hover:text-primary-hover transition-colors w-fit">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        <?php echo esc_html__( 'Kembali ke Berita', 'smpn3-wonogiri' ); ?>
    </a>

    <article class="max-w-4xl mx-auto w-full">
        <div class="flex flex-wrap items-center gap-xs mb-md">
            <?php
            $categories = get_the_category();
            if ( ! empty( $categories ) ) {
                echo '<span class="chip-tag">' . esc_html( $categories[0]->name ) . '</span>';
            }
            ?>
            <span class="text-on-surface-variant font-body text-body"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></span>
        </div>

        <h1 class="font-display-hero-mobile md:font-display-hero text-display-hero-mobile md:text-display-hero text-on-background mb-lg leading-tight"><?php the_title(); ?></h1>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="w-full h-[400px] md:h-[500px] rounded-[48px] overflow-hidden mb-xl border border-black/[0.05]">
                <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
            </div>
        <?php endif; ?>

        <div class="max-w-3xl mx-auto">
            <div class="font-body-lead text-body-lead text-on-surface-variant leading-relaxed [&>p]:mb-md [&>p]:leading-relaxed [&>h2]:font-heading-card [&>h2]:text-heading-card [&>h2]:text-on-background [&>h2]:mt-lg [&>h2]:mb-md [&>ul]:list-disc [&>ul]:pl-lg [&>ul]:mb-md [&>ol]:list-decimal [&>ol]:pl-lg [&>ol]:mb-md">
                <?php the_content(); ?>
            </div>

            <div class="flex items-center gap-md pt-xl mt-xl border-t border-outline-variant/20">
                <span class="font-tag-label text-tag-label text-on-surface-variant uppercase tracking-wider"><?php echo esc_html__( 'Bagikan:', 'smpn3-wonogiri' ); ?></span>
                <div class="flex gap-sm">
                    <button class="w-10 h-10 rounded-full bg-primary-soft text-primary flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors duration-300">
                        <span class="material-symbols-outlined text-[20px]">share</span>
                    </button>
                </div>
            </div>
        </div>
    </article>

    <?php
    $categories = get_the_category();
    $category_ids = array();
    if ( ! empty( $categories ) ) {
        foreach ( $categories as $cat ) {
            $category_ids[] = $cat->term_id;
        }
    }

    $related_query = new WP_Query(
        array(
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'post__not_in'   => array( get_the_ID() ),
            'category__in'   => $category_ids,
            'post_status'    => 'publish',
        )
    );

    if ( $related_query->have_posts() ) :
    ?>
    <section class="mt-section">
        <h2 class="font-display-lg text-display-lg text-on-background mb-lg"><?php echo esc_html__( 'Berita Lainnya', 'smpn3-wonogiri' ); ?></h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
            <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
                <article class="group cursor-pointer">
                    <a href="<?php the_permalink(); ?>">
                        <div class="w-full h-[200px] rounded-[48px] overflow-hidden mb-md border border-black/[0.05]">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'medium' ) ); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php else : ?>
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1523050854058-8df90110c7f1?w=800" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                        </div>
                    </a>
                    <?php
                    $related_cats = get_the_category();
                    if ( ! empty( $related_cats ) ) {
                        echo '<span class="chip-tag mb-xs">' . esc_html( $related_cats[0]->name ) . '</span>';
                    }
                    ?>
                    <h3 class="font-heading-card text-heading-card text-on-background mb-sm group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
                    <p class="font-body text-body text-on-surface-variant line-clamp-2"><?php echo esc_html( get_the_excerpt() ); ?></p>
                </article>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>
    <?php endif; ?>

<?php endwhile; endif; ?>

</main>

<?php
get_footer();
