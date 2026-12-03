<?php

if (!defined('ABSPATH')) {
    exit;
}

/* =========================
CHARGEMENT CSS & JS PARENT + CHILD
========================= */

function pentasync_child_enqueue_styles() {

    // Chargement du style du thème parent
    wp_enqueue_style(
        'pentasync-parent-style',
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme('pentasync')->get('Version')
    );

    // Chargement du style principal du thème enfant
    wp_enqueue_style(
        'pentasync-child-style',
        get_stylesheet_uri(),
        ['pentasync-parent-style'],
        wp_get_theme()->get('Version')
    );

    /* ==========================================================================
       CHARGEMENT CONDITIONNEL DES STYLES ET SCRIPTS POUR LES DÉMOS & WOOCOMMERCE
       ========================================================================== */

    // Démo Hôtel
    if ( is_page_template( 'page-templates/template-hotel.php' ) || is_shop() || is_product_category() || is_product() ) {
        
        // CSS
        wp_enqueue_style(
            'penta-demo-hotel',
            get_stylesheet_directory_uri() . '/css/demo-hotel.css',
            ['pentasync-child-style'],
            wp_get_theme()->get('Version')
        );

        // JS du panier Hôtel
        wp_enqueue_script(
            'penta-hotel-cart-js',
            get_stylesheet_directory_uri() . '/js/hotel-cart.js',
            ['jquery'],
            wp_get_theme()->get('Version'),
            true
        );

        // --- INJECTION DES VARIABLES PHP DANS JS (HÔTEL) ---
        $wa_global       = get_theme_mod('whatsapp_number', '237600000000');
        $currency_symbol = function_exists('get_woocommerce_currency_symbol') ? get_woocommerce_currency_symbol() : 'FCFA';

        $default_hotel_booking_msg = "🛎️ *DEMANDE DE RÉSERVATION DIRECTE*\n\n📅 *Date d'arrivée :* {checkin}\n📅 *Date de départ :* {checkout}\n🏨 *Type d'hébergement :* {room_type}\n🔑 *Nombre de chambres :* {rooms_count}\n👥 *Occupants :* {guests}";
        $default_hotel_cart_msg    = "🛎️ *NOUVELLE DEMANDE DE RÉSERVATION HÔTEL (PANIER)*\n----------------------------------\n{items}\n----------------------------------\n💰 *Total estimé :* {total}";

        $wa_hotel_booking_msg = get_theme_mod('hotel_wa_booking_message', $default_hotel_booking_msg);
        $wa_hotel_cart_msg    = get_theme_mod('hotel_wa_cart_message', $default_hotel_cart_msg);

        wp_localize_script(
            'penta-hotel-cart-js',
            'pentaHotelData',
            array(
                'waNumber'       => esc_js($wa_global),
                'currencySymbol' => esc_js($currency_symbol),
                'msgBooking'     => esc_js($wa_hotel_booking_msg),
                'msgCart'        => esc_js($wa_hotel_cart_msg),
            )
        );
    }

    // Démo Resto
    if ( is_page_template( 'page-templates/template-resto.php' ) ) {
        
        // CSS
        wp_enqueue_style(
            'penta-demo-resto',
            get_stylesheet_directory_uri() . '/css/demo-resto.css',
            ['pentasync-child-style'],
            wp_get_theme()->get('Version')
        );

        // JS du panier Resto
        wp_enqueue_script(
            'penta-resto-cart-js',
            get_stylesheet_directory_uri() . '/js/resto-cart.js',
            ['jquery'],
            wp_get_theme()->get('Version'),
            true
        );

        // --- INJECTION DES VARIABLES PHP DANS JS (RESTO) ---
        $wa_global = get_theme_mod('whatsapp_number', '237600000000');
        $currency_symbol = function_exists('get_woocommerce_currency_symbol') ? get_woocommerce_currency_symbol() : 'FCFA';

        $default_order_msg = "🍽️ *NOUVELLE COMMANDE (EN LIGNE)*\n----------------------------------\n{items}----------------------------------\n💰 *Total estimé :* {total}\n\n_(Vous pouvez ajouter une précision ou modifier les quantités avant d'envoyer)_";
        $default_booking_msg = "🥂 *DEMANDE DE RÉSERVATION DE TABLE*\n----------------------------------\n👤 *Nom :* {name}\n📞 *Téléphone :* {phone}\n👥 *Couverts :* {guests}\n📅 *Date :* {date}\n🕒 *Heure :* {time}\n📝 *Note :* {note}\n----------------------------------";

        $wa_order_msg   = get_theme_mod('resto_wa_order_message', $default_order_msg);
        $wa_booking_msg = get_theme_mod('resto_wa_booking_message', $default_booking_msg);

        wp_localize_script(
            'penta-resto-cart-js', 
            'restoCartSettings', 
            array(
                'whatsappNumber' => esc_js($wa_global),
                'currencySymbol' => esc_js($currency_symbol),
                'msgOrder'       => esc_js($wa_order_msg),
                'msgBooking'     => esc_js($wa_booking_msg),
            )
        );
    }

    // Démo Snack & Traiteur
    if ( is_page_template( 'page-templates/template-snack.php' ) ) {
        
        // CSS
        wp_enqueue_style(
            'penta-demo-snack',
            get_stylesheet_directory_uri() . '/css/demo-snack.css',
            ['pentasync-child-style'],
            wp_get_theme()->get('Version')
        );

        // --- INJECTION DES VARIABLES PHP DANS JS (SNACK) ---
        $wa_global = get_theme_mod('whatsapp_number', '237600000000');
        $default_snack_booking_msg = "✨ *NOUVELLE RÉSERVATION TRAITEUR* ✨\n----------------------------------\n👤 *Nom :* {name}\n📍 *Lieu :* {location}\n📞 *Téléphone :* {phone}\n✉️ *Email :* {email}\n📅 *Date :* {date}\n🕒 *Heure :* {time}\n----------------------------------";
        $wa_snack_booking_msg = get_theme_mod('snack_wa_booking_message', $default_snack_booking_msg);

        wp_localize_script(
            'pentasync-child-style',
            'pentaSnackData',
            array(
                'waNumber'   => esc_js($wa_global),
                'msgBooking' => esc_js($wa_snack_booking_msg),
            )
        );
    }
}

