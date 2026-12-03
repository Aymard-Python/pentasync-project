<?php
/**
 * PERSONNALISATION ILLIMITÉE (CUSTOMIZER)
 */

if(!defined('ABSPATH')) {
    exit; // Corrigé : 'exit' au lieu de 'exist'
}

function pentasync_customize_register($wp_customize) {

    // --- COULEURS --- (Corrigé : Double slash pour le commentaire)
    $wp_customize->add_section('colors_settings', [
        'title' => 'Couleurs de la marque',
        'priority' => 20,
    ]);

    $wp_customize->add_setting('primary_color', ['default' => '#8B0000', 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', [
        'label' => 'Couleur Principale',
        'section' => 'colors_settings',
    ]));

    $wp_customize->add_setting('secondary_color', ['default' => '#111111', 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', [
        'label' => 'Couleur Secondaire',
        'section' => 'colors_settings',
    ]));

    $wp_customize->add_setting('text_color', ['default' => '#ffffff', 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'text_color', [
        'label' => 'Couleur du Texte',
        'section' => 'colors_settings',
    ]));


    /* =========================
    TYPOGRAPHY SETTINGS
    ========================= */

    $wp_customize->add_section('typography_settings', [
        'title' => 'Typographie',
        'priority' => 25,
    ]);

    /* Police Titres */
    $wp_customize->add_setting('heading_font', [
        'default' => 'Poppins',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('heading_font', [
        'label' => 'Police des Titres',
        'section' => 'typography_settings',
        'type' => 'select',
        'choices' => [
            'Poppins' => 'Poppins',
            'Montserrat' => 'Montserrat',
            'Roboto' => 'Roboto',
            'Oswald' => 'Oswald',
            'Playfair Display' => 'Playfair Display',
        ]
    ]);

    /* Police Texte */
    $wp_customize->add_setting('body_font', [
        'default' => 'Roboto',
        'sanitize_callback' => 'sanitize_text_field'
    ]);

    $wp_customize->add_control('body_font', [
        'label' => 'Police du Texte',
        'section' => 'typography_settings',
        'type' => 'select',
        'choices' => [
            'Roboto' => 'Roboto',
            'Open Sans' => 'Open Sans',
            'Lato' => 'Lato',
            'Poppins' => 'Poppins',
            'Nunito' => 'Nunito',
        ]
    ]);


    // --- SECTION 1 : HERO SLIDES (SLIDE DE 4 INFOS) ---
    $wp_customize->add_section('hero_slides_section', [
        'title' => '1. Hero Slides (Accueil)',
        'priority' => 25,
    ]);

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("hero_slide_img_$i");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "hero_slide_img_$i", [
            'label' => "Image Slide $i",
            'section' => 'hero_slides_section',
        ]));

        $wp_customize->add_setting("hero_slide_txt_$i", ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control("hero_slide_txt_$i", [
            'label' => "Texte Slide $i",
            'section' => 'hero_slides_section',
            'type' => 'text',
        ]);
    }

    // --- SECTION 2 : INTERACTIVE TABS (MOT DE X, HISTORIQUE, ETC.) ---
    $wp_customize->add_section('interactive_tabs_section', [
        'title' => '2. Onglets Interactifs (Accueil)',
        'priority' => 26,
    ]);

    $tabs = [
        'tab1' => 'Mot de X',
        'tab2' => 'Hiérarchie',
        'tab3' => 'Historique',
        'tab4' => 'Projet'
    ];

    foreach ($tabs as $key => $label) {
        // Nom de l'onglet
        $wp_customize->add_setting("tab_title_$key", ['default' => $label, 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control("tab_title_$key", [
            'label' => "Titre de l'onglet - $label",
            'section' => 'interactive_tabs_section',
            'type' => 'text',
        ]);

        // Photo associée
        $wp_customize->add_setting("tab_img_$key");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "tab_img_$key", [
            'label' => "Photo pour $label",
            'section' => 'interactive_tabs_section',
        ]));

        // Contenu / Texte
        $wp_customize->add_setting("tab_desc_$key", ['default' => '', 'sanitize_callback' => 'sanitize_textarea_field']);
        $wp_customize->add_control("tab_desc_$key", [
            'label' => "Description pour $label",
            'section' => 'interactive_tabs_section',
            'type' => 'textarea',
        ]);
    }

    // --- SECTION 3 : NOS SERVICES ---
    $wp_customize->add_section('services_section', [
        'title' => '3. Section Services (Accueil)',
        'priority' => 27,
    ]);

    $wp_customize->add_setting('services_main_title', ['default' => 'Services', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('services_main_title', [
        'label' => 'Titre Principal Section Services',
        'section' => 'services_section',
    ]);

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("service_icon_$i", ['default' => 'fa-solid fa-star', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control("service_icon_$i", [
            'label' => "Icône Service $i (Classe FontAwesome)",
            'section' => 'services_section',
        ]);

        $wp_customize->add_setting("service_title_$i", ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control("service_title_$i", [
            'label' => "Titre Court Service $i",
            'section' => 'services_section',
        ]);

        $wp_customize->add_setting("service_desc_$i", ['default' => '', 'sanitize_callback' => 'sanitize_textarea_field']);
        $wp_customize->add_control("service_desc_$i", [
            'label' => "Texte Court Service $i",
            'section' => 'services_section',
            'type' => 'textarea',
        ]);
    }


    // --- SECTION : HERO (DÉTAILLÉE) ---
    $wp_customize->add_section('hero_section', ['title' => 'Hero Section (Accueil)', 'priority' => 30]);

    // Image de fond
    $wp_customize->add_setting('hero_image');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_image', [
        'label' => 'Grande Image de Fond',
        'section' => 'hero_section',
    ]));

    // Titres et Textes (Individuels pour plus de liberté)
    $hero_texts = [
        'hero_title' => 'Titre principal',
        'hero_subtitle' => 'Sous-titre (H2)',
        'hero_text' => 'Texte de présentation',
        'hero_btn_text' => 'Texte Bouton 1',
        'hero_btn_url' => 'Lien Bouton 1',
        'hero_btn_2_text' => 'Texte Bouton 2',
        'hero_btn_2_url' => 'Lien Bouton 2',
    ];

    foreach($hero_texts as $id => $label) {
        $wp_customize->add_setting($id, ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'hero_section',
            'type' => (strpos($id, 'text') !== false && strpos($id, 'btn') === false) ? 'textarea' : 'text',
        ]);
    }


    // --- TITLE : TITRE DES SOUS-SECTION ---
    $wp_customize->add_section('title_setting', [
        'title' => 'Titre Sections (Accueil)',
        'priority' => 33
    ]);

    $title = [
        'title_service' => 'Titre-service(H2)',
        'title_produit' => 'Titre-produit(H2)',
    ];

    foreach($title as $id => $label) {
        $wp_customize->add_setting($id, [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field'
        ]);

        $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'title_setting',
            'type' => 'text'
        ]);
    }

    // --- SECTION : INFOS DE CONTACT ---
    $wp_customize->add_section('contact_settings', ['title' => 'Infos de Contact', 'priority' => 35]);
    
    $contact_map = [
        'phone_number' => 'Téléphone',
        'whatsapp_number' => 'Numéro WhatsApp (ex: 2376...)',
        'contact_email' => 'Email de contact',
        'contact_address' => 'Adresse physique',
        'opening_hours' => 'Horaires d\'ouverture',
        'google_map_url' => 'Iframe Google Maps (Lien)'
    ];

    foreach($contact_map as $id => $label) {
        $wp_customize->add_setting($id, ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($id, ['label' => $label, 'section' => 'contact_settings']);
    }

    /* =========================
    SECTION ABOUT ACCUEIL
    ========================= */

    $wp_customize->add_section('about_section', [
        'title' => 'Section À Propos (Accueil)',
        'priority' => 32,
    ]);

    /* IMAGE ABOUT */
    $wp_customize->add_setting('about_image');

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'about_image',
            [
                'label' => 'Image Section About',
                'section' => 'about_section',
            ]
        )
    );

    /* TEXTES ABOUT */

    $about_fields = [
        'about_subtitle' => 'Petit titre',
        'about_title' => 'Grand titre',
        'about_first_text' => 'Premier paragraphe',
        'about_second_text' => 'Second paragraphe',
        'about_feature_1' => 'Point fort 1',
        'about_feature_2' => 'Point fort 2',
        'about_feature_3' => 'Point fort 3',
        'about_contact_btn' => 'Texte bouton Contact',
        'about_product_btn' => 'Texte bouton Boutique',
    ];

    foreach($about_fields as $id => $label) {
        $wp_customize->add_setting($id, [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field'
        ]);

        $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'about_section',
            'type' => 'text'
        ]);
    }


    /* =========================
    CTA SETTINGS
    ========================= */
    $wp_customize->add_section('cta_banner', [
        'title' => 'Bannière(Accueil)',
        'priority' => 32
    ]);

    $wp_customize->add_setting('cta_image');

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'cta_image',
            [
                'label' => 'Bannière Image',
                'section' => 'cta_banner'
            ]
        )
    );

    $wp_customize->add_setting('cta_video', [
        'default' => '',
        'sanitize_callback' => 'esc_url_raw'
    ]);

    $wp_customize->add_control('cta_video', [
        'label' => 'Insérer Lien Vidéo',
        'section' => 'cta_banner',
        'type' => 'url'
    ]);

    $cta_field = [
        'cta_subtitle' => 'Sous-titre',
        'cta_paragraph' => 'Paragraphe',
        'cta_button' => 'Text bouton',
    ];

    foreach($cta_field as $id => $label) {
        $wp_customize->add_setting($id, [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field'
        ]);

        $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'cta_banner',
            'type' => 'text'
        ]);
    }

    /* =========================
    CONTACT PAGE
    ========================= */

    $wp_customize->add_section('pentasync_contact', [
        'title' => __('Page Contact', 'pentasync'),
        'priority' => 30,
    ]);

    $contact_fields = [
        'contact_subtitle' => 'Petit titre',
        'contact_title' => 'Grand titre',
        'contact_first_text' => 'Premier paragraphe',
        'contact_second_text' => 'Second paragraphe',
    ];

    foreach($contact_fields as $id => $label) {
        $wp_customize->add_setting($id, [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
       ]);

       $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'pentasync_contact',
            'type' => 'text'
        ]);
    }

    // Corrigé : Changement de l'identifiant pour éviter un conflit avec l'ID de section 'pentasync_contact'
    $wp_customize->add_setting('pentasync_contact_label_default', [
        'default' => 'CONTACT & RÉSERVATION',
        'sanitize_callback' => 'sanitize_text_field',
    ]);


    /* =========================
    SERVICE PAGE
    ========================= */

    $wp_customize->add_section('pentasync_services', [
        'title' => __('Page Service', 'pentasync'),
        'priority' => 30,
    ]);

    $service_fields = [
        'service_subtitle' => 'Petit titre',
        'service_title' => 'Grand titre',
        'service_first_text' => 'Premier paragraphe',
    ];

    foreach($service_fields as $id => $label) {
        $wp_customize->add_setting($id, [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
       ]);

       $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'pentasync_services',
            'type' => 'text'
        ]);
    }

    // Corrigé : Changement de l'identifiant pour éviter les doublons et les conflits
    $wp_customize->add_setting('pentasync_services_label_default', [
        'default' => 'CONTACT & RÉSERVATION',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    /* =========================
    BOUTIQUE PAGE
    ========================= */

    $wp_customize->add_section('pentasync_boutique', [
        'title' => __('Page Boutique (Personnalisée)', 'pentasync'),
        'priority' => 30,
    ]);

    $boutique_fields = [
        'boutique_title' => 'Grand titre',
        'boutique_text' => 'paragraphe',
    ];

    foreach($boutique_fields as $id => $label) {
        $wp_customize->add_setting($id, [
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
       ]);

       $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'pentasync_boutique',
            'type' => 'text'
       ]);
    }


    // --- SECTION 4 : NOS PRODUITS ---
    $wp_customize->add_section('products_section', [
        'title' => '4. Section Produits (Accueil)',
        'priority' => 28,
    ]);

    $wp_customize->add_setting('products_main_title', ['default' => 'Nos Produits', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('products_main_title', [
        'label' => 'Titre Principal Section Produits',
        'section' => 'products_section',
    ]);

    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("product_img_$i");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "product_img_$i", [
            'label' => "Photo Produit $i",
            'section' => 'products_section',
        ]));

        $wp_customize->add_setting("product_desc_$i", ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control("product_desc_$i", [
            'label' => "Description Produit $i",
            'section' => 'products_section',
        ]);

        $wp_customize->add_setting("product_price_$i", ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control("product_price_$i", [
            'label' => "Montant/Prix Produit $i",
            'section' => 'products_section',
        ]);
    }

    /* ==========================================================================
   SECTION PARTENAIRES
   ========================================================================== */
$wp_customize->add_section('partners_section', [
    'title' => __('5. Section Partenaires', 'pentasync'),
    'priority' => 50,
]);

// Titre d'introduction
$wp_customize->add_setting('partners_main_title', [
    'default' => 'Ils nous font confiance',
    'sanitize_callback' => 'sanitize_text_field',
]);
$wp_customize->add_control('partners_main_title', [
    'label' => __('Texte d\'introduction', 'pentasync'),
    'section' => 'partners_section',
    'type' => 'text',
]);

// Boucle pour l'ajout des 6 logos
for ($i = 1; $i <= 6; $i++) {
    $wp_customize->add_setting("partner_logo_$i", [
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "partner_logo_$i", [
        'label' => __("Logo du Partenaire $i", 'pentasync'),
        'section' => 'partners_section',
    ]));
}

/* ==========================================================================
   SECTION FAQ
   ========================================================================== */
$wp_customize->add_section('faq_section', [
    'title'    => __('6. Section FAQ', 'pentasync'),
    'priority' => 60,
]);

// Titres
$wp_customize->add_setting('faq_subtitle', ['default' => 'FAQ', 'sanitize_callback' => 'sanitize_text_field']);
$wp_customize->add_control('faq_subtitle', ['label' => __('Surtitre', 'pentasync'), 'section' => 'faq_section', 'type' => 'text']);

$wp_customize->add_setting('faq_main_title', ['default' => 'Frequently asked questions', 'sanitize_callback' => 'sanitize_text_field']);
$wp_customize->add_control('faq_main_title', ['label' => __('Titre Principal', 'pentasync'), 'section' => 'faq_section', 'type' => 'text']);

// Génération des champs pour 6 questions/réponses
for ($i = 1; $i <= 6; $i++) {
    // Question
    $wp_customize->add_setting("faq_question_$i", ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control("faq_question_$i", [
        'label'   => __("Question $i", 'pentasync'),
        'section' => 'faq_section',
        'type'    => 'text'
    ]);

    // Réponse
    $wp_customize->add_setting("faq_answer_$i", ['default' => '', 'sanitize_callback' => 'textarea_sanitize_text']);
    $wp_customize->add_control("faq_answer_$i", [
        'label'   => __("Réponse $i", 'pentasync'),
        'section' => 'faq_section',
        'type'    => 'textarea'
    ]);
}

function textarea_sanitize_text($input) {
    return sanitize_textarea_field($input);
}

    // --- AUTRES SECTIONS (HÉRITÉES) ---
    $wp_customize->add_section('footer_settings', [
        'title' => 'Footer / Pied de page',
        'priority' => 40,
    ]);

    $footer_fields = [
        'footer_description' => 'Description footer',
        'facebook_url'       => 'Lien Facebook',
        'instagram_url'      => 'Lien Instagram',
        'footer_whatsapp'    => 'Lien Whatsapp du Footer',
        'footer_phone'       => 'Téléphone du Footer',
        'footer_hours'       => 'Horaire d\'ouverture du Footer',
        'footer_copyright'   => 'Texte copyright',
    ];

    foreach($footer_fields as $id => $label) {
        $wp_customize->add_setting($id, ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($id, ['label' => $label, 'section' => 'footer_settings', 'type' => 'text']);
    }

    $wp_customize->add_setting('legal_page', ['default' => '', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control('legal_page', [
        'label' => 'Mentions légales',
        'section' => 'footer_settings',
        'type' => 'dropdown-pages'
    ]);

    $wp_customize->add_setting('privacy_page', ['default' => '', 'sanitize_callback' => 'absint']);
    $wp_customize->add_control('privacy_page', [
        'label' => 'Politique de confidentialité',
        'section' => 'footer_settings',
        'type' => 'dropdown-pages'
    ]);

}
add_action('customize_register', 'pentasync_customize_register');