</main>
<footer class="bg-surface w-full rounded-t-lg py-xxl px-xl flex flex-col items-center gap-lg mt-section border-t border-outline-variant/20">
    <div class="flex items-center gap-sm">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-smpn3.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="h-14 w-auto">
    </div>
    <div class="text-center max-w-xl">
        <p class="font-display-lg text-display-lg font-bold text-primary"><?php echo esc_html__( 'SMP NEGERI 3 WONOGIRI', 'smpn3-wonogiri' ); ?></p>
        <p class="font-body text-body text-on-surface-variant mt-sm"><?php echo esc_html__( 'Jl. Ki Mangun Sarkoro KP No.59, Kaloran, Giritirto, Kec. Wonogiri, Kabupaten Wonogiri, Jawa Tengah 57611', 'smpn3-wonogiri' ); ?></p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-md text-center font-body text-body text-on-surface-variant">
        <div class="flex flex-col gap-xs">
            <span class="font-tag-label text-tag-label text-primary uppercase tracking-wider"><?php echo esc_html__( 'NSPN', 'smpn3-wonogiri' ); ?></span>
            <span>20311093</span>
        </div>
        <div class="flex flex-col gap-xs">
            <span class="font-tag-label text-tag-label text-primary uppercase tracking-wider"><?php echo esc_html__( 'Kepala Sekolah', 'smpn3-wonogiri' ); ?></span>
            <span><?php echo esc_html__( 'Ais Widayanti, S.Pd.', 'smpn3-wonogiri' ); ?></span>
        </div>
        <div class="flex flex-col gap-xs">
            <span class="font-tag-label text-tag-label text-primary uppercase tracking-wider"><?php echo esc_html__( 'Telepon', 'smpn3-wonogiri' ); ?></span>
            <span>(0273) 32102</span>
        </div>
    </div>
    <ul class="flex flex-wrap justify-center gap-lg mt-sm">
        <li><a class="font-body text-body text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100" href="#"><?php echo esc_html__( 'Kebijakan Privasi', 'smpn3-wonogiri' ); ?></a></li>
        <li><a class="font-body text-body text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100" href="#"><?php echo esc_html__( 'Kontak', 'smpn3-wonogiri' ); ?></a></li>
    </ul>
    <p class="font-body text-body text-on-surface-variant opacity-70 mt-md text-center">
        &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html__( 'SMPN 3 Wonogiri. Beriman, Disiplin, Cerdas.', 'smpn3-wonogiri' ); ?>
    </p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