add_action(
    'wp_enqueue_scripts',
    'pentasync_child_enqueue_styles'
);

/* ==========================================================================
   MODIFICATION DU BOUTON BOUTIQUE & INJECTION PANIER HÔTEL SUR WOOCOMMERCE
   ========================================================================== */

remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
add_action( 'woocommerce_after_shop_loop_item', 'pentasync_custom_hotel_loop_button', 10 );

function pentasync_custom_hotel_loop_button() {
    global $product;

    if ( ! $product ) {
        return;
    }

    $product_id  = $product->get_id();
    $clean_title = get_the_title( $product_id );
    $price       = $product->get_price();

    $image_id  = $product->get_image_id();
    $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : wc_placeholder_img_src();

    ?>
    <div class="room-actions-btn" style="margin-top: 10px;">
        <button type="button" 
                class="btn-room-book btn-add-hotel-cart-js" 
                data-id="<?php echo esc_attr( $product_id ); ?>" 
                data-title="<?php echo esc_attr( $clean_title ); ?>" 
                data-price="<?php echo esc_attr( $price ); ?>"
                data-image="<?php echo esc_url( $image_url ); ?>">
            Réservation <i class="fa-solid fa-cart-plus"></i>
        </button>
    </div>
    <?php
}

add_action( 'wp_footer', 'pentasync_inject_hotel_cart_on_shop_pages' );

