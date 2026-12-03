<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================
META DESCRIPTION
========================= */

function pentasync_meta_description() {

    if(is_front_page()) {

        $description = get_bloginfo('description');

    } elseif(is_singular()) {

        global $post;

        $description = wp_strip_all_tags(
            wp_trim_words(
                $post->post_content,
                30
            )
        );

    } else {

        $description = get_bloginfo('description');

    }

    echo '<meta name="description" content="' .
        esc_attr($description) .
    '">';
}

add_action('wp_head', 'pentasync_meta_description', 1);


/* =========================
OPEN GRAPH
========================= */

function pentasync_open_graph() {

    global $post;

    $title = wp_get_document_title();

    $description = get_bloginfo('description');

    $url = get_permalink();

    $image = '';

    if(is_singular() && has_post_thumbnail($post->ID)) {

        $image = get_the_post_thumbnail_url($post->ID, 'full');

    } else {

        $image = get_theme_mod('hero_image');

    }

    ?>

    <meta property="og:type" content="website">

    <meta property="og:title"
          content="<?php echo esc_attr($title); ?>">

    <meta property="og:description"
          content="<?php echo esc_attr($description); ?>">

    <meta property="og:url"
          content="<?php echo esc_url($url); ?>">

    <meta property="og:image"
          content="<?php echo esc_url($image); ?>">

    <?php
}

add_action('wp_head', 'pentasync_open_graph', 5);



/* =========================
TWITTER CARDS
========================= */

function pentasync_twitter_cards() {

    global $post;

    $title = wp_get_document_title();

    $description = get_bloginfo('description');

    $image = '';

    if(is_singular() && has_post_thumbnail($post->ID)) {

        $image = get_the_post_thumbnail_url($post->ID, 'full');

    } else {

        $image = get_theme_mod('hero_image');

    }

    ?>

    <meta name="twitter:card" content="summary_large_image">

    <meta name="twitter:title"
          content="<?php echo esc_attr($title); ?>">

    <meta name="twitter:description"
          content="<?php echo esc_attr($description); ?>">

    <meta name="twitter:image"
          content="<?php echo esc_url($image); ?>">

    <?php
}

add_action('wp_head', 'pentasync_twitter_cards', 6); 



/* =========================
SCHEMA LOCAL BUSINESS
========================= */

function pentasync_local_business_schema() {

    $schema = [

        "@context" => "https://schema.org",

        "@type" => "LocalBusiness",

        "name" => get_bloginfo('name'),

        "image" => get_theme_mod('hero_image'),

        "telephone" => get_theme_mod('phone_number'),

        "email" => get_theme_mod('contact_email'),

        "address" => [
            "@type" => "PostalAddress",
            "streetAddress" => get_theme_mod('contact_address'),
        ],

        "url" => home_url(),

    ];

    echo '<script type="application/ld+json">'
        . wp_json_encode($schema)
        . '</script>';
}

add_action('wp_head', 'pentasync_local_business_schema', 10);


/* =========================
PRELOAD GOOGLE FONTS
========================= */

function pentasync_preload_fonts() {

    echo '<link rel="preconnect"
          href="https://fonts.googleapis.com">';

    echo '<link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>';

}

add_action('wp_head', 'pentasync_preload_fonts', 0);