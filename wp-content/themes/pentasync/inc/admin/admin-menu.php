<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================
MENU ADMIN PENTASYNC
========================= */

function pentasync_admin_menu() {

    add_menu_page(
        'PentaSync',
        'PentaSync',
        'manage_options',
        'pentasync-dashboard',
        'pentasync_dashboard_page',
        'dashicons-admin-customizer',
        2
    );

    add_submenu_page(
        'pentasync-dashboard',
        'Dashboard',
        'Dashboard',
        'manage_options',
        'pentasync-dashboard',
        'pentasync_dashboard_page'
    );

    add_submenu_page(
        'pentasync-dashboard',
        'Theme Options',
        'Theme Options',
        'manage_options',
        'pentasync-theme-options',
        'pentasync_theme_options_page'
    );

    add_submenu_page(
        'pentasync-dashboard',
        'Performance',
        'Performance',
        'manage_options',
        'pentasync-performance',
        'pentasync_performance_page'
    );

    add_submenu_page(
        'pentasync-dashboard',
        'SEO',
        'SEO',
        'manage_options',
        'pentasync-seo',
        'pentasync_seo_page'
    );

    add_submenu_page(
        'pentasync-dashboard',
        'Support',
        'Support',
        'manage_options',
        'pentasync-support',
        'pentasync_support_page'
    );
}

add_action('admin_menu', 'pentasync_admin_menu');