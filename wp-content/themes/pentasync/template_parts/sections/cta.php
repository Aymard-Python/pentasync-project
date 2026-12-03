<?php 
// Optimisation de la récupération de l'image de fond de secours
$cta_bg_image = get_theme_mod('cta_image') ? esc_url(get_theme_mod('cta_image')) : get_template_directory_uri() . '/assets/images/cta.jpg';
?>

<!-- CTA -->
<section class="home-cta section-padding">

    <!-- BACKGROUND -->
    <?php if(get_theme_mod('cta_video')) : ?>

        <video
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            class="cta-video"
        >
            <source src="<?php echo esc_url(get_theme_mod('cta_video')); ?>" type="video/mp4">
        </video>

    <?php else : ?>

        <div class="cta-image" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?php echo $cta_bg_image; ?>');"></div>

    <?php endif; ?>


    <!-- CONTENT -->
    <div class="container cta-content">

        <?php if(get_theme_mod('cta_subtitle')) : ?>
            <h2 data-aos="fade-up">
                <?php echo esc_html(get_theme_mod('cta_subtitle')); ?>
            </h2>
        <?php endif; ?>

        <?php if(get_theme_mod('cta_paragraph')) : ?>
            <p data-aos="fade-up" data-aos-delay="150">
                <?php echo esc_html(get_theme_mod('cta_paragraph')); ?>
            </p>
        <?php endif; ?>

        <?php if(get_theme_mod('whatsapp_number')) : ?>
            <div data-aos="fade-up" data-aos-delay="300">
                <a
                    href="https://wa.me/<?php echo esc_attr(get_theme_mod('whatsapp_number')); ?>"
                    class="btn-primary btn-cta-whatsapp"
                    aria-label="Commander produit"
                    target="_blank"
                    rel="noopener"
                >
                    <i class="fab fa-whatsapp" style="margin-right: 10px; font-size: 1.2rem;"></i>
                    <?php echo get_theme_mod('cta_button') ? esc_html(get_theme_mod('cta_button')) : __('Discuter sur WhatsApp', 'text-domain'); ?>
                </a>
            </div>
        <?php endif; ?>

    </div>

</section>