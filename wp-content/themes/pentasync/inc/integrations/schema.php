<?php

if(!defined('ABSPATH')) {
    exist;
}

function pentasync_local_business_schema() {

    ?>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Restaurant",
      "name": "<?php bloginfo('name'); ?>",
      "telephone": "<?php echo get_theme_mod('phone_number'); ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo get_theme_mod('contact_address'); ?>"
      }
    }
    </script>

    <?php
}

add_action('wp_head', 'pentasync_local_business_schema');