<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================
PAGE OPTIONS
========================= */

function pentasync_theme_options_page() {

?>

<div class="wrap">

    <h1>PentaSync — Options Globales</h1>

    <form method="post" action="options.php">

        <?php

        settings_fields('pentasync_options_group');

        do_settings_sections('pentasync-options');

        submit_button();

        ?>

    </form>

</div>

<?php

}

/* =========================
SETTINGS
========================= */

function pentasync_register_settings() {

    register_setting(
        'pentasync_options_group',
        'pentasync_facebook',
        [
            'sanitize_callback' => 'esc_url_raw'
        ]
    );

    register_setting(
        'pentasync_options_group',
        'pentasync_instagram',
        [
            'sanitize_callback' => 'esc_url_raw'
        ]
    );

    add_settings_section(
        'pentasync_social_section',
        'Réseaux sociaux',
        null,
        'pentasync-options'
    );

    add_settings_field(
        'pentasync_facebook',
        'Facebook URL',
        'pentasync_facebook_callback',
        'pentasync-options',
        'pentasync_social_section'
    );

    add_settings_field(
        'pentasync_instagram',
        'Instagram URL',
        'pentasync_instagram_callback',
        'pentasync-options',
        'pentasync_social_section'
    );
}

add_action(
    'admin_init',
    'pentasync_register_settings'
);

/* =========================
FIELDS
========================= */

function pentasync_facebook_callback() {

    $value = get_option('pentasync_facebook');

    ?>

    <input
        type="url"
        name="pentasync_facebook"
        value="<?php echo esc_attr($value); ?>"
        class="regular-text"
    >

    <?php
}

function pentasync_instagram_callback() {

    $value = get_option('pentasync_instagram');

    ?>

    <input
        type="url"
        name="pentasync_instagram"
        value="<?php echo esc_attr($value); ?>"
        class="regular-text"
    >

    <?php
}