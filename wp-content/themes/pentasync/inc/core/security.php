<?php

/* =========================
BLOQUER ACCÈS DIRECT AUX FICHIERS
========================= */

if (!defined('ABSPATH')) {
    exit;
}

/* =========================
SUPPRIMER VERSION WORDPRESS
========================= */

remove_action('wp_head', 'wp_generator');


/* =========================
DÉSACTIVER XML-RPC
========================= */

add_filter('xmlrpc_enabled', '__return_false');

/* =========================
SUPPRIMER INFORMATIONS INUTILES
========================= */

remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');

/* =========================
MASQUER ERREURS LOGIN
========================= */

function pentasync_login_errors() {
    return 'Erreur de connexion.';
}

add_filter('login_errors', 'pentasync_login_errors');

/* =========================
LIMITER RÉVISIONS
========================= */

if (!defined('WP_POST_REVISIONS')) {
    define('WP_POST_REVISIONS', 5);
}