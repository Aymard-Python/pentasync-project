<?php
/**
 * Template part - Section 4 : Nos Produits / Récupération WooCommerce avec Lien WhatsApp
 */

$args = array(
    'post_type'      => 'product',
    'posts_per_page' => 18, 
    'status'         => 'publish',
);

$products_query = new WP_Query($args);
$whatsapp_number = get_theme_mod('whatsapp_number_setting', '237600000000'); 
?>

<!-- SECTION 4 : NOS PRODUITS -->
<section class="products-asymmetric-section section-padding">
    <div class="container products-slider-container">
        <h2 class="section-title-custom" data-aos="fade-down" data-aos-duration="700"><?php echo esc_html(get_theme_mod('products_main_title', 'Nos Produits')); ?></h2>
        
        <?php if ($products_query->have_posts()) : ?>
            <div class="swiper products-swiper" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                <div class="swiper-wrapper">
                    
                    <?php 
                    $count = 0;
                    while ($products_query->have_posts()) : $products_query->the_post(); 
                        global $product;
                        $count++;

                        if (($count - 1) % 6 === 0) {
                            echo '<div class="swiper-slide"><div class="products-asymmetric-grid">';
                        }

                        $layout_class = ($count % 2 !== 0) ? 'product-oval-normal' : 'product-oval-reverse';
                        $product_image = wp_get_attachment_image_src($product->get_image_id(), 'medium');
                        $product_price = strip_tags($product->get_price_html());
                        $product_title = get_the_title();

                        $is_hotel = has_term(array('hotel', 'hotel-rooms', 'chambre', 'chambres'), 'product_cat', get_the_ID());
                        $action_text = $is_hotel ? "réserver la chambre" : "commander le plat";

                        $whatsapp_message = urlencode("Bonjour, je souhaite {$action_text} : \"{$product_title}\" au prix de {$product_price}.");
                        $whatsapp_url = "https://wa.me/{$whatsapp_number}?text={$whatsapp_message}";
                        ?>

                        <a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener" class="product-oval-link-wrapper">
                            <div class="product-oval-row <?php echo $layout_class; ?>">
                                <div class="product-oval-img">
                                    <?php if ($product_image) : ?>
                                        <img src="<?php echo esc_url($product_image[0]); ?>" alt="<?php the_title_attribute(); ?>">
                                    <?php else : ?>
                                        <div class="img-placeholder">Photo</div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-oval-details">
                                    <span class="prod-desc"><?php the_title(); ?></span>
                                    <span class="prod-price"><?php echo $product->get_price_html(); ?></span>
                                </div>
                            </div>
                        </a>

                        <?php 
                        if ($count % 6 === 0 || $count === $products_query->post_count) {
                            echo '</div></div>'; 
                        }
                    endwhile; 
                    wp_reset_postdata(); 
                    ?>

                </div>
                <div class="swiper-pagination products-pagination"></div>
            </div>
        <?php else : ?>
            <p class="text-center">Aucun produit trouvé dans WooCommerce.</p>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper !== 'undefined' && document.querySelector('.products-swiper')) {
        new Swiper('.products-swiper', {
            loop: false,
            autoplay: { delay: 6000, disableOnInteraction: true },
            pagination: { 
                el: '.products-pagination', 
                clickable: true 
            },
        });
    }
});
</script>