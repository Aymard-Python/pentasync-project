<?php

if (!defined('ABSPATH')) {
    exit;
}

function pentasync_dashboard_page() {
?>

<div class="wrap">

    <h1>PentaSync Dashboard</h1>

    <p>
        Bienvenue sur PentaSync Premium Theme.
    </p>

    <div class="pentasync-dashboard-grid">

        <div class="pentasync-card">
            <h2>Version</h2>
            <p>1.0.0</p>
        </div>

        <div class="pentasync-card">
            <h2>Theme Status</h2>
            <p>Active</p>
        </div>

        <div class="pentasync-card">
            <h2>WooCommerce</h2>
            <p>
                <?php
                echo class_exists('WooCommerce')
                    ? 'Installed'
                    : 'Not Installed';
                ?>
            </p>
        </div>

    </div>

</div>

<?php
}