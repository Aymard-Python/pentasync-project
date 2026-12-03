<?php get_header(); ?>

<?php
$hero_image = get_the_post_thumbnail_url(get_the_ID(), 'full');

if(!$hero_image){
    $hero_image = get_template_directory_uri() . '/assets/images/default-banner.jpg';
}
?>

<!-- HERO -->
<section
    class="single-service-hero"
    style="
        background-image:
        linear-gradient(
            rgba(0,0,0,0.65),
            rgba(0,0,0,0.75)
        ),
        url('<?php echo $hero_image; ?>');
    "
>

    <div class="container">

        <div class="single-service-hero-content">

            <span class="section-subtitle">
                <?php esc_html_e('SERVICE PROFESSIONNEL', 'pentasync'); ?>
            </span>

            <h1><?php echo esc_html(get_the_title()); ?></h1>

            <p>
                <?php esc_html_e('Découvrez un service pensé pour garantir qualité,
                fraîcheur, rapidité et satisfaction à chacun de nos clients.', 'pentasync'); ?>
            </p>

        </div>

    </div>

</section>


<!-- CONTENT -->
<section class="single-service-wrapper section-padding">

    <div class="container">

        <div class="single-service-grid">

            <!-- IMAGE -->
            <div class="single-service-image">

                <?php
                    if(has_post_thumbnail()){

                        the_post_thumbnail(
                            'large',
                            [
                                'loading' => 'lazy',
                                'decoding' => 'async',
                                'alt' => esc_attr(get_the_title())
                            ]
                        );

                    }
                ?>

            </div>


            <!-- CONTENT -->
            <div class="single-service-content">

                <div class="single-service-card">

                    <h2>
                        <?php esc_html_e('À propos de ce service', 'pentasync'); ?>
                    </h2>

                    <div class="single-service-text">

                        <?php the_content(); ?>

                    </div>

                </div>


                <!-- FEATURES -->
                <div class="single-service-features">

                    <div class="single-feature">

                        <span>
                            <i class="fa-solid fa-check"></i>
                        </span>

                        <div>
                            <h4><?php esc_html_e('Qualité Premium', 'pentasync'); ?></h4>

                            <p>
                                <?php esc_html_e('Produits et services soigneusement sélectionnés.', 'pentasync'); ?>
                            </p>
                        </div>

                    </div>


                    <div class="single-feature">

                        <span>
                            <i class="fa-solid fa-truck-fast"></i>
                        </span>

                        <div>
                            <h4><?php esc_html_e('Livraison Rapide', 'pentasync'); ?></h4>

                            <p>
                                <?php esc_html_e('Service rapide et fiable pour tous vos besoins.', 'pentasync'); ?>
                            </p>
                        </div>

                    </div>


                    <div class="single-feature">

                        <span>
                            <i class="fa-solid fa-shield-heart"></i>
                        </span>

                        <div>
                            <h4><?php esc_html_e('Hygiène & Sécurité', 'pentasync'); ?></h4>

                            <p>
                                <?php esc_html_e('Respect des normes professionnelles et sanitaires.', 'pentasync'); ?>
                            </p>
                        </div>

                    </div>

                </div>


                <!-- ACTIONS -->
                <div class="single-service-actions">

                    <a
                        href="https://wa.me/<?php echo esc_attr(get_theme_mod('whatsapp_number')); ?>"
                        target="_blank"
                        class="btn-primary"
                        aria-label="Nous Contacter"
                    >

                        <i class="fa-brands fa-whatsapp"></i>

                        <?php esc_html_e('Nous contacter', 'pentasync'); ?>

                    </a>


                    <a
                        href="<?php echo esc_url(site_url('/nos-services')); ?>"
                        class="btn-secondary"
                        aria-label="Retour aux services"
                    >

                        <?php esc_html_e('Retour aux services', 'pentasync'); ?>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<?php get_footer(); ?>