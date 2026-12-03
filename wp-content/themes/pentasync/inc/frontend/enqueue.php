<?php
/**
 * SCRIPTS ET STYLES
 */

if(!defined('ABSPATH')) {
    exist;
}

function pentasync_scripts_loader() {

    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css'
    );

    wp_enqueue_style(
        'aos-css',
        'https://unpkg.com/aos@2.3.1/dist/aos.css'
    );


    /* =========================
    GOOGLE FONTS DYNAMIQUES
    ========================= */

    $heading_font = get_theme_mod('heading_font', 'Poppins');
    $body_font = get_theme_mod('body_font', 'Roboto');

    $fonts_url = 'https://fonts.googleapis.com/css2?family=' .
        str_replace(' ', '+', $heading_font) .
        ':wght@400;500;600;700&family=' .
        str_replace(' ', '+', $body_font) .
        ':wght@300;400;500;600&display=swap';

    wp_enqueue_style(
        'pentasync-google-fonts',
        $fonts_url,
        [],
        null
    );

    wp_enqueue_style(
        'pentasync-style',
        get_template_directory_uri() . '/assets/css/style.css',
        [],
        wp_get_theme()->get('Version')
    );

    wp_enqueue_style(
        'pentasync-style',
        get_stylesheet_uri(),
        [],
        PENTASYNC_VERSION
    );

    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [],
        null,
        true
    );

    wp_enqueue_script(
        'aos-js',
        'https://unpkg.com/aos@2.3.1/dist/aos.js',
        [],
        null,
        true
    );

    wp_enqueue_script(
        'pentasync-main',
        get_template_directory_uri() . '/assets/js/main.js',
        ['swiper-js', 'aos-js'],
        '1.0',
        true
    );

}
add_action('wp_enqueue_scripts', 'pentasync_scripts_loader');


/* =========================
REMOVE JQUERY MIGRATE
========================= */

function pentasync_remove_jquery_migrate($scripts) {

    if(!is_admin() && isset($scripts->registered['jquery'])) {

        $script = $scripts->registered['jquery'];

        if($script->deps) {

            $script->deps = array_diff(
                $script->deps,
                ['jquery-migrate']
            );
        }
    }
}

add_action(
    'wp_default_scripts',
    'pentasync_remove_jquery_migrate'
);