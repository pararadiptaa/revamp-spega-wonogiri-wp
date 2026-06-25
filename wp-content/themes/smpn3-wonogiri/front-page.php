<?php
/**
 * Front Page Template
 *
 * @package SMPN3_Wonogiri
 */

get_header();
?>

<section class="relative pt-[140px] pb-xl px-xl mx-auto min-h-screen flex flex-col justify-center overflow-hidden bg-gradient-to-br from-[#0f0b8a] via-[#1A13FF] to-[#120cc2]">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wMyI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')]"></div>
    <div class="max-w-[1440px] mx-auto w-full grid grid-cols-1 lg:grid-cols-2 gap-xl items-center relative z-10 flex-1">
        <div class="flex flex-col gap-lg py-xl">
            <h1 class="font-display-hero-mobile text-display-hero-mobile md:font-display-hero md:text-display-hero text-white"><?php
            $hero_title = get_field( 'hero_title' );
            if ( $hero_title ) {
                echo wp_kses_post( $hero_title );
            } else {
                ?><span class="text-white">Beriman</span>,<br><span class="text-[#F6F21D]">Disiplin</span>,<br><span class="text-white">Cerdas</span><?php
            }
            ?></h1>
            <p class="font-body-lead text-body-lead text-white/80 max-w-md"><?php echo esc_html__( 'Terwujudnya murid yang beriman, disiplin, cerdas, terampil, berdaya saing, dan peduli lingkungan.', 'smpn3-wonogiri' ); ?></p>
            <div class="flex gap-md pt-md">
                <a class="bg-white hover:bg-white/90 text-[#1A13FF] font-button-label text-button-label uppercase tracking-wider px-[32px] py-[16px] rounded-full transition-colors duration-300 inline-flex items-center font-semibold shadow-lg" href="<?php echo esc_url( home_url( '/ppdb' ) ); ?>"><?php echo esc_html__( 'Daftar Sekarang', 'smpn3-wonogiri' ); ?></a>
            </div>
        </div>
        <div class="relative w-full aspect-[4/3] lg:aspect-auto lg:h-[560px] rounded-[48px] overflow-hidden border-[8px] border-white/20 shadow-2xl">
            <?php
            $hero_image = get_field( 'hero_image' );
            $hero_img_src = $hero_image ? $hero_image : 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1200';
            ?>
            <img class="w-full h-full object-cover" alt="<?php echo esc_attr__( 'Siswa SMPN 3 Wonogiri', 'smpn3-wonogiri' ); ?>" src="<?php echo esc_url( $hero_img_src ); ?>">
        </div>
    </div>
</section>

<section class="py-lg px-xl max-w-[1440px] mx-auto bg-canvas-white rounded-[48px] shadow-sm border border-black/[0.05]">
    <div class="text-center mb-lg">
        <h2 class="font-display-lg text-display-lg text-on-background mb-sm"><?php echo esc_html__( 'Visi & Misi', 'smpn3-wonogiri' ); ?></h2>
        <p class="font-body-lead text-body-lead text-on-surface-variant max-w-2xl mx-auto"><?php echo esc_html__( 'Landasan yang membentuk pendekatan pendidikan dan budaya sekolah kita.', 'smpn3-wonogiri' ); ?></p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-xl">
        <div class="bg-surface p-[40px] rounded-[48px] border border-black/[0.05] hover:shadow-md transition-shadow duration-300">
            <div class="w-[64px] h-[64px] bg-primary-soft rounded-full flex items-center justify-center mb-lg">
                <span class="material-symbols-outlined fill-icon text-primary text-[32px]">visibility</span>
            </div>
            <h3 class="font-heading-card text-heading-card text-on-background mb-md"><?php echo esc_html__( 'Visi', 'smpn3-wonogiri' ); ?></h3>
            <?php
            $visi = get_field( 'visi' );
            if ( $visi ) {
                echo '<p class="font-body-lead text-body-lead text-on-surface-variant leading-relaxed">&ldquo;' . esc_html( $visi ) . '&rdquo;</p>';
            } else {
                echo '<p class="font-body-lead text-body-lead text-on-surface-variant leading-relaxed">' . esc_html__( 'Visi belum diatur.', 'smpn3-wonogiri' ) . '</p>';
            }
            ?>
        </div>
        <div class="bg-surface p-[40px] rounded-[48px] border border-black/[0.05] hover:shadow-md transition-shadow duration-300">
            <div class="w-[64px] h-[64px] bg-primary-soft rounded-full flex items-center justify-center mb-lg">
                <span class="material-symbols-outlined fill-icon text-primary text-[32px]">flag</span>
            </div>
            <h3 class="font-heading-card text-heading-card text-on-background mb-md"><?php echo esc_html__( 'Misi', 'smpn3-wonogiri' ); ?></h3>
            <?php
            $misi = get_field( 'misi' );
            if ( $misi ) {
                echo '<div class="font-body text-body text-on-surface-variant leading-relaxed list-disc list-inside prose prose-sm md:prose-base max-w-none">' . wp_kses_post( $misi ) . '</div>';
            } else {
                echo '<p class="font-body text-body text-on-surface-variant">' . esc_html__( 'Misi belum diatur.', 'smpn3-wonogiri' ) . '</p>';
            }
            ?>
        </div>
    </div>
