<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================
DEFER JS
========================= */

function pentasync_defer_scripts($tag, $handle) {

    $scripts = [

        'swiper-js',
        'aos-js',
        'pentasync-main'

    ];

    if(in_array($handle, $scripts)) {

        return str_replace(
            ' src',
            ' defer src',
            $tag
        );
    }

    return $tag;
}

add_filter(
    'script_loader_tag',
    'pentasync_defer_scripts',
    10,
    2
);


/* =========================
PERFORMANCE & REMOVE WP EMOJIS
========================= */

/* Suppression emojis WP */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/* Lazy loading images */
add_filter('wp_lazy_loading_enabled', '__return_true');


/* =========================
REMOVE VERSION STRINGS
========================= */

function pentasync_remove_version_strings($src) {

    global $wp_version;

    $query_string = parse_url($src, PHP_URL_QUERY);

    if($query_string) {

        parse_str($query_string, $query);

        if(
            !empty($query['ver']) &&
            $query['ver'] === $wp_version
        ) {

            $src = remove_query_arg('ver', $src);

        }

    }

    return $src;
}

add_filter(
    'script_loader_src',
    'pentasync_remove_version_strings'
);

add_filter(
    'style_loader_src',
    'pentasync_remove_version_strings'
);

/* Remove WP block CSS */
function pentasync_remove_wp_block_library() {

    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');

}

add_action(
    'wp_enqueue_scripts',
    'pentasync_remove_wp_block_library',
    100
);
