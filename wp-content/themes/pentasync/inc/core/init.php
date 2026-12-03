<?php

if(!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/inc/frontend/enqueue.php';
require_once get_template_directory() . '/inc/frontend/post-types.php';
require_once get_template_directory() . '/inc/frontend/taxonomies.php';
require_once get_template_directory() . '/inc/frontend/breadcrumbs.php';
require_once get_template_directory() . '/inc/frontend/seo.php';
require_once get_template_directory() . '/inc/frontend/seo-options.php';
require_once get_template_directory() . '/inc/frontend/theme-options.php';

require_once get_template_directory() . '/inc/admin/admin-menu.php';
require_once get_template_directory() . '/inc/admin/dashboard.php';
require_once get_template_directory() . '/inc/admin/admin-branding.php';
require_once get_template_directory() . '/inc/admin/support.php';

require_once get_template_directory() . '/inc/integrations/demo-import.php';
require_once get_template_directory() . '/inc/integrations/performance.php';
require_once get_template_directory() . '/inc/integrations/performance-options.php';
require_once get_template_directory() . '/inc/integrations/import-export.php';
require_once get_template_directory() . '/inc/integrations/required-plugin.php'; 

require_once get_template_directory() . '/inc/core/security.php';
require_once get_template_directory() . '/inc/core/helpers.php';
require_once get_template_directory() . '/inc/core/setup.php';

require_once get_template_directory() . '/inc/customizer/customizer.php';
