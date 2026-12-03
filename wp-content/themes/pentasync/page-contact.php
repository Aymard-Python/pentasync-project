<?php get_header(); ?>
<!--
Template Name: Contact
*/-->

<!-- HERO -->
<section
    class="page-hero dynamic-hero contact-hero"
    style="
        background-image:
        linear-gradient(
            rgba(0,0,0,0.75),
            rgba(0,0,0,0.75)
        ),
        url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');
    "
>

    <div class="container">

        <span class="section-subtitle">
            <?php echo esc_html(get_theme_mod('contact_subtitle')); ?>
        </span>

        <h1><?php echo esc_html(get_theme_mod('contact_title')); ?></h1>

        <p>
            <?php echo esc_html(get_theme_mod('contact_first_text')); ?>
        </p>
        <p>
            <?php echo esc_html(get_theme_mod('contact_second_text')); ?>
        </p>

    </div>

</section><br><br>

<?php
if(function_exists('pentasync_breadcrumbs')){
    pentasync_breadcrumbs();
}
?>


<!-- CONTACT SECTION -->
<section class="contact-page section-padding">

    <div class="container">

        <div class="contact-page-wrapper">

            <!-- INFOS -->
            <div class="contact-info-card">

                <span class="section-subtitle">
                    NOS COORDONNÉES
                </span>

                <h2>
                    Restons en contact
                </h2>

                <p class="contact-intro">
                    Nous répondons rapidement à toutes vos demandes :
                    commandes, informations, partenariats ou devis.
                </p>

                <!-- ITEM -->
                <div class="contact-info-item">

                    <div class="contact-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <div>

                        <h3>Téléphone</h3>

                        <a href="tel:<?php echo esc_url(get_theme_mod('phone_number')); ?>">

                            <?php echo esc_html(get_theme_mod('phone_number')); ?>

                        </a>

                    </div>

                </div>


                <!-- ITEM -->
                <div class="contact-info-item">

                    <div class="contact-icon whatsapp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>

                    <div>

                        <h3>WhatsApp</h3>

                        <a
                            href="https://wa.me/<?php echo esc_attr(get_theme_mod('whatsapp_number')); ?>"
                            target="_blank"
                        >
                            Discuter sur WhatsApp
                        </a>

                    </div>

                </div>


                <!-- ITEM -->
                <div class="contact-info-item">

                    <div class="contact-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div>

                        <h3>Email</h3>

                        <a href="mailto:<?php echo esc_url(get_theme_mod('contact_email')); ?>">

                            <?php echo esc_html(get_theme_mod('contact_email')); ?>

                        </a>

                    </div>

                </div>


                <!-- ITEM -->
                <div class="contact-info-item">

                    <div class="contact-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <div>

                        <h3>Adresse</h3>

                        <p>
                            <?php echo get_theme_mod('contact_address'); ?>
                        </p>

                    </div>

                </div>


                <!-- ITEM -->
                <div class="contact-info-item">

                    <div class="contact-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <div>

                        <h3>Horaires</h3>

                        <p>
                            <?php echo get_theme_mod('opening_hours'); ?>
                        </p>

                    </div>

                </div>

            </div>


            <!-- FORMULAIRE -->
            <div class="contact-form-card">

                <span class="section-subtitle">
                    ENVOYER UN MESSAGE
                </span>

                <h2>
                    Besoin d’informations ?
                </h2>

                <p class="form-text">
                    Remplissez le formulaire ci-dessous et notre équipe
                    vous répondra dans les plus brefs délais.
                </p>

                <div class="contact-form-premium">

                    <?php echo do_shortcode('[contact-form-7 id="375275c" title="Formulaire_de_Contact"]'); ?>

                </div>

            </div>

        </div>

    </div>

</section>

<?php get_footer(); ?>