</section>

<section class="py-lg px-xl max-w-[1440px] mx-auto">
    <div class="flex justify-between items-end mb-lg">
        <div>
            <h2 class="font-display-lg text-display-lg text-on-background mb-xs"><?php echo esc_html__( 'Berita Terbaru', 'smpn3-wonogiri' ); ?></h2>
            <p class="font-body-lead text-body-lead text-on-surface-variant"><?php echo esc_html__( 'Kabar, prestasi, dan cerita dari sekolah.', 'smpn3-wonogiri' ); ?></p>
        </div>
        <a class="hidden md:flex items-center gap-xs text-primary font-button-label text-button-label uppercase tracking-wider hover:text-primary-hover transition-colors" href="<?php echo esc_url( home_url( '/berita' ) ); ?>"><?php echo esc_html__( 'Lihat Semua', 'smpn3-wonogiri' ); ?> <span class="material-symbols-outlined text-[20px]">arrow_forward</span></a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
        <?php
        $berita_query = new WP_Query(
            array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'post_status'    => 'publish',
            )
        );

        if ( $berita_query->have_posts() ) :
            while ( $berita_query->have_posts() ) :
                $berita_query->the_post();
                ?>
                <article class="group cursor-pointer">
                    <div class="w-full h-[240px] rounded-[48px] overflow-hidden mb-md border border-black/[0.05]">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>">
                        <?php else : ?>
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800" alt="<?php the_title_attribute(); ?>">
                        <?php endif; ?>
                    </div>
                    <?php
                    $categories = get_the_category();
                    if ( ! empty( $categories ) ) {
                        echo '<span class="chip-tag mb-xs">' . esc_html( $categories[0]->name ) . '</span>';
                    }
                    ?>
                    <h3 class="font-heading-card text-heading-card text-on-background mb-sm group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
                    <p class="font-body text-body text-on-surface-variant line-clamp-2"><?php echo esc_html( get_the_excerpt() ); ?></p>
                </article>
                <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p class="font-body text-body text-on-surface-variant col-span-3">' . esc_html__( 'Belum ada berita terbaru.', 'smpn3-wonogiri' ) . '</p>';
        endif;
        ?>
    </div>
</section>

<section class="relative w-full min-h-[500px] flex items-center justify-center py-section px-sm">
    <div class="absolute inset-0 w-full h-full z-0">
        <div class="bg-cover bg-center w-full h-full" style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c7f1?w=1200')"></div>
        <div class="absolute inset-0 bg-black/20"></div>
    </div>
    <div class="glass-panel relative z-10 w-full max-w-2xl rounded-[48px] p-lg text-center shadow-2xl">
        <h2 class="font-display-lg text-display-lg text-canvas-white mb-sm drop-shadow-md"><?php echo esc_html__( 'Bergabung Bersama Kami', 'smpn3-wonogiri' ); ?></h2>
        <p class="font-body-lead text-body-lead text-canvas-white/90 mb-lg drop-shadow-sm"><?php echo esc_html__( 'Pendaftaran PPDB tahun ajaran baru telah dibuka. Mulai perjalananmu di SMPN 3 Wonogiri sekarang.', 'smpn3-wonogiri' ); ?></p>
        <a class="inline-flex bg-primary hover:bg-primary-hover text-on-primary font-button-label text-button-label uppercase tracking-wider px-[24px] py-[12px] rounded-full transition-colors duration-300 shadow-lg" href="<?php echo esc_url( home_url( '/ppdb' ) ); ?>"><?php echo esc_html__( 'Daftar Sekarang', 'smpn3-wonogiri' ); ?></a>
    </div>
</section>

<?php
get_footer();
