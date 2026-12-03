<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css"/>
    <link
        rel="preload"
        as="image"
        href="<?php echo esc_url(get_theme_mod('hero_image')); ?>"
     >


    <style>

        :root{

            --primary-color:
                <?php echo get_theme_mod('primary_color', '#d62828'); ?>;

            --secondary-color:
                <?php echo get_theme_mod('secondary_color', '#111111'); ?>;

            --text-color:
                <?php echo get_theme_mod('text_color', '#ffffff'); ?>;

            --heading-font:
                '<?php echo get_theme_mod('heading_font', 'Poppins'); ?>',
                sans-serif;

            --body-font:
                '<?php echo get_theme_mod('body_font', 'Roboto'); ?>',
                sans-serif;

            --hero_image:
                linear-gradient(
                    rgba(0,0,0,0.6),
                    rgba(0,0,0,0.7)
                ),
                url('<?php echo get_theme_mod('hero_image'); ?>');

        }
</style>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">

    <div class="container navbar">

        <!-- MENU MOBILE -->
        <div class="mobile-toggle">

            ☰

        </div>

        <!-- LOGO -->
        <div class="logo">
            <a href="<?php echo home_url(); ?>" aria-label="Logo">
                <?php 
                if(has_custom_logo()){
                    $custom_logo_id =
                        get_theme_mod('custom_logo');

                    $logo =
                        wp_get_attachment_image_src(
                            $custom_logo_id,
                            'full'
                        );

                    ?>

                    <img
                        src="<?php echo esc_url($logo[0]); ?>"
                        alt="<?php bloginfo('name'); ?>"
                        class="custom-logo"
                        loading="eager"
                        decoding="async"
                    >

                    <?php
                }
                else{
                    bloginfo('name');
                }
                ?>
            </a>
        </div>

        <!-- TÉLÉPHONE MOBILE -->
        <div class="mobile-phone">

            <a href="tel:<?php echo esc_url(get_theme_mod('phone_number')); ?>" aria-label="Téléphone">

                <i class="fa-solid fa-phone"></i>

                <?php echo esc_html(get_theme_mod('phone_number')); ?>

            </a>

        </div>

        <!-- MENU -->
        <nav class="main-menu" aria-label="Menu principal">
            <?php if (has_nav_menu('primary')) : ?>

                <?php
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'menu',
                    ]);
                ?>

            <?php endif; ?>

        </nav>

        <!-- CTA -->
        <div class="header-cta">
            <a href="tel:<?php echo esc_url(get_theme_mod('phone_number')); ?>" class="btn-primary" 
                aria-label="Commander"
             >
                <?php esc_html_e('Commander', 'pentasync'); ?>
            </a>
        </div>

    </div>

</header>