function pentasync_inject_hotel_cart_on_shop_pages() {
    if ( ( is_shop() || is_product_category() || is_product() ) && ! is_page_template( 'page-templates/template-hotel.php' ) ) {
        $wa_global = get_theme_mod('whatsapp_number', '237600000000');
        ?>
        <div id="penta-cart-bar" style="display:none; position:fixed; bottom:25px; left:50%; transform:translateX(-50%); width:90%; max-width:550px; background:#111; color:#fff; padding:12px 20px; border-radius:50px; justify-content:space-between; align-items:center; z-index:9998; box-shadow:0 10px 30px rgba(0,0,0,0.5); border:1px solid #333;">
            <div id="open-cart-modal" style="display:flex; align-items:center; gap:12px; cursor:pointer;">
                <span id="cart-count" style="background:#ffb703; color:#000; font-weight:bold; width:35px; height:35px; border-radius:50%; display:flex; align-items:center; justify-content:center;">0</span>
                <div>
                    <strong style="display:block; font-size:14px;" id="cart-total-text">0 FCFA</strong>
                    <span style="font-size:11px; color:#aaa;">Voir le détail des réservations <i class="fa-solid fa-chevron-up"></i></span>
                </div>
            </div>
            <div style="display:flex; gap:10px; align-items:center;">
                <button id="btn-clear-cart" title="Vider le panier" style="background:rgba(255,255,255,0.1); color:#ff4d4d; border:none; width:38px; height:38px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:0.3s;">
                    <i class="fa-solid fa-trash"></i>
                </button>
                <button id="btn-send-whatsapp-cart" style="background:#25D366; color:#fff; border:none; padding:10px 18px; border-radius:30px; font-weight:bold; cursor:pointer; display:flex; align-items:center; gap:8px;">
                    Réserver <i class="fa-brands fa-whatsapp" style="font-size:16px;"></i>
                </button>
            </div>
        </div>

        <div id="penta-cart-modal" class="cart-modal">
            <div class="cart-modal-content">
                <div class="cart-modal-header">
                    <h3><i class="fa-solid fa-hotel"></i> Vos Réservations</h3>
                    <span id="close-cart-modal" class="cart-modal-close">&times;</span>
                </div>
                <div id="cart-items-container" class="cart-items-body"></div>
                <div class="cart-modal-footer">
                    <button id="btn-empty-cart-modal" class="btn-clear-all"><i class="fa-solid fa-trash"></i> Vider le panier</button>
                    <div class="cart-modal-total">
                        <span>Total Estimé :</span>
                        <strong id="modal-cart-total">0 FCFA</strong>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}

/* ==========================================================================
   EXTENSION DU CUSTOMIZER POUR LA DÉMO RESTO, HOTEL & SNACK (THÈME ENFANT)
   ========================================================================== */

function pentasync_child_customize_register($wp_customize) {

    $wp_customize->add_panel('pentasync_demos_panel', [
        'title' => 'PentaSync - Gestion des Démos',
        'description' => 'Gérez les contenus spécifiques de vos pages de démonstrations.',
        'priority' => 31,
    ]);

    // SECTION : RESTO
    $wp_customize->add_section('resto_hero_section', [
        'title' => 'Démo Resto : Bannière & Textes',
        'panel' => 'pentasync_demos_panel',
    ]);

    $wp_customize->add_setting('resto_hero_img');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'resto_hero_img', [
        'label' => 'Image Principale (Cercle Hero)',
        'section' => 'resto_hero_section',
    ]));

    $resto_general_texts = [
        'resto_hero_title' => 'Titre Hero',
        'resto_hero_desc' => 'Description Hero',
        'resto_about_title' => 'Grand Titre Section À Propos',
        'resto_about_desc' => 'Texte de présentation À Propos',
    ];
    foreach($resto_general_texts as $id => $label) {
        $wp_customize->add_setting($id, ['default' => '', 'sanitize_callback' => 'wp_kses_post']);
        $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'resto_hero_section',
            'type' => (strpos($id, 'desc') !== false) ? 'textarea' : 'text',
        ]);
    }

    $wp_customize->add_setting('resto_about_img_main');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'resto_about_img_main', [
        'label' => 'À Propos : Image Principale',
        'section' => 'resto_hero_section',
    ]));

    $wp_customize->add_setting('resto_about_img_sub');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'resto_about_img_sub', [
        'label' => 'À Propos : Image Secondaire (Petite)',
        'section' => 'resto_hero_section',
    ]));

    // SECTION : RESTO HISTOIRE & STATS
    $wp_customize->add_section('resto_history_section', [
        'title' => 'Démo Resto : Notre Histoire & Stats',
        'panel' => 'pentasync_demos_panel',
    ]);

    $wp_customize->add_setting('resto_history_chef_img');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'resto_history_chef_img', [
        'label' => 'Image du Chef / Cuisine',
        'section' => 'resto_history_section',
    ]));

    $resto_history_fields = [
        'resto_hist_title' => 'Grand Titre Histoire',
        'resto_hist_p' => 'Paragraphe Histoire',
        'resto_bar1_label' => 'Barre 1 : Label', 'resto_bar1_val' => 'Barre 1 : Pourcentage (ex: 92%)',
        'resto_bar2_label' => 'Barre 2 : Label', 'resto_bar2_val' => 'Barre 2 : Pourcentage (ex: 85%)',
        'resto_bar3_label' => 'Barre 3 : Label', 'resto_bar3_val' => 'Barre 3 : Pourcentage (ex: 96%)',
        'resto_stat1_val' => 'Stat 1 : Chiffre', 'resto_stat1_lbl' => 'Stat 1 : Texte',
        'resto_stat2_val' => 'Stat 2 : Chiffre', 'resto_stat2_lbl' => 'Stat 2 : Texte',
        'resto_stat3_val' => 'Stat 3 : Chiffre', 'resto_stat3_lbl' => 'Stat 3 : Texte',
    ];
    foreach($resto_history_fields as $id => $label) {
        $wp_customize->add_setting($id, ['default' => '', 'sanitize_callback' => 'wp_kses_post']);
        $wp_customize->add_control($id, [
            'label' => $label,
            'section' => 'resto_history_section',
            'type' => (strpos($id, '_p') !== false) ? 'textarea' : 'text',
        ]);
    }

    // SECTION : RESTO HORAIRES & MEDIA
    $wp_customize->add_section('resto_hours_section', [
        'title' => 'Démo Resto : Médias & Horaires',
        'panel' => 'pentasync_demos_panel',
    ]);

    $wp_customize->add_setting('resto_menu_ambiance_img');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'resto_menu_ambiance_img', [
        'label' => 'Menu Card : Image d\'ambiance (Droite)',
        'section' => 'resto_hours_section',
    ]));

    $wp_customize->add_setting('resto_hours_video_bg');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'resto_hours_video_bg', [
        'label' => 'Horaires : Image de fond (Arrière-plan Vidéo)',
        'section' => 'resto_hours_section',
    ]));

    $wp_customize->add_setting('resto_reservation_bg');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'resto_reservation_bg', [
        'label' => 'Réservation : Image de fond (Gauche)',
        'section' => 'resto_hours_section',
    ]));

    $wp_customize->add_setting('resto_hours_video_url', ['default' => '', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('resto_hours_video_url', [
        'label' => 'Lien de la vidéo Pop-up',
        'section' => 'resto_hours_section',
        'type' => 'url'
    ]);

    $resto_hours_fields = [
        'resto_h_line1' => 'Ligne 1 (ex: Lundi - Vendredi : 10:00 AM - 11:00 PM)',
        'resto_h_line2' => 'Ligne 2 (ex: Samedi : 09:00 AM - 12:00 AM)',
        'resto_h_line3' => 'Ligne 3 (ex: Dimanche : 09:00 AM - 11:00 PM)',
        'resto_h_line4' => 'Ligne 4 (ex: Jours Fériés : 11:00 AM - 09:00 PM)',
    ];
    foreach($resto_hours_fields as $id => $label) {
        $wp_customize->add_setting($id, ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($id, ['label' => $label, 'section' => 'resto_hours_section']);
    }

    // SECTION : RESTO MESSAGES WHATSAPP
    $wp_customize->add_section('resto_whatsapp_messages_section', [
        'title'    => 'Démo Resto : Messages WhatsApp',
        'panel'    => 'pentasync_demos_panel',
        'priority' => 10,
    ]);

    $default_order_msg = "🍽️ *NOUVELLE COMMANDE (EN LIGNE)*\n----------------------------------\n{items}----------------------------------\n💰 *Total estimé :* {total}\n\n_(Vous pouvez ajouter une précision ou modifier les quantités avant d'envoyer)_";
    $wp_customize->add_setting('resto_wa_order_message', [
        'default'           => $default_order_msg,
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('resto_wa_order_message', [
        'label'       => 'Modèle de Message : Commande (Panier)',
        'description' => 'Variables disponibles : {items} (liste des produits) et {total} (prix total).',
        'section'     => 'resto_whatsapp_messages_section',
        'type'        => 'textarea',
    ]);

    $default_booking_msg = "🥂 *DEMANDE DE RÉSERVATION DE TABLE*\n----------------------------------\n👤 *Nom :* {name}\n📞 *Téléphone :* {phone}\n👥 *Couverts :* {guests}\n📅 *Date :* {date}\n🕒 *Heure :* {time}\n📝 *Note :* {note}\n----------------------------------";
    $wp_customize->add_setting('resto_wa_booking_message', [
        'default'           => $default_booking_msg,
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('resto_wa_booking_message', [
        'label'       => 'Modèle de Message : Réservation de Table',
        'description' => 'Variables disponibles : {name}, {phone}, {guests}, {date}, {time}, {note}.',
        'section'     => 'resto_whatsapp_messages_section',
        'type'        => 'textarea',
    ]);

    // SECTION : RESTO FAVORIS
    $wp_customize->add_section('resto_favorites_section', [
        'title' => 'Démo Resto : Les Favoris (Produits)',
        'panel' => 'pentasync_demos_panel',
    ]);

    $wp_customize->add_setting('resto_fav_subtitle', ['default' => 'Customer Favorites', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('resto_fav_subtitle', [
        'label' => 'Petit sous-titre',
        'section' => 'resto_favorites_section',
    ]);

    $wp_customize->add_setting('resto_fav_title', ['default' => 'Our Delicious Fast <span class="text-highlight">Foods</span>', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('resto_fav_title', [
        'label' => 'Grand titre',
        'section' => 'resto_favorites_section',
    ]);

    // SECTION : HOTEL MESSAGES WHATSAPP
    $wp_customize->add_section('hotel_whatsapp_messages_section', [
        'title'    => 'Démo Hôtel : Messages WhatsApp',
        'panel'    => 'pentasync_demos_panel',
        'priority' => 15,
    ]);

    $default_hotel_booking_msg = "🛎️ *DEMANDE DE RÉSERVATION DIRECTE*\n\n📅 *Date d'arrivée :* {checkin}\n📅 *Date de départ :* {checkout}\n🏨 *Type d'hébergement :* {room_type}\n🔑 *Nombre de chambres :* {rooms_count}\n👥 *Occupants :* {guests}";
    $wp_customize->add_setting('hotel_wa_booking_message', [
        'default'           => $default_hotel_booking_msg,
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('hotel_wa_booking_message', [
        'label'       => 'Modèle de Message : Réservation Rapide',
        'description' => 'Variables disponibles : {checkin}, {checkout}, {room_type}, {rooms_count}, {guests}.',
        'section'     => 'hotel_whatsapp_messages_section',
        'type'        => 'textarea',
    ]);

    $default_hotel_cart_msg = "🛎️ *NOUVELLE DEMANDE DE RÉSERVATION HÔTEL (PANIER)*\n----------------------------------\n{items}\n----------------------------------\n💰 *Total estimé :* {total}";
    $wp_customize->add_setting('hotel_wa_cart_message', [
        'default'           => $default_hotel_cart_msg,
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('hotel_wa_cart_message', [
        'label'       => 'Modèle de Message : Panier de Réservation',
        'description' => 'Variables disponibles : {items} (liste des chambres) et {total} (prix total).',
        'section'     => 'hotel_whatsapp_messages_section',
        'type'        => 'textarea',
    ]);

    // SECTION : HOTEL DEMO
    $wp_customize->add_section('hotel_demo_section', [
        'title' => 'PentaSync - Démo Hôtel : Configuration',
        'panel' => 'pentasync_demos_panel',
    ]);

    $wp_customize->add_setting('hotel_hero_title', [
        'default' => 'Le Luxe Abordable, <br><span class="text-highlight">Une Expérience Unique</span>', 
        'sanitize_callback' => 'wp_kses_post'
    ]);
    $wp_customize->add_control('hotel_hero_title', [
        'label' => 'Hero : Grand Titre',
        'section' => 'hotel_demo_section',
        'type' => 'textarea'
    ]);

    $wp_customize->add_setting('hotel_hero_desc', [
        'default' => 'Plongez au cœur du raffinement. Des chambres d’exception, un service sur-mesure et des infrastructures pensées pour votre confort absolu.', 
        'sanitize_callback' => 'sanitize_text_field'
    ]);
    $wp_customize->add_control('hotel_hero_desc', [
        'label' => 'Hero : Description',
        'section' => 'hotel_demo_section',
        'type' => 'textarea'
    ]);

    $wp_customize->add_setting('hotel_hero_bg');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hotel_hero_bg', [
        'label' => 'Hero : Image de Fond (Grand écran)',
        'section' => 'hotel_demo_section',
    ]));

    $wp_customize->add_setting('hotel_about_title', [
        'default' => 'Bienvenue au Luxury PentaHotel', 
        'sanitize_callback' => 'sanitize_text_field'
    ]);
    $wp_customize->add_control('hotel_about_title', [
        'label' => 'À Propos : Titre',
        'section' => 'hotel_demo_section',
    ]);

    $wp_customize->add_setting('hotel_about_desc', [
        'default' => 'Établi dans un cadre prestigieux, notre hôtel combine harmonieusement l\'architecture classique et le confort technologique moderne.',
        'sanitize_callback' => 'wp_kses_post'
    ]);
    $wp_customize->add_control('hotel_about_desc', [
        'label' => 'À Propos : Paragraphe',
        'section' => 'hotel_demo_section',
        'type' => 'textarea'
    ]);

    $wp_customize->add_setting('hotel_about_img_1');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hotel_about_img_1', [
        'label' => 'À Propos : Image Principale',
        'section' => 'hotel_demo_section',
    ]));

    $wp_customize->add_setting('hotel_about_img_2');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hotel_about_img_2', [
        'label' => 'À Propos : Image Secondaire',
        'section' => 'hotel_demo_section',
    ]));

    $categories_hotel = [
        'standard' => 'Standard',
        'deluxe'   => 'Suite de Luxe',
        'pres'     => 'Suite Présidentielle'
    ];

    foreach ($categories_hotel as $key => $name) {
        $wp_customize->add_setting("hotel_slug_cat_$key", [
            'default' => "hotel-$key",
            'sanitize_callback' => 'sanitize_text_field'
        ]);
        $wp_customize->add_control("hotel_slug_cat_$key", [
            'label' => "Onglet $name : Slug Catégorie WooCommerce",
            'description' => "Le slug de la catégorie de produits correspondante dans WooCommerce (ex: hotel-$key)",
            'section' => 'hotel_demo_section',
            'type' => 'text'
        ]);

        $wp_customize->add_setting("hotel_count_cat_$key", [
            'default' => '3',
            'sanitize_callback' => 'absint'
        ]);
        $wp_customize->add_control("hotel_count_cat_$key", [
            'label' => "Onglet $name : Nombre maximal de chambres",
            'section' => 'hotel_demo_section',
            'type' => 'number'
        ]);

        $wp_customize->add_setting("hotel_link_cat_$key", [
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        ]);
        $wp_customize->add_control("hotel_link_cat_$key", [
            'label' => "Onglet $name : Lien personnalisé 'Voir plus'",
            'section' => 'hotel_demo_section',
            'type' => 'url'
        ]);
    }

    // SECTION : SNACK MESSAGES WHATSAPP
    $wp_customize->add_section('snack_whatsapp_messages_section', [
        'title'    => 'Démo Snack : Messages WhatsApp',
        'panel'    => 'pentasync_demos_panel',
        'priority' => 20,
    ]);

    $default_snack_booking_msg = "✨ *NOUVELLE RÉSERVATION TRAITEUR* ✨\n----------------------------------\n👤 *Nom :* {name}\n📍 *Lieu :* {location}\n📞 *Téléphone :* {phone}\n✉️ *Email :* {email}\n📅 *Date :* {date}\n🕒 *Heure :* {time}\n----------------------------------";
    $wp_customize->add_setting('snack_wa_booking_message', [
        'default'           => $default_snack_booking_msg,
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('snack_wa_booking_message', [
        'label'       => 'Modèle de Message : Réservation Traiteur',
        'description' => 'Variables disponibles : {name}, {location}, {phone}, {email}, {date}, {time}.',
        'section'     => 'snack_whatsapp_messages_section',
        'type'        => 'textarea',
    ]);

    // SECTION : SNACK DEMO
    $wp_customize->add_section('snack_demo_section', [
        'title' => 'PentaSync - Démo Snack & Traiteur',
        'panel' => 'pentasync_demos_panel',
    ]);

    $wp_customize->add_setting('snack_hero_title', ['default' => 'EXQUISITE DISHES FOR SPECIAL OCCASIONS', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('snack_hero_title', [
        'label' => 'Hero : Titre Principal',
        'section' => 'snack_demo_section',
        'type' => 'textarea'
    ]);

    $wp_customize->add_setting('snack_hero_bg');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'snack_hero_bg', [
        'label' => 'Hero : Image de Fond',
        'section' => 'snack_demo_section',
    ]));

    $wp_customize->add_setting('snack_about_title', ['default' => 'OUR JOURNEY IN THE WORLD OF CATERING', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('snack_about_title', [
        'label' => 'À Propos : Titre',
        'section' => 'snack_demo_section',
    ]);

    $wp_customize->add_setting('snack_about_img');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'snack_about_img', [
        'label' => 'À Propos : Image Décorative',
        'section' => 'snack_demo_section',
    ]));

    $wp_customize->add_setting('snack_portfolio_subtitle', ['default' => 'Portfolio', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('snack_portfolio_subtitle', [
        'label' => 'Portfolio : Sous-titre',
        'section' => 'snack_demo_section',
    ]);

    $wp_customize->add_setting('snack_portfolio_title', ['default' => 'WORK EXAMPLES', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('snack_portfolio_title', [
        'label' => 'Portfolio : Titre Principal',
        'section' => 'snack_demo_section',
    ]);

    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("snack_portfolio_video_url_$i", [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw'
        ]);
        $wp_customize->add_control(new WP_Customize_Control($wp_customize, "snack_portfolio_video_url_$i", [
            'label'       => "Slide $i : URL de la Vidéo",
            'section'     => 'snack_demo_section',
            'type'        => 'url',
        ]));
    }

    $wp_customize->add_setting('snack_about_desc', [
        'default' => 'Lorem ipsum dolor sit amet...',
        'sanitize_callback' => 'wp_kses_post'
    ]);
    $wp_customize->add_control('snack_about_desc', [
        'label' => 'À Propos : Texte de présentation',
        'section' => 'snack_demo_section',
        'type' => 'textarea'
    ]);

    $wp_customize->add_setting('snack_about_signature', [
        'default' => 'Jeremy White',
        'sanitize_callback' => 'sanitize_text_field'
    ]);
    $wp_customize->add_control('snack_about_signature', [
        'label' => 'À Propos : Signature',
        'section' => 'snack_demo_section',
    ]);

    $wp_customize->add_setting('snack_menu_bg');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'snack_menu_bg', [
        'label' => 'Menu : Image de Fond / Pattern',
        'section' => 'snack_demo_section',
    ]));
}
add_action('customize_register', 'pentasync_child_customize_register', 20);

/* ==========================================================================
   ENREGISTREMENT AUTOMATIQUE DES COMMANDES ET RÉSERVATIONS (PENTASYNC)
   ========================================================================== */

add_action('wp_ajax_save_pentasync_interaction', 'handle_pentasync_interaction');
add_action('wp_ajax_nopriv_save_pentasync_interaction', 'handle_pentasync_interaction');

function handle_pentasync_interaction() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'pentasync_orders';

    // Récupération des données JSON ou POST
    $request_body = file_get_contents('php://input');
    $data = json_decode($request_body, true);

    if (empty($data) && !empty($_POST)) {
        $data = $_POST;
    }

    if (empty($data)) {
        wp_send_json_error(array('message' => 'Données vides ou non lues'));
    }

    // Si on reçoit un tableau d'articles (boucle globale), on les insère un par un
    if (isset($data['items']) && is_array($data['items'])) {
        $order_id = sanitize_text_field($data['id_commande'] ?? 'CMD-' . time());
        $type_int = sanitize_text_field($data['type_interaction'] ?? 'Commande');
        $canal    = sanitize_text_field($data['table_canal'] ?? 'Site Web Direct');
        $paiement = sanitize_text_field($data['mode_paiement'] ?? 'Mobile Money');

        foreach ($data['items'] as $item) {
            $wpdb->insert(
                $table_name,
                array(
                    'id_commande'      => $order_id,
                    'date_heure'       => current_time('mysql'),
                    'type_interaction' => $type_int,
                    'table_canal'      => $canal,
                    'categorie'        => sanitize_text_field($item['categorie'] ?? 'Général'),
                    'nom_article'      => sanitize_text_field($item['title'] ?? 'Article'),
                    'quantite'         => intval($item['qty'] ?? 1),
                    'prix_unitaire'    => floatval($item['price'] ?? 0),
                    'total_ligne'      => floatval(($item['price'] ?? 0) * ($item['qty'] ?? 1)),
                    'mode_paiement'    => $paiement
                ),
                array('%s', '%s', '%s', '%s', '%s', '%s', '%d', '%f', '%f', '%s')
            );
        }
        wp_send_json_success(array('message' => 'Panier complet enregistré avec succès !'));
    } 
    else {
        // Insertion d'un article unique ou d'une réservation
        $inserted = $wpdb->insert(
            $table_name,
            array(
                'id_commande'      => sanitize_text_field($data['id_commande'] ?? 'CMD-DEFAULT'),
                'date_heure'       => current_time('mysql'),
                'type_interaction' => sanitize_text_field($data['type_interaction'] ?? 'Commande'),
                'table_canal'      => sanitize_text_field($data['table_canal'] ?? 'Site Web Direct'),
                'categorie'        => sanitize_text_field($data['categorie'] ?? 'Général'),
                'nom_article'      => sanitize_text_field($data['nom_article'] ?? 'Article N/A'),
                'quantite'         => intval($data['quantite'] ?? 1),
                'prix_unitaire'    => floatval($data['prix_unitaire'] ?? 0),
                'total_ligne'      => floatval($data['total_ligne'] ?? 0),
                'mode_paiement'    => sanitize_text_field($data['mode_paiement'] ?? 'Mobile Money')
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%d', '%f', '%f', '%s')
        );

        if ($inserted === false) {
            wp_send_json_error(array('message' => 'Erreur MySQL : ' . $wpdb->last_error));
        }

        wp_send_json_success(array('message' => 'Interaction enregistrée avec succès !'));
    }
}

// Endpoint de lecture sécurisé pour Power BI
add_action('wp_ajax_get_pentasync_bi_data', 'handle_pentasync_bi_data');
add_action('wp_ajax_nopriv_get_pentasync_bi_data', 'handle_pentasync_bi_data');

function handle_pentasync_bi_data() {
    // Clé secrète de sécurité pour éviter que n'importe qui accède à vos données
    $secret_key = '1swKjY@20261991'; 

    if (!isset($_GET['key']) || $_GET['key'] !== $secret_key) {
        wp_send_json_error(array('message' => 'Accès non autorisé'), 403);
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'pentasync_orders';

    // Récupération de toutes les données de la table
    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY date_heure DESC", ARRAY_A);

    // Envoi au format JSON pour Power BI
    wp_send_json($results);
}