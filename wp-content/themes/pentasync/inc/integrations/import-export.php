<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================
PAGE IMPORT EXPORT
========================= */

function pentasync_import_export_page() {

?>

<div class="wrap">

    <h1>Import / Export PentaSync</h1>

    <p>
        Sauvegardez ou restaurez les paramètres du thème.
    </p>

    <hr>

    <h2>Exporter</h2>

    <a
        href="<?php echo esc_url(
            admin_url(
                'admin-post.php?action=pentasync_export_settings'
            )
        ); ?>"
        class="button button-primary"
    >
        Exporter les paramètres
    </a>

</div>

<?php
}

/* =========================
EXPORT SETTINGS
========================= */

function pentasync_export_settings() {

    if(!current_user_can('manage_options')) {
        wp_die('Accès refusé');
    }

    $settings = [

        'mods' => get_theme_mods(),

        'options' => [

            'pentasync_facebook' =>
                get_option('pentasync_facebook'),

            'pentasync_instagram' =>
                get_option('pentasync_instagram'),
        ]
    ];

    header('Content-disposition: attachment; filename=pentasync-settings.json');

    header('Content-type: application/json');

    echo wp_json_encode($settings);

    exit;
}

add_action(
    'admin_post_pentasync_export_settings',
    'pentasync_export_settings'
);

