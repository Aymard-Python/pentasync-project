<?php

if (!defined('ABSPATH')) {
    exit;
}

/* ==========================================================================
   1. DÉCLARATION DES FICHIERS DE DÉMO MULTI-NICHES (THÈME ENFANT)
   ========================================================================== */

function pentasync_import_files() {
    return [
        [
            'import_file_name'             => 'PentaSync - Démo Restaurant',
            'categories'                   => [ 'Restauration' ],
            'local_import_file'            => get_stylesheet_directory() . '/demo-data/resto/content.xml',
            'local_import_customizer_file' => get_stylesheet_directory() . '/demo-data/resto/customizer.dat',
            'import_preview_image_url'     => get_stylesheet_directory_uri() . '/demo-data/resto/screenshot.png',
            'preview_url'                  => 'https://pentasyncdemo.orbiteplus.com/',
            'import_notice'                => 'Installe la démo complète pour Restaurant avec intégration QR Code.',
        ],
        [
            'import_file_name'             => 'PentaSync - Démo Snack & Bar',
            'categories'                   => [ 'Restauration Fast-Food' ],
            'local_import_file'            => get_stylesheet_directory() . '/demo-data/snack/content.xml',
            'local_import_customizer_file' => get_stylesheet_directory() . '/demo-data/snack/customizer.dat',
            'import_preview_image_url'     => get_stylesheet_directory_uri() . '/demo-data/snack/screenshot.png',
            'preview_url'                  => 'https://pentasyncdemo.orbiteplus.com/pentasync-snack/',
            'import_notice'                => 'Installe le design dynamique conçu pour les Snacks.',
        ],
        [
            'import_file_name'             => 'PentaSync - Démo Hôtel & Motel',
            'categories'                   => [ 'Hôtellerie' ],
            'local_import_file'            => get_stylesheet_directory() . '/demo-data/hotel/content.xml',
            'local_import_customizer_file' => get_stylesheet_directory() . '/demo-data/hotel/customizer.dat',
            'import_preview_image_url'     => get_stylesheet_directory_uri() . '/demo-data/hotel/screenshot.png',
            'preview_url'                  => 'https://pentasyncdemo.orbiteplus.com/pentasync-hotel/',
            'import_notice'                => 'Installe la vitrine de présentation pour Hôtels et Motels.',
        ]
    ];
}
add_filter('pt-ocdi/import_files', 'pentasync_import_files');


/* ==========================================================================
   2. CONFIGURATION APRÈS IMPORTATION (PAGES & MENUS)
   ========================================================================== */

function pentasync_after_import_setup($selected_import) {

    $page_title    = '';
    $template_file = '';

    // 1. Ciblage précis selon la démo sélectionnée
    if ('PentaSync - Démo Restaurant' === $selected_import['import_file_name']) {
        $page_title    = 'Home Dark Resto';
        $template_file = 'page-templates/template-resto.php';
    } elseif ('PentaSync - Démo Snack & Bar' === $selected_import['import_file_name']) {
        $page_title    = 'Home Dark Snack';
        $template_file = 'page-templates/template-snack.php';
    } elseif ('PentaSync - Démo Hôtel & Motel' === $selected_import['import_file_name']) {
        $page_title    = 'Home Dark Hotel';
        $template_file = 'page-templates/template-hotel.php';
    }

    // 2. Recherche de la page correspondante
    if (!empty($page_title)) {
        $home_pages = get_posts([
            'post_type'      => 'page',
            'title'          => $page_title,
            'posts_per_page' => 1,
            'post_status'    => 'publish',
        ]);

        if (!empty($home_pages)) {
            $home = $home_pages[0];
            
            // Définit cette page spécifique comme Page d'accueil statique
            update_option('page_on_front', $home->ID);
            update_option('show_on_front', 'page');

            // Assigne le template du thème enfant
            if (!empty($template_file)) {
                update_post_meta($home->ID, '_wp_page_template', $template_file);
            }
        }
    }

    // 3. Attribution des menus
    $primary = get_term_by('name', 'Menu Principal', 'nav_menu');
    $footer  = get_term_by('name', 'Menu Pied de Page', 'nav_menu');

    set_theme_mod('nav_menu_locations', [
        'primary' => $primary ? $primary->term_id : 0,
        'footer'  => $footer ? $footer->term_id : 0,
    ]);
}
add_action('pt-ocdi/after_import', 'pentasync_after_import_setup');