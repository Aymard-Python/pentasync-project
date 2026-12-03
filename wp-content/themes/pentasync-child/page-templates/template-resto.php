<?php
/*
Template Name: PentaSync - Démo Resto / Menu
*/
get_header(); 

// Récupération sécurisée du numéro WhatsApp global
$wa_global = get_theme_mod('whatsapp_number', '237600000000');
?>

<div class="penta-resto-wrapper">

    <!-- SECTION 1 : HERO BANNER -->
    <section id="hero-resto" class="resto-hero-section">
        <div class="resto-container hero-grid">
            <div class="hero-left-content" data-aos="fade-right" data-aos-duration="1000">
                <span class="resto-subtitle">Hot, Fresh & Ready</span>
                <h1><?php echo wp_kses_post(get_theme_mod('resto_hero_title', 'Delicious Fast Food For <span class="text-highlight">True Foodies</span>')); ?></h1>
                <p class="hero-desc"><?php echo get_theme_mod('resto_hero_desc', 'Sarab brings together bold flavors and premium ingredients - handcrafted burgers, wood-fired pizza and crispy classics, made fresh and delivered fast.'); ?></p>
                
                <div class="hero-actions">
                    <a href="#menu-card" class="btn-primary btn-whatsapp">
                        <i class="fa-solid fa-utensils"></i> View Menu
                    </a>
                    <a href="#reserve-table" class="btn-secondary-outline">Reserve A Table <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="hero-stats">
                    <div class="stat-item"><strong>12k+</strong><span>Happy Customers</span></div>
                    <div class="stat-item"><strong>48+</strong><span>Menu Items</span></div>
                    <div class="stat-item"><strong>9yr</strong><span>Of Excellence</span></div>
                </div>
            </div>

            <div class="hero-right-content" data-aos="fade-left" data-aos-duration="1000">
                <div class="circle-image-container">
                    <?php 
                    $hero_img = get_theme_mod('resto_hero_img');
                    if (empty($hero_img)) { $hero_img = get_stylesheet_directory_uri() . '/images/hero-burger.jpg'; }
                    ?>
                    <img src="<?php echo esc_url($hero_img); ?>" alt="Delicious Burger" class="hero-circle-img">
                    <div class="floating-badge-time" data-aos="zoom-in" data-aos-delay="400">
                        <i class="fa-solid fa-clock"></i>
                        <div>
                            <strong>20 Min</strong>
                            <span>Avg. Delivery Time</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="resto-marquee-bar">
            <div class="marquee-content">
                <span><i class="fa-solid fa-star"></i> Made With Love</span>
                <span><i class="fa-solid fa-star"></i> Fresh Ingredients</span>
                <span><i class="fa-solid fa-star"></i> Fast Delivery</span>
                <span><i class="fa-solid fa-star"></i> Best Quality</span>
                <span><i class="fa-solid fa-star"></i> Premium Taste</span>
            </div>
        </div>
    </section>

    <!-- SECTION 2 : CATEGORIES CAROUSEL & ABOUT -->
    <section id="about-categories-resto" class="resto-categories-about">
        <div class="resto-container">
            <div class="section-center-title" data-aos="fade-up">
                <span class="resto-subtitle">What's Cooking</span>
                <h2>Browse Fast Food <span class="text-highlight">Categories</span></h2>
            </div>

            <div class="categories-carousel-wrapper" data-aos="fade-up" data-aos-delay="200">
                <div class="categories-carousel-track">
                    <?php
                    $parent_cat = get_term_by('slug', 'resto-menu', 'product_cat');
                    if ($parent_cat) {
                        $sub_categories = get_terms(array(
                            'taxonomy'   => 'product_cat',
                            'child_of'   => $parent_cat->term_id,
                            'hide_empty' => false,
                            'number'     => 6,
                        ));

                        if (!empty($sub_categories) && !is_wp_error($sub_categories)) {
                            foreach ($sub_categories as $cat) {
                                $thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
                                $image_url    = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : '';
                                $count_items  = $cat->count;
                                ?>
                                <div class="category-slide-card">
                                    <div class="cat-img-container">
                                        <?php if ($image_url) : ?>
                                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($cat->name); ?>" class="cat-real-img">
                                        <?php else : 
                                            $slug = strtolower($cat->slug);
                                            $fallback_emoji = '🍽️';

                                            if (strpos($slug, 'burger') !== false) { $fallback_emoji = '🍔'; }
                                            elseif (strpos($slug, 'pizz') !== false) { $fallback_emoji = '🍕'; }
                                            elseif (strpos($slug, 'boisson') !== false || strpos($slug, 'drink') !== false || strpos($slug, 'jus') !== false) { $fallback_emoji = '🥤'; }
                                            elseif (strpos($slug, 'dessert') !== false || strpos($slug, 'sweet') !== false) { $fallback_emoji = '🍰'; }
                                            elseif (strpos($slug, 'frite') !== false || strpos($slug, 'snack') !== false) { $fallback_emoji = '🍟'; }
                                            elseif (strpos($slug, 'chicken') !== false || strpos($slug, 'poulet') !== false) { $fallback_emoji = '🍗'; }
                                            elseif (strpos($slug, 'tacos') !== false || strpos($slug, 'wrap') !== false) { $fallback_emoji = '🌮'; }
                                            elseif (strpos($slug, 'salad') !== false) { $fallback_emoji = '🥗'; }
                                            ?>
                                            <div class="cat-img-fallback"><?php echo $fallback_emoji; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="cat-slide-info">
                                        <h3><?php echo esc_html($cat->name); ?></h3>
                                        <span><?php echo esc_html($count_items); ?> Items</span>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<p style="color:#fff; text-align:center;">Aucune catégorie trouvée.</p>';
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- About Presentation -->
            <div class="about-presentation-grid">
                <div class="about-images-holder" data-aos="fade-right">
                    <?php 
                    $about_main = get_theme_mod('resto_about_img_main');
                    if (empty($about_main)) { $about_main = get_stylesheet_directory_uri() . '/images/about-1.jpg'; }
                    
                    $about_sub = get_theme_mod('resto_about_img_sub');
                    if (empty($about_sub)) { $about_sub = get_stylesheet_directory_uri() . '/images/about-2.jpg'; }
                    ?>
                    
                    <div class="main-about-img" style="background-image: url('<?php echo esc_url($about_main); ?>');"></div>
                    <div class="secondary-about-img" style="background-image: url('<?php echo esc_url($about_sub); ?>');"></div>
                    
                    <div class="experience-badge" data-aos="zoom-in" data-aos-delay="300">
                        <strong>9+</strong>
                        <span>Years of Taste</span>
                    </div>
                </div>
                <div class="about-text-holder" data-aos="fade-left">
                    <span class="resto-subtitle">Welcome to Sarab</span>
                    <h2><?php echo wp_kses_post(get_theme_mod('resto_about_title', 'We Invite You To Visit Our Fast Food <span class="text-highlight">Restaurant</span>')); ?></h2>
                    <p><?php echo get_theme_mod('resto_about_desc', 'From flame-grilled patties to stone-baked pizza, every dish at Sarab is built on a simple promise: real ingredients, bold technique, and flavor that lingers. Walk in, sit back, and let our kitchen do the talking.'); ?></p>
                    
                    <ul class="about-features-list">
                        <li data-aos="fade-left" data-aos-delay="100">
                            <div class="icon-box"><i class="fa-solid fa-leaf"></i></div>
                            <div>
                                <h4>Farm Fresh Ingredients</h4>
                                <p>Sourced daily from trusted local growers and suppliers.</p>
                            </div>
                        </li>
                        <li data-aos="fade-left" data-aos-delay="200">
                            <div class="icon-box"><i class="fa-solid fa-bolt"></i></div>
                            <div>
                                <h4>Fast & Reliable Delivery</h4>
                                <p>Hot food at your door in under 20 minutes, guaranteed.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3 : CUSTOMER FAVORITES -->
    <section id="favorites-resto" class="resto-favorites-section">
        <div class="resto-container">
            <div class="section-center-title" data-aos="fade-up">
                <span class="resto-subtitle"><?php echo esc_html(get_theme_mod('resto_fav_subtitle', 'Customer Favorites')); ?></span>
                <h2><?php echo wp_kses_post(get_theme_mod('resto_fav_title', 'Our Delicious Fast <span class="text-highlight">Foods</span>')); ?></h2>
            </div>

            <div class="favorites-grid">
                <?php
                $args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => -1,
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field'    => 'slug',
                            'terms'    => 'resto-menu',
                        ),
                    ),
                );
                $loop = new WP_Query( $args );
                $count = 0;

                if ( $loop->have_posts() ) {
                    while ( $loop->have_posts() ) : $loop->the_post();
                        global $product;
                        $count++;
                        
                        $product_img = wp_get_attachment_image_src( get_post_thumbnail_id( get_the_ID() ), 'single-post-thumbnail' );
                        $img_url     = $product_img ? $product_img[0] : (function_exists('wc_placeholder_img_src') ? wc_placeholder_img_src() : get_stylesheet_directory_uri() . '/images/default-food.jpg');
                        $raw_price   = $product->get_price();
                        $price_html  = $product->get_price_html();
                        $clean_title = get_the_title();
                        
                        $hidden_class = ($count > 4) ? 'fav-card-hidden' : '';
                        ?>
                        
                        <div class="fav-card <?php echo $hidden_class; ?>" data-aos="fade-up" data-aos-delay="<?php echo ($count <= 4) ? ($count * 100) : '0'; ?>">
                            <div class="fav-img-box" style="background-image: url('<?php echo esc_url($img_url); ?>');">
                                <span class="fav-badge hotel-style-badge">Popular</span>
                                
                                <button type="button" 
                                        class="fav-add-btn btn-add-cart-js" 
                                        data-id="<?php the_ID(); ?>" 
                                        data-title="<?php echo esc_attr($clean_title); ?>" 
                                        data-price="<?php echo esc_attr($raw_price); ?>"
                                        data-image="<?php echo esc_url($img_url); ?>"
                                        aria-label="Ajouter au panier">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                            <div class="fav-details">
                                <h3><?php the_title(); ?></h3>
                                <span class="fav-price"><?php echo $price_html; ?></span>
                                
                                <div class="fav-action-btn">
                                    <button type="button" 
                                            class="hotel-card-btn-action btn-add-cart-js" 
                                            data-id="<?php the_ID(); ?>" 
                                            data-title="<?php echo esc_attr($clean_title); ?>" 
                                            data-price="<?php echo esc_attr($raw_price); ?>"
                                            data-image="<?php echo esc_url($img_url); ?>"
                                            aria-label="Ajouter au panier">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <?php
                    endwhile;
                } else {
                    echo '<p style="color:#fff; text-align:center; grid-column: 1/-1;">Aucun produit trouvé dans la catégorie resto-menu.</p>';
                }
                wp_reset_postdata();
                ?>
            </div>

            <?php if ($count > 4) : ?>
                <div class="load-more-container" data-aos="fade-up">
                    <button id="btn-load-more-resto" class="btn-secondary-outline">Voir d'avantage de menu <i class="fa-solid fa-chevron-down"></i></button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- SECTION 4 : HISTOIRE INTÉGRALE DYNAMIQUE -->
    <section id="history-resto" class="resto-history-section">
        <div class="resto-container history-grid">
            <div class="history-left-img" data-aos="fade-right">
                <?php 
                $chef_img = get_theme_mod('resto_history_chef_img');
                if (empty($chef_img)) { $chef_img = get_stylesheet_directory_uri() . '/images/chef.jpg'; }
                ?>
                <img src="<?php echo esc_url($chef_img); ?>" alt="Our Chef Working" class="chef-main-img">
            </div>
            <div class="history-content" data-aos="fade-left">
                <span class="resto-subtitle">Our Story</span>
                <h2><?php echo wp_kses_post(get_theme_mod('resto_hist_title', 'A History Of Restaurant <span class="text-highlight">Référence</span>')); ?></h2>
                <p><?php echo get_theme_mod('resto_hist_p', 'What started as a single street counter in 2015 has grown into a beloved fast-food destination - built one perfectly seared patty, one stretched dough, one happy customer at a time.'); ?></p>
                
                <div class="progress-bars-wrapper">
                    <?php
                    $bars = [
                        ['lbl' => 'resto_bar1_label', 'val' => 'resto_bar1_val', 'def_lbl' => 'Evolution of Restaurants', 'def_val' => '92%'],
                        ['lbl' => 'resto_bar2_label', 'val' => 'resto_bar2_val', 'def_lbl' => 'Fine Dining & Fire Concept', 'def_val' => '85%'],
                        ['lbl' => 'resto_bar3_label', 'val' => 'resto_bar3_val', 'def_lbl' => 'Modern Fast Food Origins', 'def_val' => '96%']
                    ];
                    foreach ($bars as $bar) : 
                        $label = get_theme_mod($bar['lbl'], $bar['def_lbl']);
                        $value = get_theme_mod($bar['val'], $bar['def_val']);
                        $clean_width = filter_var($value, FILTER_SANITIZE_NUMBER_INT);
                    ?>
                        <div class="progress-bar-container" data-aos="fade-left">
                            <div class="progress-label">
                                <span><?php echo esc_html($label); ?></span>
                                <span><?php echo esc_html($value); ?></span>
                            </div>
                            <div class="progress-line-bg">
                                <div class="progress-line-fill" style="width: <?php echo esc_attr($clean_width ?: 90); ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="history-bottom-stats" data-aos="fade-up">
                    <div class="history-stat-box">
                        <strong><?php echo esc_html(get_theme_mod('resto_stat1_val', '120+')); ?></strong>
                        <span><?php echo esc_html(get_theme_mod('resto_stat1_lbl', 'Recipes Crafted')); ?></span>
                    </div>
                    <div class="history-stat-box">
                        <strong><?php echo esc_html(get_theme_mod('resto_stat2_val', '35')); ?></strong>
                        <span><?php echo esc_html(get_theme_mod('resto_stat2_lbl', 'Branches Open')); ?></span>
                    </div>
                    <div class="history-stat-box">
                        <strong><?php echo esc_html(get_theme_mod('resto_stat3_val', '98%')); ?></strong>
                        <span><?php echo esc_html(get_theme_mod('resto_stat3_lbl', 'Satisfaction Rate')); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 5 : LA CARTE MENU INTERACTIVE -->
    <section id="menu-card" class="resto-menu-card-section">
        <div class="resto-container">
            <div class="section-center-title" data-aos="fade-up">
                <span class="resto-subtitle">Order At The Counter</span>
                <h2>Our Fast Food <span class="text-highlight">Menu Card</span></h2>
            </div>

            <div class="menu-card-layout-grid">
                <div class="menu-items-left" data-aos="fade-right">
                    
                    <div class="menu-filter-tabs">
                        <button class="filter-btn active" data-filter="all">All</button>
                        <?php
                        $parent_cat = get_term_by('slug', 'resto-menu', 'product_cat');
                        if ($parent_cat) {
                            $sub_categories = get_terms(array(
                                'taxonomy'   => 'product_cat',
                                'child_of'   => $parent_cat->term_id,
                                'hide_empty' => true,
                            ));

                            if (!empty($sub_categories) && !is_wp_error($sub_categories)) {
                                foreach ($sub_categories as $cat) {
                                    echo '<button class="filter-btn" data-filter="' . esc_attr($cat->slug) . '">' . esc_html($cat->name) . '</button>';

                                    $child_terms = get_terms(array(
                                        'taxonomy'   => 'product_cat',
                                        'child_of'   => $cat->term_id,
                                        'hide_empty' => true,
                                    ));

                                    if (!empty($child_terms) && !is_wp_error($child_terms)) {
                                        foreach ($child_terms as $child) {
                                            echo '<button class="filter-btn sub-filter-btn" data-filter="' . esc_attr($child->slug) . '">— ' . esc_html($child->name) . '</button>';
                                        }
                                    }
                                }
                            }
                        }
                        ?>
                    </div>

                    <div class="menu-lines-list">
                        <?php
                        $menu_args = array(
                            'post_type'      => 'product',
                            'posts_per_page' => -1,
                            'tax_query'      => array(
                                array(
                                    'taxonomy' => 'product_cat',
                                    'field'    => 'slug',
                                    'terms'    => 'resto-menu',
                                ),
                            ),
                        );
                        $menu_loop = new WP_Query( $menu_args );

                        if ( $menu_loop->have_posts() ) {
                            while ( $menu_loop->have_posts() ) : $menu_loop->the_post();
                                global $product;
                                
                                $terms = get_the_terms( get_the_ID(), 'product_cat' );
                                $cat_slugs = array();

                                if ( $terms && ! is_wp_error( $terms ) ) {
                                    foreach($terms as $term) {
                                        if($term->slug !== 'resto-menu') {
                                            $cat_slugs[] = $term->slug;
                                            if ($term->parent) {
                                                $parent_term = get_term($term->parent, 'product_cat');
                                                if ($parent_term && !is_wp_error($parent_term) && $parent_term->slug !== 'resto-menu') {
                                                    $cat_slugs[] = $parent_term->slug;
                                                }
                                            }
                                        }
                                    }
                                }

                                $cat_slugs       = array_unique($cat_slugs);
                                $cat_attr        = !empty($cat_slugs) ? implode(' ', $cat_slugs) : '';
                                $raw_price       = $product->get_price();
                                $currency        = get_woocommerce_currency_symbol();
                                $formatted_price = $raw_price ? ($raw_price . ' ' . $currency) : 'Prix sur demande';
                                $clean_title     = get_the_title();

                                $prod_img_id  = get_post_thumbnail_id(get_the_ID());
                                $prod_img     = wp_get_attachment_image_src($prod_img_id, 'medium');
                                $item_img_url = $prod_img ? $prod_img[0] : (function_exists('wc_placeholder_img_src') ? wc_placeholder_img_src() : '');
                                ?>

                                <div class="menu-line-row" data-category="<?php echo esc_attr($cat_attr); ?>" data-aos="fade-up">
                                    <div class="menu-line-thumb">
                                        <?php if ($prod_img) : ?>
                                            <img src="<?php echo esc_url($item_img_url); ?>" alt="<?php the_title_attribute(); ?>" class="menu-item-round-img">
                                        <?php else : ?>
                                            <span>🍔</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="menu-line-details">
                                        <div class="menu-line-header">
                                            <h3><?php the_title(); ?></h3>
                                            <span class="dots-spacer"></span>
                                            <span class="menu-line-price"><?php echo esc_html($formatted_price); ?></span>
                                        </div>
                                        <p><?php the_excerpt(); ?></p>
                                    </div>
                                    
                                    <button type="button" 
                                            class="btn-whatsapp-mini btn-add-cart-js" 
                                            data-id="<?php the_ID(); ?>" 
                                            data-title="<?php echo esc_attr($clean_title); ?>" 
                                            data-price="<?php echo esc_attr($raw_price); ?>"
                                            data-image="<?php echo esc_url($item_img_url); ?>"
                                            title="Ajouter au panier"
                                            aria-label="Ajouter au panier">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>

                                <?php
                            endwhile;
                        }
                        wp_reset_postdata();
                        ?>
                    </div>
                    
                    <div id="menu-pagination" class="menu-pagination-container"></div>
                </div>

                <div class="menu-ambiance-right" data-aos="fade-left">
                    <?php 
                    $ambiance_img = get_theme_mod('resto_menu_ambiance_img');
                    if (empty($ambiance_img)) { $ambiance_img = get_stylesheet_directory_uri() . '/images/ambiance.jpg'; }
                    ?>
                    <div class="ambiance-img-card" style="background-image: url('<?php echo esc_url($ambiance_img); ?>');">
                        <div class="floating-price-badge" data-aos="zoom-in" data-aos-delay="300">
                            <span>Starting</span>
                            <strong>$4.30</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BARRE FLOTTANTE & MODAL PANIER MULTIMENU -->
    <div id="penta-cart-bar" style="display:none; position:fixed; bottom:25px; left:50%; transform:translateX(-50%); width:90%; max-width:550px; background:#111; color:#fff; padding:12px 20px; border-radius:50px; justify-content:space-between; align-items:center; z-index:9998; box-shadow:0 10px 30px rgba(0,0,0,0.5); border:1px solid #333;">
        <div id="open-cart-modal" style="display:flex; align-items:center; gap:12px; cursor:pointer;">
            <span id="cart-count" style="background:#ffb703; color:#000; font-weight:bold; width:35px; height:35px; border-radius:50%; display:flex; align-items:center; justify-content:center;">0</span>
            <div>
                <strong style="display:block; font-size:14px;" id="cart-total-text">0 FCFA</strong>
                <span style="font-size:11px; color:#aaa;">Voir le détail <i class="fa-solid fa-chevron-up"></i></span>
            </div>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
            <button id="btn-clear-cart" title="Vider le panier" style="background:rgba(255,255,255,0.1); color:#ff4d4d; border:none; width:38px; height:38px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:0.3s;">
                <i class="fa-solid fa-trash"></i>
            </button>
            <button id="btn-send-whatsapp-cart" style="background:#25D366; color:#fff; border:none; padding:10px 18px; border-radius:30px; font-weight:bold; cursor:pointer; display:flex; align-items:center; gap:8px;">
                Commander <i class="fa-brands fa-whatsapp" style="font-size:16px;"></i>
            </button>
        </div>
    </div>

    <!-- Modal Détail du Panier -->
    <div id="penta-cart-modal" class="cart-modal">
        <div class="cart-modal-content">
            <div class="cart-modal-header">
                <h3><i class="fa-solid fa-basket-shopping"></i> Détails du Panier</h3>
                <span id="close-cart-modal" class="cart-modal-close">&times;</span>
            </div>

            <div id="cart-items-container" class="cart-items-body"></div>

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

    <!-- SECTION 6 : HORAIRES D'OUVERTURE -->
    <section id="hours-resto" class="resto-hours-section">
        <div class="resto-container hours-grid">
            <div class="hours-video-block" data-aos="fade-right">
                <?php 
                $video_bg = get_theme_mod('resto_hours_video_bg');
                if (empty($video_bg)) { $video_bg = get_stylesheet_directory_uri() . '/images/restaurant-interior.jpg'; }
                $video_url = get_theme_mod('resto_hours_video_url', '#');
                ?>
                <div class="hours-video-bg-wrapper" style="background-image: url('<?php echo esc_url($video_bg); ?>'); width:100%; height:100%; display:flex; align-items:center; justify-content:center; border-radius:24px;">
                    <div class="video-overlay-btn" onclick="if('<?php echo esc_url($video_url); ?>' !== '#') window.open('<?php echo esc_url($video_url); ?>', '_blank');">
                        <i class="fa-solid fa-play"></i>
                    </div>
                </div>
            </div>
            <div class="hours-content-block" data-aos="fade-left">
                <span class="resto-subtitle">Plan Your Visit</span>
                Hey! <h2>Our Opening <span class="text-highlight">Hours</span></h2>
                
                <ul class="hours-list">
                    <li><?php echo wp_kses_post(get_theme_mod('resto_h_line1', '<span>Monday - Friday</span> <strong>10:00 AM - 11:00 PM</strong>')); ?></li>
                    <li><?php echo wp_kses_post(get_theme_mod('resto_h_line2', '<span>Saturday</span> <strong>09:00 AM - 12:00 AM</strong>')); ?></li>
                    <li><?php echo wp_kses_post(get_theme_mod('resto_h_line3', '<span>Sunday</span> <strong>09:00 AM - 11:00 PM</strong>')); ?></li>
                    <li><?php echo wp_kses_post(get_theme_mod('resto_h_line4', '<span>Public Holidays</span> <strong>11:00 AM - 09:00 PM</strong>')); ?></li>
                </ul>

                <a href="#reserve-table" class="btn-primary btn-whatsapp" style="margin-top: 2rem;">
                    <i class="fa-brands fa-whatsapp"></i> Reserve A Table
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION 7 : RÉSERVATION WHATSAPP -->
    <section id="reserve-table" class="resto-reservation-section">
        <div class="resto-container">
            <div class="section-center-title" data-aos="fade-up">
                <span class="resto-subtitle">Save Your Spot</span>
                <h2>Reserve A <span class="text-highlight">Table</span></h2>
            </div>

            <div class="reservation-bicolor-card" data-aos="zoom-in" data-aos-duration="1000">
                <?php 
                $table_img = get_theme_mod('resto_reservation_bg');
                if (empty($table_img)) { $table_img = get_stylesheet_directory_uri() . '/images/reservation-bg.jpg'; }
                ?>
                <div class="reservation-left-ambiance" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo esc_url($table_img); ?>'); background-size:cover; background-position:center;">
                    <div class="ambiance-text-overlay">
                        <h3>Book A Table</h3>
                        <p>Venez vivre une expérience culinaire unique. Pensez à réserver à l'avance pour les week-ends.</p>
                    </div>
                </div>

                <div class="reservation-right-form">
                    <span class="form-subtitle">Reservation</span>
                    <h3>Book A Table</h3>
                    <form id="whatsapp-booking-form" class="booking-grid-form">
                        <input type="text" id="bk-name" placeholder="Votre Nom" required>
                        <input type="tel" id="bk-phone" placeholder="Téléphone" required>
                        <select id="bk-guests" required>
                            <option value="1 personne">1 Personne</option>
                            <option value="2 personnes" selected>2 Personnes</option>
                            <option value="4 personnes">4 Personnes</option>
                            <option value="6+ personnes">6+ Personnes</option>
                        </select>
                        <input type="date" id="bk-date" required>
                        <input type="time" id="bk-time" required>
                        <textarea id="bk-message" rows="3" placeholder="Notes particulières..."></textarea>
                        
                        <button type="submit" class="btn-primary btn-whatsapp">
                            <i class="fa-brands fa-whatsapp"></i> Réserver sur WhatsApp
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</div>

<?php 
get_footer();
?>