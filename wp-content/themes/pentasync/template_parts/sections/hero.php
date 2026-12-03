<?php
/**
 * Template part - Section Hero Slideshow
 */
?>
<section class="hero-slideshow">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <?php for ($i = 1; $i <= 4; $i++) : 
                $img = get_theme_mod("hero_slide_img_$i");
                $txt = get_theme_mod("hero_slide_txt_$i");
                if ($img || $txt) :
            ?>
                <div class="swiper-slide hero-slide-item" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('<?php echo esc_url($img); ?>');">
                    <div class="slide-card-overlay">
                        <p><?php echo esc_html($txt); ?></p>
                    </div>
                </div>
            <?php endif; endfor; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>