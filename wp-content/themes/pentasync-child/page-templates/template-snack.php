<?php
/*
Template Name: PentaSync - Démo Snack & Traiteur
*/
get_header();

function get_youtube_embed_url($url) {
    $video_id = '';
    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
        $video_id = $match[1];
    }
    return !empty($video_id) ? 'https://www.youtube.com/embed/' . $video_id : $url;
}

$wa_global = get_theme_mod('whatsapp_number', '237600000000');
$hero_bg   = get_theme_mod('snack_hero_bg') ?: get_stylesheet_directory_uri() . '/images/snack-hero-bg.jpg';
$about_img = get_theme_mod('snack_about_img') ?: get_stylesheet_directory_uri() . '/images/snack-about.jpg';

// Récupération du message personnalisé depuis le Customizer
$default_snack_booking_msg = "✨ *NOUVELLE RÉSERVATION TRAITEUR* ✨\n\n👤 *Nom :* {name}\n📍 *Lieu :* {location}\n📞 *Téléphone :* {phone}\n✉️ *Email :* {email}\n📅 *Date :* {date}\n🕒 *Heure :* {time}";
$wa_snack_booking_msg = get_theme_mod('snack_wa_booking_message', $default_snack_booking_msg);
?>

<div class="penta-snack-wrapper">

    <!-- SECTION A : HERO BANNER -->
    <section id="hero-snack" class="snack-hero" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.9)), url('<?php echo esc_url($hero_bg); ?>');">
        <div class="snack-container" data-aos="fade-up" data-aos-duration="1000">
            <span class="snack-subtitle">Best Catering Company</span>
            <h1><?php echo esc_html(get_theme_mod('snack_hero_title', 'EXQUISITE DISHES FOR SPECIAL OCCASIONS')); ?></h1>
            <a href="#booking-section" class="btn-snack-primary">Booking Catering</a>
        </div>
    </section>

    <!-- SECTION B : ABOUT US -->
    <section id="about-snack" class="snack-about">
        <div class="snack-container snack-about-grid">
            <div class="snack-about-img-box" style="background-image: url('<?php echo esc_url($about_img); ?>');" data-aos="fade-right" data-aos-duration="1200"></div>
            <div class="snack-about-content" data-aos="fade-left" data-aos-duration="1200">
                <span class="snack-subtitle">About Us</span>
                <h2><?php echo esc_html(get_theme_mod('snack_about_title', 'OUR JOURNEY IN THE WORLD OF CATERING')); ?></h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta nemo sapiente eligendi earum, cumque molestiae at itaque facilis est, mollitia ducimus velit fugit distinctio provident nesciunt animi tempore sequi. Aperiam?</p>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Tempore provident soluta modi hic, mollitia quidem aspernatur.</p>
                <div class="signature">Jeremy White</div>
            </div>
        </div>
    </section>

    <!-- SECTION C : SERVICES -->
    <section id="services-snack" class="snack-services">
        <div class="snack-container">
            <div class="snack-title-center" data-aos="fade-up" data-aos-duration="1000">
                <span class="snack-subtitle">Our Service</span>
                <h2>CATERING FOR EVERY TASTE</h2>
            </div>
            <div class="snack-services-grid">
                <div class="service-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="service-icon"><i class="fa-solid fa-bell-concierge"></i></div>
                    <h3>BANQUET SERVICE</h3>
                    <p>Organization and hosting of banquets</p>
                </div>
                <div class="service-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="service-icon"><i class="fa-solid fa-box-food"></i></div>
                    <h3>OFF-SITE CATERING</h3>
                    <p>Catering services for events at various locations</p>
                </div>
                <div class="service-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="service-icon"><i class="fa-solid fa-building-user"></i></div>
                    <h3>CORPORATE CATERING</h3>
                    <p>Providing meals for company employees</p>
                </div>
                <div class="service-card" data-aos="zoom-in" data-aos-delay="400">
                    <div class="service-icon"><i class="fa-solid fa-cake-candles"></i></div>
                    <h3>WEDDING CATERING</h3>
                    <p>Organization and catering for weddings</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION D : DYNAMIC MENU -->
    <?php 
        $menu_bg_custom = get_theme_mod('snack_menu_bg') ?: get_stylesheet_directory_uri() . '/images/dark-pattern-bg.png'; 
    ?>
    <section id="menu-snack" class="snack-menu" style="background-image: url('<?php echo esc_url($menu_bg_custom); ?>');">
        <div class="snack-container">
            <div class="snack-title-center" data-aos="fade-up" data-aos-duration="1000">
                <span class="snack-subtitle">Our Menu</span>
                <h2>CATERING FOR EVERY TASTE</h2>
            </div>

            <?php
            $parent_cat = get_term_by('slug', 'snack-menu', 'product_cat');
            if ($parent_cat) :
                $sub_categories = get_terms([
                    'taxonomy'   => 'product_cat',
                    'child_of'   => $parent_cat->term_id,
                    'hide_empty' => false,
                ]);
            ?>
                <div class="snack-menu-tabs" data-aos="fade-up" data-aos-delay="100">
                    <?php 
                    $is_first_tab = true;
                    foreach ($sub_categories as $sub_cat) : 
                    ?>
                        <button class="tab-btn <?php echo $is_first_tab ? 'active' : ''; ?>" data-target="tab-<?php echo esc_attr($sub_cat->slug); ?>">
                            <?php echo esc_html($sub_cat->name); ?>
                        </button>
                    <?php 
                        $is_first_tab = false;
                    endforeach; 
                    ?>
                </div>

                <div class="snack-tabs-content" data-aos="fade-up" data-aos-delay="200">
                    <?php 
                    $is_first_pane = true;
                    foreach ($sub_categories as $sub_cat) : 
                    ?>
                        <div class="tab-pane <?php echo $is_first_pane ? 'active' : ''; ?>" id="tab-<?php echo esc_attr($sub_cat->slug); ?>">
                            <div class="snack-products-grid">
                                <?php
                                $loop_query = new WP_Query([
                                    'post_type'      => 'product',
                                    'posts_per_page' => 6,
                                    'tax_query'      => [
                                        [
                                            'taxonomy' => 'product_cat',
                                            'field'    => 'term_id',
                                            'terms'    => $sub_cat->term_id,
                                        ],
                                    ],
                                ]);

                                if ($loop_query->have_posts()) : 
                                    while ($loop_query->have_posts()) : $loop_query->the_post();
                                        global $product;
                                        $img = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'medium');
                                        $img_url = $img ? $img[0] : get_stylesheet_directory_uri() . '/images/default-food.jpg';
                                ?>
                                    <div class="snack-product-item">
                                        <div class="product-thumb" style="background-image: url('<?php echo esc_url($img_url); ?>');"></div>
                                        <div class="product-meta">
                                            <div class="product-header">
                                                <h3><?php the_title(); ?></h3>
                                                <span class="product-price"><?php echo $product->get_price_html(); ?></span>
                                            </div>
                                            <p><?php echo wp_trim_words(get_the_excerpt(), 12, '...'); ?></p>
                                        </div>
                                    </div>
                                <?php 
                                    endwhile; 
                                else :
                                    echo '<p class="no-products">Aucun plat disponible dans cette catégorie pour le moment.</p>';
                                endif; 
                                wp_reset_postdata(); 
                                ?>
                            </div>
                        </div>
                    <?php 
                        $is_first_pane = false;
                    endforeach; 
                    ?>
                </div>
            <?php else : ?>
                <p class="no-products">Veuillez créer une catégorie parente de produit avec le slug <code>snack-menu</code>.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- SECTION E : PORTFOLIO -->
    <section id="portfolio-snack" class="snack-portfolio">
        <div class="snack-container">
            <div class="snack-title-center" data-aos="fade-up" data-aos-duration="1000">
                <span class="snack-subtitle"><?php echo esc_html(get_theme_mod('snack_portfolio_subtitle', 'Portfolio')); ?></span>
                <h2><?php echo esc_html(get_theme_mod('snack_portfolio_title', 'WORK EXAMPLES')); ?></h2>
            </div>

            <div class="snack-slider-container" data-aos="fade-up" data-aos-delay="200">
                <div class="snack-slider-track">
                    
                    <div class="snack-slide active">
                        <div class="portfolio-grid">
                            <?php 
                                $video_url_1 = get_theme_mod('snack_portfolio_video_url_1'); 
                                if ( !empty($video_url_1) ) : 
                                    $embed_url_1 = get_youtube_embed_url($video_url_1);
                                ?>
                                    <div class="portfolio-video-box">
                                        <iframe width="100%" height="100%" src="<?php echo esc_url($embed_url_1); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen style="border:none;"></iframe>
                                    </div>
                                <?php else : ?>
                                    <div class="portfolio-video-box" style="background-image: url('<?php echo esc_url(get_stylesheet_directory_uri() . '/images/portfolio-1.jpg'); ?>');">
                                        <a href="#" class="video-play-btn"><i class="fa-solid fa-play"></i></a>
                                    </div>
                            <?php endif; ?>
                            <div class="portfolio-text-box">
                                <h3>BANQUET SERVICE</h3>
                                <p class="portfolio-location"><i class="fa-solid fa-location-dot"></i> 2900 Lapeer Rd, Port Hurons, MI 49070</p>
                                <p class="portfolio-desc">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aperiam quod aut quo placeat esse ratione omnis ab unde velit...</p>
                            </div>
                        </div>
                    </div>

                    <div class="snack-slide">
                        <div class="portfolio-grid">
                            <?php 
                                $video_url_2 = get_theme_mod('snack_portfolio_video_url_2'); 
                                if ( !empty($video_url_2) ) : 
                                    $embed_url_2 = get_youtube_embed_url($video_url_2);
                                ?>
                                    <div class="portfolio-video-box">
                                        <iframe width="100%" height="100%" src="<?php echo esc_url($embed_url_2); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen style="border:none;"></iframe>
                                    </div>
                                <?php else : ?>
                                    <div class="portfolio-video-box" style="background-image: url('<?php echo esc_url(get_stylesheet_directory_uri() . '/images/portfolio-2.jpg'); ?>');">
                                        <a href="#" class="video-play-btn"><i class="fa-solid fa-play"></i></a>
                                    </div>
                            <?php endif; ?>
                            <div class="portfolio-text-box">
                                <h3>OFF-SITE CATERING</h3>
                                <p class="portfolio-location"><i class="fa-solid fa-location-dot"></i> 1420 Beach Blvd, Miami, FL 33139</p>
                                <p class="portfolio-desc">Sed ut perspiciatis unde omnis iste natus error sit voluptatem...</p>
                            </div>
                        </div>
                    </div>

                    <div class="snack-slide">
                        <div class="portfolio-grid">
                            <?php 
                                $video_url_3 = get_theme_mod('snack_portfolio_video_url_3'); 
                                if ( !empty($video_url_3) ) : 
                                    $embed_url_3 = get_youtube_embed_url($video_url_3);
                                ?>
                                    <div class="portfolio-video-box">
                                        <iframe width="100%" height="100%" src="<?php echo esc_url($embed_url_3); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen style="border:none;"></iframe>
                                    </div>
                                <?php else : ?>
                                    <div class="portfolio-video-box" style="background-image: url('<?php echo esc_url(get_stylesheet_directory_uri() . '/images/portfolio-3.jpg'); ?>');">
                                        <a href="#" class="video-play-btn"><i class="fa-solid fa-play"></i></a>
                                    </div>
                            <?php endif; ?>
                            <div class="portfolio-text-box">
                                <h3>WEDDING RECEPTION</h3>
                                <p class="portfolio-location"><i class="fa-solid fa-location-dot"></i> 789 Vineyard Way, Napa Valley, CA 94558</p>
                                <p class="portfolio-desc">Quiz autem vel eum iure reprehenderit qui in ea voluptate velit...</p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="snack-slider-dots">
                    <span class="slide-dot active" data-slide="0"></span>
                    <span class="slide-dot" data-slide="1"></span>
                    <span class="slide-dot" data-slide="2"></span>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION F : BOOKING FORM -->
    <section id="booking-section" class="snack-booking" data-aos="fade-up" data-aos-duration="1200">
        <div class="snack-container">
            <div class="snack-title-center">
                <span class="snack-subtitle">Booking</span>
                <h2>BOOKING CATERING</h2>
            </div>
            <form id="snack-whatsapp-form" class="booking-form-element">
                <div class="form-row">
                    <input type="text" id="sb-name" placeholder="Name" required>
                    <input type="text" id="sb-location" placeholder="Location" required>
                </div>
                <div class="form-row">
                    <input type="tel" id="sb-phone" placeholder="Phone" required>
                    <input type="email" id="sb-email" placeholder="Email" required>
                </div>
                <div class="form-row">
                    <input type="date" id="sb-date" required>
                    <input type="time" id="sb-time" required>
                </div>
                <div class="form-submit-center">
                    <button type="submit" class="btn-snack-primary">Booking Catering</button>
                </div>
            </form>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ROUTAGE DYNAMIQUE VERS WHATSAPP AVEC LE MODÈLE DU CUSTOMIZER
    const whatsappForm = document.getElementById('snack-whatsapp-form');
    if (whatsappForm) {
        whatsappForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const waNum = "<?php echo esc_js($wa_global); ?>";
            let template = <?php echo json_encode($wa_snack_booking_msg); ?>;
            
            const name = document.getElementById('sb-name').value;
            const location = document.getElementById('sb-location').value;
            const phone = document.getElementById('sb-phone').value;
            const email = document.getElementById('sb-email').value;
            const date = document.getElementById('sb-date').value;
            const time = document.getElementById('sb-time').value;

            let msg = template
                .replace(/{name}/g, name)
                .replace(/{location}/g, location)
                .replace(/{phone}/g, phone)
                .replace(/{email}/g, email)
                .replace(/{date}/g, date)
                .replace(/{time}/g, time);

            window.open(`https://wa.me/${waNum.replace(/[^0-9]/g, '')}?text=${encodeURIComponent(msg)}`, '_blank');
        });
    }

    // SELECTION DU SÉLECTEUR DE DATE / HEURE
    const dateInput = document.getElementById('sb-date');
    const timeInput = document.getElementById('sb-time');

    if (dateInput) {
        dateInput.addEventListener('click', function() {
            try { this.showPicker(); } catch (e) { this.focus(); }
        });
    }

    if (timeInput) {
        timeInput.addEventListener('click', function() {
            try { this.showPicker(); } catch (e) { this.focus(); }
        });
    }

    // SLIDER PORTFOLIO
    const slides = document.querySelectorAll('.snack-slide');
    const dots = document.querySelectorAll('.slide-dot');
    let currentSlide = 0;
    let slideInterval;

    function goToSlide(index) {
        if (!slides.length || !dots.length) return;
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
    }

    if (dots.length > 0) {
        dots.forEach(dot => {
            dot.addEventListener('click', function() {
                const slideIndex = parseInt(this.getAttribute('data-slide'));
                goToSlide(slideIndex);
                resetInterval();
            });
        });
    }

    function startInterval() {
        if (slides.length > 0) {
            slideInterval = setInterval(() => {
                let nextSlide = (currentSlide + 1) % slides.length;
                goToSlide(nextSlide);
            }, 7000);
        }
    }

    function resetInterval() {
        clearInterval(slideInterval);
        startInterval();
    }

    startInterval();

    // ONGLETS DYNAMIQUES DU MENU
    const tabs = document.querySelectorAll('.tab-btn');
    const panes = document.querySelectorAll('.tab-pane');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            panes.forEach(p => p.classList.remove('active'));

            this.classList.add('active');
            
            const target = this.getAttribute('data-target');
            const targetEl = document.getElementById(target);
            if(targetEl) targetEl.classList.add('active');
        });
    });
});
</script>

<?php get_footer(); ?>