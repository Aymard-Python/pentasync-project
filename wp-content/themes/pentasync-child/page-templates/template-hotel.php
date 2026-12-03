<?php
/*
Template Name: PentaSync - Démo Hôtel / Booking
*/
get_header(); 

// Récupération sécurisée du numéro WhatsApp global
$wa_global = get_theme_mod('whatsapp_number', '237600000000'); 
?>

<div class="penta-hotel-wrapper">

    <!-- ==========================================
         SECTION 1 : HERO BANNER & RESERVATION BAR
         ========================================== -->
    <?php 
    $hero_bg = get_theme_mod('hotel_hero_bg') ?: get_stylesheet_directory_uri() . '/images/hotel-hero.jpg';
    ?>
    <section id="hero-hotel" class="hotel-hero-section" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo esc_url($hero_bg); ?>');">
        <div class="hotel-container">
            <div class="hero-hotel-content" data-aos="fade-up" data-aos-duration="1000">
                <span class="hotel-subtitle"><i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> <i class="fa-solid fa-star"></i> Luxury Hotel</span>
                <h1><?php echo get_theme_mod('hotel_hero_title', 'Le Luxe Abordable, <br><span class="text-highlight">Une Expérience Unique</span>'); ?></h1>
                <p><?php echo get_theme_mod('hotel_hero_desc', 'Plongez au cœur du raffinement. Des chambres d’exception, un service sur-mesure et des infrastructures pensées pour votre confort absolu.'); ?></p>
            </div>

            <!-- Barre de réservation rapide -->
            <div id="booking-bar-section" class="hotel-booking-bar" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                <form id="hotel-quick-book" class="booking-bar-grid">
                    <div class="bar-input-group">
                        <label><i class="fa-solid fa-calendar-import"></i> Arrivée</label>
                        <input type="date" id="hb-checkin" required>
                    </div>
                    <div class="bar-input-group">
                        <label><i class="fa-solid fa-calendar-export"></i> Départ</label>
                        <input type="date" id="hb-checkout" required>
                    </div>
                    <div class="bar-input-group">
                        <label><i class="fa-solid fa-bed"></i> Hébergement</label>
                        <select id="hb-room-type" required>
                            <option value="Chambre Standard">Chambre Standard</option>
                            <option value="Suite Deluxe">Suite Deluxe</option>
                            <option value="Suite Présidentielle">Suite Présidentielle</option>
                        </select>
                    </div>
                    <div class="bar-input-group">
                        <label><i class="fa-solid fa-door-open"></i> Nombre de Chambres</label>
                        <select id="hb-rooms-count" required>
                            <option value="1 chambre">1 chambre</option>
                            <option value="2 chambres">2 chambres</option>
                            <option value="3 chambres">3 chambres</option>
                            <option value="4+ chambres">4+ chambres</option>
                        </select>
                    </div>
                    <div class="bar-input-group">
                        <label><i class="fa-solid fa-user-group"></i> Occupants / Chambre</label>
                        <select id="hb-guests" required>
                            <option value="1 Adulte">1 Adulte</option>
                            <option value="2 Adultes">2 Adultes</option>
                            <option value="2 Adultes + 1 Enfant">2 Adultes + 1 Enfant</option>
                            <option value="Famille / Groupe">Famille / Groupe</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-hotel-book">
                        Réservation Directe <i class="fa-brands fa-whatsapp"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 2 : WELCOME / ABOUT LUXURY
         ========================================== -->
    <section id="about-hotel" class="hotel-about-section">
        <div class="hotel-container about-hotel-grid">
            <div class="about-hotel-images" data-aos="fade-right" data-aos-duration="1200">
                <?php 
                $img1 = get_theme_mod('hotel_about_img_1') ?: get_stylesheet_directory_uri() . '/images/hotel-about1.jpg';
                $img2 = get_theme_mod('hotel_about_img_2') ?: get_stylesheet_directory_uri() . '/images/hotel-about2.jpg';
                ?>
                <div class="hotel-img-main" style="background-image: url('<?php echo esc_url($img1); ?>');"></div>
                <div class="hotel-img-sub" style="background-image: url('<?php echo esc_url($img2); ?>');"></div>
            </div>
            
            <div class="about-hotel-text" data-aos="fade-left" data-aos-duration="1200">
                <span class="hotel-subtitle">Découvrez notre histoire</span>
                <h2><?php echo esc_html(get_theme_mod('hotel_about_title', 'Bienvenue au Luxury PentaHotel')); ?></h2>
                <p><?php echo wp_kses_post(get_theme_mod('hotel_about_desc', 'Établi dans un cadre prestigieux, notre hôtel combine harmonieusement l\'architecture classique et le confort technologique moderne. Nous mettons un point d\'honneur à offrir à nos résidents une discrétion absolue et un séjour inoubliable.')); ?></p>
                
                <div class="hotel-features-mini">
                    <div class="h-feature-item"><i class="fa-solid fa-bell-concierge"></i> Conciergerie 24/7</div>
                    <div class="h-feature-item"><i class="fa-solid fa-spa"></i> Centre Spa & Bien-être</div>
                    <div class="h-feature-item"><i class="fa-solid fa-wifi"></i> Wi-Fi Très Haut Débit</div>
                    <div class="h-feature-item"><i class="fa-solid fa-car"></i> Parking Privé & Sécurisé</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 3 : CHAMBRES & SUITES PAR CATÉGORIES
         ========================================== -->
    <section id="rooms-hotel" class="hotel-rooms-section">
        <div class="hotel-container">
            <div class="hotel-center-title" data-aos="fade-up" data-aos-duration="1000">
                <span class="hotel-subtitle">Hébergements d'Élite</span>
                <h2>Nos Chambres & <span class="text-highlight">Suites</span></h2>
            </div>

            <?php
            $cats_list = [
                'standard' => [
                    'label' => 'Chambres Standard',
                    'slug'  => get_theme_mod('hotel_slug_cat_standard', 'hotel-standard'),
                    'count' => get_theme_mod('hotel_count_cat_standard', 3),
                    'link'  => get_theme_mod('hotel_link_cat_standard', '')
                ],
                'deluxe'   => [
                    'label' => 'Suites de Luxe',
                    'slug'  => get_theme_mod('hotel_slug_cat_deluxe', 'hotel-deluxe'),
                    'count' => get_theme_mod('hotel_count_cat_deluxe', 3),
                    'link'  => get_theme_mod('hotel_link_cat_deluxe', '')
                ],
                'pres'     => [
                    'label' => 'Suite Présidentielle',
                    'slug'  => get_theme_mod('hotel_slug_cat_pres', 'hotel-pres'),
                    'count' => get_theme_mod('hotel_count_cat_pres', 3),
                    'link'  => get_theme_mod('hotel_link_cat_pres', '')
                ]
            ];
            ?>

            <!-- Onglets de Catégories d'Hébergements -->
            <div class="hotel-tabs-container" data-aos="fade-up" data-aos-delay="100">
                <?php $is_first_btn = true; ?>
                <?php foreach ($cats_list as $key => $cat_data) : ?>
                    <button class="hotel-tab-btn <?php echo $is_first_btn ? 'active' : ''; ?>" data-target="hotel-tab-<?php echo esc_attr($key); ?>">
                        <?php echo esc_html($cat_data['label']); ?>
                    </button>
                    <?php $is_first_btn = false; ?>
                <?php endforeach; ?>
            </div>

            <!-- Contenus des Onglets -->
            <div class="hotel-tabs-content" data-aos="fade-up" data-aos-delay="200">
                <?php $is_first_panel = true; ?>
                <?php foreach ($cats_list as $key => $cat_data) : ?>
                    <div class="hotel-tab-pane <?php echo $is_first_panel ? 'active' : ''; ?>" id="hotel-tab-<?php echo esc_attr($key); ?>">
                        
                        <div class="rooms-hotel-grid">
                            <?php
                            $rooms_query = new WP_Query([
                                'post_type'      => 'product',
                                'posts_per_page' => intval($cat_data['count']),
                                'tax_query'      => [
                                    [
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'slug',
                                        'terms'    => $cat_data['slug'],
                                    ],
                                ],
                            ]);

                            if($rooms_query->have_posts()) : 
                                while($rooms_query->have_posts()) : $rooms_query->the_post();
                                    global $product;
                                    $room_img = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'large');
                                    $img_url = $room_img ? $room_img[0] : get_stylesheet_directory_uri() . '/images/room-placeholder.jpg';
                                    $price = $product->get_price();
                                    $clean_title = get_the_title();
                            ?>
                                <div class="room-hotel-card">
                                    <div class="room-card-img" style="background-image: url('<?php echo esc_url($img_url); ?>');">
                                        <span class="room-card-price"><?php echo $product->get_price_html(); ?> / Nuit</span>
                                    </div>
                                    <div class="room-card-details">
                                        <h3><?php the_title(); ?></h3>
                                        <p><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                                        
                                        <div class="room-amenities-icons">
                                            <span><i class="fa-solid fa-user-group"></i> 2 Adultes</span>
                                            <span><i class="fa-solid fa-maximize"></i> 45 m²</span>
                                            <span><i class="fa-solid fa-snowflake"></i> AC</span>
                                        </div>
                                        
                                        <div class="room-actions-btn">
                                            <button type="button" 
                                                    class="btn-room-book btn-add-hotel-cart-js" 
                                                    data-id="<?php echo get_the_ID(); ?>" 
                                                    data-title="<?php echo esc_attr($clean_title); ?>" 
                                                    data-price="<?php echo esc_attr($price); ?>"
                                                    data-image="<?php echo esc_url($img_url); ?>">
                                                Réservation <i class="fa-solid fa-cart-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php 
                                endwhile; 
                            else :
                                echo '<div class="no-rooms-message"><p>Aucun hébergement trouvé dans cette catégorie. Vérifiez le slug associé dans le Customizer.</p></div>';
                            endif; 
                            wp_reset_postdata();
                            ?>
                        </div>

                        <!-- Bouton voir plus -->
                        <?php 
                        $fallback_cat = get_term_by('slug', $cat_data['slug'], 'product_cat');
                        $cat_link = ($fallback_cat && !is_wp_error($fallback_cat)) ? get_term_link($fallback_cat) : wc_get_page_permalink('shop');
                        $final_url = !empty($cat_data['link']) ? esc_url($cat_data['link']) : esc_url($cat_link);
                        ?>
                        <div class="hotel-view-all-wrapper">
                            <a href="<?php echo $final_url; ?>" class="btn-hotel-more">
                                Voir plus de <?php echo esc_html($cat_data['label']); ?> <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                    </div>
                    <?php $is_first_panel = false; ?>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

