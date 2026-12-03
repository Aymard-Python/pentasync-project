<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================
ADMIN FOOTER
========================= */

function pentasync_admin_footer() {

    echo 'PentaSync Theme — développé avec ❤️';
}

add_filter(
    'admin_footer_text',
    'pentasync_admin_footer'
);