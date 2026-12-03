<?php
/**
 * CONFIGURATION DU THÈME PENTASYNC
 */

if(!defined('ABSPATH')) {
    exit; // Correction du "exist;" ici
}

function pentasync_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('woocommerce');
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('custom-line-height');
    add_theme_support('elementor');

    // Gutenberg & Editor supports
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('custom-spacing');
    add_theme_support('custom-units');
    add_theme_support('appearance-tools');
    add_theme_support('custom-border');
    add_theme_support('link-color');

    // WooCommerce Gallery
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ]);

    register_nav_menus([
        'primary' => __('Menu Principal', 'pentasync'),
        'footer'  => __('Menu Pied de Page', 'pentasync')
    ]);

}
add_action('after_setup_theme', 'pentasync_setup');


/* =========================
CHILD THEME & TEXTDOMAIN
========================= */

function pentasync_child_theme_setup() {
    load_theme_textdomain(
        'pentasync',
        get_template_directory() . '/languages'
    );
}
add_action('after_setup_theme', 'pentasync_child_theme_setup');


/* =========================
    EDITOR STYLE
========================= */
function mytheme_editor_styles() {
    add_editor_style('assets/css/editor-style.css');
}
add_action('after_setup_theme', 'mytheme_editor_styles');


/* =========================
    ASSETS ENQUEUE
========================= */
function mytheme_assets() {
    $css_path = get_template_directory() . '/assets/css/style.css';
    $css_ver  = file_exists($css_path) ? filemtime($css_path) : '1.0.0';

    wp_enqueue_style(
        'theme-style',
        get_template_directory_uri() . '/assets/css/style.css',
        [],
        $css_ver
    );

    if ( class_exists( 'WooCommerce' ) ) {
        $woo_css_path = get_template_directory() . '/assets/css/woocommerce.css';
        $woo_css_ver  = file_exists($woo_css_path) ? filemtime($woo_css_path) : '1.0.0';

        wp_enqueue_style(
            'pentasync-woocommerce',
            get_template_directory_uri() . '/assets/css/woocommerce.css',
            ['theme-style'],
            $woo_css_ver
        );
    }
}
add_action('wp_enqueue_scripts', 'mytheme_assets');


/* =========================
    WOOCOMMERCE WHATSAPP BUTTON
========================= */
function pentasync_custom_woocommerce_button_whatsapp( $html, $product ) {
    if ( has_term( 'hotel-rooms', 'product_cat', $product->get_id() ) ) {
        global $wa_global; 
        if ( empty( $wa_global ) ) {
            $wa_global = "2376XXXXXXXX"; 
        }

        $message = "Bonjour, je souhaite réserver la chambre : " . get_the_title($product->get_id());
        $whatsapp_url = "https://wa.me/" . esc_attr($wa_global) . "?text=" . rawurlencode($message);

        $html = sprintf(
            '<a href="%s" class="button btn-hotel-whatsapp-loop">Réserver via <i class="fa-brands fa-whatsapp" style="font-size: 18px;"></i></a>',
            esc_url( $whatsapp_url )
        );
    }
    return $html;
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'pentasync_custom_woocommerce_button_whatsapp', 10, 2 );