</div>

<!-- ==========================================
     BARRE FLOTTANTE & MODAL PANIER HOTEL
     ========================================== -->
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

<!-- Modal Détail du Panier -->
<div id="penta-cart-modal" class="cart-modal">
    <div class="cart-modal-content">
        <!-- Header -->
        <div class="cart-modal-header">
            <h3><i class="fa-solid fa-basket-shopping"></i> Détails du Panier</h3>
            <span id="close-cart-modal" class="cart-modal-close">&times;</span>
        </div>

        <!-- Liste des éléments -->
        <div id="cart-items-container" class="cart-items-body">
            <!-- Exemple de structure générée dynamiquement par JavaScript :
            <div class="cart-item-row">
                <img src="URL_IMAGE" alt="Titre" class="cart-item-img">
                <div class="cart-item-info">
                    <h4>Burger Classique</h4>
                    <p class="cart-item-unit-price">2 500 FCFA</p>
                </div>
                <div class="cart-item-controls">
                    <div class="cart-qty-picker">
                        <button class="btn-qty-minus">-</button>
                        <span class="qty-val">1</span>
                        <button class="btn-qty-plus">+</button>
                    </div>
                    <span class="cart-item-subtotal">2 500 FCFA</span>
                    <button class="btn-remove-item"><i class="fa-solid fa-trash"></i></button>
                </div>
            </div>
            -->
        </div>

        <!-- Footer -->
        <div class="cart-modal-footer">
            <button id="btn-empty-cart-modal" class="btn-clear-all">
                <i class="fa-solid fa-trash"></i> Vider le panier
            </button>
            <div class="cart-modal-total">
                <span class="total-label">Total :</span>
                <strong id="modal-cart-total">0 FCFA</strong>
            </div>
        </div>
    </div>
</div>

<?php 
get_footer(); 
?>