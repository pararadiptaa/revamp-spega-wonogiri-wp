<?php
/**
 * Template Name: PPDB
 *
 * @package SMPN3_Wonogiri
 */

get_header();
?>

<main class="pt-[120px] pb-lg">
    <section class="px-sm md:px-xl max-w-[1440px] mx-auto mb-lg">
        <div class="text-center mb-xl">
            <h2 class="font-display-lg text-display-lg text-ink mb-sm"><?php echo esc_html__( 'Alur Pendaftaran', 'smpn3-wonogiri' ); ?></h2>
            <p class="font-body-lead text-body-lead text-on-surface-variant max-w-2xl mx-auto"><?php echo esc_html__( 'Proses 4 langkah sederhana untuk menjadi bagian dari SMPN 3 Wonogiri.', 'smpn3-wonogiri' ); ?></p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-md relative">
            <div class="hidden lg:block absolute top-[100px] left-[10%] right-[10%] h-0.5 bg-surface-variant -z-10"></div>
            <div class="bg-surface-container-lowest rounded-[48px] p-lg border border-surface-container-high shadow-[0_4px_24px_rgba(0,0,0,0.02)] flex flex-col items-center text-center relative group">
                <div class="w-16 h-16 rounded-full bg-primary-soft text-primary flex items-center justify-center mb-md z-10 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined" style="font-size: 32px;">description</span>
                </div>
                <span class="font-tag-label text-tag-label text-primary bg-primary-soft px-sm py-xs rounded-full mb-sm"><?php echo esc_html__( 'Langkah 01', 'smpn3-wonogiri' ); ?></span>
                <h3 class="font-heading-card text-heading-card text-on-surface mb-xs"><?php echo esc_html__( 'Isi Formulir Online', 'smpn3-wonogiri' ); ?></h3>
                <p class="font-body text-body text-on-surface-variant"><?php echo esc_html__( 'Lengkapi data pendaftaran dan unggah dokumen yang diperlukan.', 'smpn3-wonogiri' ); ?></p>
            </div>
            <div class="bg-surface-container-lowest rounded-[48px] p-lg border border-surface-container-high shadow-[0_4px_24px_rgba(0,0,0,0.02)] flex flex-col items-center text-center relative group">
                <div class="w-16 h-16 rounded-full bg-primary-soft text-primary flex items-center justify-center mb-md z-10 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined" style="font-size: 32px;">verified</span>
                </div>
                <span class="font-tag-label text-tag-label text-primary bg-primary-soft px-sm py-xs rounded-full mb-sm"><?php echo esc_html__( 'Langkah 02', 'smpn3-wonogiri' ); ?></span>
                <h3 class="font-heading-card text-heading-card text-on-surface mb-xs"><?php echo esc_html__( 'Verifikasi Data', 'smpn3-wonogiri' ); ?></h3>
                <p class="font-body text-body text-on-surface-variant"><?php echo esc_html__( 'Panitia PPDB akan memverifikasi berkas dan data yang telah dikirim.', 'smpn3-wonogiri' ); ?></p>
            </div>
            <div class="bg-surface-container-lowest rounded-[48px] p-lg border border-surface-container-high shadow-[0_4px_24px_rgba(0,0,0,0.02)] flex flex-col items-center text-center relative group">
                <div class="w-16 h-16 rounded-full bg-primary-soft text-primary flex items-center justify-center mb-md z-10 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined" style="font-size: 32px;">campaign</span>
                </div>
                <span class="font-tag-label text-tag-label text-primary bg-primary-soft px-sm py-xs rounded-full mb-sm"><?php echo esc_html__( 'Langkah 03', 'smpn3-wonogiri' ); ?></span>
                <h3 class="font-heading-card text-heading-card text-on-surface mb-xs"><?php echo esc_html__( 'Pengumuman', 'smpn3-wonogiri' ); ?></h3>
                <p class="font-body text-body text-on-surface-variant"><?php echo esc_html__( 'Hasil seleksi diumumkan melalui website dan papan pengumuman sekolah.', 'smpn3-wonogiri' ); ?></p>
            </div>
            <div class="bg-surface-container-lowest rounded-[48px] p-lg border border-surface-container-high shadow-[0_4px_24px_rgba(0,0,0,0.02)] flex flex-col items-center text-center relative group">
                <div class="w-16 h-16 rounded-full bg-primary-soft text-primary flex items-center justify-center mb-md z-10 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined" style="font-size: 32px;">school</span>
                </div>
                <span class="font-tag-label text-tag-label text-primary bg-primary-soft px-sm py-xs rounded-full mb-sm"><?php echo esc_html__( 'Langkah 04', 'smpn3-wonogiri' ); ?></span>
                <h3 class="font-heading-card text-heading-card text-on-surface mb-xs"><?php echo esc_html__( 'Daftar Ulang', 'smpn3-wonogiri' ); ?></h3>
                <p class="font-body text-body text-on-surface-variant"><?php echo esc_html__( 'Lakukan daftar ulang dan resmi menjadi siswa SMPN 3 Wonogiri.', 'smpn3-wonogiri' ); ?></p>
            </div>
        </div>
    </section>

    <section class="relative px-sm md:px-xl max-w-[1440px] mx-auto min-h-[819px] flex items-center justify-center mb-lg">
        <div class="absolute inset-0 w-full h-full p-sm md:p-xl z-0">
            <div class="w-full h-full rounded-[48px] overflow-hidden relative">
                <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?w=1200')"></div>
                <div class="absolute inset-0 bg-surface/30"></div>
            </div>
        </div>
        <div class="relative z-10 w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-xl items-center">
            <div class="space-y-md p-lg glass-form rounded-[48px]">
                <h1 class="font-display-hero-mobile text-display-hero-mobile md:font-display-hero md:text-display-hero text-ink"><?php echo esc_html__( 'Bergabung Bersama Kami', 'smpn3-wonogiri' ); ?></h1>
                <p class="font-body-lead text-body-lead text-on-surface-variant max-w-lg">
                    <?php echo esc_html__( 'Mulai perjalananmu di SMPN 3 Wonogiri. Proses pendaftaran yang transparan dan mudah untuk calon siswa baru.', 'smpn3-wonogiri' ); ?>
                </p>
            </div>
            <div class="glass-form rounded-[48px] p-lg shadow-[0_8px_32px_rgba(0,0,0,0.05)] border border-surface-container-low" id="apply">
                <div class="mb-md">
                    <span class="inline-block bg-primary-soft text-primary px-sm py-xs rounded-full font-tag-label text-tag-label mb-xs"><?php echo esc_html__( 'PPDB 2026/2027', 'smpn3-wonogiri' ); ?></span>
                    <h2 class="font-heading-card text-heading-card text-on-surface"><?php echo esc_html__( 'Formulir Pendaftaran', 'smpn3-wonogiri' ); ?></h2>
                </div>
                <form class="space-y-sm" id="ppdb-form" novalidate>
                    <?php wp_nonce_field( 'ppdb_register', 'ppdb_nonce' ); ?>
                    <div>
                        <label class="block font-tag-label text-tag-label text-on-surface-variant mb-xs" for="nama_lengkap"><?php echo esc_html__( 'Nama Lengkap', 'smpn3-wonogiri' ); ?></label>
                        <input class="w-full rounded-full border-surface-variant bg-surface-container-lowest focus:ring-primary focus:border-primary px-lg py-[16px] font-body text-body" id="nama_lengkap" name="nama_lengkap" placeholder="<?php echo esc_attr__( 'Masukkan nama lengkap', 'smpn3-wonogiri' ); ?>" type="text" required>
                    </div>
                    <div>
                        <label class="block font-tag-label text-tag-label text-on-surface-variant mb-xs" for="nisn"><?php echo esc_html__( 'NISN', 'smpn3-wonogiri' ); ?></label>
                        <input class="w-full rounded-full border-surface-variant bg-surface-container-lowest focus:ring-primary focus:border-primary px-lg py-[16px] font-body text-body" id="nisn" name="nisn" placeholder="<?php echo esc_attr__( 'Masukkan NISN', 'smpn3-wonogiri' ); ?>" type="text" required maxlength="10">
                    </div>
                    <div>
                        <label class="block font-tag-label text-tag-label text-on-surface-variant mb-xs" for="asal_sekolah"><?php echo esc_html__( 'Asal Sekolah SD/MI', 'smpn3-wonogiri' ); ?></label>
                        <input class="w-full rounded-full border-surface-variant bg-surface-container-lowest focus:ring-primary focus:border-primary px-lg py-[16px] font-body text-body" id="asal_sekolah" name="asal_sekolah" placeholder="<?php echo esc_attr__( 'Nama sekolah asal', 'smpn3-wonogiri' ); ?>" type="text" required>
                    </div>
                    <div>
                        <label class="block font-tag-label text-tag-label text-on-surface-variant mb-xs" for="no_telepon"><?php echo esc_html__( 'Nomor HP Orang Tua/Wali', 'smpn3-wonogiri' ); ?></label>
                        <input class="w-full rounded-full border-surface-variant bg-surface-container-lowest focus:ring-primary focus:border-primary px-lg py-[16px] font-body text-body" id="no_telepon" name="no_telepon" placeholder="<?php echo esc_attr__( '08xxxxxxxxxx', 'smpn3-wonogiri' ); ?>" type="tel" required>
                    </div>
                    <div id="ppdb-message" class="hidden"></div>
                    <button class="w-full bg-primary text-on-primary font-button-label text-button-label uppercase py-md rounded-full mt-sm hover:bg-primary-hover transition-colors flex items-center justify-center gap-sm" id="ppdb-submit" type="submit">
                        <span id="ppdb-submit-text"><?php echo esc_html__( 'Daftar Sekarang', 'smpn3-wonogiri' ); ?></span>
                        <span id="ppdb-spinner" class="hidden material-symbols-outlined animate-spin text-[20px]">progress_activity</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
